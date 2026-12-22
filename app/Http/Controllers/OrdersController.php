<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\address;
use App\Models\carts;
use App\Models\category;
use App\Models\order_status;
use App\Models\orders;
use App\Models\product;
use App\Models\ProductFeatureValue;
use App\Models\role_user;
use App\Models\User;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
        
        Log::info($value);
        while ($current && !in_array((int) $current->id, $visited, true)) {
            $visited[] = (int) $current->id;

            $feature = $current->feature;
            foreach ($feature->values as $featureValue) {
                if($featureValue->product_feature_id==$feature->id){
                    $third_price=$featureValue->third_price;
                }
            }
            if (!$feature) {
                break;
            }

            array_unshift($snapshot, [
                'feature_id' => (int) $feature->id,
                'feature_name' => (string) $feature->name,
                'value_id' => (int) $current->id,
                'value_name' => (string) $current->name,
                'primary_price' => (string) $current->original_price,
                'secondary_price' => (string) $current->special_price,
                'third_price' => (string) $third_price,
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
        // محصول متغیر: ابتدا قیمت ویژه همان ترکیب
        if ($featureValue) {
            return $this->positivePrice($featureValue->third_price)
                ?? $this->positivePrice($featureValue->special_price)
                ?? $this->positivePrice($featureValue->original_price)
                ?? 0;
        }

        // محصول ساده: ابتدا قیمت ویژه محصول
        return $this->positivePrice($product->third_price)
            ?? $this->positivePrice($product->secondary_price)
            ?? $this->positivePrice($product->primary_price)
            ?? 0;
    }

    /**
     * دریافت قیمت اصلی محصول
     */
    private function resolveOriginalUnitPrice(product $product, ?ProductFeatureValue $featureValue, int $finalUnitPrice): int
    {
        $featureHasPrice = $featureValue && (
            $this->positivePrice($featureValue->third_price) ||
            $this->positivePrice($featureValue->special_price) ||
            $this->positivePrice($featureValue->original_price)
        );

        $original = $featureHasPrice
            ? $this->positivePrice($featureValue->original_price)
                ?? $this->positivePrice($product->primary_price)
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
            '۰' => '0',
            '۱' => '1',
            '۲' => '2',
            '۳' => '3',
            '۴' => '4',
            '۵' => '5',
            '۶' => '6',
            '۷' => '7',
            '۸' => '8',
            '۹' => '9',
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
            '٫' => '.',
        ]);

        $value = preg_replace('/[^\d.]/', '', $value);

        return $value === '' ? 0 : (int) round((float) $value);
    }

    /**
     * ثبت سفارش
     */
    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'name' => ['required', 'string', 'max:191'],
    //         'family' => ['required', 'string', 'max:191'],
    //         'phoneNumber' => ['required', 'string', 'max:30'],
    //         'cityId' => ['required', 'integer', 'exists:province_cities,id'],
    //         'address' => ['required', 'string', 'max:2000'],
    //         'postalCode' => ['required', 'string', 'max:30'],
    //         'email' => ['nullable', 'email', 'max:191'],
    //         'nationalCode' => ['nullable', 'string', 'max:20'],
    //         'password' => ['nullable', 'string', 'min:6'],
    //         'receipt' => ['required', 'image', 'max:5120'],
    //         'products' => ['nullable'],
    //         'packs' => ['nullable'],
    //         'description' => ['nullable', 'string'],
    //         'descriptoin' => ['nullable', 'string'],
    //         'totalPrice' => ['nullable'],
    //         'discuntCode' => ['nullable', 'integer'],
    //     ], [
    //         'name.required' => 'وارد کردن نام ضروری است.',
    //         'family.required' => 'وارد کردن نام خانوادگی ضروری است.',
    //         'phoneNumber.required' => 'وارد کردن شماره تلفن ضروری است.',
    //         'cityId.required' => 'انتخاب شهر ضروری است.',
    //         'address.required' => 'وارد کردن آدرس ضروری است.',
    //         'postalCode.required' => 'وارد کردن کدپستی ضروری است.',
    //         'receipt.required' => 'بارگذاری رسید پرداخت ضروری است.',
    //         'receipt.image' => 'فایل رسید باید تصویر باشد.',
    //         'receipt.max' => 'حجم تصویر رسید نباید بیشتر از ۵ مگابایت باشد.',
    //     ]);

    //     $products = $this->decodeCheckoutItems(
    //         $request->input('products'),
    //         'products'
    //     );

    //     $packs = $this->decodeCheckoutItems(
    //         $request->input('packs'),
    //         'packs'
    //     );

    //     if (empty($products) && empty($packs)) {
    //         throw ValidationException::withMessages([
    //             'products' => 'سبد خرید خالی است. لطفاً ابتدا محصولی به سبد خرید اضافه کنید.',
    //         ]);
    //     }

    //     // نرمال‌سازی محصولات
    //     $products = array_values(array_map(function ($item) {
    //         if (!is_array($item)) {
    //             return [];
    //         }

    //         return [
    //             'product_id' => (int) ($item['product_id'] ?? $item['id'] ?? 0),
    //             'feature_value_id' => !empty($item['feature_value_id'])
    //                 ? (int) $item['feature_value_id']
    //                 : null,
    //             'quantity' => (int) ($item['quantity'] ?? 0),
    //         ];
    //     }, $products));

    //     // نرمال‌سازی پکیج‌ها
    //     $packs = array_values(array_map(function ($item) {
    //         if (!is_array($item)) {
    //             return [];
    //         }

    //         return [
    //             'pack_id' => (int) ($item['pack_id'] ?? $item['id'] ?? 0),
    //             'quantity' => (int) ($item['quantity'] ?? 0),
    //         ];
    //     }, $packs));

    //     // $totalWeight = 0;
    //     foreach ($products as $item) {
    //         if ($item['product_id'] < 1 || $item['quantity'] < 1) {
    //             throw ValidationException::withMessages([
    //                 'products' => 'شناسه یا تعداد یکی از محصولات سبد خرید معتبر نیست.',
    //             ]);
    //         }
    //     }

    //     foreach ($packs as $item) {
    //         if ($item['pack_id'] < 1 || $item['quantity'] < 1) {
    //             throw ValidationException::withMessages([
    //                 'packs' => 'شناسه یا تعداد یکی از پکیج‌های سبد خرید معتبر نیست.',
    //             ]);
    //         }
    //     }

    //     // ذخیره تصویر رسید
    //     $receipt = $request->file('receipt');

    //     $receiptName = now()->format('YmdHis')
    //         . '_' . Str::uuid()
    //         . '.' . $receipt->getClientOriginalExtension();

    //     // $receiptPath = $receipt->storeAs(
    //     //     'receipts',
    //     //     $receiptName,
    //     //     'public'
    //     // );

    //     $receiptPath = $request->receiptToken;

    //     // if (!$receiptPath) {
    //     //     return back()->withInput()->withErrors([
    //     //         'receipt' => 'ذخیره فایل رسید انجام نشد. لطفاً دوباره تلاش کنید.',
    //     //     ]);
    //     // }

    //     $name = $request->input('name');
    //     $family = $request->input('family');
    //     $cityId = (int) $request->input('cityId');
    //     $addressText = $request->input('address');
    //     $postalCode = $request->input('postalCode');
    //     $phoneNumber = $request->input('phoneNumber');
    //     $email = $request->input('email');
    //     $nationalCode = $request->input('nationalCode');

    //     $discuntCode_id = $request->filled('discuntCode')
    //         ? (int) $request->input('discuntCode')
    //         : null;
    //     $totalPrice = $this->normalizeMoney($request->input('totalPrice'));
    //     $shipping_cost = $this->normalizeMoney($request->input('shipping_cost'));

    //     $description = $request->input(
    //         'description',
    //         $request->input('descriptoin')
    //     );

    //     $password = $request->filled('password')
    //         ? Hash::make($request->input('password'))
    //         : null;

    //     try {
    //         DB::transaction(function () use (
    //             $name,
    //             $family,
    //             $cityId,
    //             $addressText,
    //             $postalCode,
    //             $phoneNumber,
    //             $email,
    //             $nationalCode,
    //             $description,
    //             $password,
    //             $discuntCode_id,
    //             $totalPrice,
    //             $receiptPath,
    //             $products,
    //             $packs,
    //             $shipping_cost
    //         ) {
    //             // ثبت یا بروزرسانی کاربر
    //             $userData = [
    //                 'name' => $name,
    //                 'family' => $family,
    //                 'phoneNumber' => $phoneNumber,
    //                 'email' => $email,
    //                 'nationalCode' => $nationalCode,
    //             ];

    //             if ($password !== null) {
    //                 $userData['password'] = $password;
    //             }

    //             User::upsert(
    //                 [$userData],
    //                 ['phoneNumber'],
    //                 $password !== null
    //                     ? [
    //                         'name',
    //                         'family',
    //                         'email',
    //                         'nationalCode',
    //                         'password'
    //                     ]
    //                     : [
    //                         'name',
    //                         'family',
    //                         'email',
    //                         'nationalCode'
    //                     ]
    //             );

    //             $user = User::where('phoneNumber', $phoneNumber)
    //                 ->firstOrFail();

    //             $userRoleIds = $user
    //                 ->roles
    //                 ->pluck('id')
    //                 ->map(fn($id) => (int) $id)
    //                 ->all();

    //             if (
    //                 !in_array(1, $userRoleIds, true) &&
    //                 !in_array(2, $userRoleIds, true)
    //             ) {
    //                 role_user::firstOrCreate([
    //                     'role_id' => 2,
    //                     'user_id' => $user->id,
    //                 ]);
    //             }

    //             // ثبت آدرس
    //             $address = address::firstOrCreate([
    //                 'user_id' => $user->id,
    //                 'address' => $addressText,
    //                 'city_id' => $cityId,
    //                 'postalCode' => $postalCode,
    //             ]);

    //             // تاریخ و ساعت
    //             $dateTime = explode(' ', (string) verta());

    //             $date = isset($dateTime[0])
    //                 ? implode('/', explode('-', $dateTime[0]))
    //                 : now()->format('Y/m/d');

    //             $time = isset($dateTime[1])
    //                 ? implode(':', array_slice(explode(':', $dateTime[1]), 0, 2))
    //                 : now()->format('H:i');

    //             // ایجاد سفارش
    //             // dd( $totalPrice);

    //             $order = orders::create([
    //                 'user_id' => $user->id,
    //                 'description' => $description,
    //                 'receipt' => $receiptPath,
    //                 'onlinePayment' => 0,
    //                 'address_id' => $address->id,
    //                 'order_status_id' => 1,
    //                 'discuntCode_id' => $discuntCode_id ?? null,
    //                 'cost' => $totalPrice,
    //                 'shipping_cost' => $shipping_cost,
    //                 'date' => $date,
    //                 'time' => $time,
    //             ]);

    //             $order->update([
    //                 'order_code' => '100' . $order->id,
    //             ]);

    //             $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
    //             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //             curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    //             curl_setopt($ch, CURLOPT_HTTPHEADER, [
    //                 'Accept: application/json',
    //                 'Api-Key: osgFftrhVdgwBgUCTgKpESk2mNzHBoIVfCm7cFIj6CMZZPcYSf',
    //                 'Content-Type: application/json'
    //             ]);
    //             $payload = [
    //                 'code' => 'y07pqlYB1J',
    //                 'attributes' => [
    //                     'order_code' => '100' . $order->id,
    //                 ],
    //                 'recipient' => $phoneNumber,
    //                 'line_number' => '50002178584000',
    //                 'number_format' => 'english'
    //             ];
    //             curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    //             $response = curl_exec($ch);
    //             curl_close($ch);

    //             /*
    //              * ثبت محصولات
    //              */
    //             $totalWeight = 0;
    //             foreach ($products as $item) {
    //                 $dbProduct = product::query()
    //                 ->lockForUpdate()
    //                 ->find($item['product_id']);
    //                 // dd();
    //                 if (!$dbProduct) {
    //                     throw ValidationException::withMessages([
    //                         'products' => 'یکی از محصولات سبد خرید دیگر وجود ندارد.',
    //                     ]);
    //                 }

    //                 $hasVariableFeatures = DB::table('product_features')
    //                     ->where('product_id', $dbProduct->id)
    //                     ->whereNull('parent_value_id')
    //                     ->exists();

    //                 $featureValue = null;
    //                 $featureValueId = $item['feature_value_id'];

    //                 if ($hasVariableFeatures && !$featureValueId) {
    //                     throw ValidationException::withMessages([
    //                         'products' => "برای محصول «{$dbProduct->title}» باید یک ترکیب نهایی انتخاب شود.",
    //                     ]);
    //                 }

    //                 if (!$hasVariableFeatures && $featureValueId) {
    //                     throw ValidationException::withMessages([
    //                         'products' => "محصول «{$dbProduct->title}» ساده است و ترکیب ویژگی ندارد.",
    //                     ]);
    //                 }

    //                 if ($featureValueId) {
    //                     $featureValue = ProductFeatureValue::query()
    //                         ->with(['feature.parentValue.feature'])
    //                         ->lockForUpdate()
    //                         ->find($featureValueId);

    //                     if (
    //                         !$featureValue ||
    //                         !$featureValue->feature ||
    //                         (int) $featureValue->feature->product_id !== (int) $dbProduct->id
    //                     ) {
    //                         throw ValidationException::withMessages([
    //                             'products' => "ترکیب انتخاب‌شده برای محصول «{$dbProduct->title}» معتبر نیست.",
    //                         ]);
    //                     }

    //                     // بررسی نهایی بودن مقدار ویژگی
    //                     $hasChildren = DB::table('product_features')
    //                         ->where('parent_value_id', $featureValue->id)
    //                         ->exists();

    //                     if ($hasChildren) {
    //                         throw ValidationException::withMessages([
    //                             'products' => "برای محصول «{$dbProduct->title}» باید آخرین زیرمقدار ویژگی انتخاب شود.",
    //                         ]);
    //                     }

    //                     // بررسی موجودی ویژگی
    //                     $availableCount = (int) $featureValue->count;

    //                     if ($item['quantity'] > $availableCount) {
    //                         throw ValidationException::withMessages([
    //                             'products' => "موجودی ترکیب «{$featureValue->name}» برای محصول «{$dbProduct->title}» کافی نیست.",
    //                         ]);
    //                     }

    //                     $featureValue->decrement(
    //                         'count',
    //                         $item['quantity']
    //                     );
    //                 } else {
    //                     // بررسی موجودی محصول ساده
    //                     $availableCount = (int) ($dbProduct->count ?? 0);

    //                     if ($item['quantity'] > $availableCount) {
    //                         throw ValidationException::withMessages([
    //                             'products' => "موجودی محصول «{$dbProduct->title}» کافی نیست.",
    //                         ]);
    //                     }

    //                     $dbProduct->decrement(
    //                         'count',
    //                         $item['quantity']
    //                     );
    //                 }

    //                 // قیمت نهایی محصول
    //                 $unitPrice = $this->resolveOrderUnitPrice(
    //                     $dbProduct,
    //                     $featureValue
    //                 );

    //                 // قیمت اصلی محصول
    //                 $originalUnitPrice = $this->resolveOriginalUnitPrice(
    //                     $dbProduct,
    //                     $featureValue,
    //                     $unitPrice
    //                 );

    //                 // ذخیره مشخصات ویژگی‌ها
    //                 $snapshotOptions = $featureValue
    //                     ? $this->buildFeatureSnapshot($featureValue)
    //                     : null;
    //                 Log::info('=========================mmd====================');
    //                 Log::info($snapshotOptions);
    //                 Log::info($dbProduct);
    //                 $unitWeight = $featureValue
    //                     ? (float) ($featureValue->weight ?? $dbProduct->weight ?? 0)
    //                     : (float) ($dbProduct->weight ?? 0);

    //                 $totalWeight += $unitWeight * $item['quantity'];
    //                 // ذخیره محصول در سفارش
    //                 $secenday_price=null;
    //                 if($dbProduct->third_price!=null && $dbProduct->third_price>0){
    //                     $secenday_price=$dbProduct->third_price;
    //                 }else{
    //                     if($dbProduct->secendary_price!=null && $dbProduct->secendary_price>0){
    //                         $secenday_price=$dbProduct->secenday_price;
    //                     }
    //                 }
    //                 carts::create([
    //                     'product_id' => $dbProduct->id,
    //                     'feature_value_id' => $featureValue?->id,
    //                     'user_id' => $user->id,
    //                     'order_id' => $order->id,
    //                     'quantity' => $item['quantity'],
    //                     'snapshot_title' => $dbProduct->title,
    //                     'snapshot_options' => $snapshotOptions,
    //                     'snapshot_sku' => null,
    //                     // قیمت‌های ذخیره‌شده در لحظه سفارش
    //                     'original_unit_price' => $originalUnitPrice,
    //                     'final_unit_price' => $unitPrice,
    //                     // فیلدهای قبلی
    //                     'unit_price' => $unitPrice,
    //                     'primary_price' => $dbProduct->primary_price,
    //                     'secendary_price' => $secenday_price,
    //                     'line_total' => $unitPrice * $item['quantity'],
    //                 ]);
    //             }

    //             /*
    //              * ثبت پکیج‌ها
    //              */
    //             foreach ($packs as $item) {
    //                 $pack = \App\Models\pack::query()
    //                     ->lockForUpdate()
    //                     ->find($item['pack_id']);

    //                 if (!$pack) {
    //                     throw ValidationException::withMessages([
    //                         'packs' => 'یکی از پکیج‌های سبد خرید دیگر وجود ندارد.',
    //                     ]);
    //                 }

    //                 // بررسی موجودی پکیج
    //                 $availableCount = (int) $pack->quantity;

    //                 if ($item['quantity'] > $availableCount) {
    //                     throw ValidationException::withMessages([
    //                         'packs' => "موجودی پکیج «{$pack->title}» کافی نیست.",
    //                     ]);
    //                 }

    //                 // کاهش موجودی پکیج
    //                 $pack->decrement('quantity', $item['quantity']);

    //                 // قیمت اصلی پکیج
    //                 $originalUnitPrice = (int) ($pack->primary_price ?? 0);

    //                 // قیمت نهایی پکیج: ابتدا قیمت ویژه
    //                 $unitPrice = $this->positivePrice($pack->third_price)
    //                     ?? $this->positivePrice($pack->secondary_price)
    //                     ?? $originalUnitPrice;

    //                 $originalUnitPrice = max(
    //                     $originalUnitPrice,
    //                     $unitPrice
    //                 );
    //                 $secenday_price=null;
    //                 if($pack->third_price!=null && $pack->third_price>0){
    //                     $secenday_price=$pack->third_price;
    //                 }else{
    //                     if($pack->secendary_price!=null && $pack->secendary_price>0){
    //                         $secenday_price=$pack->secenday_price;
    //                     }
    //                 }
    //                 // ثبت پکیج در سفارش
    //                 carts::create([
    //                     'pack_id' => $pack->id,
    //                     'user_id' => $user->id,
    //                     'order_id' => $order->id,
    //                     'quantity' => $item['quantity'],
    //                     'snapshot_title' => $pack->title
    //                         ?? $pack->name
    //                         ?? 'پکیج',
    //                     'original_unit_price' => $originalUnitPrice,
    //                     'final_unit_price' => $unitPrice,
    //                     'unit_price' => $unitPrice,
    //                     'line_total' => $unitPrice * $item['quantity'],
    //                 ]);
    //             }

    //             $order->update(['total_weight' => $totalWeight]);
    //         });
    //     } catch (\Throwable $exception) {
    //         // در صورت خطا، تصویر رسید حذف شود
    //         Storage::disk('public')->delete($receiptPath);

    //         throw $exception;
    //     }

    //     return redirect('/')
    //         ->with('clearStorage', true)
    //         ->with('message', 'سفارش شما با موفقیت ثبت شد.');
    // }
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
            'receipt' => ['required', 'image', 'max:5120'],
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
            'receipt.required' => 'بارگذاری رسید پرداخت ضروری است.',
            'receipt.image' => 'فایل رسید باید تصویر باشد.',
            'receipt.max' => 'حجم تصویر رسید نباید بیشتر از ۵ مگابایت باشد.',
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

        // ذخیره تصویر رسید
        $receipt = $request->file('receipt');

        $receiptName = now()->format('YmdHis')
            . '_' . Str::uuid()
            . '.' . $receipt->getClientOriginalExtension();

        // $receiptPath = $receipt->storeAs(
        //     'receipts',
        //     $receiptName,
        //     'public'
        // );

        $receiptPath = $request->receiptToken;

        // if (!$receiptPath) {
        //     return back()->withInput()->withErrors([
        //         'receipt' => 'ذخیره فایل رسید انجام نشد. لطفاً دوباره تلاش کنید.',
        //     ]);
        // }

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

                $userRoleIds = $user
                    ->roles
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

                $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Accept: application/json',
                    'Api-Key: osgFftrhVdgwBgUCTgKpESk2mNzHBoIVfCm7cFIj6CMZZPcYSf',
                    'Content-Type: application/json'
                ]);
                $payload = [
                    'code' => 'y07pqlYB1J',
                    'attributes' => [
                        'order_code' => '100' . $order->id,
                    ],
                    'recipient' => $phoneNumber,
                    'line_number' => '50002178584000',
                    'number_format' => 'english'
                ];
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                $response = curl_exec($ch);
                curl_close($ch);

                // اولین فیلد قیمتِ غیر null را برمی‌گرداند؛ صفر نیز مقدار معتبر است.
                $readFirstNonNullPrice = static function ($model, array $fields) {
                    foreach ($fields as $field) {
                        $value = $model !== null ? ($model->{$field} ?? null) : null;
                        if ($value !== null) {
                            return $value;
                        }
                    }

                    return null;
                };

                /*
                 * ثبت محصولات
                 */
                $totalWeight = 0;
                foreach ($products as $item) {
                    $dbProduct = product::query()
                    ->lockForUpdate()
                    ->find($item['product_id']);
                    // dd();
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
                    Log::info('=========================mmd====================');
                    Log::info($snapshotOptions);
                    Log::info($dbProduct);
                    $unitWeight = $featureValue
                        ? (float) ($featureValue->weight ?? $dbProduct->weight ?? 0)
                        : (float) ($dbProduct->weight ?? 0);

                    $totalWeight += $unitWeight * $item['quantity'];
                    // قیمت اصلی: در محصول متغیر از original_price ترکیب انتخاب‌شده،
                    // و در محصول ساده از primary_price محصول خوانده می‌شود.
                    $primaryPriceSnapshot = $readFirstNonNullPrice(
                        $featureValue,
                        ['original_price', 'primary_price']
                    );

                    if ($primaryPriceSnapshot === null) {
                        $primaryPriceSnapshot = $readFirstNonNullPrice(
                            $dbProduct,
                            ['primary_price']
                        );
                    }

                    // قیمت دوم: در محصول متغیر از special_price ترکیب،
                    // و در محصول ساده از secondary_price محصول خوانده می‌شود.
                    // فقط null باعث fallback می‌شود؛ مقدار صفر حفظ خواهد شد.
                    $secondaryPriceSnapshot = $readFirstNonNullPrice(
                        $featureValue,
                        ['special_price', 'secendary_price', 'secondary_price']
                    );

                    if ($secondaryPriceSnapshot === null) {
                        $secondaryPriceSnapshot = $readFirstNonNullPrice(
                            $dbProduct,
                            ['secondary_price', 'secendary_price']
                        );
                    }

                    // ثبت محصول ساده یا متغیر با منطق یکسان ذخیره قیمت‌ها
                    carts::create([
                        'product_id' => $dbProduct->id,
                        'feature_value_id' => $featureValue?->id,
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'quantity' => $item['quantity'],
                        'snapshot_title' => $dbProduct->title,
                        'snapshot_options' => $snapshotOptions,
                        'snapshot_sku' => null,
                        'original_unit_price' => $originalUnitPrice,
                        'final_unit_price' => $unitPrice,
                        'unit_price' => $unitPrice,
                        'primary_price' => $primaryPriceSnapshot,
                        'secendary_price' => $secondaryPriceSnapshot,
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

                    // بررسی موجودی پکیج
                    $availableCount = (int) $pack->quantity;

                    if ($item['quantity'] > $availableCount) {
                        throw ValidationException::withMessages([
                            'packs' => "موجودی پکیج «{$pack->title}» کافی نیست.",
                        ]);
                    }

                    // کاهش موجودی پکیج
                    $pack->decrement('quantity', $item['quantity']);

                    // قیمت اصلی پک؛ بدون ضرب در تعداد.
                    $primaryPriceSnapshot = $readFirstNonNullPrice(
                        $pack,
                        ['primary_price']
                    );
                    $originalUnitPrice = (int) ($primaryPriceSnapshot ?? 0);

                    // قیمت دوم پک از secondary_price خوانده می‌شود؛
                    // فقط در صورت null بودن، نام جایگزین بررسی می‌شود.
                    $secondaryPriceSnapshot = $readFirstNonNullPrice(
                        $pack,
                        ['secondary_price', 'secendary_price']
                    );

                    // قیمت نهایی پک: ابتدا قیمت ویژه، سپس قیمت دوم و در نهایت اصلی.
                    $packThirdPrice = $readFirstNonNullPrice($pack, ['third_price']);
                    $packSecondaryPrice = $readFirstNonNullPrice(
                        $pack,
                        ['secendary_price', 'secondary_price']
                    );
                    $unitPrice = $this->positivePrice($packThirdPrice)
                        ?? $this->positivePrice($packSecondaryPrice)
                        ?? $originalUnitPrice;

                    $originalUnitPrice = max(
                        $originalUnitPrice,
                        $unitPrice
                    );

                    // ثبت پکیج در سفارش
                    carts::create([
                        'pack_id' => $pack->id,
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'quantity' => $item['quantity'],
                        'snapshot_title' => $pack->title
                            ?? $pack->name
                            ?? 'پکیج',
                        'original_unit_price' => $originalUnitPrice,
                        'final_unit_price' => $unitPrice,
                        'unit_price' => $unitPrice,
                        'primary_price' => $primaryPriceSnapshot,
                        'secendary_price' => $secondaryPriceSnapshot,
                        'line_total' => $unitPrice * $item['quantity'],
                    ]);
                }

                $order->update(['total_weight' => $totalWeight]);
            });
        } catch (\Throwable $exception) {
            // در صورت خطا، تصویر رسید حذف شود
            Storage::disk('public')->delete($receiptPath);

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
        ])
            ->where('user_id', Auth::id())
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
                // قیمت پکیج: ابتدا قیمت ویژه
                $finalUnitPrice = $this->positivePrice($pack->third_price)
                    ?? $this->positivePrice($pack->secondary_price)
                    ?? $this->positivePrice($pack->primary_price)
                    ?? 0;
            } elseif ($featureValue) {
                // محصول متغیر: ابتدا قیمت ویژه ترکیب
                $finalUnitPrice = $this->positivePrice($featureValue->third_price)
                    ?? $this->positivePrice($featureValue->special_price)
                    ?? $this->positivePrice($featureValue->price)
                    ?? $this->positivePrice($featureValue->original_price)
                    ?? $this->positivePrice($product?->third_price)
                    ?? $this->positivePrice($product?->secondary_price)
                    ?? $this->positivePrice($product?->primary_price)
                    ?? 0;
            } else {
                // محصول ساده: ابتدا قیمت ویژه
                $finalUnitPrice = $this->positivePrice($product?->third_price)
                    ?? $this->positivePrice($product?->secondary_price)
                    ?? $this->positivePrice($product?->primary_price)
                    ?? 0;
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

        // هزینه ارسال: در صورت رایگان بودن ارسال، مبلغ صفر است.
        if (
            ($order->is_free_shipping ?? false) ||
            ($order->free_shipping ?? false) ||
            $order->total_weight === null ||
            $order->carts->isEmpty()
        ) {
            $shippingCost = 0;
        } else {
            $setting = homeSetting::document();
            $base = (float) ($setting['initialPrice'] ?? 0);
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

        $statusSettings = [
            1 => [
                'status' => 2,
                'pattern' => 'kQLgTwMCCg',
            ],
            2 => [
                'status' => 3,
                'pattern' => '6VLpqeJOLV',
            ],
            3 => [
                'status' => 4,
                'pattern' => 'w7QcIFg9pC',
            ],
        ];

        if (isset($statusSettings[$request->status])) {
            $order->order_status_id = $statusSettings[$request->status]['status'];

            $order_code = (int) $order->id;

            $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');

            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Api-Key: osgFftrhVdgwBgUCTgKpESk2mNzHBoIVfCm7cFIj6CMZZPcYSf',
                'Content-Type: application/json'
            ]);

            $payload = [
                'code' => $statusSettings[$request->status]['pattern'],
                'attributes' => [
                    'order_code' => $order_code,
                ],
                'recipient' => $request->phoneNumber,
                'line_number' => '50002178584000',
                'number_format' => 'english'
            ];

            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

            $response = curl_exec($ch);

            curl_close($ch);
        }

        // تغییر وضعیت سفارش
        $order->order_status_id = $request->status;

        $order->save();

        $order->load('state');

        return response()->json([
            'order' => $order,
            'phoneNumber' => $request->phoneNumber
        ]);
    }

    public function uploadReceiptImage(Request $request)
    {
        $name = time() . '_' . $request->receipt->getClientOriginalName();
        $path = $request->receipt->storeAs('receipt', $name, 'public');
        return response()->json($path);
    }

    public function removeReceiptImage(Request $request)
    {
        $name = $request->receipt;
        Storage::disk('public')->delete($name);
        return response()->json('ok');
    }
}
