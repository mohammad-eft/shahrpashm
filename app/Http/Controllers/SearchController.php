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
        $sortType = ($filters['sortType'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $sortBy = $filters['sortBy'] ?? 'created_at';
        $keyword = $filters['keyword'] ?? null;

        if (!in_array($sortBy, ['created_at', 'updated_at', 'primary_price', 'title'], true)) {
            $sortBy = 'created_at';
        }

        // فقط فیلترهایی که به قیمت و موجودی وابسته نیستند در SQL اعمال می‌شوند؛
        // قیمت، موجودی و تخفیف محصول متغیر از ویژگی پیش‌فرض می‌آید و بعد از محاسبه، روی کالکشن فیلتر می‌شود.
        $query = Product::with('media');

        if ($writer) {
            $query->where('products.writer', 'like', '%' . $writer . '%');
        }

        if ($category && is_array($category) && count($category) > 0) {
            $query->whereHas('categories', function ($q) use ($category) {
                $q->whereIn('categories.id', $category);
            });
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q
                    ->where('products.title', 'like', '%' . $keyword . '%')
                    ->orWhere('products.summary', 'like', '%' . $keyword . '%')
                    ->orWhere('products.description', 'like', '%' . $keyword . '%');
            });
        }

        $products = $query->get();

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

            $this->applyDefaultFeature($product);

            if ($product->secondary_price && $product->primary_price > 0) {
                $campare = $product->primary_price - $product->secondary_price;
                $x = $campare / $product->primary_price;
                $product->percent = intval($x * 100);
            }
        }

        // فیلتر قیمت، موجودی و تخفیف روی مقادیر نهایی (برای محصول متغیر: ویژگی پیش‌فرض)
        $products = $products->filter(function ($product) use ($exists, $hasDescount, $fromPrice, $toPrice) {
            $price = (float) ($product->primary_price ?? 0);

            if ($fromPrice && $price < (float) $fromPrice) {
                return false;
            }

            if ($toPrice && $price > (float) $toPrice) {
                return false;
            }

            if ($exists == 1 && !$product->has_stock) {
                return false;
            }

            if ($hasDescount == 1 && empty($product->secondary_price)) {
                return false;
            }

            return true;
        });

        $products = $products
            ->sortBy($sortBy, SORT_REGULAR, $sortType === 'desc')
            ->values();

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
            $title = $cat?->title ?? $title;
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
            // محصول متغیر: قیمت و موجودی از ویژگی پیش‌فرض
            $this->applyDefaultFeature($product);

            if ($product->secondary_price && $product->primary_price > 0) {
                $campare = $product->primary_price - $product->secondary_price;
                $x = $campare / $product->primary_price;
                $product->percent = intval($x * 100);
            }
        }
        $setting = homeSetting::document();
        return view('search', ['products' => $products, 'categories' => $categories, 'title' => $title, 'setting' => $setting]);
    }

    /**
     * اگر محصول ویژگی متغیر دارد، قیمت و موجودی را از ویژگی پیش‌فرض (برگِ مسیر پیش‌فرض) می‌گیرد.
     * اگر پیش‌فرضی تعریف نشده باشد، ارزان‌ترین گزینه‌ی موجود نمایش داده می‌شود.
     */
    private function applyDefaultFeature($product): void
    {
        $tree = $this->buildProductFeatureTree((int) $product->id);

        if (empty($tree)) {
            // محصول ساده
            $product->has_stock = (int) $product->count > 0;
            return;
        }

        // محصول متغیر: اگر حتی یکی از گزینه‌ها موجود باشد، «موجود» حساب می‌شود
        $product->has_stock = collect($this->collectLeaves($tree))
            ->contains(fn ($leaf) => ($leaf['count'] ?? 0) > 0);

        $leaf = $this->resolveDefaultLeaf($tree) ?? $this->cheapestAvailableLeaf($tree);

        if (!$leaf) {
            return;
        }

        $product->primary_price = $leaf['original_price'];
        $product->secondary_price = $leaf['special_price'];
        $product->count = $leaf['count'];
    }

    /**
     * ساختار درخت: feature -> values -> (هر value) children -> feature ...
     * پس مقدار پیش‌فرض باید داخل values هر ویژگی پیدا شود، نه روی خود ویژگی.
     */
    private function resolveDefaultLeaf(array $features): ?array
    {
        foreach ($features as $feature) {
            $default = collect($feature['values'] ?? [])
                ->first(fn ($value) => !empty($value['is_default']));

            if (!$default) {
                continue;
            }

            $children = $default['children'] ?? [];

            if (empty($children)) {
                return $default;
            }

            $leaf = $this->resolveDefaultLeaf($children);

            if ($leaf) {
                return $leaf;
            }
        }

        return null;
    }

    private function collectLeaves(array $features): array
    {
        $leaves = [];

        foreach ($features as $feature) {
            foreach (collect($feature['values'] ?? []) as $value) {
                $children = $value['children'] ?? [];

                if (empty($children)) {
                    $leaves[] = $value;
                } else {
                    $leaves = array_merge($leaves, $this->collectLeaves($children));
                }
            }
        }

        return $leaves;
    }

    private function cheapestAvailableLeaf(array $features): ?array
    {
        $leaves = collect($this->collectLeaves($features))
            ->filter(fn ($leaf) => ($leaf['count'] ?? 0) > 0);

        return $leaves
            ->sortBy(fn ($leaf) => $leaf['special_price'] ?: $leaf['original_price'])
            ->first();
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
