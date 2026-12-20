@extends('app.document')
@section('title', 'جست و جو')
@section('content')
    <script src="{{ asset('js/filters.js') }}"></script>
    <main class="max-w-[1280px] mx-auto md:my-6 px-3 md:px-5 pt-12" id="searchPage" data-pagination-url="{{ route('search.paginatedFilters') }}" data-csrf-token="{{ csrf_token() }}">
        <div class="text-[#71717a] text-xs mb-[18px]">خانه / <b class="text-[#333]">جستجو</b></div>

        <div class="flex items-end justify-between gap-2.5 mb-[10px]">
            <div>
                <h1 id="title" class="hidden m-0 text-[18px] md:text-[22px]">نتایج جستجو برای "{{ $title }}"</h1>
                <div id="resultCount" class="text-[#71717a] text-[13px]">{{ number_format($products->total()) }} محصول پیدا شد</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-[250px_1fr] gap-[18px]">
            <div class="fixed w-full h-dvh bg-black/50 z-99 top-0 right-0 md:hidden invisible opacity-0 transition-all duration-300" id="filterBg"></div>
            <aside class="invisible opacity-0 transition-all duration-300 md:visible md:opacity-100 fixed top-1/2 w-10/12 -translate-y-1/2 right-1/2 translate-x-1/2 md:translate-x-0 md:translate-y-0 z-999 md:z-0 md:static md:block bg-white border border-[#e4e4e7] rounded-xl h-[500px] overflow-y-auto md:h-max md:overflow-hidden" id="filterSection">
                <div class="flex justify-between p-[18px] border-b border-[#e4e4e7] font-bold">
                    <span>فیلترها</span>
                    <button id="resetFilters" class="text-[#ef394e] border-0 bg-transparent text-xs cursor-pointer">حذف
                        فیلترها</button>
                </div>

                <section class="p-[18px] border-b border-[#e4e4e7]">
                    <div class="font-bold text-sm mb-[15px]">دسته‌بندی</div>
                    @php
                        $parents = $categories->filter(fn ($c) => empty($c->parent_id));

                        $childrenByParent = $categories
                            ->filter(fn ($c) => !empty($c->parent_id))
                            ->groupBy('parent_id');

                        $orphans = $categories->filter(fn ($c) =>
                            !empty($c->parent_id) && !$categories->contains('id', $c->parent_id)
                        );
                    @endphp

                    <div class="w-full max-h-[300px] overflow-y-auto" id="categoryTree">
                        @foreach ($parents as $parent)
                            @php $kids = $childrenByParent->get($parent->id, collect()); @endphp

                            <div class="category-group my-3">
                                <div class="flex items-center justify-between gap-2">
                                    <label class="flex items-center gap-2 grow text-[13px] font-bold text-[#3f3f46]">
                                        <input class="accent-[#ef394e] w-[17px] h-[17px] categories" type="checkbox"
                                               data-filter="{{ $parent->id }}">
                                        {{ $parent->title }}
                                    </label>

                                    @if ($kids->isNotEmpty())
                                        <button type="button"
                                                class="category-toggle flex items-center gap-1 p-1 rounded-md text-[#71717a] hover:bg-[#f4f4f5] cursor-pointer"
                                                aria-expanded="false"
                                                aria-label="نمایش زیردسته‌های {{ $parent->title }}">
                                            <span class="category-badge hidden min-w-4 h-4 px-1 rounded-full bg-[#ef394e] text-white text-[10px] leading-4 text-center"></span>
                                            <svg class="category-chevron w-4 h-4 transition-transform duration-200"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                 stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>

                                @if ($kids->isNotEmpty())
                                    <div class="category-children hidden mt-2 mr-2 pr-3 border-r border-[#e4e4e7]">
                                        @foreach ($kids as $child)
                                            <label class="flex items-center gap-2 my-2 text-[12px] text-[#71717a]">
                                                <input class="accent-[#ef394e] w-[15px] h-[15px] categories" type="checkbox"
                                                       data-filter="{{ $child->id }}">
                                                {{ $child->title }}
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        @foreach ($orphans as $child)
                            <label class="flex items-center gap-2 my-2 text-[12px] text-[#71717a]">
                                <input class="accent-[#ef394e] w-[15px] h-[15px] categories" type="checkbox"
                                       data-filter="{{ $child->id }}">
                                {{ $child->title }}
                            </label>
                        @endforeach
                    </div>
                </section>

                {{-- @if(isset($brands) && $brands->isNotEmpty())
                    <section class="p-[18px] border-b border-[#e4e4e7]">
                        <div class="font-bold text-sm mb-[15px]">برند</div>
                        <div id="brandList" class="w-full max-h-[220px] overflow-y-auto">
                            @foreach ($brands as $brand)
                                <label class="flex items-center gap-2 my-2 text-[12px] text-[#71717a] cursor-pointer">
                                    <input
                                        class="accent-[#ef394e] w-[15px] h-[15px] brands"
                                        type="checkbox"
                                        data-filter="{{ $brand->id }}"
                                        aria-label="فیلتر بر اساس برند {{ $brand->title }}">
                                    {{ $brand->title }}
                                </label>
                            @endforeach
                        </div>
                    </section>
                @endif --}}

                <section class="p-[18px] border-b border-[#e4e4e7]">
                    <div class="font-bold text-sm mb-[15px]">محدوده قیمت</div>
                    <div class="grid grid-cols-2 gap-2">
                        <input id="minPrice" type="number" placeholder="حداقل"
                               class="w-full border border-[#e4e4e7] rounded-lg p-[9px] outline-none text-[11px]">
                        <input id="maxPrice" type="number" placeholder="حداکثر"
                               class="w-full border border-[#e4e4e7] rounded-lg p-[9px] outline-none text-[11px]">
                    </div>
                </section>
                <section class="px-[18px]">
                    <label class="flex items-center gap-2 my-3 text-[13px] text-[#52525b]">
                        <input id="hasDescount" class="accent-[#ef394e] w-[17px] h-[17px]" type="checkbox">
                        تخفیف خورده
                    </label>
                </section>
                <section class="px-[18px]">
                    <label class="flex items-center gap-2 my-3 text-[13px] text-[#52525b]">
                        <input id="exists" class="accent-[#ef394e] w-[17px] h-[17px]" type="checkbox">
                        فقط کالاهای موجود
                    </label>
                </section>
            </aside>

            <section class="min-w-0">
                <div class="w-full hidden items-center gap-3 border-1 border-gray-200 rounded-xl mb-3">
                    <input type="text" class="w-full px-3.5 py-3 outline-none" id="searchInp">
                    <svg class="w-6 h-6 text-(--purple-btn) ml-2.5 cursor-pointer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                <div
                        class="bg-white border border-[#e4e4e7] rounded-xl p-3 md:px-[15px] flex flex-col md:flex-row md:items-center justify-between gap-3 mb-3.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs text-[#71717a]">مرتب‌سازی:</span>
                        <button
                                class="sort-btn text-xs border-0 bg-transparent text-[#ef394e] font-bold px-2.5 py-2 rounded-[7px] cursor-pointer"
                                data-sort-by="created_at" data-sort-type="desc">جدیدترین</button>
                        <button
                                class="sort-btn text-xs border-0 bg-transparent text-[#52525b] px-2.5 py-2 rounded-[7px] cursor-pointer"
                                data-sort-by="primary_price" data-sort-type="asc">ارزان‌ترین</button>
                        <button
                                class="sort-btn text-xs border-0 bg-transparent text-[#52525b] px-2.5 py-2 rounded-[7px] cursor-pointer"
                                data-sort-by="primary_price" data-sort-type="desc">گران‌ترین</button>
                    </div>
                    {{-- <button id="viewToggle"
                        class="border border-[#e4e4e7] bg-white rounded-[7px] w-9 h-[34px] self-end md:self-auto">▦</button> --}}
                </div>

                <div id="chips" class="block lg:hidden mb-3.5">
                    <button class="flex items-center gap-2 px-2 py-1 cursor-pointer rounded-full border border-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 fill-gray-800" viewBox="0 0 512 512">
                            <!--! Font Awesome Pro 6.5.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
                            <path d="M0 416c0 8.8 7.2 16 16 16l65.6 0c7.4 36.5 39.7 64 78.4 64s71-27.5 78.4-64L496 432c8.8 0 16-7.2 16-16s-7.2-16-16-16l-257.6 0c-7.4-36.5-39.7-64-78.4-64s-71 27.5-78.4 64L16 400c-8.8 0-16 7.2-16 16zm112 0a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zM304 256a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm48-80c-38.7 0-71 27.5-78.4 64L16 240c-8.8 0-16 7.2-16 16s7.2 16 16 16l257.6 0c7.4 36.5 39.7 64 78.4 64s71-27.5 78.4-64l65.6 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-65.6 0c-7.4-36.5-39.7-64-78.4-64zM192 144a48 48 0 1 1 0-96 48 48 0 1 1 0 96zm78.4-64C263 43.5 230.7 16 192 16s-71 27.5-78.4 64L16 80C7.2 80 0 87.2 0 96s7.2 16 16 16l97.6 0c7.4 36.5 39.7 64 78.4 64s71-27.5 78.4-64L496 112c8.8 0 16-7.2 16-16s-7.2-16-16-16L270.4 80z"/></svg>
                        <span class="text-sm text-gray-800">فیلتر </span>
                    </button>
                </div>
                <div id="products"
                        class="grid grid-cols-2 min-[431px]:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 bg-white border border-[#e4e4e7] rounded-xl overflow-hidden">
                        
                        @foreach ($products as $product)
                            @php
                                $stock = $product->type == 'pack' ? (int) $product->quantity : (int) $product->count;
                                $primaryPrice = $product->display_price ?? $product->primary_price;
                                $secondaryPrice = $product->display_secondary_price ?? $product->secondary_price;
                                $thirdPrice = (float) ($product->display_third_price ?: $product->third_price ?: 0);

                                if ($thirdPrice > 0) {
                                    $secondaryPrice = $thirdPrice;
                                }

                                $productPercent = $product->percent;
                                if ($secondaryPrice && $primaryPrice > 0) {
                                    $productPercent = round((($primaryPrice - $secondaryPrice) / $primaryPrice) * 100);
                                }
                            @endphp
                            <a @if($product->type == 'product') href="{{ route('product.show', [$product->id]) }}" @else href="{{ route('pack.single', $product->id) }}" @endif
                            class="group relative min-w-0 bg-white p-[17px] border-l border-b border-[#e4e4e7] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_6px_22px_rgba(0,0,0,.08)]">
                                @if ($productPercent > 0)
                                    <span
                                            class="absolute top-[25px] right-[25px] z-10 bg-[#ef394e] text-white rounded-[5px] text-[10px] px-[7px] py-1 in-fa">{{ $productPercent }} %</span>
                                @endif
                                {{-- <button
                                    class="absolute top-[22px] left-5 z-10 border-0 bg-white text-xl text-[#aaa]">♡</button> --}}
                                <img src="{{ asset('storage/'.($product->image ?? 'default.png')) }}"
                                    alt="{{ $product->title }}" loading="lazy"
                                    class="w-full aspect-square object-contain rounded-lg bg-[#f8f8f8] block mb-3.5">
                                <h3 class="m-0 mb-2.5 text-[13px] leading-[1.9] h-[50px] overflow-hidden">{{ $product->title }}</h3>

                                @if ($secondaryPrice)
                                    <div class="flex items-center justify-between gap-2">
                                        <strong class="text-[15px] in-fa">{{ number_format($secondaryPrice) }}</strong>
                                        <span
                                                class="text-[10px] text-[#71717a]">تومان
                                        </span>
                                    </div>
                                    <div class="line-through text-[#a1a1aa] text-[10px] in-fa">{{ number_format($primaryPrice) }} تومان</div>
                                @else
                                    <div class="flex items-center justify-between gap-2">
                                        <strong class="text-[15px] in-fa">{{ number_format($primaryPrice) }}</strong>
                                        <span
                                                class="text-[10px] text-[#71717a]">تومان
                                        </span>
                                    </div>
                                @endif
                                @if ($stock > 0)
                                    <div class="mt-2.5 text-[10px] text-[#16a34a]">● موجود در انبار</div>
                                @else
                                    <div class="mt-2.5 text-[10px] text-[#a31616]">● ناموجود</div>
                                @endif
                            </a>
                        @endforeach
                </div>

                <nav
                    id="pagination"
                    aria-label="صفحه‌بندی محصولات"
                    class="mt-7 flex flex-wrap items-center justify-center gap-2 rounded-2xl border border-[#f0dfe2] bg-gradient-to-l from-white via-[#fffafa] to-[#fff1f3] px-3 py-4 shadow-[0_8px_28px_rgba(190,24,56,.07)] {{ $products->hasPages() ? '' : 'hidden' }}"
                    data-current-page="{{ $products->currentPage() }}"
                    data-last-page="{{ $products->lastPage() }}"
                    data-per-page="{{ $products->perPage() }}"
                    data-total="{{ $products->total() }}">
                    @if ($products->hasPages())
                        @if ($products->onFirstPage())
                            <span class="min-w-10 h-10 px-3 inline-flex items-center justify-center rounded-xl border border-[#f1d5da] bg-white text-[#a1a1aa] opacity-50 cursor-not-allowed">قبلی</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" data-page="{{ $products->currentPage() - 1 }}" class="min-w-10 h-10 px-3 inline-flex items-center justify-center rounded-xl border border-[#f1d5da] bg-white text-[#52525b] hover:bg-[#fff0f2]">قبلی</a>
                        @endif

                        @for ($page = 1; $page <= $products->lastPage(); $page++)
                            @if ($page == $products->currentPage())
                                <span aria-current="page" class="min-w-10 h-10 px-3 inline-flex items-center justify-center rounded-xl bg-[#ef394e] text-white font-bold shadow-md">{{ number_format($page, 0, '.', ',') }}</span>
                            @else
                                <a href="{{ $products->url($page) }}" data-page="{{ $page }}" class="min-w-10 h-10 px-3 inline-flex items-center justify-center rounded-xl border border-[#f1d5da] bg-white text-[#52525b] hover:bg-[#fff0f2]">{{ number_format($page, 0, '.', ',') }}</a>
                            @endif
                        @endfor

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" data-page="{{ $products->currentPage() + 1 }}" class="min-w-10 h-10 px-3 inline-flex items-center justify-center rounded-xl border border-[#f1d5da] bg-white text-[#52525b] hover:bg-[#fff0f2]">بعدی</a>
                        @else
                            <span class="min-w-10 h-10 px-3 inline-flex items-center justify-center rounded-xl border border-[#f1d5da] bg-white text-[#a1a1aa] opacity-50 cursor-not-allowed">بعدی</span>
                        @endif
                    @endif
                    <span class="w-full pt-1 text-center text-[11px] text-[#888]">نمایش {{ number_format($products->firstItem() ?? 0, 0, '.', ',') }} تا {{ number_format($products->lastItem() ?? 0, 0, '.', ',') }} از {{ number_format($products->total(), 0, '.', ',') }} محصول</span>
                </nav>

                <div id="empty"
                     class="hidden bg-white border border-[#e4e4e7] rounded-xl text-center p-[70px_20px] col-span-2 min-[431px]:col-span-2 md:col-span-3 lg:col-span-4">
                    <div class="text-[45px]">🔎</div>
                    <h2 class="text-lg">محصولی پیدا نشد</h2>
                    <p class="text-[13px] text-[#777]">عبارت جستجو یا فیلترها را تغییر دهید و دوباره امتحان کنید.</p>
                </div>

            </section>
        </div>
    </main>

    <script src="{{ asset('js/filterStore.js') }}"></script>
    <script>
        (() => {
            const tree = document.getElementById('categoryTree');
            if (!tree) return;

            // نمایش تعداد زیردسته‌های تیک‌خورده روی دکمه، وقتی لیست بسته است
            const refreshBadge = group => {
                const badge = group.querySelector('.category-badge');
                if (!badge) return;

                const count = group.querySelectorAll('.category-children input:checked').length;

                badge.textContent = count.toLocaleString('fa-IR');
                badge.classList.toggle('hidden', count === 0);
            };

            // باز و بسته کردن زیردسته‌ها
            tree.addEventListener('click', event => {
                const button = event.target.closest('.category-toggle');
                if (!button) return;

                const group = button.closest('.category-group');
                const children = group.querySelector('.category-children');
                const isOpen = !children.classList.toggle('hidden');

                button.setAttribute('aria-expanded', String(isOpen));
                button.querySelector('.category-chevron').classList.toggle('rotate-180', isOpen);
            });

            tree.addEventListener('change', event => {
                const group = event.target.closest('.category-group');
                if (group) refreshBadge(group);
            });

            // «حذف فیلترها» چک‌باکس‌ها را بدون رویداد change خالی می‌کند
            document.getElementById('resetFilters')?.addEventListener('click', () => {
                setTimeout(() => tree.querySelectorAll('.category-group').forEach(refreshBadge));
            });
        })();
    </script>
@endsection