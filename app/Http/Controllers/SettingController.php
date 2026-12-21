<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\category;
use App\Models\pack;
use App\Models\product;
use App\Models\setting;
use App\Models\main_story;
use App\Models\favorite_product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Log;
class SettingController extends Controller
{
    private function resolveDefaultVariant(array $nodes): array
    {
        $result = [
            'has_price' => false,
            'value_ids' => [],
            'primary_price' => null,
            'secondary_price' => null,
            'count' => 0,
        ];

        foreach ($nodes as $node) {
            $values = collect($node['values']);
            $value = $values->firstWhere('is_default', true) ?? $values->first();

            if (!$value) {
                continue;
            }

            $result['value_ids'][] = $value['id'];

            if ($value['original_price'] !== null) {
                $result['has_price'] = true;
                $result['primary_price'] = $value['original_price'];
                $result['secondary_price'] = $value['special_price'];
                $result['count'] = $value['count'];
            }

            if (!empty($value['children'])) {
                $child = $this->resolveDefaultVariant($value['children']);

                $result['value_ids'] = array_merge($result['value_ids'], $child['value_ids']);

                if ($child['has_price']) {
                    $result['has_price'] = true;
                    $result['primary_price'] = $child['primary_price'];
                    $result['secondary_price'] = $child['secondary_price'];
                    $result['count'] = $child['count'];
                }
            }
        }

        return $result;
    }

    private function applyDefaultVariant($product): void
    {
        $tree = $this->buildProductFeatureTree((int) $product->id);
        $product->setAttribute('product_features', $tree);

        $variant = $this->resolveDefaultVariant($tree);

        if ($variant['has_price']) {
            // فقط روی مدل در حافظه؛ هیچ‌وقت save نکن
            $product->primary_price = $variant['primary_price'];
            $product->secondary_price = $variant['secondary_price'];
            $product->count = $variant['count'];
        }

        $product->setAttribute('default_value_ids', $variant['value_ids']);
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

    public function headerSettings()
    {
        $logo = setting::where('meta_key', 'logo')->first();
        $heroBanner = setting::where('meta_key', 'heroBanner')->first();
        $heroTitle = setting::where('meta_key', 'heroTitle')->first();
        $heroSubtitle = setting::where('meta_key', 'heroSubtitle')->first();
        $heroPrimaryButton = setting::where('meta_key', 'heroPrimaryButton')->first();
        $heroPrimaryButtonLink = setting::where('meta_key', 'heroPrimaryButtonLink')->first();
        $heroSecondaryButton = setting::where('meta_key', 'heroSecondaryButton')->first();
        $heroSecondaryButtonLink = setting::where('meta_key', 'heroSecondaryButtonLink')->first();
        $setting = homeSetting::document();
        return view('admin.setting.header', [
            'setting' => $setting,
            'logo' => $logo,
            'heroBanner' => $heroBanner,
            'heroTitle' => $heroTitle,
            'heroSubtitle' => $heroSubtitle,
            'heroPrimaryButton' => $heroPrimaryButton,
            'heroPrimaryButtonLink' => $heroPrimaryButtonLink,
            'heroSecondaryButton' => $heroSecondaryButton,
            'heroSecondaryButtonLink' => $heroSecondaryButtonLink
        ]);
    }

    public function storeHeaderSetting(Request $request)
    {
        $settings = $request->setting;
        foreach ($settings as $key => $value) {
            if ($key == 'logo' || $key == 'heroBanner') {
                $name = $value->getClientOriginalName();
                $fullName = time() . '_' . $name;
                $path = $value->storeAs('settings', $fullName, 'public');
                $value = $path;
            }
            $value && setting::upsert(['meta_key' => $key, 'meta_value' => $value], ['meta_key'], ['meta_value']);
        }
        return redirect()->back();
    }

    public function bannerSettings()
    {
        $topBanner = setting::where('meta_key', 'topBanner')->first();
        $topBannerLink = setting::where('meta_key', 'topBannerLink')->first();
        $secondBanner = setting::where('meta_key', 'secondBanner')->first();
        $secondBannerTitle = setting::where('meta_key', 'secondBannerTitle')->first();
        $secondBannerSubtitle = setting::where('meta_key', 'secondBannerSubtitle')->first();
        $secondBannerButton = setting::where('meta_key', 'secondBannerButton')->first();
        $secondBannerButtonLink = setting::where('meta_key', 'secondBannerButtonLink')->first();
        $rightBanner = setting::where('meta_key', 'rightBanner')->first();
        $rightBannerLink = setting::where('meta_key', 'rightBannerLink')->first();
        $leftBanner = setting::where('meta_key', 'leftBanner')->first();
        $leftBannerTitle = setting::where('meta_key', 'leftBannerTitle')->first();
        $leftBannerSubtitle = setting::where('meta_key', 'leftBannerSubtitle')->first();
        $leftBannerButton = setting::where('meta_key', 'leftBannerButton')->first();
        $leftBannerButtonLink = setting::where('meta_key', 'leftBannerButtonLink')->first();

        $setting = homeSetting::document();
        return view('admin.setting.banner', [
            'setting' => $setting,
            'topBanner' => $topBanner,
            'topBannerLink' => $topBannerLink,
            'secondBanner' => $secondBanner,
            'secondBannerTitle' => $secondBannerTitle,
            'secondBannerSubtitle' => $secondBannerSubtitle,
            'secondBannerButton' => $secondBannerButton,
            'secondBannerButtonLink' => $secondBannerButtonLink,
            'rightBanner' => $rightBanner,
            'rightBannerLink' => $rightBannerLink,
            'leftBanner' => $leftBanner,
            'leftBannerTitle' => $leftBannerTitle,
            'leftBannerSubtitle' => $leftBannerSubtitle,
            'leftBannerButton' => $leftBannerButton,
            'leftBannerButtonLink' => $leftBannerButtonLink,
        ]);
    }

    public function storeBanners(Request $request)
    {
        $settings = $request->setting;
        foreach ($settings as $key => $value) {
            if ($key == 'topBanner' || $key == 'secondBanner' || $key == 'rightBanner' || $key == 'leftBanner') {
                $name = $value->getClientOriginalName();
                $fullName = time() . '_' . $name;
                $path = $value->storeAs('settings', $fullName, 'public');
                $value = $path;
            }
            $value && setting::upsert(['meta_key' => $key, 'meta_value' => $value], ['meta_key'], ['meta_value']);
        }
        return redirect()->back();
    }

    public function cardSettings()
    {
        $twoCardsRightTitle = setting::where('meta_key', 'twoCardsRightTitle')->first();
        $twoCardsRightSubtitle = setting::where('meta_key', 'twoCardsRightSubtitle')->first();
        $twoCardsRightImage = setting::where('meta_key', 'twoCardsRightImage')->first();
        $twoCardsRightButton = setting::where('meta_key', 'twoCardsRightButton')->first();
        $twoCardsRightButtonLink = setting::where('meta_key', 'twoCardsRightButtonLink')->first();
        $twoCardsLeftTitle = setting::where('meta_key', 'twoCardsLeftTitle')->first();
        $twoCardsLeftSubtitle = setting::where('meta_key', 'twoCardsLeftSubtitle')->first();
        $twoCardsLeftImage = setting::where('meta_key', 'twoCardsLeftImage')->first();
        $twoCardsLeftButton = setting::where('meta_key', 'twoCardsLeftButton')->first();
        $twoCardsLeftButtonLink = setting::where('meta_key', 'twoCardsLeftButtonLink')->first();
        $twoCardsSectionTitle = setting::where('meta_key', 'twoCardsSectionTitle')->first();  // "برای خودت می‌خری یا هدیه؟"
        $twoCardsSectionLinkUrl = setting::where('meta_key', 'twoCardsSectionLinkUrl')->first();  // "مشاهده همه →"
        $twoCardsSectionLinkText = setting::where('meta_key', 'twoCardsSectionLinkText')->first();  // "مشاهده همه →"
        $setting = homeSetting::document();
        return view('admin.setting.cards', [
            'twoCardsRightTitle' => $twoCardsRightTitle,
            'setting' => $setting,
            'twoCardsRightSubtitle' => $twoCardsRightSubtitle,
            'twoCardsRightImage' => $twoCardsRightImage,
            'twoCardsRightButton' => $twoCardsRightButton,
            'twoCardsRightButtonLink' => $twoCardsRightButtonLink,
            'twoCardsLeftTitle' => $twoCardsLeftTitle,
            'twoCardsLeftSubtitle' => $twoCardsLeftSubtitle,
            'twoCardsLeftImage' => $twoCardsLeftImage,
            'twoCardsLeftButton' => $twoCardsLeftButton,
            'twoCardsLeftButtonLink' => $twoCardsLeftButtonLink,
            'twoCardsSectionTitle' => $twoCardsSectionTitle,
            'twoCardsSectionLinkUrl' => $twoCardsSectionLinkUrl,
            'twoCardsSectionLinkText' => $twoCardsSectionLinkText,
        ]);
    }

    public function cardStore(Request $request)
    {
        $settings = $request->setting;
        foreach ($settings as $key => $value) {
            if ($key == 'twoCardsRightImage' || $key == 'twoCardsLeftImage') {
                $name = $value->getClientOriginalName();
                $fullName = time() . '_' . $name;
                $path = $value->storeAs('settings', $fullName, 'public');
                $value = $path;
            }
            $value && setting::upsert(['meta_key' => $key, 'meta_value' => $value], ['meta_key'], ['meta_value']);
        }
        return redirect()->back();
    }

    public function serviceSettings()
    {
        $serviceTitle1 = setting::where('meta_key', 'serviceTitle1')->first();
        $serviceSubTitle1 = setting::where('meta_key', 'serviceSubTitle1')->first();
        $serviceImage1 = setting::where('meta_key', 'serviceImage1')->first();
        $serviceTitle2 = setting::where('meta_key', 'serviceTitle2')->first();
        $serviceSubTitle2 = setting::where('meta_key', 'serviceSubTitle2')->first();
        $serviceImage2 = setting::where('meta_key', 'serviceImage2')->first();
        $serviceTitle3 = setting::where('meta_key', 'serviceTitle3')->first();
        $serviceSubTitle3 = setting::where('meta_key', 'serviceSubTitle3')->first();
        $serviceImage3 = setting::where('meta_key', 'serviceImage3')->first();
        $serviceTitle4 = setting::where('meta_key', 'serviceTitle4')->first();
        $serviceSubTitle4 = setting::where('meta_key', 'serviceSubTitle4')->first();
        $serviceImage4 = setting::where('meta_key', 'serviceImage4')->first();
        $serviceTitle5 = setting::where('meta_key', 'serviceTitle5')->first();
        $serviceSubTitle5 = setting::where('meta_key', 'serviceSubTitle5')->first();
        $serviceImage5 = setting::where('meta_key', 'serviceImage5')->first();

        $setting = homeSetting::document();
        return view('admin.setting.services', [
            'setting' => $setting,
            'serviceTitle1' => $serviceTitle1,
            'serviceSubTitle1' => $serviceSubTitle1,
            'serviceImage1' => $serviceImage1,
            'serviceTitle2' => $serviceTitle2,
            'serviceSubTitle2' => $serviceSubTitle2,
            'serviceImage2' => $serviceImage2,
            'serviceTitle3' => $serviceTitle3,
            'serviceSubTitle3' => $serviceSubTitle3,
            'serviceImage3' => $serviceImage3,
            'serviceTitle4' => $serviceTitle4,
            'serviceSubTitle4' => $serviceSubTitle4,
            'serviceImage4' => $serviceImage4,
            'serviceTitle5' => $serviceTitle5,
            'serviceSubTitle5' => $serviceSubTitle5,
            'serviceImage5' => $serviceImage5,
        ]);
    }

    public function serviceStore(Request $request)
    {
        $settings = $request->all();
        foreach ($settings as $key => $value) {
            if ($key == 'serviceImage1' || $key == 'serviceImage2' || $key == 'serviceImage3' || $key == 'serviceImage4' || $key == 'serviceImage5') {
                $name = $value->getClientOriginalName();
                $fullName = time() . '_' . $name;
                $path = $value->storeAs('settings', $fullName, 'public');
                $value = $path;
            }
            $value && setting::upsert(['meta_key' => $key, 'meta_value' => $value], ['meta_key'], ['meta_value']);
        }
        return redirect()->back();
    }

    public function footerSettings()
    {
        $footerBrandName = setting::where('meta_key', 'footerBrandName')->first();
        $footerBrandDescription = setting::where('meta_key', 'footerBrandDescription')->first();
        $footerServicesTitle = setting::where('meta_key', 'footerServicesTitle')->first();
        $footerCategoriesTitle = setting::where('meta_key', 'footerCategoriesTitle')->first();
        $footerAboutTitle = setting::where('meta_key', 'footerAboutTitle')->first();
        $footerPhone = setting::where('meta_key', 'footerPhone')->first();
        $footerEmail = setting::where('meta_key', 'footerEmail')->first();
        $footerAddress = setting::where('meta_key', 'footerAddress')->first();
        $footerInstagram = setting::where('meta_key', 'footerInstagram')->first();
        $footerTelegram = setting::where('meta_key', 'footerTelegram')->first();
        $footerRubika = setting::where('meta_key', 'footerRubika')->first();
        $footerBale = setting::where('meta_key', 'footerBale')->first();
        $footerEitaa = setting::where('meta_key', 'footerEitaa')->first();
        $footerCopyright = setting::where('meta_key', 'footerCopyright')->first();
        $footerDesignerText = setting::where('meta_key', 'footerDesignerText')->first();
        $footerDesignerPhone = setting::where('meta_key', 'footerDesignerPhone')->first();
        $footerDesignerUrl = setting::where('meta_key', 'footerDesignerUrl')->first();
        $footerServices = setting::where('meta_key', 'footerServices')->first();
        $footerCategories = setting::where('meta_key', 'footerCategories')->first();
        $categories = category::all();

        $setting = homeSetting::document();
        return view('admin.setting.footer', [
            'setting' => $setting,
            'footerBrandName' => $footerBrandName,
            'footerBrandDescription' => $footerBrandDescription,
            'footerServicesTitle' => $footerServicesTitle,
            'footerCategoriesTitle' => $footerCategoriesTitle,
            'footerAboutTitle' => $footerAboutTitle,
            'footerPhone' => $footerPhone,
            'footerEmail' => $footerEmail,
            'footerAddress' => $footerAddress,
            'footerInstagram' => $footerInstagram,
            'footerTelegram' => $footerTelegram,
            'footerRubika' => $footerRubika,
            'footerBale' => $footerBale,
            'footerEitaa' => $footerEitaa,
            'footerCopyright' => $footerCopyright,
            'footerDesignerText' => $footerDesignerText,
            'footerDesignerPhone' => $footerDesignerPhone,
            'categories' => $categories,
            'footerDesignerUrl' => $footerDesignerUrl,
            'footerServices' => json_decode($footerServices),
            'footerCategories' => json_decode($footerCategories),
        ]);
    }

    // public function footerStore(Request $request)
    // {
    //     return $request->all();
    //     dd($request->all());
    //     $settings = $request->all();
    //     foreach ($settings as $key => $value) {
    //         $value && setting::upsert(['meta_key' => $key, 'meta_value' => $value], ['meta_key'], ['meta_value']);
    //     }
    //     return redirect()->back();
    // }


    public function footerStore(Request $request)
    {
        // dd($request->all());
        $settings = $request->except('_token', '_method');

        // پیشوند شبکه‌های اجتماعی
        $socialPrefixes = [
            'footerInstagram' => 'https://instagram.com/',
            'footerTelegram'  => 'https://t.me/',
            'footerRubika'    => 'https://rubika.ir/',
            'footerBale'      => 'https://ble.ir/',
            'footerEitaa'     => 'https://eitaa.com/',
        ];

        foreach ($settings as $key => $value) {

            // تبدیل مقادیر به رشته
            $value = is_string($value) ? trim($value) : $value;

            // ساخت لینک شبکه اجتماعی
            if (isset($socialPrefixes[$key]) && !empty($value)) {

                // اگر لینک کامل بود، تغییرش نده
                if (!preg_match('/^https?:\/\//i', $value)) {

                    // حذف @ از ابتدای آیدی
                    $username = ltrim($value, '@');

                    // ساخت لینک نهایی
                    $value = $socialPrefixes[$key] . $username;
                }
            }
            if($value){
                setting::updateOrCreate(
                    ['meta_key' => $key],
                    ['meta_value' => $value]
                );

            }
        }

        return redirect()->back();
    }


    public function home()
    {
        $setting = homeSetting::all();
        // $main_stories = main_story::all();
        $staticUsers = homeSetting::staticUsers();
        $categories = category::where('show_in_home', 1)->get();
        $packs = pack::where('show_in_home', 1)->with('gallery')->get();
        $products = product::where('show_in_home', 1)->get();
        $newProducts = product::where('show_in_home', 1)->orderBy('created_at', 'desc')->limit(6)->get();

        foreach ($products as $product) {
            $this->applyDefaultVariant($product);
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
        foreach ($newProducts as $product) {
            $this->applyDefaultVariant($product);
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
        $cartProIds = [];
        if (Auth::check()) {
            Auth::user()->load(['carts' => function ($query) {
                $query->whereNull('order_id');
            }])->pluck('id')->toArray();
            $cartProIds = Auth::user()->carts()->pluck('product_id')->toArray();
            foreach ($products as $product) {
                $product->load([
                    'categories',
                    'media',
                    'productAttributes.attribute',
                    'packages.packageAttributes.attribute',
                    'carts',
                ]);

                $category = $product->categories->first();

                // درخت ویژگی‌ها همراه شناسه و موجودی هر مقدار برای انتخاب ترکیب در صفحه محصول
                // $productFeatures = $this->buildProductFeatureTree((int) $product->id);

                $mainMedia = $product->media->firstWhere('is_main', true);

                $mainImage = $mainMedia
                    ? asset('storage/' . $mainMedia->media_path)
                    : asset('storage/images/noImage.png');

                $galleryMedia = $product->media->where('is_main', false);

                $hasSecondary = (bool) $product->secondary_price;

                $discountPercent = (
                    $hasSecondary &&
                    $product->primary_price > 0
                )
                    ? (int) round(
                        (1 - $product->secondary_price / $product->primary_price) * 100
                    )
                    : 0;

                $cart = Auth::check()
                    ? $product
                        ->carts
                        ->where('user_id', Auth::id())
                        ->whereNull('order_id')
                        ->first()
                    : null;

                $inCart = (bool) $cart;
                $cartQuantity = $cart?->quantity ?? 0;

                $attributes = [];
                $variants = [];

                foreach ($product->productAttributes as $attribute) {
                    if (!$attribute->attribute) {
                        continue;
                    }

                    $attributes[] = [
                        'key' => $attribute->attribute->key,
                        'value' => $attribute->value,
                    ];
                }

                if ($product->productAttributes->isNotEmpty()) {
                    $firstAttribute = $product->productAttributes->first();

                    if ($firstAttribute->attribute) {
                        $variants[] = [
                            'key' => $firstAttribute->attribute->key,
                            'value' => $firstAttribute->value,
                            'primary_price' => $product->primary_price,
                            'secondary_price' => $product->secondary_price,
                        ];
                    }
                }

                foreach ($product->packages as $package) {
                    foreach ($package->packageAttributes as $packAttribute) {
                        if (!$packAttribute->attribute) {
                            continue;
                        }

                        $variants[] = [
                            'key' => $packAttribute->attribute->key,
                            'value' => $packAttribute->value,
                            'primary_price' => $package->primary_price,
                            'secondary_price' => $package->secondary_price,
                        ];
                    }
                }

                $product->setAttribute('attributes', $attributes);
                $product->setAttribute('variants', $variants);
                // $product->setAttribute('product_features', $productFeatures);
                $product->load(['carts' => function ($q) {
                    $q->where('user_id', Auth::id())->whereNull('order_id')->first();
                }]);
            }
            }
            $favoriteProductIds = [];

            if (Auth::check()) {
                $favoriteProductIds = favorite_product::where('user_id', Auth::id())
                    ->pluck('product_id')
                    ->toArray();
            }
        $packs = pack::where('show_in_home', 1)->get();
        return view('home', [
            'setting' => $setting,
            'categories' => $categories,
            'packs' => $packs,
            'products' => $products,
            'newProducts' => $newProducts,
            'favoriteProductIds' => $favoriteProductIds,
            // 'main_stories' => $main_stories,
            'cartProIds' => $cartProIds,
            'staticUsers' => $staticUsers,
            'packs' => $packs
        ]);
    }

    public function packSetting()
    {
        $packTitle = setting::where('meta_key', 'packTitle')->first();
        $packSubtitle = setting::where('meta_key', 'packSubtitle')->first();
        $packLinkTitle = setting::where('meta_key', 'packLinkTitle')->first();
        $packLinkUrl = setting::where('meta_key', 'packLinkUrl')->first();
        $setting = homeSetting::document();
        return view('admin.setting.pack', [
            'setting' => $setting,
            'packTitle' => $packTitle,
            'packSubtitle' => $packSubtitle,
            'packLinkTitle' => $packLinkTitle,
            'packLinkUrl' => $packLinkUrl,
        ]);
    }

    public function storePackSetting(Request $request)
    {
        $settings = $request->setting;
        foreach ($settings as $key => $value) {
            $value && setting::upsert(['meta_key' => $key, 'meta_value' => $value], ['meta_key'], ['meta_value']);
        }
        return redirect()->back();
    }

    public function shippingSetting(){
        $setting = homeSetting::document();
        $initialPrice = setting::where('meta_key', 'initialPrice')->first();
        $pricePerWeight = setting::where('meta_key', 'pricePerWeight')->first();
        return view('admin.setting.shipping', [
            'setting'=>$setting, 
            'initialPrice'=>$initialPrice,
            'pricePerWeight'=>$pricePerWeight
        ]);
    }

    public function storeInitialPrice(Request $request){
        foreach($request->setting as $key => $value){
            setting::upsert([
                'meta_key'=>$key,
                'meta_value'=>$value
            ],['meta_key'], ['meta_value']);
        }
        return redirect()->back();
    }
    public function login_singupPageSetting(){
        $setting = homeSetting::document();
        $loginTitle=setting::where('meta_key','loginTitle')->first();
        $loginSubTitle=setting::where('meta_key','loginSubTitle')->first();
        $loginImage=setting::where('meta_key','loginImage')->first();
        $loginPhoneNumber=setting::where('meta_key','loginPhoneNumber')->first();
        $signUpTitle=setting::where('meta_key','signUpTitle')->first();
        $SignUpSubTitle=setting::where('meta_key','SignUpSubTitle')->first();
        $signUpImage=setting::where('meta_key','signUpImage')->first();
        $rulesAndRegulations=setting::where('meta_key','rulesAndRegulations')->first();
        $SignUpPhoneNumber=setting::where('meta_key','SignUpPhoneNumber')->first();
        return view('admin.setting.login_signupPage', [
            'setting'=>$setting,
            'loginTitle'=>$loginTitle,
            'loginSubTitle'=>$loginSubTitle,
            'loginImage'=>$loginImage,
            'loginPhoneNumber'=>$loginPhoneNumber,
            'signUpTitle'=>$signUpTitle,
            'SignUpSubTitle'=>$SignUpSubTitle,
            'signUpImage'=>$signUpImage,
            'SignUpPhoneNumber'=>$SignUpPhoneNumber,
            'rulesAndRegulations'=>$rulesAndRegulations,
        ]);
    }

    public function storeLogin_singupPageSetting(Request $request)
    {
        $request->validate([
            'setting.loginTitle' => 'nullable|string|max:255',
            'setting.loginSubTitle' => 'nullable|string',
            'setting.loginPhoneNumber' => 'nullable|string|max:11',
            
            'setting.signUpTitle' => 'nullable|string|max:255',
            'setting.SignUpSubTitle' => 'nullable|string',
            'setting.SignUpPhoneNumber' => 'nullable|string|max:11',

            'setting.loginImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'setting.signUpImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'setting.rulesAndRegulations' => 'nullable|string',
        ]);

        $settings = $request->input('setting', []);

        // ذخیره تنظیمات متنی
        $textSettings = [
            'loginTitle',
            'loginSubTitle',
            'loginPhoneNumber',
            'signUpTitle',
            'SignUpSubTitle',
            'SignUpPhoneNumber',
            'rulesAndRegulations',
        ];

        foreach ($textSettings as $key) {

            setting::upsert([
                'meta_key' => $key,
                'meta_value' => $settings[$key] ?? '',
            ], ['meta_key'], ['meta_value']);

        }


        // ذخیره تصاویر ورود و ثبت نام
        $imageSettings = [
            'loginImage',
            'signUpImage',
        ];

        foreach ($imageSettings as $key) {

            if ($request->hasFile("setting.$key")) {

                $file = $request->file("setting.$key");

                $name = $file->getClientOriginalName();

                $fullName = time() . '_' . $key . '_' . $name;

                $path = $file->storeAs('settings', $fullName, 'public');

                setting::upsert([
                    'meta_key' => $key,
                    'meta_value' => $path,
                ], ['meta_key'], ['meta_value']);

            }

        }

        return redirect()->back()->with('success', 'تنظیمات ورود و ثبت‌نام با موفقیت ذخیره شد.');
    }
    public function contactUsSetting(){
        $setting = homeSetting::document();
        $contactUsTitle=setting::where('meta_key','contactUsTitle')->first();
        $contactUsSubTitle=setting::where('meta_key','contactUsSubTitle')->first();
        $contactUsPhoneNumber=setting::where('meta_key','contactUsPhoneNumber')->first();
        $contactUsEmail=setting::where('meta_key','contactUsEmail')->first();
        return view('admin.setting.contactUs', [
            'setting'=>$setting,
            'contactUsTitle'=>$contactUsTitle,
            'contactUsSubTitle'=>$contactUsSubTitle,
            'contactUsPhoneNumber'=>$contactUsPhoneNumber,
            'contactUsEmail'=>$contactUsEmail,
        ]);
    }
    public function storeContactUsSetting(Request $request){
        $request->validate([
            'setting.contactUsTitle' => 'nullable|string|max:255',
            'setting.contactUsSubTitle' => 'nullable|string',
            'setting.contactUsPhoneNumber' => 'nullable|string|max:11',
            'setting.contactUsEmail' => 'nullable|string|max:255',
        ]);

        $settings = $request->input('setting', []);

        // ذخیره تنظیمات متنی
        $textSettings = [
            'contactUsTitle',
            'contactUsSubTitle',
            'contactUsPhoneNumber',
            'contactUsEmail',

        ];

        foreach ($textSettings as $key) {

            setting::upsert([
                'meta_key' => $key,
                'meta_value' => $settings[$key] ?? '',
            ], ['meta_key'], ['meta_value']);

        }

        return redirect()->back()->with('success', 'تنظیمات صفحه ارتباط با ما با موفقیت ذخیره شد.');
    }

}
