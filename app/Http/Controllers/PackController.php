<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\brand;
use App\Models\carts;
use App\Models\category;
use App\Models\pack;
use App\Models\packGallery;
use App\Models\product;
use App\Models\product_pack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PackController extends Controller
{
    public function create()
    {
        $products = product::all();

        $variableProducts = $this->buildVariableProducts($products);

        $setting = homeSetting::document();

        $categories = category::where('parent_id', 0)
            ->with('children')
            ->get();

        $brands = brand::all();

        return view('admin.pack.create', [
            'setting' => $setting,
            'products' => $products,
            'variableProducts' => $variableProducts,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    /**
     * ساخت اطلاعات محصولات متغیر (برای create و edit مشترک است).
     * وزن محصول هم اضافه شده تا اگر ترکیب وزن نداشت، جایگزین (fallback) شود.
     */
    private function buildVariableProducts($products)
    {
        $variableProducts = [];

        foreach ($products as $product) {
            $features = DB::table('product_features')
                ->where('product_id', $product->id)
                ->orderBy('sort_order')
                ->get();

            // اگر محصول ویژگی نداشت، محصول ثابت است
            if ($features->isEmpty()) {
                continue;
            }

            $values = DB::table('product_feature_values')
                ->whereIn('product_feature_id', $features->pluck('id'))
                ->orderBy('sort_order')
                ->get();

            $variableProducts[$product->id] = [
                'title' => $product->title,
                'weight' => (float) ($product->weight ?? 0),
                'features' => $this->buildPackFeatureNodes($features, $values, null),
            ];
        }

        return $variableProducts;
    }

    private function buildPackFeatureNodes($features, $values, $parentValueId = null)
    {
        $result = [];

        // null و 0 هر دو یعنی «ریشه»
        $parentValueId = (int) ($parentValueId ?? 0);

        foreach ($features as $feature) {
            // فقط ویژگی‌هایی که والدشان با مقدار فعلی برابر است
            if ((int) ($feature->parent_value_id ?? 0) !== $parentValueId) {
                continue;
            }

            $featureValues = [];

            foreach ($values as $value) {
                if ($value->product_feature_id != $feature->id) {
                    continue;
                }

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

    /* ------------------------------------------------------------------
     |  ابزارهای مشترک store / update
     | ------------------------------------------------------------------ */

    /**
     * اعداد فارسی/عربی را به لاتین تبدیل می‌کند.
     * (فیلد وزن کلاس in-fa دارد و ممکن است «۲.۵» ارسال شود که قانون numeric آن را رد می‌کند)
     */
    private function toLatinDigits($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        return str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹',
             '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩',
             '٫', '٬', '،', ','],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
             '0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
             '.', '', '', ''],
            $value
        );
    }

    private function normalizeNumbers(Request $request)
    {
        foreach (['price', 'discount', 'weight'] as $field) {
            if ($request->has($field)) {
                $request->merge([$field => $this->toLatinDigits($request->input($field))]);
            }
        }

        $items = $request->input('product_items');

        if (is_array($items)) {
            foreach ($items as $i => $item) {
                foreach (['product_id', 'product_feature_value_id', 'quantity'] as $field) {
                    if (isset($item[$field])) {
                        $items[$i][$field] = $this->toLatinDigits($item[$field]);
                    }
                }
            }

            $request->merge(['product_items' => $items]);
        }
    }

    private function validatePack(Request $request)
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            // قبلاً max:100 بود؛ چون وزن پک جمع (وزن × تعداد) همه‌ی محصولات است
            // خیلی راحت از ۱۰۰ بیشتر می‌شد و ذخیره بی‌صدا رد می‌شد.
            'weight' => ['nullable', 'numeric', 'min:0'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'product_items' => ['required', 'array', 'min:1'],
            'product_items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'product_items.*.product_feature_value_id' => ['nullable', 'integer'],
            'product_items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ], [
            'title.required' => 'عنوان پک را وارد کنید.',
            'weight.numeric' => 'وزن باید عدد باشد.',
            'price.numeric' => 'قیمت باید عدد باشد.',
            'discount.numeric' => 'تخفیف باید عدد باشد.',
            'discount.max' => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',
            'main_image.image' => 'تصویر اصلی باید عکس باشد.',
            'main_image.mimes' => 'تصویر اصلی فقط می‌تواند jpg یا png باشد.',
            'main_image.max' => 'حجم تصویر اصلی نباید بیشتر از ۵ مگابایت باشد.',
            'gallery.*.image' => 'فایل‌های گالری باید عکس باشند.',
            'gallery.*.mimes' => 'تصاویر گالری فقط می‌توانند jpg یا png باشند.',
            'gallery.*.max' => 'حجم هر تصویر گالری نباید بیشتر از ۵ مگابایت باشد.',
            'product_items.required' => 'حداقل یک محصول برای پک انتخاب کنید.',
            'product_items.*.product_id.exists' => 'یکی از محصولات انتخاب‌شده وجود ندارد.',
            'product_items.*.quantity.min' => 'تعداد هر محصول باید حداقل ۱ باشد.',
        ]);
    }

    /**
     * بررسی ترکیب‌ها: محصول ساده بدون ترکیب، محصول متغیر با یک ترکیب نهایی (برگ)،
     * و بدون تکرار.
     */
    private function validateItems(array $items)
    {
        $used = [];

        foreach ($items as $index => $item) {
            $productId = (int) $item['product_id'];
            $valueId = isset($item['product_feature_value_id']) && $item['product_feature_value_id'] !== ''
                ? (int) $item['product_feature_value_id']
                : null;

            $field = "product_items.$index.product_feature_value_id";

            $hasFeatures = DB::table('product_features')
                ->where('product_id', $productId)
                ->exists();

            if (!$hasFeatures && $valueId !== null) {
                throw ValidationException::withMessages([
                    $field => 'برای محصول ساده امکان انتخاب ترکیب وجود ندارد.',
                ]);
            }

            if ($hasFeatures && $valueId === null) {
                throw ValidationException::withMessages([
                    $field => 'برای محصول متغیر باید یک ترکیب انتخاب کنید.',
                ]);
            }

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

                // آیا این ترکیب زیرشاخه‌ی دیگری دارد؟ (باید ترکیب نهایی باشد)
                $hasChildren = DB::table('product_features')
                    ->where('parent_value_id', $valueId)
                    ->exists();

                if (!$validValue || $hasChildren) {
                    throw ValidationException::withMessages([
                        $field => 'ترکیب انتخاب‌شده معتبر نیست.',
                    ]);
                }
            }

            // جلوگیری از تکرار (هم ترکیب متغیر، هم محصول ثابت)
            $key = $productId . '-' . ($valueId ?? 'fixed');

            if (isset($used[$key])) {
                throw ValidationException::withMessages([
                    $field => 'این محصول/ترکیب قبلاً در پک انتخاب شده است.',
                ]);
            }

            $used[$key] = true;
        }
    }

    /**
     * فرم «تخفیف (٪)» است ولی بقیه‌ی کدها (list / single / edit) secondary_price را
     * «قیمت بعد از تخفیف» حساب می‌کنند. قبلاً درصد خام (مثلاً 20) در secondary_price
     * ذخیره می‌شد و درصد تخفیف نمایش‌داده‌شده تقریباً ۱۰۰٪ می‌شد.
     */
    private function discountToSecondaryPrice($price, $discountPercent)
    {
        $price = (float) $price;
        $discountPercent = (float) $discountPercent;

        if ($price <= 0 || $discountPercent <= 0) {
            return null;
        }

        return (int) round($price * (1 - $discountPercent / 100));
    }

    private function deleteFiles(array $paths)
    {
        foreach ($paths as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    public function store(Request $request)
    {
        $this->normalizeNumbers($request);

        $validated = $this->validatePack($request);
        $items = $validated['product_items'];

        $this->validateItems($items);

        // فایل‌هایی که در این درخواست ذخیره می‌شوند؛ اگر تراکنش شکست خورد پاک می‌شوند
        $uploaded = [];

        try {
            DB::transaction(function () use ($validated, $items, $request, &$uploaded) {
                $mainImagePath = null;

                if ($request->hasFile('main_image')) {
                    $mainImagePath = $request->file('main_image')->store('productPack', 'public');
                    $uploaded[] = $mainImagePath;
                }

                $packId = pack::insertGetId([
                    'title' => $validated['title'],
                    'summary' => $validated['summary'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'primary_price' => $validated['price'] ?? null,
                    'secondary_price' => $this->discountToSecondaryPrice(
                        $validated['price'] ?? 0,
                        $validated['discount'] ?? 0
                    ),
                    'image' => $mainImagePath,
                    'quantity' => $request->quantity,
                    'weight' => $validated['weight'] ?? 0,
                    'is_active' => $request->boolean('is_active') ? 1 : 0,
                    'show_in_home' => $request->boolean('show_in_home') ? 1 : 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // forceCreate: به $fillable مدل وابسته نیست
                foreach ($items as $item) {
                    product_pack::forceCreate([
                        'pack_id' => $packId,
                        'product_id' => $item['product_id'],
                        'product_feature_value_id' => !empty($item['product_feature_value_id'])
                            ? $item['product_feature_value_id']
                            : null,
                        'quantity' => $item['quantity'],
                    ]);
                }

                if ($request->hasFile('gallery')) {
                    foreach ($request->file('gallery') as $image) {
                        $imagePath = $image->store('productPack', 'public');
                        $uploaded[] = $imagePath;

                        packGallery::forceCreate([
                            'pack_id' => $packId,
                            'image' => $imagePath,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            $this->deleteFiles($uploaded);

            report($e);

            return back()->withInput()->withErrors([
                'store' => 'ذخیره پک با خطا مواجه شد: ' . $e->getMessage(),
            ]);
        }

        return to_route('pack.list')->with('success', 'پک با موفقیت ثبت شد.');
    }

    public function single(pack $pack)
    {
        $setting = homeSetting::document();

        $pack->load('gallery');

        // محصولات داخل پک را مستقیم از جدول product_packs می‌خوانیم
        $rows = product_pack::where('pack_id', $pack->id)->get();

        $products = product::with('media')
            ->whereIn('id', $rows->pluck('product_id')->unique())
            ->get()
            ->keyBy('id');

        $items = [];
        $itemsTotal = 0;     // مجموع قیمت اقلام اگر جداگانه خریده شوند
        $totalQuantity = 0;  // مجموع تعداد همه‌ی اقلام
        $totalWeight = 0;    // مجموع وزن اقلام

        foreach ($rows as $row) {
            $product = $products->get($row->product_id);

            if (!$product) {
                continue;
            }

            $quantity = max(1, (int) $row->quantity);

            // تصویر اصلی محصول
            $image = 'default.png';

            foreach ($product->media as $media) {
                if ($media->is_main) {
                    $image = $media->media_path;
                    break;
                }
            }

            $attributes = [];
            $unitPrice = (float) ($product->secondary_price ?: $product->primary_price ?: 0);
            $unitOriginalPrice = (float) ($product->primary_price ?: 0);
            $unitWeight = (float) ($product->weight ?? 0);

            // محصول متغیر: ترکیب انتخاب‌شده، قیمت و وزن همان ترکیب
            if (!empty($row->product_feature_value_id)) {
                $value = DB::table('product_feature_values')
                    ->where('id', $row->product_feature_value_id)
                    ->first();

                if ($value) {
                    $attributes = $this->variantPath($value->id);
                    $unitOriginalPrice = (float) ($value->original_price ?? 0);
                    $unitPrice = (float) ($value->special_price ?: $value->original_price ?: 0);
                    $unitWeight = (float) ($value->weight ?? $product->weight ?? 0);
                }
            }

            $items[] = [
                'id' => $product->id,
                'title' => $product->title,
                'image' => $image,
                'attributes' => $attributes,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'unit_original_price' => $unitOriginalPrice,
                'line_total' => $unitPrice * $quantity,
                'unit_weight' => $unitWeight,
            ];

            $itemsTotal += $unitPrice * $quantity;
            $totalQuantity += $quantity;
            $totalWeight += $unitWeight * $quantity;
        }

        // درصد تخفیف پک
        if ($pack->secondary_price && $pack->primary_price > 0) {
            $compare = $pack->primary_price - $pack->secondary_price;
            $pack->percent = intval(($compare / $pack->primary_price) * 100);
        } else {
            $pack->percent = 0;
        }

        if (!$pack->image) {
            $pack->image = 'default.png';
        }

        // قیمت نهایی پک و میزان صرفه‌جویی نسبت به خرید جداگانه
        $packPrice = (float) ($pack->secondary_price ?: $pack->primary_price ?: 0);
        $saving = max(0, $itemsTotal - $packPrice);

        // وزن پک: اگر ثبت شده همان، وگرنه جمع وزن اقلام
        // $stock = $this->packStock($pack, $rows);
        $stock = $pack->is_active ? (int) $pack->quantity : 0;

        $weight = (float) ($pack->weight ?: $totalWeight);
        $weightLabel = rtrim(rtrim(number_format($weight, 3, '.', ''), '0'), '.');

        $cart = null;

        if (Auth::check()) {
            $cart = carts::where('user_id', Auth::id())
                ->where('pack_id', $pack->id)
                ->whereNull('order_id')
                ->first();
        }

        return view('user.pack.single', [
            'setting' => $setting,
            'pack' => $pack,
            'cart' => $cart,
            'items' => $items,
            'itemsTotal' => $itemsTotal,
            'totalQuantity' => $totalQuantity,
            'saving' => $saving,
            'weightLabel' => $weightLabel,
            'stock' => $stock,
            'packPrice' => $packPrice,
        ]);
    }

    /**
     * موجودیِ پک = چند «پک کامل» را می‌توان با موجودی فعلی محصولات ساخت.
     * برای هر قلم: موجودی ÷ تعداد در پک (رو به پایین)، و کمترینِ آن‌ها موجودی پک است.
     * محصول ثابت از products.count و محصول متغیر از product_feature_values.count خوانده می‌شود.
     * پک غیرفعال یا بدون قلم، موجودی ۰ دارد.
     */
    private function packStock($pack, $rows = null)
    {
        if (!$pack->is_active) {
            return 0;
        }

        $rows = $rows ?? product_pack::where('pack_id', $pack->id)->get();

        if ($rows->isEmpty()) {
            return 0;
        }

        $stock = null;

        foreach ($rows as $row) {
            $quantity = max(1, (int) $row->quantity);

            if (!empty($row->product_feature_value_id)) {
                $available = (int) DB::table('product_feature_values')
                    ->where('id', $row->product_feature_value_id)
                    ->value('count');
            } else {
                $available = (int) DB::table('products')
                    ->where('id', $row->product_id)
                    ->value('count');
            }

            $possible = intdiv(max(0, $available), $quantity);

            $stock = $stock === null ? $possible : min($stock, $possible);
        }

        return (int) $stock;
    }

    /**
     * مسیر کامل یک ترکیب، مثلاً [رنگ: قرمز] → [سایز: L]
     * از مقدار نهایی به سمت والدها بالا می‌رویم (parent_value_id).
     */
    private function variantPath($valueId)
    {
        $path = [];
        $guard = 0;

        while ($valueId && $guard++ < 10) {
            $value = DB::table('product_feature_values')->where('id', $valueId)->first();

            if (!$value) {
                break;
            }

            $feature = DB::table('product_features')->where('id', $value->product_feature_id)->first();

            if (!$feature) {
                break;
            }

            array_unshift($path, [
                'feature' => $feature->name,
                'value' => $value->name,
            ]);

            $valueId = $feature->parent_value_id;
        }

        return $path;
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

    public function edit(Pack $pack)
    {
        // تنظیمات صفحه
        $setting = homeSetting::document();

        // دریافت محصولات و گالری پک
        $pack->load(['products', 'gallery']);

        // دریافت تمام محصولات
        $products = product::with(['media', 'categories'])->get();

        // آماده‌سازی اطلاعات محصولات
        foreach ($products as $product) {
            $product->image = 'default.png';

            foreach ($product->media as $media) {
                if ($media->is_main) {
                    $product->image = $media->media_path;
                    break;
                }
            }

            // محاسبه درصد تخفیف
            if ($product->secondary_price && $product->primary_price > 0) {
                $compare = $product->primary_price - $product->secondary_price;

                $product->percent = intval(($compare / $product->primary_price) * 100);
            } else {
                $product->percent = 0;
            }
        }

        // آرایه محصولات ثابت انتخاب‌شده
        $selectedProductIds = [];

        // تعداد محصولات ثابت
        $selectedProductQuantities = [];

        // ترکیب‌های متغیر انتخاب‌شده
        $selectedVariantIds = [];

        // محصولات داخل پک را مستقیم از جدول product_packs می‌خوانیم
        // (به withPivot در مدل pack وابسته نیست؛ تعداد و ترکیب همیشه درست می‌آید)
        $packRows = product_pack::where('pack_id', $pack->id)->get();

        foreach ($packRows as $row) {
            if (empty($row->product_feature_value_id)) {
                // محصول ثابت
                $selectedProductIds[] = (int) $row->product_id;

                $selectedProductQuantities[$row->product_id] = (int) $row->quantity;
            } else {
                // محصول متغیر
                $selectedVariantIds[] = [
                    'product_id' => (int) $row->product_id,
                    'product_feature_value_id' => (int) $row->product_feature_value_id,
                    'quantity' => (int) $row->quantity,
                ];
            }
        }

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

            $featureIds = [];

            foreach ($features as $feature) {
                $featureIds[] = $feature->id;
            }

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

            $pack->percent = intval(($compare / $pack->primary_price) * 100);
        } else {
            $pack->percent = 0;
        }

        // دریافت دسته‌بندی‌ها
        $categories = category::where('parent_id', 0)
            ->with('children')
            ->get();

        // دریافت برندها
        $brands = brand::all();

        // ارسال اطلاعات به صفحه ویرایش
        return view('admin.pack.edit', [
            'setting' => $setting,
            'pack' => $pack,
            'products' => $products,
            'selectedProductIds' => $selectedProductIds,
            'selectedProductQuantities' => $selectedProductQuantities,
            'selectedVariantIds' => $selectedVariantIds,
            'variableProducts' => $variableProducts,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    public function update(Request $request, Pack $pack)
    {
        $this->normalizeNumbers($request);

        $validated = $this->validatePack($request);
        $items = $validated['product_items'];

        $this->validateItems($items);

        $uploaded = [];       // فایل‌های جدید (در صورت خطا پاک می‌شوند)
        $toDeleteAfter = [];  // فایل‌های قدیمی (فقط بعد از موفقیت پاک می‌شوند)

        try {
            DB::transaction(function () use ($validated, $items, $request, $pack, &$uploaded, &$toDeleteAfter) {
                $pack->title = $validated['title'];
                $pack->summary = $validated['summary'] ?? null;
                $pack->description = $validated['description'] ?? null;
                $pack->primary_price = $validated['price'] ?? null;
                $pack->secondary_price = $this->discountToSecondaryPrice(
                    $validated['price'] ?? 0,
                    $validated['discount'] ?? 0
                );
                $pack->weight = $validated['weight'] ?? 0;
                $pack->quantity = $request->quantity;
                $pack->is_active = $request->boolean('is_active') ? 1 : 0;
                $pack->show_in_home = $request->boolean('show_in_home') ? 1 : 0;

                // اول حذف تصویر اصلی (اگر درخواست شده)، بعد آپلود جدید
                if ($request->remove_main_image == 1 && $pack->image) {
                    $toDeleteAfter[] = $pack->image;
                    $pack->image = null;
                }

                if ($request->hasFile('main_image')) {
                    if ($pack->image) {
                        $toDeleteAfter[] = $pack->image;
                    }

                    $fullName = time() . '_' . $request->file('main_image')->getClientOriginalName();

                    $path = $request->file('main_image')->storeAs('productPack', $fullName, 'public');
                    $uploaded[] = $path;

                    $pack->image = $path;
                }

                $pack->save();

                // جایگزینی محصولات پک (داخل تراکنش؛ اگر ثبت جدید خطا بدهد، قبلی‌ها حفظ می‌شوند)
                product_pack::where('pack_id', $pack->id)->delete();

                foreach ($items as $item) {
                    product_pack::forceCreate([
                        'pack_id' => $pack->id,
                        'product_id' => $item['product_id'],
                        'product_feature_value_id' => !empty($item['product_feature_value_id'])
                            ? $item['product_feature_value_id']
                            : null,
                        'quantity' => $item['quantity'],
                    ]);
                }

                // جایگزینی گالری (فقط اگر تصویر جدید آپلود شده باشد)
                if ($request->hasFile('gallery')) {
                    foreach ($pack->gallery as $gallery) {
                        $toDeleteAfter[] = $gallery->image;
                    }

                    packGallery::where('pack_id', $pack->id)->delete();

                    foreach ($request->file('gallery') as $image) {
                        $fullName = time() . '_' . $image->getClientOriginalName();

                        $path = $image->storeAs('productPack', $fullName, 'public');
                        $uploaded[] = $path;

                        packGallery::forceCreate([
                            'pack_id' => $pack->id,
                            'image' => $path,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            $this->deleteFiles($uploaded);

            report($e);

            return back()->withInput()->withErrors([
                'update' => 'ویرایش پک با خطا مواجه شد: ' . $e->getMessage(),
            ]);
        }

        // فایل‌های قدیمی فقط بعد از موفقیت کامل پاک می‌شوند
        $this->deleteFiles($toDeleteAfter);

        return to_route('pack.list')->with('success', 'پک با موفقیت ویرایش شد.');
    }

    public function delete(Pack $pack)
    {
        if (count($pack->gallery)) {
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
        $data = $pack->toArray();

        $data['image'] = $pack->image ?: 'default.png';
        $data['weight'] = (float) ($pack->weight ?? 0);

        // موجودی واقعی پک (ستون count در جدول packs در فرم ساخت مقداردهی نمی‌شود)
        // $data['count'] = $this->packStock($pack);
        $data['count'] = $pack->is_active ? (int) $pack->quantity : 0;

        return response()->json($data);
    }

    public function index()
    {
        $setting = HomeSetting::document();
        $packs = pack::all();
        return view('user.pack.list', ['setting' => $setting, 'packs' => $packs]);
    }
}
