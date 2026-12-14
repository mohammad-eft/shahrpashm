
@extends('app.document')
@section('title', 'ایجاد ارتباط با ما')

@section('content')
<div dir="rtl" class="min-h-screen bg-gradient-to-b from-[#EDF5F0] via-[#F7FAF8] to-white py-8 lg:py-14">

    <div class="max-w-6xl w-11/12 mx-auto">


        {{-- Ticket List --}}
        @if (Auth::check() && (Auth::user()->contactUs && count(Auth::user()->contactUs)))
            <div class="mb-5 flex justify-start">
                <a href="{{ route('contactUs.myMessage') }}"
                    class="flex items-center gap-2 bg-white text-[#24533F] border border-[#DCE9DF] hover:bg-[#E7F1E9] rounded-xl px-5 py-3 text-sm font-medium shadow-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                    تیکت‌های من
                </a>
            </div>
        @endif

        {{-- Main Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

            {{-- RIGHT: Ticket Form --}}
            <div class="lg:col-span-3 order-1">

                <form action="{{ route('contactUs.store') }}" method="post">
                    @csrf

                    <div class="bg-white rounded-3xl border border-[#E4EDE7] shadow-[0_12px_40px_rgba(30,63,52,0.07)] overflow-hidden">

                        <div class="px-6 lg:px-9 py-6 border-b border-gray-100 flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-[#E9F3EB] flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#286044]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M8 7h8M8 11h8M8 15h4m-9 6V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H3z"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="font-bold text-gray-800">
                                    ارسال تیکت
                                </h2>
                                <p class="text-xs text-gray-400 mt-1">
                                    پیام خود را برای تیم پشتیبانی ارسال کنید.
                                </p>
                            </div>
                        </div>

                        <div class="p-6 lg:p-8">

                            <div class="space-y-5">

                                {{-- Phone --}}
                                <div>
                                    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#79A989]"></span>
                                        شماره تماس
                                    </label>

                                    <div class="relative">
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[#6AA28D]">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                    d="M3 5a2 2 0 0 1 2-2h3l2 5-2 1.5a16 16 0 0 0 6.5 6.5L16 14l5 2v3a2 2 0 0 1-2 2A18 18 0 0 1 3 5z"/>
                                            </svg>
                                        </span>

                                        <input type="tel" name="phoneNumber"
                                            placeholder="09123456789"
                                            title="شماره تماس" required dir="ltr"
                                            class="w-full bg-[#F4F8F5] border border-[#E2ECE4] rounded-xl pr-12 pl-4 py-4 text-sm text-gray-700 outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-4 focus:ring-[#6AA28D]/10 placeholder:text-gray-400">
                                    </div>
                                </div>

                                {{-- Title --}}
                                <div>
                                    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#79A989]"></span>
                                        عنوان درخواست
                                    </label>

                                    <div class="relative">
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[#6AA28D]">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                            </svg>
                                        </span>

                                        <input type="text" name="title"
                                            placeholder="موضوع تیکت را وارد کنید"
                                            required
                                            class="w-full bg-[#F4F8F5] border border-[#E2ECE4] rounded-xl pr-12 pl-4 py-4 text-sm text-gray-700 outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-4 focus:ring-[#6AA28D]/10 placeholder:text-gray-400">
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div>
                                    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#79A989]"></span>
                                        توضیحات درخواست
                                    </label>

                                    <div class="relative">
                                        <span class="absolute right-4 top-4 text-[#6AA28D]">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                    d="M8 10h8m-8 4h5m-9 6 1.5-4.5A8 8 0 1 1 12 20H4z"/>
                                            </svg>
                                        </span>

                                        <textarea name="description" rows="7"
                                            placeholder="پیام خود را با جزئیات اینجا بنویسید..."
                                            required
                                            class="w-full bg-[#F4F8F5] border border-[#E2ECE4] rounded-xl pr-12 pl-4 py-4 text-sm text-gray-700 outline-none transition resize-y focus:border-[#6AA28D] focus:bg-white focus:ring-4 focus:ring-[#6AA28D]/10 placeholder:text-gray-400"></textarea>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="px-6 lg:px-8 py-5 bg-gradient-to-l from-[#F0F6F1] to-[#F8FAF8] border-t border-[#E8F0E9] flex flex-col sm:flex-row items-center justify-between gap-4">

                            <p class="text-xs text-[#668273]">
                                همراه شما هستیم.
                            </p>

                            <button type="submit"
                                class="w-full sm:w-auto min-w-44 flex items-center justify-center gap-3 px-8 py-3.5 rounded-xl bg-gradient-to-l from-[#1E3F34] to-[#397453] text-white text-sm font-bold shadow-md shadow-[#1E3F34]/20 hover:shadow-lg hover:-translate-y-0.5 transition duration-300 cursor-pointer">

                                ثبت و ارسال تیکت

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 12h14m-7-7 7 7-7 7"/>
                                </svg>
                            </button>

                        </div>

                    </div>
                </form>
            </div>

            {{-- LEFT: Contact Information --}}
            <div class="lg:col-span-2 order-2 space-y-5">

                {{-- Contact Card --}}
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#E4F0E7] to-[#F2F7F2] border border-[#DCEADF] p-6 lg:p-7">

                    <div class="absolute -left-10 -top-10 w-36 h-36 rounded-full bg-[#A7CBAE]/20"></div>

                    <div class="relative">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#286044]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 5a2 2 0 0 1 2-2h3l2 5-2 1.5a16 16 0 0 0 6.5 6.5L16 14l5 2v3a2 2 0 0 1-2 2A18 18 0 0 1 3 5z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-[#1E3F34]">راه‌های ارتباطی</h3>
                                <p class="text-xs text-[#779282] mt-1">از راه‌های زیر با ما در ارتباط باش</p>
                            </div>
                        </div>

                        <div class="space-y-3">

                            {{-- Phone --}}
                            <div class="flex items-center gap-3 bg-white/80 rounded-2xl p-4 border border-white">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-[#EAF3EB] flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#397453]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 5a2 2 0 0 1 2-2h3l2 5-2 1.5a16 16 0 0 0 6.5 6.5L16 14l5 2v3a2 2 0 0 1-2 2A18 18 0 0 1 3 5z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs text-gray-400 mb-1">شماره تماس</p>
                                    <p class="text-sm font-semibold text-[#254B38]" dir="ltr">09038649953</p>
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="flex items-center gap-3 bg-white/80 rounded-2xl p-4 border border-white">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-[#EAF3EB] flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#397453]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 7l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs text-gray-400 mb-1">ایمیل</p>
                                    <p class="text-sm font-semibold text-[#254B38] break-all">shahrpashm@gmail.com</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Working Hours --}}
                <!-- <div class="bg-white rounded-3xl border border-[#E4EDE7] shadow-sm p-6 lg:p-7">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-xl bg-[#FFF3DE] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#C18A39]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 7v5l3 2"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-800">ساعت پاسخگویی</h3>
                            <p class="text-xs text-gray-400 mt-1">زمان فعالیت تیم پشتیبانی</p>
                        </div>
                    </div>

                    <div class="bg-[#F6F8F5] rounded-2xl p-4 space-y-4">

                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm text-gray-600">شنبه تا پنجشنبه</span>
                            <span class="text-sm font-bold text-[#1E3F34]" dir="ltr">09:00 - 18:00</span>
                        </div>

                        <div class="border-t border-dashed border-gray-200"></div>

                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm text-gray-600">جمعه</span>
                            <span class="text-sm font-semibold text-[#B77943]">تعطیل</span>
                        </div>

                    </div>

                    <div class="mt-4 flex items-start gap-2 text-xs text-[#71877A] leading-6">
                        <svg class="w-4 h-4 shrink-0 mt-1 text-[#6AA28D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 11v5m0-8h.01"/>
                        </svg>
                        خارج از ساعات کاری هم می‌تونی تیکت ثبت کنی؛ در اولین فرصت بررسی می‌شه.
                    </div>

                </div> -->

                {{-- Bottom Note --}}
                <!-- <div class="rounded-2xl bg-[#1E3F34] p-5 flex items-center gap-3">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-white/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#C5E5A8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 18h.01M8 10a4 4 0 1 1 7.5 2c-1.5 1-2.5 1.5-2.5 3"/>
                            <circle cx="12" cy="12" r="10"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">نیاز به راهنمایی داری؟</p>
                        <p class="text-xs text-[#C8DCCF] mt-1">ما برای پاسخ‌گویی به سوالاتت کنار تو هستیم.</p>
                    </div>
                </div> -->

            </div>

        </div>
    </div>
</div>
@endsection
