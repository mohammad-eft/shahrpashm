<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <link rel="shortcut icon" href="{{ asset('img/faveicon.png') }}" type="image/x-icon">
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
    <header class="w-full flex flex-col justify-start items-center">
        <a href="{{ $setting['topBannerLink'] }}" class="w-full justify-center items-center hidden lg:flex"
            id="topBanner">
            <img src="{{ asset('storage/' . $setting['topBanner']) }}" class="w-full max-h-20 object-cover"
                alt="">
        </a>
        <div class="w-full bg-white fixed top-0 right-0 z-2 transition-all duration-300" id="headerMenu">
            <section class="max-w-[1800px] w-11/12 mx-auto flex flex-col gap-0 justify-start items-center bg-white">
                <div class="w-full min-h-[62px] flex justify-between gap-3 items-center py-2 lg:py-2">
                    <div class="w-7 h-5 flex flex-col items-start justify-between lg:hidden" id="openHamburgerMenu">
                        <span class="w-full h-0.5 bg-black rounded-full"></span>
                        <span class="w-full h-0.5 bg-black rounded-full"></span>
                        <span class="w-full h-0.5 bg-black rounded-full"></span>
                    </div>
                    <a href="{{ route('home') }}"
                        class="hidden xl:w-[13%] lg:w-[12%] max-lg:w-1/3 h-12 lg:flex lg:justify-start justify-center items-center shrink-0">
                        {{-- <img src="{{ asset('storage/' . $setting['logo']) }}" alt="" class="w-40"> --}}
                        <img src="{{ asset('storage/' . $setting['logo']) }}"
                        alt="شهرپشم"
                        class="w-20 h-12 object-contain">
                    </a>

                    <ul class="h-full flex flex-1 gap-4 lg:gap-5 xl:gap-8 justify-center items-center max-lg:hidden whitespace-nowrap">
                        <li>
                            <a href="{{ route('home') }}"
                                class="flex justify-center flex-col items-center cursor-pointer py-1 group transition-all duration-300">
                                <span class="text-(--primary-text-color)">خانه</span>
                                <div
                                    class="rounded-md group-hover:w-full @if (Route::is('home')) w-full @else w-0 @endif bg-(--pastel-pink) h-[2px] transition-all duration-300">
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('product.index') }}"
                                class="flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                                <span class="text-(--primary-text-color)">محصولات</span>
                                <div
                                    class="rounded-md group-hover:w-full @if (Route::is('product.index')) w-full @else w-0 @endif bg-(--pastel-pink) h-[2px] transition-all duration-300">
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('category.index') }}"
                                class="flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                                <span class="text-(--primary-text-color)">دسته بندی ها</span>
                                <div
                                    class="rounded-md group-hover:w-full @if (Route::is('category.index')) w-full @else w-0 @endif bg-(--pastel-pink) h-[2px] transition-all duration-300">
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contactUs.create') }}"
                                class="flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                                <span class="text-(--primary-text-color)">تماس باما</span>
                                <div
                                    class="rounded-md group-hover:w-full @if (Route::is('contactUs.*')) w-full @else w-0 @endif bg-(--pastel-pink) h-[2px] transition-all duration-300">
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('aboutUs.clientList') }}"
                                class="flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                                <span class="text-(--primary-text-color)">درباره ما</span>
                                <div
                                    class="rounded-md group-hover:w-full @if (Route::is('aboutUs.*')) w-full @else w-0 @endif bg-(--pastel-pink) h-[2px] transition-all duration-300">
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="flex items-center justify-end gap-3 lg:gap-4 shrink-0">
                        <form action="{{ route('search.page') }}" method="POST"
                            class="hidden md:flex w-40 xl:w-56 h-10 items-center rounded-full border border-[#E6E7DF] bg-[#F8F7F1] px-3 transition-all duration-300 focus-within:border-[#1E3F34] focus-within:bg-white focus-within:shadow-sm">
                            @csrf
                            <input type="text" name="title"
                                class="w-full min-w-0 bg-transparent text-xs text-[#263C32] outline-none placeholder:text-[#92988F]"
                                placeholder="دنبال چی می‌گردی؟">
                            <button type="submit" class="flex size-7 shrink-0 items-center justify-center rounded-full text-[#1E3F34] hover:bg-[#E9EEE9] transition"
                                aria-label="جستجو">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-4 fill-gray-800">
                                <path
                                    d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
                            </svg>
                            </button>
                        </form>
                        <button type="button" class="md:hidden flex size-9 items-center justify-center rounded-full hover:bg-[#F5F4EE]"
                            onclick="search_pupup('open')" aria-label="جستجو">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5 fill-[#263C32]">
                                <path d="M416 208c0 45.9-14.9 88.3-40 122.7L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 0 0 0 288z"/>
                            </svg>
                        </button>
                        <div class="block relative group cursor-pointer" onclick="account_pupup('open')">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-5">
                                <path
                                    d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                            </svg>
                            <div class="w-50 bg-white absolute top-7 left-0 p-3 invisible opacity-0 transition-all duration-400 group-hover:visible group-hover:opacity-100 z-6"
                                style="box-shadow:0 0 8px 2px #bab2b29e" id="account_pupup_item">

                                <a @if (!Auth::check()) href="{{ route('login') }}" @else href="{{ route('user.profile') }}" @endif
                                    class="w-full rounded-lg cursor-pointer px-4 py-2 hover:bg-[#F9FAFC] flex gap-5 items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-5">
                                        <!--! Font Awesome Pro 6.5.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
                                        <path
                                            d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z">
                                        </path>
                                    </svg>
                                    <span class="text-sm text-[#5b5c75]">
                                        @if (!Auth::check())
                                            ورود به حساب
                                        @else
                                            حساب کاربری
                                        @endif
                                    </span>
                                </a>
                                @if (Auth::check())
                                    <a href="{{ route('logout') }}"
                                        class="w-full rounded-lg cursor-pointer px-4 py-2 hover:bg-[#F9FAFC] flex gap-5 items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 20 20"
                                            id="entypo-log-out" class="w-4 fill-red-500">
                                            <g>
                                                <path
                                                    d="M19 10l-6-5v3H6v4h7v3l6-5zM3 3h8V1H3c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H3V3z">
                                                </path>
                                            </g>
                                        </svg>
                                        <span class="text-sm text-red-500">خروج</span>
                                    </a>
                                @endif

                            </div>
                        </div>
                        <div class="relative">
                            <button class="block relative cursor-pointer" id="orderBasket">
                                <svg class="w-6 h-6 text-[#263C32]" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.5"
                                        d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312" />
                                </svg>
                               
                                <span
                                    class="absolute text-xs size-4 -top-2 in-fa right-0 flex items-center justify-center rounded-full bg-(--discount-color) text-white"></span>
                            </button>
                            <div
                                class="absolute w-80 -left-3 top-full invisible opacity-0 transition-all duration-300 z-555">
                                <div
                                    class="rounded-xl pr-3 pl-0.5 pt-3 pb-1.5 border bg-white border-gray-300 translate-y-2.5">
                                    <div class="w-full flex flex-col gap-2 parentHeaderCarts max-h-[300px] overflow-y-auto pl-3"
                                        style="scrollbar-width: thin;">
                                        
                                    </div>
                                    <div class="w-full text-end mt-1.5 hidden" id="cartLink">
                                        <a href="{{ route('cart.list') }}"
                                            class="text-blue-500 text-sm font-bold pl-2.5">مشاهده سبد خرید</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                      
                    </div>
                </div>
              
            </section>
        </div>

        <!-- hamburger_menu_item -->
        <div class="w-full h-dvh bg-black/50 invisible opacity-0 fixed top-0 right-0 transition_normal lg:hidden z-3"
            id="hamburgerMenu">
            <div
                class="w-2/3 bg-white h-dvh flex flex-col justify-start items-center relative transition-all duration-300 z-3 lg:hidden ease-in-out translate-x-full">
                <div class="w-11/12 h-full flex flex-col gap-6 justify-start items-start relative">
                    <div class="w-full h-20 flex gap-3 justify-center items-center">
                        <a href="{{ route('home') }}" class="w-2/3 h-full">

                            <img src="{{ asset('storage/' . $setting['logo']) }}" alt=""
                                class="w-full h-full">
                        </a>
                    </div>
                    <div onclick="hamburger_menu('close')" class="hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-7">
                            <path
                                d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />
                        </svg>
                    </div>
                    <!-- item -->
                    <div class="w-full flex flex-col gap-2 justify-start items-center">
                        <a href="{{ route('home') }}"
                            class="w-full py-2 bg-(--green-btn) rounded-xl gradient_item flex gap-3 justify-start items-center px-4">

                            <span class="xl:text-lg text-white font-bold">صفحه اصلی</span>
                        </a>
                        <a href="{{ route('product.index') }}"
                            class="w-full py-2 bg-(--green-btn) rounded-xl gradient_item flex gap-3 justify-start items-center px-4">
                            <span class="xl:text-lg text-white font-bold"> محصولات</span>
                        </a>
                        <a href="{{ route('category.index') }}"
                            class="w-full py-2 bg-(--green-btn) rounded-xl gradient_item flex gap-3 justify-start items-center px-4">
                            <span class="xl:text-lg text-white font-bold"> دسته بندی ها</span>
                        </a>
                        <a href="{{ route('contactUs.create') }}"
                            class="w-full py-2 bg-(--green-btn) rounded-xl gradient_item flex gap-3 justify-start items-center px-4">
                            <span class="xl:text-lg text-white font-bold">تماس باما</span>
                        </a>
                        <a href="{{ route('aboutUs.clientList') }}"
                            class="w-full py-2 bg-(--green-btn) rounded-xl gradient_item flex gap-3 justify-start items-center px-4">
                            <span class="xl:text-lg text-white font-bold">درباره ما</span>
                        </a>

                    </div>
                    <!-- item -->
                </div>
            </div>
        </div>
        <!-- hamburger_menu_item -->


        {{--        search_item --}}
        <div class="w-full h-dvh bg-black/50 fixed top-0 right-0 z-1111 invisible opacity-0 transition-all duration-400"
            onclick="search_pupup('close')" id="search_pupup_item_close"></div>
        <div class="w-full h-0 bg-white fixed top-0 right-0 z-2222 flex justify-center items-start overflow-y-hidden transition-all duration-400"
            id="search_pupup_item">
            <div
                class="w-11/12 flex max-sm:flex-col max-sm:gap-4 justify-between max-sm:justify-start items-center max-sm:items-start lg:pt-10 pt-6">
                <div class="1/12 h-full" onclick="search_pupup('close')">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                        class="lg:size-7 size-5 fill-gray-800 cursor-pointer">
                        <path
                            d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z" />
                    </svg>
                </div>
                <form action="{{ route('search.page') }}" method="POST"
                    class="w-10/12 max-sm:w-full flex justify-center items-center">
                    @csrf
                    <div
                        class="w-full py-2 flex justify-between items-center px-4 max-sm:px-2 cart_shdow bg-white rounded-lg">
                        <input type="text" name="title" class="outline-none w-full h-full max-sm:text-[15px]"
                            placeholder="جستجو">
                        <button class="cursor-pointer size-10 flex justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                class="sm:size-5 size-4 fill-[#929391]">
                                <path
                                    d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
                            </svg>
                        </button>
                    </div>
                </form>

            </div>
        </div>
        {{--        search_item --}}
        {{--        account_pupup_close --}}
        <div class="w-full h-dvh fixed top-0 right-0 z-1 invisible opacity-0 transition-all duration-400"
            onclick="account_pupup('close')" id="account_pupup_close"></div>
        {{--        account_pupup_close --}}
    </header>
    