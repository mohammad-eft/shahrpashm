<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\category;
use App\Models\pack;
use App\Models\product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use DB;
use Log;

class SearchController extends Controller
{
    /**
     * دریافت تمام محصولات فیلترشده؛ برای سازگاری با درخواست‌های فعلی حفظ شده است.
     */
    // public function getFilters(Request $request)
    // {
    //     $products = $this->getFilteredProducts((array) $request->input('filters', []));

    //     return response()->json($products->values());
    // }
    public function getFilters(Request $request)
    {
        $items = $this->getFilteredItems(
            (array) $request->input('filters', [])
        );

        return response()->json($items->values());
    }

    /**
     * دریافت محصولات فیلترشده به‌صورت صفحه‌بندی‌شده.
     * صفحه‌بندی بعد از محاسبه ویژگی پیش‌فرض و فیلتر قیمت/موجودی/تخفیف انجام می‌شود.
     */
    // public function getPaginatedFilters(Request $request)
    // {
    //     $filters = (array) $request->input('filters', []);
    //     $perPage = 12;
    //     $currentPage = max(1, (int) ($filters['page'] ?? $request->input('page', 1)));

    //     $products = $this->getFilteredProducts($filters);
    //     $total = $products->count();
    //     $items = $products->forPage($currentPage, $perPage)->values();

    //     $paginator = new LengthAwarePaginator(
    //         $items,
    //         $total,
    //         $perPage,
    //         $currentPage,
    //         [
    //             'path' => LengthAwarePaginator::resolveCurrentPath(),
    //             'pageName' => 'page',
    //             'query' => $request->query(),
    //         ]
    //     );

    //     return response()->json($paginator);
    // }
    public function getPaginatedFilters(Request $request)
    {
        $filters = (array) $request->input('filters', []);

        $perPage = 12;
        $currentPage = max(
            1,
            (int) ($filters['page'] ?? $request->input('page', 1))
        );

        $items = $this->getFilteredItems($filters);

        $paginator = new LengthAwarePaginator(
            $items->forPage($currentPage, $perPage)->values(),
            $items->count(),
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => 'page',
                'query' => $request->query(),
            ]
        );

        return response()->json($paginator);
    }

    
    private function getFilteredItems(array $filters): Collection
    {
        // 1. دریافت محصولات فیلترشده
        $products = $this->getFilteredProducts($filters);

        foreach ($products as $product) {
            $product->type = 'product';
        }


        // 2. دریافت مقادیر فیلترها
        $exists = (int) ($filters['exists'] ?? 0);
        $hasDescount = $filters['hasDescount'] ?? 0;

        $fromPrice = $filters['fromPrice'] ?? 0;
        $toPrice = $filters['toPrice'] ?? null;

        $keyword = $filters['keyword'] ?? '';

        $sortBy = $filters['sortBy'] ?? 'created_at';
        $sortType = $filters['sortType'] ?? 'desc';


        // 3. دریافت پک‌ها
        $packQuery = Pack::with('gallery');


        // 4. جستجوی پک بر اساس عنوان و توضیحات
        if (!empty($keyword)) {

            $packQuery->where('title', 'like', '%' . $keyword . '%')
                ->orWhere('summary', 'like', '%' . $keyword . '%')
                ->orWhere('description', 'like', '%' . $keyword . '%');

        }

        $packs = $packQuery->get();


        // 5. فیلتر کردن پک‌ها
        $filteredPacks = collect();

        foreach ($packs as $pack) {

            // قیمت نهایی پک
            if ($pack->third_price !== null && $pack->third_price !== '') {
                $price = $pack->third_price;
            } elseif (!empty($pack->secondary_price)) {
                $price = $pack->secondary_price;
            } else {
                $price = $pack->primary_price;
            }


            // بررسی حداقل قیمت
            if ($fromPrice !== null && $fromPrice !== '' && $price < $fromPrice) {
                continue;
            }


            // بررسی حداکثر قیمت
            if ($toPrice !== null && $toPrice !== '' && $price > $toPrice) {
                continue;
            }


            // بررسی موجودی پک
            if ($exists == 1 && $pack->quantity <= 0) {
                continue;
            }


            // بررسی تخفیف پک
            $hasDiscount = false;

            if (
                ($pack->third_price !== null && $pack->third_price !== '') ||
                !empty($pack->secondary_price)
            ) {
                $hasDiscount = true;
            }

            if ($hasDescount == 1 && !$hasDiscount) {
                continue;
            }


            // نوع آیتم
            $pack->type = 'pack';

            // اضافه کردن پک به لیست نهایی
            $filteredPacks->push($pack);
        }


        // 6. مرتب‌سازی پک‌ها
        // if (!in_array($sortBy, ['created_at', 'updated_at', 'primary_price', 'title'])) {
        //     $sortBy = 'created_at';
        // }

        // if ($sortBy == 'primary_price') {

        //     $filteredPacks = $filteredPacks->sortBy(function ($pack) {

        //         if ($pack->third_price !== null && $pack->third_price !== '') {
        //             return $pack->third_price;
        //         }

        //         if (!empty($pack->secondary_price)) {
        //             return $pack->secondary_price;
        //         }

        //         return $pack->primary_price;

        //     }, SORT_REGULAR, $sortType == 'desc');

        // } else {

        //     $filteredPacks = $filteredPacks->sortBy(
        //         $sortBy,
        //         SORT_REGULAR,
        //         $sortType == 'desc'
        //     );

        // }
        if (!in_array($sortBy, ['created_at', 'updated_at', 'primary_price', 'title'])) {
            $sortBy = 'created_at';
        }

        $allItems = $products->concat($filteredPacks);

        $allItems = $allItems->sortBy(function ($item) use ($sortBy) {
            if ($sortBy == 'primary_price') {
                if ($item->third_price !== null && $item->third_price !== '') {
                    return (float) $item->third_price;
                }
                if (!empty($item->secondary_price)) {
                    return (float) $item->secondary_price;
                }
                return (float) $item->primary_price;
            }

            return $item->{$sortBy};
        }, SORT_REGULAR, $sortType == 'desc')->values();

        return $allItems;


        // 7. ترکیب محصولات و پک‌ها
        // ابتدا محصولات و سپس پک‌ها
        // $allItems = $products->concat($filteredPacks)->values();

        // return $allItems;
    }


    /**
     * ساخت کالکشن نهایی محصولات با تمام فیلترها و مرتب‌سازی.
     * فیلترهای وابسته به قیمت و موجودی پس از اعمال ویژگی پیش‌فرض اجرا می‌شوند.
     */
    private function getFilteredProducts(array $filters): Collection
    {
        $categoryIds = $filters['category'] ?? [];
        $brand = $filters['brand'] ?? [];
        $exists = (int) ($filters['exists'] ?? 0);
        $hasDescount = (int) ($filters['hasDescount'] ?? 0);
        $fromPrice = $filters['fromPrice'] ?? 0;
        $toPrice = $filters['toPrice'] ?? null;
        $sortType = ($filters['sortType'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $sortBy = $filters['sortBy'] ?? 'created_at';
        $keyword = trim((string) ($filters['keyword'] ?? ''));

        if (!in_array($sortBy, ['created_at', 'updated_at', 'primary_price', 'title'], true)) {
            $sortBy = 'created_at';
        }

        $query = Product::with('media');

        if (!empty($categoryIds)) {
            $categoryIds = is_array($categoryIds) ? $categoryIds : [$categoryIds];
            $categoryIds = array_values(array_filter($categoryIds, fn ($id) => filter_var($id, FILTER_VALIDATE_INT) !== false));

            if (!empty($categoryIds)) {
                $query->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            }
        }

        // فیلتر برند؛ هم انتخاب یک برند و هم انتخاب چند برند پشتیبانی می‌شود.
        if (!empty($brand)) {
            $brandIds = is_array($brand) ? $brand : [$brand];
            $brandIds = array_values(array_unique(array_filter(
                $brandIds,
                fn ($id) => filter_var($id, FILTER_VALIDATE_INT) !== false && (int) $id > 0
            )));

            if (!empty($brandIds)) {
                $query->whereIn('products.brand_id', $brandIds);
            }
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('products.title', 'like', '%' . $keyword . '%')
                    ->orWhere('products.summary', 'like', '%' . $keyword . '%')
                    ->orWhere('products.description', 'like', '%' . $keyword . '%');
            });
        }

        $products = $query->get();

        foreach ($products as $product) {
            $this->prepareProductForSearch($product);
        }

        return $products->filter(function ($product) use ($exists, $hasDescount, $fromPrice, $toPrice) {
            $price = (float) ($product->primary_price ?? 0);

            if ($fromPrice !== null && $fromPrice !== '' && $price < (float) $fromPrice) {
                return false;
            }

            if ($toPrice !== null && $toPrice !== '' && $price > (float) $toPrice) {
                return false;
            }

            if ($exists === 1 && !$product->has_stock) {
                return false;
            }

            if ($hasDescount === 1 && empty($product->secondary_price)) {
                return false;
            }

            return true;
        })->sortBy($sortBy, SORT_REGULAR, $sortType === 'desc')->values();
    }

    /** آماده‌سازی تصویر، قیمت و موجودی برای نمایش در کارت محصول. */
    private function prepareProductForSearch($product): void
    {
        $mainMedia = $product->media->first(fn ($media) => (bool) $media->is_main);
        $product->image = $mainMedia?->media_path ?? 'default.jpg';

        $this->applyDefaultFeature($product);

        $product->percent = 0;
        if (!empty($product->secondary_price) && (float) $product->primary_price > 0) {
            $discount = ((float) $product->primary_price - (float) $product->secondary_price)
                / (float) $product->primary_price;
            $product->percent = (int) ($discount * 100);
        }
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

    // public function page(Request $request)
    // {
    //     $title = $request->input('title');
    //     $categoryId = $request->input('categoryId');

    //     $query = product::with(['media', 'categories']);
    //     $packQuery = pack::with('gallery');

    //     if (!empty($categoryId)) {
    //         $query->whereHas('categories', function ($q) use ($categoryId) {
    //             $q->where('categories.id', $categoryId);
    //         });

    //         $cat = category::find($categoryId);
    //         $title = $cat?->title ?? $title;
    //     }

    //     if (!empty($title)) {

    //         $query->where(function ($q) use ($title) {
    //             $q->where('title', 'like', '%' . $title . '%')
    //                 ->orWhere('summary', 'like', '%' . $title . '%')
    //                 ->orWhere('description', 'like', '%' . $title . '%');
    //         });

    //         $packQuery->where(function ($q) use ($title) {
    //             $q->where('title', 'like', '%' . $title . '%')
    //                 ->orWhere('summary', 'like', '%' . $title . '%')
    //                 ->orWhere('description', 'like', '%' . $title . '%');
    //         });
    //     }

    //     // دریافت محصولات
    //     $allProducts = $query->orderBy('created_at', 'desc')->get();

    //     foreach ($allProducts as $product) {
    //         $this->prepareProductForSearch($product);
    //         $product->type = 'product';
    //     }

    //     // دریافت پک‌ها
    //     $allPacks = $packQuery->orderBy('created_at', 'desc')->get();

    //     foreach ($allPacks as $pack) {
    //         $pack->type = 'pack';
    //     }

    //     // ترکیب محصولات و پک‌ها در یک آرایه
    //     // $allItems = $allProducts
    //     //     ->concat($allPacks)
    //     //     ->sortByDesc('created_at')
    //     //     ->values();

    //     // ترکیب محصولات و پک‌ها؛ ابتدا محصولات، سپس پک‌ها
    //     $allItems = $allProducts
    //         ->concat($allPacks)
    //         ->values();

    //     // صفحه‌بندی مشترک
    //     $perPage = 12;

    //     $currentPage = max(1, (int) $request->input('page', 1));

    //     $products = new LengthAwarePaginator(
    //         $allItems->forPage($currentPage, $perPage)->values(),
    //         $allItems->count(),
    //         $perPage,
    //         $currentPage,
    //         [
    //             'path' => LengthAwarePaginator::resolveCurrentPath(),
    //             'pageName' => 'page',
    //             'query' => $request->query(),
    //         ]
    //     );

    //     $categories = category::whereNot('title', 'بدون دسته بندی')->get();

    //     $brands = DB::table('brands')
    //         ->select('id', 'title')
    //         ->orderBy('title')
    //         ->get();

    //     $setting = homeSetting::document();

    //     return view('search', [
    //         'products' => $products,
    //         'categories' => $categories,
    //         'brands' => $brands,
    //         'title' => $title,
    //         'setting' => $setting,
    //     ]);
    // }
    public function page(Request $request)
{
    $title = $request->input('title');
    $categoryId = $request->input('categoryId');

    $filters = [
        'keyword'  => $title,
        'category' => !empty($categoryId) ? [$categoryId] : [],
        'exists'   => 0,
        'sortBy'   => 'created_at',
        'sortType' => 'desc',
    ];

    if (!empty($categoryId)) {
        $cat = category::find($categoryId);
        $title = $cat?->title ?? $title;
    }

    $allItems = $this->getFilteredItems($filters);

    $perPage = 12;
    $currentPage = max(1, (int) $request->input('page', 1));

    $products = new LengthAwarePaginator(
        $allItems->forPage($currentPage, $perPage)->values(),
        $allItems->count(),
        $perPage,
        $currentPage,
        [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'pageName' => 'page',
            'query' => $request->query(),
        ]
    );

    $categories = category::whereNot('title', 'بدون دسته بندی')->get();
    $brands = DB::table('brands')->select('id', 'title')->orderBy('title')->get();
    $setting = homeSetting::document();

    return view('search', compact('products', 'categories', 'brands', 'title', 'setting'));
}
}
