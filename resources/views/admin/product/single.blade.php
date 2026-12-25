@extends('app.document')

@section('title')
    شهرپشم | {{ $product->title }}
@endsection

@section('content')
    @php
        $primaryPrice = (float) ($product->primary_price ?? 0);
        $secondaryPrice = (float) ($product->secondary_price ?? 0);
        $thirdPrice = (float) ($product->third_price ?? 0);
        $hasThirdPrice = $product->third_price !== null && $product->third_price !== '';
        $isFreeByThirdPrice = $hasThirdPrice && $thirdPrice == 0;
        $finalProductPrice = $hasThirdPrice ? $thirdPrice : ($secondaryPrice > 0 ? $secondaryPrice : $primaryPrice);
        $needsPriceInquiry = !$hasThirdPrice && $finalProductPrice <= 0;
        // اگر قیمت ویژه (third_price) یا قیمت دوم باشد، قیمت اصلی خط می‌خورد (برای رایگان هم قیمت اصلی خط می‌خورد)
        // محصول متغیر موجودی را از خود ترکیب می‌گیرد (با جاوااسکریپت)؛ موجودی صفر فقط برای محصول ساده اینجا بررسی می‌شود
        $isVariableProduct = count($product->product_features ?? []) > 0;
        $outOfStockSimple = !$isVariableProduct && ((int) ($product->count ?? 0)) < 1;
        $hasDisplayedDiscount = !$needsPriceInquiry && $primaryPrice > 0 && $finalProductPrice < $primaryPrice;
    @endphp
    <!-- breadcrumb -->
    <section
            class="w-11/12 mx-auto lg:mb-5 py-5 flex flex-row justify-between items-center text-[#B4A0D4] text-xs lg:text-sm mt-5">
        <nav class="flex flex-row items-center text-xs lg:text-base">
            <div>
                <a href="{{ route('home') }}" class="leading-[2.17]">
                    <span class="border-b border-[#B4A0D4] lg:border-none text-[#66827a]">شهرپشم</span>
                    <span class="mx-3 text-(--primary-text-color)">/</span>
                </a>
            </div>

            <div>
                @if ($category)
                    <form action="{{ route('search.page') }}" method="POST" class="leading-[2.17]">
                        @csrf
                        <input type="hidden" name="categoryId" value="{{ $category->id }}">
                        <button type="submit"
                                class="border-b border-[#95ADA2] lg:border-none text-[#4c6b62] hover:text-[#66827a] transition-colors cursor-pointer">
                            {{ $category->title }}
                        </button>
                        <span class="mx-3 text-(--primary-text-color)">/</span>
                    </form>
                @else
                    <span class="leading-[2.17] text-[#66827a]">
                        بدون دسته بندی
                        <span class="mx-3 text-(--primary-text-color)">/</span>
                    </span>
                @endif
            </div>

            <div>
                <a href="{{ route('product.show', $product->id) }}" class="leading-[2.17]">
                    <span class="border-b border-[#B4A0D4] lg:border-none text-[#66827a]">
                        {{ $product->title }}
                    </span>
                </a>
            </div>
        </nav>
    </section>
    <!-- /breadcrumb -->

    <!-- single product -->
    <section class="w-11/12 text-(--primary-text-color) mx-auto">
        <div class="flex flex-col lg:flex-row">

            <!-- gallery -->
            <div class="lg:ml-4 shrink-0 lg:w-[36%] overflow-hidden">
                <div class="flex flex-col items-center lg:items-start lg:max-w-[368px] xl:max-w-[580px]">
                    <div class="w-full h-[250px] lg:h-[432px] flex justify-center items-center cursor-pointer">
                        <img class="gallery_pack_single_primary_img w-full h-full object-cover rounded-lg" id="mainImage" src="{{ $mainImage ? $mainImage : asset('storage/default.png') }}" alt="{{ $product->title }}">
                    </div>

                    @if ($galleryMedia->isNotEmpty())
                        <div class="w-full overflow-x-auto touch-pan-x" style="scrollbar-width:none;">
                            <div class="flex flex-row items-center mt-5 mb-3">
                                <div class="cursor-pointer rounded borderborder-[#D5DFE4] p-1 ml-2 gallery">
                                    <div class="w-[72px] h-[72px] gallery_pack_single">
                                        <img class="size-full object-cover" loading="lazy"
                                             src="{{ $mainImage}}"
                                             alt="{{ $product->title }}">
                                    </div>
                                </div>
                                @foreach ($galleryMedia as $media)
                                    <div class="cursor-pointer rounded borderborder-[#D5DFE4] p-1 ml-2 gallery">
                                        <div class="w-[72px] h-[72px] gallery_pack_single">
                                            <img class="size-full object-cover" loading="lazy"
                                                 src="{{ $media ? asset('storage/' . ($media->media_path ?? 'default.png')) : asset('storage/default.png') }}"
                                                 alt="{{ $product->title }}">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <!-- /gallery -->

            <div class="grow min-w-0 flex flex-row gap-3">

                <!-- product info -->
                <div class="w-full lg:w-1/2 xl:w-7/12">
                    <div class='flex gap-10 items-center text-center'>
                        <h1
                                class="text-base xl:text-3xl text-(--primary-text-color) font-bold mt-3 mb-2 pointer-events-none px-2 lg:px-0">
                            {{ $product->title }}
                        </h1>

                        @php
                            $isFavorite = in_array($product->id, $favoriteProductIds ?? []);
                        @endphp

                        <button
                            type="button"
                            class="lg:hidden favorite-btn inline-flex items-center justify-center mt-2 mx-2 lg:mx-0 p-2 rounded-full border border-[#D5DFE4] bg-white transition hover:bg-[#FBF6EF] disabled:opacity-60"
                            data-favorited="{{ $isFavorite ? '1' : '0' }}"
                            data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                            data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                            aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                            title="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                        >
                            <svg
                                class="favorite-icon size-5 {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>
                        </button>
                    </div>




                    @if (!empty($product->product_features))
                        <div class="mt-5 space-y-4" id="productFeatureSelector">
                            <div>
                                <h3 class="font-bold text-sm">انتخاب ویژگی‌های محصول</h3>
                                <p class="text-xs text-[#8c908e] mt-1">
                                    برای مشاهده گزینه‌های بعدی، ابتدا یک مورد را انتخاب کنید.
                                </p>
                            </div>

                            <div id="productFeatureLevels" class="space-y-4"></div>

                            <p id="featureSelectionHint" class="text-xs text-[#8c908e]">
                                لطفاً ویژگی‌های محصول را انتخاب کنید.
                            </p>
                        </div>
                    @endif

                    @php
                        // ویژگی‌های هم‌نام (مثلاً چند «رنگ») یک‌جا جمع می‌شوند: رنگ: اولی / دومی / سومی
                        $groupedAttributes = collect($product->attributes)
                            ->groupBy(fn($attr) => data_get($attr, 'key'))
                            ->map(fn($items) => $items
                                ->map(fn($item) => data_get($item, 'value'))
                                ->filter(fn($value) => $value !== null && $value !== '')
                                ->unique()
                                ->values())
                            ->filter(fn($values) => $values->isNotEmpty());
                    @endphp

                    @if ($groupedAttributes->isNotEmpty())
                        <div class="w-full pb-3 lg:pb-0 border-bborder-[#D5DFE4] lg:border-none px-2 lg:px-0">
                            <h3 class="text-lg font-bold py-3 hidden lg:block">ویژگی ها</h3>

                            <h3 class="text-base font-bold py-3 lg:hidden flex flex-row justify-between items-center">
                                <span>ویژگی ها</span>
                                <a href="#productTabs" data-open-tab="specifications" class="text-xs flex flex-row items-center">
                                    <span>مشاهده همه</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 320 512">
                                        <path fill="var(--color-fill)"
                                              d="M52.7 267.3c-6.2-6.2-6.2-16.4 0-22.6l160-160c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6L86.6 256 235.3 404.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 0-22.6 0l-160-160z" />
                                    </svg>
                                </a>
                            </h3>

                            <ul class="w-full flex flex-row items-stretch lg:grid lg:grid-cols-3 gap-1 overflow-x-auto"
                                style="scrollbar-width:none;">
                                @foreach ($groupedAttributes as $attrKey => $attrValues)
                                    <li class="min-w-24 shrink-0 lg:shrink lg:min-w-0 lg:w-full bg-(--cream-color) border border-[#D5DFE4] p-2 rounded-xl h-full shadow-[0_2px_7px_rgba(76,107,98,0.06)]">
                                        <p class="text-sm text-[var(--primary-text-color-secondary)]">
                                            {{ $attrKey }}
                                        </p>

                                        @if ($attrKey === 'رنگ')
                                            <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                                @foreach ($attrValues as $color)
                                                    <span class="size-6 rounded-full shadow-sm border border-black/5"
                                                          style="background-color: {{ $color }}"
                                                          title="{{ $color }}"></span>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-sm text-(--primary-text-color) font-bold break-words">
                                                {{ $attrValues->implode(' / ') }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="hidden lg:flex flex-row gap-4 justify-center items-center mt-4">
                            <hr class="border-tborder-[#D5DFE4] w-1/6 xl:w-full">

                            <a href="#productTabs" data-open-tab="specifications"
                               class="px-4 py-2 rounded-md flex flex-row gap-2 items-center justify-center borderborder-[#D5DFE4] cursor-pointer w-4/6 xl:w-full">
                                <span class="text-(--primary-text-color) text-sm font-bold w-[120px]">مشاهده ویژگی ها</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 320 512">
                                    <path fill="var(--color-fill)"
                                          d="M52.7 267.3c-6.2-6.2-6.2-16.4 0-22.6l160-160c6.2-6.2 16.4 0 22.6 0s6.2-16.4 0-22.6L86.6 256 235.3 404.7c6.2 6.2 16.4 0 22.6 0s6.2-16.4 0-22.6l-160-160z" />
                                </svg>
                            </a>

                            <hr class="border-tborder-[#D5DFE4] w-1/6 xl:w-full">
                        </div>
                    @endif

                    {{-- @if ($product->summary)
                        <div class="my-3 hidden lg:flex flex-row gap-2">
                            <span
                                class="size-[18px] shrink-0 flex justify-center items-center bg-(--pastel-purple) rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-[18px] fill-white"
                                    viewBox="0 0 192 512">
                                    <path
                                        d="M64 64a32 32 0 1 1 128 0A32 32 0 1 1 64 64zM16 176c-8.8 0-16 7.2-16 16V448h64V192H32c-8.8 0-16-7.2-16-16z" />
                                </svg>
                            </span>
                            <p class="text-sm leading-[2.15] text-[#B4A0D4] text-justify">
                                {{ $product->summary }}
                            </p>
                        </div>
                    @endif --}}
                </div>
                <!-- /product info -->

                <!-- buy box (desktop) -->
                <div class="hidden lg:block lg:w-1/2 xl:w-5/12">
                    <div class="sticky top-10">
                        <div class="bg-[#FBF6EF] rounded-2xl p-5 text-(--primary-text-color) border border-[#D5DFE4] shadow-[0_8px_24px_rgba(76,107,98,0.10)]">
                            <div class='w-full flex justify-between text-center items-center'>
                                <h3 class="pb-2 font-medium">فروشنده</h3>
                        @php
                            $isFavorite = in_array($product->id, $favoriteProductIds ?? []);
                        @endphp

                        <button
                            type="button"
                            class="favorite-btn inline-flex items-center justify-center mt-2 mx-2 lg:mx-0 p-2 rounded-full border border-[#D5DFE4] bg-white transition hover:bg-[#FBF6EF] disabled:opacity-60"
                            data-favorited="{{ $isFavorite ? '1' : '0' }}"
                            data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                            data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                            aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                            title="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                        >
                            <svg
                                class="favorite-icon size-5 {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>
                        </button>

                            </div>

                            <div class="flex flex-row items-start gap-4 py-4 border-b border-(--border-color)">
                                <div class="size-6 rounded-full bg-g mt-[5px]"></div>
                                <h3 class="leading-[2.15] mb-1">شهرپشم</h3>
                            </div>

                            <div class="py-4 products" data-product-id="{{ $product->id }}">
                                <div class="flex flex-row justify-end mb-3 {{ $needsPriceInquiry ? 'hidden' : '' }}" id="priceBox">
                                    <div class="text-left">
                                        <div class="{{ $hasDisplayedDiscount ? 'flex' : 'hidden' }} flex-row items-end gap-3 secondary-price"
                                             id="featureOldPriceWrap">
                                            <span class="text-xs text-[#B4A0D4] line-through in-fa abolished"
                                                  id="featureOldPrice">{{ $hasDisplayedDiscount ? number_format($primaryPrice) : '' }}</span>
                                            <span
                                                    class="hidden px-2 leading-[1.9] bg-[var(--color-discount-bg)] text-(--discount-color-text) text-xs font-medium rounded-full percent in-fa"
                                                    id="featureDiscount"></span>
                                        </div>

                                        <div class="flex flex-row gap-1 mt-1 items-end">
                                            <span class="text-lg font-bold in-fa mainPrice"
                                                  id="featureMainPrice">{{ $isFreeByThirdPrice ? 'رایگان' : ($needsPriceInquiry ? '' : number_format($finalProductPrice)) }}</span>
                                            <span class="text-xs pb-1.5" id="featurePriceUnit">{{ (!$isFreeByThirdPrice && !$needsPriceInquiry) ? 'تومان' : '' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="w-full h-12 addToCartBtns" data-product-id="{{ $product->id }}"
                                     data-count="{{ $product->count ?? 0 }}" data-value-ids="[]" data-feature-value-id="" data-weight="{{ $product->weight ?? 0 }}"
                                     data-cart-key="product:{{ $product->id }}"
                                     data-original-price="{{ $product->primary_price ?? 0 }}"
                                     data-special-price="{{ $product->secondary_price ?? '' }}"
                                     data-third-price="{{ $product->third_price ?? '' }}"
                                     data-selected-features="[]">

                                    @if ($needsPriceInquiry)
                                        <a href="tel:{{ $setting['footerPhone'] ?? '' }}" class="grid px-3 py-2 w-full text-xs place-items-center rounded-xl border border-[#95ADA2] bg-[#07563D] text-white font-bold">
                                            استعلام قیمت
                                        </a>
                                    @elseif ($outOfStockSimple)
                                        <button type="button" disabled class="grid px-3 py-2 w-full text-xs place-items-center rounded-xl border border-[#95ADA2] bg-[#07563D] text-white font-bold opacity-50 cursor-not-allowed">
                                            ناموجود
                                        </button>
                                    @else
                                        <button type="button" {{ (($product->count ?? 0) < 1) ? 'disabled' : '' }}
                                            onclick="addToCart(this)" data-product-id="{{ $product->id }}"
                                            class="grid px-3 py-2 w-full text-xs shrink-0 place-items-center rounded-xl border border-[#95ADA2] bg-[#07563D] !text-white font-bold shadow-[0_3px_10px_rgba(76,107,98,0.12)] transition-all duration-200 hover:brightness-110 hover:shadow-[0_5px_14px_rgba(76,107,98,0.18)] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#95ADA2] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5">
                                            افزودن به سبد خرید
                                        </button>
                                    @endif
                                </div>

                                <p class="text-xs text-[#ed8a9c] mt-2 hidden" data-feature-stock-message></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /buy box (desktop) -->

            </div>
        </div>
    </section>
    <!-- /single product -->


    <!-- description -->
    {{--    @if ($product->description)--}}
    {{--        <section class="w-11/12 mx-auto text-(--primary-text-color) mt-4 lg:pb-10">--}}
    {{--            <div class="hidden lg:block sticky top-0 bg-white">--}}
    {{--                <div class="flex flex-row border-b border-(--border-color)">--}}
    {{--                    <span class="text-sm font-medium leading-[180%] py-2 px-4 text-g border-b-4 border-g rounded-b-sm">--}}
    {{--                        معرفی--}}
    {{--                    </span>--}}
    {{--                </div>--}}
    {{--            </div>--}}

    {{--            <div class="py-3">--}}
    {{--                {!! $product->summary !!}--}}
    {{--            </div>--}}
    {{--        </section>--}}
    {{--    @endif--}}
    {{--    <!-- /description -->--}}

    {{--    <!-- specifications table (desktop) -->--}}
    {{--    @if (count($product->attributes) > 0)--}}
    {{--        <section class="w-11/12 mx-auto text-(--primary-text-color) mt-4 pb-28 lg:pb-10 hidden lg:block">--}}
    {{--            <div class="sticky top-0 bg-panel">--}}
    {{--                <div class="flex flex-row border-b border-(--border-color)">--}}
    {{--                    <span class="text-sm font-medium leading-[180%] py-2 px-4 text-g border-b-4 border-g rounded-b-sm">--}}
    {{--                        مشخصات--}}
    {{--                    </span>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--            <div class="py-3">--}}
    {{--                {!! $product->description !!}--}}
    {{--            </div>--}}
    {{--            <div class="2xl:w-9/12 w-full mt-4">--}}
    {{--               --}}

    {{--                <div class="mt-4 pt-4 flex flex-row items-start" id="attrDesktop">--}}
    {{--                    <div class="w-1/4">--}}
    {{--                        <h2 class="font-bold leading-[2.17]">مشخصات کلی</h2>--}}
    {{--                    </div>--}}

    {{--                    <div class="w-3/4">--}}
    {{--                        @foreach ($product->attributes as $attribute)--}}
    {{--                            --}}{{-- @if ($attribute['key'] !== 'رنگ') --}}
    {{--                                <div class="flex flex-row items-start">--}}
    {{--                                    <div class="w-1/4 text-[#B4A0D4] text-sm py-3 leading-[2.17]">--}}
    {{--                                        {{ $attribute['key'] }}--}}
    {{--                                    </div>--}}
    {{--                                    @if ($attribute['key'] !== 'رنگ')--}}
    {{--                                    <div--}}
    {{--                                        class="w-3/4 text-sm py-3 leading-[2.17] {{ $loop->last ? '' : 'border-bborder-[#D5DFE4]' }}">--}}
    {{--                                        {{ $attribute['value'] }}--}}
    {{--                                    </div>--}}
    {{--                                    @else--}}
    {{--                                        <div class="size-8 rounded-full bg-[{{ $attribute['value'] }}] shadow-sm"></div>--}}
    {{--                                    @endif--}}
    {{--                                </div>--}}
    {{--                            --}}{{-- @endif --}}
    {{--                        @endforeach--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </section>--}}
    {{--    @endif--}}

    <section class="w-11/12 mx-auto text-(--primary-text-color) mt-5 pb-12" id="productTabs">

        <!-- Tabs Header -->
        <div class="sticky top-0 bg-white">
            <div class="flex flex-row items-center gap-6 border-b border-(--border-color) overflow-x-auto">
                <button type="button"
                        class="product-tab-btn py-3 px-4 text-sm font-bold border-b-4 border-g text-g transition-all whitespace-nowrap"
                        data-tab="introduction">
                    معرفی
                </button>

                <button type="button"
                        class="product-tab-btn py-3 px-4 text-sm font-medium border-b-4 border-transparent text-gray-500 transition-all whitespace-nowrap"
                        data-tab="specifications">
                    مشخصات
                </button>

                <button type="button"
                        class="product-tab-btn py-3 px-4 text-sm font-medium border-b-4 border-transparent text-gray-500 transition-all whitespace-nowrap"
                        data-tab="reviews">
                    نظر کاربران
                </button>
            </div>
        </div>

        <!-- Introduction: توضیحات محصول -->
        <div class="product-tab-content py-5" id="introduction">
            @if ($product->summary)
                <div class="text-sm leading-8 mb-4">
                    {!! $product->summary !!}
                </div>
            @endif

            @if ($product->description)
                <div class="text-sm leading-8">
                    {!! $product->description !!}
                </div>
            @elseif (!$product->summary)
                <p class="text-sm text-gray-500">توضیحاتی برای این محصول ثبت نشده است.</p>
            @endif
        </div>

        <!-- Specifications: ویژگی‌های محصول -->
        <div class="product-tab-content hidden py-5" id="specifications">
            @if ($groupedAttributes->isNotEmpty())
                <div class="w-full 2xl:w-9/12">
                    @foreach ($groupedAttributes as $attrKey => $attrValues)
                        <div class="flex flex-row items-center border-b border-[#D5DFE4] last:border-0">

                            <div class="w-1/3 sm:w-1/4 text-[#B4A0D4] text-xs sm:text-sm py-3 leading-[2.17]">
                                {{ $attrKey }}
                            </div>

                            <div class="w-2/3 sm:w-3/4 py-3 pr-3">
                                @if ($attrKey === 'رنگ')
                                    <div class="flex flex-wrap items-center gap-2">
                                        @foreach ($attrValues as $color)
                                            <span class="size-7 rounded-full shadow-sm border border-black/5"
                                                  style="background-color: {{ $color }}"
                                                  title="{{ $color }}"></span>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-xs sm:text-sm leading-[2.17]">
                                        {{ $attrValues->implode(' / ') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">مشخصاتی برای این محصول ثبت نشده است.</p>
            @endif
        </div>

        <!-- Reviews: نظر کاربران -->
        <div class="product-tab-content hidden py-5" id="reviews">
            <p class="text-sm text-gray-500">هنوز نظری برای این محصول ثبت نشده است.</p>
        </div>

    </section>
    <!-- /product tabs -->


    <!-- buy bar (mobile) -->
    <div
            class="w-full px-2 py-3 bg-[#FBF6EF] fixed bottom-0 right-0 lg:hidden border-t border-[#D5DFE4] text-(--primary-text-color) shadow-[0_-6px_20px_rgba(76,107,98,0.08)] z-40">
        <div class="flex flex-row justify-between items-center py-2 gap-3">
            <div class="{{ $needsPriceInquiry ? 'w-full' : 'w-1/2' }} h-12 addToCartBtns pr-5" id="mobileCartControl" data-product-id="{{ $product->id }}" data-weight="{{ $product->weight ?? 0 }}"
                 data-count="{{ $product->count ?? 0 }}" data-value-ids="[]" data-feature-value-id=""
                 data-cart-key="product:{{ $product->id }}" data-original-price="{{ $product->primary_price ?? 0 }}"
                 data-special-price="{{ $product->secondary_price ?? '' }}" data-third-price="{{ $product->third_price ?? '' }}" data-selected-features="[]">

                @if ($needsPriceInquiry)
                    <a href="tel:{{ $setting['footerPhone'] ?? '' }}" class="grid px-3 py-1.5 w-full h-full text-xs place-items-center rounded-xl border border-[#95ADA2] bg-[#07563D] text-white font-bold">
                        استعلام قیمت
                    </a>
                @elseif ($outOfStockSimple)
                    <button type="button" disabled class="grid px-3 py-1.5 w-full h-full text-xs place-items-center rounded-xl border border-[#95ADA2] bg-[#07563D] text-white font-bold opacity-50 cursor-not-allowed">
                        ناموجود
                    </button>
                @else
                    <button type="button" {{ (($product->count ?? 0) < 1) ? 'disabled' : '' }} onclick="addToCart(this)" data-product-id="{{ $product->id }}"
                        class="grid px-3 py-1.5 w-full h-full text-xs shrink-0 place-items-center rounded-xl border border-[#95ADA2] bg-[#07563D] text-white font-bold shadow-[0_3px_10px_rgba(76,107,98,0.12)] transition-all duration-200 hover:brightness-110 hover:shadow-[0_5px_14px_rgba(76,107,98,0.18)] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#95ADA2] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5">
                        افزودن به سبد خرید
                    </button>
                @endif
            </div>

            <div class="{{ $needsPriceInquiry ? 'hidden' : 'flex' }} flex-row items-center gap-2 text-sm" id="footer-price">
                <span class="{{ $hasDisplayedDiscount ? '' : 'hidden' }} font-bold text-xs text-[#8c908e] in-fa line-through abolished"
                      id="mobileOldPrice">{{ $hasDisplayedDiscount ? number_format($primaryPrice) : '' }}</span>
                <span class="font-bold in-fa mainPrice"
                      id="mobileMainPrice">{{ $isFreeByThirdPrice ? 'رایگان' : ($needsPriceInquiry ? '' : number_format($finalProductPrice)) }}</span>
                <span class="font-medium text-xs" id="mobilePriceUnit">{{ (!$isFreeByThirdPrice && !$needsPriceInquiry) ? 'تومان' : '' }}</span>
            </div>
        </div>
    </div>
    <!-- /buy bar (mobile) -->
    <script>
        window.productId = @json((string) $product->id);
        window.productFeatureTree = @json($product->product_features ?? []);
        const inquiryPhone = @json($setting['footerPhone'] ?? '');
        window.footerPhone = inquiryPhone;

        // ---------- گالری ----------
        document.querySelectorAll('.gallery').forEach(item => {
            item.addEventListener('click', () => {
                const image = item.querySelector('img');
                const main = document.getElementById('mainImage');

                if (image && main) main.src = image.src;
            });
        });

        (() => {
            const tree = Array.isArray(window.productFeatureTree) ?
                window.productFeatureTree :
                [];

            const levels = document.getElementById('productFeatureLevels');
            const hint = document.getElementById('featureSelectionHint');
            const selectorExists = !!levels;
            const selectedPath = [];
            let selectedLeaf = null;

            const CART_ICON = `افزودن به سبد خرید`;

            const ADD_BTN_CLASS =
                'grid w-full h-full px-3 py-1.5 text-white font-bold text-xs shrink-0 place-items-center rounded-xl border border-[#95ADA2] bg-[#07563D] shadow-[0_3px_10px_rgba(76,107,98,0.12)] transition-all duration-200 hover:brightness-110 hover:shadow-[0_5px_14px_rgba(76,107,98,0.18)] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#95ADA2] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5';

            const money = value => Number(value || 0).toLocaleString('fa-IR');
            const getValues = feature => Array.isArray(feature?.values) ? feature.values : [];
            const getChildren = value => Array.isArray(value?.children) ? value.children : [];

            const isDefaultValue = value =>
                value?.is_default === true ||
                value?.is_default === 1 ||
                value?.is_default === '1' ||
                value?.isDefault === true ||
                value?.isDefault === 1 ||
                value?.isDefault === '1';

            const inquiryHtml = () => `
                <a href="tel:${inquiryPhone}" aria-label="استعلام قیمت" title="استعلام قیمت"
                   class="${ADD_BTN_CLASS} cursor-pointer">
                    <span class="text-xs font-bold">استعلام قیمت</span>
                </a>`;

            const outOfStockHtml = () => `
                <button type="button" disabled aria-label="ناموجود" title="ناموجود"
                        class="${ADD_BTN_CLASS} opacity-50 cursor-not-allowed">
                    <span class="text-xs font-bold">ناموجود</span>
                </button>`;

            // ---------- ابزارهای سبد خرید ----------
            function getCartProducts() {
                try {
                    const products = JSON.parse(localStorage.getItem('shahrpashProducts') || '[]');
                    return Array.isArray(products) ? products : [];
                } catch (error) {
                    return [];
                }
            }

            function getCartItemKey(product) {
                if (typeof getProductCartKey === 'function') {
                    return String(getProductCartKey(product));
                }

                return String(
                    product.cart_key ||
                    (product.feature_value_id ?
                        `${product.id}:${product.feature_value_id}` :
                        `product:${product.id}`)
                );
            }

            function findInCart(cartKey, products = getCartProducts()) {
                if (!cartKey) return null;

                return products.find(product => getCartItemKey(product) === String(cartKey)) || null;
            }

            // همه‌ی کنترل‌ها (دسکتاپ + نوار پایین موبایل) را با سبد همگام می‌کند
            function syncAllControls() {
                if (typeof renderProductQuantityControl !== 'function') return;

                const products = getCartProducts();

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    const cartKey = String(control.dataset.cartKey || '');
                    if (!cartKey) return;

                    const saved = findInCart(cartKey, products);

                    if (saved) {
                        renderProductQuantityControl(control, saved);
                    }
                });
            }


            // ---------- محصول ساده (بدون ویژگی) ----------
            function applySimpleProductStock() {
                if (tree.length) return; // محصول متغیر کارش با updateCartControls است

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    const stock = Number(control.dataset.count || 0);
                    const originalPrice = Number(control.dataset.originalPrice || 0);
                    const specialPrice = Number(control.dataset.specialPrice || 0);
                    const hasThird = control.dataset.thirdPrice !== undefined && control.dataset.thirdPrice !== '';
                    const thirdPrice = Number(control.dataset.thirdPrice || 0);
                    const freeByThird = hasThird && thirdPrice === 0;
                    const finalPrice = hasThird ? thirdPrice : (specialPrice > 0 ? specialPrice : originalPrice);

                    // کنترل + / تعداد / − (محصول داخل سبد) نباید پاک شود
                    if (control.querySelector('input[type="number"]')) return;

                    // قیمت معتبر = قیمت سوم (حتی صفر) یا قیمت نهایی بزرگ‌تر از صفر
                    if (stock >= 1 && (hasThird || finalPrice > 0)) return;

                    // بدون قیمت ← استعلام قیمت ، قیمت دارد ولی موجودی ندارد ← ناموجود
                    control.innerHTML = (!hasThird && finalPrice <= 0) ? inquiryHtml() : outOfStockHtml();
                });
            }

            // ---------- پیش‌فرض‌ها ----------
            function resolveDefaultLeaf(value) {
                if (!value) return null;

                let currentValue = value;
                let safety = 0;

                while (getChildren(currentValue).length) {
                    if (++safety > 100) return null;

                    const childFeatures = getChildren(currentValue);

                    if (childFeatures.length !== 1) return null;

                    const childFeature = childFeatures[0];
                    const defaults = getValues(childFeature).filter(isDefaultValue);

                    if (defaults.length !== 1) return null;

                    currentValue = defaults[0];
                }

                return currentValue;
            }

            function markOptionSelected(option) {
                if (!option) return;

                const siblings = option.parentElement?.children || [];

                [...siblings].forEach(element => {
                    element.classList.remove('ring-3', 'ring-[#66827a]');
                    element.classList.add('ring-1', 'ring-[#D5DFE4]');
                });

                option.classList.remove('ring-1', 'ring-[#D5DFE4]');
                option.classList.add('ring-3', 'ring-[#66827a]');
            }

            function updatePrice(value) {
                const primary = Number(value?.original_price || 0);
                const special = Number(value?.special_price || 0);
                const hasThird = value?.third_price !== null && value?.third_price !== undefined && value?.third_price !== '';
                const third = Number(value?.third_price || 0);
                const freeByThird = hasThird && third === 0;
                const finalPrice = hasThird ? third : (special > 0 ? special : primary);
                const needsInquiry = !hasThird && finalPrice <= 0;
                // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) از آن کمتر باشد خط می‌خورد
                const showOldPrice = !needsInquiry && primary > 0 && finalPrice < primary;
                const hasDiscount = showOldPrice;

                const oldWrap = document.getElementById('featureOldPriceWrap');
                const oldPrice = document.getElementById('featureOldPrice');
                const discount = document.getElementById('featureDiscount');
                const main = document.getElementById('featureMainPrice');
                const mobileOld = document.getElementById('mobileOldPrice');
                const mobileMain = document.getElementById('mobileMainPrice');

                // وقتی قیمت ندارد، متن «استعلام قیمت» فقط روی دکمه می‌آید؛ بخش قیمت کامل مخفی می‌شود
                const priceBoxEl = document.getElementById('priceBox');
                const footerPriceEl = document.getElementById('footer-price');
                const mobileControl = document.getElementById('mobileCartControl');
                if (priceBoxEl) priceBoxEl.classList.toggle('hidden', needsInquiry);
                if (footerPriceEl) {
                    footerPriceEl.classList.toggle('hidden', needsInquiry);
                    footerPriceEl.classList.toggle('flex', !needsInquiry);
                }
                if (mobileControl) {
                    mobileControl.classList.toggle('w-full', needsInquiry);
                    mobileControl.classList.toggle('w-1/2', !needsInquiry);
                }

                if (main) main.textContent = freeByThird ? 'رایگان' : (needsInquiry ? '' : money(finalPrice));
                if (mobileMain) mobileMain.textContent = freeByThird ? 'رایگان' : (needsInquiry ? '' : money(finalPrice));
                const unit = document.getElementById('featurePriceUnit');
                const mobileUnit = document.getElementById('mobilePriceUnit');
                if (unit) unit.textContent = (!freeByThird && !needsInquiry) ? 'تومان' : '';
                if (mobileUnit) mobileUnit.textContent = (!freeByThird && !needsInquiry) ? 'تومان' : '';

                if (oldWrap) {
                    oldWrap.classList.toggle('hidden', !showOldPrice);
                    oldWrap.classList.toggle('flex', showOldPrice);
                }

                if (oldPrice) oldPrice.textContent = showOldPrice ? money(primary) : '';

                if (mobileOld) {
                    mobileOld.textContent = showOldPrice ? money(primary) : '';
                    mobileOld.classList.toggle('hidden', !showOldPrice);
                }

                if (discount) {
                    discount.textContent = hasDiscount ?
                        Math.round((1 - finalPrice / primary) * 100).toLocaleString('fa-IR') + '٪' :
                        '';

                    discount.classList.toggle('hidden', !hasDiscount);
                }
            }

            function updateCartControls(value, path = []) {
                selectedLeaf = value;

                const isLeaf = !!value && getChildren(value).length === 0;
                const stock = isLeaf ? Number(value.count || 0) : 0;
                const valueId = isLeaf ? value.id : '';
                const cartKey = isLeaf ? `${window.productId}:${valueId}` : '';
                const selectedFeatures = isLeaf ? path : [];

                const hasThird = isLeaf && value.third_price !== null &&
                    value.third_price !== undefined && value.third_price !== '';
                const thirdPrice = hasThird ? Number(value.third_price) : null;
                const primaryPrice = isLeaf ? Number(value.original_price || 0) : 0;
                const leafPrice = isLeaf
                    ? (hasThird
                        ? thirdPrice
                        : (Number(value.special_price || 0) > 0
                            ? Number(value.special_price)
                            : primaryPrice))
                    : 0;
                const noPrice = isLeaf && leafPrice <= 0 && !hasThird;

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    // ابتدا مشخصات متغیر انتخاب‌شده را ثبت می‌کنیم تا توابع سبد خرید
                    // هیچ‌وقت با dataset متغیر قبلی اجرا نشوند.
                    control.dataset.productId = String(window.productId);
                    control.dataset.featureValueId = isLeaf ? String(valueId) : '';
                    control.dataset.cartKey = cartKey;
                    control.dataset.count = String(stock);
                    control.dataset.noPrice = noPrice ? '1' : '';
                    control.dataset.originalPrice = isLeaf && value.original_price != null
                        ? String(value.original_price)
                        : '';
                    control.dataset.specialPrice = isLeaf && value.special_price != null
                        ? String(value.special_price)
                        : '';
                    control.dataset.thirdPrice = isLeaf && value.third_price != null
                        ? String(value.third_price)
                        : '';
                    control.dataset.weight = isLeaf && value.weight != null
                        ? String(value.weight)
                        : '';
                    control.dataset.selectedFeatures = JSON.stringify(selectedFeatures);
                    control.dataset.valueIds = JSON.stringify(
                        isLeaf ? path.map(item => Number(item.id)) : []
                    );

                    // اگر همین ترکیب از قبل در سبد است، کنترل تعداد آن حفظ شود.
                    const inCart = isLeaf ? findInCart(cartKey) : null;
                    if (inCart && typeof renderProductQuantityControl === 'function') {
                        renderProductQuantityControl(control, inCart);

                        const quantityInput = control.querySelector('input[type="number"]');
                        const plusButton = control.querySelector('button[data-state="+"]');
                        if (quantityInput && plusButton) {
                            const currentQuantity = Number(quantityInput.value || 0);
                            const reachedStock = stock < 1 || currentQuantity >= stock;
                            plusButton.disabled = reachedStock;
                            plusButton.classList.toggle('cursor-no-drop', reachedStock);
                            plusButton.classList.toggle('opacity-50', reachedStock);
                            plusButton.classList.toggle('cursor-pointer', !reachedStock);
                        }
                        return;
                    }

                    // وضعیت هر انتخاب از نو ساخته می‌شود؛ بنابراین اگر قبلاً استعلام
                    // یا ناموجود بوده، انتخاب بعدی می‌تواند دکمه خرید شود.
                    if (noPrice) {
                        control.innerHTML = inquiryHtml();
                        return;
                    }

                    if (isLeaf && stock < 1) {
                        control.innerHTML = outOfStockHtml();
                        return;
                    }

                    if (!isLeaf) {
                        control.innerHTML = `
                            <button type="button" disabled
                                    aria-label="ابتدا زیرمجموعه را انتخاب کنید"
                                    title="ابتدا زیرمجموعه را انتخاب کنید"
                                    class="${ADD_BTN_CLASS} opacity-50 cursor-not-allowed">
                                <span class="text-xs font-bold">ابتدا زیرمجموعه را انتخاب کنید</span>
                            </button>`;
                        return;
                    }

                    control.innerHTML = `
                        <button type="button"
                                onclick="addToCart(this)"
                                aria-label="افزودن به سبد خرید"
                                title="افزودن به سبد خرید"
                                class="${ADD_BTN_CLASS} cursor-pointer">
                            ${CART_ICON}
                        </button>`;
                });

                document.querySelectorAll('[data-feature-stock-message]').forEach(stockMessage => {
                    stockMessage.textContent = isLeaf
                        ? (stock > 0
                            ? `موجودی: ${stock.toLocaleString('fa-IR')} عدد`
                            : 'این ترکیب در حال حاضر موجود نیست.')
                        : '';
                    stockMessage.classList.toggle('hidden', !isLeaf);
                });

                if (isLeaf) updatePrice(value);
            }

            function renderFeature(feature, depth) {
                if (!feature || !levels) return;

                const values = getValues(feature);
                if (!values.length) return;

                const wrapper = document.createElement('section');
                wrapper.className = 'space-y-2';

                const title = document.createElement('h4');
                title.className = 'text-sm font-bold';
                title.textContent = feature.name || feature.title || 'انتخاب ویژگی';

                wrapper.appendChild(title);

                const options = document.createElement('div');
                options.className = 'flex flex-wrap gap-4';

                values.forEach(value => {
                    const option = document.createElement('button');

                    option.type = 'button';
                    option.dataset.valueId = String(value.id ?? '');
                    option.dataset.featureDepth = String(depth);

                    if (feature.name == 'رنگ') {
                        option.className =
                            `rounded-full border-2 border-white size-7 bg-[${value.name}] text-xs shadow-[0_2px_7px_rgba(76,107,98,0.18)] transition hover:shadow-[0_3px_10px_rgba(76,107,98,0.24)] ring-1 ring-offset-2 ring-[#95ADA2] featureButtons`;
                    } else {
                        option.className =
                            'rounded-xl border border-[#95ADA2] bg-[#07563D] text-white in-fa px-4 py-2 text-xs font-semibold shadow-[0_2px_8px_rgba(76,107,98,0.10)] transition-all duration-200 hover:brightness-110 hover:shadow-[0_4px_12px_rgba(76,107,98,0.18)] ring-1 ring-offset-2 ring-[#D5DFE4] featureButtons';

                        option.textContent = value.name || value.title || '—';
                    }

                    option.addEventListener('click', () => {
                        selectedPath.splice(depth);

                        selectedPath.push({
                            feature: feature.name || feature.title || '',
                            value: value.name || value.title || '',
                            id: value.id
                        });

                        markOptionSelected(option);

                        while (levels.children.length > depth + 1) {
                            levels.lastElementChild.remove();
                        }

                        const children = getChildren(value);

                        if (children.length) {
                            children.forEach(childFeature =>
                                renderFeature(childFeature, depth + 1)
                            );

                            const defaultLeaf = resolveDefaultLeaf(value);

                            if (defaultLeaf) {
                                const defaultPath = [...selectedPath];
                                let currentValue = value;
                                let defaultDepth = depth + 1;

                                while (getChildren(currentValue).length) {
                                    const childFeature = getChildren(currentValue)[0];
                                    const defaultValue = getValues(childFeature).find(isDefaultValue);

                                    if (!defaultValue) break;

                                    defaultPath.push({
                                        feature: childFeature.name || childFeature.title || '',
                                        value: defaultValue.name || defaultValue.title || '',
                                        id: defaultValue.id,
                                        is_default: true
                                    });

                                    const defaultOption = [
                                        ...levels.querySelectorAll('[data-feature-depth]')
                                    ].find(element =>
                                        element.dataset.featureDepth === String(defaultDepth) &&
                                        element.dataset.valueId === String(defaultValue.id)
                                    );

                                    if (defaultOption) markOptionSelected(defaultOption);

                                    defaultDepth++;
                                    currentValue = defaultValue;
                                }

                                selectedPath.splice(0, selectedPath.length, ...defaultPath);

                                updateCartControls(defaultLeaf, defaultPath);

                                if (hint) {
                                    hint.textContent =
                                        'قیمت و موجودی بر اساس زیرشاخه پیش‌فرض محاسبه شده است؛ در صورت تمایل می‌توانید گزینه دیگری انتخاب کنید.';
                                }
                            } else {
                                updateCartControls(null);

                                if (hint) {
                                    hint.textContent =
                                        'برای مشاهده قیمت و موجودی، زیرشاخه را انتخاب کنید.';
                                }
                            }
                        } else {
                            updateCartControls(value, [...selectedPath]);

                            if (hint) hint.textContent = 'ترکیب موردنظر انتخاب شد.';
                        }
                    });

                    options.appendChild(option);
                });

                wrapper.appendChild(options);
                levels.appendChild(wrapper);
            }

            // ---------- راه‌اندازی ----------
            if (selectorExists && tree.length) {
                tree.forEach(feature => renderFeature(feature, 0));

                const cartProduct = getCartProducts().find(item =>
                    String(item.id) === String(window.productId) &&
                    Array.isArray(item.selected_features) &&
                    item.selected_features.length
                );

                let restored = false;

                // بازیابی مسیر انتخاب‌شده از سبد خرید
                if (cartProduct) {
                    const savedPath = cartProduct.selected_features;

                    for (let depth = 0; depth < savedPath.length; depth++) {
                        const option = [...levels.querySelectorAll('[data-feature-depth]')]
                            .find(element =>
                                element.dataset.featureDepth === String(depth) &&
                                element.dataset.valueId === String(savedPath[depth].id)
                            );

                        if (!option) break;

                        option.click();
                        restored = true;
                    }
                }

                // اگر چیزی بازیابی نشد، انتخاب پیش‌فرض
                // if (!restored) {
                //     const firstRootValue = getValues(tree[0])[0];
                //
                //     const firstRootOption = firstRootValue ?
                //         [...levels.querySelectorAll('[data-feature-depth="0"]')]
                //         .find(element => element.dataset.valueId === String(firstRootValue.id)) :
                //         null;
                //
                //     if (firstRootOption) {
                //         firstRootOption.click();
                //     } else {
                //         updateCartControls(null);
                //     }
                // }


                // اگر چیزی بازیابی نشد، انتخاب پیش‌فرض
                if (!restored) {
                    const defaultRootValue = getValues(tree[0]).find(isDefaultValue);

                    const firstRootOption = defaultRootValue ?
                        [...levels.querySelectorAll('[data-feature-depth="0"]')]
                            .find(element => element.dataset.valueId === String(defaultRootValue.id)) :
                        null;

                    if (firstRootOption) {
                        firstRootOption.click();
                    } else {
                        updateCartControls(null);
                    }
                }


            } else if (selectorExists) {
                document.getElementById('productFeatureSelector')?.classList.add('hidden');

            } else {
                // محصول ساده: applySimpleProductStock حالت «استعلام قیمت» یا «ناموجود» را اعمال می‌کند
            }
            applySimpleProductStock();
            // ---------- همگام‌سازی نهایی با سبد خرید ----------
            // بعد از کامل شدن همه‌ی اسکریپت‌ها (رفرش، و برگشت از کش موبایل)
            // function runFinalSync() {
            //     requestAnimationFrame(syncAllControls);
            // }
            function runFinalSync() {
                requestAnimationFrame(() => {
                    syncAllControls();
                    applySimpleProductStock();
                });
            }

            if (document.readyState === 'complete') {
                runFinalSync();
            } else {
                window.addEventListener('load', runFinalSync, {
                    once: true
                });
            }

            window.addEventListener('pageshow', event => {
                if (event.persisted) runFinalSync();
            });
        })();
    </script>
    <script>
        // ---------- پسندیده‌ها ----------
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');

            if (!url || !icon) return;

            const previousIcon = icon.innerHTML;
            button.disabled = true;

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
                        const label = newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول';

                        // هر دو دکمه‌ی دسکتاپ و موبایل را هم‌زمان به‌روزرسانی کن
                        document.querySelectorAll('.favorite-btn').forEach(favoriteButton => {
                            favoriteButton.dataset.favorited = newState ? '1' : '0';
                            favoriteButton.setAttribute('aria-pressed', newState ? 'true' : 'false');
                            favoriteButton.setAttribute('aria-label', label);
                            favoriteButton.setAttribute('title', label);

                            const favoriteIcon = favoriteButton.querySelector('.favorite-icon');
                            if (!favoriteIcon) return;

                            favoriteIcon.innerHTML = `
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            `;

                            favoriteIcon.setAttribute('fill', newState ? 'currentColor' : 'none');
                            favoriteIcon.classList.toggle('text-red-500', newState);
                            favoriteIcon.classList.toggle('text-gray-500', !newState);
                        });
                    } else {
                        icon.innerHTML = previousIcon;
                        alert(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tabs = document.querySelectorAll('.product-tab-btn');
            const contents = document.querySelectorAll('.product-tab-content');

            if (!tabs.length) return;

            // لینک‌های «مشاهده همه / مشاهده ویژگی ها» تب مشخصات را باز می‌کنند
            document.querySelectorAll('[data-open-tab]').forEach(link => {
                link.addEventListener('click', function () {
                    const tab = document.querySelector(`.product-tab-btn[data-tab="${this.dataset.openTab}"]`);

                    if (tab) tab.click();
                });
            });

            tabs.forEach(tab => {
                tab.addEventListener('click', function () {

                    const target = this.dataset.tab;

                    tabs.forEach(item => {
                        item.classList.remove('border-g', 'text-g', 'font-bold');
                        item.classList.add('border-transparent', 'text-gray-500', 'font-medium');
                    });

                    this.classList.add('border-g', 'text-g', 'font-bold');
                    this.classList.remove('border-transparent', 'text-gray-500', 'font-medium');

                    contents.forEach(content => {
                        content.classList.toggle('hidden', content.id !== target);
                    });

                });
            });

        });
    </script>
@endsection
