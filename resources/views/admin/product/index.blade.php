@extends('admin.app.dashboard')
@section('title', 'شهرپشم | همه محصولات')
@section('content')

    <style>
        .ellipsis-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <div id="deleteAllMessage"
    class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
        w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
        flex items-center gap-3 px-4 py-3
        rounded-2xl bg-white border border-emerald-100
        shadow-[0_10px_40px_rgba(0,0,0,0.10)]
        transition-all duration-500
        @if (!session('deleteAllMessage')) invisible opacity-0 -translate-y-4 @endif">

    <div
        class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
            flex items-center justify-center text-emerald-600">
        <!-- <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg> -->
        !
    </div>

    <div class="flex-1 min-w-0">
        <p class="text-sm font-bold text-gray-800">
            {{ session('deleteAllMessage') }}
        </p>
        
    </div>

    <button type="button"
        onclick="this.closest('#deleteAllMessage').classList.add('invisible','opacity-0','-translate-y-4')"
        class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
            text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
<div id="deleteAllSuccess"
    class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
        w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
        flex items-center gap-3 px-4 py-3
        rounded-2xl bg-white border border-emerald-100
        shadow-[0_10px_40px_rgba(0,0,0,0.10)]
        transition-all duration-500
        @if (!session('deleteAllSuccess')) invisible opacity-0 -translate-y-4 @endif">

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
            {{ session('deleteAllSuccess') }}
        </p>
        
    </div>

    <button type="button"
        onclick="this.closest('#deleteAllSuccess').classList.add('invisible','opacity-0','-translate-y-4')"
        class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
            text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>

    @if (session('message'))
        <div
            class="modal py-5 px-8 rounded-lg shadow-lg bg-slate-100 fixed top-10 right-10 z-5 flex justify-center items-center transition-all duration-300">
            <span class="font-bold text-sm text-slate-500"> {{ session('message') }} </span>
        </div>
    @endif

    <div class="w-full flex flex-col pb-6" dir="rtl">
        <form action="{{ route('product.deleteAll') }}" method="POST"
            class="w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @csrf
            {{-- سربرگ لیست --}}
            <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-right">
                    <h2 class="text-lg font-bold text-slate-800">مدیریت محصولات</h2>
                    <p class="mt-1 text-xs text-slate-500">مشاهده، بررسی و مدیریت محصولات فروشگاه</p>
                </div>

                <div class="flex items-center gap-2 self-start rounded-xl bg-blue-50 px-3 py-2 sm:self-auto">
                    <span class="text-xs text-blue-700">تعداد محصولات</span>
                    <span
                        class="min-w-7 rounded-lg bg-white px-2 py-1 text-center text-sm font-bold text-blue-700 shadow-sm">
                        {{ $products->count() }}
                    </span>
                </div>
            </div>

            {{-- نوار ابزار --}}
            <div
                class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-3">
                <label for="all" class="flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
                    <input type="checkbox" id="all" onchange="checkAll()"
                        class="size-4 cursor-pointer rounded border-slate-300 accent-blue-600">
                    انتخاب همه محصولات
                </label>

                {{-- حذف گروهی در نسخه فعلی فرم و مسیر فعال ندارد؛ دکمه عمداً غیرفعال است. --}}
                <button type="submit"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-red-200 px-3 py-2 text-xs font-medium text-red-400"
                    id="deleteAllBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 448 512" aria-hidden="true">
                        <path fill="currentColor"
                            d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80z" />
                    </svg>
                   
                </button>
            </div>

            {{-- جدول محصولات --}}
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-right" dir="rtl">
                    <thead class="sticky top-0 z-10 bg-slate-100/95">
                        <tr class="text-xs font-bold text-slate-600">
                            <th scope="col" class="w-20 px-4 py-4 text-center">ردیف</th>
                            <th scope="col" class="w-[22%] px-4 py-4">عنوان محصول</th>
                            <th scope="col" class="w-28 px-4 py-4 text-center">تصویر</th>
                            <th scope="col" class="w-[25%] px-4 py-4">خلاصه</th>
                            <th scope="col" class="w-[22%] px-4 py-4">قیمت‌ها</th>
                            <th scope="col" class="w-[22%] px-4 py-4">دسته‌بندی‌ها</th>
                            <th scope="col" class="w-36 px-4 py-4 text-center">عملیات</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($products as $product)
                            <tr class="transition-colors duration-150 hover:bg-slate-50/80">
                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <input type="checkbox"
                                            class="check size-4 cursor-pointer rounded border-slate-300 accent-blue-600"
                                            name="products[]" value="{{ $product->id }}"
                                            aria-label="انتخاب {{ $product->title }}">
                                        <span class="text-xs tabular-nums text-slate-500">{{ $loop->iteration }}</span>
                                    </div>
                                </td>

                                <td class="px-4 py-4">
                                    <a href="{{ route('product.show', $product->id) }}">
                                        <span class="block max-w-xs truncate text-sm font-bold text-slate-800"
                                            title="{{ $product->title }}">{{ $product->title }}</span>
                                        <span class="mt-1 block text-[11px] text-slate-400">شناسه:
                                            {{ $product->id }}</span>
                                    </a>
                                </td>

                                <td class="px-4 py-4">
                                    <a href="{{ route('product.show', $product->id) }}">
                                        <div class="flex justify-center w-14">
                                            <img src="{{ asset('storage/' . ($product['mainImg'] ?? 'default.jpg')) }}"
                                                alt="{{ $product->title }}" loading="lazy"
                                                class="size-14 rounded-xl border border-slate-200 bg-slate-50 object-cover">
                                        </div>
                                    </a>
                                </td>

                                <td class="px-4 py-4">
                                    <a href="{{ route('product.show', $product->id) }}">
                                        <p class="max-w-xs text-xs leading-6 text-slate-600 max-h-12 ellipsis-2">
                                            {{ $product->summary ?: 'خلاصه‌ای برای این محصول ثبت نشده است.' }}
                                        </p>
                                    </a>
                                </td>

                                <td class="px-4 py-4">
                                    @php
                                        $hasVariablePrice = !empty($product->product_features) && count($product->product_features) > 0;
                                        $listPrimaryPrice = $product->primary_price;
                                        $listSecondaryPrice = $product->secondary_price;
                                        $listThirdPrice = $product->third_price;
                                    @endphp
                                    @if ($hasVariablePrice)
                                        <span class="inline-flex rounded-lg bg-amber-50 px-2.5 py-1.5 text-[11px] font-bold text-amber-700">دارای قیمت ویژه</span>
                                    @else
                                        <div class="space-y-1 text-xs">
                                            @if ($listPrimaryPrice !== null && $listPrimaryPrice !== '')
                                                <div class="text-slate-500">اصلی: <span class="tabular-nums">{{ number_format((float) $listPrimaryPrice) }}</span> تومان</div>
                                            @endif
                                            @if ($listSecondaryPrice !== null && $listSecondaryPrice !== '')
                                                <div class="text-slate-500">دوم: <span class="tabular-nums">{{ number_format((float) $listSecondaryPrice) }}</span> تومان</div>
                                            @endif
                                            @if ($listThirdPrice !== null && $listThirdPrice !== '')
                                                <div class="font-bold text-emerald-700">ویژه: <span class="tabular-nums">{{ number_format((float) $listThirdPrice) }}</span> تومان</div>
                                            @endif
                                            @if (($listPrimaryPrice === null || $listPrimaryPrice === '') && ($listSecondaryPrice === null || $listSecondaryPrice === '') && ($listThirdPrice === null || $listThirdPrice === ''))
                                                <span class="text-slate-400">استعلام قیمت</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>

                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse ($product['categories'] as $category)
                                            <span
                                                class="inline-flex rounded-lg bg-blue-50 px-2 py-1 text-[11px] font-medium text-blue-700">
                                                {{ $category['title'] }}
                                            </span>
                                        @empty
                                            <span class="text-xs text-slate-400">بدون دسته‌بندی</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        @can('access',['single_product'])
                                            <a href="{{ route('product.show', $product->id) }}"
                                                class="inline-flex size-9 items-center justify-center rounded-lg bg-sky-50 text-sky-600 transition hover:bg-sky-100"
                                                title="مشاهده محصول" aria-label="مشاهده محصول">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 576 512"
                                                    aria-hidden="true">
                                                    <path fill="currentColor"
                                                        d="M288 80c-65.2 0-118.8 29.6-159.9 67.7C89.6 183.5 63 226 49.4 256c13.6 30 40.2 72.5 78.6 108.3C169.2 402.4 222.8 432 288 432s118.8-29.6 159.9-67.7C486.4 328.5 513 286 526.6 256c-13.6-30-40.2-72.5-78.6-108.3C406.8 109.6 353.2 80 288 80zM95.4 112.6C142.5 68.8 207.2 32 288 32s145.5 36.8 192.6 80.6c46.8 43.5 78.1 95.4 93 131.1c3.3 7.9 3.3 16.7 0 24.6c-14.9 35.7-46.2 87.7-93 131.1C433.5 443.2 368.8 480 288 480s-145.5-36.8-192.6-80.6C48.6 356 17.3 304 2.5 268.3c-3.3-7.9-3.3-16.7 0-24.6C17.3 208 48.6 156 95.4 112.6zM288 336c44.2 0 80-35.8 80-80s-35.8-80-80-80c-.7 0-1.3 0-2 0c1.3 5.1 2 10.5 2 16c0 35.3-28.7 64-64 64c-5.5 0-10.9-.7-16-2c0 .7 0 1.3 0 2c0 44.2 35.8 80 80 80zm0-208a128 128 0 1 1 0 256 128 128 0 0 1 0-256z" />
                                                </svg>
                                            </a>
                                        @endcan
                                        @can('access',['edit_product'])
                                            <button type="button" onclick="editForm('open', {{ $product->id }})"
                                                class="inline-flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 transition hover:bg-emerald-100"
                                                title="ویرایش محصول" aria-label="ویرایش محصول">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 512 512"
                                                    aria-hidden="true">
                                                    <path fill="currentColor"
                                                        d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1 377.9 88 407 58.9c9.4-9.4 24.6-9.4 33.9 0zM209.8 256.2L344 121.9 390.1 168 255.8 302.2c-2.9 2.9-6.5 5-10.4 6.1l-58.5 16.7 16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4zM373.1 25L175.8 222.2c-8.7 8.7-15 19.4-18.3 31.1l-28.6 100c-2.4 8.4-.1 17.4 6.1 23.6s15.2 8.5 23.6 6.1l100-28.6c11.8-3.4 22.5-9.7 31.1-18.3L487 138.9c28.1-28.1 28.1-73.7 0-101.8L474.9 25C446.8-3.1 401.2-3.1 373.1 25zM88 64C39.4 64 0 103.4 0 152V424c0 48.6 39.4 88 88 88H360c48.6 0 88-39.4 88-88V312c0-13.3-10.7-24-24-24s-24 10.7-24 24V424c0 22.1-17.9 40-40 40H88c-22.1 0-40-17.9-40-40V152c0-22.1 17.9-40 40-40H200c13.3 0 24-10.7 24-24s-10.7-24-24-24H88z" />
                                                </svg>
                                            </button>
                                        @endcan
                                        @can('access',['delete_product'])
                                            <button type="button" data-title="{{ $product->title }}"
                                                onclick="deleteProduct('open', {{ $product->id }}, this.dataset.title)"
                                                class="inline-flex size-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100"
                                                title="حذف محصول" aria-label="حذف محصول">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 448 512"
                                                    aria-hidden="true">
                                                    <path fill="currentColor"
                                                        d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80zm80 64V400c0 8.8-7.2 16-16-16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16-16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16-16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16z" />
                                                </svg>
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="mx-auto flex max-w-sm flex-col items-center">
                                        <span
                                            class="mb-3 flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="size-7" viewBox="0 0 576 512"
                                                aria-hidden="true">
                                                <path fill="currentColor"
                                                    d="M528.1 301.3l47.3-118.2c3.9-9.8-3.3-20.6-13.9-20.6H14.5C3.9 162.5-3.3 173.3.6 183.1l47.3 118.2c3.9 9.8 13.3 16.2 23.8 16.2H504.3c10.5 0 19.9-6.4 23.8-16.2zM64 352v96c0 17.7 14.3 32 32 32h384c17.7 0 32-14.3 32-32v-96H64z" />
                                            </svg>
                                        </span>
                                        <p class="text-sm font-bold text-slate-700">هنوز محصولی ثبت نشده است</p>
                                        <p class="mt-1 text-xs text-slate-400">بعد از افزودن محصول، فهرست آن در این قسمت
                                            نمایش داده می‌شود.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>


    {{-- start confirmDelete popup --}}
    <div id="confirmDeletePopup"
        class="w-full h-dvh fixed top-0 left-0 z-999 invisible opacity-0 transition-all duration-400">
        <div class="size-full relative">
            <div class="size-full bg-black/40 absolute top-0 left-0" onclick="deleteProduct('close')"></div>
            <div
                class="w-11/12 md:w-1/2 xl:w-1/3 2xl:container 2xl:w-1/3 mx-auto border border-[#D5DFE4] rounded-[10px] text-[#425A8B] p-5 bg-white absolute right-1/2 translate-x-1/2 top-1/2 -translate-y-1/2">
                <div class="relative">
                    <button class="absolute -top-4 -left-4 size-6 flex flex-col justify-center items-center cursor-pointer"
                        onclick="deleteProduct('close')">
                        <span class="w-full h-0.5 rounded-full bg-slate-500 rotate-45 translate-y-1/2"></span>
                        <span class="w-full h-0.5 rounded-full bg-slate-500 -rotate-45 -translate-y-1/2"></span>
                    </button>
                </div>
                <div class="">
                    <p>آیا از حذف محصول <span id="confirmDeleteProName" class="font-bold"> </span> اطمینان دارید؟ </p>
                    <div class="flex items-center justify-center gap-5 mt-10">
                        <a id="yes" class="py-2 px-4 bg-green-200 text-green-500 rounded-xl shadow-lg">بله</a>
                        <span class="py-2 px-4 bg-red-200 text-red-500 rounded-xl shadow-lg cursor-pointer"
                            onclick="deleteProduct('close')">خیر</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- end confirmDelete popup --}}


    {{-- پاپ‌آپ ویرایش محصول؛ ساختار همسان با فرم ایجاد --}}
    <style>
        input[type=text],
        input[type=number],
        input[type=file],
        select,
        textarea {
            background-color: #f8f9fb !important;
            border: 1px solid #f8f9fb !important;
            padding-block: 8px !important;
        }

        .product-form-shell {
            --pf-primary: #4C6B62;
            --pf-primary-dark: #3B554D;
            --pf-border: #E9E2D9;
            --pf-muted: #87978F;
            --pf-accent: #EA9CA1;
            --pf-accent-soft: #F5E8E6;
            --pf-sage: #95ADA2;
            --pf-lavender: #B4A0D4;
            color: #344B43;
        }

        .product-form-shell .pf-card {
            background: #fff;
            border: 1px solid var(--pf-border);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 5px 22px rgba(76, 107, 98, .07);
        }

        .product-form-shell .pf-card select,
        input {
            background-color: #fff !important;
        }

        .product-form-shell .pf-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid #F0EAE2;
        }

        .product-form-shell .pf-card-title {
            font-size: 15px;
            font-weight: 800;
            color: #344B43;
        }

        .product-form-shell .pf-card-desc {
            margin-top: 5px;
            color: var(--pf-muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .product-form-shell label {
            display: block;
            margin-bottom: 8px;
            color: #465F56;
            font-size: 13px;
            font-weight: 650;
        }

        /* چیدمان اختصاصی گزینه‌های دسته‌بندی؛ جلوگیری از override شدن flex توسط استایل عمومی label */
        .product-form-shell label[data-category-option] {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            width: 100%;
            margin: 0;
            text-align: right;
        }

        .product-form-shell label[data-category-option] .category-checkbox {
            display: block;
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            margin: 0;
        }

        .product-form-shell label[data-category-option]>span.flex-1 {
            display: block;
            min-width: 0;
            flex: 1 1 auto;
            margin: 0;
            line-height: 1.8;
            white-space: normal;
        }

        .product-form-shell input:not([type=checkbox]):not([type=file]):not([type=color]),
        .product-form-shell textarea,
        .product-form-shell select:not(.attribute-select) {
            width: 100%;
            min-width: 0;
            border: 1px solid #E8E3DA;
            border-radius: 11px;
            background: #FBF6EF;
            padding: 11px 13px;
            color: #465F56;
            font-size: 13px;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .product-form-shell input:focus,
        .product-form-shell textarea:focus,
        .product-form-shell select:focus {
            border-color: #95ADA2;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(76, 107, 98, .12);
        }

        .product-form-shell input::placeholder,
        .product-form-shell textarea::placeholder {
            color: #A6ADA6;
        }

        .product-form-shell input[type=file] {
            width: 100%;
            border: 1px dashed #D8D0C5;
            border-radius: 12px;
            background: #FBF6EF;
            padding: 12px;
            color: #65766E;
            font-size: 12px;
        }

        .product-form-shell .pf-field {
            min-width: 0;
        }

        .product-form-shell .pf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border-radius: 11px;
            padding: 10px 15px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .product-form-shell .pf-btn-primary {
            background: #4C6B62;
            color: white;
            box-shadow: 0 5px 12px rgba(76, 107, 98, .18);
        }

        .product-form-shell .pf-btn-primary:hover {
            background: #3B554D;
            transform: translateY(-1px);
        }

        .product-form-shell .pf-btn-soft {
            background: #F5E8E6;
            color: #4C6B62;
        }

        .product-form-shell .pf-btn-soft:hover {
            background: #EDE4DA;
        }

        .product-form-shell .pf-danger {
            background: #FBEAEC;
            color: #C65D6D;
            border-radius: 9px;
            padding: 8px 11px;
            font-size: 12px;
            font-weight: 650;
        }

        .product-form-shell .pf-danger:hover {
            background: #F6DADD;
        }

        .product-form-shell .attribute-item,
        .product-form-shell .package-item {
            border: 1px solid #E8E3DA;
            border-radius: 15px;
            padding: 17px;
            background: #FBF6EF;
        }

        .product-form-shell .attribute-item input,
        .product-form-shell .attribute-item select,
        .product-form-shell .package-item input,
        .product-form-shell .package-item select {
            border: 1px solid #E8E3DA;
            border-radius: 10px;
            padding: 10px 12px;
            background: white;
            width: 100%;
            min-width: 0;
            font-size: 13px;
            outline: none;
        }

        .product-form-shell .attribute-value-input[type=color] {
            height: 2.75rem;
            padding: 4px;
            cursor: pointer;
            flex: 0 0 6rem;
        }

        .product-form-shell .attribute-value-input[type=color]::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        .product-form-shell .attribute-value-input[type=color]::-webkit-color-swatch,
        .product-form-shell .attribute-value-input[type=color]::-moz-color-swatch {
            border: 0;
            border-radius: .5rem;
        }

        .product-form-shell .pf-error {
            display: block;
            margin-top: 6px;
            color: #D96F7D;
            font-size: 11px;
        }

        .product-form-shell .category-checkbox {
            accent-color: #4C6B62;
        }

        .product-form-shell [data-category-option].is-selected {
            background: #EDF3EF;
        }

        .product-form-shell .category-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            max-width: 100%;
            border: 1px solid #DCE8DF;
            border-radius: 999px;
            background: #EDF3EF;
            padding: 6px 9px;
            color: #4C6B62;
            font-size: 11px;
            font-weight: 700;
        }

        .product-form-shell .category-chip button {
            display: inline-flex;
            width: 17px;
            height: 17px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #DCE8DF;
            color: #3B554D;
            line-height: 1;
        }

        .product-form-shell .category-chip button:hover {
            background: #D2E1D7;
        }

        .product-form-shell .pf-hint {
            color: #87978F;
            font-size: 11px;
            line-height: 1.9;
        }

        .product-form-shell .pf-icon {
            display: flex;
            width: 38px;
            height: 38px;
            flex: none;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f8f9fb;
            color: #4C6B62;
        }

        .product-form-shell .pf-icon:hover+p {
            visibility: visible;
            opacity: 1;
        }

        .product-form-shell .pf-switch {
            position: relative;
            display: inline-flex;
            width: 48px;
            height: 27px;
            cursor: pointer;
        }

        .product-form-shell .pf-switch input {
            position: absolute;
            opacity: 0;
        }

        .product-form-shell .pf-switch span:first-of-type {
            width: 100%;
            height: 100%;
            border-radius: 99px;
            background: #D8D0C5;
            transition: .2s;
        }

        .product-form-shell .pf-switch span:last-of-type {
            position: absolute;
            top: 4px;
            left: 4px;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 1px 4px #0002;
            transition: .2s;
        }

        .product-form-shell .pf-switch input:checked+span:first-of-type {
            background: #4C6B62;
        }

        .product-form-shell .pf-switch input:checked~span:last-of-type {
            transform: translateX(21px);
        }

        @media(max-width:640px) {
            .product-form-shell .pf-card {
                padding: 16px;
                border-radius: 15px
            }

            .product-form-shell .pf-card-head {
                margin-bottom: 15px
            }
        }

        /* تنظیم دقیق موقعیت تیک چک‌باکس دسته‌بندی */
        .product-form-shell .category-checkbox {
            appearance: none;
            -webkit-appearance: none;
            position: relative;
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            margin: 0;
            border: 1.5px solid #95ADA2;
            border-radius: 4px;
            background: #fff;
            cursor: pointer;
        }

        /* تیک سفارشی */
        .product-form-shell .category-checkbox:checked {
            /* background: #4C6B62; */
            border-color: #4C6B62;
        }

        .product-form-shell .category-checkbox:checked::after {
            content: "";
            position: absolute;
            top: 1px;
            left: 4px;
            width: 4px;
            height: 8px;
            border: solid rgb(148, 16, 255);
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }


        /* ==========================================
                                   طراحی بخش ویژگی‌های محصول
                                ========================================== */

        .product-form-shell #product-attributes-list,
        .product-form-shell #packages-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* کارت ویژگی */
        .product-form-shell .attribute-item {
            padding: 18px;
            border: 1px solid #E9E2D9;
            border-radius: 15px;
            background: #f8f9fb;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-form-shell .attribute-item:hover {
            border-color: #D5E2D9;
            box-shadow: 0 4px 14px rgba(76, 107, 98, .05);
        }

        /* کارت محصول متغیر */
        .product-form-shell .package-item {
            padding: 20px;
            border: 1px solid #E9E2D9;
            border-radius: 16px;
            background: #FBF6EF;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-form-shell .package-item:hover {
            border-color: #D5E2D9;
        }

        /* عنوان ویژگی‌ها و پکیج‌ها */
        .product-form-shell .attribute-item label,
        .product-form-shell .package-item label {
            display: block;
            margin-bottom: 8px;
            color: #465F56;
            font-size: 12px;
            font-weight: 750;
        }

        /* ورودی‌های داخل ویژگی و پکیج */
        .product-form-shell .attribute-item input:not([type="color"]),
        .product-form-shell .attribute-item select,
        .product-form-shell .package-item input,
        .product-form-shell .package-item select {
            width: 100%;
            min-width: 0;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid #E8E3DA;
            border-radius: 10px;
            outline: none;
            background: #FFFFFF;
            color: #465F56;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-form-shell .attribute-item input:focus,
        .product-form-shell .attribute-item select:focus,
        .product-form-shell .package-item input:focus,
        .product-form-shell .package-item select:focus {
            border-color: #95ADA2;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, .10);
        }

        /* ورودی رنگ */
        .product-form-shell .attribute-item input[type="color"] {
            width: 100%;
            height: 43px;
            padding: 4px;
            border: 1px solid #E8E3DA;
            border-radius: 10px;
            background: white;
            cursor: pointer;
        }

        /* ردیف مقادیر ویژگی */
        .product-form-shell .attribute-values {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .product-form-shell .attribute-value-item {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 8px;
            border: 1px solid #E9E2D9;
            border-radius: 12px;
            background: #FFFFFF;
        }

        .product-form-shell .attribute-value-item input {
            flex: 1;
            min-width: 0;
            border: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        /* دکمه افزودن مقدار */
        .product-form-shell .add-attribute-value,
        .product-form-shell .add-package-attribute {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-radius: 9px;
            padding: 9px 12px;
            background: #EDF3EF;
            color: #4C6B62;
            font-size: 11px;
            font-weight: 750;
            transition: .2s;
        }

        .product-form-shell .add-attribute-value:hover,
        .product-form-shell .add-package-attribute:hover {
            background: #DCE8DF;
            color: #3B554D;
        }

        /* دکمه‌های حذف */
        .product-form-shell .remove-attribute,
        .product-form-shell .remove-package,
        .product-form-shell .remove-attribute-value {
            flex: none;
            border: 1px solid #F2DCDD;
            border-radius: 9px;
            background: #FBEAEC;
            color: #C65D6D;
            font-size: 11px;
            font-weight: 750;
            transition: .2s;
        }

        .product-form-shell .remove-attribute:hover,
        .product-form-shell .remove-package:hover,
        .product-form-shell .remove-attribute-value:hover {
            border-color: #EEC7CC;
            background: #F6DADD;
        }

        /* جداکننده بخش‌ها */
        .product-form-shell .attribute-values-container,
        .product-form-shell .package-attributes-section {
            border-color: #E9E2D9;
        }

        /* عنوان پکیج */
        .product-form-shell .package-heading {
            color: #344B43;
            font-size: 13px;
            font-weight: 850;
        }

        /* موبایل */
        @media (max-width: 640px) {

            .product-form-shell .attribute-item,
            .product-form-shell .package-item {
                padding: 14px;
                border-radius: 13px;
            }

            .product-form-shell .attribute-value-item {
                gap: 7px;
                padding: 6px;
            }

            .product-form-shell .remove-attribute-value {
                padding: 7px 9px;
            }
        }

        /* ==========================================
                                   Product Tree - diycenter
                                ========================================== */

        .product-form-shell .tree-product-intro {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 15px;
            margin-bottom: 18px;
            border: 1px solid #DCE8DF;
            border-radius: 13px;
            background: #F6F9F5;
        }

        .product-form-shell .tree-product-intro strong {
            color: #344B43;
            font-size: 13px;
            font-weight: 850;
        }

        .product-form-shell .tree-product-intro p {
            margin-top: 5px;
            color: #87978F;
            font-size: 11px;
            line-height: 1.8;
        }

        .product-form-shell .tree-product-badge {
            padding: 6px 10px;
            border-radius: 8px;
            background: #E8F0EA;
            color: #4C6B62;
            font-size: 10px;
            font-weight: 800;
        }

        .product-form-shell .product-tree {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .product-form-shell .tree-feature {
            position: relative;
            min-width: 0;
            padding: 14px;
            border: 1px solid #DCE8DF;
            border-radius: 14px;
            background: #F8FAF7;
        }

        .product-form-shell .tree-feature-head,
        .product-form-shell .tree-value-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .product-form-shell .tree-feature-title,
        .product-form-shell .tree-value-title {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            color: #344B43;
            font-size: 12px;
            font-weight: 850;
        }

        .product-form-shell .tree-toggle {
            display: flex;
            width: 27px;
            height: 27px;
            flex: none;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #E8F0EA;
            color: #4C6B62;
            cursor: pointer;
        }

        .product-form-shell .tree-toggle:hover {
            background: #DCE8DF;
        }

        .product-form-shell .tree-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .product-form-shell .tree-action {
            padding: 7px 9px;
            border-radius: 8px;
            background: #EDF3EF;
            color: #4C6B62;
            font-size: 10px;
            font-weight: 750;
            transition: .2s;
        }

        .product-form-shell .tree-action:hover {
            background: #DCE8DF;
        }

        .product-form-shell .tree-action-danger {
            background: #FBEAEC;
            color: #C65D6D;
        }

        .product-form-shell .tree-action-danger:hover {
            background: #F6DADD;
        }

        .product-form-shell .tree-feature-body {
            margin-top: 13px;
            padding-right: 17px;
            border-right: 2px solid #DCE8DF;
        }

        .product-form-shell .tree-value {
            position: relative;
            margin-top: 10px;
            padding: 12px;
            border: 1px solid #E9E2D9;
            border-radius: 12px;
            background: #fff;
        }

        .product-form-shell .tree-value-name {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            color: #465F56;
            font-size: 12px;
            font-weight: 750;
        }

        .product-form-shell .tree-default-option {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            color: #4C6B62;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .product-form-shell .tree-default-option input[type="radio"] {
            width: 14px;
            height: 14px;
            margin: 0;
            accent-color: #4C6B62;
            cursor: pointer;
        }

        .product-form-shell .tree-value-dot {
            width: 7px;
            height: 7px;
            flex: none;
            border-radius: 50%;
            background: #95ADA2;
        }

        .product-form-shell .tree-price-box {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 12px;
            padding: 12px;
            border-radius: 10px;
            background: #f8f9fb;
        }

        .product-form-shell .tree-price-box label {
            margin-bottom: 6px;
            font-size: 11px;
        }

        .product-form-shell .tree-price-box input {
            min-height: 39px;
            padding: 8px 10px;
            border: 1px solid #E8E3DA;
            border-radius: 9px;
            background-color: #fff !important;
            font-size: 12px;
        }

        .product-form-shell .tree-children {
            margin-top: 12px;
            padding-right: 17px;
            border-right: 2px solid #E9E2D9;
        }

        .product-form-shell .tree-add-form {
            display: flex;
            align-items: end;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 12px;
            padding: 12px;
            border: 1px dashed #95ADA2;
            border-radius: 11px;
            background: #F6F9F5;
        }

        .product-form-shell .tree-add-form .tree-add-field {
            flex: 1;
            min-width: 150px;
        }

        .product-form-shell .tree-add-form label {
            margin-bottom: 6px;
            font-size: 11px;
        }

        .product-form-shell .tree-add-form input {
            min-height: 40px;
            padding: 9px 11px;
            border: 1px solid #DCE8DF;
            border-radius: 9px;
            background: white;
            font-size: 12px;
        }

        .product-form-shell .tree-add-form button {
            min-height: 40px;
            padding: 8px 13px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 750;
        }

        .product-form-shell .tree-add-confirm {
            background: #4C6B62;
            color: white;
        }

        .product-form-shell .tree-add-cancel {
            background: #F5E8E6;
            color: #4C6B62;
        }

        .product-form-shell .product-tree-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            padding: 30px 15px;
            border: 1px dashed #DCE8DF;
            border-radius: 13px;
            background: #f8f9fb;
            text-align: center;
        }

        .product-form-shell .product-tree-empty .empty-icon {
            display: flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #F5E8E6;
            color: #4C6B62;
            font-size: 23px;
        }

        .product-form-shell .product-tree-empty strong {
            color: #465F56;
            font-size: 12px;
        }

        .product-form-shell .product-tree-empty p {
            color: #87978F;
            font-size: 11px;
        }

        .product-form-shell .product-tree-summary {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 17px;
            padding-top: 14px;
            border-top: 1px solid #F0EAE2;
            color: #87978F;
            font-size: 11px;
        }

        .product-form-shell .product-tree-summary strong {
            color: #4C6B62;
            font-weight: 850;
        }

        @media(max-width:640px) {
            .product-form-shell .tree-feature {
                padding: 11px;
            }

            .product-form-shell .tree-feature-body,
            .product-form-shell .tree-children {
                padding-right: 10px;
            }

            .product-form-shell .tree-price-box {
                grid-template-columns: 1fr;
            }

            .product-form-shell .tree-actions {
                width: 100%;
            }
        }

        .product-form-shell .tree-edit-input {
            width: 140px !important;
            min-width: 100px !important;
            min-height: 34px !important;
            padding: 6px 9px !important;
            border: 1px solid #95ADA2 !important;
            border-radius: 8px !important;
            background: #fff !important;
            color: #344B43 !important;
            font-size: 12px !important;
            outline: none;
        }

        .product-form-shell .tree-edit-input:focus {
            border-color: #4C6B62 !important;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, .1) !important;
        }

        .tree-feature-select {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #dbe3df;
            border-radius: 10px;
            background: #fff;
            color: #334155;
            outline: none;
            direction: rtl;
        }

        .tree-feature-select:focus {
            border-color: #4c6b62;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, 0.10);
        }

        .tree-add-hint {
            padding: 12px;
            border-radius: 10px;
            background: #f8faf9;
            color: #64748b;
            font-size: 13px;
        }

        .tree-select {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #dce3df;
            border-radius: 10px;
            background: #fff;
            outline: none;
        }

        .tree-select:focus {
            border-color: #4c6b62;
        }

        .tree-color-input {
            width: 48px;
            height: 42px;
            padding: 3px;
            border: 1px solid #dce3df;
            border-radius: 9px;
            cursor: pointer;
            background: #fff;
        }

        .tree-color-preview {
            display: inline-block;
            width: 22px;
            height: 22px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            flex-shrink: 0;
        }

        /* ===== ویژگی‌های ثابت (کومبوباکس) ===== */
        .product-form-shell #attrs-wrapper {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .product-form-shell .attr-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border: 1px solid #E9E2D9;
            border-radius: 14px;
            background: #f8f9fb;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-form-shell .attr-row:hover {
            border-color: #D5E2D9;
            box-shadow: 0 4px 14px rgba(76, 107, 98, .05);
        }

        .product-form-shell .attr-combo,
        .product-form-shell .attr-value {
            position: relative;
            flex: 1 1 0;
            min-width: 0;
        }

        .product-form-shell .attr-row .attr-combo input.attr-title-input[type=text],
        .product-form-shell .attr-row .attr-value input.attr-value-input[type=text] {
            width: 100%;
            min-height: 43px;
            padding: 10px 12px !important;
            border: 1px solid #E8E3DA !important;
            border-radius: 10px;
            background: #fff !important;
            color: #465F56;
            font-size: 13px;
        }

        /* جا برای فلش (سمت چپ چون صفحه RTL است) */
        .product-form-shell .attr-row .attr-combo input.attr-title-input[type=text] {
            padding-left: 40px !important;
        }

        .product-form-shell .attr-row .attr-combo input.attr-title-input[type=text]:focus,
        .product-form-shell .attr-row .attr-value input.attr-value-input[type=text]:focus {
            border-color: #95ADA2 !important;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, .10);
        }

        .product-form-shell .attr-row .attr-value input.attr-value-input[type=color] {
            width: 100%;
            height: 43px;
            padding: 4px;
            border: 1px solid #E8E3DA;
            border-radius: 10px;
            background: #fff;
            cursor: pointer;
        }

        .product-form-shell .attr-value-input[type=color]::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        .product-form-shell .attr-value-input[type=color]::-webkit-color-swatch,
        .product-form-shell .attr-value-input[type=color]::-moz-color-swatch {
            border: 0;
            border-radius: 7px;
        }

        .product-form-shell .attr-toggle {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            width: 40px;
            align-items: center;
            justify-content: center;
            color: #87978F;
            cursor: pointer;
        }

        .product-form-shell .attr-toggle:hover {
            color: #4C6B62;
        }

        .product-form-shell .attr-arrow {
            width: 16px;
            height: 16px;
            transition: transform .2s;
        }

        .product-form-shell .attr-combo.is-open .attr-arrow {
            transform: rotate(180deg);
        }

        .product-form-shell .attr-list {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            left: 0;
            z-index: 30;
            max-height: 220px;
            overflow-y: auto;
            margin: 0;
            padding: 6px;
            list-style: none;
            border: 1px solid #E8E3DA;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(76, 107, 98, .16);
        }

        .product-form-shell .attr-list.is-hidden {
            display: none;
        }

        .product-form-shell .attr-option {
            padding: 9px 11px;
            border-radius: 8px;
            color: #465F56;
            font-size: 13px;
            cursor: pointer;
        }

        .product-form-shell .attr-option:hover,
        .product-form-shell .attr-option.is-active {
            background: #EDF3EF;
            color: #3B554D;
        }

        .product-form-shell .attr-empty {
            padding: 10px 11px;
            color: #87978F;
            font-size: 12px;
            line-height: 1.8;
        }

        @media (max-width: 640px) {
            .product-form-shell .attr-row {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>

    <div id="editFormPopup" class="fixed inset-0 z-[9999] invisible opacity-0 transition-all duration-300"
        aria-hidden="true">
        <div class="absolute inset-0 bg-[#202A25]/60 backdrop-blur-sm" onclick="editForm('close')"></div>
        <div class="relative z-10 flex h-full w-full items-start justify-center overflow-y-auto p-2 sm:p-5">
            <div class="product-form-shell relative w-full max-w-6xl rounded-2xl bg-[#FBF6EF] p-3 pb-10 shadow-2xl sm:p-5">
                <button type="button" onclick="editForm('close')" aria-label="بستن پنجره"
                    class="absolute left-4 top-4 z-20 flex size-9 items-center justify-center rounded-xl border border-[#E9E2D9] bg-white text-xl text-[#4C6B62] transition hover:bg-[#F5E8E6]">×</button>
                <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span
                            class="mb-2 inline-flex rounded-full bg-[#F5E8E6] px-3 py-1 text-[11px] font-bold text-[#4C6B62]">مدیریت
                            فروشگاه / محصولات</span>
                        <h2 class="text-2xl font-extrabold tracking-tight text-[#344B43] sm:text-3xl">ویرایش محصول</h2>
                        <p class="mt-2 text-xs leading-6 text-[#718078]">اطلاعات محصول را بررسی و اصلاح کنید.
                        </p>
                    </div>
                    <span class="text-xs text-[#87978F]">فیلدهای ستاره‌دار الزامی هستند <b
                            class="text-[#D96F7D]">*</b></span>
                </div>

                <form action="{{ route('product.update') }}" method="POST" id="editForm"
                    enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="product_id" id="product_id">
                    <div id="removed-images-inputs"></div>
                    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-3">
                        {{-- ستون اطلاعات اصلی --}}
                        <div class="min-w-0 space-y-5 xl:col-span-2">
                    <section class="pf-card">
                        <div class="pf-card-head relative">
                            <div>
                                <h3 class="pf-card-title">اطلاعات پایه محصول</h3>
                            </div>
                            <span class="pf-icon cursor-pointer">
                                <svg class="size-8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9.529 9.988a2.502 2.502 0 1 1 5 .191A2.441 2.441 0 0 1 12 12.582V14m-.01 3.008H12M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <p class="absolute text-xs w-[165px] left-1/10 invisible opacity-0 transition-all duration-300">
                                عنوان و اطلاعات شناسنامه‌ای محصول را وارد کنید.
                            </p>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="pf-field sm:col-span-2">
                                <label for="title">نام محصول <span class="text-[#D96F7D]">*</span></label>
                                <input type="text" name="title" id="title" placeholder="مثلاً:لباس پشمی"
                                    value="{{ old('title') }}" required>
                                @error('title')
                                    <span class="pf-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                       <div id="fixed-product-weight-field" class="pf-field !mt-3.5">
                            <label for="weight">وزن (کیلوگرم)</label>
                            <input type="number" name="weight" id="weight" min="0" step="0.001" value=""
                                placeholder="مثلاً ۱.۵" dir="ltr">
                            @error('weight')
                                <span class="pf-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </section>

                    <section class="pf-card">
                        <div class="pf-card-head relative">
                            <div>
                                <h3 class="pf-card-title">معرفی محصول</h3>
                            </div>
                            <span class="pf-icon cursor-pointer">
                                <svg class="size-8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9.529 9.988a2.502 2.502 0 1 1 5 .191A2.441 2.441 0 0 1 12 12.582V14m-.01 3.008H12M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <p class="absolute text-xs w-[165px] left-1/10 invisible opacity-0 transition-all duration-300">
                                یک معرفی کوتاه و توضیحات کامل محصول بنویسید.
                            </p>
                        </div>
                        <div class="space-y-4">
                            <div><label for="summary">خلاصه محصول</label>
                                <textarea rows="3" name="summary" id="summary" placeholder="در چند جمله محصول را معرفی کنید...">{{ old('summary') }}</textarea>
                                @error('summary')
                                    <span class="pf-error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div><label for="editor">توضیحات محصول</label>
                                <textarea name="description" id="editor" rows="5" placeholder="توضیحات کامل محصول را وارد کنید...">{!! old('description') !!}</textarea>
                                @error('description')
                                    <span class="pf-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <section class="pf-card">
                        <div class="pf-card-head relative">
                            <div>
                                <h3 class="pf-card-title">مشخصات و ویژگی‌ها</h3>
                            </div>
                            <span class="pf-icon">
                                <svg class="size-8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9.529 9.988a2.502 2.502 0 1 1 5 .191A2.441 2.441 0 0 1 12 12.582V14m-.01 3.008H12M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <p class="absolute text-xs w-[175px] left-1/10 invisible opacity-0 transition-all duration-300">
                                ویژگی‌هایی مانند رنگ، سایز، جنس یا سایر مشخصات را تعریف کنید.
                            </p>
                        </div>
                        {{-- <div id="product-attributes-list" class="space-y-3"></div>
                        <button type="button" onclick="addAttribute(this, 'create')" id="add-product-attribute" class="pf-btn pf-btn-soft mt-4"
                            style="background-color: #f8f9fb;">＋ افزودن
                            ویژگی</button> --}}
                        <div id="attrs-wrapper" data-manual="true" dir="rtl"></div>

                        <button type="button" id="add-attr" style="background-color: #f8f9fb;"
                            class="pf-btn pf-btn-soft mt-4">
                            ＋ افزودن ویژگی
                        </button>
                    </section>

                    <section class="pf-card">
                        <div class="pf-card-head relative">
                            <div>
                                <h3 class="pf-card-title">تنوع و قیمت‌های مختلف</h3>
                            </div>
                            <span class="pf-icon cursor-pointer">
                                <svg class="size-8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9.529 9.988a2.502 2.502 0 1 1 5 .191A2.441 2.441 0 0 1 12 12.582V14m-.01 3.008H12M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <p
                                class="absolute text-xs w-[250px] left-1/10 invisible opacity-0 transition-all duration-300">
                                ویژگی‌های متغیر محصول را به‌صورت درختی تعریف کنید؛
                                برای مثال رنگ، سپس سایز و در نهایت قیمت هر ترکیب.
                            </p>
                        </div>



                        <div id="product-tree" class="product-tree mb-5"></div>

                        <button type="button" id="add-root-feature" class="pf-btn pf-btn-primary">
                            ＋ افزودن اصلی
                        </button>

                        <div class="product-tree-summary">
                            <span>تعداد ویژگی‌ها: <strong id="tree-feature-count">۰</strong></span>
                            <span>تعداد مقادیر: <strong id="tree-value-count">۰</strong></span>
                            <span>تنوع : <strong id="tree-leaf-count">۰</strong></span>
                        </div>
                    </section>


                </div>

                {{-- سایدبار تنظیمات --}}
                        <aside class="min-w-0 space-y-5 xl:col-span-1">
                            <section class="pf-card">
                                <div class="pf-card-head">
                                    <div>
                                        <h3 class="pf-card-title">دسته‌بندی محصول</h3>
                                        <p class="pf-card-desc">محصول را در دسته‌های مرتبط قرار دهید.</p>
                                    </div><span class="pf-icon"><svg class="size-5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4 5.75A1.75 1.75 0 0 1 5.75 4h4.5L12 6h6.25A1.75 1.75 0 0 1 20 7.75v10.5A1.75 1.75 0 0 1 18.25 20h-12.5A1.75 1.75 0 0 1 4 18.25z" />
                                        </svg></span>
                                </div>
                                <div class="relative">
                                    <div
                                        class="mb-3 flex items-center gap-2 rounded-xl border border-[#E8E3DA] bg-[#FBF6EF] px-3 py-2.5 focus-within:border-[#95ADA2] focus-within:ring-4 focus-within:ring-[#4C6B62]/10">
                                        <svg class="size-4 flex-none text-[#87978F]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <circle cx="11" cy="11" r="7"></circle>
                                            <path stroke-linecap="round" d="m16 16 4 4"></path>
                                        </svg>
                                        <input type="search" id="category-search" autocomplete="off"
                                            class="!border-0 !bg-transparent !p-0 !shadow-none !ring-0"
                                            placeholder="جست‌وجوی دسته‌بندی..." aria-label="جست‌وجوی دسته‌بندی">
                                        <button type="button" id="clear-category-search"
                                            class="hidden flex-none rounded-lg px-2 py-1 text-xs font-bold text-[#4C6B62] hover:bg-white">
                                            پاک کردن
                                        </button>
                                    </div>

                                    <div id="selected-category-chips" class="mb-3 flex min-h-8 flex-wrap gap-2"
                                        aria-live="polite">
                                        <span id="category-empty-selection" class="text-xs text-[#A6ADA6]">
                                            هنوز دسته‌بندی‌ای انتخاب نشده است.
                                        </span>
                                    </div>

                                    <div class="overflow-hidden rounded-xl border border-[#E8E3DA] bg-white">
                                        <div
                                            class="flex items-center justify-between border-b border-[#F0EAE2] bg-[#FCF9F4] px-3 py-2.5">
                                            <span class="text-xs font-bold text-[#465F56]">همه دسته‌بندی‌ها</span>
                                            <span id="category-result-count" class="text-[11px] text-[#87978F]">
                                                دسته‌بندی‌ها
                                            </span>
                                        </div>
                                        <div id="category-options" class="max-h-64 overflow-y-auto p-2">
                                            {{-- گزینه‌ها پس از دریافت اطلاعات محصول از AJAX ساخته می‌شوند. --}}
                                            <p id="category-no-results"
                                                class="hidden px-3 py-8 text-center text-xs text-[#87978F]">
                                                دسته‌بندی‌ای با این عبارت پیدا نشد.
                                            </p>
                                        </div>
                                    </div>

                                    <p class="pf-hint mt-2">
                                        می‌توانید نام دسته‌بندی را جست‌وجو کنید و چند مورد را هم‌زمان انتخاب کنید.
                                    </p>

                                    {{-- این select برای سازگاری با اسکریپت قبلی ویژگی‌ها حفظ شده است. --}}
                                    <select id="category_ids" multiple hidden tabindex="-1" aria-hidden="true">

                                    </select>
                                </div>
                                @error('category_ids')
                                    <span class="pf-error">{{ $message }}</span>
                                @enderror
                            </section>

                            <section class="pf-card">
                                <div class="pf-card-head">
                                    <div>
                                        <h3 class="pf-card-title">وضعیت و موجودی</h3>
                                        <p class="pf-card-desc">نحوه نمایش و تعداد موجودی را مشخص کنید.</p>
                                    </div><span class="pf-icon"><svg class="size-5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4 7h16v13H4zM8 7V4h8v3M8 12h8M8 16h5" />
                                        </svg></span>
                                </div>
                                <div class="flex items-center justify-between gap-3 rounded-xl bg-[#FBF6EF] p-3"><span
                                        class="text-sm font-bold text-[#465F56]">نمایش در صفحه اصلی</span><label
                                        for="show_in_home" class="pf-switch mb-0"><input type="checkbox"
                                            name="show_in_home" value="1"
                                            id="show_in_home"><span></span><span></span></label>
                                </div>
                                <div class="flex items-center justify-between gap-3 rounded-xl bg-[#f8f9fb] p-3 mt-3">
                                    <span class="text-sm font-semibold text-[#465F56]">فعال بودن محصول</span>
                                    <label for="is_active" class="pf-switch mb-0">
                                        <input type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active'))>
                                        <span></span><span></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between gap-3 rounded-xl bg-[#f8f9fb] p-3 mt-3">
                                    <span class="text-sm font-semibold text-[#465F56]">محصول ویژه</span>
                                    <label for="featured" class="pf-switch mb-0">
                                        <input type="checkbox" name="featured" value="1" id="featured" @checked(old('featured'))>
                                        <span></span><span></span>
                                    </label>
                                </div>
                                <div class="mt-4"><label for="count">تعداد موجودی</label>
                                    <div class="flex items-center gap-2"><button type="button"
                                            class="flex size-10 flex-none items-center justify-center rounded-xl bg-[#4C6B62] text-lg text-white hover:bg-[#3B554D]"
                                            onclick="calculate('+')">＋</button><input type="number" min="0"
                                            value="0" name="count" id="count" dir="ltr"
                                            class="text-center"><button type="button"
                                            class="flex size-10 flex-none items-center justify-center rounded-xl bg-[#4C6B62] text-lg text-white hover:bg-[#3B554D]"
                                            onclick="calculate('-')">−</button></div>
                                    <p class="pf-hint mt-2">می‌توانید عدد موجودی را مستقیماً ویرایش کنید.</p>
                                </div>
                            </section>

                            <section class="pf-card">
                                <div class="pf-card-head">
                                    <div>
                                        <h3 class="pf-card-title">تصاویر محصول</h3>
                                        <p class="pf-card-desc">تصویر اصلی و تصاویر تکمیلی را بارگذاری کنید.</p>
                                    </div><span class="pf-icon"><svg class="size-5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="4" width="18" height="16" rx="2" />
                                            <circle cx="8.5" cy="9" r="1.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 20" />
                                        </svg></span>
                                </div>
                                <div class="space-y-4">
                                    <div><label for="mainImage">تصویر اصلی جدید</label><input type="file"
                                            name="mainImage" id="mainImage" accept="image/*">
                                        <div id="mainImgContainer" class="mt-3 flex flex-wrap gap-3"></div>
                                        @error('mainImage')
                                            <span class="pf-error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div><label for="gallery">گالری تصاویر جدید</label><input type="file"
                                            name="gallery[]" id="gallery" accept="image/*" multiple>
                                        <div id="galleryContainer" class="mt-3 flex flex-wrap gap-3"></div>
                                        <p class="pf-hint mt-2">حجم کل فایل‌ها نباید بیشتر از ۱ مگابایت باشد.</p>
                                        @error('gallery')
                                            <span class="pf-error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </section>

                            <section id="fixed-product-pricing-card" class="pf-card">
                                <div class="pf-card-head">
                                    <div>
                                        <h3 class="pf-card-title">قیمت‌گذاری</h3>
                                        <p class="pf-card-desc">قیمت اصلی و قیمت تخفیف‌خورده را وارد کنید.</p>
                                    </div><span class="pf-icon"><svg class="size-5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 3v18m5-14.5C17 5.1 15 4 12 4S7 5.1 7 6.8 9 9.5 12 10s5 1.7 5 3.5-2 3.5-5 3.5-5-1.1-5-2.5" />
                                        </svg></span>
                                </div>
                                <div class="space-y-4">
                                    <div><label for="primary_price">قیمت اصلی</label><input type="number"
                                            name="primary_price" id="primary_price" min="0" value=""
                                            placeholder="مبلغ به تومان">
                                        @error('primary_price')
                                            <span class="pf-error">{{ $message }}</span>
                                        @enderror
                                        <p class="pf-hint mt-2">
                                            برای محصولاتی که نیاز به استعلام قیمت دارند، این فیلد را خالی بگذارید.</p>
                                    </div>
                                    <div><label for="secondary_price">قیمت ویژه</label><input type="number"
                                            name="secondary_price" id="secondary_price" min="0" value=""
                                            placeholder="مبلغ به تومان">
                                        @error('secondary_price')
                                            <span class="pf-error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="rounded-xl border border-[#E9E2D9] bg-[#F8FAF9] p-4">
                                        <label class="mb-2 block">قیمت ویژه</label>
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <span class="text-sm font-medium text-[#4C6B62]">مدیریت قیمت ویژه از بخش تخفیف محصولات انجام می‌شود.</span>
                                            <a id="edit-special-price-link"
                                                href="{{ route('discuntCode.add_discunt_to_products_editForm', ['product' => '__PRODUCT_ID__']) }}"
                                                target="_self"
                                                class="inline-flex items-center justify-center rounded-lg bg-[#4C6B62] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#344B43]">
                                                ویرایش قیمت ویژه
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
                    @can('access',['edit_product'])
                        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-[#E9E2D9] bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
                            <p class="text-xs leading-6 text-[#87978F]">پس از بررسی تغییرات، اطلاعات محصول را ذخیره کنید.</p>
                            <button type="submit" class="pf-btn pf-btn-primary w-full px-8 py-3 sm:w-auto">ذخیره تغییرات <span>←</span></button>
                        </div>
                    @endcan
                </form>
            </div>

        </div>
    </div>

    {{-- قالب ویژگی عمومی و مقادیر آن --}}
    <template id="attribute-template">
        <div class="attribute-item space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="min-w-0 flex-1"><label class="mb-2 block text-xs font-bold text-[#465F56]">عنوان
                        ویژگی</label><select
                        class="attribute-select w-full rounded-xl border border-[#E8E3DA] bg-white p-3 text-sm"
                        required></select></div>
                <button type="button" class="remove-attribute pf-danger">حذف ویژگی</button>
            </div>
            <div class="attribute-values-container border-t border-[#E8E3DA] pt-4">
                <div class="mb-3 flex items-center justify-between gap-3"><label class="mb-0 text-xs font-bold">مقادیر
                        ویژگی</label><button type="button"
                        class="add-attribute-value text-xs font-bold text-[#4C6B62] hover:text-[#3B554D]">＋ افزودن
                        مقدار</button></div>
                <div class="attribute-values space-y-2"></div>
            </div>
        </div>
    </template>

    {{-- قالب مقدار ویژگی --}}
    <template id="attribute-value-template">
        <div class="attribute-value-item flex items-center gap-2">
            <input type="text"
                class="attribute-value-input min-w-0 flex-1 rounded-xl border border-[#E8E3DA] bg-white p-3 text-sm"
                placeholder="مقدار ویژگی" required>
            <button type="button" class="remove-attribute-value pf-danger" aria-label="حذف مقدار">✕</button>
        </div>
    </template>

    {{-- قالب محصول متغیر --}}
    <template id="package-template">
        <div class="package-item space-y-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="package-heading text-sm font-extrabold text-[#344B43]">محصول متغیر جدید</h3><button
                    type="button" class="remove-package pf-danger">حذف محصول متغیر</button>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div><label class="mb-2 block text-xs">تعداد</label><input type="number" class="package-count"
                        min="1" value="1" required></div>
                <div><label class="mb-2 block text-xs">قیمت اصلی</label><input type="number"
                        class="package-primary-price" min="0" placeholder="قیمت اصلی"></div>
                <div><label class="mb-2 block text-xs">قیمت ویژه</label><input type="number"
                        class="package-secondary-price" min="0" placeholder="قیمت ویژه"></div>
            </div>
            <div class="package-attributes-section border-t border-[#E8E3DA] pt-4">
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <h4 class="text-xs font-extrabold text-[#344B43]">ویژگی‌های این محصول متغیر</h4><button type="button"
                        class="add-package-attribute pf-btn pf-btn-soft">＋ افزودن ویژگی</button>
                </div>
                <div class="package-attributes-list space-y-3"></div>
            </div>
        </div>
    </template>


    <script>
        window.PRODUCT_FEATURES = [];
        window.CATEGORIES = {};
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const root = document.querySelector('#editFormPopup .product-form-shell');
            if (!root) return;

            const searchInput = root.querySelector('#category-search');
            const clearSearchButton = root.querySelector('#clear-category-search');
            const getOptionLabels = () => Array.from(root.querySelectorAll('[data-category-option]'));
            const getCheckboxes = () => Array.from(root.querySelectorAll('.category-checkbox'));
            const chipsContainer = root.querySelector('#selected-category-chips');
            const emptySelection = root.querySelector('#category-empty-selection');
            const resultCount = root.querySelector('#category-result-count');
            const noResults = root.querySelector('#category-no-results');
            const compatibilitySelect = root.querySelector('#category_ids');

            function updateSelectedCategories() {
                const selected = getCheckboxes().filter(input => input.checked);
                chipsContainer.querySelectorAll('.category-chip').forEach(chip => chip.remove());
                emptySelection.classList.toggle('hidden', selected.length > 0);

                selected.forEach(input => {
                    const label = input.closest('[data-category-option]');
                    const title = label.querySelector('span.flex-1').textContent.trim();
                    const chip = document.createElement('span');
                    chip.className = 'category-chip';
                    const chipText = document.createElement('span');
                    chipText.textContent = title;
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.setAttribute('aria-label', 'حذف ' + title);
                    removeButton.textContent = '×';
                    removeButton.addEventListener('click', function() {
                        input.checked = false;
                        input.dispatchEvent(new Event('change', {
                            bubbles: true
                        }));
                    });
                    chip.append(chipText, removeButton);
                    chipsContainer.appendChild(chip);
                });

                Array.from(compatibilitySelect.options).forEach(option => {
                    option.selected = selected.some(input => input.value === option.value);
                });
                compatibilitySelect.dispatchEvent(new Event('change', {
                    bubbles: true
                }));

                getOptionLabels().forEach(label => {
                    const input = label.querySelector('.category-checkbox');
                    const indicator = label.querySelector('.category-check-indicator');
                    label.classList.toggle('is-selected', input.checked);
                    indicator.classList.toggle('hidden', !input.checked);
                });
                resultCount.textContent = selected.length + ' مورد انتخاب شده';
            }

            function filterCategories() {
                const query = (searchInput.value || '').trim().toLocaleLowerCase('fa');
                let visibleCount = 0;
                getOptionLabels().forEach(label => {
                    const title = (label.dataset.categoryTitle || '').toLocaleLowerCase('fa');
                    const matches = !query || title.includes(query);
                    label.classList.toggle('hidden', !matches);
                    if (matches) visibleCount++;
                });
                noResults.classList.toggle('hidden', visibleCount !== 0);
                clearSearchButton.classList.toggle('hidden', query.length === 0);
                resultCount.textContent = visibleCount + ' از ' + getOptionLabels().length + ' دسته‌بندی';
            }

            getCheckboxes().forEach(input => input.addEventListener('change', updateSelectedCategories));
            searchInput.addEventListener('input', filterCategories);
            clearSearchButton.addEventListener('click', function() {
                searchInput.value = '';
                filterCategories();
                searchInput.focus();
            });

            window.populateEditCategories = function(categories) {
                const optionsContainer = root.querySelector('#category-options');
                optionsContainer.querySelectorAll('[data-category-option]').forEach(node => node.remove());
                compatibilitySelect.innerHTML = '';

                (categories || []).forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.id;
                    option.textContent = category.title;
                    compatibilitySelect.appendChild(option);

                    const label = document.createElement('label');
                    label.dataset.categoryOption = '';
                    label.dataset.categoryTitle = String(category.title || '').toLocaleLowerCase('fa');
                    label.className =
                        '!mb-0 flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-[#FBF6EF]';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.name = 'category_ids[]';
                    checkbox.value = category.id;
                    checkbox.className = 'category-checkbox size-4 flex-none accent-[#4C6B62]';
                    checkbox.addEventListener('change', updateSelectedCategories);

                    const title = document.createElement('span');
                    title.className = 'min-w-0 flex-1 truncate text-xs font-medium text-[#465F56]';
                    title.textContent = category.title;

                    const indicator = document.createElement('span');
                    indicator.className =
                        'category-check-indicator hidden text-xs font-bold text-[#4C6B62]';
                    indicator.textContent = '✓';

                    label.append(checkbox, title, indicator);
                    optionsContainer.insertBefore(label, noResults);
                });

                filterCategories();
            };

            window.setEditCategorySelection = function(ids) {
                const selectedIds = (ids || []).map(String);
                getCheckboxes().forEach(input => input.checked = selectedIds.includes(String(input.value)));
                updateSelectedCategories();
            };

            updateSelectedCategories();
            filterCategories();
        });
    </script>

    {{-- قیمت ویژه (تخفیف) هرگز نمی‌تواند از قیمت اصلی بیشتر شود: محصول ساده + هر ترکیب محصول متغیر --}}
    <script>
        (function() {
            const MESSAGE = 'قیمت ویژه نمی‌تواند از قیمت اصلی بیشتر باشد.';
            const NO_ORIGINAL = 'ابتدا قیمت اصلی را وارد کنید.';
            let syncing = false;

            const isNumberInput = el => el && el.tagName === 'INPUT' && el.type === 'number';
            const isSpecial = el => isNumberInput(el) && (el.name === 'secondary_price' || el.name === 'third_price' || /\[(special_price|third_price)\]$/.test(el.name));
            const isOriginal = el => isNumberInput(el) && (el.name === 'primary_price' || /\[original_price\]$/.test(el.name));

            function findInput(scope, name) {
                return [...scope.querySelectorAll('input')].find(input => input.name === name) || null;
            }

            function getOriginal(special) {
                const scope = special.form || document;
                if (special.name === 'secondary_price' || special.name === 'third_price') return findInput(scope, 'primary_price');

                return findInput(scope, special.name.replace(/\[(?:special_price|third_price)\]$/, '[original_price]'));
            }

            function getSpecial(original) {
                const scope = original.form || document;
                if (original.name === 'primary_price') return findInput(scope, 'third_price') || findInput(scope, 'secondary_price');

                return findInput(scope, original.name.replace(/\[original_price\]$/, '[third_price]')) || findInput(scope, original.name.replace(/\[original_price\]$/, '[special_price]'));
            }

            function getOriginalValue(special) {
                const original = getOriginal(special);

                return original && original.value !== '' ? Number(original.value) : 0;
            }

            function setError(input, message) {
                let box = input.parentElement.querySelector('.price-guard-error');

                if (!message) {
                    if (box) box.remove();
                    input.style.borderColor = '';
                    return;
                }

                if (!box) {
                    box = document.createElement('p');
                    box.className = 'price-guard-error';
                    box.style.cssText = 'color:#dc2626;font-size:12px;margin-top:6px;';
                    input.insertAdjacentElement('afterend', box);
                }

                box.textContent = message;
                input.style.borderColor = '#dc2626';
            }

            function updateMax(special) {
                const originalValue = getOriginalValue(special);

                if (originalValue > 0) {
                    special.max = String(originalValue);
                } else {
                    special.removeAttribute('max');
                }
            }

            // فقط بررسی (بدون تغییر مقدار)
            function validateSpecial(special) {
                const specialValue = special.value === '' ? 0 : Number(special.value);
                const originalValue = getOriginalValue(special);

                updateMax(special);

                if (specialValue > 0 && specialValue > originalValue) {
                    setError(special, originalValue > 0 ? MESSAGE : NO_ORIGINAL);
                    return false;
                }

                setError(special, '');
                return true;
            }

            // هنگام وارد کردن قیمت ویژه: عدد بیشتر از قیمت اصلی اصلاً پذیرفته نمی‌شود
            function clampSpecial(special) {
                const specialValue = special.value === '' ? 0 : Number(special.value);
                const originalValue = getOriginalValue(special);

                updateMax(special);

                if (specialValue > 0 && specialValue > originalValue) {
                    special.value = originalValue > 0 ? String(originalValue) : '';
                    setError(special, originalValue > 0 ? MESSAGE : NO_ORIGINAL);

                    // بقیه‌ی اسکریپت‌ها (مثل درخت ویژگی‌ها) مقدار اصلاح‌شده را بگیرند
                    syncing = true;
                    special.dispatchEvent(new Event('input', { bubbles: true }));
                    syncing = false;

                    return;
                }

                setError(special, '');
            }

            document.addEventListener('input', event => {
                if (syncing) return;

                const target = event.target;

                if (isSpecial(target)) {
                    clampSpecial(target);
                } else if (isOriginal(target)) {
                    // کم‌کردن قیمت اصلی، قیمت ویژه‌ی ثبت‌شده را دستکاری نمی‌کند؛ فقط خطا نشان می‌دهد
                    const special = getSpecial(target);
                    if (special) validateSpecial(special);
                }
            });

            // جلوگیری از ثبت یا ویرایش با قیمت ویژه‌ی بیشتر از قیمت اصلی
            document.addEventListener('submit', event => {
                const form = event.target;
                if (!form || !form.querySelectorAll) return;

                const invalid = [...form.querySelectorAll('input')]
                    .filter(isSpecial)
                    .filter(special => !special.closest('[data-variable-hidden]'))
                    .filter(special => !validateSpecial(special));

                if (!invalid.length) return;

                event.preventDefault();
                event.stopImmediatePropagation();

                const first = invalid[0];

                if (first.offsetParent) {
                    first.scrollIntoView({ block: 'center', behavior: 'smooth' });
                    first.focus({ preventScroll: true });
                } else {
                    alert(MESSAGE);
                }
            }, true);
        })();
    </script>

    {{-- محصول متغیر: تعداد (و در ویرایش، قیمت‌ها) روی خود محصول ثبت نمی‌شود، چون برای هر ترکیب جداگانه ثبت می‌شود --}}
    <script>
        (function() {
            const tree = document.getElementById('product-tree');
            if (!tree) return;

            const countInput = document.getElementById('count');
            const primaryInput = document.getElementById('primary_price');
            const isEdit = !!document.getElementById('editForm');

            const secondaryInput = document.getElementById('secondary_price');

            const countBox = countInput ? countInput.closest('div.mt-4') : null;
            // کارت قیمت‌گذاری فقط در صفحه ویرایش مخفی می‌شود
            const priceCard = isEdit && primaryInput ? primaryInput.closest('section') : null;

            const hasVariants = () => !!tree.querySelector('input[name^="product_features["]');

            function update() {
                const variable = hasVariants();

                if (countBox) {
                    countBox.style.display = variable ? 'none' : '';

                    // تعداد از قبل وارد شده باشد هم صفر می‌شود
                    if (variable && countInput.value !== '0') countInput.value = '0';
                }

                // قیمت‌های محصول اصلی پاک می‌شوند؛ قیمت‌ها برای هر ترکیب جداگانه ثبت می‌شود
                if (variable) {
                    [primaryInput, secondaryInput].forEach(input => {
                        if (!input) return;

                        if (input.value !== '') input.value = '';

                        const error = input.parentElement.querySelector('.price-guard-error');
                        if (error) error.remove();
                        input.style.borderColor = '';
                    });
                }

                if (priceCard) {
                    priceCard.style.display = variable ? 'none' : '';

                    if (variable) {
                        priceCard.setAttribute('data-variable-hidden', '1');
                    } else {
                        priceCard.removeAttribute('data-variable-hidden');
                    }
                }
            }

            new MutationObserver(update).observe(tree, {
                childList: true,
                subtree: true
            });

            update();
        })();
    </script>

    <script src="{{ url('js/attribute.js') }}"></script>
    <script src="{{ url('js/product.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const root = document.querySelector('#editForm #product-tree');
            if (!root) return;

            const categorySelect = document.querySelector('#editForm #category_ids');
            const featureCount = document.querySelector('#tree-feature-count');
            const valueCount = document.querySelector('#tree-value-count');
            const leafCount = document.querySelector('#tree-leaf-count');

            let activeForm = null;

            function notify(message) {
                alert(message);
            }

            // --------------------------------------------------
            // ابزارهای عمومی
            // --------------------------------------------------

            function uid() {
                return window.crypto?.randomUUID ?
                    window.crypto.randomUUID() :
                    'tree-' + Date.now() + '-' + Math.random().toString(36).slice(2);
            }

            function escapeHTML(value) {
                return String(value ?? '').replace(/[&<>"']/g, char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                })[char]);
            }

            function normalizeKey(value) {
                return String(value ?? '')
                    .trim()
                    .replace(/ي/g, 'ی')
                    .replace(/ك/g, 'ک')
                    .replace(/\s+/g, ' ');
            }

            function isColorFeature(feature) {
                const key = normalizeKey(feature?.name);

                return key === 'رنگ' ||
                    String(feature?.type ?? '').toLowerCase() === 'color';
            }

            function isValidHex(value) {
                return /^#[0-9a-fA-F]{6}$/.test(String(value ?? ''));
            }

            function normalizeFeatures(features) {
                if (!Array.isArray(features)) return [];

                return features.map(feature => {
                    const values = Array.isArray(feature.values) ?
                        feature.values.map(value => ({
                            id: uid(),
                            name: value.name ?? '',

                            isDefault: [true, 1, '1'].includes(
                                value.is_default ?? value.isDefault ?? false
                            ),

                            originalPrice: value.original_price ??
                                value.originalPrice ??
                                '',

                            specialPrice: value.special_price ??
                                value.specialPrice ??
                                '',

                            thirdPrice: value.third_price ??
                                value.thirdPrice ??
                                '',

                            count: value.count ?? 0,

                            weight: value.weight ?? '',

                            open: value.open !== false,

                            children: normalizeFeatures(value.children ?? [])
                        })) :
                        [];

                    // در هر گروه از مقادیر (ریشه و زیرشاخه) دقیقاً یک مقدار پیش‌فرض لازم است.
                    // اگر از دیتابیس نیامده باشد، اولین مقدار پیش‌فرض می‌شود.
                    if (values.length) {
                        const defaultIndex = values.findIndex(value => value.isDefault);

                        values.forEach((value, index) => {
                            value.isDefault = defaultIndex === -1 ?
                                index === 0 :
                                index === defaultIndex;
                        });
                    }

                    return {
                        id: uid(),
                        attributeId: feature.attribute_id ?? feature.attributeId ?? '',
                        name: feature.name ?? '',
                        type: feature.type ?? '',
                        open: feature.open !== false,
                        values
                    };
                });
            }

            let productFeatures = normalizeFeatures(window.PRODUCT_FEATURES || []);

            // --------------------------------------------------
            // ویژگی‌های مجاز دسته‌بندی‌های انتخاب‌شده
            // --------------------------------------------------

            function getSelectedCategoryIds() {
                if (!categorySelect) return [];

                return Array.from(categorySelect.selectedOptions)
                    .map(option => String(option.value));
            }

            function getAvailableAttributes() {
                const categories = window.CATEGORIES || {};
                const selectedIds = getSelectedCategoryIds();

                const attributesMap = new Map();

                selectedIds.forEach(categoryId => {
                    const category = categories[categoryId];

                    if (!category || !Array.isArray(category.attributes)) return;

                    category.attributes.forEach(attribute => {
                        const id = String(attribute.id);

                        if (!attributesMap.has(id)) {
                            attributesMap.set(id, {
                                id,
                                key: attribute.key ?? '',
                                type: attribute.type ?? '',
                                categories: [category.name ?? '']
                            });
                        } else {
                            const existing = attributesMap.get(id);

                            if (!existing.categories.includes(category.name ?? '')) {
                                existing.categories.push(category.name ?? '');
                            }
                        }
                    });
                });

                return Array.from(attributesMap.values());
            }

            function getAttributeById(id) {
                return getAvailableAttributes().find(
                    attribute => String(attribute.id) === String(id)
                ) || null;
            }

            function getAttributeLabel(attribute) {
                const categoryName = attribute.categories.join('، ');

                return categoryName ?
                    `${attribute.key} — ${categoryName}` :
                    attribute.key;
            }

            // --------------------------------------------------
            // جست‌وجوی اعضای درخت
            // --------------------------------------------------

            function findFeature(id, features = productFeatures) {
                for (const feature of features) {
                    if (feature.id === id) return feature;

                    for (const value of feature.values) {
                        const found = findFeature(id, value.children);

                        if (found) return found;
                    }
                }

                return null;
            }

            function findValue(id, features = productFeatures) {
                for (const feature of features) {
                    for (const value of feature.values) {
                        if (value.id === id) return value;

                        const found = findValue(id, value.children);

                        if (found) return found;
                    }
                }

                return null;
            }

            // --------------------------------------------------
            // بررسی ویژگی‌های استفاده‌شده در مسیر
            // --------------------------------------------------

            function getUsedAttributeIds(targetValueId = null) {
                const usedIds = new Set();

                if (!targetValueId) {
                    productFeatures.forEach(feature => {
                        if (feature.attributeId) {
                            usedIds.add(String(feature.attributeId));
                        }
                    });

                    return usedIds;
                }

                function search(features, ancestors = []) {
                    for (const feature of features) {
                        if (feature.attributeId) {
                            ancestors.push(String(feature.attributeId));
                        }

                        for (const value of feature.values) {
                            if (value.id === targetValueId) {
                                ancestors.forEach(id => usedIds.add(id));
                                return true;
                            }

                            if (search(value.children, [...ancestors])) {
                                return true;
                            }
                        }

                        ancestors.pop();
                    }

                    return false;
                }

                search(productFeatures);

                return usedIds;
            }

            // --------------------------------------------------
            // آمار درخت
            // --------------------------------------------------

            function countTree(features) {
                let featuresTotal = 0;
                let valuesTotal = 0;
                let leavesTotal = 0;

                features.forEach(feature => {
                    featuresTotal++;

                    feature.values.forEach(value => {
                        valuesTotal++;

                        if (value.children.length) {
                            const childCounts = countTree(value.children);

                            featuresTotal += childCounts.features;
                            valuesTotal += childCounts.values;
                            leavesTotal += childCounts.leaves;
                        } else {
                            leavesTotal++;
                        }
                    });
                });

                return {
                    features: featuresTotal,
                    values: valuesTotal,
                    leaves: leavesTotal
                };
            }

            // --------------------------------------------------
            // فرم افزودن ویژگی
            // --------------------------------------------------

            function renderAttributeSelect(targetValueId = null) {
                const attributes = getAvailableAttributes();
                const usedIds = getUsedAttributeIds(targetValueId);

                const availableAttributes = attributes.filter(
                    attribute => !usedIds.has(String(attribute.id))
                );

                if (!availableAttributes.length) {
                    return `
                <select
                    data-add-attribute
                    class="tree-select"
                    disabled
                >
                    <option value="">ویژگی مجازی برای انتخاب وجود ندارد</option>
                </select>
            `;
                }

                return `
            <select
                data-add-attribute
                class="tree-select"
            >
                <option value="">انتخاب ویژگی</option>

                ${availableAttributes.map(attribute => `
                        <option
                            value="${escapeHTML(attribute.id)}"
                            data-key="${escapeHTML(attribute.key)}"
                            data-type="${escapeHTML(attribute.type)}"
                        >
                            ${escapeHTML(getAttributeLabel(attribute))}
                        </option>
                    `).join('')}
            </select>
        `;
            }

            function renderAddForm(type, targetId = '') {
                if (
                    !activeForm ||
                    activeForm.type !== type ||
                    activeForm.targetId !== targetId
                ) {
                    return '';
                }

                // افزودن ویژگی اصلی یا زیرشاخه
                if (type === 'root' || type === 'feature') {
                    return `
                <div class="tree-add-form">

                    <div class="tree-add-field">
                        <label>انتخاب ویژگی</label>
                        ${renderAttributeSelect(
                type === 'feature' ? targetId : null
            )}
                    </div>

                    <button
                        type="button"
                        class="tree-add-confirm"
                        data-action="confirm-add"
                    >
                        ثبت 
                    </button>

                    <button
                        type="button"
                        class="tree-add-cancel"
                        data-action="cancel-add"
                    >
                        انصراف
                    </button>

                </div>
            `;
                }

                // افزودن مقدار به ویژگی
                if (type === 'value') {
                    const feature = findFeature(targetId);

                    if (!feature) return '';

                    if (isColorFeature(feature)) {
                        return `
                    <div class="tree-add-form">

                        <div class="tree-add-field">
                            <label>انتخاب رنگ</label>

                            <div class="flex items-center gap-3">
                                <input
                                    type="color"
                                    data-add-color
                                    value="#000000"
                                    class="tree-color-input"
                                >

                                <input
                                    type="text"
                                    data-add-color-hex
                                    value="#000000"
                                    maxlength="7"
                                    class="tree-edit-input"
                                    dir="ltr"
                                    placeholder="#000000"
                                >
                            </div>
                        </div>

                        <button
                            type="button"
                            class="tree-add-confirm"
                            data-action="confirm-add"
                        >
                            ثبت 
                        </button>

                        <button
                            type="button"
                            class="tree-add-cancel"
                            data-action="cancel-add"
                        >
                            انصراف
                        </button>

                    </div>
                `;
                    }

                    return `
                <div class="tree-add-form">

                    <div class="tree-add-field">
                        <label>عنوان مقدار جدید</label>

                        <input
                            type="text"
                            data-add-name
                            autocomplete="off"
                            placeholder="مثلاً بزرگ، کوچک یا چوبی"
                        >
                    </div>

                    <button
                        type="button"
                        class="tree-add-confirm"
                        data-action="confirm-add"
                    >
                        ثبت 
                    </button>

                    <button
                        type="button"
                        class="tree-add-cancel"
                        data-action="cancel-add"
                    >
                        انصراف
                    </button>

                </div>
            `;
                }

                return '';
            }

            // --------------------------------------------------
            // نمایش قیمت
            // --------------------------------------------------

            function renderPriceInputs(value, valuePath) {
                const originalName = `${valuePath}[original_price]`;
                const specialName = `${valuePath}[special_price]`;
                const thirdName = `${valuePath}[third_price]`;
                const countName = `${valuePath}[count]`;

                const originalValue = escapeHTML(value.originalPrice);
                const specialValue = escapeHTML(value.specialPrice);
                const thirdValue = escapeHTML(value.thirdPrice ?? '');
                const countValue = escapeHTML(value.count ?? 0);
                const weightName = `${valuePath}[weight]`;
                const weightValue = escapeHTML(value.weight ?? '');

                if (value.children.length) {
                    return `
                <input
                    type="hidden"
                    name="${originalName}"
                    value="${originalValue}"
                >

                <input
                    type="hidden"
                    name="${specialName}"
                    value="${specialValue}"
                >
                <input type="hidden" name="${thirdName}" value="${thirdValue}">

                <input
                    type="hidden"
                    name="${countName}"
                    value="${countValue}"
                >
                <input type="hidden" name="${weightName}" value="${weightValue}">
            `;
                }

                return `
            <div class="tree-price-box">

                <div>
                    <label>قیمت اصلی (تومان)</label>

                    <input
                        type="number"
                        min="0"
                        name="${originalName}"
                        value="${originalValue}"
                        data-price-field="originalPrice"
                        data-value-id="${value.id}"
                        placeholder="قیمت اصلی"
                    >
                </div>

                <div>
                    <label>قیمت دوم (تومان)</label>

                    <input
                        type="number"
                        min="0"
                        name="${specialName}"
                        value="${specialValue}"
                        data-price-field="specialPrice"
                        data-value-id="${value.id}"
                        placeholder="قیمت دوم"
                    >
                </div>

                <div>
                    <label>قیمت ویژه / سوم (تومان)</label>
                    <input
                        type="number"
                        min="0"
                        name="${thirdName}"
                        value="${thirdValue}"
                        data-price-field="thirdPrice"
                        data-value-id="${value.id}"
                        placeholder="قیمت ویژه"
                    >
                </div>

                <div>
                    <label>موجودی </label>

                    <input
                        type="number"
                        min="0"
                        step="1"
                        name="${countName}"
                        value="${countValue}"
                        data-count-field
                        data-value-id="${value.id}"
                        placeholder="تعداد "
                    >
                </div>
                <div>
    <label>وزن (کیلوگرم)</label>

    <input
        type="number"
        min="0"
        step="0.001"
        name="${weightName}"
        value="${weightValue}"
        data-weight-field
        data-value-id="${value.id}"
        placeholder="وزن"
    >
</div>

            </div>
        `;
            }

            // --------------------------------------------------
            // نمایش ویژگی
            // --------------------------------------------------

            function renderFeature(feature, featureIndex, parentPath, isChildFeature = false) {
                const featurePath = `${parentPath}[${featureIndex}]`;

                const bodyId = `feature-body-${feature.id}`;

                const valuesHTML = feature.values.map((value, index) =>
                    renderValue(value, index, feature, featurePath, isChildFeature)
                ).join('');

                const isEditing = activeForm?.type === 'edit-feature' &&
                    activeForm.targetId === feature.id;

                const availableAttribute = getAttributeById(feature.attributeId);

                const isInvalid = !availableAttribute;

                return `
            <div
                class="tree-feature"
                data-feature-id="${feature.id}"
            >

                <input
                    type="hidden"
                    name="${featurePath}[attribute_id]"
                    value="${escapeHTML(feature.attributeId)}"
                >

                <input
                    type="hidden"
                    name="${featurePath}[name]"
                    value="${escapeHTML(feature.name)}"
                >

                <input
                    type="hidden"
                    name="${featurePath}[type]"
                    value="${escapeHTML(feature.type)}"
                >

                <div class="tree-feature-head">

                    <div class="tree-feature-title">

                        <button
                            type="button"
                            class="tree-toggle"
                            data-action="toggle-feature"
                            data-id="${feature.id}"
                        >
                            ${feature.open ? '−' : '+'}
                        </button>

                        <span>${escapeHTML(feature.name)}</span>

                        <span class="pf-hint">
                            (${feature.values.length} مقدار)
                        </span>

                        ${isInvalid ? `
                                <span class="text-red-600 text-xs">
                                    این ویژگی دیگر در دسته‌بندی‌های انتخاب‌شده مجاز نیست
                                </span>
                            ` : ''}

                    </div>

                    <div class="tree-actions">

                        <button
                            type="button"
                            class="tree-action"
                            data-action="add-value"
                            data-id="${feature.id}"
                        >
                            <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14m-7 7V5"/>
                            </svg>

                        </button>

                        <button
                            type="button"
                            class="tree-action tree-action-danger"
                            data-action="delete-feature"
                            data-id="${feature.id}"
                        >
                            <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                            </svg>

                        </button>

                    </div>

                </div>

                <div
                    class="tree-feature-body"
                    id="${bodyId}"
                    style="${feature.open ? '' : 'display: none;'}"
                >
                    ${valuesHTML}

                    ${renderAddForm('value', feature.id)}
                </div>

            </div>
        `;
            }

            // --------------------------------------------------
            // نمایش مقدار
            // --------------------------------------------------

            function renderValue(value, valueIndex, parentFeature, featurePath, isChildFeature = false) {
                const valuePath = `${featurePath}[values][${valueIndex}]`;

                const hasChildren = value.children.length > 0;

                // ویژگی‌هایی که در این مسیر هنوز قابل انتخاب‌اند.
                // اگر همه ویژگی‌های دسته‌بندی‌ها مصرف شده باشند، افزودن زیرشاخه مخفی می‌شود.
                const usedAttributeIds = getUsedAttributeIds(value.id);
                const hasAvailableChildAttributes = getAvailableAttributes().some(
                    attribute => !usedAttributeIds.has(String(attribute.id))
                );

                const isColor = isColorFeature(parentFeature);

                const childrenHTML = value.children.map((feature, index) =>
                    renderFeature(feature, index, `${valuePath}[children]`, true)
                ).join('');

                const isEditing = activeForm?.type === 'edit-value' &&
                    activeForm.targetId === value.id;

                const colorValue = isValidHex(value.name) ?
                    value.name :
                    '#000000';

                let valueTitle = '';

                if (isEditing) {
                    valueTitle = isColor ?
                        `
                    <div class="flex items-center gap-2">
                        <input
                            type="color"
                            data-edit-color
                            value="${colorValue}"
                            class="tree-color-input"
                        >

                        <input
                            type="text"
                            data-edit-color-hex
                            value="${colorValue}"
                            maxlength="7"
                            dir="ltr"
                            class="tree-edit-input"
                        >
                    </div>
                ` :
                        `
                    <input
                        type="text"
                        class="tree-edit-input"
                        data-edit-name
                        value="${escapeHTML(value.name)}"
                    >
                `;
                } else if (isColor) {
                    valueTitle = `
                <span
                    class="tree-color-preview"
                    style="background-color: ${colorValue}"
                ></span>

                <span dir="ltr">${escapeHTML(value.name)}</span>
            `;
                } else {
                    valueTitle = `
                <span>${escapeHTML(value.name)}</span>
            `;
                }

                return `
            <div
                class="tree-value"
                data-value-id="${value.id}"
            >

                <input
                    type="hidden"
                    name="${valuePath}[name]"
                    value="${escapeHTML(value.name)}"
                    data-value-name="${value.id}"
                >

                <input
                    type="hidden"
                    name="${valuePath}[is_default]"
                    value="${value.isDefault ? '1' : '0'}"
                >

                <div class="tree-value-head">

                    <div class="tree-value-name">
                                <button
                                    type="button"
                                    class="tree-toggle"
                                    data-action="toggle-value"
                                    data-id="${value.id}"
                                >
                                    ${value.open ? '−' : '+'}
                                </button>
                        ${valueTitle}

                        ${hasChildren
                ? `<span class="pf-hint">دارای ${value.children.length} زیرشاخه</span>`
                : ``
            }

                        <label class="inline-flex items-center gap-1.5 mr-2 text-xs text-slate-600 cursor-pointer select-none">
                            <input
                                type="radio"
                                class="accent-blue-600"
                                name="tree-default-${parentFeature.id}"
                                value="${value.id}"
                                data-default-value-id="${value.id}"
                                data-default-feature-id="${parentFeature.id}"
                                ${value.isDefault ? 'checked' : ''}
                            >
                            <span>پیش‌فرض</span>
                        </label>

                    </div>

                    <div class="tree-actions">

                        ${isEditing ? `
                                <button
                                    type="button"
                                    class="tree-action"
                                    data-action="save-edit"
                                    data-id="${value.id}"
                                >
                                    ذخیره
                                </button>

                                <button
                                    type="button"
                                    class="tree-action tree-action-danger"
                                    data-action="cancel-edit"
                                >
                                    انصراف
                                </button>
                            ` : `
                                <button
                                    type="button"
                                    class="tree-action"
                                    data-action="edit-value"
                                    data-id="${value.id}"
                                >
                                    ✎ 
                                </button>

                                ${hasAvailableChildAttributes ? `
                                <button
                                    type="button"
                                    class="tree-action"
                                    data-action="add-child-feature"
                                    data-id="${value.id}"
                                >
                                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14m-7 7V5"/>
</svg>

                                </button>
                            ` : ''}

                                

                                <button
                                    type="button"
                                    class="tree-action tree-action-danger"
                                    data-action="delete-value"
                                    data-id="${value.id}"
                                >
                                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                    </svg>

                                </button>
                            `}

                    </div>

                </div>

                <div class="tree-value-body" style="${value.open ? '' : 'display: none;'}">
                    ${renderPriceInputs(value, valuePath)}

                    ${hasChildren ? `
                            <div class="tree-children">
                                ${childrenHTML}
                            </div>
                        ` : ''}
                </div>

                ${renderAddForm('feature', value.id)}

            </div>
        `;
            }


            // --------------------------------------------------
            // رندر اصلی
            // --------------------------------------------------

            function renderTree() {
                root.innerHTML = productFeatures.map((feature, index) =>
                    renderFeature(feature, index, 'product_features')
                ).join('') + renderAddForm('root', '');

                // در ویرایش نیز قیمت ثابت فقط زمانی نمایش داده می‌شود
                // که هیچ ویژگی اصلی ثبت نشده و فرم افزودن ویژگی اصلی باز نباشد.
                // const fixedPricingCard = document.getElementById('fixed-product-pricing-card');

                // if (fixedPricingCard) {
                //     const shouldHideFixedPricing =
                //         productFeatures.length > 0 || activeForm?.type === 'root';

                //     // استفاده از display inline برای جلوگیری از تداخل احتمالی کلاس‌های CSS
                //     // و اطمینان از اعمال وضعیت هنگام باز و بسته شدن پاپ‌آپ و بارگذاری AJAX.
                //     if (shouldHideFixedPricing) {
                //         fixedPricingCard.style.setProperty('display', 'none', 'important');
                //     } else {
                //         fixedPricingCard.style.removeProperty('display');
                //     }

                //     fixedPricingCard.classList.toggle('hidden', shouldHideFixedPricing);
                // }

                // const fixedWeightField = document.getElementById('fixed-product-weight-field');

                // if (fixedWeightField) {
                //     const shouldHideFixedWeight =
                //         productFeatures.length > 0 || activeForm?.type === 'root';

                //     fixedWeightField.style.setProperty(
                //         'display',
                //         shouldHideFixedWeight ? 'none' : 'block',
                //         shouldHideFixedWeight ? 'important' : ''
                //     );

                //     // فیلد مخفی ارسال نشه
                //     const weightInput = document.getElementById('weight');
                //     if (weightInput) weightInput.disabled = shouldHideFixedWeight;
                // }

                const counts = countTree(productFeatures);

                // دقیقاً مانند فرم ایجاد:
                // با وجود حداقل یک ویژگی اصلی در درخت، دکمه افزودن ویژگی اصلی مخفی می‌شود.
                // اگر هیچ ویژگی اصلی‌ای باقی نماند، دکمه دوباره نمایش داده می‌شود.
                const addRootButton = document.querySelector('#editForm #add-root-feature');

                if (addRootButton) {
                    const hasRootFeature = Array.from(root.children).some(element =>
                        element.classList && element.classList.contains('tree-feature')
                    );

                    addRootButton.style.display = hasRootFeature ? 'none' : '';
                }

                if (featureCount) {
                    featureCount.textContent = counts.features.toLocaleString('fa-IR');
                }

                if (valueCount) {
                    valueCount.textContent = counts.values.toLocaleString('fa-IR');
                }

                if (leafCount) {
                    leafCount.textContent = counts.leaves.toLocaleString('fa-IR');
                }

                if (activeForm) {
                    requestAnimationFrame(() => {
                        const input = root.querySelector(
                            '[data-add-name], [data-add-attribute], [data-add-color-hex], [data-edit-name], [data-edit-color-hex]'
                        );

                        input?.focus();
                    });
                }
            }

            // --------------------------------------------------
            // API عمومی برای بارگذاری داده در حالت ویرایش
            // --------------------------------------------------

            window.ProductTreeEdit = {
                load(features = []) {
                    productFeatures = normalizeFeatures(features);
                    activeForm = null;
                    renderTree();
                },
                reset() {
                    productFeatures = [];
                    activeForm = null;
                    renderTree();
                },
                getData() {
                    return productFeatures;
                }
            };

            // --------------------------------------------------
            // باز کردن فرم افزودن
            // --------------------------------------------------

            function openAddForm(type, targetId = '') {
                if (type === 'value' && targetId) {
                    const feature = findFeature(targetId);

                    if (feature) feature.open = true;
                }

                if (type === 'feature' && targetId) {
                    const value = findValue(targetId);

                    if (value) value.open = true;
                }

                activeForm = {
                    type,
                    targetId
                };

                renderTree();
            }

            // --------------------------------------------------
            // افزودن ویژگی و مقدار
            // --------------------------------------------------

            function addFeature(attribute, targetValueId = null) {
                if (!attribute) return;

                const feature = {
                    id: uid(),

                    attributeId: String(attribute.id),

                    name: attribute.key,
                    type: attribute.type ?? '',

                    open: true,
                    values: []
                };

                if (!targetValueId) {
                    productFeatures.push(feature);
                    return;
                }

                const value = findValue(targetValueId);

                if (!value) return;

                value.children.push(feature);
                value.open = true;
            }

            function findParentValueOfFeature(featureId, features = productFeatures) {
                for (const feature of features) {
                    for (const value of feature.values) {
                        if (value.children.some(child => child.id === featureId)) {
                            return value;
                        }

                        const found = findParentValueOfFeature(featureId, value.children);
                        if (found) return found;
                    }
                }

                return null;
            }

            function addValue(name, featureId) {
                const feature = findFeature(featureId);

                if (!feature || !name) return;

                feature.values.push({
                    id: uid(),

                    name,

                    isDefault: feature.values.length === 0,

                    originalPrice: '',
                    specialPrice: '',
                    thirdPrice: '',
                    count: 0,

                    open: true,
                    children: []
                });

                feature.open = true;
            }

            // --------------------------------------------------
            // حذف ویژگی و مقدار
            // --------------------------------------------------

            function deleteFeature(id, features = productFeatures) {
                const index = features.findIndex(feature => feature.id === id);

                if (index !== -1) {
                    features.splice(index, 1);
                    return true;
                }

                for (const feature of features) {
                    for (const value of feature.values) {
                        if (deleteFeature(id, value.children)) {
                            return true;
                        }
                    }
                }

                return false;
            }

            function deleteValue(id, features = productFeatures) {
                for (const feature of features) {
                    const index = feature.values.findIndex(value => value.id === id);

                    if (index !== -1) {
                        feature.values.splice(index, 1);
                        return true;
                    }

                    for (const value of feature.values) {
                        if (deleteValue(id, value.children)) {
                            return true;
                        }
                    }
                }

                return false;
            }

            // --------------------------------------------------
            // تأیید افزودن
            // --------------------------------------------------

            function confirmAdd() {
                if (!activeForm) return;

                // افزودن ویژگی اصلی یا زیرشاخه
                if (activeForm.type === 'root' || activeForm.type === 'feature') {
                    const select = root.querySelector('[data-add-attribute]');

                    const attributeId = select?.value;

                    if (!attributeId) {
                        select?.focus();
                        return;
                    }

                    const attribute = getAttributeById(attributeId);

                    if (!attribute) {
                        notify('این ویژگی در دسته‌بندی‌های انتخاب‌شده موجود نیست.');
                        return;
                    }

                    const usedIds = getUsedAttributeIds(
                        activeForm.type === 'feature' ?
                        activeForm.targetId :
                        null
                    );

                    if (usedIds.has(String(attribute.id))) {
                        notify('این ویژگی قبلاً در این مسیر انتخاب شده است.');
                        return;
                    }

                    if (activeForm.type === 'root') {
                        addFeature(attribute);
                    } else {
                        addFeature(attribute, activeForm.targetId);
                    }

                    activeForm = null;
                    renderTree();

                    return;
                }

                // افزودن مقدار
                if (activeForm.type === 'value') {
                    const feature = findFeature(activeForm.targetId);

                    if (!feature) return;

                    let name = '';

                    if (isColorFeature(feature)) {
                        name = root.querySelector('[data-add-color-hex]')?.value.trim();

                        if (!isValidHex(name)) {
                            notify('لطفاً یک کد رنگ معتبر وارد کنید.');
                            return;
                        }
                    } else {
                        name = root.querySelector('[data-add-name]')?.value.trim();

                        if (!name) {
                            root.querySelector('[data-add-name]')?.focus();
                            return;
                        }
                    }

                    addValue(name, activeForm.targetId);

                    activeForm = null;
                    renderTree();
                }
            }

            // --------------------------------------------------
            // هماهنگی انتخابگر رنگ و کد HEX
            // --------------------------------------------------

            root.addEventListener('input', function(event) {
                const target = event.target;

                if (target.matches('[data-add-color]')) {
                    const hexInput = root.querySelector('[data-add-color-hex]');

                    if (hexInput) {
                        hexInput.value = target.value.toUpperCase();
                    }

                    return;
                }

                if (target.matches('[data-add-color-hex]')) {
                    const colorInput = root.querySelector('[data-add-color]');

                    if (colorInput && isValidHex(target.value)) {
                        colorInput.value = target.value;
                    }

                    return;
                }

                if (target.matches('[data-edit-color]')) {
                    const hexInput = root.querySelector('[data-edit-color-hex]');

                    if (hexInput) {
                        hexInput.value = target.value.toUpperCase();
                    }

                    return;
                }

                if (target.matches('[data-edit-color-hex]')) {
                    const colorInput = root.querySelector('[data-edit-color]');

                    if (colorInput && isValidHex(target.value)) {
                        colorInput.value = target.value;
                    }

                    return;
                }

                const countInput = target.closest('[data-count-field]');

                if (countInput) {
                    const value = findValue(countInput.dataset.valueId);

                    if (value) {
                        value.count = countInput.value;
                    }

                    return;
                }

                const weightInput = target.closest('[data-weight-field]');

                if (weightInput) {
                    const value = findValue(weightInput.dataset.valueId);

                    if (value) {
                        value.weight = weightInput.value;
                    }

                    return;
                }

                const priceInput = target.closest('[data-price-field]');

                if (priceInput) {
                    const value = findValue(priceInput.dataset.valueId);

                    if (!value) return;

                    const field = priceInput.dataset.priceField;

                    if (
                        field !== 'originalPrice' &&
                        field !== 'specialPrice' &&
                        field !== 'thirdPrice'
                    ) {
                        return;
                    }

                    value[field] = priceInput.value;
                }
            });

            // --------------------------------------------------
            // انتخاب مقدار پیش‌فرض در هر گروه از مقادیر هم‌سطح
            // --------------------------------------------------

            root.addEventListener('change', function(event) {
                const radio = event.target.closest('[data-default-value-id]');

                if (!radio) return;

                const feature = findFeature(radio.dataset.defaultFeatureId);

                if (!feature) return;

                feature.values.forEach(value => {
                    value.isDefault = String(value.id) === String(radio.dataset.defaultValueId);

                    // بدون رندر مجدد: فقط hidden مربوط به خود همین مقدار به‌روز می‌شود
                    const valueElement = root.querySelector(`[data-value-id="${value.id}"]`);
                    const hiddenInput = valueElement?.querySelector('input[name$="[is_default]"]');

                    if (hiddenInput) {
                        hiddenInput.value = value.isDefault ? '1' : '0';
                    }
                });
            });

            // --------------------------------------------------
            // کلیک‌های درخت
            // --------------------------------------------------

            root.addEventListener('click', function(event) {
                const button = event.target.closest('[data-action]');

                if (!button) return;

                const action = button.dataset.action;
                const id = button.dataset.id;

                switch (action) {
                    case 'toggle-feature': {
                        const feature = findFeature(id);

                        if (feature) {
                            feature.open = !feature.open;
                        }

                        renderTree();
                        break;
                    }

                    case 'toggle-value': {
                        const value = findValue(id);

                        if (value) {
                            value.open = !value.open;
                        }

                        renderTree();
                        break;
                    }

                    case 'add-value':
                        openAddForm('value', id);
                        break;

                    case 'add-child-feature': {
                        if (!getSelectedCategoryIds().length) {
                            notify('برای افزودن زیرشاخه، ابتدا حداقل یک دسته‌بندی را انتخاب کنید.');
                            return;
                        }

                        const usedIds = getUsedAttributeIds(id);
                        const hasAvailableAttribute = getAvailableAttributes().some(
                            attribute => !usedIds.has(String(attribute.id))
                        );

                        if (!hasAvailableAttribute) {
                            renderTree();
                            return;
                        }

                        openAddForm('feature', id);
                        break;
                    }

                    case 'delete-feature':
                        if (confirm('این ویژگی و تمام زیرشاخه‌های آن حذف شود؟')) {
                            deleteFeature(id);

                            activeForm = null;

                            renderTree();
                        }
                        break;

                    case 'delete-value':
                        if (confirm('این مقدار و تمام زیرشاخه‌های آن حذف شود؟')) {
                            const parentFeature = findParentFeatureOfValue(id);
                            const wasDefault = findValue(id)?.isDefault === true;

                            deleteValue(id);

                            if (
                                wasDefault &&
                                parentFeature &&
                                parentFeature.values.length &&
                                !parentFeature.values.some(value => value.isDefault)
                            ) {
                                parentFeature.values[0].isDefault = true;
                            }

                            activeForm = null;

                            renderTree();
                        }
                        break;

                    case 'confirm-add':
                        confirmAdd();
                        break;

                    case 'edit-value':
                        activeForm = {
                            type: 'edit-value',
                            targetId: id
                        };

                        renderTree();
                        break;

                    case 'save-edit': {
                        const value = findValue(id);

                        if (!value) return;

                        const feature = findParentFeatureOfValue(id);

                        if (!feature) return;

                        let newName = '';

                        if (isColorFeature(feature)) {
                            newName = root.querySelector('[data-edit-color-hex]')?.value.trim();

                            if (!isValidHex(newName)) {
                                notify('لطفاً یک کد رنگ معتبر وارد کنید.');
                                return;
                            }
                        } else {
                            newName = root.querySelector('[data-edit-name]')?.value.trim();

                            if (!newName) {
                                root.querySelector('[data-edit-name]')?.focus();
                                return;
                            }
                        }

                        value.name = newName;

                        activeForm = null;

                        renderTree();
                        break;
                    }

                    case 'cancel-edit':
                    case 'cancel-add':
                        activeForm = null;
                        renderTree();
                        break;
                }
            });

            // --------------------------------------------------
            // پیدا کردن ویژگی والد یک مقدار
            // --------------------------------------------------

            function findParentFeatureOfValue(valueId, features = productFeatures) {
                for (const feature of features) {
                    for (const value of feature.values) {
                        if (value.id === valueId) {
                            return feature;
                        }

                        const found = findParentFeatureOfValue(
                            valueId,
                            value.children
                        );

                        if (found) return found;
                    }
                }

                return null;
            }

            // --------------------------------------------------
            // کلید Enter
            // --------------------------------------------------

            root.addEventListener('keydown', function(event) {
                if (event.key !== 'Enter') return;

                if (
                    event.target.matches('[data-add-name]') ||
                    event.target.matches('[data-add-color-hex]')
                ) {
                    event.preventDefault();

                    if (activeForm?.type === 'value') {
                        confirmAdd();
                    }
                }

                if (
                    event.target.matches('[data-edit-name]') ||
                    event.target.matches('[data-edit-color-hex]')
                ) {
                    event.preventDefault();

                    const saveButton = root.querySelector('[data-action="save-edit"]');

                    saveButton?.click();
                }
            });

            // --------------------------------------------------
            // تغییر دسته‌بندی‌ها
            // --------------------------------------------------

            categorySelect?.addEventListener('change', function() {
                renderTree();
            });

            // --------------------------------------------------
            // افزودن ویژگی اصلی
            // --------------------------------------------------

            document.querySelector('#add-root-feature')?.addEventListener('click', function() {
                if (!getSelectedCategoryIds().length) {
                    notify('برای افزودن ویژگی، ابتدا حداقل یک دسته‌بندی را انتخاب کنید.');
                    return;
                }

                const usedIds = getUsedAttributeIds();
                const hasAvailableAttribute = getAvailableAttributes().some(
                    attribute => !usedIds.has(String(attribute.id))
                );

                if (!hasAvailableAttribute) {
                    notify('تمام ویژگی‌های قابل انتخاب برای دسته‌بندی‌های انتخاب‌شده اضافه شده‌اند.');
                    return;
                }

                activeForm = {
                    type: 'root',
                    targetId: ''
                };

                renderTree();
            });

            // --------------------------------------------------
            // جلوگیری از ارسال ویژگی نامعتبر
            // --------------------------------------------------

            const productForm = root.closest('form');

            productForm?.addEventListener('submit', function(event) {
                const availableIds = new Set(
                    getAvailableAttributes().map(attribute => String(attribute.id))
                );

                function validateFeatures(features) {
                    for (const feature of features) {
                        if (
                            !feature.attributeId ||
                            !availableIds.has(String(feature.attributeId))
                        ) {
                            return {
                                valid: false,
                                reason: 'attribute'
                            };
                        }

                        if (
                            feature.values.length &&
                            feature.values.filter(value => value.isDefault).length !== 1
                        ) {
                            return {
                                valid: false,
                                reason: 'default'
                            };
                        }

                        for (const value of feature.values) {
                            const result = validateFeatures(value.children);

                            if (!result.valid) return result;
                        }
                    }

                    return {
                        valid: true,
                        reason: null
                    };
                }

                const validation = validateFeatures(productFeatures);

                if (!validation.valid) {
                    event.preventDefault();

                    notify(
                        validation.reason === 'default' ?
                        'در هر گروه از مقادیر ویژگی، دقیقاً یک مقدار پیش‌فرض انتخاب کنید.' :
                        'یکی از ویژگی‌های درخت با دسته‌بندی‌های انتخاب‌شده مطابقت ندارد. لطفاً آن ویژگی یا زیرشاخه را حذف کنید.'
                    );
                }
            });

            // --------------------------------------------------
            // شروع
            // --------------------------------------------------

            renderTree();
        });
    </script>

    <script>
        function editForm(state, id) {
            const popup = document.getElementById('editFormPopup');
            const form = document.getElementById('editForm');

            if (state === 'close') {
                popup.classList.add('invisible', 'opacity-0');
                popup.setAttribute('aria-hidden', 'true');
                return;
            }

            if (state !== 'open') return;

            form.reset();
            form.querySelectorAll('input[name^="removedImgs"]').forEach(input => input.remove());
            document.getElementById('mainImgContainer').innerHTML = '';
            document.getElementById('galleryContainer').innerHTML = '';
            if (window.AttributeCombo && typeof AttributeCombo.reset === 'function') AttributeCombo.reset();
            if (window.ProductTreeEdit && typeof ProductTreeEdit.reset === 'function') ProductTreeEdit.reset();
            document.getElementById('product_id').value = id;
            const specialPriceLink = document.getElementById('edit-special-price-link');
            if (specialPriceLink) {
                specialPriceLink.href = "{{ route('discuntCode.add_discunt_to_products_editForm', ['product' => '__PRODUCT_ID__']) }}".replace('__PRODUCT_ID__', encodeURIComponent(id));
            }
            popup.classList.remove('invisible', 'opacity-0');
            popup.setAttribute('aria-hidden', 'false');

            // $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" } });
            $.ajax({
                // url: "{{ route('product.edit') }}",
                url: api + "product/edit/" + id,
                // type: 'POST',
                type: 'GET',
                dataType: 'json',
                // data: { id: id },
                success: function(data) {
                    console.log(data.product.product_features[0])
                    console.log('----------------------------------------------------')
                    console.log(data)
                    const product = data.product || {};
                    // console.log(product.writer)
                    document.getElementById('product_id').value = product.id;
                    document.getElementById('title').value = product.title || '';
                    document.getElementById('summary').value = product.summary || '';
                    document.getElementById('count').value = product.count ?? 0;
                    document.getElementById('primary_price').value = product.primary_price ?? '';
                    document.getElementById('secondary_price').value = product.secondary_price ?? '';
                    document.getElementById('weight').value = product.weight ?? '';
                    document.getElementById('show_in_home').checked = !!Number(product.show_in_home);
                    document.getElementById('featured').checked = !!Number(product.featured);
                    document.getElementById('is_active').checked = !!Number(product.is_active);
                    const editor = document.getElementById('editor');
                    if (window.productEditor && typeof window.productEditor.value !== 'undefined') {
                        window.productEditor.value = product.description || '';
                    } else if (editor) {
                        editor.value = product.description || '';
                    }

                    // دسته‌بندی‌ها و ویژگی‌های قابل انتخاب
                    if (data.categoriesData) window.CATEGORIES = data.categoriesData;
                    window.populateEditCategories(data.cats || []);
                    window.setEditCategorySelection(data.catIds || []);

                    // ویژگی‌های عمومی؛ دقیقاً با کامپوننت استفاده‌شده در صفحه ایجاد محصول
                    if (window.AttributeCombo && typeof AttributeCombo.load === 'function') {
                        AttributeCombo.load(product.attributes || []);
                    }

                    // ساختار درختی جدید؛ API در productTree.js اضافه شده است.
                    if (window.ProductTreeEdit && typeof ProductTreeEdit.load === 'function') {
                        ProductTreeEdit.load(product.product_features || product.productFeatures || []);
                    }

                    // تصاویر فعلی
                    (product.media || []).forEach(media => {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'relative';
                        const image = document.createElement('img');
                        image.src = imgPath + media.media_path;
                        image.alt = media.is_main ? 'تصویر اصلی محصول' : 'تصویر گالری محصول';
                        image.className = 'h-20 w-28 rounded-xl border border-[#E9E2D9] object-cover';
                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.className =
                            'absolute -left-2 -top-2 flex size-6 items-center justify-center rounded-full bg-rose-600 text-xs text-white shadow';
                        remove.textContent = '×';
                        remove.addEventListener('click', function() {
                            removeImg(remove, media.media_path, media.is_main ? 'mainImg' :
                                'gallery');
                        });
                        wrapper.append(image, remove);
                        document.getElementById(media.is_main ? 'mainImgContainer' : 'galleryContainer')
                            .appendChild(wrapper);
                    });

                    console.log('Product features from server:', product.product_features);
                    console.log('Product features JSON:', JSON.stringify(product.product_features, null, 2));
                },
                error: function(xhr) {
                    console.error('دریافت اطلاعات محصول برای ویرایش ناموفق بود.', xhr);
                    alert('دریافت اطلاعات محصول با خطا مواجه شد.');
                    editForm('close');
                }
            });
        }

        function removeImg(button, file, type) {
            const form = document.getElementById('editForm');
            const index = file.indexOf('productImgs');
            const path = index >= 0 ? file.slice(index) : file;
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = type === 'mainImg' ? 'removedImgs[mainImg]' : 'removedImgs[gallery][]';
            input.value = path;
            form.appendChild(input);
            button.closest('.relative')?.remove();
        }

        function deleteProduct(state, id, proTitle) {
            const popup = document.getElementById('confirmDeletePopup');
            if (state === 'open') {
                document.getElementById('yes').setAttribute('href', `{{ url('product/delete') }}/${id}`);
                document.getElementById('confirmDeleteProName').innerText = proTitle;
                popup.classList.remove('invisible', 'opacity-0');
            } else if (state === 'close') {
                popup.classList.add('invisible', 'opacity-0');
            }
        }

        function calculate(state) {
            const count = document.getElementById('count');
            if (state === '+') count.value = Number(count.value || 0) + 1;
            if (state === '-' && Number(count.value) > 0) count.value = Number(count.value) - 1;
        }
    </script>




    <style>
        /* اینپوت رنگ: ارتفاع بیشتر تا رنگ انتخاب‌شده کامل دیده شود */
        .attribute-value-input[type="color"] {
            height: 2.75rem;
            padding: 4px;
            cursor: pointer;
        }

        .attribute-value-input[type="color"]::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        .attribute-value-input[type="color"]::-webkit-color-swatch {
            border: none;
            border-radius: 0.5rem;
        }

        .attribute-value-input[type="color"]::-moz-color-swatch {
            border: none;
            border-radius: 0.5rem;
        }
    </style>


    {{-- ============================================== --}}
    {{-- قالب ویژگی --}}
    {{-- ============================================== --}}
    <script>
            const deleteAllMessage = document.getElementById('deleteAllMessage')

            if (deleteAllMessage && !deleteAllMessage.classList.contains('invisible')) {
                setTimeout(() => {
                    deleteAllMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
                }, 3000)
            }
        
            const deleteAllSuccess = document.getElementById('deleteAllSuccess')

            if (deleteAllSuccess && !deleteAllSuccess.classList.contains('invisible')) {
                setTimeout(() => {
                    deleteAllSuccess.classList.add('invisible', 'opacity-0', '-translate-y-4')
                }, 3000)
            }
        </script>

    {{-- محدودیت حداکثر مقدار BIGINT فقط برای قیمت و تخفیف در فرم ویرایش --}}
    <script>
        (function () {
            const MAX_BIGINT = '9223372036854775807';
            const form = document.getElementById('editForm');
            if (!form) return;

            function isPriceInput(input) {
                if (!input || input.tagName !== 'INPUT' || input.type !== 'number') return false;

                return input.name === 'primary_price' ||
                    input.name === 'secondary_price' ||
                    input.name === 'third_price' ||
                    /\[(original_price|special_price|third_price)\]$/.test(input.name) ||
                    input.classList.contains('package-primary-price') ||
                    input.classList.contains('package-secondary-price');
            }

            function exceedsBigInt(value) {
                const normalized = String(value).trim();
                if (!normalized) return false;

                // مقایسه دقیق رشته‌ای برای اعداد صحیح، بدون خطای دقت Number
                if (/^\d+$/.test(normalized)) {
                    const digits = normalized.replace(/^0+(?=\d)/, '');
                    return digits.length > MAX_BIGINT.length ||
                        (digits.length === MAX_BIGINT.length && digits > MAX_BIGINT);
                }

                // پشتیبانی از ورودی‌هایی که به شکل علمی وارد شده‌اند
                const numericValue = Number(normalized);
                return Number.isFinite(numericValue) && numericValue > Number(MAX_BIGINT);
            }

            function applyLimit(input) {
                if (!isPriceInput(input)) return;
                input.setAttribute('max', MAX_BIGINT);

                if (exceedsBigInt(input.value)) {
                    input.value = MAX_BIGINT;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }

            form.querySelectorAll('input[type="number"]').forEach(applyLimit);

            form.addEventListener('input', function (event) {
                applyLimit(event.target);
            });

            form.addEventListener('change', function (event) {
                applyLimit(event.target);
            });

            form.addEventListener('submit', function (event) {
                const priceInputs = [...form.querySelectorAll('input[type="number"]')].filter(isPriceInput);
                priceInputs.forEach(applyLimit);

                if (priceInputs.some(input => exceedsBigInt(input.value))) {
                    event.preventDefault();
                }
            });

            // فیلدهای قیمت محصول متغیر به‌صورت پویا ساخته می‌شوند.
            const observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    mutation.addedNodes.forEach(function (node) {
                        if (node.nodeType !== 1) return;
                        if (node.matches?.('input[type="number"]')) applyLimit(node);
                        node.querySelectorAll?.('input[type="number"]').forEach(applyLimit);
                    });
                });
            });

            observer.observe(form, { childList: true, subtree: true });
        })();
    </script>

    <script src="{{ asset('js/checkAll.js') }}"></script>

@endsection
