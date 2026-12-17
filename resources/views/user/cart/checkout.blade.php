@extends('app.document')
@section('title', 'شهر پشم | پرداخت')
@section('content')
    <style>
        .card-glow {
            box-shadow: 0 20px 35px -8px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1) inset;
        }

        .card-number {
            direction: ltr;
            font-family: 'Courier New', monospace;
            letter-spacing: 0.12em;
        }

        .sheba-number {
            direction: ltr;
            font-family: 'Courier New', monospace;
            letter-spacing: 0.06em;
        }

        label,
        input,
        select,
        textarea {
            color: #0a0a0a;
        }
    </style>



    <div id="message"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-red-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           invisible opacity-0 -translate-y-4">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-red-50
                flex items-center justify-center text-red-600">
            !
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800" id="messageTitle">
                سفارش با موفقیت ثبت شد
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#message').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    

    <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data"
        id="checkoutForm" class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 mt-8 lg:mt-40">

        <div class="lg:col-span-7 xl:col-span-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold mb-6 text-gray-700">صورت حساب و حمل و نقل</h2>

            <div class="space-y-5">
                @csrf
                <input type="hidden" name="products" id="productsInput">
                <input type="hidden" name="packs" id="packsInput">
                <input type="hidden" name="totalPrice" id="totalPriceHidden" value="0">
                <input type="hidden" name="shipping_cost" id="shippingCostHidden" value="0">
                <input type="hidden" name="discuntCode" id="discuntCodeId" value="">
                @error('products')
                    <p class="text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">{{ $message }}</p>
                @enderror
                @error('packs')
                    <p class="text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">{{ $message }}</p>
                @enderror
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">نام <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name"
                            value="{{ Auth::check() ? Auth::user()->name : '' }}"
                            class="w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none"
                            required>
                        @error('name')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">نام خانوادگی <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="family" id="family"
                            value="{{ Auth::check() ? Auth::user()->family : '' }}"
                            class="w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none"
                            required>
                        @error('family')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">استان <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="province"
                                class="w-full bg-gray-100 border-none rounded-lg p-3 appearance-none focus:ring-2 focus:ring-(--bg-dark-green) focus:ring-(--bg-dark-green) outline-none cursor-pointer
               [&>option]:bg-(--bg-dark-green) [&>option]:text-white" required>
                                <option value="" selected disabled>انتخاب کنید</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}" @if (Auth::check() &&
                                            (count(Auth::user()->addresses) && Auth::user()->addresses[0]->city->province->id == $province->id)) selected @endif>
                                        {{ $province->title }}</option>
                                @endforeach
                            </select>
                            <div class="absolute left-3 top-3.5 pointer-events-none text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">شهر <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select name="cityId" id="city"
                                class="w-full bg-gray-100 border-none rounded-lg p-3 appearance-none focus:ring-2 focus:ring-(--bg-dark-green) focus:ring-(--bg-dark-green) outline-none cursor-pointer
               [&>option]:bg-(--bg-dark-green) [&>option]:text-white" required>
                                <option value selected disabled>یک شهر انتخاب کنید</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}" @if (Auth::check() && (count(Auth::user()->addresses) && Auth::user()->addresses[0]->city->id == $city->id)) selected @endif>
                                        {{ $city->title }}</option>
                                @endforeach
                            </select>
                            <div class="absolute left-3 top-3.5 pointer-events-none text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                @error('cityId')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror


                <div>
                    <label class="block text-sm font-medium mb-2">جزئیات آدرس <span class="text-red-500">*</span></label>
                    <input type="text" name="address" id="address"
                        value="{{ Auth::check() ? (count(Auth::user()->addresses) ? Auth::user()->addresses[0]->address : '') : '' }}"
                        placeholder="نام خیابان و پلاک خانه"
                        class="in-fa w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none"
                        required>
                    @error('address')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">کد پستی <span class="text-red-500">*</span></label>
                    <input type="text" name="postalCode" id="postalCode" required
                        value="{{ Auth::check() ? (count(Auth::user()->addresses) ? Auth::user()->addresses[0]->postalCode : '') : '' }}"
                        class="in-fa w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none"
                        dir="ltr">
                    @error('postalCode')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">تلفن <span class="text-red-500">*</span></label>
                    <input type="tel" name="phoneNumber" id="phoneNumber"
                        value="{{ Auth::check() ? Auth::user()->phoneNumber : '' }}"
                        class="in-fa w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none"
                        required>
                    @error('phoneNumber')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                @if (!Auth::check())
                    <div class="parentPass">
                        <label class="block text-sm font-medium mb-2"> رمز عبور <span
                                class="text-red-500">*</span></label>
                        <input type="password" name="password" placeholder="رمز عبور خود را وارد کنید " id="password"
                            class="in-fa w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none">
                        @error('password')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                @endif


                <div>
                    <label class="block text-sm font-medium mb-2">آدرس ایمیل (اختیاری)</label>
                    <input type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : '' }}"
                        class="w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none"
                        dir="ltr">
                    @error('email')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- <div>
                        <label class="block text-sm font-medium mb-2">کد ملی (اختیاری)</label>
                        <input type="text" name="nationalCode" value="{{ Auth::check() ? Auth::user()->nationalCode : '' }}"
                            class="in-fa w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none"
                            dir="ltr">
                            @error('nationalCode')
        <p class="text-xs text-red-500">{{ $message }}</p>
    @enderror
                    </div> -->

                <div>
                    <label class="block text-sm font-medium mb-2">توضیحات تکمیلی (اختیاری)</label>
                    <textarea rows="4" name="description"
                        placeholder="یادداشت‌ها درباره سفارش شما، برای مثال نکات مهم درباره نحوه تحویل سفارش."
                        class="in-fa w-full bg-gray-100 border-none rounded-lg p-3 focus:ring-2 focus:ring-(--bg-dark-green) outline-none resize-none"></textarea>
                </div>

            </div>
        </div>

        <div class="lg:col-span-5 xl:col-span-4">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 sticky top-32">
                <h2 class="text-lg font-bold mb-6 text-gray-700">سفارش شما</h2>

                <div class="border border-gray-200 rounded-2xl overflow-hidden mb-6 shadow-sm bg-white">

                    <!-- عنوان جدول -->
                    <div
                        class="flex justify-between items-center bg-gray-50 px-4 py-4 border-b border-gray-200 text-sm font-bold text-gray-700">
                        <span>محصول</span>
                        <span>جمع جزء</span>
                    </div>

                    <!-- لیست محصولات -->
                    <div id="parentCheckout" class="divide-y divide-gray-100"></div>

                    <!-- مجموع -->
                    <div class="flex justify-between items-center px-4 py-4 border-b border-gray-100">
                        <span class="text-sm font-bold text-gray-700">مجموع</span>

                        <div class="flex items-center gap-2 bg-gray-50 rounded-lg px-3 py-2 border border-gray-100">
                            <input type="text" readonly id="totalPriceCheckout"
                                class="w-28 text-left font-bold text-gray-800 bg-transparent outline-none border-none p-0 text-sm"
                                dir="ltr">
                            <span class="text-xs text-gray-500">تومان</span>
                        </div>
                    </div>

                    <!-- سود خرید -->
                    <div class="flex justify-between items-center px-4 py-4 bg-green-50/70 border-b border-green-100">
                        <span class="text-sm font-medium text-gray-700">سود شما از این خرید</span>

                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-green-600" id="totalDiscountCheckout">0</span>
                            <!--<span class="text-xs text-gray-500">تومان</span>-->
                        </div>
                    </div>

                    <!-- هزینه ارسال -->
                    <div class="flex justify-between items-center px-4 py-4">
                        <div class="flex flex-col gap-1">
                            <span class="text-sm font-medium text-gray-700">هزینه ارسال</span>
                            <span id="shippingWeightInfo" class="text-[11px] text-gray-400"></span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span id='shipping' class="text-sm font-bold text-gray-800 in-fa">0</span>
                            <span class="text-xs text-gray-500">تومان</span>
                        </div>
                    </div>

                    <!-- مبلغ قابل پرداخت -->
                    <div class="flex justify-between items-center px-4 py-4 bg-gray-50 border-t border-gray-200">
                        <span class="text-sm font-bold text-gray-800">مبلغ قابل پرداخت</span>

                        <div class="flex items-center gap-2">
                            <span id="payablePrice" class="text-base font-bold text-gray-900 in-fa">0</span>
                            <span class="text-xs text-gray-500">تومان</span>
                        </div>
                    </div>

                </div>
                <div class='flex gap-1 text-center items-center mt-2'>
                    <input type="checkbox" id="addDiscuntCode" value=''  onclick='showDiscuntCodeForm(this)'>
                    <label class='xl:text-xs text-[9px]' for="addDiscuntCode"> کد تخفیف دارید؟ <span class='text-green-600'> برای نوشتن کد اینجا کلیک کنید </span> </label>
                </div>
                <div class="w-full h-0 transition-all duration-500 overflow-hidden" id='discuntCodeForm'>
                    <div class="w-full h-full bg-zin-100 rounded-full  border border-zinc-300 flex justify-between items-center">
                        <input type="text" id="codeInput" maxlength="5" class="outline-none w-full px-4 py-2">
                        <div id='checkCodeButton' class="xl:text-sm text-xs text-nowrap xl:px-3 px-2 h-full flex justify-center items-center bg-green-500 rounded-full text-white font-bold cursor-pointer" onclick="checkCode(this)">اعمال کد تخفیف</div>
                    </div>
                </div>
                <div class="mt-5 mb-3">
                    <div class="w-full max-w-[340px] sm:max-w-[380px] md:max-w-[420px] transition-all duration-300 mb-5">
                        <div
                            class="relative w-full rounded-2xl bg-gradient-to-br from-indigo-800 via-indigo-700 to-purple-800 p-5 sm:p-6 text-white shadow-2xl card-glow overflow-hidden transition hover:shadow-indigo-500/30 duration-300">
                            <!-- محتوای کارت -->
                            <div class="relative z-10 h-full flex flex-col justify-between">
                                <!-- ردیف بالا: لوگو و تراشه -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="size-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center border border-white/30">
                                            <span class="text-sm font-bold text-white/90">
                                                <img src="{{ asset('img/bank.png') }}" class="size-10 rounded-full"
                                                    alt="">
                                            </span>
                                        </div>
                                        <span class="text-sm font-bold tracking-wide text-white/90">
                                            بانک ملی
                                        </span>
                                    </div>
                                    <div
                                        class="w-10 h-8 rounded-md bg-gradient-to-br from-amber-200 to-amber-400/80 border border-amber-300/50 shadow-inner flex items-center justify-center">
                                        <div class="grid grid-cols-3 gap-0.5 w-6 h-5 opacity-60">
                                            <div class="border border-amber-800/30 rounded-sm"></div>
                                            <div class="border border-amber-800/30 rounded-sm"></div>
                                            <div class="border border-amber-800/30 rounded-sm"></div>
                                            <div class="border border-amber-800/30 rounded-sm"></div>
                                            <div class="border border-amber-800/30 rounded-sm"></div>
                                            <div class="border border-amber-800/30 rounded-sm"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- شماره کارت -->
                                <div class="w-full flex items-end justify-between">
                                    <div class="mt-3 sm:mt-4">
                                        <p class="text-[10px] sm:text-xs text-white/60 uppercase tracking-wider mb-0.5">
                                            شماره
                                            کارت</p>
                                        <div
                                            class="card-number text-base sm:text-lg md:text-xl font-medium text-white/95 drop-shadow-sm">
                                            6037 9982 6954 0653
                                        </div>
                                    </div>
                                    <svg class="w-6 h-6 cursor-pointer text-white" onclick="copyText('6037998269540653')"
                                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                            d="M9 8v3a1 1 0 0 1-1 1H5m11 4h2a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1h-7a1 1 0 0 0-1 1v1m4 3v10a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-7.13a1 1 0 0 1 .24-.65L7.7 8.35A1 1 0 0 1 8.46 8H13a1 1 0 0 1 1 1Z" />
                                    </svg>

                                </div>
                                <!-- شماره شبا -->
                                <div class="w-full flex items-end justify-between">
                                    <div class="mt-2 sm:mt-3">
                                        <p class="text-[10px] sm:text-xs text-white/60 uppercase tracking-wider mb-0.5">
                                            شماره
                                            شبا</p>
                                        <div
                                            class="sheba-number flex items-center gap-1 text-[11px] sm:text-sm md:text-base font-medium text-white/95">
                                            <span class="text-white/70 font-sans">IR</span>
                                            <span class="text-sm">80 0170 0000 0011 1567 7000 04</span>
                                        </div>
                                    </div>
                                    <svg class="w-6 h-6 cursor-pointer text-white"
                                        onclick="copyText('800170000000111567700004')" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                        viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                            d="M9 8v3a1 1 0 0 1-1 1H5m11 4h2a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1h-7a1 1 0 0 0-1 1v1m4 3v10a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-7.13a1 1 0 0 1 .24-.65L7.7 8.35A1 1 0 0 1 8.46 8H13a1 1 0 0 1 1 1Z" />
                                    </svg>

                                </div>
                                <!-- ردیف پایین: نام، تاریخ انقضا و شتاب -->
                                <div class="flex items-end justify-between mt-2 sm:mt-3">
                                    <div>
                                        <p class="text-[9px] sm:text-[10px] text-white/50 uppercase tracking-wider">به نام
                                        </p>
                                        <p class="text-sm sm:text-base font-medium text-white/90 tracking-wide">
                                            فریده میرغفاری مرزآباد
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-1 opacity-80">
                                        <div
                                            class="w-6 h-6 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center border border-white/20">
                                            <span class="text-[8px] font-bold text-white/90">شتاب</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="absolute top-0 left-4 right-4 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent">
                            </div>
                            <div
                                class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-white/5 via-transparent to-white/10 pointer-events-none">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            رسید پرداخت <span class="text-red-500">*</span>
                        </label>

                        <label for="receipt"
                            class="flex flex-col items-center justify-center w-full p-6 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-gray-100 hover:border-(--bg-dark-green) transition-all cursor-pointer">

                            <div class="w-12 h-12 rounded-full bg-white shadow-sm flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-(--bg-dark-green)" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M12 4v12m0-12L8 8m4-4l4 4" />
                                </svg>
                            </div>

                            <span class="text-sm font-semibold text-gray-700">
                                انتخاب تصویر رسید پرداخت
                            </span>

                            <span class="text-xs text-gray-400 mt-2">
                                فرمت‌های مجاز JPG، PNG و WEBP
                            </span>

                            <input type="file" dir="ltr" name="receipt" id="receipt"
                                accept="image/jpeg,image/png,image/webp" class="hidden" required>
                        </label>

                        <div id="receiptPreview" class="hidden mt-3 p-3 rounded-xl border border-gray-200 bg-white">
                            <div class="flex items-center gap-3">

                                <div
                                    class="w-11 h-11 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                                    <img id="receiptImage" src="" class="w-full h-full object-cover">
                                </div>
                                <input type="hidden" name="receiptToken" id="receiptToken">
                                <button type="button" id="removeReceipt"
                                    class="text-red-500 hover:bg-red-50 rounded-lg p-2 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>

                            </div>

                            <div id="receiptStatus" class="text-xs mt-3 text-gray-500"></div>
                        </div>

                        @error('receipt')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button onclick="submitForm(event)" disabled id="submitBtn"
                    class="w-full bg-(--purple-btn) text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                    ثبت
                </button>
            </div>
        </div>

    </form>

    <script>
        let receipt = document.getElementById('receipt')
        let receiptPreview = document.getElementById('receiptPreview')
        let receiptImage = document.getElementById('receiptImage')
        let removeReceipt = document.getElementById('removeReceipt')
        let receiptStatus = document.getElementById('receiptStatus')
        let receiptToken = document.getElementById('receiptToken')
        let submitBtn = document.getElementById('submitBtn')


        receipt.addEventListener('change', () => {
            let file = receipt.files[0]
            console.log(file)
            if (!file) return
            let formData = new FormData();
            formData.append('receipt', file)
            receiptStatus.innerText = 'درحال آپلود تصویر'
            $.ajax({
                url: api + 'uploadReceiptImage',
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log(response)
                    receiptStatus.innerText = 'رسید با موفقیت آپلود شد'
                    receiptToken.value = response
                    receiptPreview.classList.remove('hidden')
                    receiptImage.src = imgPath + response
                    submitBtn.disabled = false
                },
                error: function() {
                    receiptToken.value = ''
                    receiptStatus.innerText = 'خطا در آپلود رسید'
                    receipt.value = ''
                }
            })
        })

        removeReceipt.addEventListener('click', () => {
            $.ajax({
                url: api + "removeReceiptImage",
                type: "POST",
                dataType: "json",
                data: {
                    receipt: receiptToken.value
                },
                success: function(response) {
                    console.log(response)
                    receiptStatus.innerText = 'رسید با موفقیت حذف شد'
                    receiptToken.value = ''
                    receiptPreview.classList.add('hidden')
                    receiptImage.src = ''
                    receipt.value = ''
                    submitBtn.disabled = true
                },
                error: function() {
                    receiptStatus.innerText = 'خطا در حذف رسید'
                }
            })
        })
    </script>

    <div class="fixed w-full h-dvh top-0 right-0 z-9999999 bg-black/50 transition-all duration-300 flex justify-center items-center invisible opacity-0"
        id="loader">
        <div class="w-11/12 lg:w-1/3 p-5 rounded-xl bg-white flex flex-col items-center justify-center gap-4 lg:gap-8">
            <div
                class="size-16 rounded-full border-4 border-(--primary-text-color) border-t-4 border-t-white animate-spin">
            </div>
            <span class="lg:text-lg font-bold text-(--primary-text-color)">لطفا شکیبا باشید ...</span>
        </div>
    </div>

    <script>
        function loader(status) {
            if (status === 'open') {
                document.getElementById('loader').classList.remove('invisible', 'opacity-0')
            }
            if (status === 'close') {
                document.getElementById('loader').classList.remove('invisible', 'opacity-0')
            }
        }



    // function submitForm(e){
    //     document.querySelector('#checkoutForm').preventDefault()
    //     if(document.getElementById('name').value !== '' && document.getElementById('family').value !== '' && document.getElementById('address').value !== '' && document.getElementById('receipt').value !== ''){
    //         loader('open')
    //         document.querySelector('#checkoutForm').submit()
    //     }
    // }
    // function submitForm(e) {

    //     e.preventDefault();

    //     if (document.getElementById('name').value.trim() === '') {
    //         alert('لطفاً نام خود را وارد کنید');
    //         return;
    //     }

    //     if (document.getElementById('family').value.trim() === '') {
    //         alert('لطفاً نام خانوادگی خود را وارد کنید');
    //         return;
    //     }

    //     if (document.getElementById('address').value.trim() === '') {
    //         alert('لطفاً آدرس خود را وارد کنید');
    //         return;
    //     }

    //     if (document.getElementById('receipt').value === '') {
    //         alert('لطفاً تصویر رسید پرداخت را انتخاب کنید');
    //         return;
    //     }

    //     loader('open');

    //     document.querySelector('#checkoutForm').submit();
    // }

function submitForm(e) {

    e.preventDefault();

    if (document.getElementById('name').value.trim() === '') {
        message.classList.remove('invisible', 'opacity-0', '-translate-y-4')
        messageTitle.innerText = 'لطفا نام خود را وارد کنید'
        setTimeout(() => {
            message.classList.add('invisible', 'opacity-0', '-translate-y-4')
        }, 3000)
        return;
    }
    if (document.getElementById('province').value.trim() === '') {
        message.classList.remove('invisible', 'opacity-0', '-translate-y-4')
        messageTitle.innerText = 'لطفا استان را انتخاب کنید'
        setTimeout(() => {
            message.classList.add('invisible', 'opacity-0', '-translate-y-4')
        }, 3000)
        return;
    }
    if (document.getElementById('city').value.trim() === '') {
        message.classList.remove('invisible', 'opacity-0', '-translate-y-4')
        messageTitle.innerText = 'لطفا شهر را انتخاب کنید'
        setTimeout(() => {
            message.classList.add('invisible', 'opacity-0', '-translate-y-4')
        }, 3000)
              
        return;
    }
    if (document.getElementById('family').value.trim() === '') {
        message.classList.remove('invisible', 'opacity-0', '-translate-y-4')
        messageTitle.innerText = 'لطفا نام خانوادگی خود را وارد کنید'
        setTimeout(() => {
            message.classList.add('invisible', 'opacity-0', '-translate-y-4')
        }, 3000)
        return;
    }

    if (document.getElementById('address').value.trim() === '') {
        message.classList.remove('invisible', 'opacity-0', '-translate-y-4')
        messageTitle.innerText = 'لطفا آدرس خود را وارد کنید'
        setTimeout(() => {
            message.classList.add('invisible', 'opacity-0', '-translate-y-4')
        }, 3000)
        return;
    }

    if (document.getElementById('receipt').value === '') {
        message.classList.remove('invisible', 'opacity-0', '-translate-y-4')
        messageTitle.innerText = 'لطفا رسید خود را آپلود کنید'
        setTimeout(() => {
            message.classList.add('invisible', 'opacity-0', '-translate-y-4')
        }, 3000)
        return;
    }

    loader('open');

    document.querySelector('#checkoutForm').submit();
}
(() => {
    'use strict';

            // ==========================================
            // عناصر صفحه
            // ==========================================

            const form = document.getElementById('checkoutForm');
            const parentCheckout = document.getElementById('parentCheckout');

            const totalPriceCheckout = document.getElementById('totalPriceCheckout');
            const totalDiscountCheckout = document.getElementById('totalDiscountCheckout');

    const productsInput = document.getElementById('productsInput');
    const packsInput = document.getElementById('packsInput');
    const totalPriceHidden = document.getElementById('totalPriceHidden');
    const shippingCostHidden = document.getElementById('shippingCostHidden');
    const discuntCodeId = document.getElementById('discuntCodeId');

            const province = document.getElementById('province');
            const city = document.getElementById('city');

            const shippingElement = document.getElementById('shipping');

            const checkCodeButton = document.getElementById('checkCodeButton');
            const discuntCodeForm = document.getElementById('discuntCodeForm');
            // const codeInput = document.getElementById('codeInput');
            const addDiscuntCode = document.getElementById('addDiscuntCode');

            const setUser = document.getElementById('setUser');

            const isAuthenticated = @json(Auth::check());

            const SHIPPING_BASE = Number(@json((float) ($setting['initialPrice'] ?? 0)));
            const SHIPPING_PER_KG = Number(@json((float) ($setting['pricePerWeight'] ?? 0)));
            const shippingWeightInfo = document.getElementById('shippingWeightInfo');

            const payableElement = document.getElementById('payablePrice');
            let currentShipping = 0;
            // وزن کل رو به کیلوی صحیح (رو به بالا) تبدیل می‌کنه
            const billableKg = (weight) => {
                const safe = Math.round(number(weight) * 1000) / 1000; // جلوگیری از خطای اعشاری
                return Math.max(1, Math.ceil(safe));
            };

            // تا ۱ کیلو هزینه پایه، به ازای هر کیلو اضافه مبلغ ثابت
            const calcShipping = (weight) => {
                const kg = billableKg(weight);
                return SHIPPING_BASE + ((kg - 1) * SHIPPING_PER_KG);
            };

            // ==========================================
            // توابع عمومی
            // ==========================================



            const number = (value) => {
                const parsed = Number(value);
                return Number.isFinite(parsed) ? parsed : 0;
            };

            const formatPrice = (value) => {
                return number(value).toLocaleString('fa-IR');
            };

            // نمایش مبلغ برای کاربر + ذخیره عدد خام (لاتین و بدون جداکننده) برای ارسال به سرور
            // const setTotal = (amount) => {
            //     const value = Math.max(0, Math.round(number(amount)));

            //     if (totalPriceCheckout) {
            //         totalPriceCheckout.value = formatPrice(value);
            //     }

    const setTotal = (amount) => {
        const value = Math.max(0, Math.round(number(amount)));

            const setTotal = (amount) => {
                const value = Math.max(0, Math.round(number(amount)));

                if (totalPriceCheckout) {
                    totalPriceCheckout.value = formatPrice(value);
                }

                if (totalPriceHidden) {
                    totalPriceHidden.value = String(value);
                }

        if (packsInput) {
            packsInput.value = JSON.stringify(normalizePacks());
        }

        if (shippingCostHidden) {
            shippingCostHidden.value = String(currentShipping);
        }
    };

                if (packsInput) {
                    packsInput.value = JSON.stringify(normalizePacks());
                }
            };

            // ==========================================
            // پیدا کردن قیمت ویژگی محصول
            // ==========================================

            const findFeaturePrice = (nodes, featureValueId) => {
                if (!nodes || !featureValueId) return null;

                const targetId = Number(featureValueId);

                const search = (node) => {
                    if (!node) return null;

                    if (Array.isArray(node)) {
                        for (const item of node) {
                            const result = search(item);
                            if (result) return result;
                        }

                        return null;
                    }

                    if (typeof node !== 'object') return null;

                    const nodeId = Number(
                        node.id ??
                        node.value_id ??
                        node.feature_value_id ??
                        0
                    );

                    const hasPrice =
                        node.original_price !== undefined ||
                        node.primary_price !== undefined ||
                        node.special_price !== undefined ||
                        node.secondary_price !== undefined;

                    // if (nodeId === targetId && hasPrice) {
                    //     return {
                    //         primary_price: node.original_price ?? node.primary_price ?? 0,
                    //         secondary_price: node.special_price ?? node.secondary_price ?? 0,
                    //     };
                    // }

                    if (nodeId === targetId && hasPrice) {
                        return {
                            primary_price: node.original_price ?? node.primary_price ?? 0,
                            secondary_price: node.special_price ?? node.secondary_price ?? 0,
                            weight: node.weight ?? null,
                        };
                    }

                    for (const key of Object.keys(node)) {
                        if (typeof node[key] === 'object' && node[key] !== null) {
                            const result = search(node[key]);
                            if (result) return result;
                        }
                    }

                    return null;
                };

                return search(nodes);
            };

            // ==========================================
            // قیمت محصول
            // ==========================================

            const getProductPrices = (source, item) => {
                if (item.feature_value_id) {
                    const featurePrice = findFeaturePrice(
                        source.product_features,
                        item.feature_value_id
                    );

                    if (featurePrice) {
                        return featurePrice;
                    }
                }

                return {
                    primary_price: source.primary_price ?? 0,
                    secondary_price: source.secondary_price ?? 0,
                };
            };

            // ==========================================
            // محاسبه سبد خرید
            // ==========================================

            let totalPrice = 0;
            let totalWeight = 0;
            let totalDiscount = 0;

            const appendSummary = (title, quantity, primaryPrice, specialPrice) => {
                const primary = number(primaryPrice);
                const special = number(specialPrice);

                const unitPrice = special > 0 ? special : primary;
                const lineTotal = unitPrice * quantity;

                const lineDiscount = special > 0 ?
                    Math.max(0, primary - special) * quantity :
                    0;

                totalPrice += lineTotal;
                totalDiscount += lineDiscount;

                if (!parentCheckout) return;

                const row = document.createElement('div');
                row.className = 'flex justify-between p-3 border-b border-gray-200 text-sm';

                const name = document.createElement('span');
                name.className = 'text-gray-600';
                name.textContent = `${title || 'کالا'} × ${quantity.toLocaleString('fa-IR')}`;

                const price = document.createElement('span');
                price.className = 'font-medium in-fa text-gray-800';
                price.textContent = `${formatPrice(lineTotal)} تومان`;

                row.append(name, price);
                parentCheckout.append(row);
            };

            // ==========================================
            // نمایش محصولات
            // ==========================================

            const products = normalizeProducts();
            const productSources = readArray('products');

            products.forEach((item, index) => {
                const source = productSources.find((product) => {
                    return (
                        Number(product.product_id ?? product.id) === item.product_id &&
                        Number(product.feature_value_id || 0) === Number(item.feature_value_id || 0)
                    );
                });

                if (!source) return;

                const prices = getProductPrices(source, item);

                // اول وزنی که موقع افزودن به سبد ذخیره شده، بعد وزن ترکیب از درخت ویژگی‌ها
                const unitWeight = number(source.weight) || number(prices.weight);
                totalWeight += unitWeight * item.quantity;

                appendSummary(
                    source.title || source.product_name || `محصول ${index + 1}`,
                    item.quantity,
                    prices.primary_price,
                    prices.secondary_price
                );
            });

            // ==========================================
            // نمایش پکیج ها
            // ==========================================

            const packs = normalizePacks();
            const packSources = readArray('packs');

            // packs.forEach((item, index) => {
            //     const source = packSources.find((pack) => {
            //         return Number(pack.pack_id ?? pack.id) === item.pack_id;
            //     });

            //     appendSummary(
            //         source?.title || source?.name || `پکیج ${index + 1}`,
            //         item.quantity,
            //         source?.primary_price,
            //         source?.secondary_price
            //     );
            // });

            packs.forEach((item, index) => {
                const source = packSources.find((pack) => {
                    return Number(pack.pack_id ?? pack.id) === item.pack_id;
                });

                // اضافه کردن وزن پک به وزن کل
                const packWeight = number(source?.weight);
                totalWeight += packWeight * item.quantity;

                appendSummary(
                    source?.title || source?.name || `پکیج ${index + 1}`,
                    item.quantity,
                    source?.primary_price,
                    source?.secondary_price
                );
            });

            // ==========================================
            // هزینه ارسال
            // ==========================================

            const hasItems = products.length > 0 || packs.length > 0;
            const shippingCost = hasItems ? calcShipping(totalWeight) : 0;

            if (shippingElement) {
                shippingElement.textContent = formatPrice(shippingCost);
            }

            if (shippingWeightInfo && hasItems) {
                shippingWeightInfo.textContent =
                    `وزن: ${totalWeight.toLocaleString('fa-IR')} کیلو (محاسبه‌شده: ${billableKg(totalWeight).toLocaleString('fa-IR')} کیلو)`;
            }
            currentShipping = shippingCost;

            // ==========================================
            // نمایش قیمت اولیه
            // ==========================================

            setTotal(totalPrice);

            if (totalDiscountCheckout) {
                totalDiscountCheckout.textContent = `${formatPrice(totalDiscount)} تومان`;
            }

            // اطلاعات اولیه برای استفاده در کد تخفیف
            window.checkoutData = {
                totalPrice: totalPrice,
                totalDiscount: totalDiscount
            };

            syncHiddenInputs();

            // ==========================================
            // بررسی سبد خرید
            // ==========================================

            if (form) {
                form.addEventListener('submit', (event) => {
                    syncHiddenInputs();

                    const hasItems =
                        normalizeProducts().length > 0 ||
                        normalizePacks().length > 0;

                    if (!hasItems) {
                        event.preventDefault();
                        alert('سبد خرید شما خالی است.');
                    }
                });
            }

            // ==========================================
            // دریافت شهرهای استان
            // ==========================================

            province.addEventListener('change', () => {
                window.$.ajax({
                    url: api + 'cities',
                    type: 'POST',
                    dataType: 'json',

                    data: {
                        provinceId: province.value
                    },

                    success(response) {
                        city.innerHTML = '<option value="">یک شهر انتخاب کنید</option>';

                        (Array.isArray(response) ? response : []).forEach((cityModel) => {
                            const option = document.createElement('option');
                            option.value = cityModel.id;
                            option.textContent = cityModel.title;
                            city.append(option);
                        });
                    },

                    error() {
                        console.error('دریافت فهرست شهرها انجام نشد.');
                    }
                });
            });


            // ==========================================
            // کپی شماره کارت و شبا
            // ==========================================

            window.copyText = (value) => {
                if (navigator.clipboard?.writeText) {
                    navigator.clipboard.writeText(value)
                        .then(() => alert('شماره کپی شد'))
                        .catch(() => alert('کپی کردن انجام نشد.'));
                }
            };

            // ==========================================
            // نمایش فیلد رمز عبور
            // ==========================================

            if (setUser) {
                setUser.addEventListener('change', () => {
                    const password = document.getElementById('password');
                    const parentPass = password?.closest('.parentPass');

                    if (!password || !parentPass) return;

                    parentPass.classList.toggle('hidden', !setUser.checked);
                    password.disabled = !setUser.checked;
                });
            }

            // ==========================================
            // مدیریت کد تخفیف
            // ==========================================

            const initialAmount = totalPrice;
            const initialBenefit = totalDiscount;

            const initialShipping = shippingElement?.textContent || '0';

            let finalAmount = initialAmount;
            let benefit = initialBenefit;

            let isChecking = false;
            let discountApplied = false;

            // نمایش فرم کد تخفیف
            window.showDiscuntCodeForm = () => {
                discuntCodeForm.classList.toggle('h-0');
                discuntCodeForm.classList.toggle('h-11');
            };

            // فعال سازی دکمه
            const enableButton = () => {
                isChecking = false;

                checkCodeButton.innerHTML = 'اعمال کد تخفیف';
                checkCodeButton.classList.remove('bg-yellow-300');
                checkCodeButton.classList.add('bg-green-500');
            };

            // بازگشت به قیمت اولیه
            const resetDiscount = () => {
                finalAmount = initialAmount;
                benefit = initialBenefit;
                discountApplied = false;

                setTotal(finalAmount);

                totalDiscountCheckout.textContent =
                    `${formatPrice(benefit)} تومان`;

                if (shippingElement) {
                    shippingElement.textContent = initialShipping;
                }

                if (discuntCodeId) {
                    discuntCodeId.value = '';
                }

                enableButton();
            };

            // نمایش خطا
            const showError = (message) => {
                alert(message);
                enableButton();
            };

        currentShipping = shippingCost;

        setTotal(finalAmount);

            // window.checkCode = (el) => {

            //     if (isChecking) return;

        if (shippingCostHidden) {
            shippingCostHidden.value = String(currentShipping);
        }

        payableElement.textContent = formatPrice(
            finalAmount + currentShipping
        );
        enableButton();
    };

            //     const code = codeInput.value.trim();

            //     if (!code) {
            //         alert('اول کد تخفیف را وارد کنید.');
            //         return;
            //     }

    window.checkCode = (el) => {

        if (isChecking) return;

        if (discountApplied) {
            alert('ابتدا کد تخفیف قبلی را پاک کنید.');
            return;
        }

        const code = codeInput.value.trim();

        if (!code) {
            alert('اول کد تخفیف را وارد کنید.');
            return;
        }

        isChecking = true;

        el.innerHTML = `
            <div class="size-7 border-4 border-white border-t-transparent rounded-full animate-spin"></div>
        `;

        const requestData = {
            code: code
        };

        // اطلاعات سبد خرید مهمان
        if (!isAuthenticated) {
            let guestProducts = [];

            try {
                guestProducts = JSON.parse(
                    localStorage.getItem('products') || '[]'
                );

                if (!Array.isArray(guestProducts)) {
                    guestProducts = [];
                }

            } catch (error) {
                guestProducts = [];
            }

            requestData.productsString = JSON.stringify(guestProducts);
        }

        $.ajax({
            url: "{{ route('discuntCode.checkCode') }}",
            type: 'POST',
            dataType: 'json',

            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },

            data: requestData,

            success(data) {

                if (data.access === 'Unavailable') {
                    showError('کد تخفیف معتبر نیست.');
                    return;
                }

                if (data.access !== true || !data.discuntCode) {
                    showError('کد تخفیف قابل استفاده نیست.');
                    return;
                }

                const discountCode = data.discuntCode;
                const discountValue = Math.max(
                    0,
                    number(discountCode.discunt_value)
                );

                let appliedDiscount = 0;

                // تخفیف مبلغ ثابت
                if (discountCode.discunt_type === 'number') {
                    appliedDiscount = Math.min(
                        finalAmount,
                        discountValue
                    );
                }

                // تخفیف درصدی
                else if (discountCode.discunt_type === 'percent') {
                    const percent = Math.min(100, discountValue);

                    appliedDiscount =
                        Math.round(finalAmount * percent / 100);
                }

                else {
                    showError('نوع کد تخفیف معتبر نیست.');
                    return;
                }

                // محاسبه مبلغ نهایی
                finalAmount = Math.max(
                    0,
                    finalAmount - appliedDiscount
                );

                benefit += appliedDiscount;

                // ارسال رایگان
                if (Number(discountCode.free_shipping) === 1) {
                    if (shippingElement) {
                        shippingElement.textContent = '۰ تومان';
                    }
                    currentShipping = 0;
                }

                // نمایش قیمت نهایی
                setTotal(finalAmount);

                totalDiscountCheckout.textContent =
                    `${formatPrice(benefit)} تومان`;

                // ثبت شناسه کد تخفیف در فرم
                if (discuntCodeId) {
                    discuntCodeId.value = discountCode.id;
                }

                if (shippingCostHidden) {
                    shippingCostHidden.value = String(currentShipping);
                }

                discountApplied = true;
                isChecking = false;

                el.innerHTML = 'کد تخفیف اعمال شد';

                el.classList.remove('bg-green-500');
                el.classList.add('bg-yellow-300');
            },

            error(xhr) {
                console.error(
                    'خطا در بررسی کد تخفیف:',
                    xhr.responseText
                );

                showError('در بررسی کد تخفیف مشکلی پیش آمد. دوباره تلاش کنید.');
            }
        });
    };

    // ==========================================
    // تغییر یا پاک کردن کد تخفیف
    // ==========================================

    codeInput.addEventListener('input', () => {

        if (discountApplied) {
            resetDiscount();
        }

        if (discuntCodeId) {
            discuntCodeId.value = '';
        }
    });

})();
</script>
@endsection
