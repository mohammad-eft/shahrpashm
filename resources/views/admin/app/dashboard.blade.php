<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ url('css/style.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('css/MultiSelect.css') }}" type="text/css">
    <title>@yield('title')</title>
    <link rel="shortcut icon" href="{{ asset('logo/faveicon.png') }}" type="image/x-icon">
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <link rel="stylesheet" href="{{ url('css/jodit.css') }}" type="text/css">
    <script src="{{ asset('js/jodit.js') }}"></script>
    <script>
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
        let imgPath = "{{ asset('storage/') }}/"
        let flag = "{{ Auth::check() }}"
        let userId = null;
        let user = null
        let routeIsCart = "{{ Route::is('cart.list') }}"
        if (flag) {
            userId = "{{ Auth::id() }}"
            user = "{{ Auth::user() }}"
        }
    </script>

</head>

<body>
    <div class="2xl:container mx-auto flex flex-row">
        <div class="lg:hidden fixed top-0 right-0 p-3 z-40 w-full bg-white flex justify-between items-center">
            <button type="button" onclick="responsive_menu('open')" aria-label="باز کردن منو"
                class="group size-11 flex items-center justify-center
               rounded-xl border border-gray-200 bg-white/90 backdrop-blur-md shadow-md
               transition-all duration-300 cursor-pointer
               hover:shadow-lg hover:border-(--primary-text-color)
               active:scale-90
               focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-400">
                <span class="flex flex-col items-start gap-[5px] w-6">
                    <span
                        class="h-0.5 w-full rounded-full bg-gray-800 transition-all duration-300 group-hover:bg-(--primary-text-color)"></span>
                    <span
                        class="h-0.5 w-4/5 rounded-full bg-gray-800 transition-all duration-300 group-hover:w-full group-hover:bg-(--primary-text-color)"></span>
                    <span
                        class="h-0.5 w-3/5 rounded-full bg-gray-800 transition-all duration-300 group-hover:w-full group-hover:bg-(--primary-text-color)"></span>
                </span>
            </button>
            <a href="{{ route('home') }}" class="right-0 mr-[15px]">

                <img src="{{ isset($setting['logo']) ? asset('storage/' . $setting['logo']) : asset('storage/default.png') }}"
                    alt="" class="w-24 h-auto">

            </a>
        </div>
        <div class="hidden lg:block lg:w-[265px] bg-[#1E3F34] fixed right-0 top-0 h-dvh px-5">
            <div class="flex justify-center py-5 border-b-1 border-[darkslategray]" id="desktopLogoBox">
                <a href="{{ route('home') }}" class="bg-white rounded-lg max-h-20">
                    <img class="w-full h-auto max-h-20"
                        src="{{ isset($setting['logo']) ? asset('storage/' . $setting['logo']) : asset('storage/default.png') }}"
                        alt="Logo">
                </a>
            </div>
            {{-- <hr class="text-[darkslategray] mt-2.5"> --}}
            <div class="pb-3 overflow-y-auto flex flex-col gap-3" style="scrollbar-width: none;" id="desktopMenu">
                <div class="pt-3">
                    <div class="flex items-center gap-3 px-3 text-white">
                        <a href="{{ route('home') }}"
                            class="flex items-center gap-2.5 w-full py-1
                            @if (Route::is('home')) text-[#FF0000] @endif">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9"/><path d="M9 20v-6h6v6"/></svg>

                            <span>خانه</span>
                        </a>
                    </div>
                </div>
                <div class="pb-3">
                    <div class="flex items-center gap-3 px-3 text-white">
                        <a href="{{ route('user.profile') }}"
                            class="flex items-center gap-2.5 w-full py-1
                            @if (Route::is('user.profile')) text-[#FF0000] @endif">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>

                            <span>حساب کاربری</span>
                        </a>
                    </div>
                </div>
                <div class="pb-3">
                    <div class="flex items-center gap-3 px-3 text-white">
                        <a href="{{ route('favoriteProduct.list') }}"
                            class="flex items-center gap-2.5 w-full py-1
                            @if (Route::is('favoriteProduct.list')) text-[#FF0000] @endif">
                            <svg
                                class="favorite-icon size-5 fill-red-500 stroke-white"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>

                            <span> محصولات پسندیده </span>
                        </a>
                    </div>
                </div>

                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('setting.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('setting.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end">تنظیمات</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/><path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/></svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('setting.*')) max-h-100 @else max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.headerSettings') }}"
                                    class="py-1 @if (Route::is('setting.headerSettings')) text-[#FF0000] @endif">تنظیمات
                                    هدر و هیرو</a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.packSetting') }}"
                                    class="py-1 @if (Route::is('setting.packSetting')) text-[#FF0000] @endif">تنظیمات پک
                                    ها</a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.bannerSettings') }}"
                                    class="py-1 @if (Route::is('setting.bannerSettings')) text-[#FF0000] @endif">تنظیمات
                                    بنر ها</a>
                            </li>
                            {{-- <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.cardSettings') }}"
                                    class="py-1 @if (Route::is('setting.cardSettings')) text-[#FF0000] @endif">تنظیمات
                                    کارت ها</a>
                            </li> --}}
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.serviceSettings') }}"
                                    class="py-1 @if (Route::is('setting.serviceSettings')) text-[#FF0000] @endif">تنظیمات
                                    خدمات</a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.footerSettings') }}"
                                    class="py-1 @if (Route::is('setting.footerSettings')) text-[#FF0000] @endif">تنظیمات
                                    فوتر</a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.shippingSetting') }}"
                                    class="py-1 @if (Route::is('setting.shippingSetting')) text-[#FF0000] @endif">تنظیمات
                                    هزینه
                                    ارسال</a>
                            </li>
                            @can('access', ['staticUser'])
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('staticUser.create') }}"
                                        class="py-1 @if (Route::is('staticUser.create')) text-[#FF0000] @endif"> ایجاد نظرات
                                        مشتریان </a>
                                </li>
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('staticUser.list') }}"
                                        class="py-1 @if (Route::is('staticUser.list')) text-[#FF0000] @endif"> لیست نظرات
                                        مشتریان </a>
                                </li>
                            @endcan



<!-- story_create
story_list
story_media_create
story_media_list -->
                        </ul>
                    </div>
                </div>
                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('pack.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('pack.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end">پک های محصول</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5 fill-white">
                                <path
                                    d="M64 80c0-26.5 21.5-48 48-48h80c17.7 0 33.6 7.1 45.3 19.7L248.3 64H400c26.5 0 48 21.5 48 48v32H64V80z" />
                                <path
                                    d="M64 160v272c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48V160H64zm48 64h288v208H112V224zm40 40c-13.3 0-24 10.7-24 24s10.7 24 24 24h208c13.3 0 24-10.7 24-24s-10.7-24-24-24H152z" />
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('pack.*')) max-h-100 
                                    @else
                                        max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('pack.create') }}"
                                    class="py-1 @if (Route::is('pack.create')) text-[#FF0000] @endif">ایجاد پک</a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('pack.list') }}"
                                    class="py-1 @if (Route::is('pack.list')) text-[#FF0000] @endif">نمایش همه پک
                                    ها</a>
                            </li>
                        </ul>
                    </div>
                </div>
                @can('access', ['create_category', 'list_category'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('category.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('category.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">دسته بندی ها</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M3 4h8v7H3zM13 4h8v7h-8zM3 13h8v7H3zM13 13h8v7h-8z"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('category.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_category'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('category.create') }}"
                                            class="py-1 @if (Route::is('category.create')) text-[#FF0000] @endif">ایجاد دسته
                                            جدید</a>
                                    </li>
                                @endcan
                                @can('access', ['list_category'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('category.adminIndex') }}"
                                            class="py-1 @if (Route::is('category.adminIndex')) text-[#FF0000] @endif">لیست دسته
                                            بندی ها</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('main_story.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('main_story.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end"> استوری ها </span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"> <rect x="5" y="2.5" width="14" height="19" rx="4"/> <path d="M10 8.5v7l5-3.5z" fill="white" stroke="none"/> <path d="M2.5 7v10M21.5 7v10"/> </svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('main_story.*')) max-h-100 @else max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('main_story.create') }}"
                                    class="py-1 @if (Route::is('main_story.create')) text-[#FF0000] @endif">  ایجاد استوری  </a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('main_story.index') }}"
                                    class="py-1 @if (Route::is('main_story.index')) text-[#FF0000] @endif">  لیست استوری ها  </a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('story.create') }}"
                                    class="py-1 @if (Route::is('story.create')) text-[#FF0000] @endif">  ایجاد محتوا برای استوری  </a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('story.index') }}"
                                    class="py-1 @if (Route::is('story.index')) text-[#FF0000] @endif">  لیست محتوای استوری ها  </a>
                            </li>
                        </ul>
                    </div>
                </div>
                @can('access', ['create_product', 'list_product'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('product.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('product.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">محصولات</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="m3 8 2-5h14l2 5"/><path d="M4 8v12h16V8"/><path d="M4 8h16"/><path d="M9 20v-6h6v6"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('product.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_product'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('product.create') }}"
                                            class="py-1 @if (Route::is('product.create')) text-[#FF0000] @endif">ایجاد محصول
                                            جدید</a>
                                    </li>
                                @endcan
                                @can('access', ['list_product'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('product.adminIndex') }}"
                                            class="py-1 @if (Route::is('product.adminIndex')) text-[#FF0000] @endif">لیست
                                            محصولات</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                @can('access', ['create_product', 'list_product'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('discuntCode.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('discuntCode.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">کد تخفیف</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"> <line x1="19" y1="5" x2="5" y2="19"></line> <circle cx="7" cy="7" r="2"></circle> <circle cx="17" cy="17" r="2"></circle></svg>                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('discuntCode.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_product'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('discuntCode.create') }}"
                                            class="py-1 @if (Route::is('discuntCode.create')) text-[#FF0000] @endif">ایجاد کد تخفیف
                                            جدید</a>
                                    </li>
                                @endcan
                                @can('access', ['list_product'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('discuntCode.list') }}"
                                            class="py-1 @if (Route::is('discuntCode.list')) text-[#FF0000] @endif">لیست
                                            کد تخفیف</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                @can('access', ['create_brand', 'list_brand'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('brand.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('brand.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">برند</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="m12 3 2.2 5.5L20 11l-5.8 2.5L12 19l-2.2-5.5L4 11l5.8-2.5L12 3Z"/><path d="m19 16 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('brand.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_brand'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('brand.create') }}"
                                            class="py-1 @if (Route::is('brand.create')) text-[#FF0000] @endif">ایجاد برند
                                            جدید</a>
                                    </li>
                                @endcan
                                @can('access', ['list_brand'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('brand.list') }}"
                                            class="py-1 @if (Route::is('brand.list')) text-[#FF0000] @endif">لیست
                                            برند ها</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('order.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('order.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end">سفارشات</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h7"/></svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('order.*')) max-h-100 @else max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">
                            @can('access', ['list_order'])
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('order.index') }}"
                                        class="py-1 @if (Route::is('order.index')) text-[#FF0000] @endif">لیست
                                        سفارشات</a>
                                </li>
                            @endcan
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('order.userOrders') }}"
                                    class="py-1 @if (Route::is('order.userOrders')) text-[#FF0000] @endif">لیست
                                    سفارشات من</a>
                            </li>
                        </ul>
                    </div>
                </div>
                @can('access', ['create_user', 'list_user'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('user.*') && !Route::is('user.profile')) bg-[#383c4d] @endif">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('user.*') && !Route::is('user.profile')) rotate-180 @endif">

                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>

                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">کاربران</span>

                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5.5a3.5 3.5 0 0 1 0 6.8M18 14a5.5 5.5 0 0 1 3.5 5"/></svg>
                            </div>
                        </div>

                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('user.*') && !Route::is('user.profile')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_user'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>

                                        <a href="{{ route('user.create_user') }}"
                                            class="py-1 @if (Route::is('user.create_user')) text-[#FF0000] @endif">
                                            ایجاد کاربر جدید
                                        </a>
                                    </li>
                                @endcan
                                @can('access', ['list_user'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>

                                        <a href="{{ route('user.list') }}"
                                            class="py-1 @if (Route::is('user.list')) text-[#FF0000] @endif">
                                            لیست کاربران
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>

                    </div>
                @endcan
                @can('access', ['create_role', 'list_role'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('role.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('role.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">نقش</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M12 3 20 7v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4Z"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('role.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_role'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('role.create') }}"
                                            class="py-1 @if (Route::is('role.create')) text-[#FF0000] @endif">ایجاد
                                            نقش</a>
                                    </li>
                                @endcan
                                @can('access', ['list_role'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('role.list') }}"
                                            class="py-1 @if (Route::is('role.list')) text-[#FF0000] @endif">لیست نقش</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                @can('access', ['aboutUs'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('aboutUs.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('aboutUs.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">درباره ما</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 4.2 1.8c-1.2 1-1.7 1.3-1.7 2.7M12 17h.01"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('aboutUs.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">

                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('aboutUs.create_edit') }}"
                                        class="py-1 @if (Route::is('aboutUs.create_edit')) text-[#FF0000] @endif">ایجاد
                                        درباره ما</a>
                                </li>
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('aboutUs.list') }}"
                                        class="py-1 @if (Route::is('aboutUs.list')) text-[#FF0000] @endif">درباره
                                        ما</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endcan

                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('contactUs.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('contactUs.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end">ارتباط با ما</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M4 5h16v12H8l-4 3V5Z"/><path d="M8 9h8M8 13h5"/></svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('contactUs.*')) max-h-100 @else max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">

                            @can('access', ['all_ticket_list'])
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('contactUs.list') }}"
                                        class="py-1 @if (Route::is('contactUs.list')) text-[#FF0000] @endif">لیست تیکت
                                        ها</a>
                                </li>
                            @endcan
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('contactUs.create') }}"
                                    class="py-1 @if (Route::is('contactUs.create')) text-[#FF0000] @endif">فرم ارتباط
                                    با
                                    ما</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- ===== دکمه خروج ===== -->
                <div class="mt-6 pt-4 border-t border-[#28303D]">
                    <a href="{{ route('user.logout')}}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/5 shadow-sm text-[#dc2626] hover:text-[#ff4444] transition-all">
                        <svg class="size-5 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
                        <span class="font-medium">خروج از حساب</span>
                    </a>
                </div>

            </div>
        </div>
        <!-- responsive menu -->
        <div class="lg:hidden flex fixed z-1000 -right-full w-full h-dvh transition-all duration-500 bg-[#0D0E12]/50"
            id="menu">
            <div class="responsive-menu-shadow w-2/3 md:w-5/12 h-dvh flex flex-col overflow-hidden px-5 pt-10 bg-[#0D0E12]">
                <div class="relative" onclick="responsive_menu('close')">
                    <button
                        class="absolute -top-7 left-0 w-5 h-5 flex flex-col justify-center items-center cursor-pointer">
                        <span class="w-full h-[1.5px] bg-white rotate-45 translate-y-1/2"></span>
                        <span class="w-full h-[1.5px] bg-white -rotate-45 -translate-y-1/2"></span>
                    </button>
                </div>
                <div class="flex justify-center flex-shrink-0 border-b-1 border-[darkslategray] pb-3.5" id="mobileLogoBox">
                    <a href="{{ route('home') }}" class="bg-white rounded-lg">

                        <img src="{{ isset($setting['logo']) ? asset('storage/' . $setting['logo']) : asset('storage/default.png') }}"
                            alt="" class="w-full h-auto max-h-15">

                    </a>
                </div>
                <div class="pb-5 flex-1 min-h-0 overflow-y-auto flex flex-col gap-3" id="mobileMenuList"
                    style="scrollbar-width: none;">
                    <div class="pt-3">
                    <div class="flex items-center gap-3 px-3 text-white">
                        <a href="{{ route('home') }}"
                            class="flex items-center gap-2.5 w-full py-1
                            @if (Route::is('home')) text-[#FF0000] @endif">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9"/><path d="M9 20v-6h6v6"/></svg>

                            <span>خانه</span>
                        </a>
                    </div>
                </div>
                <div class="pb-3">
                    <div class="flex items-center gap-3 px-3 text-white">
                        <a href="{{ route('user.profile') }}"
                            class="flex items-center gap-2.5 w-full py-1
                            @if (Route::is('user.profile')) text-[#FF0000] @endif">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>

                            <span>حساب کاربری</span>
                        </a>
                    </div>
                </div>
                <div class="pb-3">
                    <div class="flex items-center gap-3 px-3 text-white">
                        <a href="{{ route('favoriteProduct.list') }}"
                            class="flex items-center gap-2.5 w-full py-1
                            @if (Route::is('favoriteProduct.list')) text-[#FF0000] @endif">
                            <svg
                                class="favorite-icon size-5 fill-red-500 stroke-white"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>

                            <span> محصولات پسندیده </span>
                        </a>
                    </div>
                </div>

                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('setting.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('setting.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end">تنظیمات</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/><path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/></svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('setting.*')) max-h-100 @else max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.headerSettings') }}"
                                    class="py-1 @if (Route::is('setting.headerSettings')) text-[#FF0000] @endif">تنظیمات
                                    هدر و هیرو</a>
                            </li>
                            <!--<li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">-->
                            <!--    <span class="size-1 bg-white rounded-sm"></span>-->
                            <!--    <a href="{{ route('setting.packSetting') }}"-->
                            <!--        class="py-1 @if (Route::is('setting.packSetting'))
text-[#FF0000]
@endif">تنظیمات پک ها</a>-->
                            <!--</li>-->
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.bannerSettings') }}"
                                    class="py-1 @if (Route::is('setting.bannerSettings')) text-[#FF0000] @endif">تنظیمات
                                    بنر ها</a>
                            </li>
                            {{-- <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.cardSettings') }}"
                                    class="py-1 @if (Route::is('setting.cardSettings')) text-[#FF0000] @endif">تنظیمات
                                    کارت ها</a>
                            </li> --}}
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.serviceSettings') }}"
                                    class="py-1 @if (Route::is('setting.serviceSettings')) text-[#FF0000] @endif">تنظیمات
                                    خدمات</a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.footerSettings') }}"
                                    class="py-1 @if (Route::is('setting.footerSettings')) text-[#FF0000] @endif">تنظیمات
                                    فوتر</a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('setting.shippingSetting') }}"
                                    class="py-1 @if (Route::is('setting.shippingSetting')) text-[#FF0000] @endif">تنظیمات
                                    هزینه
                                    ارسال</a>
                            </li>
                            @can('access',['staticUser'])
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('staticUser.create') }}"
                                        class="py-1 @if (Route::is('staticUser.create')) text-[#FF0000] @endif"> ایجاد نظرات مشتریان </a>
                                </li>
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('staticUser.list') }}"
                                        class="py-1 @if (Route::is('staticUser.list')) text-[#FF0000] @endif"> لیست نظرات مشتریان  </a>
                                </li>
                            @endcan



<!-- story_create
story_list
story_media_create
story_media_list -->
                        </ul>
                    </div>
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('pack.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('pack.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">پک های محصول</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                    class="size-5 fill-white">
                                    <path
                                        d="M256 0c17 0 33.6 1.7 49.8 4.8c7.9 1.5 21.8 6.1 29.4 20.1c2 3.7 3.6 7.6 4.6 11.8l9.3 38.5C350.5 81 360.3 86.7 366 85l38-11.2c4-1.2 8.1-1.8 12.2-1.9c16.1-.5 27 9.4 32.3 15.4c22.1 25.1 39.1 54.6 49.9 86.3c2.6 7.6 5.6 21.8-2.7 35.4c-2.2 3.6-4.9 7-8 10L459 246.3c-4.2 4-4.2 15.5 0 19.5l28.7 27.3c3.1 3 5.8 6.4 8 10c8.2 13.6 5.2 27.8 2.7 35.4c-10.8 31.7-27.8 61.1-49.9 86.3c-5.3 6-16.3 15.9-32.3 15.4c-4.1-.1-8.2-.8-12.2-1.9L366 427c-5.7-1.7-15.5 4-16.9 9.8l-9.3 38.5c-1 4.2-2.6 8.2-4.6 11.8c-7.7 14-21.6 18.5-29.4 20.1C289.6 510.3 273 512 256 512s-33.6-1.7-49.8-4.8c-7.9-1.5-21.8-6.1-29.4-20.1c-2-3.7-3.6-7.6-4.6-11.8l-9.3-38.5c-1.4-5.8-11.2-11.5-16.9-9.8l-38 11.2c-4 1.2-8.1 1.8-12.2 1.9c-16.1 .5-27-9.4-32.3-15.4c-22-25.1-39.1-54.6-49.9-86.3c-2.6-7.6-5.6-21.8 2.7-35.4c2.2-3.6 4.9-7 8-10L53 265.7c4.2-4 4.2-15.5 0-19.5L24.2 218.9c-3.1-3-5.8-6.4-8-10C8 195.3 11 181.1 13.6 173.6c10.8-31.7 27.8-61.1 49.9-86.3c5.3-6 16.3-15.9 32.3-15.4c4.1 .1 8.2 .8 12.2 1.9L146 85c5.7 1.7 15.5-4 16.9-9.8l9.3-38.5c1-4.2 2.6-8.2 4.6-11.8c7.7-14 21.6-18.5 29.4-20.1C222.4 1.7 239 0 256 0zM218.1 51.4l-8.5 35.1c-7.8 32.3-45.3 53.9-77.2 44.6L97.9 120.9c-16.5 19.3-29.5 41.7-38 65.7l26.2 24.9c24 22.8 24 66.2 0 89L59.9 325.4c8.5 24 21.5 46.4 38 65.7l34.6-10.2c31.8-9.4 69.4 12.3 77.2 44.6l8.5 35.1c24.6 4.5 51.3 4.5 75.9 0l8.5-35.1c7.8-32.3 45.3-53.9 77.2-44.6l34.6 10.2c16.5-19.3 29.5-41.7 38-65.7l-26.2-24.9c-24-22.8-24-66.2 0-89l26.2-24.9c-8.5-24-21.5-46.4-38-65.7l-34.6 10.2c-31.8 9.4-69.4-12.3-77.2-44.6l-8.5-35.1c-24.6-4.5-51.3-4.5-75.9 0zM208 256a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm48 96a96 96 0 1 1 0-192 96 96 0 1 1 0 192z" />
                                </svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('pack.*')) max-h-100
                        @else
                            max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('pack.create') }}"
                                        class="py-1 @if (Route::is('pack.create')) text-[#FF0000] @endif">ایجاد
                                        پک</a>
                                </li>
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('pack.list') }}"
                                        class="py-1 @if (Route::is('pack.list')) text-[#FF0000] @endif">لیست
                                        پک ها</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    @can('access', ['create_category', 'list_category'])
                        <div class="pb-3">
                            <div
                                class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('category.*')) bg-[#383c4d] @endif">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('category.*')) rotate-180 @endif">
                                    <path fill-rule="evenodd"
                                        d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div class="flex flex-row-reverse items-center gap-2 text-white">
                                    <span class="flex justify-end">دسته بندی ها</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                        class="size-5 fill-white">
                                        <path
                                            d="M256 0c17 0 33.6 1.7 49.8 4.8c7.9 1.5 21.8 6.1 29.4 20.1c2 3.7 3.6 7.6 4.6 11.8l9.3 38.5C350.5 81 360.3 86.7 366 85l38-11.2c4-1.2 8.1-1.8 12.2-1.9c16.1-.5 27 9.4 32.3 15.4c22.1 25.1 39.1 54.6 49.9 86.3c2.6 7.6 5.6 21.8-2.7 35.4c-2.2 3.6-4.9 7-8 10L459 246.3c-4.2 4-4.2 15.5 0 19.5l28.7 27.3c3.1 3 5.8 6.4 8 10c8.2 13.6 5.2 27.8 2.7 35.4c-10.8 31.7-27.8 61.1-49.9 86.3c-5.3 6-16.3 15.9-32.3 15.4c-4.1-.1-8.2-.8-12.2-1.9L366 427c-5.7-1.7-15.5 4-16.9 9.8l-9.3 38.5c-1 4.2-2.6 8.2-4.6 11.8c-7.7 14-21.6 18.5-29.4 20.1C289.6 510.3 273 512 256 512s-33.6-1.7-49.8-4.8c-7.9-1.5-21.8-6.1-29.4-20.1c-2-3.7-3.6-7.6-4.6-11.8l-9.3-38.5c-1.4-5.8-11.2-11.5-16.9-9.8l-38 11.2c-4 1.2-8.1 1.8-12.2 1.9c-16.1 .5-27-9.4-32.3-15.4c-22-25.1-39.1-54.6-49.9-86.3c-2.6-7.6-5.6-21.8 2.7-35.4c2.2-3.6 4.9-7 8-10L53 265.7c4.2-4 4.2-15.5 0-19.5L24.2 218.9c-3.1-3-5.8-6.4-8-10C8 195.3 11 181.1 13.6 173.6c10.8-31.7 27.8-61.1 49.9-86.3c5.3-6 16.3-15.9 32.3-15.4c4.1 .1 8.2 .8 12.2 1.9L146 85c5.7 1.7 15.5-4 16.9-9.8l9.3-38.5c1-4.2 2.6-8.2 4.6-11.8c7.7-14 21.6-18.5 29.4-20.1C222.4 1.7 239 0 256 0zM218.1 51.4l-8.5 35.1c-7.8 32.3-45.3 53.9-77.2 44.6L97.9 120.9c-16.5 19.3-29.5 41.7-38 65.7l26.2 24.9c24 22.8 24 66.2 0 89L59.9 325.4c8.5 24 21.5 46.4 38 65.7l34.6-10.2c31.8-9.4 69.4 12.3 77.2 44.6l8.5 35.1c24.6 4.5 51.3 4.5 75.9 0l8.5-35.1c7.8-32.3 45.3-53.9 77.2-44.6l34.6 10.2c16.5-19.3 29.5-41.7 38-65.7l-26.2-24.9c-24-22.8-24-66.2 0-89l26.2-24.9c-8.5-24-21.5-46.4-38-65.7l-34.6 10.2c-31.8 9.4-69.4-12.3-77.2-44.6l-8.5-35.1c-24.6-4.5-51.3-4.5-75.9 0zM208 256a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm48 96a96 96 0 1 1 0-192 96 96 0 1 1 0 192z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="overflow-y-auto transition-all duration-300 @if (Route::is('category.*')) max-h-100 @else max-h-0 @endif"
                                style="scrollbar-width: none;">
                                <ul class="gap-2.5 pr-3">
                                    @can('access', ['create_category'])
                                        <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                            <span class="size-1 bg-white rounded-sm"></span>
                                            <a href="{{ route('category.create') }}"
                                                class="py-1 @if (Route::is('category.create')) text-[#FF0000] @endif">ایجاد
                                                دسته جدید</a>
                                        </li>
                                    @endcan
                                    @can('access', ['list_category'])
                                        <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                            <span class="size-1 bg-white rounded-sm"></span>
                                            <a href="{{ route('category.adminIndex') }}"
                                                class="py-1 @if (Route::is('category.adminIndex')) text-[#FF0000] @endif">لیست
                                                دسته بندی ها</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </div>
                    @endcan
                    @can('access', ['create_product', 'list_product'])
                        <div class="pb-3">
                            <div
                                class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('product.*')) bg-[#383c4d] @endif">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('product.*')) rotate-180 @endif">
                                    <path fill-rule="evenodd"
                                        d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div class="flex flex-row-reverse items-center gap-2 text-white">
                                    <span class="flex justify-end">محصولات</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"
                                        class="size-5 fill-white">
                                        <path
                                            d="M0 185.8c0-6.4 1.6-12.7 4.7-18.3L82.4 25C90.8 9.6 106.9 0 124.5 0h391c17.6 0 33.7 9.6 42.1 25l77.7 142.4c3.1 5.6 4.7 11.9 4.7 18.3c0 21.1-17.1 38.2-38.2 38.2H576V488c0 13.3-10.7 24-24 24s-24-10.7-24-24V224H384V472c0 22.1-17.9 40-40 40H104c-22.1 0-40-17.9-40-40V224H38.2C17.1 224 0 206.9 0 185.8zM112 224v96H336V224H112zM515.5 48l-391 0L54.7 176H585.3L515.5 48zM112 464H336V368H112v96z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="overflow-y-auto transition-all duration-300 @if (Route::is('product.*')) max-h-100 @else max-h-0 @endif"
                                style="scrollbar-width: none;">
                                <ul class="gap-2.5 pr-3">
                                    @can('access', ['create_product'])
                                        <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                            <span class="size-1 bg-white rounded-sm"></span>
                                            <a href="{{ route('product.create') }}"
                                                class="py-1 @if (Route::is('product.create')) text-[#FF0000] @endif">ایجاد
                                                محصول جدید</a>
                                        </li>
                                    @endcan
                                    @can('access', ['list_product'])
                                        <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                            <span class="size-1 bg-white rounded-sm"></span>
                                            <a href="{{ route('product.adminIndex') }}"
                                                class="py-1 @if (Route::is('product.adminIndex')) text-[#FF0000] @endif">لیست
                                                محصولات</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </div>
                    @endcan
                    @can('access', ['create_brand', 'list_brand'])
                        <div class="pb-3">
                            <div
                                class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('brand.*')) bg-[#383c4d] @endif">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('brand.*')) rotate-180 @endif">
                                    <path fill-rule="evenodd"
                                        d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div class="flex flex-row-reverse items-center gap-2 text-white">
                                    <span class="flex justify-end">برند</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"
                                        class="size-5 fill-white">
                                        <path
                                            d="M0 185.8c0-6.4 1.6-12.7 4.7-18.3L82.4 25C90.8 9.6 106.9 0 124.5 0h391c17.6 0 33.7 9.6 42.1 25l77.7 142.4c3.1 5.6 4.7 11.9 4.7 18.3c0 21.1-17.1 38.2-38.2 38.2H576V488c0 13.3-10.7 24-24 24s-24-10.7-24-24V224H384V472c0 22.1-17.9 40-40 40H104c-22.1 0-40-17.9-40-40V224H38.2C17.1 224 0 206.9 0 185.8zM112 224v96H336V224H112zM515.5 48l-391 0L54.7 176H585.3L515.5 48zM112 464H336V368H112v96z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="overflow-y-auto transition-all duration-300 @if (Route::is('brand.*')) max-h-100 @else max-h-0 @endif"
                                style="scrollbar-width: none;">
                                <ul class="gap-2.5 pr-3">
                                    @can('access', ['create_brand'])
                                        <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                            <span class="size-1 bg-white rounded-sm"></span>
                                            <a href="{{ route('brand.create') }}"
                                                class="py-1 @if (Route::is('brand.create')) text-[#FF0000] @endif">ایجاد
                                                برند جدید</a>
                                        </li>
                                    @endcan
                                    @can('access', ['list_brand'])
                                        <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                            <span class="size-1 bg-white rounded-sm"></span>
                                            <a href="{{ route('brand.list') }}"
                                                class="py-1 @if (Route::is('brand.list')) text-[#FF0000] @endif">لیست
                                                برند</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </div>
                    @endcan
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('category.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('category.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">دسته بندی ها</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M3 4h8v7H3zM13 4h8v7h-8zM3 13h8v7H3zM13 13h8v7h-8z"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('category.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_category'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('category.create') }}"
                                            class="py-1 @if (Route::is('category.create')) text-[#FF0000] @endif">ایجاد دسته
                                            جدید</a>
                                    </li>
                                @endcan
                                @can('access', ['list_category'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('category.adminIndex') }}"
                                            class="py-1 @if (Route::is('category.adminIndex')) text-[#FF0000] @endif">لیست دسته
                                            بندی ها</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('main_story.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('main_story.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end"> استوری ها </span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"> <rect x="5" y="2.5" width="14" height="19" rx="4"/> <path d="M10 8.5v7l5-3.5z" fill="white" stroke="none"/> <path d="M2.5 7v10M21.5 7v10"/> </svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('main_story.*')) max-h-100 @else max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('main_story.create') }}"
                                    class="py-1 @if (Route::is('main_story.create')) text-[#FF0000] @endif">  ایجاد استوری  </a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('main_story.index') }}"
                                    class="py-1 @if (Route::is('main_story.index')) text-[#FF0000] @endif">  لیست استوری ها  </a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('story.create') }}"
                                    class="py-1 @if (Route::is('story.create')) text-[#FF0000] @endif">  ایجاد محتوا برای استوری  </a>
                            </li>
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('story.index') }}"
                                    class="py-1 @if (Route::is('story.index')) text-[#FF0000] @endif">  لیست محتوای استوری ها  </a>
                            </li>
                        </ul>
                    </div>
                </div>
                @can('access', ['create_product', 'list_product'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('product.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('product.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">محصولات</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="m3 8 2-5h14l2 5"/><path d="M4 8v12h16V8"/><path d="M4 8h16"/><path d="M9 20v-6h6v6"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('product.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_product'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('product.create') }}"
                                            class="py-1 @if (Route::is('product.create')) text-[#FF0000] @endif">ایجاد محصول
                                            جدید</a>
                                    </li>
                                @endcan
                                @can('access', ['list_product'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('product.adminIndex') }}"
                                            class="py-1 @if (Route::is('product.adminIndex')) text-[#FF0000] @endif">لیست
                                            محصولات</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                @can('access', ['create_product', 'list_product'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('discuntCode.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('discuntCode.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">کد تخفیف</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"> <line x1="19" y1="5" x2="5" y2="19"></line> <circle cx="7" cy="7" r="2"></circle> <circle cx="17" cy="17" r="2"></circle></svg>                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('discuntCode.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_product'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('discuntCode.create') }}"
                                            class="py-1 @if (Route::is('discuntCode.create')) text-[#FF0000] @endif">ایجاد کد تخفیف
                                            جدید</a>
                                    </li>
                                @endcan
                                @can('access', ['list_product'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('discuntCode.list') }}"
                                            class="py-1 @if (Route::is('discuntCode.list')) text-[#FF0000] @endif">لیست
                                            کد تخفیف</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                @can('access', ['create_brand', 'list_brand'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('brand.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('brand.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">برند</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="m12 3 2.2 5.5L20 11l-5.8 2.5L12 19l-2.2-5.5L4 11l5.8-2.5L12 3Z"/><path d="m19 16 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('brand.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_brand'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('brand.create') }}"
                                            class="py-1 @if (Route::is('brand.create')) text-[#FF0000] @endif">ایجاد برند
                                            جدید</a>
                                    </li>
                                @endcan
                                @can('access', ['list_brand'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('brand.list') }}"
                                            class="py-1 @if (Route::is('brand.list')) text-[#FF0000] @endif">لیست
                                            برند ها</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('order.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('order.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end">سفارشات</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h7"/></svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('order.*')) max-h-100 @else max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">
                            @can('access', ['list_order'])
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('order.index') }}"
                                        class="py-1 @if (Route::is('order.index')) text-[#FF0000] @endif">لیست
                                        سفارشات</a>
                                </li>
                            @endcan
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('order.userOrders') }}"
                                    class="py-1 @if (Route::is('order.userOrders')) text-[#FF0000] @endif">لیست
                                    سفارشات من</a>
                            </li>
                        </ul>
                    </div>
                </div>
                @can('access', ['create_user', 'list_user'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('user.*') && !Route::is('user.profile')) bg-[#383c4d] @endif">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('user.*') && !Route::is('user.profile')) rotate-180 @endif">

                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>

                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">کاربران</span>

                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5.5a3.5 3.5 0 0 1 0 6.8M18 14a5.5 5.5 0 0 1 3.5 5"/></svg>
                            </div>
                        </div>

                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('user.*') && !Route::is('user.profile')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_user'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>

                                        <a href="{{ route('user.create_user') }}"
                                            class="py-1 @if (Route::is('user.create_user')) text-[#FF0000] @endif">
                                            ایجاد کاربر جدید
                                        </a>
                                    </li>
                                @endcan
                                @can('access', ['list_user'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>

                                        <a href="{{ route('user.list') }}"
                                            class="py-1 @if (Route::is('user.list')) text-[#FF0000] @endif">
                                            لیست کاربران
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>

                    </div>
                @endcan
                @can('access', ['create_role', 'list_role'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('role.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('role.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">نقش</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M12 3 20 7v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4Z"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('role.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">
                                @can('access', ['create_role'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('role.create') }}"
                                            class="py-1 @if (Route::is('role.create')) text-[#FF0000] @endif">ایجاد
                                            نقش</a>
                                    </li>
                                @endcan
                                @can('access', ['list_role'])
                                    <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                        <span class="size-1 bg-white rounded-sm"></span>
                                        <a href="{{ route('role.list') }}"
                                            class="py-1 @if (Route::is('role.list')) text-[#FF0000] @endif">لیست نقش</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                @endcan
                @can('access', ['aboutUs'])
                    <div class="pb-3">
                        <div
                            class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('aboutUs.*')) bg-[#383c4d] @endif">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('aboutUs.*')) rotate-180 @endif">
                                <path fill-rule="evenodd"
                                    d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="flex flex-row-reverse items-center gap-2 text-white">
                                <span class="flex justify-end">درباره ما</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 4.2 1.8c-1.2 1-1.7 1.3-1.7 2.7M12 17h.01"/></svg>
                            </div>
                        </div>
                        <div class="overflow-y-auto transition-all duration-300 @if (Route::is('aboutUs.*')) max-h-100 @else max-h-0 @endif"
                            style="scrollbar-width: none;">
                            <ul class="gap-2.5 pr-3">

                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('aboutUs.create_edit') }}"
                                        class="py-1 @if (Route::is('aboutUs.create_edit')) text-[#FF0000] @endif">ایجاد
                                        درباره ما</a>
                                </li>
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('aboutUs.list') }}"
                                        class="py-1 @if (Route::is('aboutUs.list')) text-[#FF0000] @endif">درباره
                                        ما</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endcan

                <div class="pb-3">
                    <div
                        class="arrow-down cursor-pointer flex justify-between items-center flex-row-reverse py-1 px-3 rounded-md @if (Route::is('contactUs.*')) bg-[#383c4d] @endif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6 fill-white w-[15px] transition-all duration-300 @if (Route::is('contactUs.*')) rotate-180 @endif">
                            <path fill-rule="evenodd"
                                d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex flex-row-reverse items-center gap-2 text-white">
                            <span class="flex justify-end">ارتباط با ما</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 text-white"><path d="M4 5h16v12H8l-4 3V5Z"/><path d="M8 9h8M8 13h5"/></svg>
                        </div>
                    </div>
                    <div class="overflow-y-auto transition-all duration-300 @if (Route::is('contactUs.*')) max-h-100 @else max-h-0 @endif"
                        style="scrollbar-width: none;">
                        <ul class="gap-2.5 pr-3">

                            @can('access', ['all_ticket_list'])
                                <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                    <span class="size-1 bg-white rounded-sm"></span>
                                    <a href="{{ route('contactUs.list') }}"
                                        class="py-1 @if (Route::is('contactUs.list')) text-[#FF0000] @endif">لیست تیکت
                                        ها</a>
                                </li>
                            @endcan
                            <li class="flex flex-row items-center gap-2.5 mt-2.5 mb-2.5 mr-5 text-white">
                                <span class="size-1 bg-white rounded-sm"></span>
                                <a href="{{ route('contactUs.create') }}"
                                    class="py-1 @if (Route::is('contactUs.create')) text-[#FF0000] @endif">فرم ارتباط
                                    با
                                    ما</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- ===== دکمه خروج ===== -->
                <div class="mt-6 pt-4 border-t border-[#28303D]">
                    <a href="{{ route('user.logout')}}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/5 shadow-sm text-[#dc2626] hover:text-[#ff4444] transition-all">
                        <svg class="size-5 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
                        <span class="font-medium">خروج از حساب</span>
                    </a>
                </div>

                </div>
            </div>
            <div class="w-1/3 md:w-7/12" onclick="responsive_menu('close')"></div>
        </div>
        <!-- end responsive menu -->
        <div class="w-full pt-10 lg:pt-0">
            <div class="w-full lg:w-[calc(100%-265px)] float-end p-5 overflow-y-auto" style="scrollbar-width:none;">
                @yield('content')
            </div>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/multiselect.js') }}"></script>
</body>

</html>
