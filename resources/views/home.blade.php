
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
                    src="hero_mobile.png"
                    alt="محصولات پشمی شهر پشم"
                    class="h-full w-full bg-contain bg-no-repeat bg-bottom flex md:hidden"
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

                    <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-[#1b4035]/15 bg-white/60 px-5 py-2 text-xs font-bold text-[#1b4035] backdrop-blur-md">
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

                    <p class="bg-[#b8cdbb]/30 rounded-md p-1 mx-auto max-w-lg text-base leading-9 text-[#343632] sm:text-lg lg:mx-0">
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
                        {{-- <a href="{{ $setting['heroSecondaryButtonLink'] }}"
                           class="rounded-xl border border-[#1b4035]/25 bg-white/50 px-7 py-4 text-sm font-semibold text-[#1b4035] backdrop-blur-md transition-all duration-300 hover:bg-white">
                            {{ $setting['heroSecondaryButton'] }}
                        </a> --}}
                    </div>
            </div>

</section>


  
{{-- ABOUT / WHY SHAHRPASHM --}}
<section id="about"
    class="relative isolate overflow-hidden py-12 sm:py-16 lg:py-20">

    {{-- Background --}}
    <div class="absolute inset-0 -z-20 bg-[#FBF8F1]">
        <img
            src="{{ asset('img/why-background.png') }}"
            alt=""
            class="w-full h-full object-cover object-center"
        >
    </div>

    {{-- Soft Overlay --}}
    <div class="absolute inset-0 -z-10 bg-[#FBF5EA]/20"></div>

    <div class="w-[92%] max-w-[1440px] mx-auto">

        {{-- Title --}}
        <div class="text-center mb-8 sm:mb-12">

            <div class="flex items-center justify-center gap-4 sm:gap-6">

                <span class="w-12 sm:w-28 h-px bg-[#B5A58C]"></span>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#174B35]">
                    چرا شهرپشم؟
                </h2>

                <span class="w-12 sm:w-28 h-px bg-[#B5A58C]"></span>

            </div>

            <p class="text-xs sm:text-sm lg:text-base text-[#554C3E] mt-3">
                انتخابی مطمئن برای زندگی سالم‌تر و آرام‌تر
            </p>

        </div>

        {{-- Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-7 lg:gap-12 items-center">

       
            {{-- Video --}}
            <div class="relative rounded-[28px] overflow-hidden shadow-xl">

                <video
                    controls
                    poster="{{ asset('img/about-video.jpg') }}"
                    class="w-full aspect-[16/10] object-cover"
                >
                    {{-- <source src="{{ asset('videos/about.mp4') }}" type="video/mp4"> --}}
                    <source src="#" type="video/mp4">
                </video>

                <!-- Play Button -->
                <button
                    type="button"
                    aria-label="پخش ویدئوی معرفی شهرپشم"
                    class="group absolute left-1/2 top-1/2
                        -translate-x-1/2 -translate-y-1/2
                        flex items-center justify-center
                        w-28 h-28 rounded-full
                        bg-white/30 backdrop-blur-md
                        border border-white/70
                        shadow-xl
                        transition-all duration-300
                        hover:scale-110 hover:bg-white/40"
                >
                    <span
                        class="flex items-center justify-center
                            w-20 h-20 rounded-full
                            bg-[#174F3B]
                            border border-white/50
                            shadow-lg
                            transition-all duration-300
                            group-hover:bg-[#20694E]"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="white"
                            class="w-9 h-9 ml-1"
                        >
                            <path d="M7 4.5a1 1 0 0 1 1.5-.86l12 7.5a1 1 0 0 1 0 1.72l-12 7.5A1 1 0 0 1 7 19.5v-15z"/>
                        </svg>
                    </span>
                </button>

                <span class="absolute top-5 right-5 bg-white/90 text-[#174F35] text-xs px-4 py-2 rounded-full pointer-events-none">
                    داستان ما
                </span>

            </div>

            {{-- Description --}}
            <div class="text-center lg:text-right py-4 sm:py-8">

                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#15523A] mb-4">
                    داستان شهرپشم
                </h3>

                <h4 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#174B35] mb-5">
                    {{ $setting['secondBannerTitle'] }}
                </h4>

                <p class="text-sm sm:text-base leading-8 sm:leading-9 text-[#51483E] max-w-xl mx-auto lg:mx-0 mb-7">
                    {{ $setting['secondBannerSubtitle'] }}
                </p>

                <div class="flex justify-center lg:justify-end mt-7">

                    <a href="{{ route('aboutUs.clientList') }}"
                        class="inline-flex items-center gap-3 bg-[#07563D] hover:bg-[#0B3F2F] text-white px-7 py-3 rounded-full text-sm font-bold transition shadow-md">

                        بیشتر بدانید
                        <span>←</span>

                    </a>

                </div>

            </div>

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
{{-- <section id="خدمات" class="py-2 sm:py-4">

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
</section> --}}


{{-- PRODUCTS --}}
<section id="products" class="py-12 lg:py-16 px-5">

    <div class="max-w-[1400px] mx-auto">

        {{-- Title --}}
        <div class="text-center mb-9">
            <div class="flex items-center justify-center gap-5">
                <span class="w-14 md:w-24 h-px bg-[#B5A58C]"></span>

                <h2 class="text-2xl md:text-3xl font-black">
                    محصولات محبوب
                </h2>

                <span class="w-14 md:w-24 h-px bg-[#B5A58C]"></span>
            </div>

            <p class="text-sm mt-3 text-[#625747]">
                انتخابی برتر از میان محصولات
            </p>
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 lg:gap-5">

            @foreach($newProducts as $product)

                <div class="products group flex flex-col h-full min-w-0 bg-[#FFFCF6] rounded-[22px] border border-[#E9DFCF] p-3 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300"
                     data-product-id="{{ $product->id }}">

                    {{-- Product Image --}}
                    <a href="{{ route('product.show', $product->id) }}">

                        <div class="overflow-hidden rounded-[15px] bg-[#F1EDE5]">

                            <img
                                src="{{ asset('storage/'.$product->image) }}"
                                alt="{{ $product->title }}"
                                loading="lazy"
                                class="w-full aspect-square object-cover group-hover:scale-105 transition duration-500"
                            >

                        </div>

                        {{-- Product Title --}}
                        <h3 class="font-bold text-sm mt-4 text-center line-clamp-1 text-[#1E3F34]">
                            {{ $product->title }}
                        </h3>

                    </a>

                    {{-- Rating --}}
                    <div class="flex justify-center items-center gap-2 mt-3 text-xs text-[#77705F]">
                        <span>⭐</span>
                        <span>۴.۸</span>
                        <span>|</span>
                        <span>نظرات مشتریان</span>
                    </div>

                    {{-- Price --}}
                    <div class="flex flex-wrap justify-center items-center gap-2 mt-4 min-h-8">

                        @if($product->secondary_price)

                            <span class="font-black text-[#14563C] text-sm">
                                {{ number_format($product->secondary_price) }}
                                <span class="text-xs">تومان</span>
                            </span>

                            <del class="text-xs text-gray-400">
                                {{ number_format($product->primary_price) }}
                            </del>

                        @else

                            <span class="font-black text-[#14563C] text-sm">
                                {{ number_format($product->primary_price) }}
                                <span class="text-xs">تومان</span>
                            </span>

                        @endif

                    </div>

                    {{-- Add To Cart --}}
                    <div class="addToCartBtns mt-auto h-11 shrink-0"
                         data-product-id="{{ $product->id }}">

                        @if($product->count > 0)

                            <button
                                onclick="addToCart(this)"
                                class="w-full h-full flex items-center justify-center gap-2 bg-[#07563D] hover:bg-[#0B3F2F] text-white text-xs rounded-xl transition cursor-pointer">

                                <span class="font-bold">افزودن به سبد خرید</span>

                                <svg class="w-4 h-4"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     viewBox="0 0 24 24">

                                    <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6"/>

                                </svg>

                            </button>

                        @else

                            <button
                                class="flex w-full h-full items-center justify-center rounded-full bg-red-50 text-xs font-bold text-red-600 cursor-not-allowed"
                                disabled>

                                عدم موجودی

                            </button>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>


    </div>

</section>




{{-- CUSTOMER REVIEWS --}}


<section id="reviews" dir="rtl"
    class="relative isolate overflow-hidden
           max-w-[1300px] mx-auto my-10
           px-5 sm:px-0 py-7 sm:py-9
           rounded-[30px] bg-[#F8F1E4]">

    {{-- Background --}}
   <div class="absolute inset-0 -z-10 pointer-events-none">

        {{-- Desktop Background --}}
        <img
            src="{{ asset('img/reviews-bg.png') }}"
            alt=""
            class="hidden sm:block w-full h-full object-cover object-center">

        {{-- Mobile Background --}}
        <img
            src="{{ asset('img/reviews-bg-mobile.png') }}"
            alt=""
            class="block sm:hidden w-full h-full object-cover object-center">

    </div>
    <div class="max-w-[1400px] mx-auto px-5 lg:px-8">

        {{-- Heading --}}
        <div class="text-center mb-6">

            <h2 class="text-xl sm:text-2xl font-black text-[#214633]">
                رضایت مشتریان ما
            </h2>

            <p class="mt-1 text-xs sm:text-sm text-[#626B55]">
                اعتماد شما، بزرگ‌ترین انگیزه ما برای بهتر شدن است.
            </p>

            {{-- <div class="flex items-center justify-center gap-2 mt-2 text-[#89966A]">
                <span class="w-10 h-px bg-[#B9B795]"></span>
                ❋
                <span class="w-10 h-px bg-[#B9B795]"></span>
            </div> --}}
        </div>

        {{-- Reviews --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            @foreach([
                [
                    'name' => 'مهدی رضایی',
                    'review' => 'کیفیت محصولات عالی بود و بسته‌بندی خیلی مرتب و تمیز بود.',
                    'image' => 'user.png'
                ],
                [
                    'name' => 'سارا احمدی',
                    'review' => 'محصولات بسیار باکیفیت و دقیقاً مطابق با عکس بودن. ممنون از شما.',
                    'image' => 'user.png'
                ],
                [
                    'name' => 'علی کریمی',
                    'review' => 'ارسال سریع و پشتیبانی عالی. تجربه خرید خیلی خوبی بود.',
                    'image' => 'user.png'
                ]
            ] as $review)

                <div class="relative bg-[#FFFCF5]/95 rounded-2xl
                    border border-white/80
                    p-7 md:p-10 min-h-[190px]
                    flex flex-col justify-center
                    shadow-[0_6px_20px_rgba(91,75,48,0.07)]
                    transition-all duration-300">

                    {{-- <span class="absolute top-3 right-5 text-3xl
                                 font-serif text-[#89966A]/60">”</span> --}}
                    {{-- Customer --}}
                    <div class="flex items-center justify-center gap-3
                                pt-3">

                        <img src="{{ asset('img/'.$review['image']) }}"
                             alt="{{ $review['name'] }}"
                             class="w-10 h-10 rounded-full object-cover
                                    border-2 border-[#E4E0C5]">

                        <div>
                            <h3 class="text-sm font-bold text-[#244632]">
                                {{ $review['name'] }}
                            </h3>

                            <p class="text-xs text-[#858274] mt-1">
                                مشتری شهرپشم
                            </p>
                        </div>
                    </div>
                    {{-- Review Text --}}
                    <p class="pt-7 min-h-[75px] text-sm text-[#45483C]
                              leading-8 text-center">
                        {{ $review['review'] }}
                    </p>


                    

                </div>

            @endforeach

        </div>
    </div>
</section>

{{-- <section id="testimonials"
    class="relative isolate overflow-hidden py-8 sm:py-10">

    <div class="absolute inset-0 -z-10 pointer-events-none">
        <img src="{{ asset('img/nazarat.png') }}"
             alt=""
             class="w-full h-full object-cover object-center">
    </div>

    <div class="max-w-[1400px] mx-auto px-6">

        <div class="text-center mb-8">

            <div class="flex items-center justify-center gap-4 sm:gap-6">

                <span class="w-12 sm:w-24 h-px bg-[#B7AA8F]"></span>

                <h2 class="text-xl sm:text-2xl font-bold text-[#174D3C] whitespace-nowrap">
                    نظرات مشتریان
                </h2>

                <span class="w-12 sm:w-24 h-px bg-[#B7AA8F]"></span>

            </div>

            <p class="text-xs sm:text-sm font-medium text-[#44483D] mt-2">
                اعتماد شما، بزرگترین انگیزه ماست
            </p>

        </div>


        <div dir="rtl"
             class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-[1300px] mx-auto">

            <div class="relative min-h-[165px] rounded-[22px]
                        border border-[#EAE3D5]
                        bg-white/40
                        shadow-[0_3px_12px_rgba(100,85,50,0.06)]
                        px-4 py-5 pb-10
                        flex items-center gap-4">

                <div class="flex-shrink-0">
                    <img src="{{ asset('img/user.png') }}"
                         alt="مشتری"
                         class="w-[72px] h-[72px] sm:w-[78px] sm:h-[78px]
                                rounded-full object-cover
                                border-[3px] border-white shadow-md">
                </div>

                <div class="flex-1 min-w-0 text-right">

                    <div class="text-[#E7AC20] text-lg tracking-[2px] mb-2"
                         dir="ltr">
                        ★★★★★
                    </div>

                    <p class="text-xs leading-7 font-medium text-[#393A32]">
                        همیشه از شهر شما خرید می‌کنم،
                        واقعاً راضیم.
                    </p>

                </div>

                <p class="absolute bottom-3 left-5 text-xs sm:text-sm
                          font-bold text-[#34382F]">
                    سارا کریمی
                </p>

            </div>


            <div class="relative min-h-[165px] rounded-[22px]
                        border border-[#EAE3D5]
                        bg-white/40
                        shadow-[0_3px_12px_rgba(100,85,50,0.06)]
                        px-4 py-5 pb-10
                        flex items-center gap-4">

                <div class="flex-shrink-0">
                    <img src="{{ asset('img/user.png') }}"
                         alt="مشتری"
                         class="w-[72px] h-[72px] sm:w-[78px] sm:h-[78px]
                                rounded-full object-cover
                                border-[3px] border-white shadow-md">
                </div>

                <div class="flex-1 min-w-0 text-right">

                    <div class="text-[#E7AC20] text-lg tracking-[2px] mb-2"
                         dir="ltr">
                        ★★★★★
                    </div>

                    <p class="text-xs leading-7 font-medium text-[#393A32]">
                        عالی بود. دقیقاً همون چیزی بود
                        که می‌خواستم.
                    </p>

                </div>

                <p class="absolute bottom-3 left-5 text-xs sm:text-sm
                          font-bold text-[#34382F]">
                    علی محمدی
                </p>

            </div>


            <div class="relative min-h-[165px] rounded-[22px]
                        border border-[#EAE3D5]
                        bg-white/40
                        shadow-[0_3px_12px_rgba(100,85,50,0.06)]
                        px-4 py-5 pb-10
                        flex items-center gap-4">

                <div class="flex-shrink-0">
                    <img src="{{ asset('img/user.png') }}"
                         alt="مشتری"
                         class="w-[72px] h-[72px] sm:w-[78px] sm:h-[78px]
                                rounded-full object-cover
                                border-[3px] border-white shadow-md">
                </div>

                <div class="flex-1 min-w-0 text-right">

                    <div class="text-[#E7AC20] text-lg tracking-[2px] mb-2"
                         dir="ltr">
                        ★★★★★
                    </div>

                    <p class="text-xs leading-7 font-medium text-[#393A32]">
                        کیفیت محصولات عالیه و
                        بسته‌بندی خیلی تمیزی داشت.
                    </p>

                </div>

                <p class="absolute bottom-3 left-5 text-xs sm:text-sm
                          font-bold text-[#34382F]">
                    مینا رضایی
                </p>

            </div>

        </div>

    </div>

</section> --}}



{{-- NEWSLETTER --}}
<section class="px-5 py-8">

    <div class="max-w-[1400px] mx-auto relative overflow-hidden rounded-[30px] min-h-[190px]">

        {{-- Background Image --}}
        <div class="absolute inset-0">
            <img src="{{ asset('img/newsletter.jpg') }}"
                 alt=""
                 class="w-full h-full object-cover object-center">
        </div>

        {{-- Content --}}
        <div class="relative z-10 grid md:grid-cols-3 items-center gap-5 p-7 md:p-10 md:pr-34 min-h-[190px]">

          

            <div class="text-center md:text-right md:col-span-2">

                <h3 class="text-xl font-black mb-3 text-[#123F30]">
                    با ما بمانید
                </h3>

                <p class="text-sm leading-7 text-[#574D3F] mb-5">
                    برای دریافت جدیدترین محصولات و پیشنهادهای ویژه
                    در خبرنامه عضو شوید.
                </p>

                <form action="#" method="POST"
                      class="flex flex-col sm:flex-row items-center gap-3">

                    @csrf

                    <input type="text"
                           name="email"
                           placeholder="شماره موبایل یا ایمیل خود را وارد کنید"
                           class="w-full flex-1 bg-white/90 rounded-full px-5 py-3 text-sm outline-none border border-[#E5D8C5] focus:border-[#14563C]">

                    <button type="submit"
                            class="w-full sm:w-auto bg-[#07563D] hover:bg-[#0B3F2F] text-white px-7 py-3 rounded-full text-sm transition whitespace-nowrap">
                        عضویت در خبرنامه
                    </button>

                </form>
                  <div class="hidden md:block"></div>

            </div>

        </div>
    </div>
</section>

    {{-- ABOUT BANNER --}}
    {{-- <section id="about" class="pb-8 sm:pb-10">

        <div class="relative mx-auto min-h-[150px] sm:min-h-[165px] w-[92%] max-w-[1440px] overflow-hidden rounded-2xl bg-[#F3EEE4]">

            <img
                src="{{ asset('storage/'.$setting['secondBanner']) }}"
                alt="درباره شهرپشم"
                loading="lazy"
                class="absolute inset-0 h-full w-full object-cover object-left"
            >

            <div class="absolute inset-0 bg-gradient-to-l from-[#F3EEE4] via-[#F3EEE4]/95 to-transparent"></div>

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
    </section> --}}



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
