<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\category;
use App\Models\product;
use Illuminate\Http\Request;
use DB;
use Log;

class SearchController extends Controller
{
    public function getFilters(Request $request)
    {
        $filters = $request->input('filters');
        $writer = $filters['writer'] ?? null;
        $category = $filters['category'] ?? null;
        $exists = $filters['exists'] ?? 1;
        $hasDescount = $filters['hasDescount'] ?? 0;
        $fromPrice = $filters['fromPrice'] ?? 0;
        $toPrice = $filters['toPrice'] ?? null;
        $sortType = $filters['sortType'] ?? 'desc';
        $sortBy = $filters['sortBy'] ?? 'created_at';
        $keyword = $filters['keyword'] ?? null;
        $products = Product::where(function ($query) use ($writer, $exists, $hasDescount, $fromPrice, $toPrice) {
            if ($writer) {
                $query->where('products.writer', 'like', '%' . $writer . '%');
            }
            if ($fromPrice && !$toPrice) {
                $query->where('products.primary_price', '>=', $fromPrice);
            }
            if ($toPrice && !$fromPrice) {
                $query->where('products.primary_price', '<=', $toPrice);
            }
            if ($fromPrice && $toPrice) {
                $query->whereBetween('products.primary_price', [$fromPrice, $toPrice]);
            }
            if ($exists == 1) {
                $query->where('products.count', '!=', 0);
            }
            if ($hasDescount == 1) {
                $query->whereNotNull('products.secondary_price');
            }
        });
        if ($category && is_array($category) && count($category) > 0) {
            $products = $products->whereHas('categories', function ($q) use ($category) {
                $q->whereIn('categories.id', $category);
            });
        }
        if ($keyword) {
            $products = $products->where(function ($q) use ($keyword) {
                $q
                    ->where('products.title', 'like', '%' . $keyword . '%')
                    ->orWhere('products.summary', 'like', '%' . $keyword . '%')
                    ->orWhere('products.description', 'like', '%' . $keyword . '%');
            });
        }
        $products = $products->orderBy($sortBy, $sortType)->get();
        foreach ($products as $product) {
            if ($product->media->isNotEmpty()) {
                foreach ($product->media as $media) {
                    if ($media->is_main) {
                        $product->image = $media->media_path;
                        break;
                    } else {
                        $product->image = 'default.jpg';
                    }
                }
            } else {
                $product->image = 'default.jpg';
            }

            if ($product->secondary_price) {
                $campare = $product->primary_price - $product->secondary_price;
                $x = $campare / $product->primary_price;
                $product->percent = intval($x * 100);
            }
        }
        return response()->json($products);
    }

    public function page(Request $request)
    {
        $title = $request->input('title');
        $categoryId = $request->input('categoryId');

        // $products = product::with('media')->with('categories')->get();
        $query = product::with('media')->with('categories');

        if (!empty($categoryId)) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
            $cat = category::find($categoryId);
            $title = $cat->titel;
        }

        if (!empty($title)) {
            $query->where(function ($q) use ($title) {
                $q
                    ->where('title', 'like', '%' . $title . '%')
                    ->orWhere('summary', 'like', '%' . $title . '%')
                    ->orWhere('description', 'like', '%' . $title . '%')
                    ->orWhere('writer', 'like', '%' . $title . '%')
                    ->orWhere('publication', 'like', '%' . $title . '%')
                    ->orderBy('created_at', 'desc');
            });
        }

        $products = $query->orderBy('created_at', 'desc')->get();

        $categories = category::whereNot('title', 'بدون دسته بندی')->get();
        $findDefaultFeature = function ($features) use (&$findDefaultFeature) {
            foreach ($features as $feature) {
                $feature = (array) $feature;

                $children = $feature['children'] ?? [];

                if (!empty($children)) {
                    $result = $findDefaultFeature($children);

                    if ($result) {
                        return $result;
                    }
                } elseif (!empty($feature['is_default'])) {
                    return $feature;
                }
            }

            return null;
        };
        foreach ($products as $product) {
            if ($product->media->isNotEmpty()) {
                foreach ($product->media as $media) {
                    if ($media->is_main) {
                        $product->image = $media->media_path;
                        break;
                    } else {
                        $product->image = 'default.jpg';
                    }
                }
            } else {
                $product->image = 'default.jpg';
            }
            // بررسی ویژگی‌های متغیر محصول
            $featureTree = $this->buildProductFeatureTree((int) $product->id);

            if (!empty($featureTree)) {
                $defaultFeature = $findDefaultFeature($featureTree);

                if ($defaultFeature) {
                    $product->primary_price = $defaultFeature['original_price'];
                    $product->secondary_price = $defaultFeature['special_price'];
                    $product->count = $defaultFeature['count'];
                }
            }
            if ($product->secondary_price) {
                $campare = $product->primary_price - $product->secondary_price;
                $x = $campare / $product->primary_price;
                $product->percent = intval($x * 100);
            }
        }
        $setting = homeSetting::document();
        return view('search', ['products' => $products, 'categories' => $categories, 'title' => $title, 'setting' => $setting]);
    }

    private function buildProductFeatureTree(int $productId): array
    {
        $features = DB::table('product_features')
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $values = DB::table('product_feature_values')
            ->whereIn(
                'product_feature_id',
                $features->pluck('id')
            )
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $this->buildFeatureNodes(
            $features,
            $values,
            null
        );
    }

    private function buildFeatureNodes(
        $features,
        $values,
        ?int $parentValueId
    ): array {
        return $features
            ->where('parent_value_id', $parentValueId)
            ->values()
            ->map(function ($feature) use ($features, $values) {
                $featureValues = $values
                    ->where('product_feature_id', $feature->id)
                    ->values()
                    ->map(function ($value) use ($features, $values) {
                        return [
                            'id' => (int) $value->id,
                            'name' => $value->name,
                            'original_price' => $value->original_price,
                            'special_price' => $value->special_price,
                            'count' => (int) ($value->count ?? 0),
                            'is_default' => (bool) ($value->is_default ?? false),
                            'children' => $this->buildFeatureNodes(
                                $features,
                                $values,
                                (int) $value->id
                            ),
                        ];
                    });

                return [
                    'attribute_id' => (int) $feature->attribute_id,
                    'name' => $feature->name,
                    'type' => $feature->type,
                    'values' => $featureValues,
                ];
            })
            ->all();
    }
}
