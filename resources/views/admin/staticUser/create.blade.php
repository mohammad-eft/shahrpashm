@extends('admin.app.dashboard')

@section('content')

<div class="flex w-full justify-center px-4 py-6">
    <div class="w-full max-w-[600px] overflow-hidden rounded-[20px] border border-[#E9E2D9] bg-white p-8 shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)] max-sm:p-5 max-[480px]:rounded-2xl max-[480px]:p-4">

        <!-- ===== هدر ===== -->
        <div class="mb-6 flex items-center gap-3.5 border-b-2 border-[#F0EAE2] pb-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[14px] bg-gradient-to-br from-[#4C6B62] to-[#3B554D] text-[22px] text-white shadow-[0_4px_12px_rgba(76,107,98,0.3)] max-[480px]:h-10 max-[480px]:w-10 max-[480px]:text-lg">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M4 7h16M4 12h16M4 17h10"/>
                    <rect x="2" y="3" width="20" height="18" rx="2"/>
                </svg>
            </div>
            <div>
                <h2 class="m-0 text-xl font-bold text-[#344B43] max-sm:text-lg max-[480px]:text-base">اطلاعات پشتیبانی</h2>
                <div class="mt-0.5 text-sm text-[#87978F]">اطلاعات جدید را وارد کنید</div>
            </div>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{route('staticUser.store')}}" method="post" enctype="multipart/form-data" class="flex flex-col gap-5">
            @csrf

            <!-- اسم -->
            <div class="flex flex-col gap-1.5">
                <label class="flex items-center gap-1.5 text-sm font-semibold text-[#465F56]">
                    <span>اسم</span>
                    <span class="text-[#C65D6D]">*</span>
                </label>
                <input required type="text" name="name"
                       class="w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-3.5 py-2.5 text-sm text-[#465F56] outline-none transition-all duration-300 placeholder:text-[#A6ADA6] focus:border-[#95ADA2] focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.12)]"
                       placeholder="اسم را وارد کنید">
            </div>

            <!-- پیام -->
            <div class="flex flex-col gap-1.5">
                <label class="flex items-center gap-1.5 text-sm font-semibold text-[#465F56]">
                    <span>پیام</span>
                </label>
                <input required type="text" name="message"
                       class="w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-3.5 py-2.5 text-sm text-[#465F56] outline-none transition-all duration-300 placeholder:text-[#A6ADA6] focus:border-[#95ADA2] focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.12)]"
                       placeholder="پیام را وارد کنید">
            </div>

            <button type="submit"
                    class="mt-2 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-[11px] bg-[#4C6B62] px-7 py-3 text-sm font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#3B554D] hover:shadow-[0_8px_18px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-[0.97] max-sm:px-5 max-sm:py-2.5 max-sm:text-[13px]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                ذخیره اطلاعات
            </button>
        </form>

    </div>
</div>

@endsection