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
                                            (count(Auth::user()->addresses) && Auth::user()->addresses[0]->city?->province?->id == $province->id)) selected @endif>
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
                                    <option value="{{ $city->id }}" @if (Auth::check() && (count(Auth::user()->addresses) && Auth::user()->addresses[0]->city?->id == $city->id)) selected @endif>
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
                    <div class="w-full h-full bg-zinc-100 rounded-full  border border-zinc-300 flex justify-between items-center">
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

                        <div id="receiptPreview" class="hidden mt-4 p-4 rounded-2xl border border-gray-200 bg-white shadow-sm">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-sm font-bold text-gray-700">پیش‌نمایش رسید پرداخت</span>
                                <button type="button" id="removeReceipt"
                                    class="text-red-500 hover:bg-red-50 rounded-lg p-2 transition-all"
                                    title="حذف رسید">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="w-full min-h-[250px] sm:min-h-[320px] rounded-xl bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center">
                                <img id="receiptImage" src="" alt="پیش‌نمایش رسید پرداخت"
                                    class="w-full max-h-[450px] object-contain">
                            </div>

                            <input type="hidden" name="receiptToken" id="receiptToken">
                            <div id="receiptStatus" class="text-xs mt-3 text-gray-500"></div>
                        </div>

                        @error('receipt')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button type="button" onclick="submitForm(event)" disabled id="submitBtn"
                    class="w-full bg-(--purple-btn) text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                    ثبت
                </button>
            </div>
        </div>

    </form>

    <script>
        (() => {
            'use strict';

            const receiptInput = document.getElementById('receipt');
            const receiptPreview = document.getElementById('receiptPreview');
            const receiptImage = document.getElementById('receiptImage');
            const removeReceiptButton = document.getElementById('removeReceipt');
            const receiptStatus = document.getElementById('receiptStatus');
            const receiptToken = document.getElementById('receiptToken');
            const submitButton = document.getElementById('submitBtn');
            const checkoutForm = document.getElementById('checkoutForm');

            if (!receiptInput || !receiptPreview || !receiptImage || !removeReceiptButton ||
                !receiptStatus || !receiptToken || !submitButton || !checkoutForm) {
                console.error('عناصر مربوط به آپلود رسید در صفحه پرداخت پیدا نشدند.');
                return;
            }

            const MAX_RECEIPT_SIZE = 5 * 1024 * 1024;
            const ALLOWED_RECEIPT_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
            let uploadRequest = null;
            let removeRequest = null;
            let receiptPreviewUrl = null;

            const setReceiptStatus = (message, isError = false) => {
                receiptStatus.textContent = message;
                receiptStatus.classList.toggle('text-red-500', isError);
                receiptStatus.classList.toggle('text-gray-500', !isError);
            };

            const setSubmitAvailability = () => {
                submitButton.disabled = !receiptToken.value.trim();
            };

            const getCsrfToken = () =>
                checkoutForm.querySelector('input[name="_token"]')?.value || '';

            const clearReceiptPreview = () => {
                receiptPreview.classList.add('hidden');
                receiptImage.removeAttribute('src');

                if (receiptPreviewUrl) {
                    URL.revokeObjectURL(receiptPreviewUrl);
                    receiptPreviewUrl = null;
                }

                receiptToken.value = '';
                setSubmitAvailability();
            };

            receiptInput.addEventListener('change', () => {
                const file = receiptInput.files?.[0];
                if (!file) return;

                if (!ALLOWED_RECEIPT_TYPES.includes(file.type)) {
                    receiptInput.value = '';
                    setReceiptStatus('فرمت فایل انتخاب‌شده مجاز نیست. فقط JPG، PNG و WEBP پذیرفته می‌شود.', true);
                    clearReceiptPreview();
                    return;
                }

                if (file.size > MAX_RECEIPT_SIZE) {
                    receiptInput.value = '';
                    setReceiptStatus('حجم تصویر رسید نباید بیشتر از ۵ مگابایت باشد.', true);
                    clearReceiptPreview();
                    return;
                }

                // پیش‌نمایش تصویر از فایل انتخاب‌شده؛ مستقل از آدرس تصویر روی سرور
                if (receiptPreviewUrl) {
                    URL.revokeObjectURL(receiptPreviewUrl);
                }
                receiptPreviewUrl = URL.createObjectURL(file);
                receiptImage.src = receiptPreviewUrl;
                receiptPreview.classList.remove('hidden');

                if (!window.jQuery || typeof api === 'undefined') {
                    setReceiptStatus('پیش‌نمایش نمایش داده شد، اما ارتباط با سرویس آپلود برقرار نشد. صفحه را دوباره بارگذاری کنید.', true);
                    receiptInput.value = '';
                    receiptToken.value = '';
                    setSubmitAvailability();
                    return;
                }

                if (uploadRequest) uploadRequest.abort();

                submitButton.disabled = true;
                receiptToken.value = '';
                setReceiptStatus('در حال آپلود تصویر رسید...');

                const formData = new FormData();
                formData.append('receipt', file);
                formData.append('_token', getCsrfToken());

                uploadRequest = window.jQuery.ajax({
                    url: api + 'uploadReceiptImage',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: { 'X-CSRF-TOKEN': getCsrfToken() },
                    success(response) {
                        const token = typeof response === 'string'
                            ? response
                            : (response?.token ?? response?.receipt ?? response?.filename ??
                                response?.data?.token ?? response?.data?.receipt ??
                                response?.data?.filename ?? '');

                        if (!token || typeof token !== 'string') {
                            setReceiptStatus('سرور پاسخ معتبر برای آپلود رسید ارسال نکرد.', true);
                            receiptInput.value = '';
                            clearReceiptPreview();
                            return;
                        }

                        receiptToken.value = token;
                        setReceiptStatus('رسید با موفقیت آپلود شد.');
                        setSubmitAvailability();
                    },
                    error(xhr, status) {
                        if (status === 'abort') return;
                        receiptToken.value = '';
                        receiptInput.value = '';
                        clearReceiptPreview();
                        setReceiptStatus('آپلود رسید ناموفق بود. دوباره تلاش کنید.', true);
                        console.error('Receipt upload failed:', xhr?.responseText || status);
                    },
                    complete() {
                        uploadRequest = null;
                    }
                });
            });

            removeReceiptButton.addEventListener('click', () => {
                if (removeRequest) return;

                const token = receiptToken.value.trim();
                if (!token) {
                    clearReceiptPreview();
                    receiptInput.value = '';
                    setReceiptStatus('فایلی برای حذف وجود ندارد.');
                    return;
                }

                if (!window.jQuery || typeof api === 'undefined') {
                    setReceiptStatus('ارتباط با سرویس حذف رسید برقرار نشد.', true);
                    return;
                }

                removeReceiptButton.disabled = true;
                setReceiptStatus('در حال حذف رسید...');

                removeRequest = window.jQuery.ajax({
                    url: api + 'removeReceiptImage',
                    type: 'POST',
                    dataType: 'json',
                    data: { receipt: token, _token: getCsrfToken() },
                    headers: { 'X-CSRF-TOKEN': getCsrfToken() },
                    success(response) {
                        if (response === false || response?.success === false) {
                            setReceiptStatus(response?.message || 'حذف رسید انجام نشد.', true);
                            return;
                        }

                        receiptInput.value = '';
                        clearReceiptPreview();
                        setReceiptStatus('رسید با موفقیت حذف شد.');
                    },
                    error(xhr) {
                        setReceiptStatus('حذف رسید ناموفق بود. دوباره تلاش کنید.', true);
                        console.error('Receipt removal failed:', xhr?.responseText);
                    },
                    complete() {
                        removeRequest = null;
                        removeReceiptButton.disabled = false;
                    }
                });
            });

            setSubmitAvailability();
        })();
    </script>

    <div class="fixed w-full h-dvh top-0 right-0 z-[9999999] bg-black/50 transition-all duration-300 flex justify-center items-center invisible opacity-0"
        id="loader">
        <div class="w-11/12 lg:w-1/3 p-5 rounded-xl bg-white flex flex-col items-center justify-center gap-4 lg:gap-8">
            <div
                class="size-16 rounded-full border-4 border-(--primary-text-color) border-t-4 border-t-white animate-spin">
            </div>
            <span class="lg:text-lg font-bold text-(--primary-text-color)">لطفا شکیبا باشید ...</span>
        </div>
    </div>

        <script>
        (() => {
            'use strict';

            const form = document.getElementById('checkoutForm');
            const message = document.getElementById('message');
            const messageTitle = document.getElementById('messageTitle');
            const loaderElement = document.getElementById('loader');

            const showMessage = (text) => {
                if (!message || !messageTitle) {
                    window.alert(text);
                    return;
                }

                messageTitle.textContent = text;
                message.classList.remove('invisible', 'opacity-0', '-translate-y-4');
                window.clearTimeout(showMessage.timer);
                showMessage.timer = window.setTimeout(() => {
                    message.classList.add('invisible', 'opacity-0', '-translate-y-4');
                }, 3500);
            };

            window.loader = (status) => {
                if (!loaderElement) return;
                if (status === 'open') {
                    loaderElement.classList.remove('invisible', 'opacity-0');
                    loaderElement.setAttribute('aria-hidden', 'false');
                } else if (status === 'close') {
                    loaderElement.classList.add('invisible', 'opacity-0');
                    loaderElement.setAttribute('aria-hidden', 'true');
                }
            };

            window.submitForm = (event) => {
                if (event) event.preventDefault();
                if (!form) return;

                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                const receiptToken = document.getElementById('receiptToken');
                if (!receiptToken?.value.trim()) {
                    showMessage('لطفاً ابتدا تصویر رسید پرداخت را آپلود کنید.');
                    document.getElementById('receipt')?.focus();
                    return;
                }

                if (form.dataset.submitting === 'true') return;
                form.requestSubmit();
            };

            if (!form) {
                console.error('فرم پرداخت پیدا نشد.');
                return;
            }

            const parentCheckout = document.getElementById('parentCheckout');
            const totalPriceCheckout = document.getElementById('totalPriceCheckout');
            const totalDiscountCheckout = document.getElementById('totalDiscountCheckout');
            const productsInput = document.getElementById('productsInput');
            const packsInput = document.getElementById('packsInput');
            const totalPriceHidden = document.getElementById('totalPriceHidden');
            const shippingCostHidden = document.getElementById('shippingCostHidden');
            const discountCodeInput = document.getElementById('discuntCodeId');
            const province = document.getElementById('province');
            const city = document.getElementById('city');
            const shippingElement = document.getElementById('shipping');
            const shippingWeightInfo = document.getElementById('shippingWeightInfo');
            const payableElement = document.getElementById('payablePrice');
            const discountForm = document.getElementById('discuntCodeForm');
            const discountCodeField = document.getElementById('codeInput');
            const discountButton = document.getElementById('checkCodeButton');
            const discountCheckbox = document.getElementById('addDiscuntCode');

            const isAuthenticated = @json(Auth::check());
            const SHIPPING_BASE = Number(@json((float) ($setting['initialPrice'] ?? 0)));
            const SHIPPING_PER_KG = Number(@json((float) ($setting['pricePerWeight'] ?? 0)));
            const PRODUCT_STORAGE_KEY = 'shahrpashProducts';
            const PACK_STORAGE_KEY = 'packs';

            const number = (value) => {
                if (typeof value === 'string') {
                    value = value.replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
                                 .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
                                 .replace(/[,\s٬،]/g, '');
                }
                const parsed = Number(value);
                return Number.isFinite(parsed) ? parsed : 0;
            };

            const formatPrice = (value) =>
                Math.max(0, Math.round(number(value))).toLocaleString('fa-IR');

            const readArray = (key) => {
                try {
                    const parsed = JSON.parse(localStorage.getItem(key) || '[]');
                    return Array.isArray(parsed) ? parsed : [];
                } catch (error) {
                    console.error(`محتوای ${key} در localStorage معتبر نیست:`, error);
                    return [];
                }
            };

            const normalizeProducts = () => readArray(PRODUCT_STORAGE_KEY)
                .map(item => ({
                    product_id: Number(item?.product_id ?? item?.id ?? 0),
                    feature_value_id: Number(item?.feature_value_id ?? item?.selected_feature_id ?? 0) || null,
                    quantity: Math.floor(number(item?.quantity ?? item?.count ?? 0))
                }))
                .filter(item => item.product_id > 0 && item.quantity > 0);

            const normalizePacks = () => readArray(PACK_STORAGE_KEY)
                .map(item => ({
                    pack_id: Number(item?.pack_id ?? item?.id ?? 0),
                    quantity: Math.floor(number(item?.quantity ?? item?.count ?? 0))
                }))
                .filter(item => item.pack_id > 0 && item.quantity > 0);

            const syncHiddenInputs = () => {
                if (productsInput) productsInput.value = JSON.stringify(normalizeProducts());
                if (packsInput) packsInput.value = JSON.stringify(normalizePacks());
                // if (totalPriceHidden) totalPriceHidden.value = String(Math.max(0, Math.round(totalPrice)));
                if (totalPriceHidden) totalPriceHidden.value = String(getPayableAmount());
                if (shippingCostHidden) shippingCostHidden.value = String(Math.max(0, Math.round(currentShipping)));
            };

            const billableKg = (weight) => Math.max(1, Math.ceil(Math.max(0, number(weight))));
            const calcShipping = (weight) =>
                SHIPPING_BASE + ((billableKg(weight) - 1) * SHIPPING_PER_KG);

            const findFeaturePrice = (nodes, featureValueId) => {
                if (!nodes || !featureValueId) return null;
                const targetId = Number(featureValueId);

                const search = (node) => {
                    if (!node) return null;
                    if (Array.isArray(node)) {
                        for (const child of node) {
                            const found = search(child);
                            if (found) return found;
                        }
                        return null;
                    }
                    if (typeof node !== 'object') return null;

                    const nodeId = Number(node.id ?? node.value_id ?? node.feature_value_id ?? 0);
                    const hasPrice = ['original_price', 'primary_price', 'price', 'special_price', 'secondary_price', 'discunt', 'third_price', 'final_price']
                        .some(key => node[key] !== undefined && node[key] !== null);

                    if (nodeId === targetId && hasPrice) {
                        return {
                            primary_price: node.original_price ?? node.primary_price ?? node.price ?? 0,
                            secondary_price: node.special_price ?? node.secondary_price ?? node.discunt ?? 0,
                            third_price: node.third_price ?? node.final_price ?? 0,
                            weight: node.weight ?? null
                        };
                    }

                    for (const value of Object.values(node)) {
                        if (value && typeof value === 'object') {
                            const found = search(value);
                            if (found) return found;
                        }
                    }
                    return null;
                };

                return search(nodes);
            };

            const getProductPrices = (source, item) => {
                if (item.feature_value_id) {
                    const featurePrice = findFeaturePrice(source.product_features, item.feature_value_id);
                    if (featurePrice) return featurePrice;
                }

                return {
                    primary_price: source.primary_price ?? source.price ?? 0,
                    secondary_price: source.secondary_price ?? source.discunt ?? 0,
                    third_price: source.third_price ?? source.final_price ?? 0,
                    weight: source.weight ?? null
                };
            };

            let totalPrice = 0;
            let totalWeight = 0;
            let totalDiscount = 0;
            let currentShipping = 0;

            const appendSummary = (title, quantity, primaryPrice, secondaryPrice, thirdPrice) => {
                const primary = Math.max(0, number(primaryPrice));
                const secondary = Math.max(0, number(secondaryPrice));
                const third = Math.max(0, number(thirdPrice));
                // اولویت قیمت نهایی: قیمت سوم، سپس قیمت دوم، در غیر این صورت قیمت اصلی
                const unitPrice = third > 0 ? third : (secondary > 0 ? secondary : primary);
                const lineTotal = unitPrice * quantity;
                const lineDiscount = unitPrice < primary ? Math.max(0, primary - unitPrice) * quantity : 0;

                totalPrice += lineTotal;
                totalDiscount += lineDiscount;

                if (!parentCheckout) return;
                const row = document.createElement('div');
                row.className = 'flex justify-between gap-3 p-3 border-b border-gray-200 text-sm';

                const name = document.createElement('span');
                name.className = 'text-gray-600 min-w-0';
                name.textContent = `${title || 'کالا'} × ${quantity.toLocaleString('fa-IR')}`;

                const price = document.createElement('span');
                price.className = 'font-medium in-fa text-gray-800 shrink-0';
                price.textContent = `${formatPrice(lineTotal)} تومان`;

                row.append(name, price);
                parentCheckout.append(row);
            };

            const products = normalizeProducts();
            const productSources = readArray(PRODUCT_STORAGE_KEY);
            const packs = normalizePacks();
            const packSources = readArray(PACK_STORAGE_KEY);

            if (parentCheckout) parentCheckout.replaceChildren();

            products.forEach((item, index) => {
                const source = productSources.find(product =>
                    Number(product?.product_id ?? product?.id ?? 0) === item.product_id &&
                    Number(product?.feature_value_id ?? product?.selected_feature_id ?? 0) === Number(item.feature_value_id || 0)
                );

                if (!source) {
                    console.warn('اطلاعات محصول در سبد خرید پیدا نشد:', item);
                    return;
                }

                const prices = getProductPrices(source, item);
                const unitWeight = number(source.weight) || number(prices.weight);
                totalWeight += Math.max(0, unitWeight) * item.quantity;

                appendSummary(
                    source.title || source.product_name || `محصول ${index + 1}`,
                    item.quantity,
                    prices.primary_price,
                    prices.secondary_price,
                    prices.third_price
                );
            });

            packs.forEach((item, index) => {
                const source = packSources.find(pack =>
                    Number(pack?.pack_id ?? pack?.id ?? 0) === item.pack_id
                );

                if (!source) {
                    console.warn('اطلاعات پکیج در سبد خرید پیدا نشد:', item);
                    return;
                }

                totalWeight += Math.max(0, number(source.weight)) * item.quantity;
                appendSummary(
                    source.title || source.name || `پکیج ${index + 1}`,
                    item.quantity,
                    source.primary_price ?? source.price ?? 0,
                    source.secondary_price ?? source.discunt ?? 0,
                    source.third_price ?? source.final_price ?? 0
                );
            });

            const hasItems = products.length > 0 || packs.length > 0;
            currentShipping = hasItems ? calcShipping(totalWeight) : 0;

            if (shippingElement) shippingElement.textContent = formatPrice(currentShipping);
            if (shippingWeightInfo) {
                shippingWeightInfo.textContent = hasItems
                    ? `وزن: ${totalWeight.toLocaleString('fa-IR')} کیلو (مبنای محاسبه: ${billableKg(totalWeight).toLocaleString('fa-IR')} کیلو)`
                    : '';
            }

            let finalAmount = totalPrice;
            let benefit = totalDiscount;
            let discountApplied = false;
            let isCheckingDiscount = false;
            let discountRequest = null;

            const getPayableAmount = () =>
                Math.max(0, Math.round(number(finalAmount))) +
                Math.max(0, Math.round(number(currentShipping)));

            const updateTotals = () => {
                const safeAmount = Math.max(0, Math.round(number(finalAmount)));
                const safeBenefit = Math.max(0, Math.round(number(benefit)));

                if (totalPriceCheckout) totalPriceCheckout.value = formatPrice(safeAmount);
                // if (totalPriceHidden) totalPriceHidden.value = String(safeAmount);
                if (totalPriceHidden) totalPriceHidden.value = String(getPayableAmount());
                if (totalDiscountCheckout) totalDiscountCheckout.textContent = `${formatPrice(safeBenefit)} تومان`;
                if (shippingElement) shippingElement.textContent = formatPrice(currentShipping);
                if (shippingCostHidden) shippingCostHidden.value = String(Math.max(0, Math.round(currentShipping)));
                // if (payableElement) payableElement.textContent = formatPrice(safeAmount + currentShipping);
                if (payableElement) payableElement.textContent = formatPrice(getPayableAmount());
            };

            const restoreDiscount = () => {
                finalAmount = totalPrice;
                benefit = totalDiscount;
                currentShipping = hasItems ? calcShipping(totalWeight) : 0;
                discountApplied = false;
                if (discountCodeInput) discountCodeInput.value = '';
                if (discountButton) {
                    discountButton.textContent = 'اعمال کد تخفیف';
                    discountButton.classList.remove('bg-yellow-300');
                    discountButton.classList.add('bg-green-500');
                }
                updateTotals();
            };

            window.showDiscuntCodeForm = () => {
                if (!discountForm) return;

                discountForm.classList.toggle('h-0', !discountCheckbox?.checked);
                discountForm.classList.toggle('h-11', !!discountCheckbox?.checked);

                if (discountCheckbox?.checked) {
                    discountCodeField?.focus();
                    return;
                }

                // با بستن بخش کد تخفیف، هر تخفیف اعمال‌شده را لغو کن.
                // درخواست در حال اجرا نیز متوقف می‌شود تا پاسخ دیرهنگام دوباره تخفیف را اعمال نکند.
                if (discountRequest) {
                    discountRequest.abort();
                    discountRequest = null;
                }

                if (discountCodeField) discountCodeField.value = '';
                restoreDiscount();
                setDiscountButtonLoading(false);
            };

            const setDiscountButtonLoading = (loading) => {
                isCheckingDiscount = loading;
                if (!discountButton) return;
                discountButton.classList.toggle('opacity-60', loading);
                discountButton.classList.toggle('pointer-events-none', loading);
                discountButton.textContent = loading ? 'در حال بررسی...' : 'اعمال کد تخفیف';
            };

            window.checkCode = (element) => {
                if (isCheckingDiscount || !discountCodeField || !discountButton) return;

                if (discountApplied) {
                    showMessage('برای اعمال کد جدید، ابتدا کد قبلی را از کادر پاک کنید.');
                    return;
                }

                const code = discountCodeField.value.trim();
                if (!code) {
                    showMessage('ابتدا کد تخفیف را وارد کنید.');
                    discountCodeField.focus();
                    return;
                }

                if (!window.jQuery) {
                    showMessage('ارتباط با سرویس بررسی کد تخفیف برقرار نشد.');
                    return;
                }

                const requestData = { code };
                if (!isAuthenticated) {
                    requestData.productsString = JSON.stringify(readArray(PRODUCT_STORAGE_KEY));
                    requestData.packsString = JSON.stringify(readArray(PACK_STORAGE_KEY));
                }

                setDiscountButtonLoading(true);
                discountRequest = window.jQuery.ajax({
                    url: @json(route('discuntCode.checkCode')),
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },
                    data: requestData,
                    success(data) {
                        if (data?.access === 'Unavailable' || data?.access !== true || !data?.discuntCode) {
                            showMessage(data?.message || 'کد تخفیف معتبر یا قابل استفاده نیست.');
                            return;
                        }

                        const discount = data.discuntCode;
                        const discountValue = Math.max(0, number(discount.discunt_value));
                        let appliedDiscount = 0;

                        if (discount.discunt_type === 'number') {
                            appliedDiscount = Math.min(finalAmount, discountValue);
                        } else if (discount.discunt_type === 'percent') {
                            appliedDiscount = Math.round(finalAmount * Math.min(100, discountValue) / 100);
                        } else {
                            showMessage('نوع کد تخفیف معتبر نیست.');
                            return;
                        }

                        finalAmount = Math.max(0, finalAmount - appliedDiscount);
                        benefit += appliedDiscount;

                        if (Number(discount.free_shipping) === 1 || discount.free_shipping === true) {
                            currentShipping = 0;
                        }

                        if (discountCodeInput) discountCodeInput.value = String(discount.id ?? '');
                        discountApplied = true;
                        updateTotals();

                        discountButton.textContent = 'کد تخفیف اعمال شد';
                        discountButton.classList.remove('bg-green-500');
                        discountButton.classList.add('bg-yellow-300');
                        showMessage('کد تخفیف با موفقیت اعمال شد.');
                    },
                    error(xhr) {
                        console.error('Discount validation failed:', xhr?.responseText);
                        showMessage('در بررسی کد تخفیف مشکلی پیش آمد. دوباره تلاش کنید.');
                    },
                    complete() {
                        discountRequest = null;
                        setDiscountButtonLoading(false);
                        if (discountApplied && discountButton) {
                            discountButton.textContent = 'کد تخفیف اعمال شد';
                            discountButton.classList.remove('bg-green-500');
                            discountButton.classList.add('bg-yellow-300');
                        }
                    }
                });
            };

            discountCodeField?.addEventListener('input', () => {
                if (discountApplied) restoreDiscount();
                if (discountCodeInput) discountCodeInput.value = '';
            });

            form.addEventListener('submit', (event) => {
                syncHiddenInputs();

                if (!hasItems) {
                    event.preventDefault();
                    showMessage('سبد خرید شما خالی است.');
                    return;
                }

                const receiptToken = document.getElementById('receiptToken');
                if (!receiptToken?.value.trim()) {
                    event.preventDefault();
                    showMessage('لطفاً تصویر رسید پرداخت را آپلود کنید.');
                    return;
                }

                if (form.dataset.submitting === 'true') {
                    event.preventDefault();
                    return;
                }

                form.dataset.submitting = 'true';
                const submitButton = document.getElementById('submitBtn');
                if (submitButton) submitButton.disabled = true;
                window.loader('open');
            });

            province?.addEventListener('change', () => {
                if (!city) return;
                city.innerHTML = '<option value="" selected disabled>در حال دریافت شهرها...</option>';

                if (!window.jQuery || typeof api === 'undefined') {
                    city.innerHTML = '<option value="" selected disabled>دریافت شهرها امکان‌پذیر نیست</option>';
                    showMessage('ارتباط با سرویس دریافت شهرها برقرار نشد.');
                    return;
                }

                window.jQuery.ajax({
                    url: api + 'cities',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]')?.value || ''
                    },
                    data: {
                        provinceId: province.value,
                        _token: form.querySelector('input[name="_token"]')?.value || ''
                    },
                    success(response) {
                        city.replaceChildren();
                        const placeholder = document.createElement('option');
                        placeholder.value = '';
                        placeholder.textContent = 'یک شهر انتخاب کنید';
                        placeholder.disabled = true;
                        placeholder.selected = true;
                        city.append(placeholder);

                        const cityList = Array.isArray(response) ? response : (response?.cities || []);
                        cityList.forEach(cityModel => {
                            if (!cityModel?.id || !cityModel?.title) return;
                            const option = document.createElement('option');
                            option.value = cityModel.id;
                            option.textContent = cityModel.title;
                            city.append(option);
                        });
                    },
                    error(xhr) {
                        console.error('دریافت فهرست شهرها انجام نشد:', xhr?.responseText);
                        city.innerHTML = '<option value="" selected disabled>خطا در دریافت شهرها</option>';
                        showMessage('دریافت شهرهای استان ناموفق بود.');
                    }
                });
            });

            window.copyText = async (value) => {
                try {
                    if (navigator.clipboard?.writeText) {
                        await navigator.clipboard.writeText(String(value));
                    } else {
                        const temporaryInput = document.createElement('textarea');
                        temporaryInput.value = String(value);
                        temporaryInput.style.position = 'fixed';
                        temporaryInput.style.opacity = '0';
                        document.body.append(temporaryInput);
                        temporaryInput.select();
                        const copied = document.execCommand('copy');
                        temporaryInput.remove();
                        if (!copied) throw new Error('Clipboard copy failed');
                    }
                    showMessage('شماره با موفقیت کپی شد.');
                } catch (error) {
                    console.error('Copy failed:', error);
                    showMessage('کپی کردن شماره انجام نشد.');
                }
            };

            const setUser = document.getElementById('setUser');
            setUser?.addEventListener('change', () => {
                const password = document.getElementById('password');
                const passwordWrapper = password?.closest('.parentPass');
                if (!password || !passwordWrapper) return;
                passwordWrapper.classList.toggle('hidden', !setUser.checked);
                password.disabled = !setUser.checked;
            });

            window.checkoutData = {
                totalPrice,
                totalDiscount,
                totalWeight,
                shippingCost: currentShipping
            };

            syncHiddenInputs();
            updateTotals();

            if (!hasItems) {
                showMessage('سبد خرید شما خالی است.');
            }
        })();
    </script>

@endsection
