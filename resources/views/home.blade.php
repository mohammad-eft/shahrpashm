@extends('app.document')

@section('title', 'فروشگاه شهرپشم')

@section('content')
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
    <link rel="stylesheet" href="{{ asset('css/storyStyles.css') }}">

    @session('clearStorage')
        <script>
            localStorage.clear();
        </script>
    @endsession

    <div id="messageBox"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           invisible opacity-0 -translate-y-4">
        {{-- <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div> --}}

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800 text-center" id="messageTitle"></p>
        </div>

        <button type="button"
            onclick="this.closest('#messageBox').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="contactMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('contactMessage')) invisible opacity-0 -translate-y-4 @endif">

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
                {{ session('contactMessage') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#contactMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="setOrderMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('clearStorage')) invisible opacity-0 -translate-y-4 @endif">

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
                سفارش با موفقیت ثبت شد
            </p>
            <p class="text-xs text-gray-500 mt-1">
                سفارش شما با موفقیت در سیستم ثبت گردید.
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#setOrderMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div id="passwordUpdate"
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
                عملیات موفقیت‌آمیز بود
            </p>

            <p class="text-xs text-gray-500 mt-1">
                {{ session('success') }}
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#passwordUpdate').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>


    <main class="w-full overflow-x-clip text-[#263C32]">

        <section class="relative isolate h-[calc(100svh-80px)] min-h-[550px] lg:min-h-0  bg-[#eae2d5]">

            <!-- Background Image -->
            <div class="absolute inset-0 -z-20">
                <img src="{{ asset('storage/' . $setting['heroBanner']) }}" alt="محصولات پشمی شهر پشم"
                    class="h-full w-full bg-contain bg-no-repeat bg-bottom hidden md:flex">
            </div>
            <div class="absolute inset-0 -z-20">
                <img {{-- src="hero_mobile.png" --}} src="{{ asset('img/hero_mobile.png') }}" alt="محصولات پشمی شهر پشم"
                    class="h-full w-full bg-contain bg-no-repeat bg-bottom flex md:hidden">
            </div>

            <!-- Gradient Overlay -->
            <div class="absolute inset-0 -z-10 bg-gradient-to-l from-[#f8f1e7] via-[#f8f1e7]/50 via-5% to-transparent">
            </div>

            <!-- Decorative Elements -->
            <div class="absolute -right-24 -top-24 -z-10 h-80 w-80 rounded-full bg-[#d7b993]/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 -z-10 h-80 w-80 rounded-full bg-[#d8c5a9]/30 blur-3xl"></div>

            <!-- Content -->
            <div
                class="grid min-h-[650px] max-w-[1600px] grid-cols-1 justify-items-center lg:justify-items-start items-center px-6 py-20 lg:min-h-[730px] lg:grid-cols-2 lg:px-16">


                <!-- Text Content -->
                <div class="relative z-10 max-w-[620px] text-center col-span-1 lg:text-right">

                    <div
                        class="mb-7 inline-flex items-center gap-2 rounded-full border border-[#1b4035]/15 bg-white/60 px-5 py-2 text-xs font-bold text-[#1b4035] backdrop-blur-md">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-[#b98a5b]"></span>
                        تجربه‌ای متفاوت از لطافت و آرامش
                    </div>
                    @php
                        $titleParts = explode('|', $setting['heroTitle']);
                        $subTitleParts = explode('|', $setting['heroSubtitle']);
                    @endphp
                    <h1
                        class="text-5xl font-black leading-[1.5] tracking-tight text-[#1b4035] sm:text-6xl lg:text-[76px] lg:leading-[1.45]">
                        @foreach ($titleParts as $part)
                            <span>{{ trim($part) }}</span>
                        @endforeach
                    </h1>

                    <div class="mx-auto my-2 h-1 w-28 rounded-full bg-[#c99d72] lg:mx-0"></div>

                    <p
                        class="bg-[#b8cdbb]/30 rounded-md p-1 mx-auto max-w-lg text-base leading-9 text-[#343632] sm:text-lg lg:mx-0">
                        @foreach ($subTitleParts as $part)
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

                        <svg class="h-5 w-5 transition-transform duration-300 group-hover:-translate-x-2" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" />
                        </svg>
                    </a>
                    {{-- <a href="{{ $setting['heroSecondaryButtonLink'] }}"
                           class="rounded-xl border border-[#1b4035]/25 bg-white/50 px-7 py-4 text-sm font-semibold text-[#1b4035] backdrop-blur-md transition-all duration-300 hover:bg-white">
                            {{ $setting['heroSecondaryButton'] }}
                        </a> --}}
                </div>
            </div>

        </section>




        <!-- story start section -->
{{--
        @if(count($main_stories)>0)
            <div class="relative w-full bg-[#031522] md:pt-0 pt-5">

                <div class="w-11/12  mx-auto flex gap-5 pt-10 max-lg:pt-5 max-lg:gap-3 items-center max-lg:justify-start rounded-[10px] overflow-x-auto [&::-webkit-scrollbar]:w-[2px] [&::-webkit-scrollbar-thumb]:bg-[#0E2E48] [&::-webkit-scrollbar-thumb]:rounded-full">

                @foreach($main_stories as $main_story)
                @if(count($main_story->story) >= 1)
                    <section class="project-stories">
                        <div class="main_story-card" onclick="openStory({{$main_story->id}})">
                            <div class="main_story-ring">
                                <img src="{{ asset('/storage/main_story/' . $main_story->img) }}" alt=" ">
                            </div>
                            <span>{{$main_story->title}}</span>
                        </div>
                    </section>
                    
                    <!-- Story Viewer -->
                    <div class="main_story-modal" id="storyModal">
                        
                        <div class="main_story-container">

                            <div class="main_story-progress" id="storyProgress"></div>

                        <div class="main_story-header">
                            <div class="main_story-user">
                                <img src="{{ asset('/storage/main_story/' . $main_story->img) }}" alt="لوگو">
                                <div>
                                    <strong id="storyTitle"> هنوان سایت </strong>
                                    <small id="storyTime">{{$main_story->summry}}</small>
                                </div>
                            </div>

                            <button class="main_story-close" onclick="closeStory()">×</button>
                        </div>

                        <div class="main_story-content">
                            <div class="main_story-background" id="storyBackground"></div>

                            <img id="storyImage" src="" alt=" ">
                                <video
                                    id="storyVideo"
                                    playsinline
                                    preload="auto"
                                    style="display:none; position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:1;">
                                </video>
                            <div class="main_story-caption">
                                <h3 id="storyCaption"></h3>
                                <p id="storyDescription"></p>
                            </div>
                            
                            <button class="main_story-prev" onclick="prevStory({{$main_story->id}})"></button>
                            <button class="main_story-next" onclick="nextStory({{$main_story->id}})"></button>
                        </div>
                        
                    </div>
                </div>
                    @endif
                @endforeach

                
                </div>
        @endif
--}}

        <!-- story end section -->



        {{-- ABOUT / WHY SHAHRPASHM --}}
        <section id="about" class="relative isolate overflow-hidden py-12 sm:py-16 lg:py-20">

            {{-- Background --}}
            <div class="absolute inset-0 -z-20 bg-[#FBF8F1]">
                <img src="{{ asset('img/why-background.png') }}" alt=""
                    class="w-full h-full object-cover object-center">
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

                        <video controls poster="{{ asset('img/about-video.jpg') }}"
                            class="w-full aspect-[16/10] object-cover">
                            {{-- <source src="{{ asset('videos/about.mp4') }}" type="video/mp4"> --}}
                            <source src="#" type="video/mp4">
                        </video>

                        <!-- Play Button -->
                        <button type="button" aria-label="پخش ویدئوی معرفی شهرپشم"
                            class="group absolute left-1/2 top-1/2
                        -translate-x-1/2 -translate-y-1/2
                        flex items-center justify-center
                        w-28 h-28 rounded-full
                        bg-white/30 backdrop-blur-md
                        border border-white/70
                        shadow-xl
                        transition-all duration-300
                        hover:scale-110 hover:bg-white/40">
                            <span
                                class="flex items-center justify-center
                            w-20 h-20 rounded-full
                            bg-[#174F3B]
                            border border-white/50
                            shadow-lg
                            transition-all duration-300
                            group-hover:bg-[#20694E]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"
                                    class="w-9 h-9 ml-1">
                                    <path
                                        d="M7 4.5a1 1 0 0 1 1.5-.86l12 7.5a1 1 0 0 1 0 1.72l-12 7.5A1 1 0 0 1 7 19.5v-15z" />
                                </svg>
                            </span>
                        </button>

                        <span
                            class="absolute top-5 right-5 bg-white/90 text-[#174F35] text-xs px-4 py-2 rounded-full pointer-events-none">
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

                        <p
                            class="text-sm sm:text-base leading-8 sm:leading-9 text-[#51483E] max-w-xl mx-auto lg:mx-0 mb-7">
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
        @if(count($categories) > 0)
        <section id="category" class="py-7 w-full sm:py-9 lg:py-10">
            <div class="w-11/12 mx-auto">

                <div class="flex items-center gap-3 mb-5 sm:mb-6">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#C6A77D]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#1E3F34]">
                        دسته‌بندی محصولات
                    </h2>
                </div>

                {{-- Categories --}}
                <div
                    class="flex gap-3 overflow-x-auto pb-4 snap-x snap-mandatory
                    sm:gap-4
                    lg:grid lg:grid-cols-4 lg:gap-5 lg:overflow-visible lg:pb-0
                    overflow-y-auto
              [&::-webkit-scrollbar]:h-1.5
              [&::-webkit-scrollbar-thumb]:bg-[#07563D]
              [&::-webkit-scrollbar-thumb]:rounded-full">

                    @foreach ($categories as $cat)
                        @if ($cat->title != 'بدون دسته بندی')
                            <a href="{{ route('category.relatedProducts', $cat->id) }}"
                                class="group flex w-[65%] shrink-0 snap-start h-[155px]
                               flex-col overflow-hidden rounded-2xl border border-[#E8E4DA]
                               bg-white transition duration-300 hover:-translate-y-1
                               hover:shadow-lg hover:shadow-[#1E3F34]/10
                               sm:w-[45%] sm:h-[175px]
                               lg:w-auto lg:shrink">

                                <div class="relative min-h-0 flex-1 overflow-hidden bg-[#F5F0E6]">
                                    <img src="{{ asset('storage/' . ($cat->image ?? 'default.png')) }}" alt="{{ $cat->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                </div>

                                <div
                                    class="flex h-11 shrink-0 items-center justify-between gap-2 bg-[#F8F6F0] px-3 sm:px-4">
                                    <h3 class="truncate text-xs sm:text-sm font-bold text-[#1E3F34]">
                                        {{ $cat->title }}
                                    </h3>

                                    <span
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1E3F34] text-white transition group-hover:-translate-x-1">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M19 12H5M12 19l-7-7 7-7" />
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        @endif
                    @endforeach

                </div>
            </div>
        </section>
        @endif
        {{-- packs --}}
        @if(count($packs) > 0)
        <section id="category" class="py-7 w-full sm:py-9 lg:py-10">
            <div class="w-11/12 mx-auto">

                <div class="flex items-center gap-3 mb-5 sm:mb-6">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#C6A77D]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#1E3F34]">
                       پک های محصول
                    </h2>
                </div>

                {{-- packs --}}
                <div
                    class="flex gap-3 overflow-x-auto pb-4 snap-x snap-mandatory
                    sm:gap-4
                    lg:grid lg:grid-cols-4 lg:gap-5 lg:overflow-visible lg:pb-0
                    overflow-y-auto
              [&::-webkit-scrollbar]:h-1.5
              [&::-webkit-scrollbar-thumb]:bg-[#07563D]
              [&::-webkit-scrollbar-thumb]:rounded-full">

                    @foreach ($packs as $pack)
                        @if ($pack->show_in_home ==1)
                            <a href="{{ route('pack.single', $pack->id) }}"
                                class="group flex w-[65%] shrink-0 snap-start h-[155px]
                               flex-col overflow-hidden rounded-2xl border border-[#E8E4DA]
                               bg-white transition duration-300 hover:-translate-y-1
                               hover:shadow-lg hover:shadow-[#1E3F34]/10
                               sm:w-[45%] sm:h-[175px]
                               lg:w-auto lg:shrink">

                                <div class="relative min-h-0 flex-1 overflow-hidden bg-[#F5F0E6]">
                                    <img src="{{ asset('storage/' . ($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                </div>

                                <div
                                    class="flex h-11 shrink-0 items-center justify-between gap-2 bg-[#F8F6F0] px-3 sm:px-4">
                                    <h3 class="truncate text-xs sm:text-sm font-bold text-[#1E3F34]">
                                        {{ $pack->title }}
                                    </h3>

                                    <span
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1E3F34] text-white transition group-hover:-translate-x-1">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M19 12H5M12 19l-7-7 7-7" />
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        @endif
                    @endforeach

                </div>
            </div>
        </section>
        @endif

        {{-- SERVICES --}}
        {{-- <section id="خدمات" class="py-2 sm:py-4">

    <div class="w-[92%] max-w-[1440px] mx-auto overflow-hidden rounded-2xl border border-[#E7E2D8] bg-[#F8F6F0] px-3 py-5 sm:px-6 sm:py-6">

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5">

            @for ($i = 1; $i <= 4; $i++)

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
        @if(count($newProducts) > 0)
        <section id="products" class="w-full py-12 lg:py-16">

            <div class="w-11/12 mx-auto">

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
                <div
                    class="flex gap-4 overflow-x-auto pb-4 snap-x snap-mandatory
                    overflow-y-auto
                    [&::-webkit-scrollbar]:h-1.5
                    [&::-webkit-scrollbar-thumb]:bg-[#07563D]
                    [&::-webkit-scrollbar-thumb]:rounded-full
                    md:grid md:grid-cols-3 md:gap-4 md:overflow-visible md:pb-0
                    lg:grid-cols-5 lg:gap-5">

                    @foreach ($newProducts as $product)
                        @php
                            $defaultValueIds = $product->default_value_ids ?? [];

                            $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                            // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
                            $displayPrimaryPrice = $product->primary_price;
                            $displaySpecialPrice = $product->secondary_price;
                            $displayThirdPrice = $product->third_price;
                            $displayCount = $product->count;

                            // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
                            $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
                            $defaultLeaf = null;
                            $defaultSelectedFeatures = [];

                            // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
                            // cart.js این آرایه را از data-selected-features می‌خواند.
                            if (!empty($featureTree) && $defaultFeatureValueId) {
                                $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                                    foreach ($features as $feature) {
                                        foreach (($feature['values'] ?? []) as $value) {
                                            $currentPath = $selectedPath;
                                            $currentPath[] = [
                                                'feature' => $feature['name'] ?? $feature['title'] ?? '',
                                                'value' => $value['name'] ?? $value['title'] ?? '',
                                                'id' => $value['id'] ?? null,
                                            ];

                                            $children = $value['children'] ?? [];

                                            if (empty($children)) {
                                                if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                                    return [
                                                        'leaf' => $value,
                                                        'path' => $currentPath,
                                                    ];
                                                }
                                            } else {
                                                $found = $findLeafWithPath($children, $currentPath);
                                                if ($found) return $found;
                                            }
                                        }
                                    }

                                    return null;
                                };

                                $defaultResult = $findLeafWithPath($featureTree);
                                if ($defaultResult) {
                                    $defaultLeaf = $defaultResult['leaf'];
                                    $defaultSelectedFeatures = $defaultResult['path'];
                                }
                            }

                            if ($defaultLeaf) {
                                $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
                                $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
                                $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
                                $displayCount = $defaultLeaf['count'] ?? 0;
                            }

                            // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
                            $needsSelection = !empty($featureTree) && !$defaultLeaf;

                            // قیمت نهایی قابل پرداخت
                            $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
                            $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
                            $displayFinalPrice = $hasThirdPrice
                                ? (float) $displayThirdPrice
                                : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
                            $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
                            // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
                            $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;
                        @endphp

                        <div class="products group flex flex-col h-full min-w-0
                            w-[65%] shrink-0 snap-start
                            md:w-auto md:shrink
                            bg-[#FFFCF6] rounded-[22px] border border-[#E9DFCF]
                            p-3 shadow-sm hover:shadow-xl hover:-translate-y-1
                            transition duration-300"
                            data-product-id="{{ $product->id }}">

                            {{-- Product Image + Favorite --}}
                            <div class="relative">
                                @if ($hasThirdPrice && $hasDiscountedPrice)
                                    <span class="absolute top-2 right-2 z-10 inline-flex items-center gap-1.5 rounded-full border border-amber-200/90 bg-gradient-to-l from-amber-500 to-orange-400 px-3 py-1.5 text-[11px] font-black text-white shadow-lg shadow-amber-900/20 ring-2 ring-white/80">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="m12 2 2.35 6.65L21 11l-6.65 2.35L12 20l-2.35-6.65L3 11l6.65-2.35L12 2Z" />
                                            <path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z" />
                                        </svg>
                                        تخفیف ویژه
                                    </span>
                                @endif
                                <a href="{{ route('product.show', $product->id) }}">
                                    <div class="overflow-hidden rounded-[15px] bg-[#F1EDE5]">
                                        <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}"
                                            loading="lazy"
                                            class="w-full aspect-square object-cover group-hover:scale-105 transition duration-500">
                                    </div>
                                </a>

                                    @php
                                        $isFavorite = in_array(
                                            (int) $product->id,
                                            array_map('intval', $favoriteProductIds ?? []),
                                            true
                                        );
                                    @endphp

                                    <button type="button"
                                        class="favorite-btn absolute top-2 left-2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-500 shadow-md transition-all duration-200 hover:scale-110 disabled:cursor-wait disabled:opacity-60"
                                        data-product-id="{{ $product->id }}"
                                        data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                                        data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                                        data-favorited="{{ $isFavorite ? '1' : '0' }}"
                                        aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">

                                        <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
                                            viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </button>
                            </div>

                            {{-- Product Title --}}
                            <a href="{{ route('product.show', $product->id) }}">
                                <h3 class="font-bold text-sm mt-4 text-center line-clamp-1 text-[#1E3F34]">
                                    {{ $product->title }}
                                </h3>
                                <h4 class="mt-2 text-center text-xs leading-6 text-[#777267] line-clamp-2 min-h-[48px]">
                                    {{ $product->summary }}
                                </h4>
                            </a>

                            {{-- Price --}}
                            {{-- Price --}}
                            <div class="flex flex-wrap justify-center items-center gap-2 mt-4 min-h-8">

                                @if ($isFreeByThirdPrice)
                                    @if ($hasDiscountedPrice)
                                        <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    @endif
                                    <span class="font-black text-emerald-700 text-sm">رایگان</span>
                                @elseif ($needsPriceInquiry)
                                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                                @elseif ($hasDiscountedPrice)
                                    <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayFinalPrice) }} <span class="text-xs">تومان</span>
                                    </span>
                                @else
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayFinalPrice) }} <span class="text-xs">تومان</span>
                                    </span>
                                @endif

                            </div>

                            {{-- Add To Cart --}}
                            <div class="addToCartBtns mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
                                data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
                                data-feature-value-id="{{ $defaultFeatureValueId }}"
                                data-selected-features='@json($defaultSelectedFeatures)'
                                data-original-price="{{ $displayPrimaryPrice }}"
                                data-special-price="{{ $displaySpecialPrice }}"
                                data-third-price="{{ $displayThirdPrice }}">

                                @if ($needsSelection)
                                    {{-- محصول متغیر بدون ترکیب پیش‌فرض: قیمت و موجودی بعد از انتخاب ویژگی مشخص می‌شود --}}
                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        انتخاب ویژگی
                                    </a>
                                @elseif ($needsPriceInquiry)
                                    <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        استعلام قیمت
                                    </a>
                                @elseif ((int) $displayCount < 1)
                                    <button type="button" disabled
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-400 cursor-not-allowed">
                                        ناموجود
                                    </button>
                                @else
                                    <button type="button" onclick="addToCart(this)"
                                        class="w-full h-full flex items-center justify-center gap-2 bg-[#07563D] hover:bg-[#0B3F2F] text-white text-xs rounded-xl transition cursor-pointer">

                                        <span class="font-bold">افزودن به سبد خرید</span>

                                        {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg> --}}

                                    </button>
                                @endif

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>
        @endif



        {{-- CUSTOMER REVIEWS --}}
        @if(count($staticUsers) > 0)
        <section id="reviews" dir="rtl"
            class="relative isolate overflow-hidden
            w-11/12 mx-auto my-10
            py-7 sm:py-9
            rounded-[30px] bg-[#F8F1E4]">

            {{-- Background --}}
            <div class="absolute inset-0 -z-10 pointer-events-none">

                {{-- Desktop Background --}}
                <img src="{{ asset('img/reviews-bg.png') }}" alt=""
                    class="hidden sm:block w-full h-full object-cover object-center">

                {{-- Mobile Background --}}
                <img src="{{ asset('img/reviews-bg-mobile.png') }}" alt=""
                    class="block sm:hidden w-full h-full object-cover object-center">

            </div>

            <div class="w-full mx-auto px-5 lg:px-8">

                {{-- Heading --}}
                <div class="text-center mb-6">
                    <h2 class="text-xl sm:text-2xl font-black text-[#214633]">
                        رضایت مشتریان ما
                    </h2>

                    <p class="mt-1 text-xs sm:text-sm text-[#626B55]">
                        اعتماد شما، بزرگ‌ترین انگیزه ما برای بهتر شدن است.
                    </p>
                </div>

                {{-- Reviews --}}
                <div class="flex gap-2 overflow-x-auto w-full [&::-webkit-scrollbar]:w-0">

                    @foreach ($staticUsers as $staticUser)
                        <div class="relative bg-[#FFFCF5]/95 rounded-2xl border border-white/80 px-4 py-2 w-full max-w-[240px] min-w-[240px] md:max-w-[280px] md:min-w-[280px] lg:max-w-[300px] lg:min-w-[300px] h-[260px] md:h-[230px] lg:h-[250px] flex flex-col items-center justify-center shadow-[0_6px_20px_rgba(91,75,48,0.07)] transition-all duration-300">
                            <img src="{{ asset('img/user.png') }}" alt="{{ $staticUser->name }}" class="w-14 h-14 md:w-16 md:h-16 lg:w-20 lg:h-20 rounded-full object-cover border-[3px] border-[#E4E0C5] shrink-0">
                            <h3 class="mt-2 md:mt-2 lg:mt-3 text-xs md:text-sm font-bold text-[#244632] shrink-0"> {{ $staticUser->name }} </h3>
                            <p class="mt-2 md:mt-2 lg:mt-3 text-[11px] md:text-xs lg:text-sm text-[#45483C] leading-6 md:leading-6 lg:leading-7 text-center line-clamp-3 overflow-hidden">
                                {{ $staticUser->message }}
                            </p>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
        @endif

        {{-- NEWSLETTER --}}
        <section class="w-full py-8">

            <div class="w-11/12 mx-auto relative overflow-hidden rounded-[30px] min-h-[190px]">

                {{-- Background Image --}}
                <div class="absolute inset-0">
                    <img src="{{ asset('img/newsletter.jpg') }}" alt=""
                        class="w-full h-full object-cover object-center">
                </div>

                {{-- Content --}}
                {{-- <div class="relative z-10 grid md:grid-cols-3 items-center gap-5 p-7 md:p-10 md:pr-34 min-h-[190px]">



                    <div class="text-center md:text-right md:col-span-2">

                        <h3 class="text-xl font-black mb-3 text-[#123F30]">
                            با ما بمانید
                        </h3>

                        <p class="text-sm leading-7 text-[#574D3F] mb-5">
                            برای دریافت جدیدترین محصولات و پیشنهادهای ویژه
                            در خبرنامه عضو شوید.
                        </p>

                        <form action="#" method="POST" class="flex flex-col sm:flex-row items-center gap-3">

                            @csrf

                            <input type="text" name="email" placeholder="شماره موبایل یا ایمیل خود را وارد کنید"
                                class="w-full flex-1 bg-white/90 rounded-full px-5 py-3 text-sm outline-none border border-[#E5D8C5] focus:border-[#14563C]">

                            <button type="submit"
                                class="w-full sm:w-auto bg-[#07563D] hover:bg-[#0B3F2F] text-white px-7 py-3 rounded-full text-sm transition whitespace-nowrap">
                                عضویت در خبرنامه
                            </button>

                        </form>
                        <div class="hidden md:block"></div>

                    </div>

                </div> --}}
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
        const contactMessage = document.getElementById('contactMessage')
        let timeout

        if (contactMessage && !contactMessage.classList.contains('invisible')) {
            setTimeout(() => {
                contactMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        
        const setOrderMessage = document.getElementById('setOrderMessage')

        function showMessage(content){
            document.getElementById('messageBox').classList.remove('invisible', 'opacity-0', '-translate-y-4')
            document.getElementById('messageTitle').innerText = content
            clearTimeout(timeout)
            timeout = setTimeout(()=>{
                document.getElementById('messageBox').classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }

        if (setOrderMessage && !setOrderMessage.classList.contains('invisible')) {
            setTimeout(() => {
                setOrderMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        // Favorite products: add / remove with AJAX
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');
            const previousIcon = icon.innerHTML;

            button.disabled = true;

            // نمایش لودر روی قلب
            icon.innerHTML = `
                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" opacity=".25"></circle>
                <path d="M21 12a9 9 0 0 0-9-9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"></path>
            `;
            icon.classList.add('animate-spin');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',

                success: function (response) {
                    if (response.success) {
                        const newState = !isFavorite;

                        button.dataset.favorited = newState ? '1' : '0';
                        button.setAttribute('aria-pressed', newState ? 'true' : 'false');
                        button.setAttribute(
                            'aria-label',
                            newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول'
                        );

                        icon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        `;

                        icon.setAttribute('fill', newState ? 'currentColor' : 'none');
                        icon.classList.toggle('text-red-500', newState);
                        icon.classList.toggle('text-gray-500', !newState);
                    } else {
                        icon.innerHTML = previousIcon;
                        // alert(response.message || 'عملیات انجام نشد.');
                        showMessage(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    // alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                    showMessage(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });

        const passwordUpdate = document.getElementById('passwordUpdate')

        if (passwordUpdate && !passwordUpdate.classList.contains('invisible')) {
            setTimeout(() => {
                passwordUpdate.classList.add(
                    'invisible',
                    'opacity-0',
                    '-translate-y-4'
                )
            }, 3000)
        }







    //////////////////////////////////////////        story section \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
        let datas 
        let id_main_story
        let currentStory = 0;
        let animationFrame;
        let startTime = 0;
        let elapsed = 0;
        let paused = false;
        const duration = 5000;
        const modal = document.getElementById("storyModal");
        const image = document.getElementById("storyImage");
        const video = document.getElementById("storyVideo");
        const background = document.getElementById("storyBackground");
        const progress = document.getElementById("storyProgress");

        function openStory(id) {
            $.ajax({
                url: "{{route('main_story.add_store')}}",
                type: "POST",
                dataType: "json",
                data: {'_token' : "{{csrf_token()}}" , 'id' : id},
                success: function(data){
                    datas = data
                    id_main_story = id
                    currentStory = 0;
                    modal.classList.add("active");
                    document.body.style.overflow = "hidden";
                    console.log(datas)
                    console.log(id_main_story)
                    showStory(data);
                }
            })
        }
        function closeStory() {
            cancelAnimationFrame(animationFrame);

            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;

            modal.classList.remove("active");
            document.body.style.overflow = "";
        }
        function showStory(data) {
            cancelAnimationFrame(animationFrame);
            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;
            paused = false;
            elapsed = 0;
            const story = data[currentStory];
            document.getElementById("storyTitle").textContent = story.title;
            document.getElementById("storyCaption").textContent = story.title;
            document.getElementById("storyDescription").textContent = story.summry;
            background.style.backgroundImage = `bg-[url("asset('storage/story/')")]` + story.path;
            console.log(background)
            progress.innerHTML = "";
            data.forEach((item, index) => {
                const bar = document.createElement("div");
                bar.className = "progress-item";

                const fill = document.createElement("div");
                fill.className = "progress-fill";

                if (index < currentStory) {
                    fill.style.width = "100%";
                }

                bar.appendChild(fill);
                progress.appendChild(bar);
            });
            if (story.format === "mp4") {
                image.style.display = "none";
                video.style.display = "block";
                video.controls = false;
                video.muted = false;
                video.src = `{{asset('storage/story')}}`+ '/' + story.path;
                video.load();
                // console.log(video.src)
                video.onloadedmetadata = () => {
                    if (!modal.classList.contains("active")) return;

                    video.play().then(() => {
                        startProgress(data);
                    }).catch(() => {
                        // اگر مرورگر پخش خودکار با صدا را مسدود کرد
                        video.controls = true;
                    });
                };

                video.onended = () => {
                    nextStory(data);
                };

            } else {
                console.log("img")
                video.style.display = "none";
                video.removeAttribute("src");
                video.load();

                image.style.display = "block";
                image.src = `{{asset('/storage/story')}}`+ '/' + story.path;
                console.log(image.src)
                startProgress(data);
            }
        }
        function startProgress(data) {
            paused = false;
            startTime = performance.now() - elapsed;

            function update(now) {
                if (paused || !modal.classList.contains("active")) return;

                let percentage;

                if (data[currentStory].format === "mp4") {
                    if (!video.duration || !isFinite(video.duration)) {
                        animationFrame = requestAnimationFrame(update);
                        return;
                    }

                    percentage = (video.currentTime / video.duration) * 100;

                } else {
                    elapsed = now - startTime;
                    percentage = (elapsed / duration) * 100;
                }

                const fill = progress.children[currentStory]
                    .querySelector(".progress-fill");

                fill.style.width = Math.min(percentage, 100) + "%";

                if (
                    data[currentStory].format !== "mp4" &&
                    elapsed >= duration
                ) {
                    nextStory();
                    return;
                }

                animationFrame = requestAnimationFrame(update);
            }

            animationFrame = requestAnimationFrame(update);
        }
        function nextStory() {

            if (currentStory < datas.length - 1) {
                currentStory++;
                showStory(datas);
            } else {
                closeStory();
            }

        }
        function prevStory() {

            if (currentStory > 0) {
                currentStory--;
                showStory(datas);
            }

        }
        function pauseStory() {

            if (paused) return;

            paused = true;
            cancelAnimationFrame(animationFrame);

            if (datas[currentStory].format === "mp4") {
                video.pause();
            } else {
                elapsed = performance.now() - startTime;
            }

        }
        function resumeStory() {

            if (!paused) return;

            if (datas[currentStory].format === "mp4") {

                video.play().then(() => {
                    startProgress(datas);
                }).catch(() => {});

            } else {

                paused = false;
                startProgress(datas);

            }

        }
        if(modal !== null){
            modal.addEventListener("mouseenter", () => {
                pauseStory()
            });
            modal.addEventListener("mouseleave", () => {
                resumeStory();
            });
        }

        document.addEventListener("keydown", (e) => {
            if (modal !== null && !modal.classList.contains("active")) return;

            if (e.key === "ArrowRight") prevStory(id_main_story);
            if (e.key === "ArrowLeft") nextStory(id_main_story);
            if (e.key === "Escape") closeStory();
        });

        // اتصال توابع به دکمه‌های HTML
        window.openStory = openStory;
        window.closeStory = closeStory;
        window.nextStory = nextStory;
        window.prevStory = prevStory;

        let currentSlide = 0;
        const slides = document.querySelector('.slides');
        const totalSlides = document.querySelectorAll('.slide').length;
        function showSlide(index) {
            if (index >= totalSlides) currentSlide = 0;
            else if (index < 0) currentSlide = totalSlides - 1;
            else currentSlide = index;
            
            // تغییر  حرکت به راست (مثبت) برای RTL
            slides.style.transform = `translateX(${currentSlide * 100}%)`;
        }
        // معکوس کردن عملکرد دکمه‌ها برای RTL
        document.querySelector('.next').addEventListener('click', () => showSlide(currentSlide - 1));
        document.querySelector('.prev').addEventListener('click', () => showSlide(currentSlide + 1));
        // تغییر  حرکت اتوماتیک
        setInterval(() => showSlide(currentSlide - 1), 5000);

        // مقداردهی اولیه
        showSlide(0);

        
    </script>
@endsection
