<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\carts;
use App\Models\pack;
use App\Models\packGallery;
use App\Models\product;
use App\Models\category;
use App\Models\brand;
use App\Models\product_pack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PackController extends Controller
{
    public function create()
    {
        $products = product::all();

        $variableProducts = [];

        foreach ($products as $product) {
            // ویژگی‌های محصول را دریافت می‌کنیم
            $features = DB::table('product_features')
                ->where('product_id', $product->id)
                ->orderBy('sort_order')
                ->get();

            // اگر محصول ویژگی نداشت، محصول ثابت است
            if (count($features) == 0) {
                continue;
            }

            // شناسه تمام ویژگی‌ها را جمع می‌کنیم
            $featureIds = [];

            foreach ($features as $feature) {
                $featureIds[] = $feature->id;
            }

            // مقادیر مربوط به ویژگی‌ها را دریافت می‌کنیم
            $values = DB::table('product_feature_values')
                ->whereIn('product_feature_id', $featureIds)
                ->orderBy('sort_order')
                ->get();

            // اطلاعات محصول و درخت ویژگی‌های آن را ذخیره می‌کنیم
            $variableProducts[$product->id] = [
                'title' => $product->title,
                'features' => $this->buildPackFeatureNodes($features, $values, null),
            ];
        }

        $setting = homeSetting::document();
        $categories = category::whereNot('title', 'بدون دسته بندی')->get();
        $brands = brand::all();
        return view('admin.pack.create', [
            'setting' => $setting,
            'products' => $products,
            'variableProducts' => $variableProducts,
        ]);
    }

    private function buildPackFeatureNodes($features, $values, $parentValueId = null)
    {
        $result = [];

        foreach ($features as $feature) {
            // فقط ویژگی‌هایی را می‌گیریم که والدشان با مقدار فعلی برابر است
            if ($feature->parent_value_id != $parentValueId) {
                continue;
            }

            $featureValues = [];

            foreach ($values as $value) {
                // فقط مقادیر مربوط به ویژگی فعلی
                if ($value->product_feature_id != $feature->id) {
                    continue;
                }

                // زیرشاخه‌های مقدار فعلی را پیدا می‌کنیم
                $children = $this->buildPackFeatureNodes(
                    $features,
                    $values,
                    $value->id
                );

                $featureValues[] = [
                    'id' => $value->id,
                    'name' => $value->name,
                    'original_price' => $value->original_price,
                    'special_price' => $value->special_price,
                    'weight' => $value->weight,
                    'children' => $children,
                ];
            }

            $result[] = [
                'name' => $feature->name,
                'values' => $featureValues,
            ];
        }

        return $result;
    }

    public function store(Request $request)
    {
        // 1. اعتبارسنجی اطلاعات فرم
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'product_items' => ['required', 'array', 'min:1'],
            'product_items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'product_items.*.product_feature_value_id' => ['nullable', 'integer'],
        ]);

        $items = $validated['product_items'];

        // 2. بررسی محصولات انتخاب‌شده
        $usedCombinations = [];

        foreach ($items as $index => $item) {
            $productId = $item['product_id'];
            $valueId = $item['product_feature_value_id'] ?? null;

            // بررسی می‌کنیم محصول ویژگی دارد یا نه
            $hasFeatures = DB::table('product_features')
                ->where('product_id', $productId)
                ->exists();

            // محصول ساده نباید ترکیب داشته باشد
            if (!$hasFeatures && $valueId !== null) {
                return back()->withInput()->withErrors([
                    "product_items.$index.product_feature_value_id" =>
                        'برای محصول ساده امکان انتخاب ترکیب وجود ندارد.'
                ]);
            }

            // محصول متغیر حتماً باید یک ترکیب داشته باشد
            if ($hasFeatures && $valueId === null) {
                return back()->withInput()->withErrors([
                    "product_items.$index.product_feature_value_id" =>
                        'برای محصول متغیر باید یک ترکیب انتخاب کنید.'
                ]);
            }

            // اگر محصول متغیر است، اعتبار ترکیب را بررسی می‌کنیم
            if ($valueId !== null) {
                // آیا این ترکیب متعلق به همین محصول است؟
                $validValue = DB::table('product_feature_values')
                    ->join(
                        'product_features',
                        'product_features.id',
                        '=',
                        'product_feature_values.product_feature_id'
                    )
                    ->where('product_feature_values.id', $valueId)
                    ->where('product_features.product_id', $productId)
                    ->exists();

                // آیا این ترکیب زیرشاخه دیگری دارد؟
                $hasChildren = DB::table('product_features')
                    ->where('parent_value_id', $valueId)
                    ->exists();

                if (!$validValue || $hasChildren) {
                    return back()->withInput()->withErrors([
                        "product_items.$index.product_feature_value_id" =>
                            'ترکیب انتخاب‌شده معتبر نیست.'
                    ]);
                }

                // جلوگیری از انتخاب دوباره یک ترکیب
                $combinationKey = $productId . '-' . $valueId;

                if (isset($usedCombinations[$combinationKey])) {
                    return back()->withInput()->withErrors([
                        "product_items.$index.product_feature_value_id" =>
                            'این ترکیب قبلاً انتخاب شده است.'
                    ]);
                }

                $usedCombinations[$combinationKey] = true;
            }
        }

        // 3. ذخیره تصویر اصلی
        $mainImagePath = null;

        if ($request->hasFile('main_image')) {
            $mainImagePath = $request
                ->file('main_image')
                ->store('productPack', 'public');
        }

        // 4. ذخیره اطلاعات پک و محصولات داخل تراکنش
        DB::transaction(function () use ($validated, $items, $request, $mainImagePath) {
            // ایجاد پک
            $packId = pack::insertGetId([
                'title' => $validated['title'],
                'summary' => $validated['summary'] ?? null,
                'description' => $validated['description'] ?? null,
                'primary_price' => $validated['price'] ?? null,
                'secondary_price' => $validated['discount'] ?? null,
                'image' => $mainImagePath,
                'weight' => $request->weight,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ذخیره محصولات و ترکیب‌های انتخاب‌شده
            foreach ($items as $item) {
                product_pack::create([
                    'pack_id' => $packId,
                    'product_id' => $item['product_id'],
                    'product_feature_value_id' =>
                        $item['product_feature_value_id'] ?? null,
                ]);
            }

            // ذخیره تصاویر گالری
            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $image) {
                    $imagePath = $image->store('productPack', 'public');

                    packGallery::create([
                        'pack_id' => $packId,
                        'image' => $imagePath,
                    ]);
                }
            }
        });

        // 5. بازگشت به لیست پک‌ها
        return to_route('pack.list');
    }

    public function single(pack $pack)
    {
        $setting = homeSetting::document();
        foreach ($pack->products as $product) {
            if ($product->media->isNotEmpty()) {
                foreach ($product->media as $media) {
                    if ($media->is_main) {
                        $product->image = $media->media_path;
                        break;
                    } else {
                        $product->image = 'default.png';
                    }
                }
            } else {
                $product->image = 'default.png';
            }
            if ($product->secondary_price) {
                $campare = $product->primary_price - $product->secondary_price;
                $x = $campare / $product->primary_price;
                $product->percent = intval($x * 100);
            }
        }
        if ($pack->secondary_price) {
            $campare = $pack->primary_price - $pack->secondary_price;
            $x = $campare / $pack->primary_price;
            $pack->percent = intval($x * 100);
        }
        $cart = null;
        if (Auth::check()) {
            $cart = carts::where('user_id', Auth::id())->where('pack_id', $pack->id)->whereNull('order_id')->first();
        }
        return view('user.pack.single', ['setting' => $setting, 'pack' => $pack, 'cart' => $cart]);
    }

    public function list()
    {
        $setting = homeSetting::document();
        $packs = pack::with('products')->with('gallery')->orderBy('created_at', 'desc')->get();
        foreach ($packs as $pack) {
            $dateTime = explode(' ', verta($pack->created_at));
            $date = implode('/', explode('-', $dateTime[0]));
            $pack->date = $date;
            foreach ($pack->products as $product) {
                if ($product->media->isNotEmpty()) {
                    foreach ($product->media as $media) {
                        if ($media->is_main) {
                            $product->image = $media->media_path;
                            break;
                        } else {
                            $product->image = 'default.png';
                        }
                    }
                } else {
                    $product->image = 'default.png';
                }
                if ($product->secondary_price) {
                    $campare = $product->primary_price - $product->secondary_price;
                    $x = $campare / $product->primary_price;
                    $product->percent = intval($x * 100);
                }
            }
            if (!$pack->image) {
                $pack->image = 'default.png';
            }
            if ($pack->secondary_price) {
                $campare = $pack->primary_price - $pack->secondary_price;
                $x = $campare / $pack->primary_price;
                $pack->percent = intval($x * 100);
            }
        }
        $packData = [];
        $packData['activeCount'] = pack::where('is_active', 1)->count();
        $packData['inactiveCount'] = pack::where('is_active', 0)->count();
        return view('admin.pack.list', ['setting' => $setting, 'packs' => $packs, 'packData' => $packData]);
    }

    // public function edit(Pack $pack)
    // {
    //     $setting = HomeSetting::document();

    //     $pack->load(['products', 'gallery']);

    //     $products = Product::with('media')->get();

    //     $selectedProductIds = $pack->products->pluck('id')->toArray();

    //     foreach ($products as $product) {
    //         $product->image = 'default.png';
    //         if ($product->media->isNotEmpty()) {
    //             foreach ($product->media as $media) {
    //                 if ($media->is_main) {
    //                     $product->image = $media->media_path;
    //                     break;
    //                 }
    //             }
    //         }
    //         if ($product->secondary_price && $product->primary_price > 0) {
    //             $compare = $product->primary_price - $product->secondary_price;
    //             $x = $compare / $product->primary_price;
    //             $product->percent = intval($x * 100);
    //         } else {
    //             $product->percent = 0;
    //         }
    //     }

    //     if (!$pack->image) {
    //         $pack->image = 'default.png';
    //     }
    //     if ($pack->secondary_price && $pack->primary_price > 0) {
    //         $compare = $pack->primary_price - $pack->secondary_price;
    //         $x = $compare / $pack->primary_price;
    //         $pack->percent = intval($x * 100);
    //     } else {
    //         $pack->percent = 0;
    //     }

    //     return view('admin.pack.edit', [
    //         'setting' => $setting,
    //         'pack' => $pack,
    //         'products' => $products,
    //         'selectedProductIds' => $selectedProductIds,
    //     ]);
    // }
    public function edit(Pack $pack)
    {
        $setting = homeSetting::document();

        // دریافت محصولات و اطلاعات جدول واسط + گالری پک
        $pack->load([
            'products',
            'gallery'
        ]);

        // دریافت تمام محصولات
        $products = product::with('media')->get();

        // آماده‌سازی اطلاعات محصولات برای نمایش
        foreach ($products as $product) {
            $product->image = 'default.png';
            if ($product->media->isNotEmpty()) {
                foreach ($product->media as $media) {
                    if ($media->is_main) {
                        $product->image = $media->media_path;
                        break;
                    }
                }
            }
            if ($product->secondary_price && $product->primary_price > 0) {
                $compare = $product->primary_price - $product->secondary_price;
                $x = $compare / $product->primary_price;
                $product->percent = intval($x * 100);
            } else {
                $product->percent = 0;
            }
        }
        // محصولات ثابت انتخاب‌شده در پک
        $selectedProductIds = $pack
            ->products
            ->filter(function ($product) {
                return empty($product->pivot->product_feature_value_id);
            })
            ->pluck('id')
            ->unique()
            ->values()
            ->toArray();
        // محصولات متغیر و ترکیب‌های انتخاب‌شده
        $selectedVariantIds = $pack
            ->products
            ->filter(function ($product) {
                return !empty($product->pivot->product_feature_value_id);
            })
            ->map(function ($product) {
                return [
                    'product_id' => $product->id,
                    'product_feature_value_id' => $product->pivot->product_feature_value_id,
                ];
            })
            ->values()
            ->toArray();

        // ساخت اطلاعات محصولات متغیر
        $variableProducts = [];

        foreach ($products as $product) {
            $features = DB::table('product_features')
                ->where('product_id', $product->id)
                ->orderBy('sort_order')
                ->get();

            if ($features->isEmpty()) {
                continue;
            }

            $featureIds = $features->pluck('id')->toArray();

            $values = DB::table('product_feature_values')
                ->whereIn('product_feature_id', $featureIds)
                ->orderBy('sort_order')
                ->get();

            $variableProducts[$product->id] = [
                'title' => $product->title,
                'weight' => (float) ($product->weight ?? 0),
                'features' => $this->buildPackFeatureNodes(
                    $features,
                    $values,
                    null
                ),
            ];
        }
        // محاسبه درصد تخفیف پک
        if ($pack->secondary_price && $pack->primary_price > 0) {
            $compare = $pack->primary_price - $pack->secondary_price;
            $x = $compare / $pack->primary_price;
            $pack->percent = intval($x * 100);
        } else {
            $pack->percent = 0;
        }
        return view('admin.pack.edit', [
            'setting' => $setting,
            'pack' => $pack,
            'products' => $products,
            'selectedProductIds' => $selectedProductIds,
            'selectedVariantIds' => $selectedVariantIds,
            'variableProducts' => $variableProducts,
        ]);
    }

    public function update(Request $request, pack $pack)
    {
        // 1. اعتبارسنجی اطلاعات فرم
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'main_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120'
            ],
            'remove_main_image' => ['nullable', 'boolean'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => [
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120'
            ],
            'product_items' => ['required', 'array', 'min:1'],
            'product_items.*.product_id' => [
                'required',
                'integer',
                'exists:products,id'
            ],
            'product_items.*.product_feature_value_id' => [
                'nullable',
                'integer'
            ],
        ]);

        // dd($request->all(), $validated);

        $items = $validated['product_items'];

        // 2. بررسی محصولات و ترکیب‌های انتخاب‌شده
        $usedCombinations = [];

        foreach ($items as $index => $item) {
            $productId = (int) $item['product_id'];
            $valueId = $item['product_feature_value_id'] ?? null;

            // بررسی متغیر بودن محصول
            $hasFeatures = DB::table('product_features')
                ->where('product_id', $productId)
                ->exists();

            // محصول ثابت نباید ترکیب داشته باشد
            if (!$hasFeatures && $valueId !== null) {
                return back()->withInput()->withErrors([
                    "product_items.$index.product_feature_value_id" =>
                        'برای محصول ساده امکان انتخاب ترکیب وجود ندارد.'
                ]);
            }

            // محصول متغیر حتماً باید ترکیب داشته باشد
            if ($hasFeatures && $valueId === null) {
                return back()->withInput()->withErrors([
                    "product_items.$index.product_feature_value_id" =>
                        'برای محصول متغیر باید یک ترکیب انتخاب کنید.'
                ]);
            }

            if ($valueId !== null) {
                $valueId = (int) $valueId;

                // بررسی تعلق ترکیب به محصول انتخاب‌شده
                $validValue = DB::table('product_feature_values')
                    ->join(
                        'product_features',
                        'product_features.id',
                        '=',
                        'product_feature_values.product_feature_id'
                    )
                    ->where('product_feature_values.id', $valueId)
                    ->where('product_features.product_id', $productId)
                    ->exists();

                // بررسی نداشتن زیرشاخه
                $hasChildren = DB::table('product_features')
                    ->where('parent_value_id', $valueId)
                    ->exists();

                if (!$validValue || $hasChildren) {
                    return back()->withInput()->withErrors([
                        "product_items.$index.product_feature_value_id" =>
                            'ترکیب انتخاب‌شده معتبر نیست.'
                    ]);
                }

                // جلوگیری از انتخاب ترکیب تکراری
                $combinationKey = $productId . '-' . $valueId;

                if (isset($usedCombinations[$combinationKey])) {
                    return back()->withInput()->withErrors([
                        "product_items.$index.product_feature_value_id" =>
                            'این ترکیب قبلاً انتخاب شده است.'
                    ]);
                }

                $usedCombinations[$combinationKey] = true;
            }
        }

        // 3. نگهداری مسیر تصاویر قبلی برای حذف پس از ذخیره موفق
        $oldMainImage = $pack->image;
        $oldGalleryImages = [];

        // 4. ذخیره تصویر اصلی جدید
        $mainImagePath = null;

        if ($request->hasFile('main_image')) {
            $mainImagePath = $request
                ->file('main_image')
                ->store('productPack', 'public');
        }

        // 5. ذخیره اطلاعات پک و محصولات داخل تراکنش
        DB::transaction(function () use (
            $request,
            $validated,
            $items,
            $pack,
            $mainImagePath,
            &$oldGalleryImages
        ) {
            // به‌روزرسانی اطلاعات پک
            $pack->title = $validated['title'];
            $pack->summary = $validated['summary'] ?? null;
            $pack->description = $validated['description'] ?? null;
            $pack->primary_price = $validated['price'] ?? null;
            $pack->secondary_price = $validated['discount'] ?? null;
            $pack->weight = $validated['weight'] ?? 0;
            $pack->is_active = $request->has('is_active') ? 1 : 0;

            // اگر تصویر جدید ارسال شده باشد، جایگزین تصویر قبلی می‌شود
            if ($mainImagePath) {
                $pack->image = $mainImagePath;
            }
            // اگر کاربر درخواست حذف تصویر داده باشد
            elseif ($request->boolean('remove_main_image')) {
                $pack->image = null;
            }

            $pack->save();

            // حذف محصولات قبلی از جدول واسط
            product_pack::where('pack_id', $pack->id)->delete();

            // ثبت مجدد تمام محصولات و ترکیب‌های انتخاب‌شده
            foreach ($items as $item) {
                $valueId = $item['product_feature_value_id'] ?? null;

                product_pack::create([
                    'pack_id' => $pack->id,
                    'product_id' => (int) $item['product_id'],
                    'product_feature_value_id' => $valueId ?: null,
                ]);
            }

            // اگر تصاویر گالری جدید ارسال شده باشند،
            // گالری قبلی جایگزین می‌شود
            if ($request->hasFile('gallery')) {
                $oldGalleryImages = packGallery::where('pack_id', $pack->id)
                    ->pluck('image')
                    ->toArray();

                packGallery::where('pack_id', $pack->id)->delete();

                foreach ($request->file('gallery') as $image) {
                    $imagePath = $image->store('productPack', 'public');

                    packGallery::create([
                        'pack_id' => $pack->id,
                        'image' => $imagePath,
                    ]);
                }
            }
        });

        // 6. حذف تصویر اصلی قبلی، در صورت جایگزینی یا حذف
        if (
            $oldMainImage &&
            ($mainImagePath || $request->boolean('remove_main_image'))
        ) {
            Storage::disk('public')->delete($oldMainImage);
        }

        // 7. حذف تصاویر گالری قبلی
        foreach ($oldGalleryImages as $image) {
            Storage::disk('public')->delete($image);
        }

        return to_route('pack.list');
    }

    public function delete(Pack $pack)
    {
        if(count($pack->gallery)){
            foreach ($pack->gallery as $gallery) {
                Storage::disk('public')->delete($gallery->image);
            }
            $pack->gallery()->delete();
        }
        $pack->products()->detach();


        if ($pack->image) {
            Storage::disk('public')->delete($pack->image);
        }

        $pack->delete();

        return to_route('pack.list');
    }

    public function findPack(pack $pack)
    {
        if (!$pack->image) {
            $pack->image = 'default.png';
        }
        return response()->json($pack);
    }

    public function index()
    {
        $setting = HomeSetting::document();
        $packs = pack::all();
        return view('user.pack.list', ['setting' => $setting, 'packs' => $packs]);
    }
}
