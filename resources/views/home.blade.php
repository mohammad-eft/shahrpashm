
@extends('app.document')

@section('title', 'فروشگاه شهرپشم')

@section('content')

@session('clearStorage')
    <script>
        localStorage.clear();
    </script>
@endsession

<div class="fixed z-9999 top-30 lg:left-10 lg:translate-x-0 left-1/2 translate-x-1/2 px-3 py-1.5 rounded-md text-(--primary-text-color) bg-white border-1 border-(--border-color) transition-all duration-300 @if(!session('clearStorage')) invisible opacity-0 @endif" id="setOrderMessage">
    محصول با موفقیت ثبت شد
</div>

<div class="fixed z-9999 top-30 lg:left-10 lg:translate-x-0 left-1/2 -translate-x-1/2 px-3 py-1.5 rounded-md text-(--primary-text-color) bg-white border-1 border-(--border-color) transition-all duration-300 @if(!session('success')) invisible opacity-0 @endif" id="passwordUpdate">
    {{ session('success') }}
</div>


<main class="w-full overflow-x-clip text-[#263C32]">

<section class="relative isolate h-[calc(100svh-80px)] min-h-[550px] lg:min-h-0  bg-[#eae2d5]">

            <!-- Background Image -->
            <div class="absolute inset-0 -z-20">
                <img
                    src="{{ asset('storage/'.$setting['heroBanner']) }}"
                    alt="محصولات پشمی شهر پشم"
                    class="h-full w-full bg-contain bg-no-repeat bg-bottom hidden md:flex"
                >
            </div>
            <div class="absolute inset-0 -z-20">
                <img
                    src="{{ asset('storage/settings/hero_mobile.png') }}"
                    alt="محصولات پشمی شهر پشم"
                    class="h-full w-full object-cover object-bottom md:hidden"
                >
            </div>

            <!-- Gradient Overlay -->
            <div class="absolute inset-0 -z-10 bg-gradient-to-l from-[#f8f1e7] via-[#f8f1e7]/50 via-5% to-transparent"></div>

            <!-- Decorative Elements -->
            <div class="absolute -right-24 -top-24 -z-10 h-80 w-80 rounded-full bg-[#d7b993]/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 -z-10 h-80 w-80 rounded-full bg-[#d8c5a9]/30 blur-3xl"></div>

            <!-- Content -->
            <div class="grid min-h-[650px] max-w-[1600px] grid-cols-1 justify-items-center lg:justify-items-start items-center px-6 py-20 lg:min-h-[730px] lg:grid-cols-2 lg:px-16">


                <!-- Text Content -->
                <div class="relative z-10 max-w-[620px] text-center col-span-1 lg:text-right">

                    <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-[#1b4035]/15 bg-white/60 px-5 py-2 text-lg  text-[#1b4035] backdrop-blur-md">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-[#b98a5b]"></span>
                        تجربه‌ای متفاوت از لطافت و آرامش
                    </div>
                    @php
                        $titleParts = explode('|', $setting['heroTitle']);
                        $subTitleParts = explode('|', $setting['heroSubtitle']);
                    @endphp
                    <h1 class="text-5xl font-black leading-[1.5] tracking-tight text-[#1b4035] sm:text-6xl lg:text-[76px] lg:leading-[1.45]">
                        @foreach($titleParts as $part)
                            <span>{{ trim($part) }}</span>
                        @endforeach 
                    </h1>

                    <div class="mx-auto my-2 h-1 w-28 rounded-full bg-[#c99d72] lg:mx-0"></div>

                    <p class="bg-[#b8cdbb]/30 rounded-md p-1 mx-auto max-w-lg text-base leading-9 text-[#53665d] sm:text-lg lg:mx-0">
                        @foreach($subTitleParts as $part)
                            <span>{{ trim($part) }}</span>
                        @endforeach
                    </p>



                    <!-- Features -->
                    <!-- <div class="mt-14 flex flex-wrap items-center justify-center gap-7 border-t border-[#1b4035]/10 pt-7 lg:justify-start lg:gap-8">

                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white/70">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.6-5.1A11.5 11.5 0 0112 2.5a11.5 11.5 0 01-8.6 2.4c-.5 2.5-.8 5.3-.3 7.9.8 4.4 4 7.5 8.9 9.2 4.9-1.7 8.1-4.8 8.9-9.2.5-2.6.2-5.4-.3-7.9z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold">ضمانت کیفیت</p>
                                <p class="mt-1 text-xs text-gray-500">تضمین اصالت کالا</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white/70">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h13v11H3zM16 11h3l3 4v3h-6z"/>
                                    <circle cx="7.5" cy="19" r="2"/>
                                    <circle cx="18.5" cy="19" r="2"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold">ارسال سریع</p>
                                <p class="mt-1 text-xs text-gray-500">ارسال به سراسر کشور</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white/70">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 12a8 8 0 0116 0v4a2 2 0 01-2 2h-2v-6h4M4 12v6h4v-6H4z"/>
                                    <path stroke-linecap="round" d="M12 22h2"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold">پشتیبانی حرفه‌ای</p>
                                <p class="mt-1 text-xs text-gray-500">همراه شما در خرید</p>
                            </div>
                        </div>

                    </div> -->


                </div>
            </div>

            <!-- Slider Controls -->
            <div class="absolute bottom-8 left-8 hidden items-center gap-3 lg:flex">
                    <!-- Buttons -->
                    <div class="mt-9 flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                        <a href="{{ $setting['heroPrimaryButtonLink'] }}"
                           class="group flex items-center gap-4 rounded-xl bg-[#1b4035] px-8 py-4 text-sm font-bold text-white shadow-xl shadow-[#1b4035]/20 transition-all duration-300 hover:-translate-y-1 hover:bg-[#285747] hover:shadow-2xl">
                                {{ $setting['heroPrimaryButton'] }}

                            <svg class="h-5 w-5 transition-transform duration-300 group-hover:-translate-x-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/>
                            </svg>
                        </a>
                        <!--<a href="{{ $setting['heroSecondaryButtonLink'] }}"-->
                        <!--   class="rounded-xl border border-[#1b4035]/25 bg-white/50 px-7 py-4 text-sm font-semibold text-[#1b4035] backdrop-blur-md transition-all duration-300 hover:bg-white">-->
                        <!--    {{ $setting['heroSecondaryButton'] }}-->
                        <!--</a>-->
                    </div>
            </div>

</section>



    {{-- CATEGORIES --}}
    <section id="category" class="py-7 sm:py-9 lg:py-10">

        <div class="w-[92%] max-w-[1440px] mx-auto">

            <div class="flex items-center gap-3 mb-5 sm:mb-6">
                <span class="w-8 sm:w-11 h-1 rounded-full bg-[#C6A77D]"></span>
                <h2 class="sm:text-xl lg:text-2xl font-black text-[#1E3F34]">
                    دسته‌بندی محصولات
                </h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-5">

                @foreach ($categories as $cat)
                    @if ($cat->title != "بدون دسته بندی")

                        <a href="{{ route('category.relatedProducts', $cat->id) }}"
                           class="group flex h-[155px] sm:h-[175px] flex-col overflow-hidden rounded-2xl border border-[#E8E4DA] bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-[#1E3F34]/10">

                            <div class="relative min-h-0 flex-1 overflow-hidden bg-[#F5F0E6]">
                                <img
                                    src="{{ asset('storage/'.$cat->image) }}"
                                    alt="{{ $cat->title }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            </div>

                            <div class="flex h-11 shrink-0 items-center justify-between gap-2 bg-[#F8F6F0] px-3 sm:px-4">
                                <h3 class="truncate text-xs sm:text-sm font-bold text-[#1E3F34]">
                                    {{ $cat->title }}
                                </h3>
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1E3F34] text-white transition group-hover:-translate-x-1">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                                    </svg>
                                </span>
                            </div>
                        </a>

                    @endif
                @endforeach

            </div>
        </div>
    </section>


    {{-- SERVICES --}}
    <section id="خدمات" class="py-2 sm:py-4">

        <div class="w-[92%] max-w-[1440px] mx-auto overflow-hidden rounded-2xl border border-[#E7E2D8] bg-[#F8F6F0] px-3 py-5 sm:px-6 sm:py-6">

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5">

                @for($i = 1; $i <= 4; $i++)

                    <div class="flex items-center justify-center gap-3 sm:gap-4 min-w-0 p-2 sm:p-3">

                        <div class="flex h-11 w-11 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-white p-2.5 shadow-sm">
                            <img
                                src="{{ asset('storage/'.$setting['serviceImage'.$i]) }}"
                                alt=""
                                loading="lazy"
                                class="w-full h-full object-contain"
                            >
                        </div>

                        <div class="min-w-0">
                            <h3 class="text-xs sm:text-sm font-bold text-[#1E3F34] leading-6">
                                {{ $setting['serviceTitle'.$i] }}
                            </h3>

                            <p class="mt-1 text-[10px] sm:text-xs leading-6 text-[#7C887F]">
                                {{ $setting['serviceSubTitle'.$i] }}
                            </p>
                        </div>

                    </div>

                @endfor

            </div>
        </div>
    </section>


    {{-- POPULAR PRODUCTS --}}
    <section id="محبوب ترین محصولات" class="py-8 sm:py-10 lg:py-12">

        <div class="w-[92%] max-w-[1440px] mx-auto">

            <div class="flex items-center justify-between gap-3 mb-5 sm:mb-6">
                <div class="flex items-center gap-3">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#C6A77D]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#1E3F34]">
                        محبوب‌ترین محصولات
                    </h2>
                </div>

                <a href="{{ route('product.index') }}"
                class="shrink-0 text-xs sm:text-sm font-bold text-[#1E3F34] hover:text-[#9B7A50] transition">
                    مشاهده همه ←
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-5">

                @foreach ($newProducts as $product)

                    <div class="products group flex h-full min-w-0 flex-col overflow-hidden rounded-xl sm:rounded-2xl border border-[#1E3F34]/10 bg-white transition duration-300 hover:-translate-y-1.5 hover:border-[#C6A77D]/60 hover:shadow-xl hover:shadow-[#1E3F34]/10"
                        data-product-id="{{ $product->id }}">

                        <a href="{{ route('product.show', [$product->id]) }}"
                        class="relative block h-[145px] sm:h-[175px] lg:h-[190px] shrink-0 overflow-hidden bg-[#F5F0E6]">

                            <img
                                src="{{ asset('storage/'.$product->image) }}"
                                alt="{{ $product->title }}"
                                loading="lazy"
                                class="w-full h-full object-contain transition duration-500 group-hover:scale-105"
                            >
                        </a>

                        <div class="flex flex-1 flex-col gap-3 p-3 sm:p-4">

                            {{-- عنوان محصول --}}
                            <a href="{{ route('product.show', [$product->id]) }}"
                            class="h-14 shrink-0 overflow-hidden line-clamp-2 text-xs sm:text-sm font-bold leading-7 text-[#1E3F34] transition hover:text-[#9B7A50]">

                                {{ $product->title }}

                            </a>

                            {{-- قیمت --}}
                            <div class="flex min-h-12 flex-wrap items-center gap-2">

                                @if($product->secondary_price)

                                    <strong class="in-fa text-xs sm:text-sm font-black text-[#1E3F34]">
                                        {{ number_format($product->secondary_price) }}
                                        تومان
                                    </strong>

                                    <del class="in-fa text-[10px] sm:text-xs text-gray-400">
                                        {{ number_format($product->primary_price) }}
                                        تومان
                                    </del>

                                @else

                                    <strong class="in-fa text-xs sm:text-sm font-black text-[#1E3F34]">
                                        {{ number_format($product->primary_price) }}
                                        تومان
                                    </strong>

                                @endif

                            </div>

                            {{-- دکمه سبد خرید --}}
                            <div class="addToCartBtns mt-auto h-11 shrink-0"
                                data-product-id="{{ $product->id }}">

                                @if ($product->count > 0)

                                    <button onclick="addToCart(this)"
                                            class="w-full h-full bg-(--light-green-btn) flex gap-2 justify-center items-center rounded-xl cursor-pointer transition-all duration-300 hover:bg-(--green-btn) group">

                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 576 512"
                                                class="lg:size-4 size-3 fill-(--primary-text-color) transition-all duration-300 group-hover:fill-white">

                                                <path d="M16 0H0V32H16 67.2l77.2 339.5 2.8 12.5H160 496h16V352H496 172.8l-14.5-64H496L566 64l10-32H542.5 100L95.6 12.5 92.8 0H80 16zm91.3 64H532.5l-60 192H151L107.3 64zM184 432a24 24 0 1 1 0 48 24 24 0 0 1 0-48zm0 80a56 56 0 1 0 0-112 56 56 0 0 0 0 112zm248-56a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm80 0a56 56 0 1 0 -112 0 56 56 0 0 0 112 0z">
                                                </path>

                                            </svg>
                                        </div>

                                        <span class="lg:text-sm text-[10px] text-(--primary-text-color) font-bold transition-all duration-300 group-hover:text-white">
                                            افزودن به سبد خرید
                                        </span>

                                    </button>

                                @else

                                    <button
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-red-50 px-2 text-xs font-bold text-red-600 cursor-not-allowed"
                                        disabled>
                                        عدم موجودی
                                    </button>

                                @endif

                            </div>

                        </div>
                    </div>

                @endforeach

            </div>
        </div>
    </section>




{{-- ABOUT BANNER --}}
<section id="about" class="pb-8 sm:pb-10">

    <div class="relative mx-auto min-h-[150px] sm:min-h-[165px] w-[92%] max-w-[1440px] overflow-hidden rounded-2xl bg-[#F3EEE4]">

        <img
            src="{{ asset('storage/'.$setting['secondBanner']) }}"
            alt="درباره شهرپشم"
            loading="lazy"
            class="absolute inset-0 h-full w-full object-cover object-left"
        >

        {{-- گرادینت برای خوانایی متن --}}
        <div class="absolute inset-0 bg-gradient-to-l from-[#F3EEE4] via-[#F3EEE4]/95 to-transparent"></div>

        {{-- متن در سمت راست بنر --}}
        <div class="absolute right-0 top-0 z-10 flex h-full w-[52%] flex-col items-start justify-center gap-2 px-4 sm:px-8 text-right">

            <span class="text-xs font-bold text-[#8B795D]">
                درباره شهرپشم
            </span>

            <h2 class="text-lg sm:text-2xl font-black leading-relaxed text-[#1E3F34]">
                {{ $setting['secondBannerTitle'] }}
            </h2>

            <p class="line-clamp-2 text-[10px] sm:text-xs leading-6 text-[#4F6055]">
                {{ $setting['secondBannerSubtitle'] }}
            </p>

            <a href="{{ route('aboutUs.list') }}"
               class="mt-1 inline-flex items-center gap-2 rounded-lg bg-[#1E3F34] px-4 py-2 text-[10px] sm:text-xs font-bold text-white transition hover:bg-[#142E26]">

                {{ $setting['secondBannerButton'] }}

                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>

            </a>
        </div>

    </div>
</section>



</main>
<script>
    let setOrderMessage = document.getElementById('setOrderMessage')
    if(!setOrderMessage.classList.contains('invisible')){
        setTimeout(()=>{
            setOrderMessage.classList.add('invisible', 'opacity-0')
        }, 3000)
    }
    let passwordUpdate = document.getElementById('passwordUpdate')
    if(!passwordUpdate.classList.contains('invisible')){
        setTimeout(()=>{
            passwordUpdate.classList.add('invisible', 'opacity-0')
        }, 3000)
    }
</script>
@endsection
