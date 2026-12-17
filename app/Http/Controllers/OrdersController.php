<?php

// namespace App\Http\Controllers;

// use App\classes\homeSetting;
// use App\Models\address;
// use App\Models\carts;
// use App\Models\category;
// use App\Models\orders;
// use App\Models\product;
// use App\Models\ProductFeatureValue;
// use App\Models\User;
// use App\Models\role_user;
// use App\Models\order_status;
// use Hekmatinasser\Verta\Verta;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Str;
// use Illuminate\Validation\ValidationException;
// use Log;

// class OrdersController extends Controller
// {
//     public function create()
//     {
//         $setting = homeSetting::document();

//         return view('user.order.create', [
//             'setting' => $setting,
//         ]);
//     }

//     /**
//      * تبدیل محصولات ارسالی checkout به آرایه
//      */
     
//      private function positivePrice($value): ?int
// {
//     $value = (int) $value;
//     return $value > 0 ? $value : null;
// }
//     private function decodeCheckoutItems($items, string $field): array
//     {
//         if (is_string($items)) {
//             $items = json_decode($items, true);

//             if (json_last_error() !== JSON_ERROR_NONE) {
//                 throw ValidationException::withMessages([
//                     $field => 'اطلاعات اقلام سفارش معتبر نیست.',
//                 ]);
//             }
//         }

//         if ($items === null || $items === '') {
//             return [];
//         }

//         if (!is_array($items)) {
//             throw ValidationException::withMessages([
//                 $field => 'ساختار اقلام سفارش معتبر نیست.',
//             ]);
//         }

//         return $items;
//     }

//     /**
//      * ساخت snapshot مسیر ویژگی‌ها از leaf تا ریشه
//      */
//     private function buildFeatureSnapshot(ProductFeatureValue $value): array
//     {
//         $snapshot = [];
//         $current = $value;
//         $visited = [];

//         while ($current && !in_array((int) $current->id, $visited, true)) {
//             $visited[] = (int) $current->id;

//             $feature = $current->feature;

//             if (!$feature) {
//                 break;
//             }

//             array_unshift($snapshot, [
//                 'feature_id' => (int) $feature->id,
//                 'feature_name' => (string) $feature->name,
//                 'value_id' => (int) $current->id,
//                 'value_name' => (string) $current->name,
//             ]);

//             $current = $feature->parentValue;
//         }

//         return $snapshot;
//     }

//     /**
//      * دریافت قیمت نهایی محصول از دیتابیس
//      */
//     private function resolveOrderUnitPrice(product $product, ?ProductFeatureValue $featureValue): int
// {
//     // محصول متغیر: قیمت ترکیب (فقط اگر واقعاً قیمت داشته باشد)
//     if ($featureValue) {
//         $price = $this->positivePrice($featureValue->special_price)
//             ?? $this->positivePrice($featureValue->original_price);

//         if ($price !== null) {
//             return $price;
//         }
//     }

//     // محصول ثابت: قیمت خود محصول
//     return $this->positivePrice($product->secondary_price)
//         ?? $this->positivePrice($product->primary_price)
//         ?? 0;
// }


//     /**
//      * دریافت قیمت اصلی محصول
//      */
//     private function resolveOriginalUnitPrice(product $product, ?ProductFeatureValue $featureValue, int $finalUnitPrice): int
// {
//     $featureHasPrice = $featureValue && (
//         $this->positivePrice($featureValue->special_price) ||
//         $this->positivePrice($featureValue->original_price)
//     );

//     $original = $featureHasPrice
//         ? $this->positivePrice($featureValue->original_price)
//         : $this->positivePrice($product->primary_price);

//     return max($original ?? $finalUnitPrice, $finalUnitPrice);
// }

//     /**
//      * تبدیل مبلغ ارسالی از فرم (ممکن است ارقام فارسی و جداکننده هزارگان داشته باشد) به عدد صحیح
//      */
//     private function normalizeMoney($value): int
//     {
//         if ($value === null || $value === '') {
//             return 0;
//         }

//         $value = strtr((string) $value, [
//             '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
//             '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
//             '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
//             '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
//             '٫' => '.',
//         ]);

//         $value = preg_replace('/[^\d.]/', '', $value);

//         return $value === '' ? 0 : (int) round((float) $value);
//     }

//     /**
//      * ثبت سفارش
//      */
//     public function store(Request $request)
//     {
//         $request->validate([
//             'name' => ['required', 'string', 'max:191'],
//             'family' => ['required', 'string', 'max:191'],
//             'phoneNumber' => ['required', 'string', 'max:30'],
//             'cityId' => ['required', 'integer', 'exists:province_cities,id'],
//             'address' => ['required', 'string', 'max:2000'],
//             'postalCode' => ['required', 'string', 'max:30'],
//             'email' => ['nullable', 'email', 'max:191'],
//             'nationalCode' => ['nullable', 'string', 'max:20'],
//             'password' => ['nullable', 'string', 'min:6'],
//             'receipt' => ['required', 'image', 'max:5120'],
//             'products' => ['nullable'],
//             'packs' => ['nullable'],
//             'description' => ['nullable', 'string'],
//             'descriptoin' => ['nullable', 'string'],
//             'totalPrice' => ['nullable'],
//             'discuntCode' => ['nullable', 'integer'],
//         ], [
//             'name.required' => 'وارد کردن نام ضروری است.',
//             'family.required' => 'وارد کردن نام خانوادگی ضروری است.',
//             'phoneNumber.required' => 'وارد کردن شماره تلفن ضروری است.',
//             'cityId.required' => 'انتخاب شهر ضروری است.',
//             'address.required' => 'وارد کردن آدرس ضروری است.',
//             'postalCode.required' => 'وارد کردن کدپستی ضروری است.',
//             'receipt.required' => 'بارگذاری رسید پرداخت ضروری است.',
//             'receipt.image' => 'فایل رسید باید تصویر باشد.',
//             'receipt.max' => 'حجم تصویر رسید نباید بیشتر از ۵ مگابایت باشد.',
//         ]);

//         $products = $this->decodeCheckoutItems(
//             $request->input('products'),
//             'products'
//         );

//         $packs = $this->decodeCheckoutItems(
//             $request->input('packs'),
//             'packs'
//         );

//         if (empty($products) && empty($packs)) {
//             throw ValidationException::withMessages([
//                 'products' => 'سبد خرید خالی است. لطفاً ابتدا محصولی به سبد خرید اضافه کنید.',
//             ]);
//         }

//         // نرمال‌سازی محصولات
//         $products = array_values(array_map(function ($item) {
//             if (!is_array($item)) {
//                 return [];
//             }

//             return [
//                 'product_id' => (int) ($item['product_id'] ?? $item['id'] ?? 0),
//                 'feature_value_id' => !empty($item['feature_value_id'])
//                     ? (int) $item['feature_value_id']
//                     : null,
//                 'quantity' => (int) ($item['quantity'] ?? 0),
//             ];
//         }, $products));

//         // نرمال‌سازی پکیج‌ها
//         $packs = array_values(array_map(function ($item) {
//             if (!is_array($item)) {
//                 return [];
//             }

//             return [
//                 'pack_id' => (int) ($item['pack_id'] ?? $item['id'] ?? 0),
//                 'quantity' => (int) ($item['quantity'] ?? 0),
//             ];
//         }, $packs));

//         // $totalWeight = 0;
//         foreach ($products as $item) {
//             if ($item['product_id'] < 1 || $item['quantity'] < 1) {
//                 throw ValidationException::withMessages([
//                     'products' => 'شناسه یا تعداد یکی از محصولات سبد خرید معتبر نیست.',
//                 ]);
//             }
//         }

//         foreach ($packs as $item) {
//             if ($item['pack_id'] < 1 || $item['quantity'] < 1) {
//                 throw ValidationException::withMessages([
//                     'packs' => 'شناسه یا تعداد یکی از پکیج‌های سبد خرید معتبر نیست.',
//                 ]);
//             }
//         }

//         // ذخیره تصویر رسید
//         $receipt = $request->file('receipt');

//         $receiptName = now()->format('YmdHis')
//             . '_' . Str::uuid()
//             . '.' . $receipt->getClientOriginalExtension();

//         // $receiptPath = $receipt->storeAs(
//         //     'receipts',
//         //     $receiptName,
//         //     'public'
//         // );

//         $receiptPath = $request->receiptToken;

//         // if (!$receiptPath) {
//         //     return back()->withInput()->withErrors([
//         //         'receipt' => 'ذخیره فایل رسید انجام نشد. لطفاً دوباره تلاش کنید.',
//         //     ]);
//         // }

//         $name = $request->input('name');
//         $family = $request->input('family');
//         $cityId = (int) $request->input('cityId');
//         $addressText = $request->input('address');
//         $postalCode = $request->input('postalCode');
//         $phoneNumber = $request->input('phoneNumber');
//         $email = $request->input('email');
//         $nationalCode = $request->input('nationalCode');

//         $discuntCode_id = $request->filled('discuntCode')
//             ? (int) $request->input('discuntCode')
//             : null;
//         $totalPrice = $this->normalizeMoney($request->input('totalPrice'));

//         $description = $request->input(
//             'description',
//             $request->input('descriptoin')
//         );

//         $password = $request->filled('password')
//             ? Hash::make($request->input('password'))
//             : null;

//         try {
//             DB::transaction(function () use (
//                 $name,
//                 $family,
//                 $cityId,
//                 $addressText,
//                 $postalCode,
//                 $phoneNumber,
//                 $email,
//                 $nationalCode,
//                 $description,
//                 $password,
//                 $discuntCode_id,
//                 $totalPrice,
//                 $receiptPath,
//                 $products,
//                 $packs
//             ) {

//                 // ثبت یا بروزرسانی کاربر
//                 $userData = [
//                     'name' => $name,
//                     'family' => $family,
//                     'phoneNumber' => $phoneNumber,
//                     'email' => $email,
//                     'nationalCode' => $nationalCode,
//                 ];

//                 if ($password !== null) {
//                     $userData['password'] = $password;
//                 }

//                 User::upsert(
//                     [$userData],
//                     ['phoneNumber'],
//                     $password !== null
//                         ? [
//                             'name',
//                             'family',
//                             'email',
//                             'nationalCode',
//                             'password'
//                         ]
//                         : [
//                             'name',
//                             'family',
//                             'email',
//                             'nationalCode'
//                         ]
//                 );

//                 $user = User::where('phoneNumber', $phoneNumber)
//                     ->firstOrFail();

//                 $userRoleIds = $user->roles
//                     ->pluck('id')
//                     ->map(fn($id) => (int) $id)
//                     ->all();

//                 if (
//                     !in_array(1, $userRoleIds, true) &&
//                     !in_array(2, $userRoleIds, true)
//                 ) {
//                     role_user::firstOrCreate([
//                         'role_id' => 2,
//                         'user_id' => $user->id,
//                     ]);
//                 }

//                 // ثبت آدرس
//                 $address = address::firstOrCreate([
//                     'user_id' => $user->id,
//                     'address' => $addressText,
//                     'city_id' => $cityId,
//                     'postalCode' => $postalCode,
//                 ]);

//                 // تاریخ و ساعت
//                 $dateTime = explode(' ', (string) verta());

//                 $date = isset($dateTime[0])
//                     ? implode('/', explode('-', $dateTime[0]))
//                     : now()->format('Y/m/d');

//                 $time = isset($dateTime[1])
//                     ? implode(':', array_slice(explode(':', $dateTime[1]), 0, 2))
//                     : now()->format('H:i');

//                 // ایجاد سفارش
//                 // dd( $totalPrice);
//                 Log::info($totalPrice);
//                 $order = orders::create([
//                     'user_id' => $user->id,
//                     'description' => $description,
//                     'receipt' => $receiptPath,
//                     'onlinePayment' => 0,
//                     'address_id' => $address->id,
//                     'order_status_id' => 1,
//                     'discuntCode_id' => $discuntCode_id ?? null,
//                     'cost' => $totalPrice,
//                     'date' => $date,
//                     'time' => $time,
//                 ]);

//                 $order->update([
//                     'order_code' => '100' . $order->id,
//                 ]);

//                 /*
//                  * ثبت محصولات
//                  */
//                 $totalWeight = 0;
//                 foreach ($products as $item) {

//                     $dbProduct = product::query()
//                         ->lockForUpdate()
//                         ->find($item['product_id']);

//                     if (!$dbProduct) {
//                         throw ValidationException::withMessages([
//                             'products' => 'یکی از محصولات سبد خرید دیگر وجود ندارد.',
//                         ]);
//                     }

//                     $hasVariableFeatures = DB::table('product_features')
//                         ->where('product_id', $dbProduct->id)
//                         ->whereNull('parent_value_id')
//                         ->exists();

//                     $featureValue = null;
//                     $featureValueId = $item['feature_value_id'];

//                     if ($hasVariableFeatures && !$featureValueId) {
//                         throw ValidationException::withMessages([
//                             'products' => "برای محصول «{$dbProduct->title}» باید یک ترکیب نهایی انتخاب شود.",
//                         ]);
//                     }

//                     if (!$hasVariableFeatures && $featureValueId) {
//                         throw ValidationException::withMessages([
//                             'products' => "محصول «{$dbProduct->title}» ساده است و ترکیب ویژگی ندارد.",
//                         ]);
//                     }

//                     if ($featureValueId) {

//                         $featureValue = ProductFeatureValue::query()
//                             ->with(['feature.parentValue.feature'])
//                             ->lockForUpdate()
//                             ->find($featureValueId);

//                         if (
//                             !$featureValue ||
//                             !$featureValue->feature ||
//                             (int) $featureValue->feature->product_id !== (int) $dbProduct->id
//                         ) {
//                             throw ValidationException::withMessages([
//                                 'products' => "ترکیب انتخاب‌شده برای محصول «{$dbProduct->title}» معتبر نیست.",
//                             ]);
//                         }

//                         // بررسی نهایی بودن مقدار ویژگی
//                         $hasChildren = DB::table('product_features')
//                             ->where('parent_value_id', $featureValue->id)
//                             ->exists();

//                         if ($hasChildren) {
//                             throw ValidationException::withMessages([
//                                 'products' => "برای محصول «{$dbProduct->title}» باید آخرین زیرمقدار ویژگی انتخاب شود.",
//                             ]);
//                         }

//                         // بررسی موجودی ویژگی
//                         $availableCount = (int) $featureValue->count;

//                         if ($item['quantity'] > $availableCount) {
//                             throw ValidationException::withMessages([
//                                 'products' => "موجودی ترکیب «{$featureValue->name}» برای محصول «{$dbProduct->title}» کافی نیست.",
//                             ]);
//                         }

//                         $featureValue->decrement(
//                             'count',
//                             $item['quantity']
//                         );

//                     } else {

//                         // بررسی موجودی محصول ساده
//                         $availableCount = (int) ($dbProduct->count ?? 0);

//                         if ($item['quantity'] > $availableCount) {
//                             throw ValidationException::withMessages([
//                                 'products' => "موجودی محصول «{$dbProduct->title}» کافی نیست.",
//                             ]);
//                         }

//                         $dbProduct->decrement(
//                             'count',
//                             $item['quantity']
//                         );
//                     }

//                     // قیمت نهایی محصول
//                     $unitPrice = $this->resolveOrderUnitPrice(
//                         $dbProduct,
//                         $featureValue
//                     );

//                     // قیمت اصلی محصول
//                     $originalUnitPrice = $this->resolveOriginalUnitPrice(
//                         $dbProduct,
//                         $featureValue,
//                         $unitPrice
//                     );

//                     // ذخیره مشخصات ویژگی‌ها
//                     $snapshotOptions = $featureValue
//                         ? $this->buildFeatureSnapshot($featureValue)
//                         : null;

//                         $unitWeight = $featureValue
//                             ? (float) ($featureValue->weight ?? $dbProduct->weight ?? 0)
//                             : (float) ($dbProduct->weight ?? 0);

//                         $totalWeight += $unitWeight * $item['quantity'];
//                     // ذخیره محصول در سفارش
//                     carts::create([
//                         'product_id' => $dbProduct->id,
//                         'feature_value_id' => $featureValue?->id,
//                         'user_id' => $user->id,
//                         'order_id' => $order->id,
//                         'quantity' => $item['quantity'],

//                         'snapshot_title' => $dbProduct->title,
//                         'snapshot_options' => $snapshotOptions,
//                         'snapshot_sku' => null,

//                         // قیمت‌های ذخیره‌شده در لحظه سفارش
//                         'original_unit_price' => $originalUnitPrice,
//                         'final_unit_price' => $unitPrice,

//                         // فیلدهای قبلی
//                         'unit_price' => $unitPrice,
//                         'line_total' => $unitPrice * $item['quantity'],
//                     ]);
//                 }

//                 /*
//                  * ثبت پکیج‌ها
//                  */
//                 foreach ($packs as $item) {

//                     $pack = \App\Models\pack::query()
//                         ->lockForUpdate()
//                         ->find($item['pack_id']);

//                     if (!$pack) {
//                         throw ValidationException::withMessages([
//                             'packs' => 'یکی از پکیج‌های سبد خرید دیگر وجود ندارد.',
//                         ]);
//                     }

//                     // قیمت اصلی پکیج
//                     $originalUnitPrice = (int) (
//                         $pack->primary_price ?? 0
//                     );

//                     // قیمت نهایی پکیج
//                     $unitPrice = (
//                         $pack->secondary_price !== null &&
//                         (int) $pack->secondary_price > 0
//                     )
//                         ? (int) $pack->secondary_price
//                         : $originalUnitPrice;

//                     $originalUnitPrice = max(
//                         $originalUnitPrice,
//                         $unitPrice
//                     );

//                     carts::create([
//                         'pack_id' => $pack->id,
//                         'user_id' => $user->id,
//                         'order_id' => $order->id,
//                         'quantity' => $item['quantity'],

//                         'snapshot_title' => $pack->title
//                             ?? $pack->name
//                             ?? 'پکیج',

//                         // قیمت‌های ذخیره‌شده در لحظه سفارش
//                         'original_unit_price' => $originalUnitPrice,
//                         'final_unit_price' => $unitPrice,

//                         // فیلدهای قبلی
//                         'unit_price' => $unitPrice,
//                         'line_total' => $unitPrice * $item['quantity'],
//                     ]);
//                 }
//                 $order->update(['total_weight' => $totalWeight]);
//             });

//         } catch (\Throwable $exception) {

//             // در صورت خطا، تصویر رسید حذف شود
//             Storage::disk('public')->delete($receiptPath);

//             throw $exception;
//         }

//         return redirect('/')
//             ->with('clearStorage', true)
//             ->with('message', 'سفارش شما با موفقیت ثبت شد.');
//     }

//     /**
//      * لیست سفارش‌ها در پنل مدیریت
//      */
//     public function index()
//     {
// //        $orders = orders::orderBy('date', 'desc')
// //            ->orderBy('time', 'desc')
// //            ->get();
//         $orders = orders::with([
//             'user',
//             'state',
//             'carts.product',
//             'carts.pack',
//             'carts.featureValue',
//         ])
//             ->orderBy('date', 'desc')
//             ->orderBy('time', 'desc')
//             ->get();

//         $categories = category::with('products')
//             ->has('products')
//             ->get();

//         $products = product::where('show_in_home', 1)->get();

//         foreach ($products as $product) {

//             if ($product->media->isNotEmpty()) {

//                 foreach ($product->media as $media) {

//                     if ($media['is_main']) {
//                         $product['mainImg'] = $media['media_path'];
//                         break;
//                     } else {
//                         $product['mainImg'] = 'default.jpg';
//                     }
//                 }

//             } else {
//                 $product['mainImg'] = 'default.jpg';
//             }
//         }

//         $setting = homeSetting::document();

//         return view('admin.order.index', [
//             'categories' => $categories,
//             'products' => $products,
//             'orders' => $orders,
//             'setting' => $setting,
//         ]);
//     }

//     /**
//      * سفارش‌های کاربر
//      */
//     public function userOrders()
//     {
//         $orders = orders::with([
//             'user',
//             'state',
//             'carts.product',
//             'carts.pack',
//             'carts.featureValue',
//         ])->where('user_id', Auth::id())
//             ->orderBy('date', 'desc')
//             ->orderBy('time', 'desc')
//             ->get();

//         $categories = category::with('products')
//             ->has('products')
//             ->get();

//         $products = product::where('show_in_home', 1)->get();

//         foreach ($products as $product) {

//             if ($product->media->isNotEmpty()) {

//                 foreach ($product->media as $media) {

//                     if ($media['is_main']) {
//                         $product['mainImg'] = $media['media_path'];
//                         break;
//                     } else {
//                         $product['mainImg'] = 'default.jpg';
//                     }
//                 }

//             } else {
//                 $product['mainImg'] = 'default.jpg';
//             }
//         }

//         $setting = homeSetting::document();

//         return view('admin.order.userOrders', [
//             'categories' => $categories,
//             'products' => $products,
//             'orders' => $orders,
//             'setting' => $setting,
//         ]);
//     }

//     /**
//      * دریافت جزئیات سفارش و محاسبه مبالغ فاکتور
//      *
//      * orderTotal:
//      * مجموع قیمت اصلی محصولات و پکیج‌ها قبل از تخفیف
//      *
//      * totalDiscount:
//      * مجموع قیمت نهایی محصولات و پکیج‌ها بعد از تخفیف
//      */



//     public function showItems(orders $order)
//     {
//         $order->load([
//             'user',
//             'state',
//             'address.city.province',
//             'carts' => function ($query) {
//                 $query->with([
//                     'product.media',
//                     'pack',
//                     'featureValue.feature.parentValue.feature',
//                 ]);
//             },
//         ]);

//         $orderTotal = 0;
//         $productsFinalTotal = 0;

//         foreach ($order->carts as $cart) {

//             $quantity = (int) ($cart->quantity ?? 0);

//             $product = $cart->product;
//             $featureValue = $cart->featureValue;
//             $pack = $cart->pack;

//             // محاسبه قیمت واحد
//             if ($cart->unit_price !== null) {

//                 // قیمت ذخیره‌شده هنگام ثبت سفارش
//                 $finalUnitPrice = (int) $cart->unit_price;

//             } elseif ($pack) {

//                 // قیمت پکیج
//                 $finalUnitPrice = (int) ($pack->primary_price ?? 0);

//             } elseif ($featureValue) {

//                 // قیمت محصول متغیر
//                 $finalUnitPrice = (int) (
//                     $featureValue->special_price
//                     ?? $featureValue->price
//                     ?? $featureValue->original_price
//                     ?? $product?->primary_price
//                     ?? 0
//                 );

//             } else {

//                 // قیمت محصول ساده
//                 $finalUnitPrice = (int) ($product?->primary_price ?? 0);
//             }

//             // محاسبه مبلغ نهایی ردیف
//             $finalTotal = $cart->line_total !== null
//                 ? (int) $cart->line_total
//                 : ($finalUnitPrice * $quantity);

//             // محاسبه قیمت اولیه برای تخفیف
//             $originalUnitPrice = $finalUnitPrice;

//             if ($pack) {

//                 $originalUnitPrice = (int) (
//                     $pack->primary_price ?? $finalUnitPrice
//                 );

//             } elseif ($product) {

//                 $originalUnitPrice = $this->resolveOriginalUnitPrice(
//                     $product,
//                     $featureValue,
//                     $finalUnitPrice
//                 );
//             }

//             $originalUnitPrice = max(
//                 $originalUnitPrice,
//                 $finalUnitPrice
//             );

//             $orderTotal += $originalUnitPrice * $quantity;

//             $productsFinalTotal += $finalTotal;
//         }

//         // محاسبه تخفیف کل
//         $totalDiscount = max(
//             0,
//             $orderTotal - $productsFinalTotal
//         );

//         // هزینه ارسال
//         // $shippingCost = 0;
//         // هزینه ارسال: سفارش‌های قدیمی (بدون total_weight) هزینه ارسال نداشتن
//         if ($order->total_weight === null || $order->carts->isEmpty()) {
//             $shippingCost = 0;
//         } else {
//             $setting = homeSetting::document();
//             $base  = (float) ($setting['initialPrice'] ?? 0);
//             $perKg = (float) ($setting['pricePerWeight'] ?? 0);

//             $kg = max(1, (int) ceil(round((float) $order->total_weight, 3)));

//             $shippingCost = (int) round($base + ($kg - 1) * $perKg);
//         }

//         $order->setAttribute('orderTotal', $orderTotal);
//         $order->setAttribute('totalDiscount', $totalDiscount);
//         $order->setAttribute('productsFinalTotal', $productsFinalTotal);
//         $order->setAttribute('shippingCost', $shippingCost);
//         // هزینه سفارش (محصولات + ارسال) و مبلغ ثبت‌شده به‌عنوان پرداخت‌شده
//         $order->setAttribute('orderCost', $productsFinalTotal + $shippingCost);
//         $order->setAttribute('paidAmount', (int) $order->cost);

//         return response()->json($order);
//     }

//     /**
//      * خالی کردن سبد خرید کاربر
//      */
//     public function cancelAll(User $user)
//     {
//         carts::where('user_id', $user->id)
//             ->whereNull('order_id')
//             ->delete();

//         return response()->json('ok');
//     }

//     /**
//      * تغییر وضعیت سفارش
//      */
//     public function acceptOrder(Request $request)
//     {
//         $request->validate([
//             'order_id' => ['required', 'integer'],
//             'status' => ['required', 'integer'],
//         ]);

//         $order = orders::with([
//             'state',
//             'carts.product',
//             'carts.featureValue',
//         ])->findOrFail($request->order_id);

//         if ((int) $request->status === 1) {
//             $order->order_status_id = 2;
//         }

//         if ((int) $request->status === 2) {
//             $order->order_status_id = 3;
//         }

//         if ((int) $request->status === 3) {
//             $order->order_status_id = 4;
//         }

//         $order->save();

//         $order->load('state');

//         return response()->json($order);
//     }

//     public function uploadReceiptImage(Request $request){
//         $name = time()."_".$request->receipt->getClientOriginalName();
//         $path = $request->receipt->storeAs('receipt', $name, 'public');
//         return response()->json($path);
//     }
//     public function removeReceiptImage(Request $request){
//         $name = $request->receipt;
//         Storage::disk('public')->delete($name);
//         return response()->json('ok');
//     }
// }


namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\address;
use App\Models\carts;
use App\Models\category;
use App\Models\orders;
use App\Models\product;
use App\Models\ProductFeatureValue;
use App\Models\User;
use App\Models\role_user;
use App\Models\order_status;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Log;

class OrdersController extends Controller
{
    public function create()
    {
        $setting = homeSetting::document();

        return view('user.order.create', [
            'setting' => $setting,
        ]);
    }

    /**
     * تبدیل محصولات ارسالی checkout به آرایه
     */
     
     private function positivePrice($value): ?int
{
    $value = (int) $value;
    return $value > 0 ? $value : null;
}
    private function decodeCheckoutItems($items, string $field): array
    {
        if (is_string($items)) {
            $items = json_decode($items, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw ValidationException::withMessages([
                    $field => 'اطلاعات اقلام سفارش معتبر نیست.',
                ]);
            }
        }

        if ($items === null || $items === '') {
            return [];
        }

        if (!is_array($items)) {
            throw ValidationException::withMessages([
                $field => 'ساختار اقلام سفارش معتبر نیست.',
            ]);
        }

        return $items;
    }

    /**
     * ساخت snapshot مسیر ویژگی‌ها از leaf تا ریشه
     */
    private function buildFeatureSnapshot(ProductFeatureValue $value): array
    {
        $snapshot = [];
        $current = $value;
        $visited = [];

        while ($current && !in_array((int) $current->id, $visited, true)) {
            $visited[] = (int) $current->id;

            $feature = $current->feature;

            if (!$feature) {
                break;
            }

            array_unshift($snapshot, [
                'feature_id' => (int) $feature->id,
                'feature_name' => (string) $feature->name,
                'value_id' => (int) $current->id,
                'value_name' => (string) $current->name,
            ]);

            $current = $feature->parentValue;
        }

        return $snapshot;
    }

    /**
     * دریافت قیمت نهایی محصول از دیتابیس
     */
    private function resolveOrderUnitPrice(product $product, ?ProductFeatureValue $featureValue): int
{
    // محصول متغیر: قیمت ترکیب (فقط اگر واقعاً قیمت داشته باشد)
    if ($featureValue) {
        $price = $this->positivePrice($featureValue->special_price)
            ?? $this->positivePrice($featureValue->original_price);

        if ($price !== null) {
            return $price;
        }
    }

    // محصول ثابت: قیمت خود محصول
    return $this->positivePrice($product->secondary_price)
        ?? $this->positivePrice($product->primary_price)
        ?? 0;
}


    /**
     * دریافت قیمت اصلی محصول
     */
    private function resolveOriginalUnitPrice(product $product, ?ProductFeatureValue $featureValue, int $finalUnitPrice): int
{
    $featureHasPrice = $featureValue && (
        $this->positivePrice($featureValue->special_price) ||
        $this->positivePrice($featureValue->original_price)
    );

    $original = $featureHasPrice
        ? $this->positivePrice($featureValue->original_price)
        : $this->positivePrice($product->primary_price);

    return max($original ?? $finalUnitPrice, $finalUnitPrice);
}

    /**
     * تبدیل مبلغ ارسالی از فرم (ممکن است ارقام فارسی و جداکننده هزارگان داشته باشد) به عدد صحیح
     */
    private function normalizeMoney($value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        $value = strtr((string) $value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '٫' => '.',
        ]);

        $value = preg_replace('/[^\d.]/', '', $value);

        return $value === '' ? 0 : (int) round((float) $value);
    }

    /**
     * ثبت سفارش
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'family' => ['required', 'string', 'max:191'],
            'phoneNumber' => ['required', 'string', 'max:30'],
            'cityId' => ['required', 'integer', 'exists:province_cities,id'],
            'address' => ['required', 'string', 'max:2000'],
            'postalCode' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:191'],
            'nationalCode' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:6'],
            'receiptToken' => ['required', 'string', 'max:500'],
            'products' => ['nullable'],
            'packs' => ['nullable'],
            'description' => ['nullable', 'string'],
            'descriptoin' => ['nullable', 'string'],
            'totalPrice' => ['nullable'],
            'discuntCode' => ['nullable', 'integer'],
        ], [
            'name.required' => 'وارد کردن نام ضروری است.',
            'family.required' => 'وارد کردن نام خانوادگی ضروری است.',
            'phoneNumber.required' => 'وارد کردن شماره تلفن ضروری است.',
            'cityId.required' => 'انتخاب شهر ضروری است.',
            'address.required' => 'وارد کردن آدرس ضروری است.',
            'postalCode.required' => 'وارد کردن کدپستی ضروری است.',
            'receiptToken.required' => 'بارگذاری رسید پرداخت ضروری است.',
            'receiptToken.string' => 'مسیر فایل رسید معتبر نیست.',
        ]);

        $products = $this->decodeCheckoutItems(
            $request->input('products'),
            'products'
        );

        $packs = $this->decodeCheckoutItems(
            $request->input('packs'),
            'packs'
        );

        if (empty($products) && empty($packs)) {
            throw ValidationException::withMessages([
                'products' => 'سبد خرید خالی است. لطفاً ابتدا محصولی به سبد خرید اضافه کنید.',
            ]);
        }

        // نرمال‌سازی محصولات
        $products = array_values(array_map(function ($item) {
            if (!is_array($item)) {
                return [];
            }

            return [
                'product_id' => (int) ($item['product_id'] ?? $item['id'] ?? 0),
                'feature_value_id' => !empty($item['feature_value_id'])
                    ? (int) $item['feature_value_id']
                    : null,
                'quantity' => (int) ($item['quantity'] ?? 0),
            ];
        }, $products));

        // نرمال‌سازی پکیج‌ها
        $packs = array_values(array_map(function ($item) {
            if (!is_array($item)) {
                return [];
            }

            return [
                'pack_id' => (int) ($item['pack_id'] ?? $item['id'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 0),
            ];
        }, $packs));

        // $totalWeight = 0;
        foreach ($products as $item) {
            if ($item['product_id'] < 1 || $item['quantity'] < 1) {
                throw ValidationException::withMessages([
                    'products' => 'شناسه یا تعداد یکی از محصولات سبد خرید معتبر نیست.',
                ]);
            }
        }

        foreach ($packs as $item) {
            if ($item['pack_id'] < 1 || $item['quantity'] < 1) {
                throw ValidationException::withMessages([
                    'packs' => 'شناسه یا تعداد یکی از پکیج‌های سبد خرید معتبر نیست.',
                ]);
            }
        }

        // دریافت مسیر رسیدی که قبلاً با AJAX آپلود شده است
        $receiptPath = $request->input('receiptToken');

        // مسیر باید متعلق به پوشه رسیدها باشد و فایل واقعاً وجود داشته باشد
        if (
            strpos($receiptPath, 'receipt/') !== 0 ||
            !Storage::disk('public')->exists($receiptPath)
        ) {
            throw ValidationException::withMessages([
                'receiptToken' => 'فایل رسید پیدا نشد. لطفاً دوباره رسید را بارگذاری کنید.',
            ]);
        }

        $name = $request->input('name');
        $family = $request->input('family');
        $cityId = (int) $request->input('cityId');
        $addressText = $request->input('address');
        $postalCode = $request->input('postalCode');
        $phoneNumber = $request->input('phoneNumber');
        $email = $request->input('email');
        $nationalCode = $request->input('nationalCode');

        $discuntCode_id = $request->filled('discuntCode')
            ? (int) $request->input('discuntCode')
            : null;
        $totalPrice = $this->normalizeMoney($request->input('totalPrice'));
        $shipping_cost = $this->normalizeMoney($request->input('shipping_cost'));

        $description = $request->input(
            'description',
            $request->input('descriptoin')
        );

        $password = $request->filled('password')
            ? Hash::make($request->input('password'))
            : null;

        try {
            DB::transaction(function () use (
                $name,
                $family,
                $cityId,
                $addressText,
                $postalCode,
                $phoneNumber,
                $email,
                $nationalCode,
                $description,
                $password,
                $discuntCode_id,
                $totalPrice,
                $receiptPath,
                $products,
                $packs,
                $shipping_cost
                ) {

                // ثبت یا بروزرسانی کاربر
                $userData = [
                    'name' => $name,
                    'family' => $family,
                    'phoneNumber' => $phoneNumber,
                    'email' => $email,
                    'nationalCode' => $nationalCode,
                ];

                if ($password !== null) {
                    $userData['password'] = $password;
                }

                User::upsert(
                    [$userData],
                    ['phoneNumber'],
                    $password !== null
                        ? [
                            'name',
                            'family',
                            'email',
                            'nationalCode',
                            'password'
                        ]
                        : [
                            'name',
                            'family',
                            'email',
                            'nationalCode'
                        ]
                );

                $user = User::where('phoneNumber', $phoneNumber)
                    ->firstOrFail();

                $userRoleIds = $user->roles
                    ->pluck('id')
                    ->map(fn($id) => (int) $id)
                    ->all();

                if (
                    !in_array(1, $userRoleIds, true) &&
                    !in_array(2, $userRoleIds, true)
                ) {
                    role_user::firstOrCreate([
                        'role_id' => 2,
                        'user_id' => $user->id,
                    ]);
                }

                // ثبت آدرس
                $address = address::firstOrCreate([
                    'user_id' => $user->id,
                    'address' => $addressText,
                    'city_id' => $cityId,
                    'postalCode' => $postalCode,
                ]);

                // تاریخ و ساعت
                $dateTime = explode(' ', (string) verta());

                $date = isset($dateTime[0])
                    ? implode('/', explode('-', $dateTime[0]))
                    : now()->format('Y/m/d');

                $time = isset($dateTime[1])
                    ? implode(':', array_slice(explode(':', $dateTime[1]), 0, 2))
                    : now()->format('H:i');

                // ایجاد سفارش
                // dd( $totalPrice);
                Log::info($totalPrice);
                $order = orders::create([
                    'user_id' => $user->id,
                    'description' => $description,
                    'receipt' => $receiptPath,
                    'onlinePayment' => 0,
                    'address_id' => $address->id,
                    'order_status_id' => 1,
                    'discuntCode_id' => $discuntCode_id ?? null,
                    'cost' => $totalPrice,
                    'shipping_cost' => $shipping_cost,
                    'date' => $date,
                    'time' => $time,
                ]);

                $order->update([
                    'order_code' => '100' . $order->id,
                ]);

                /*
                 * ثبت محصولات
                 */
                $totalWeight = 0;
                foreach ($products as $item) {

                    $dbProduct = product::query()
                        ->lockForUpdate()
                        ->find($item['product_id']);

                    if (!$dbProduct) {
                        throw ValidationException::withMessages([
                            'products' => 'یکی از محصولات سبد خرید دیگر وجود ندارد.',
                        ]);
                    }

                    $hasVariableFeatures = DB::table('product_features')
                        ->where('product_id', $dbProduct->id)
                        ->whereNull('parent_value_id')
                        ->exists();

                    $featureValue = null;
                    $featureValueId = $item['feature_value_id'];

                    if ($hasVariableFeatures && !$featureValueId) {
                        throw ValidationException::withMessages([
                            'products' => "برای محصول «{$dbProduct->title}» باید یک ترکیب نهایی انتخاب شود.",
                        ]);
                    }

                    if (!$hasVariableFeatures && $featureValueId) {
                        throw ValidationException::withMessages([
                            'products' => "محصول «{$dbProduct->title}» ساده است و ترکیب ویژگی ندارد.",
                        ]);
                    }

                    if ($featureValueId) {

                        $featureValue = ProductFeatureValue::query()
                            ->with(['feature.parentValue.feature'])
                            ->lockForUpdate()
                            ->find($featureValueId);

                        if (
                            !$featureValue ||
                            !$featureValue->feature ||
                            (int) $featureValue->feature->product_id !== (int) $dbProduct->id
                        ) {
                            throw ValidationException::withMessages([
                                'products' => "ترکیب انتخاب‌شده برای محصول «{$dbProduct->title}» معتبر نیست.",
                            ]);
                        }

                        // بررسی نهایی بودن مقدار ویژگی
                        $hasChildren = DB::table('product_features')
                            ->where('parent_value_id', $featureValue->id)
                            ->exists();

                        if ($hasChildren) {
                            throw ValidationException::withMessages([
                                'products' => "برای محصول «{$dbProduct->title}» باید آخرین زیرمقدار ویژگی انتخاب شود.",
                            ]);
                        }

                        // بررسی موجودی ویژگی
                        $availableCount = (int) $featureValue->count;

                        if ($item['quantity'] > $availableCount) {
                            throw ValidationException::withMessages([
                                'products' => "موجودی ترکیب «{$featureValue->name}» برای محصول «{$dbProduct->title}» کافی نیست.",
                            ]);
                        }

                        $featureValue->decrement(
                            'count',
                            $item['quantity']
                        );

                    } else {

                        // بررسی موجودی محصول ساده
                        $availableCount = (int) ($dbProduct->count ?? 0);

                        if ($item['quantity'] > $availableCount) {
                            throw ValidationException::withMessages([
                                'products' => "موجودی محصول «{$dbProduct->title}» کافی نیست.",
                            ]);
                        }

                        $dbProduct->decrement(
                            'count',
                            $item['quantity']
                        );
                    }

                    // قیمت نهایی محصول
                    $unitPrice = $this->resolveOrderUnitPrice(
                        $dbProduct,
                        $featureValue
                    );

                    // قیمت اصلی محصول
                    $originalUnitPrice = $this->resolveOriginalUnitPrice(
                        $dbProduct,
                        $featureValue,
                        $unitPrice
                    );

                    // ذخیره مشخصات ویژگی‌ها
                    $snapshotOptions = $featureValue
                        ? $this->buildFeatureSnapshot($featureValue)
                        : null;

                        $unitWeight = $featureValue
                            ? (float) ($featureValue->weight ?? $dbProduct->weight ?? 0)
                            : (float) ($dbProduct->weight ?? 0);

                        $totalWeight += $unitWeight * $item['quantity'];
                    // ذخیره محصول در سفارش
                    carts::create([
                        'product_id' => $dbProduct->id,
                        'feature_value_id' => $featureValue?->id,
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'quantity' => $item['quantity'],

                        'snapshot_title' => $dbProduct->title,
                        'snapshot_options' => $snapshotOptions,
                        'snapshot_sku' => null,

                        // قیمت‌های ذخیره‌شده در لحظه سفارش
                        'original_unit_price' => $originalUnitPrice,
                        'final_unit_price' => $unitPrice,

                        // فیلدهای قبلی
                        'unit_price' => $unitPrice,
                        'line_total' => $unitPrice * $item['quantity'],
                    ]);
                }

                /*
                 * ثبت پکیج‌ها
                 */
                foreach ($packs as $item) {

                    $pack = \App\Models\pack::query()
                        ->lockForUpdate()
                        ->find($item['pack_id']);

                    if (!$pack) {
                        throw ValidationException::withMessages([
                            'packs' => 'یکی از پکیج‌های سبد خرید دیگر وجود ندارد.',
                        ]);
                    }

                    // قیمت اصلی پکیج
                    $originalUnitPrice = (int) (
                        $pack->primary_price ?? 0
                    );

                    // قیمت نهایی پکیج
                    $unitPrice = (
                        $pack->secondary_price !== null &&
                        (int) $pack->secondary_price > 0
                    )
                        ? (int) $pack->secondary_price
                        : $originalUnitPrice;

                    $originalUnitPrice = max(
                        $originalUnitPrice,
                        $unitPrice
                    );

                    // اضافه کردن وزن پکیج به وزن کل سفارش
                    $totalWeight += (float) ($pack->weight ?? 0) * $item['quantity'];

                    carts::create([
                        'pack_id' => $pack->id,
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'quantity' => $item['quantity'],

                        'snapshot_title' => $pack->title
                            ?? $pack->name
                            ?? 'پکیج',

                        // قیمت‌های ذخیره‌شده در لحظه سفارش
                        'original_unit_price' => $originalUnitPrice,
                        'final_unit_price' => $unitPrice,

                        // فیلدهای قبلی
                        'unit_price' => $unitPrice,
                        'line_total' => $unitPrice * $item['quantity'],
                    ]);
                }
                $order->update(['total_weight' => $totalWeight]);
            });

        } catch (\Throwable $exception) {
            // رسید از قبل با AJAX آپلود شده است؛ در صورت خطای ثبت سفارش آن را حذف نمی‌کنیم
            // تا کاربر بتواند بدون آپلود مجدد، فرم را دوباره ارسال کند.
            throw $exception;
        }

        return redirect('/')
            ->with('clearStorage', true)
            ->with('message', 'سفارش شما با موفقیت ثبت شد.');
    }

    /**
     * لیست سفارش‌ها در پنل مدیریت
     */
    public function index()
    {
//        $orders = orders::orderBy('date', 'desc')
//            ->orderBy('time', 'desc')
//            ->get();
        $orders = orders::with([
            'user',
            'state',
            'carts.product',
            'carts.pack',
            'carts.featureValue',
        ])
        ->orderBy('date', 'desc')
        ->orderBy('time', 'desc')
        ->get();
        
        $categories = category::with('products')
            ->has('products')
            ->get();

        $products = product::where('show_in_home', 1)->get();

        foreach ($products as $product) {

            if ($product->media->isNotEmpty()) {

                foreach ($product->media as $media) {

                    if ($media['is_main']) {
                        $product['mainImg'] = $media['media_path'];
                        break;
                    } else {
                        $product['mainImg'] = 'default.jpg';
                    }
                }

            } else {
                $product['mainImg'] = 'default.jpg';
            }
        }

        $setting = homeSetting::document();

        return view('admin.order.index', [
            'categories' => $categories,
            'products' => $products,
            'orders' => $orders,
            'setting' => $setting,
            'states' => order_status::all()
        ]);
    }

    /**
     * سفارش‌های کاربر
     */
    public function userOrders()
    {
        $orders = orders::with([
            'user',
            'state',
            'carts.product',
            'carts.pack',
            'carts.featureValue',
        ])->where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        $categories = category::with('products')
            ->has('products')
            ->get();

        $products = product::where('show_in_home', 1)->get();

        foreach ($products as $product) {

            if ($product->media->isNotEmpty()) {

                foreach ($product->media as $media) {

                    if ($media['is_main']) {
                        $product['mainImg'] = $media['media_path'];
                        break;
                    } else {
                        $product['mainImg'] = 'default.jpg';
                    }
                }

            } else {
                $product['mainImg'] = 'default.jpg';
            }
        }

        $setting = homeSetting::document();

        return view('admin.order.userOrders', [
            'categories' => $categories,
            'products' => $products,
            'orders' => $orders,
            'setting' => $setting,
        ]);
    }

    /**
     * دریافت جزئیات سفارش و محاسبه مبالغ فاکتور
     *
     * orderTotal:
     * مجموع قیمت اصلی محصولات و پکیج‌ها قبل از تخفیف
     *
     * totalDiscount:
     * مجموع قیمت نهایی محصولات و پکیج‌ها بعد از تخفیف
     */



    public function showItems(orders $order)
    {
        $order->load([
            'user',
            'state',
            'address.city.province',
            'carts' => function ($query) {
                $query->with([
                    'product.media',
                    'pack',
                    'featureValue.feature.parentValue.feature',
                ]);
            },
        ]);

        $orderTotal = 0;
        $productsFinalTotal = 0;

        foreach ($order->carts as $cart) {

            $quantity = (int) ($cart->quantity ?? 0);

            $product = $cart->product;
            $featureValue = $cart->featureValue;
            $pack = $cart->pack;

            // محاسبه قیمت واحد
            if ($cart->unit_price !== null) {

                // قیمت ذخیره‌شده هنگام ثبت سفارش
                $finalUnitPrice = (int) $cart->unit_price;

            } elseif ($pack) {

                // قیمت پکیج
                $finalUnitPrice = (int) ($pack->primary_price ?? 0);

            } elseif ($featureValue) {

                // قیمت محصول متغیر
                $finalUnitPrice = (int) (
                    $featureValue->special_price
                    ?? $featureValue->price
                    ?? $featureValue->original_price
                    ?? $product?->primary_price
                    ?? 0
                );

            } else {

                // قیمت محصول ساده
                $finalUnitPrice = (int) ($product?->primary_price ?? 0);
            }

            // محاسبه مبلغ نهایی ردیف
            $finalTotal = $cart->line_total !== null
                ? (int) $cart->line_total
                : ($finalUnitPrice * $quantity);

            // محاسبه قیمت اولیه برای تخفیف
            $originalUnitPrice = $finalUnitPrice;

            if ($pack) {

                $originalUnitPrice = (int) (
                    $pack->primary_price ?? $finalUnitPrice
                );

            } elseif ($product) {

                $originalUnitPrice = $this->resolveOriginalUnitPrice(
                    $product,
                    $featureValue,
                    $finalUnitPrice
                );
            }

            $originalUnitPrice = max(
                $originalUnitPrice,
                $finalUnitPrice
            );

            $orderTotal += $originalUnitPrice * $quantity;

            $productsFinalTotal += $finalTotal;
        }

        // محاسبه تخفیف کل
        $totalDiscount = max(
            0,
            $orderTotal - $productsFinalTotal
        );

        // هزینه ارسال
        // $shippingCost = 0;
        // هزینه ارسال: سفارش‌های قدیمی (بدون total_weight) هزینه ارسال نداشتن
        if ($order->total_weight === null || $order->carts->isEmpty()) {
            $shippingCost = 0;
        } else {
            $setting = homeSetting::document();
            $base  = (float) ($setting['initialPrice'] ?? 0);
            $perKg = (float) ($setting['pricePerWeight'] ?? 0);

            $kg = max(1, (int) ceil(round((float) $order->total_weight, 3)));

            $shippingCost = (int) round($base + ($kg - 1) * $perKg);
        }

        $order->setAttribute('orderTotal', $orderTotal);
        $order->setAttribute('totalDiscount', $totalDiscount);
        $order->setAttribute('productsFinalTotal', $productsFinalTotal);
        $order->setAttribute('shippingCost', $shippingCost);
        // هزینه سفارش (محصولات + ارسال) و مبلغ ثبت‌شده به‌عنوان پرداخت‌شده
        $order->setAttribute('orderCost', $productsFinalTotal + $shippingCost);
        $order->setAttribute('paidAmount', (int) $order->cost);

        return response()->json($order);
    }

    /**
     * خالی کردن سبد خرید کاربر
     */
    public function cancelAll(User $user)
    {
        carts::where('user_id', $user->id)
            ->whereNull('order_id')
            ->delete();

        return response()->json('ok');
    }

    /**
     * تغییر وضعیت سفارش
     */
    // public function acceptOrder(Request $request)
    // {
    //     $request->validate([
    //         'order_id' => ['required', 'integer'],
    //         'status' => ['required', 'integer'],
    //     ]);

    //     $order = orders::with([
    //         'state',
    //         'carts.product',
    //         'carts.featureValue',
    //     ])->findOrFail($request->order_id);

    //     if ((int) $request->status === 1) {
    //         $order->order_status_id = 2;
    //     }

    //     if ((int) $request->status === 2) {
    //         $order->order_status_id = 3;
    //     }

    //     if ((int) $request->status === 3) {
    //         $order->order_status_id = 4;
    //     }

    //     $order->save();

    //     $order->load('state');

    //     return response()->json($order);
    // }
public function acceptOrder(Request $request)
{
    $request->validate([
        'order_id' => ['required', 'integer'],
        'status' => ['required', 'integer', 'exists:order_statuses,id'],
    ]);

    $order = orders::with([
        'state',
        'carts.product',
        'carts.featureValue',
    ])->findOrFail($request->order_id);

    $order->order_status_id = (int) $request->status;
    $order->save();

    $order->load('state');

    public function uploadReceiptImage(Request $request)
    {
        $request->validate([
            'receipt' => ['required', 'image', 'max:5120'],
        ], [
            'receipt.required' => 'لطفاً تصویر رسید را انتخاب کنید.',
            'receipt.image' => 'فایل رسید باید تصویر باشد.',
            'receipt.max' => 'حجم تصویر رسید نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        $file = $request->file('receipt');
        $name = now()->format('YmdHis') . '_' . Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('receipt', $name, 'public');

        if (!$path) {
            return response()->json(['message' => 'ذخیره تصویر رسید انجام نشد.'], 500);
        }

        return response()->json($path);
    }

    public function removeReceiptImage(Request $request)
    {
        $request->validate([
            'receipt' => ['required', 'string', 'max:500'],
        ]);

        $name = $request->input('receipt');

        // اجازه حذف فایل خارج از پوشه رسیدها داده نمی‌شود
        if (strpos($name, 'receipt/') === 0) {
            Storage::disk('public')->delete($name);
        }

        return response()->json('ok');
    }
}