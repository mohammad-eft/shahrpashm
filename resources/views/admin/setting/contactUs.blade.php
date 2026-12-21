
@extends('admin.app.dashboard')

@section('title', 'شهرپشم | تنظیمات ارتباط با ما')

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
            تنظیمات ارتباط با ما
        </h1>
        <p class="text-gray-500 mt-2 text-sm md:text-base">
            اطلاعات ورود و بخش ارتباط با ما سایت خود را در اینجا تنظیم کنید.
        </p>
    </div>

    <form
        id="authSettingsForm"
        class="space-y-6"
        action="{{ route('setting.storeContactUsSetting') }}"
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

                    <label for="contactUsTitle" class="text-sm font-medium text-gray-700 md:pt-2.5">
                        عنوان اصلی
                    </label>

                    <div class="md:col-span-2">

                        <input
                            type="text"
                            id="contactUsTitle"
                            name="setting[contactUsTitle]"
                            placeholder="به سایت ما خوش آمدید"
                            value="{{ $contactUsTitle ? $contactUsTitle->meta_value : '' }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                    </div>

                </div>

                <!-- زیرعنوان -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label for="contactUsSubTitle" class="text-sm font-medium text-gray-700 md:pt-2.5">
                        زیرعنوان
                    </label>

                    <div class="md:col-span-2">

                        <textarea
                            id="contactUsSubTitle"
                            rows="3"
                            name="setting[contactUsSubTitle]"
                            placeholder="توضیح کوتاهی درباره کسب‌وکار شما..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $contactUsSubTitle ? $contactUsSubTitle->meta_value : '' }}</textarea>

                    </div>

                </div>

                <!-- شماره تماس -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label for="contactUsPhoneNumber" class="text-sm font-medium text-gray-700">
                        شماره تماس صفحه
                    </label>

                    <div class="md:col-span-2">

                        <input
                            type="text"
                            id="contactUsPhoneNumber"
                            value="{{ $contactUsPhoneNumber ? $contactUsPhoneNumber->meta_value : '' }}"
                            name="setting[contactUsPhoneNumber]"
                            placeholder="09123456789"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                    </div>

                </div>

                <!-- ایمیل -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label for="contactUsEmail" class="text-sm font-medium text-gray-700">
                        ایمیل صفحه
                    </label>

                    <div class="md:col-span-2">

                        <input
                            type="email"
                            id="contactUsEmail"
                            value="{{ $contactUsEmail ? $contactUsEmail->meta_value : '' }}"
                            name="setting[contactUsEmail]"
                            placeholder="example@gmail.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                    </div>

                </div>

            </div>

        </div>



        <!-- دکمه های عملیات -->

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4">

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
        const successMessage = document.getElementById('successMessage')
    let timeout

    if (successMessage && !successMessage.classList.contains('invisible')) {
        setTimeout(() => {
            successMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
        }, 3000)
    }
</script>


@endsection
