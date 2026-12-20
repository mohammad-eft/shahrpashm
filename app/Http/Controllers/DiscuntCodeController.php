<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\discunt_code;
use App\Models\User;
use App\Models\role;
use App\Models\role_user;
use App\Models\permision;
use App\Models\brand;
use App\Models\role_permision;
use App\Models\headerSetting;
use App\Models\hero;
use App\Models\category;
use App\Models\product;
use App\Models\pack;
use App\Models\address;
use App\Models\order;
use App\Models\cart;
use App\Models\advertisement;
use App\Models\referralCode;
use App\Models\product_labels;
use App\Models\phone_code;
use App\Models\staticUser;
use App\Models\support_information;
use App\Models\banner;
use App\Models\category_discunt_code;
use App\Models\product_discunt_code;
use App\Models\user_discunt_code;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Middleware\checkUserExist;
use App\Http\Middleware\checkAuthUser;
use Illuminate\Support\Facades\storage;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Log;
use Illuminate\Validation\Rule;
use Hekmatinasser\Verta\Verta;
use App\classes\homeSetting;
use App\Models\partnerRequests;
class DiscuntCodeController extends Controller
{

    public function create(){
        $products   = product::select('id', 'title','primary_price')->get();
        $users      = User::select('id', 'name', 'phoneNumber')->get();
        $categories = category::select('id', 'title')->get();
        $setting = homeSetting::document();
        return view('admin.discunt_code.create', [
            'products'   => $products,
            'users'      => $users,
            'categories' => $categories,
            'setting' => $setting,
        ]);
    }

    public function store(Request $request){
        $validate = $request->validate(
            [
                'title' => ['required'],
                'code'  => ['required', 'unique:discunt_codes,code'],
            ],
            [
                'title.required' => 'فیلد مورد نظر را پر کنید',
                'code.required'  => 'فیلد مورد نظر را پر کنید',
                'code.unique'    => 'این کد تخفیف قبلاً ثبت شده است',
            ]
        );   
        // dd($request->all());

        if($request->discunt_type=='percent'){
            $validate=$request->validate(
            [
                'title'=>['required'],
                'code'=>['required', 'unique:discunt_codes,code'],
                'number' => ['required', 'numeric', 'min:0', 'max:100'],
            ],[
                'title.required'=>'فیلد مورد نظر را پر کنید',
                'code.required'=>'فیلد مورد نظر را پر کنید',
                'number.required'=>'فیلد مورد نظر را پر کنید',
                'number.numeric'=>'فیلد مورد نظر باید عددی پر شود',
                'number.min'=>'مقدار باید حداقل 0 باشد',
                'number.max'=>'مقدار باید حداکثر 100 باشد',
                'code.unique'    => 'این کد تخفیف قبلاً ثبت شده است',
            ]);
            $value=$validate['number'];
        }
        if($request->discunt_type=='number'){
            $validate=$request->validate(
            [
                'title'=>['required'],
                'code'=>['required', 'unique:discunt_codes,code'],
                'price'  => ['required', 'numeric', 'min:0'],
            ],[
                'title.required'=>'فیلد مورد نظر را پر کنید',
                'code.required'=>'فیلد مورد نظر را پر کنید',
                'price.required'=>'فیلد مورد نظر را پر کنید',
                'price.numeric'=>'فیلد مورد نظر باید عددی پر شود',
                'price.min'=>'مقدار باید حداقل 0 باشد',
                'code.unique'    => 'این کد تخفیف قبلاً ثبت شده است',
            ]);
            $value=$validate['price'];
        }


        $discunt_code=discunt_code::create([
            'title'=>$validate['title'],
            'code'=>$validate['code'],
            'discunt_type'=>$request['discunt_type'],
            'discunt_value'=>$value,
            'is_active'=>$request['is_active'] ?? 0,
            'free_shipping'=>$request['free_shipping'] ?? 0,
            'usage_limit'=>$request['usage_limit'] ?? null,
            'start_date'=>$request['start_date'] ?? null,
            'end_date'=>$request['end_date'] ?? null,
        ]);
        if(isset($request['products'])){
            foreach ($request['products'] as $product_id) {
                product_discunt_code::create([
                    'product_id'=>$product_id,
                    'discunt_code_id'=>$discunt_code->id,
                ]);
            }
        }
        if(isset($request['users'])){
            foreach ($request['users'] as $user_id) {
                user_discunt_code::create([
                    'user_id'=>$user_id,
                    'discunt_code_id'=>$discunt_code->id,
                ]);
            }

        }
        if(isset($request['categories'])){
            foreach ($request['categories'] as $category_id) {
                category_discunt_code::create([
                    'category_id'=>$category_id,
                    'discunt_code_id'=>$discunt_code->id,
                ]);
            }

        }
        return to_route('discuntCode.list');
        dd('store');
    }
    public function list(){
        $codes=discunt_code::all();
        $setting = homeSetting::document();
        return view('admin.discunt_code.list',['codes'=>$codes,'setting'=>$setting]);
        dd('list');
    }
    public function edit(discunt_code $discuntCode){
        $products   = product::select('id', 'title','primary_price')->get();
        $users      = User::select('id', 'name', 'phoneNumber')->get();
        $categories = category::select('id', 'title')->get();
        $discuntCode->products;
        $discuntCode->categories;
        $discuntCode->users;
        // dd($discuntCode);
        $setting = homeSetting::document();
        return view('admin.discunt_code.edit', [
            'discuntCode'=>$discuntCode,
            'products'   => $products,
            'users'      => $users,
            'categories' => $categories,
            'setting' => $setting,
        ]);
        dd('edit');
    }
    public function update(Request $request , discunt_code $discuntCode){
        // dd($request->all());
        $validate = $request->validate(
            [
                'title' => ['required'],
                'code' => [
                    'required',
                    Rule::unique('discunt_codes', 'code')->ignore($discuntCode->id)
                ],  
            ],
            [
                'title.required' => 'فیلد مورد نظر را پر کنید',
                'code.required'  => 'فیلد مورد نظر را پر کنید',
                'code.unique'    => 'این کد تخفیف قبلاً ثبت شده است',
            ]
        );   
        // dd($request->all());

        if($request->discunt_type=='percent'){
            $validate=$request->validate(
            [
                'title'=>['required'],
                'code' => [
                    'required',
                    Rule::unique('discunt_codes', 'code')->ignore($discuntCode->id)
                ],  
                'number' => ['required', 'numeric', 'min:0', 'max:100'],
            ],[
                'title.required'=>'فیلد مورد نظر را پر کنید',
                'code.required'=>'فیلد مورد نظر را پر کنید',
                'number.required'=>'فیلد مورد نظر را پر کنید',
                'code.unique'    => 'این کد تخفیف قبلاً ثبت شده است',
                'number.numeric'=>'فیلد مورد نظر باید عددی پر شود',
                'number.min'=>'مقدار باید حداقل 0 باشد',
                'number.max'=>'مقدار باید حداکثر 100 باشد',
            ]);
            $value=$validate['number'];
        }
        if($request->discunt_type=='number'){
            $validate=$request->validate(
            [
                'title'=>['required'],
                'code' => [
                    'required',
                    Rule::unique('discunt_codes', 'code')->ignore($discuntCode->id)
                ],  
                'price'  => ['required', 'numeric', 'min:0'],
            ],[
                'title.required'=>'فیلد مورد نظر را پر کنید',
                'code.required'=>'فیلد مورد نظر را پر کنید',
                'price.required'=>'فیلد مورد نظر را پر کنید',
                'code.unique'    => 'این کد تخفیف قبلاً ثبت شده است',
                'price.numeric'=>'فیلد مورد نظر باید عددی پر شود',
                'price.min'=>'مقدار باید حداقل 0 باشد',
            ]);
            $value=$validate['price'];
        }


        $discuntCode->title = $validate['title'];
        $discuntCode->code = $validate['code'];
        $discuntCode->discunt_type = $request['discunt_type'];
        $discuntCode->discunt_value = $value;
        $discuntCode->is_active = $request['is_active'] ?? 0;
        $discuntCode->free_shipping = $request['free_shipping'] ?? 0;
        $discuntCode->usage_limit = $request['usage_limit'] ?? null;
        $discuntCode->start_date = $request['start_date'] ?? null;
        $discuntCode->end_date = $request['end_date'] ?? null;
        $discuntCode->save();


        $products=$discuntCode->products->pluck('id')->toArray();
        $categories=$discuntCode->categories->pluck('id')->toArray();
        $users=$discuntCode->users->pluck('id')->toArray();

        if(isset($request['removed_products'])){
            if(count($request['removed_products'])>0){
                foreach ($request['removed_products'] as $product) {
                    product_discunt_code::where('product_id',$product)->delete();
                }
            }            
        }
        if(isset($request['removed_users'])){
            if(count($request['removed_users'])>0){
                foreach ($request['removed_users'] as $user) {
                    user_discunt_code::where('user_id',$user)->delete();
                }
            }            
        }
        if(isset($request['removed_categories'])){
            if(count($request['removed_categories'])>0){
                foreach ($request['removed_categories'] as $category) {
                    category_discunt_code::where('category_id',$category)->delete();
                }
            }            
        }

        if(isset($request['products'])){
            foreach ($request['products'] as $product_id) {
                if(!in_array($product_id,$products)){
                    product_discunt_code::create([
                        'product_id'=>$product_id,
                        'discunt_code_id'=>$discuntCode->id,
                    ]);
                }
            }
        }
        if(isset($request['users'])){
            foreach ($request['users'] as $user_id) {
                if(!in_array($user_id,$users)){
                    user_discunt_code::create([
                        'user_id'=>$user_id,
                        'discunt_code_id'=>$discuntCode->id,
                    ]);
                }
            }
        }
        if(isset($request['categories'])){
            foreach ($request['categories'] as $category_id) {
                if(!in_array($category_id,$categories)){
                    category_discunt_code::create([
                        'category_id'=>$category_id,
                        'discunt_code_id'=>$discuntCode->id,
                    ]);
                }
            }
        }

        
        
        

        return to_route('discuntCode.list');
    }
    public function delete(discunt_code $discuntCode){
        if(count($discuntCode->products)>0){
            foreach ($discuntCode->products as $product) {
                $product->pivot->delete();
            }
        }
        if(count($discuntCode->users)>0){
            foreach ($discuntCode->users as $user) {
                $user->pivot->delete();
            }
        }
        if(count($discuntCode->categories)>0){
            foreach ($discuntCode->categories as $category) {
                $category->pivot->delete();
            }
        }
        $discuntCode->delete();
        return to_route('discuntCode.list');
        dd('delete');
    }
    // public function checkCode(Request $request){
    //     $code=discunt_code::where('code',$request->code)->first();


    //     $startDate=str_replace(['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],$code->start_date);
    //     $endDate=str_replace(['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],$code->end_date);
    //     $startDate = Verta::parse($startDate);
    //     $endDate = Verta::parse($endDate);
    //     $today = Verta::now();
        
    //     if($code){
    //         $code->products;
    //         $code->users;
    //         $code->categories;
    //         $user=Auth::user();
    //         $access=true;
    //         if($code->is_active==1){
    //             $access=true;
    //         }else{
    //             $access=false;
    //             return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    //         }
    //         if ($today->between($startDate, $endDate)) {
    //             $access=true;
    //         } else {
    //             $access=false;
    //             return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    //         }
    //         if($code->usage_limit>0){
    //             $access=true;
    //         }else{
    //             $access=false;
    //             return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    //         }
    //         if(count($code->products)>0 || count($code->users)>0 || count($code->categories)>0){

    //             if(Auth::check()){
    //                 $users=$code->users->pluck('id')->toArray();
    //                 $products=$code->products->pluck('id')->toArray();
    //                 $categories=$code->categories->pluck('id')->toArray();

    //                 if(in_array(Auth::id(),$users)){
    //                     $access=true;
    //                     return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    //                 }else{
    //                     $access=false;
    //                 }
    //                 $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
    //                 foreach ($user->carts as $cart) {
    //                     $product=product::find($cart->product_id);
    //                     if(count($product->categories)>0){
    //                         $pro_cats_id=$product->categories->pluck('id')->toArray();
    //                         foreach ($pro_cats_id as $cat_id) {
    //                             if(in_array($cat_id,$categories)){
    //                                 $access=true;
    //                                 return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    //                             }else{
    //                                 $access=false;
    //                             }
    //                         }
    //                     }
    //                 }
    //                 foreach ($user->carts as $cart) {
    //                     if(in_array($cart->product_id,$products)){
    //                         $access=true;
    //                         return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    //                     }else{
    //                         $access=false;
    //                     }
    //                 }
                    
    //             }else{
    //                 $NoAuthProducts=json_decode($request->productsString , true);
    //                 foreach ($NoAuthProducts as $product) {
    //                     if(count($product->categories)>0){
    //                         $pro_cats_id=$product->categories->pluck('id')->toArray();
    //                         foreach ($pro_cats_id as $cat_id) {
    //                             if(in_array($cat_id,$categories)){
    //                                 $access=true;
    //                                 return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    //                             }else{
    //                                 $access=false;
    //                             }
    //                         }
    //                     }
    //                     if(in_array($product->id,$products)){
    //                         $access=true;
    //                         return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    //                     }else{
    //                         $access=false;
    //                     }
    //                 }
    //             }

    //         }
    //     }else{
    //         $access='Unavailable';
    //     }
    //     return response()->json(['access'=>$access , 'discuntCode'=>$code]);
    // }

    public function checkCode(Request $request){
        $code = discunt_code::where('code', $request->code)->first();

        if (!$code) {
            return response()->json([
                'access' => 'Unavailable',
                'discuntCode' => null
            ]);
        }

        $startDate = str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $code->start_date
        );

        $endDate = str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $code->end_date
        );


        $code->products;
        $code->users;
        $code->categories;

        $user = Auth::user();
        $access = true;

        if ($code->is_active != 1) {
            $access = false;

            return response()->json([
                'access' => $access,
                'discuntCode' => $code
            ]);
        }
        if($code->start_date!=null & $code->end_date!=null){

            $startDate = Verta::parse($startDate);
            $endDate = Verta::parse($endDate);
            $today = Verta::now();
            if (!$today->between($startDate, $endDate)) {
                $access = false;
    
                return response()->json([
                    'access' => $access,
                    'discuntCode' => $code
                ]);
            }
        }
        if ($code->usage_limit ==0) {
            $access = false;

            return response()->json([
                'access' => $access,
                'discuntCode' => $code
            ]);
        }
        if ($code->usage_limit === null || $code->usage_limit > 0) {
            $access = true;
        }

        if ( count($code->products) > 0 || count($code->users) > 0 || count($code->categories) > 0 ) {

            $users = $code->users->pluck('id')->toArray();
            $products = $code->products->pluck('id')->toArray();
            $categories = $code->categories->pluck('id')->toArray();

            if (Auth::check()) {

                if (in_array(Auth::id(), $users)) {
                    $access = true;

                    return response()->json([
                        'access' => $access,
                        'discuntCode' => $code
                    ]);
                }

                $user->load([
                    'carts' => function ($query) {
                        $query->whereNull('order_id');
                    }
                ]);

                foreach ($user->carts as $cart) {

                    $product = product::find($cart->product_id);

                    if ($product) {
                        if (count($product->categories) > 0) {
    
                            $pro_cats_id = $product->categories->pluck('id')->toArray();
    
                            foreach ($pro_cats_id as $cat_id) {
    
                                if (in_array($cat_id, $categories)) {
                                    $access = true;
    
                                    return response()->json([
                                        'access' => $access,
                                        'discuntCode' => $code
                                    ]);
                                } else {
                                    $access = false;
                                }
                            }
                        }
                    }

                }

                foreach ($user->carts as $cart) {

                    if (in_array($cart->product_id, $products)) {
                        $access = true;

                        return response()->json([
                            'access' => $access,
                            'discuntCode' => $code
                        ]);
                    } else {
                        $access = false;
                    }
                }

            } else {

                $NoAuthProducts = json_decode($request->productsString, true);

                foreach ($NoAuthProducts as $product) {

                    if (!empty($product['categories'])) {

                        foreach ($product['categories'] as $cat_id) {

                            if (in_array($cat_id, $categories)) {
                                $access = true;

                                return response()->json([
                                    'access' => $access,
                                    'discuntCode' => $code
                                ]);
                            } else {
                                $access = false;
                            }
                        }
                    }

                    if (in_array($product['id'], $products)) {
                        $access = true;

                        return response()->json([
                            'access' => $access,
                            'discuntCode' => $code
                        ]);
                    } else {
                        $access = false;
                    }
                }
            }
        }

        return response()->json([
            'access' => $access,
            'discuntCode' => $code
        ]);
    }
    /** بررسی وجود مقدار ویژگی در محصول متغیر */
    private function hasProductFeatureValues(array $features): bool
    {
        foreach ($features as $feature) {
            if (!empty($feature['values'])) {
                return true;
            }
        }
        return false;
    }

    /** دریافت درخت ویژگی‌ها و مقادیر محصول */
    private function buildProductFeatureTree(int $productId): array
    {
        $features = DB::table('product_features')
            ->where('product_id', $productId)
            ->orderBy('sort_order')->orderBy('id')->get();

        if ($features->isEmpty()) {
            return [];
        }

        $values = DB::table('product_feature_values')
            ->whereIn('product_feature_id', $features->pluck('id')->all())
            ->orderBy('sort_order')->orderBy('id')->get();

        return $this->buildFeatureNodes($features, $values, null);
    }

    /** ساخت درخت تو در توی ویژگی‌ها و مقادیر */
    private function buildFeatureNodes($features, $values, ?int $parentValueId): array
    {
        $nodes = [];

        foreach ($features->where('parent_value_id', $parentValueId) as $feature) {
            $isColor = $this->isColorFeature($feature);
            $featureValues = [];

            foreach ($values->where('product_feature_id', $feature->id) as $value) {
                // اگر نام مقدار خودش کد رنگ باشد (مثل #ff0000) به جای نوشتن کد، خود رنگ نمایش داده می‌شود
                $codeFromName = $isColor ? $this->normalizeColor($value->name, true) : $this->normalizeColor($value->name);
                // اگر جدول ستون جدا برای رنگ داشته باشد (color / color_code / hex) از همان استفاده می‌شود
                $columnColor  = $this->normalizeColor($value->color ?? $value->color_code ?? $value->hex ?? null, true);
                $color        = $columnColor ?? $codeFromName;

                $featureValues[] = [
                    'id'             => (int) $value->id,
                    'name'           => $value->name,
                    'color'          => $color,
                    // متنی که کنار رنگ نوشته می‌شود؛ اگر نام همان کد رنگ بود چیزی نوشته نمی‌شود
                    'label'          => $codeFromName ? '' : $value->name,
                    'original_price' => $value->original_price,
                    'special_price'  => $value->special_price,
                    'third_price'    => $value->third_price,
                    'count'          => $value->count,
                    'weight'         => $value->weight,
                    'is_default'     => (bool) $value->is_default,
                    'sort_order'     => $value->sort_order,
                    'children'       => $this->buildFeatureNodes($features, $values, (int) $value->id),
                ];
            }

            $nodes[] = [
                'id'           => (int) $feature->id,
                'attribute_id' => $feature->attribute_id,
                'name'         => $feature->name,
                'type'         => $feature->type,
                'is_color'     => $isColor,
                'values'       => $featureValues,
            ];
        }

        return $nodes;
    }

    /** آیا این ویژگی از نوع رنگ است؟ */
    private function isColorFeature($feature): bool
    {
        $type = mb_strtolower((string) ($feature->type ?? ''));
        $name = mb_strtolower((string) ($feature->name ?? ''));

        return in_array($type, ['color', 'colour', 'colors', 'رنگ'], true)
            || str_contains($name, 'رنگ')
            || str_contains($name, 'color');
    }

    /** اعتبارسنجی و استانداردسازی کد رنگ؛ اگر رنگ معتبر نبود null برمی‌گرداند */
    private function normalizeColor($raw, bool $allowBareHex = false): ?string
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $raw)) {
            return $raw;
        }
        if ($allowBareHex && preg_match('/^([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $raw)) {
            return '#' . $raw;
        }
        if (preg_match('/^(rgb|hsl)a?\(\s*[0-9.%\s,\/]+\)$/i', $raw)) {
            return $raw;
        }
        return null;
    }

    /* =====================================================
       قیمت ویژه (third_price) برای محصول / ترکیب متغیر / پک
    ===================================================== */

    /** داده‌های مشترک فرم ایجاد و ویرایش */
    private function specialDiscountFormData(): array
    {
        $products   = product::with('categories')->get();
        $brand      = brand::all();
        $categories = category::all();
        $packs      = pack::with('products')->get();
        $setting    = homeSetting::document();

        // به جای دو کوئری برای هر محصول، همه ویژگی‌ها و مقادیر یک‌جا خوانده می‌شوند
        $allFeatures = DB::table('product_features')
            ->orderBy('sort_order')->orderBy('id')->get()->groupBy('product_id');
        $allValues = DB::table('product_feature_values')
            ->orderBy('sort_order')->orderBy('id')->get()->groupBy('product_feature_id');

        $variableProducts = [];
        foreach ($products as $item) {
            $features = $allFeatures->get($item->id);
            if (!$features || $features->isEmpty()) {
                continue;
            }

            $values = $features->flatMap(fn ($feature) => $allValues->get($feature->id, collect()));
            $tree   = $this->buildFeatureNodes($features, $values, null);

            if ($this->hasProductFeatureValues($tree)) {
                $variableProducts[$item->id] = [
                    'id'       => (int) $item->id,
                    'title'    => $item->title,
                    'features' => $tree,
                ];
            }
        }

        return [
            'products'         => $products,
            'variableProducts' => $variableProducts,
            'brand'            => $brand,
            'categories'       => $categories,
            'packs'            => $packs,
            'setting'          => $setting,
        ];
    }

    /** شناسه محصولاتی که متغیر هستند (قیمت‌شان روی ترکیب‌ها ثبت می‌شود) */
    private function variableProductIds(): array
    {
        return DB::table('product_features')
            ->join('product_feature_values', 'product_feature_values.product_feature_id', '=', 'product_features.id')
            ->distinct()
            ->pluck('product_features.product_id')
            ->all();
    }

    /** فقط مقدارهای انتهایی درخت ویژگی‌ها (ترکیب‌های واقعی قابل خرید) */
    private function leafValuesQuery()
    {
        return DB::table('product_feature_values')->whereNotIn(
            'product_feature_values.id',
            DB::table('product_features')->whereNotNull('parent_value_id')->select('parent_value_id')
        );
    }

    /** مواردی که همین الان قیمت ویژه دارند */
    private function currentSpecialSelection(): array
    {
        return [
            'selectedProducts' => product::whereNotNull('third_price')
                ->whereNotIn('id', $this->variableProductIds())->pluck('id')->all(),
            'selectedVariants' => $this->leafValuesQuery()->whereNotNull('third_price')->pluck('id')->all(),
            'selectedPacks'    => pack::whereNotNull('third_price')->pluck('id')->all(),
        ];
    }

    /** قوانین اعتبارسنجی مشترک ثبت و ویرایش */
    private function specialDiscountRules(): array
    {
        $rules = [
            'discunt_type' => 'required|in:number,percent',

            'products'   => 'nullable|array',
            'products.*' => 'required|exists:products,id',

            // product_variants[ID محصول][] = ID مقدار ویژگی (ترکیب)
            'product_variants'     => 'nullable|array',
            'product_variants.*'   => 'array',
            'product_variants.*.*' => 'required|exists:product_feature_values,id',

            'packs'   => 'nullable|array',
            'packs.*' => 'required|exists:packs,id',

            'price'  => 'nullable|required_if:discunt_type,number|numeric|min:0',
            'number' => 'nullable|required_if:discunt_type,percent|numeric|min:0|max:100',
        ];

        $messages = [
            'discunt_type.required' => 'نوع تخفیف را انتخاب کنید.',
            'discunt_type.in'       => 'نوع تخفیف معتبر نیست.',

            'products.array'      => 'فرمت لیست محصولات معتبر نیست.',
            'products.*.required' => 'شناسه محصول الزامی است.',
            'products.*.exists'   => 'یکی از محصولات انتخاب‌شده وجود ندارد.',

            'product_variants.array'        => 'فرمت لیست ترکیب‌های متغیر معتبر نیست.',
            'product_variants.*.array'      => 'فرمت ترکیب‌های محصول متغیر معتبر نیست.',
            'product_variants.*.*.required' => 'شناسه ترکیب الزامی است.',
            'product_variants.*.*.exists'   => 'یکی از ترکیب‌های انتخاب‌شده وجود ندارد.',

            'packs.array'      => 'فرمت لیست پک‌ها معتبر نیست.',
            'packs.*.required' => 'شناسه پک الزامی است.',
            'packs.*.exists'   => 'یکی از پک‌های انتخاب‌شده وجود ندارد.',

            'price.required_if'  => 'برای تخفیف مبلغ ثابت، وارد کردن مبلغ الزامی است.',
            'price.numeric'      => 'مبلغ تخفیف باید عددی باشد.',
            'price.min'          => 'مبلغ تخفیف نمی‌تواند منفی باشد.',

            'number.required_if' => 'برای تخفیف درصدی، وارد کردن درصد الزامی است.',
            'number.numeric'     => 'درصد تخفیف باید عددی باشد.',
            'number.min'         => 'درصد تخفیف نمی‌تواند کمتر از صفر باشد.',
            'number.max'         => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',
        ];

        return [$rules, $messages];
    }

    /** شناسه ترکیب‌های انتخاب‌شده (از ساختار product_variants[محصول][]) به‌صورت آرایه تخت */
    private function flattenVariantIds(array $data): array
    {
        return array_values(array_unique(Arr::flatten($data['product_variants'] ?? [])));
    }

    /** محاسبه قیمت ویژه بر اساس قیمت اصلی؛ اگر قیمت اصلی معتبر نبود null */
    private function calcSpecialPrice($basePrice, array $data): ?int
    {
        $base = (float) $basePrice;
        if ($base <= 0) {
            return null;
        }

        $discount = $data['discunt_type'] === 'number'
            ? (float) ($data['price'] ?? 0)
            : $base * ((float) ($data['number'] ?? 0) / 100);

        return max(0, (int) round($base - $discount));
    }

    /** اعمال قیمت ویژه روی محصولات، ترکیب‌های متغیر و پک‌ها؛ خروجی: [اعمال‌شده, ردشده] */
    private function applySpecialPrices(array $data): array
    {
        $applied = 0;
        $skipped = 0;

        // محصولات ساده (مبنا: primary_price)
        $productIds = $data['products'] ?? [];
        if ($productIds) {
            foreach (product::whereIn('id', $productIds)->get() as $item) {
                $price = $this->calcSpecialPrice($item->primary_price, $data);
                if ($price === null) { $skipped++; continue; }
                $item->third_price = $price;
                $item->save();
                $applied++;
            }
        }

        // ترکیب‌های محصول متغیر (مبنا: original_price هر ترکیب)
        $variantIds = $this->flattenVariantIds($data);
        if ($variantIds) {
            foreach (DB::table('product_feature_values')->whereIn('id', $variantIds)->get() as $row) {
                $price = $this->calcSpecialPrice($row->original_price, $data);
                if ($price === null) { $skipped++; continue; }
                DB::table('product_feature_values')->where('id', $row->id)->update(['third_price' => $price]);
                $applied++;
            }
        }

        // پک‌ها (مبنا: primary_price)
        $packIds = $data['packs'] ?? [];
        if ($packIds) {
            foreach (pack::whereIn('id', $packIds)->get() as $item) {
                $price = $this->calcSpecialPrice($item->primary_price, $data);
                if ($price === null) { $skipped++; continue; }
                $item->third_price = $price;
                $item->save();
                $applied++;
            }
        }

        return [$applied, $skipped];
    }

    /** پیام نتیجه */
    private function specialResultMessage(string $prefix, int $applied, int $skipped): string
    {
        $message = $prefix . ' (' . number_format($applied) . ' مورد)';
        if ($skipped > 0) {
            $message .= ' — ' . number_format($skipped) . ' مورد به دلیل نداشتن قیمت اصلی نادیده گرفته شد.';
        }
        return $message;
    }

    /** نمایش فرم ایجاد قیمت ویژه */
    public function add_discunt_to_products_form()
    {
        return view('admin.discunt_code.spechial_discunt_products', $this->specialDiscountFormData());
    }

    /** ثبت قیمت ویژه (third_price) برای محصولات، ترکیب‌های متغیر و پک‌ها */
    public function add_discunt_to_products_store(Request $request)
    {
        [$rules, $messages] = $this->specialDiscountRules();
        $validate = $request->validate($rules, $messages);

        if (empty($validate['products']) && empty($validate['packs']) && !$this->flattenVariantIds($validate)) {
            return back()
                ->withErrors(['products' => 'حداقل یک محصول، ترکیب متغیر یا پک را انتخاب کنید.'])
                ->withInput();
        }

        try {
            [$applied, $skipped] = DB::transaction(fn () => $this->applySpecialPrices($validate));

            return back()->with(
                'success',
                $this->specialResultMessage('قیمت ویژه با موفقیت ثبت شد', $applied, $skipped)
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Special price store error: ' . $e->getMessage());

            return back()
                ->with('error', 'هنگام ذخیره قیمت ویژه مشکلی رخ داد. لطفاً دوباره تلاش کنید.')
                ->withInput();
        }
    }

    /** فرم ویرایش: همان فرم است و موارد دارای قیمت ویژه از قبل تیک خورده‌اند */
    public function add_discunt_to_products_edit()
    {
        return view('admin.discunt_code.spechial_discunt_products', array_merge(
            $this->specialDiscountFormData(),
            $this->currentSpecialSelection(),
            ['isEdit' => true]
        ));
    }

    /** لیست مواردی که در حال حاضر قیمت ویژه دارند */

    public function add_discunt_to_products_list()
    {
        // محصولاتی که در حال حاضر قیمت ویژه دارند
        $selected = $this->currentSpecialSelection();

        // محصولات ساده دارای قیمت سوم
        $specialProducts = product::whereNotNull('third_price')
            ->whereNotIn('id', $this->variableProductIds())
            ->get();

        // ترکیب‌های محصولات متغیر دارای قیمت سوم
        $specialVariants = $this->leafValuesQuery()
            ->whereNotNull('product_feature_values.third_price')
            ->join('product_features', 'product_features.id', '=', 'product_feature_values.product_feature_id')
            ->join('products', 'products.id', '=', 'product_features.product_id')
            ->select(
                'product_feature_values.*',
                'product_features.product_id',
                'products.title as product_title',
                'product_features.name as feature_name'
            )
            ->get();

        // پک‌های دارای قیمت سوم
        $specialPacks = pack::whereNotNull('third_price')->get();

        // ارسال اطلاعات به صفحه لیست قیمت‌های ویژه
        return view('admin.discunt_code.spechial_discunt_productsList', array_merge(
            $this->specialDiscountFormData(),
            $selected,
            [
                'specialProducts' => $specialProducts,
                'specialVariants' => $specialVariants,
                'specialPacks' => $specialPacks,
                'isEdit' => false,
                'isList' => true,
            ]
        ));
    }

    /**
     * به‌روزرسانی: موارد تیک‌خورده با مقدار جدید دوباره محاسبه می‌شوند
     * و مواردی که قبلاً قیمت ویژه داشتند ولی تیکشان برداشته شده، قیمت ویژه‌شان حذف می‌شود.
     */
    public function add_discunt_to_products_update(Request $request)
    {
        [$rules, $messages] = $this->specialDiscountRules();
        $validate = $request->validate($rules, $messages);

        $keepProducts = $validate['products'] ?? [];
        $keepVariants = $this->flattenVariantIds($validate);
        $keepPacks    = $validate['packs'] ?? [];

        if (!$keepProducts && !$keepVariants && !$keepPacks) {
            return back()
                ->withErrors(['products' => 'حداقل یک مورد را انتخاب کنید. برای حذف قیمت ویژه از دکمه «حذف قیمت ویژه» استفاده کنید.'])
                ->withInput();
        }

        try {
            [$applied, $skipped] = DB::transaction(function () use ($validate, $keepProducts, $keepVariants, $keepPacks) {

                // برداشتن قیمت ویژه از مواردی که دیگر انتخاب نشده‌اند
                product::whereNotNull('third_price')
                    ->whereNotIn('id', $this->variableProductIds())
                    ->whereNotIn('id', $keepProducts)
                    ->update(['third_price' => null]);

                $this->leafValuesQuery()
                    ->whereNotNull('third_price')
                    ->whereNotIn('id', $keepVariants)
                    ->update(['third_price' => null]);

                pack::whereNotNull('third_price')
                    ->whereNotIn('id', $keepPacks)
                    ->update(['third_price' => null]);

                return $this->applySpecialPrices($validate);
            });

            return back()->with(
                'success',
                $this->specialResultMessage('قیمت ویژه با موفقیت به‌روزرسانی شد', $applied, $skipped)
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Special price update error: ' . $e->getMessage());

            return back()
                ->with('error', 'هنگام به‌روزرسانی قیمت ویژه مشکلی رخ داد. لطفاً دوباره تلاش کنید.')
                ->withInput();
        }
    }

    /** حذف قیمت ویژه از موارد انتخاب‌شده (third_price = null) */

    public function add_discunt_to_products_delete(Request $request)
    {
        // دریافت و اعتبارسنجی اطلاعات فرم
        $request->validate([
            'products' => 'nullable|array',
            'products.*' => 'integer',

            'product_variants' => 'nullable|array',
            'product_variants.*' => 'array',
            'product_variants.*.*' => 'integer',

            'packs' => 'nullable|array',
            'packs.*' => 'integer',
        ]);

        // دریافت شناسه محصولات ساده
        $productIds = $request->input('products', []);

        // دریافت شناسه پک‌ها
        $packIds = $request->input('packs', []);

        // دریافت شناسه ترکیب‌های محصولات متغیر
        $variantIds = collect($request->input('product_variants', []))
            ->flatten()
            ->unique()
            ->values()
            ->all();

        // اگر هیچ موردی انتخاب نشده باشد
        if (
            empty($productIds) &&
            empty($variantIds) &&
            empty($packIds)
        ) {
            return back()->with('error', 'هیچ موردی برای حذف انتخاب نشده است.');
        }

        // تعداد موارد حذف شده
        $deletedProducts = 0;
        $deletedVariants = 0;
        $deletedPacks = 0;

        // انجام عملیات داخل تراکنش
        \DB::transaction(function () use (
            $productIds,
            $variantIds,
            $packIds,
            &$deletedProducts,
            &$deletedVariants,
            &$deletedPacks
        ) {

            // حذف قیمت ویژه محصولات ساده
            if (!empty($productIds)) {

                $deletedProducts = product::whereIn('id', $productIds)
                    ->whereNotNull('third_price')
                    ->whereNotIn('id', $this->variableProductIds())
                    ->update([
                        'third_price' => null
                    ]);
            }

            // حذف قیمت ویژه ترکیب‌های محصولات متغیر
            if (!empty($variantIds)) {

                $deletedVariants = $this->leafValuesQuery()
                    ->whereIn('product_feature_values.id', $variantIds)
                    ->whereNotNull('product_feature_values.third_price')
                    ->update([
                        'third_price' => null
                    ]);
            }

            // حذف قیمت ویژه پک‌ها
            if (!empty($packIds)) {

                $deletedPacks = pack::whereIn('id', $packIds)
                    ->whereNotNull('third_price')
                    ->update([
                        'third_price' => null
                    ]);
            }
        });

        // محاسبه تعداد کل مواردی که قیمت ویژه‌شان حذف شده
        $totalDeleted = $deletedProducts + $deletedVariants + $deletedPacks;

        if ($totalDeleted > 0) {
            return back()->with(
                'success',
                $totalDeleted . ' مورد با موفقیت از لیست قیمت‌های ویژه حذف شد.'
            );
        }

        return back()->with('error', 'قیمت ویژه موارد انتخاب‌شده پیدا نشد.');
    }

}
