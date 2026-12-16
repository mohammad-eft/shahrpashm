<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\carts;
use App\Models\pack;
use App\Models\packGallery;
use App\Models\product;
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

    public function edit(Pack $pack)
    {
        $setting = HomeSetting::document();

        $pack->load(['products', 'gallery']);

        $products = Product::with('media')->get();

        $selectedProductIds = $pack->products->pluck('id')->toArray();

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

        if (!$pack->image) {
            $pack->image = 'default.png';
        }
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
        ]);
    }

    public function update(Request $request, pack $pack)
    {
        $pack->title = $request->title;
        $pack->summary = $request->summary;
        $pack->description = $request->description;
        if (isset($request->product)) {
            product_pack::where('pack_id', $pack->id)->delete();
            foreach ($request->product as $productId) {
                product_pack::create([
                    'product_id' => $productId,
                    'pack_id' => $pack->id
                ]);
            }
        }
        if (isset($request->main_image)) {
            if ($pack->image) {
                Storage::disk('public')->delete($pack->image);
            }
            $name = $request->main_image->getClientOriginalName();
            $fullName = time() . '_' . $name;
            $path = $request->main_image->storeAs('productPack', $fullName, 'public');
            $pack->image = $path;
        }
        $pack->primary_price = $request->price;
        $pack->secondary_price = $request->discount;
        $pack->is_active = isset($request->is_active) ? 1 : 0;
        if (isset($request->gallery)) {
            if (count($pack->gallery)) {
                foreach ($pack->gallery as $g) {
                    Storage::disk('public')->delete($g->image);
                }
                packGallery::where('pack_id', $pack->id)->delete();
            }
            foreach ($request->gallery as $gallery) {
                $gName = $gallery->getClientOriginalName();
                $fullGName = time() . '_' . $gName;
                $gPath = $gallery->storeAs('productPack', $fullGName, 'public');
                packGallery::create([
                    'image' => $gPath,
                    'pack_id' => $pack->id
                ]);
            }
        }
        $pack->save();
        return to_route('pack.list');
    }

    public function delete(pack $pack)
    {
        if (count($pack->gallery)) {
            foreach ($pack->gallery as $g) {
                Storage::disk('public')->delete($g->image);
            }
            packGallery::where('pack_id', $pack->id)->delete();
        }
        if ($pack->image) {
            Storage::disk('public')->delete($pack->image);
        }
        $pack->products()->detach();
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
