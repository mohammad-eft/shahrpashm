<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <link rel="shortcut icon" href="{{ asset('logo/faveicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <style>
        .ellipsis-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    <title>@yield('title')</title>
    <script>
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
        let imgPath = "{{ asset('storage/') }}/"
        let flag = "{{ Auth::check() }}"
        let userId = null;
        let user = null
        let routeIsCart = "{{ Route::is('cart.list') }}"
        let orderBasket = document.getElementById('orderBasket')
        let localProducts = JSON.parse(localStorage.getItem('products'))
        let localPacks = JSON.parse(localStorage.getItem('packs'))
        if (flag) {
            userId = "{{ Auth::id() }}"
            user = "{{ Auth::user() }}"
        }
    </script>
</head>

<body>
   <header id="mainHeader"
    class="sticky top-0 z-[9999] -mb-20 {{ Route::is('home') ? 'bg-transparent' : 'bg-white' }} transition-all duration-300">
        @if(!empty($setting['topBanner']))
            <a href="{{ $setting['topBannerLink'] ?? '#' }}" class="hidden w-full items-center justify-center lg:flex" id="topBanner">
                <img src="{{ asset('storage/' . ( isset($setting['topBanner']) ? $setting['topBanner'] : 'default.png' )) }}" class="w-full max-h-20 object-cover" alt="">
            </a>
        @endif

        <div id="headerMenu" class="w-full bg-transparent transition-all duration-300">
            {{-- <section class="relative mx-auto flex h-20 max-w-[1600px] items-center justify-between gap-3 px-5 lg:px-12">
                <!-- Mobile menu trigger -->
                <button type="button" id="openHamburgerMenu" onclick="hamburger_menu('open')" aria-label="باز کردن منو" class="flex h-5 sm:h-7 w-5 sm:w-7 flex-col items-start justify-between lg:hidden">
                    <span class="h-0.5 w-full rounded-full bg-[#1b4035]"></span>
                    <span class="h-0.5 w-full rounded-full bg-[#1b4035]"></span>
                    <span class="h-0.5 w-full rounded-full bg-[#1b4035]"></span>
                </button>

                <!-- Logo -->
                <a href="{{ route('home') }}"
                   class="flex h-18 md:h-22 w-32 md:w-42 shrink-0 items-center justify-center mr-18 lg:mr-0">
                
                    <img
                        src="{{ asset('storage/' . ( isset($setting['logo']) ? $setting['logo'] : 'default.png' )) }}"
                        alt="شهر پشم"
                        class="h-full w-full object-contain max-w-20 max-h-auto"
                    >
                </a>
                <!-- Desktop Navigation -->
                <nav id="desktopMenu" class="hidden items-center gap-6 whitespace-nowrap lg:flex xl:gap-9">
                    <a href="{{ route('home') }}"
                        class="relative text-sm font-bold {{ Route::is('home') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }}">
                        خانه
                    </a>

                    <a href="{{ route('product.index') }}"
                        class="relative text-sm {{ Route::is('product.*') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }} transition-colors">
                        محصولات
                    </a>

                    <a href="{{ route('category.index') }}"
                        class="relative text-sm {{ Route::is('category.*') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }} transition-colors">
                        دسته‌بندی‌ها
                    </a>

                    <a href="{{ route('contactUs.create') }}"
                        class="relative text-sm {{ Route::is('contactUs.*') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }} transition-colors">
                        تماس با ما
                    </a>

                    <a href="{{ route('aboutUs.clientList') }}"
                        class="relative text-sm {{ Route::is('aboutUs.*') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }} transition-colors">
                        درباره ما
                    </a>
                    <a href="{{ route('home') }}" class="relative text-sm font-semibold text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]">خانه</a>
                    <a href="{{ route('product.index') }}" class="text-sm text-white transition-colors hover:text-[#1b4035]">محصولات</a>
                    <a href="{{ route('category.index') }}" class="text-sm text-white transition-colors hover:text-[#1b4035]">دسته‌بندی‌ها</a>
                    <a href="{{ route('contactUs.create') }}" class="text-sm text-white transition-colors hover:text-[#1b4035]">تماس با ما</a>
                    <a href="{{ route('aboutUs.clientList') }}" class="text-sm text-white transition-colors hover:text-[#1b4035]">درباره ما</a>
                </nav>

                <!-- Header actions: existing search, account and cart functionality retained -->
                <div id="herobutton" class="flex shrink-0 items-center gap-3 md:gap-5 {{ Route::is('home') ? 'text-gray-600 md:text-white' : 'text-black' }}">
                    <form action="{{ route('search.page') }}" method="GET" class="hidden h-10 w-40 items-center cursor-pointer rounded-full border border-[#E6E7DF] bg-white/70 px-3 transition-all duration-300 focus-within:border-[#1E3F34] focus-within:bg-white focus-within:shadow-sm xl:w-56 md:flex">
                       
                        <input type="text" name="title" class="w-full min-w-0 bg-transparent text-xs text-[#263C32] outline-none placeholder:text-[#92988F]" placeholder="دنبال چی می‌گردی؟">
                        <button type="submit" class="flex size-7 shrink-0 items-center justify-center rounded-full text-[#1E3F34] transition hover:bg-[#E9EEE9]" aria-label="جستجو">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-4 fill-current"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 0 0 0 288z"/></svg>
                        </button>
                    </form>
                    <button type="button" class="flex size-9 items-center justify-center rounded-full transition hover:bg-white/50 md:hidden" onclick="search_pupup('open')" aria-label="جستجو">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-4 fill-black"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 0 0 0 288z"/></svg>
                    </button>

                    <div class="group relative block cursor-pointer" onclick="account_pupup('open')">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="md:size-6 size-4 fill-current"><path d="M304 128a80 80 0 1 0 -160 0 80 80 0 0 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 0 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/></svg>
                        <div id="account_pupup_item" class="invisible absolute left-0 top-8 z-[60] w-52 rounded-xl bg-white p-3 opacity-0 shadow-lg transition-all duration-300 group-hover:visible group-hover:opacity-100">
                            <a @if (!Auth::check()) href="{{ route('login') }}" @else href="{{ route('user.profile') }}" @endif class="flex w-full items-center gap-4 rounded-lg px-4 py-2 text-sm text-[#5b5c75] hover:bg-[#F9FAFC]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-5 fill-current"><path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 0 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/></svg>
                                @if (!Auth::check()) ورود به حساب @else حساب کاربری @endif
                            </a>
                            @if (Auth::check())
                                <a href="{{ route('logout') }}" class="flex w-full items-center gap-4 rounded-lg px-4 py-2 text-sm text-red-500 hover:bg-[#F9FAFC]">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="w-4 fill-current"><path d="M19 10l-6-5v3H6v4h7v3l6-5zM3 3h8V1H3c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H3V3z"/></svg>
                                    خروج
                                </a>
                            @endif
                        </div>
                    </div>
                    
                        <div class="relative @if(Route::is('checkout')) hidden @endif">
                            <button type="button" class="relative block cursor-pointer" id="orderBasket" aria-label="سبد خرید">
                                <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
                                </svg>
                                <span class="absolute -right-2 -top-2 flex size-4 items-center justify-center rounded-full bg-rose-400 text-[9px] text-white"></span>
                            </button>
                            <div class="invisible absolute left-0 top-full z-[60] w-80 opacity-0 transition-all duration-300 hover:visible hover:opacity-100">
                                <div class="translate-y-2.5 rounded-xl border border-gray-200 bg-white pb-1.5 pl-0.5 pr-3 pt-3 shadow-lg">
                                    <div class="parentHeaderCarts flex max-h-[300px] w-full flex-col gap-2 overflow-y-auto pl-3" style="scrollbar-width: thin;"></div>
                                    <div class="mt-1.5 hidden w-full text-end" id="cartLink">
                                        <a href="{{ route('cart.list') }}" class="pl-2.5 text-sm font-bold text-blue-500">مشاهده سبد خرید</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                 
                </div>
            </section> --}}
            <section class="relative mx-auto flex h-20 max-w-[1600px] items-center justify-between gap-3 px-5 lg:px-12">
                <!-- Mobile menu trigger -->
                <button type="button" id="openHamburgerMenu" onclick="hamburger_menu('open')" aria-label="باز کردن منو" class="flex h-7 w-7 flex-col items-start justify-between lg:hidden">
                    <span class="h-0.5 w-full rounded-full bg-[#1b4035]"></span>
                    <span class="h-0.5 w-full rounded-full bg-[#1b4035]"></span>
                    <span class="h-0.5 w-full rounded-full bg-[#1b4035]"></span>
                </button>

                <!-- Logo -->
                <a href="{{ route('home') }}"
                   class="flex h-22 w-42 shrink-0 items-center justify-center">
                
                    <img
                        src="{{ asset('storage/' . ( isset($setting['logo']) ? $setting['logo'] : 'default.png' )) }}"
                        alt="شهر پشم"
                        class="h-full w-full object-contain max-w-20 max-h-auto mr-20 lg:mr-0"
                    >
                </a>
                <!-- Desktop Navigation -->
                <nav id="desktopMenu" class="hidden items-center gap-6 whitespace-nowrap lg:flex xl:gap-9">
                    <a href="{{ route('home') }}"
                        class="relative text-sm font-bold {{ Route::is('home') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }}">
                        خانه
                    </a>

                    <a href="{{ route('product.index') }}"
                        class="relative text-sm {{ Route::is('product.*') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }} transition-colors">
                        محصولات
                    </a>

                    <a href="{{ route('category.index') }}"
                        class="relative text-sm {{ Route::is('category.*') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }} transition-colors">
                        دسته‌بندی‌ها
                    </a>

                    <a href="{{ route('contactUs.create') }}"
                        class="relative text-sm {{ Route::is('contactUs.*') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }} transition-colors">
                        تماس با ما
                    </a>

                    <a href="{{ route('aboutUs.clientList') }}"
                        class="relative text-sm {{ Route::is('aboutUs.*') ? 'text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]' : 'text-black' }} transition-colors">
                        درباره ما
                    </a>
                    {{-- <a href="{{ route('home') }}" class="relative text-sm font-semibold text-[#1b4035] after:absolute after:-bottom-3 after:right-0 after:h-0.5 after:w-full after:bg-[#d8a77b]">خانه</a>
                    <a href="{{ route('product.index') }}" class="text-sm text-white transition-colors hover:text-[#1b4035]">محصولات</a>
                    <a href="{{ route('category.index') }}" class="text-sm text-white transition-colors hover:text-[#1b4035]">دسته‌بندی‌ها</a>
                    <a href="{{ route('contactUs.create') }}" class="text-sm text-white transition-colors hover:text-[#1b4035]">تماس با ما</a>
                    <a href="{{ route('aboutUs.clientList') }}" class="text-sm text-white transition-colors hover:text-[#1b4035]">درباره ما</a> --}}
                </nav>

                <!-- Header actions: existing search, account and cart functionality retained -->
                <div id="herobutton" class="flex shrink-0 items-center gap-3 md:gap-5 {{ Route::is('home') ? 'text-gray-600 md:text-white' : 'text-black' }}">
                    <form action="{{ route('search.page') }}" method="GET" class="hidden h-10 w-40 items-center cursor-pointer rounded-full border border-[#E6E7DF] bg-white/70 px-3 transition-all duration-300 focus-within:border-[#1E3F34] focus-within:bg-white focus-within:shadow-sm xl:w-56 md:flex">
                       
                        <input type="text" name="title" class="w-full min-w-0 bg-transparent text-xs text-[#263C32] outline-none placeholder:text-[#92988F]" placeholder="دنبال چی می‌گردی؟">
                        <button type="submit" class="flex size-7 shrink-0 items-center justify-center rounded-full text-[#1E3F34] transition hover:bg-[#E9EEE9]" aria-label="جستجو">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5 fill-current"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 0 0 0 288z"/></svg>
                        </button>
                    </form>
                    <button type="button" class="flex items-center justify-center rounded-full transition hover:bg-white/50 md:hidden" onclick="search_pupup('open')" aria-label="جستجو">
                        {{-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5 fill-current"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 0 0 0 288z"/></svg> --}}
                        <svg class="size-6 text-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                        </svg>

                    </button>

                    <div class="group relative block cursor-pointer" onclick="account_pupup('open')">
                        {{-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-6 fill-current"><path d="M304 128a80 80 0 1 0 -160 0 80 80 0 0 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 0 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/></svg> --}}
                        <svg class="size-8 text-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="1.5" d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>

                        <div id="account_pupup_item" class="invisible absolute left-0 top-8 z-[60] w-52 rounded-xl bg-white p-3 opacity-0 shadow-lg transition-all duration-300 group-hover:visible group-hover:opacity-100">
                            <a @if (!Auth::check()) href="{{ route('login') }}" @else href="{{ route('user.profile') }}" @endif class="flex w-full items-center gap-4 rounded-lg px-4 py-2 text-sm text-[#5b5c75] hover:bg-[#F9FAFC]">
                                {{-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-5 fill-current"><path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 0 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/></svg> --}}
                                 <svg class="size-8 text-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="1.5" d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                                @if (!Auth::check()) ورود به حساب @else حساب کاربری @endif
                            </a>
                            @if (Auth::check())
                                <a href="{{ route('logout') }}" class="flex w-full items-center gap-4 rounded-lg px-4 py-2 text-sm text-red-500 hover:bg-[#F9FAFC]">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="w-4 fill-current"><path d="M19 10l-6-5v3H6v4h7v3l6-5zM3 3h8V1H3c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H3V3z"/></svg>
                                    خروج
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="relative @if(Route::is('checkout')) hidden @endif">
                        <button type="button" class="relative block cursor-pointer" id="orderBasket" aria-label="سبد خرید">
                            <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
                            </svg>
                            <span class="absolute -right-2 -top-2 flex size-4 items-center justify-center rounded-full bg-rose-400 text-[9px] text-white"></span>
                        </button>
                        <div class="invisible absolute left-0 top-full z-[60] w-80 opacity-0 transition-all duration-300 hover:visible hover:opacity-100">
                            <div class="translate-y-2.5 rounded-xl border border-gray-200 bg-white pb-1.5 pl-0.5 pr-3 pt-3 shadow-lg">
                                <div class="parentHeaderCarts flex max-h-[300px] w-full flex-col gap-2 overflow-y-auto pl-3" style="scrollbar-width: thin;"></div>
                                <div class="mt-1.5 hidden w-full text-end" id="cartLink">
                                    <a href="{{ route('cart.list') }}" class="pl-2.5 text-sm font-bold text-blue-500">مشاهده سبد خرید</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Existing mobile navigation structure and routes -->
        <div id="hamburgerMenu" class="invisible fixed right-0 top-0 z-[70] h-dvh w-full bg-black/50 opacity-0 transition-all duration-300 lg:hidden" onclick="hamburger_menu('close')">
            <div class="relative flex h-dvh w-2/3 translate-x-full flex-col items-center bg-white transition-all duration-300 ease-in-out" onclick="event.stopPropagation()">
                <div class="flex h-20 w-11/12 items-center justify-center">
                    <a href="{{ route('home') }}" class="flex h-full w-2/3 items-center justify-center">
                        <img src="{{ asset('storage/' . ( isset($setting['logo']) ? $setting['logo'] : 'default.png' )) }}" alt="شهر پشم" class="h-full w-full object-contain">
                    </a>
                    <button type="button" onclick="hamburger_menu('close')" class="absolute left-4 top-6 text-2xl" aria-label="بستن منو">×</button>
                </div>
                <nav class="flex w-11/12 flex-col gap-3">
                    <a href="{{ route('home') }}" class="w-full rounded-xl bg-[#1b4035] px-4 py-3 font-bold text-white">صفحه اصلی</a>
                    <a href="{{ route('product.index') }}" class="w-full rounded-xl bg-[#1b4035] px-4 py-3 font-bold text-white">محصولات</a>
                    <a href="{{ route('category.index') }}" class="w-full rounded-xl bg-[#1b4035] px-4 py-3 font-bold text-white">دسته‌بندی‌ها</a>
                    <a href="{{ route('contactUs.create') }}" class="w-full rounded-xl bg-[#1b4035] px-4 py-3 font-bold text-white">تماس با ما</a>
                    <a href="{{ route('aboutUs.clientList') }}" class="w-full rounded-xl bg-[#1b4035] px-4 py-3 font-bold text-white">درباره ما</a>
                </nav>
            </div>
        </div>

        <!-- Existing mobile search popup -->
        <div id="search_pupup_item_close" class="invisible fixed right-0 top-0 z-[80] h-dvh w-full bg-black/50 opacity-0 transition-all duration-300" onclick="search_pupup('close')"></div>
        <div id="search_pupup_item" class="fixed right-0 top-0 z-[90] flex h-0 w-full items-start justify-center overflow-y-hidden bg-white transition-all duration-300">
            <div class="flex w-11/12 items-center justify-between pt-6 max-sm:flex-col max-sm:items-start max-sm:gap-4">
                <button type="button" onclick="search_pupup('close')" class="cursor-pointer text-2xl text-gray-700" aria-label="بستن جستجو">×</button>
                <form action="{{ route('search.page') }}" method="GET" class="flex w-10/12 items-center justify-center max-sm:w-full">
                    @csrf
                    <div class="flex w-full items-center justify-between rounded-lg bg-white px-4 py-2 shadow-md">
                        <input type="text" name="title" class="h-full w-full text-sm outline-none" placeholder="جستجو">
                        <button type="submit" class="flex size-10 cursor-pointer items-center justify-center" aria-label="جستجو">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-4 fill-[#929391]"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 0 0 0 288z"/></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div id="account_pupup_close" class="invisible fixed right-0 top-0 z-[55] h-dvh w-full opacity-0 transition-all duration-300" onclick="account_pupup('close')"></div>
    </header>

 

@if(Route::is('home'))
<script>
    const header = document.getElementById('mainHeader');
    const desktopMenu = document.getElementById('desktopMenu');
    const herobutton = document.getElementById('herobutton');
    const mobileLinks = desktopMenu ? desktopMenu.querySelectorAll('a') : [];

    function updateHeaderOnScroll() {
        if (window.scrollY > 50) {
            header.classList.add('bg-white/90', 'backdrop-blur-xl', 'shadow-md');
            header.classList.remove('bg-transparent');

            mobileLinks.forEach(link => {
                link.classList.remove('text-white');
                link.classList.add('text-[#1b4035]');
            });

            herobutton.classList.remove('md:text-white');
            herobutton.classList.add('text-gray-600');

        } else {
            header.classList.remove('bg-white/90', 'backdrop-blur-xl', 'shadow-md');
            header.classList.add('bg-transparent');

            mobileLinks.forEach((link, index) => {
                if (index > 0) {
                    link.classList.add('text-white');
                    link.classList.remove('text-[#1b4035]');
                }
            });

            herobutton.classList.remove('text-gray-600');
            herobutton.classList.add('md:text-white');
        }
    }

    window.addEventListener('scroll', updateHeaderOnScroll);
    updateHeaderOnScroll();
</script>
@endif