
@extends('admin.app.dashboard')

@section('title', 'شهرپشم | تنظیمات ورود و ثبت‌ نام')

@section('content')

<div id="successMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                {{ session('success') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#successMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

<div class="max-w-4xl mx-auto">
    @if (session('success'))
        <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif
    <div class="mb-8 mt-14 lg:mt-10">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
            تنظیمات ورود و ثبت نام
        </h1>
        <p class="text-gray-500 mt-2 text-sm md:text-base">
            اطلاعات ورود و بخش ثبت نام سایت خود را در اینجا تنظیم کنید.
        </p>
    </div>

    <form
        id="authSettingsForm"
        class="space-y-6"
        action="{{ route('setting.storeLogin_singupPageSetting') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <!-- تنظیمات ورود -->

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">

                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                    </svg>

                    تنظیمات ورود

                </h2>
            </div>

            <div class="p-6 space-y-5">

                <!-- عنوان -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label for="loginTitle" class="text-sm font-medium text-gray-700 md:pt-2.5">
                        عنوان اصلی
                    </label>

                    <div class="md:col-span-2">

                        <input
                            type="text"
                            id="loginTitle"
                            name="setting[loginTitle]"
                            placeholder="به سایت ما خوش آمدید"
                            value="{{ $loginTitle ? $loginTitle->meta_value : '' }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                    </div>

                </div>

                <!-- زیرعنوان -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label for="loginSubTitle" class="text-sm font-medium text-gray-700 md:pt-2.5">
                        زیرعنوان
                    </label>

                    <div class="md:col-span-2">

                        <textarea
                            id="loginSubTitle"
                            rows="3"
                            name="setting[loginSubTitle]"
                            placeholder="توضیح کوتاهی درباره کسب‌وکار شما..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $loginSubTitle ? $loginSubTitle->meta_value : '' }}</textarea>

                    </div>

                </div>

                <!-- تصویر ورود -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label for="loginImage" class="text-sm font-medium text-gray-700 md:pt-2.5">
                        تصویر ورود
                    </label>

                    <div class="md:col-span-2">

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">

                            <img
                                id="loginImagePreview"
                                data-original="{{ $loginImage ? asset('storage/'.($loginImage->meta_value ?? 'default.png')) : asset('storage/default.png') }}"
                                src="{{ $loginImage ? asset('storage/'.($loginImage->meta_value ?? 'default.png')) : asset('storage/default.png') }}"
                                alt="تصویر ورود"
                                class="w-full h-40 object-cover rounded-lg mb-3">

                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>

                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">

                                انتخاب تصویر

                                <input
                                    type="file"
                                    id="loginImage"
                                    class="hidden"
                                    name="setting[loginImage]"
                                    accept="image/jpeg,image/png,image/webp"
                                    onchange="previewAuthImage(event, 'loginImagePreview')">

                            </label>

                            <p class="text-xs text-gray-500 mt-2">
                                JPG، PNG و WEBP - حداکثر ۲ مگابایت
                            </p>

                        </div>

                    </div>

                </div>

                <!-- شماره تماس -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label for="loginPhoneNumber" class="text-sm font-medium text-gray-700">
                        شماره تماس صفحه
                    </label>

                    <div class="md:col-span-2">

                        <input
                            type="text"
                            id="loginPhoneNumber"
                            value="{{ $loginPhoneNumber ? $loginPhoneNumber->meta_value : '' }}"
                            name="setting[loginPhoneNumber]"
                            placeholder="09123456789"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                    </div>

                </div>

            </div>

        </div>


        <!-- تنظیمات ثبت نام -->

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">

                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">

                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                    </svg>

                    تنظیمات ثبت نام

                </h2>

            </div>

            <div class="p-6 space-y-5">

                <!-- عنوان -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label for="signUpTitle" class="text-sm font-medium text-gray-700 md:pt-2.5">
                        عنوان اصلی
                    </label>

                    <div class="md:col-span-2">

                        <input
                            type="text"
                            id="signUpTitle"
                            name="setting[signUpTitle]"
                            placeholder="به سایت ما خوش آمدید"
                            value="{{ $signUpTitle ? $signUpTitle->meta_value : '' }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                    </div>

                </div>

                <!-- زیرعنوان -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label for="SignUpSubTitle" class="text-sm font-medium text-gray-700 md:pt-2.5">
                        زیرعنوان
                    </label>

                    <div class="md:col-span-2">

                        <textarea
                            id="SignUpSubTitle"
                            rows="3"
                            name="setting[SignUpSubTitle]"
                            placeholder="توضیح کوتاهی درباره کسب‌وکار شما..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">{{ $SignUpSubTitle ? $SignUpSubTitle->meta_value : '' }}</textarea>

                    </div>

                </div>

                <!-- تصویر ثبت نام -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label for="signUpImage" class="text-sm font-medium text-gray-700 md:pt-2.5">
                        تصویر ثبت نام
                    </label>

                    <div class="md:col-span-2">

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">

                            <img
                                id="signUpImagePreview"
                                data-original="{{ $signUpImage ? asset('storage/'.($signUpImage->meta_value ?? 'default.png')) : asset('storage/default.png') }}"
                                src="{{ $signUpImage ? asset('storage/'.($signUpImage->meta_value ?? 'default.png')) : asset('storage/default.png') }}"
                                alt="تصویر ثبت نام"
                                class="w-full h-40 object-cover rounded-lg mb-3">

                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>

                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">

                                انتخاب تصویر

                                <input
                                    type="file"
                                    id="signUpImage"
                                    class="hidden"
                                    name="setting[signUpImage]"
                                    accept="image/jpeg,image/png,image/webp"
                                    onchange="previewAuthImage(event, 'signUpImagePreview')">

                            </label>

                            <p class="text-xs text-gray-500 mt-2">
                                JPG، PNG و WEBP - حداکثر ۲ مگابایت
                            </p>

                        </div>

                    </div>

                </div>

                <!-- شماره تماس -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label for="SignUpPhoneNumber" class="text-sm font-medium text-gray-700">
                        شماره تماس صفحه
                    </label>

                    <div class="md:col-span-2">

                        <input
                            type="text"
                            id="SignUpPhoneNumber"
                            value="{{ $SignUpPhoneNumber ? $SignUpPhoneNumber->meta_value : '' }}"
                            name="setting[SignUpPhoneNumber]"
                            placeholder="09123456789"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label for="rulesAndRegulations" class="text-sm font-medium text-gray-700">
                       قوانین و مقررات سایت
                    </label>

                    <div class="md:col-span-2">
                        <textarea name="setting[rulesAndRegulations]" id="rulesAndRegulations" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                            {{ $rulesAndRegulations ? $rulesAndRegulations->meta_value : '' }}
                        </textarea>
                    </div>

                </div>

            </div>

        </div>


        <!-- دکمه های عملیات -->

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4">

            <button
                type="reset"
                class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition">

                بازنشانی

            </button>

            <button
                type="submit"
                id="submitAuthSettings"
                class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 shadow-sm hover:shadow transition flex items-center justify-center gap-2">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 13l4 4L19 7" />
                </svg>

                ذخیره تغییرات

            </button>

        </div>

    </form>

</div>


<script>

    document.addEventListener('DOMContentLoaded', function () {

        // ======================================
        // تنظیمات عمومی تصاویر
        // ======================================

        const MAX_IMAGE_SIZE = 2 * 1024 * 1024;

        const ALLOWED_IMAGE_TYPES = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];


        // ======================================
        // پیش نمایش تصاویر
        // ======================================

        window.previewAuthImage = function (event, previewId) {

            const input = event.target;

            const file = input.files && input.files[0];

            if (!file) return;

            const preview = document.getElementById(previewId);

            if (!preview) {

                console.error('Image preview not found:', previewId);

                input.value = '';

                return;

            }

            // بررسی فرمت

            if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {

                alert('فرمت تصویر معتبر نیست. فقط JPG، PNG و WEBP مجاز هستند.');

                input.value = '';

                return;

            }

            // بررسی حجم

            if (file.size > MAX_IMAGE_SIZE) {

                alert('حجم تصویر نباید بیشتر از ۲ مگابایت باشد.');

                input.value = '';

                return;

            }

            const reader = new FileReader();

            reader.onload = function (e) {

                preview.src = e.target.result;

                preview.classList.remove('hidden');

            };

            reader.onerror = function () {

                alert('خطا در خواندن تصویر. لطفاً مجدداً تلاش کنید.');

                input.value = '';

            };

            reader.readAsDataURL(file);

        };


        // ======================================
        // مدیریت بازنشانی فرم
        // ======================================

        const form = document.getElementById('authSettingsForm');

        if (form) {

            form.addEventListener('reset', function () {

                setTimeout(function () {

                    const previews = [
                        'loginImagePreview',
                        'signUpImagePreview'
                    ];

                    previews.forEach(function (id) {

                        const image = document.getElementById(id);

                        if (image && image.dataset.original) {

                            image.src = image.dataset.original;

                        }

                    });

                }, 0);

            });


            // ======================================
            // اعتبارسنجی تصاویر قبل از ارسال
            // ======================================

            form.addEventListener('submit', function (event) {

                const fileInputs = form.querySelectorAll(
                    'input[type="file"]'
                );

                let hasError = false;

                fileInputs.forEach(function (input) {

                    const file = input.files && input.files[0];

                    if (!file) return;

                    if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {

                        alert('فرمت یکی از تصاویر انتخاب شده معتبر نیست.');

                        input.value = '';

                        hasError = true;

                    } else if (file.size > MAX_IMAGE_SIZE) {

                        alert('حجم یکی از تصاویر بیشتر از ۲ مگابایت است.');

                        input.value = '';

                        hasError = true;

                    }

                });

                if (hasError) {

                    event.preventDefault();

                    return;

                }

            });

        }

        const successMessage = document.getElementById('successMessage')
        let timeout

        if (successMessage && !successMessage.classList.contains('invisible')) {
            setTimeout(() => {
                successMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }

    });

</script>

@endsection
