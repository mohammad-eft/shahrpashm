@extends('admin.app.dashboard')

@section('title','ایجاد نقش')
@section('content')

<div class="flex w-full justify-center px-4 py-6">
    <div class="vafadar-form-card mx-auto w-full overflow-hidden rounded-3xl border border-[#E9E2D9] bg-white text-[#344B43] shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)]">

        <!-- ===== هدر ===== -->
        <div class="vafadar-form-header border-b border-[#F0EAE2] bg-gradient-to-br from-[#F6F9F5] to-[#EDF3EF] px-7 py-5 max-[640px]:px-5 max-[640px]:py-4">
            <h1 class="flex items-center gap-2.5 text-lg font-bold text-[#344B43] max-[640px]:text-base">
                <span class="header-icon flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#4C6B62] to-[#3B554D] text-white shadow-[0_4px_12px_rgba(76,107,98,0.25)]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                ایجاد نقش جدید
            </h1>
            <p class="sub-text mr-[52px] mt-1 text-sm text-[#87978F]">نقش کاربری را با دسترسی‌های مشخص تعریف کنید</p>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{route('role.store')}}" method="post">
            @csrf

            <!-- ===== بخش اطلاعات نقش ===== -->
            <div class="vafadar-form-section px-7 py-5 max-[640px]:px-5 max-[640px]:py-4">
                <div class="vafadar-section-title mb-3.5 flex items-center gap-2">
                    <svg class="h-[18px] w-[18px] fill-[#4C6B62]" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                    <span class="text-xs font-semibold uppercase tracking-[0.5px] text-[#465F56]">اطلاعات نقش</span>
                    <div class="line h-[1.5px] flex-1 bg-[#E9E2D9]"></div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="vafadar-label mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]"> عنوان فارسی</label>
                        <input type="text" name="fa_title" placeholder="مثلاً مدیر_سیستم"
                            class="vafadar-input w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-4 py-[11px] text-sm text-[#465F56] outline-none transition-all duration-300 placeholder:text-[#A6ADA6] hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[640px]:px-3.5 max-[640px]:py-2.5 max-[640px]:text-[13px]">
                    </div>
                    <div>
                        <label class="vafadar-label mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]"> عنوان انگلیسی</label>
                        <input type="text" name="en_title" placeholder="مثلاً admin"
                            class="vafadar-input w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-4 py-[11px] text-sm text-[#465F56] outline-none transition-all duration-300 placeholder:text-[#A6ADA6] hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[640px]:px-3.5 max-[640px]:py-2.5 max-[640px]:text-[13px]">
                    </div>
                </div>
            </div>

            <!-- ===== بخش دسترسی‌ها ===== -->
            <div class="vafadar-form-section px-7 py-5 max-[640px]:px-5 max-[640px]:py-4">
                <div class="vafadar-section-title mb-3.5 flex items-center gap-2">
                    <svg class="h-[18px] w-[18px] fill-[#4C6B62]" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                    </svg>
                    <span class="text-xs font-semibold uppercase tracking-[0.5px] text-[#465F56]">دسترسی‌های نقش</span>
                    <div class="line h-[1.5px] flex-1 bg-[#E9E2D9]"></div>
                </div>

                <div class="vafadar-permisions-box max-h-40 overflow-y-auto rounded-xl border border-[#E9E2D9] bg-[#FBF6EF] px-1 py-2 transition-all duration-300 hover:border-[#95ADA2] [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-[#95ADA2] [&::-webkit-scrollbar-track]:bg-transparent">
                    @foreach($permisions as $permision)
                    <label class="vafadar-permision-item my-px flex cursor-pointer items-center justify-between rounded-lg px-3 py-2 transition-all duration-200 hover:translate-x-1 hover:bg-[#EDF3EF] max-[640px]:px-2.5 max-[640px]:py-1.5">
                        <span class="text-[13px] text-[#344B43] transition-all duration-200 max-[640px]:text-xs">{{$permision->fa_title}}</span>
                        <input type="checkbox" name="permisions[]" value="{{$permision->id}}"
                            class="vafadar-checkbox h-[17px] w-[17px] flex-shrink-0 cursor-pointer rounded accent-[#4C6B62] transition-all duration-200 hover:scale-110">
                    </label>
                    @endforeach
                </div>
                <p class="mt-2 pr-1 text-xs text-[#87978F]">* برای انتخاب چند دسترسی، گزینه‌های مورد نظر را علامت بزنید</p>
            </div>

            <!-- ===== دکمه ثبت ===== -->
            <div class="vafadar-form-section px-7 py-5 max-[640px]:px-5 max-[640px]:py-4">
                <button type="submit"
                    class="vafadar-btn flex w-full items-center justify-center gap-2 rounded-[11px] bg-[#4C6B62] px-6 py-[13px] text-[15px] font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#3B554D] hover:shadow-[0_12px_30px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-[0.97] max-[640px]:px-5 max-[640px]:py-3 max-[640px]:text-sm">
                    <span>ایجاد نقش</span>
                    <svg class="h-[18px] w-[18px] fill-white transition-transform duration-300 hover:translate-x-1" viewBox="0 0 24 24">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                    </svg>
                </button>
            </div>

        </form>

        <!-- ===== فوتر ===== -->
        <div class="vafadar-form-footer border-t border-[#F0EAE2] bg-[#f8f9fb] px-7 py-4 text-center max-[640px]:px-5 max-[640px]:py-3">
            <span class="text-[11px] text-[#87978F]">© ۱۴۰۳ · تمام حقوق محفوظ است</span>
        </div>

    </div>
</div>

@endsection