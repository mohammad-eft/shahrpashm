
@extends('admin.app.dashboard')

@section('title')
    شهرپشم | تنظیمات هزینه ارسال
@endsection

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

<div class="w-full min-h-screen bg-[#f8fafc] p-3 sm:p-5 lg:p-7" dir="rtl">

    <div class="max-w-5xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <div class="flex items-center gap-2 text-sm text-slate-400 mb-2">
                    <span>مدیریت هزینه ارسال</span>
                    <i class="fa-solid fa-angle-left text-[10px]"></i>
                    <span class="text-slate-600">وزن و قیمت</span>
                </div>

                <h1 class="text-xl sm:text-2xl font-black text-slate-800">
                   تنظیمات هزینه ارسال
                </h1>

              
            </div>

            <a href="{{ url()->previous() }}"
                class="flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-bold hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-right"></i>
                بازگشت
            </a>

        </div>


        {{-- Main Form --}}
        <form action="{{ route('setting.storeInitialPrice') }}" method="POST" class="space-y-5">
            @csrf


            {{-- Weight & Price --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-7 shadow-sm">

                


                <div class="hidden sm:grid grid-cols-12 gap-4 px-3 mb-3 text-xs font-bold text-slate-400">
                    <div class="col-span-4">قیمت پایه</div>
                    <div class="col-span-6">قیمت اضافه به ازای هر کیلو</div>
                  
                </div>


                <div id="weightRows" class="space-y-3">

                    {{-- First Row --}}
                    <div class="weight-row grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4 items-center p-4 sm:p-3 bg-slate-50 border border-slate-100 rounded-xl">

                        <div class="sm:col-span-4">
                            <label class="sm:hidden block text-xs font-bold text-slate-500 mb-2">قیمت پایه</label>

                            <div class="relative">
                                <input type="number" name="setting[initialPrice]"
                                    min="0" required placeholder="150,000" value="{{ $initialPrice ? $initialPrice->meta_value : '' }}"
                                    class="w-full in-fa bg-white border border-slate-200 rounded-xl px-4 py-3 pl-16 text-sm outline-none focus:border-emerald-500 transition">

                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-bold">
                                   تومن
                                </span>
                            </div>
                        </div>


                        <div class="sm:col-span-6">
                            <label class="sm:hidden block text-xs font-bold text-slate-500 mb-2">قیمت (تومان)</label>

                            <div class="relative">
                                <input type="number" name="setting[pricePerWeight]"
                                    min="0" required placeholder="مثلاً 50,000" value="{{ $pricePerWeight ? $pricePerWeight->meta_value : '' }}"
                                    class="w-full in-fa bg-white border border-slate-200 rounded-xl px-4 py-3 pl-20 text-sm outline-none focus:border-emerald-500 transition">

                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-bold">
                                    تومان
                                </span>
                            </div>
                        </div>

                    </div>

                </div>


                {{-- Helper --}}
                <div class="flex items-start gap-2 mt-5 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                    <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
                    <p class="text-xs text-blue-700 leading-7">
                        وزن هر گزینه را بر حسب کیلوگرم وارد کنید. قیمت نیز به تومان ثبت می‌شود.
                        برای تعریف وزن‌های بیشتر از دکمه افزودن وزن استفاده کنید.
                    </p>
                </div>

            </div>


            {{-- Submit --}}
            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-4 bg-white border border-slate-200 rounded-2xl p-4 sm:px-6">

                <p class="text-xs text-slate-400">
                    <i class="fa-solid fa-shield-halved ml-1"></i>
                    قبل از ثبت، اطلاعات وزن و قیمت را بررسی کنید.
                </p>

                <button type="submit"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-black transition shadow-lg shadow-emerald-600/20">
                    <i class="fa-solid fa-check"></i>
                    ثبت وزن و قیمت
                </button>

            </div>

        </form>

    </div>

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
