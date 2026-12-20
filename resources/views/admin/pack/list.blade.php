@extends('admin.app.dashboard')
@section('title', 'شهرپشم | لیست پک‌ها')

@section('content')
<style>
    /* ===== پالت رنگی Ecommerce ===== */
    :root {
        --ecommerce-primary: #4C6B62;
        --ecommerce-primary-dark: #3B554D;
        --ecommerce-sage: #95ADA2;
        --ecommerce-primary-soft: #EDF3EF;
        --ecommerce-primary-muted: #DCE8DF;

        --ecommerce-accent: #EA9CA1;
        --ecommerce-accent-soft: #F5E8E6;
        --ecommerce-lavender: #B4A0D4;
        --ecommerce-danger: #C65D6D;
        --ecommerce-danger-soft: #FBEAEC;
        --ecommerce-danger-hover: #F6DADD;

        --ecommerce-bg: #f8f9fb;
        --ecommerce-surface: #FFFFFF;
        --ecommerce-surface-warm: #FBF6EF;
        --ecommerce-border: #E9E2D9;
        --ecommerce-border-light: #F0EAE2;
        --ecommerce-border-input: #E8E3DA;
        --ecommerce-border-dashed: #D8D0C5;
        --ecommerce-border-soft: #DCE8DF;

        --ecommerce-text: #344B43;
        --ecommerce-text-secondary: #465F56;
        --ecommerce-text-muted: #87978F;
        --ecommerce-text-placeholder: #A6ADA6;
        --ecommerce-text-light: #718078;

        --ecommerce-success: #4C6B62;
        --ecommerce-success-bg: #EDF3EF;
        --ecommerce-error: #D96F7D;
        --ecommerce-error-bg: #FBEAEC;

        --ecommerce-shadow-sm: 0 4px 14px rgba(76, 107, 98, .05);
        --ecommerce-shadow-md: 0 5px 22px rgba(76, 107, 98, .07);
        --ecommerce-shadow-lg: 0 12px 28px rgba(76, 107, 98, .16);
        --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);

        --ecommerce-badge-bg: #e8eeff;
        --ecommerce-focus-ring: rgba(76, 107, 98, .12);
    }

    body {
        font-family: 'Vazirmatn', sans-serif;
        background-color: var(--ecommerce-bg);
        margin: 0;
    }

    .rtl {
        direction: rtl;
    }

    /* اسکرول‌بار سفارشی */
    .custom-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .custom-scroll::-webkit-scrollbar-track {
        background: var(--ecommerce-bg);
        border-radius: 10px;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background: var(--ecommerce-border-dashed);
        border-radius: 10px;
    }

    .custom-scroll::-webkit-scrollbar-thumb:hover {
        background: var(--ecommerce-sage);
    }

    /* Tooltip */
    .tooltip-wrapper:hover .tooltip {
        visibility: visible;
        opacity: 1;
    }

    .tooltip {
        visibility: hidden;
        opacity: 0;
        transition: all .2s;
    }

    /* ===== استایل‌های کمکی پالت ===== */
    .pf-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 16px;
        box-shadow: var(--ecommerce-shadow-sm);
    }

    .pf-btn-primary {
        background: var(--ecommerce-primary);
        color: #fff;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        padding: 10px 20px;
        transition: background .2s, transform .2s;
        box-shadow: var(--ecommerce-shadow-btn);
    }

    .pf-btn-primary:hover {
        background: var(--ecommerce-primary-dark);
        transform: translateY(-1px);
    }

    .pf-btn-ghost {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border-input);
        color: var(--ecommerce-text-secondary);
        border-radius: 12px;
        font-size: 13px;
        font-weight: 500;
        padding: 10px 18px;
        transition: background .2s;
    }

    .pf-btn-ghost:hover {
        background: var(--ecommerce-bg);
    }

    .pf-btn-danger {
        background: var(--ecommerce-danger);
        color: #fff;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        padding: 8px 16px;
        transition: background .2s;
    }

    .pf-btn-danger:hover {
        background: var(--ecommerce-error);
    }

    .pf-btn-danger-soft {
        background: var(--ecommerce-danger-soft);
        color: var(--ecommerce-danger);
        border: 1px solid var(--ecommerce-danger-soft);
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        padding: 8px 16px;
        transition: background .2s;
    }

    .pf-btn-danger-soft:hover {
        background: var(--ecommerce-danger-hover);
    }

    .pf-btn-soft {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        border: 1px solid var(--ecommerce-primary-muted);
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        padding: 8px 16px;
        transition: background .2s;
    }

    .pf-btn-soft:hover {
        background: var(--ecommerce-primary-muted);
    }

    .pf-input {
        width: 100%;
        padding: 10px 16px;
        border: 1px solid var(--ecommerce-border-input);
        border-radius: 12px;
        background: var(--ecommerce-surface);
        font-size: 14px;
        color: var(--ecommerce-text-secondary);
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .pf-input:focus {
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
    }

    .pf-select {
        padding: 10px 16px;
        border: 1px solid var(--ecommerce-border-input);
        border-radius: 12px;
        background: var(--ecommerce-surface);
        font-size: 14px;
        color: var(--ecommerce-text-secondary);
        outline: none;
        cursor: pointer;
        transition: border-color .2s, box-shadow .2s;
    }

    .pf-select:focus {
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
    }

    .pf-text {
        color: var(--ecommerce-text);
    }

    .pf-text-secondary {
        color: var(--ecommerce-text-secondary);
    }

    .pf-text-muted {
        color: var(--ecommerce-text-muted);
    }

    .pf-text-primary {
        color: var(--ecommerce-primary);
    }

    .pf-text-danger {
        color: var(--ecommerce-danger);
    }

    .pf-icon-box {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary);
        border-radius: 12px;
        padding: 8px;
    }

    .pf-icon-box-success {
        background: var(--ecommerce-success-bg);
        color: var(--ecommerce-success);
        border-radius: 12px;
        padding: 8px;
    }

    .pf-icon-box-danger {
        background: var(--ecommerce-danger-soft);
        color: var(--ecommerce-danger);
        border-radius: 12px;
        padding: 8px;
    }

    .pf-badge-primary {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 500;
    }

    .pf-badge-success {
        background: var(--ecommerce-success-bg);
        color: var(--ecommerce-success);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 500;
    }

    .pf-badge-danger {
        background: var(--ecommerce-danger-soft);
        color: var(--ecommerce-danger);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 500;
    }

    .pf-badge-accent {
        background: var(--ecommerce-accent-soft);
        color: var(--ecommerce-primary-dark);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 500;
    }

    .pf-table-head {
        background: var(--ecommerce-bg);
        border-bottom: 1px solid var(--ecommerce-border-input);
    }

    .pf-table-row {
        transition: background .15s;
    }

    .pf-table-row:hover {
        background: var(--ecommerce-bg);
    }

    .pf-table-divider {
        border-color: var(--ecommerce-border-light);
    }

    .pf-bulk-bar {
        background: var(--ecommerce-primary-soft);
        border-top: 1px solid var(--ecommerce-primary-muted);
    }

    .pf-tooltip {
        background: var(--ecommerce-text);
        color: #fff;
    }

    .pf-checkbox {
        accent-color: var(--ecommerce-primary);
        cursor: pointer;
    }

    .pf-action-view {
        color: var(--ecommerce-text-muted);
        transition: color .2s, background .2s;
    }

    .pf-action-view:hover {
        color: var(--ecommerce-primary);
        background: var(--ecommerce-primary-soft);
    }

    .pf-action-edit {
        color: var(--ecommerce-text-muted);
        transition: color .2s, background .2s;
    }

    .pf-action-edit:hover {
        color: var(--ecommerce-primary-dark);
        background: var(--ecommerce-accent-soft);
    }

    .pf-action-delete {
        color: var(--ecommerce-text-muted);
        transition: color .2s, background .2s;
    }

    .pf-action-delete:hover {
        color: var(--ecommerce-danger);
        background: var(--ecommerce-danger-soft);
    }
</style>

<!-- هدر -->
<header class="max-w-7xl mx-auto mb-6 px-4 pt-6">
    <div class="pf-card p-5 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="pf-icon-box">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl md:text-2xl font-bold pf-text">لیست پک‌های محصول</h1>
                <p class="text-xs pf-text-muted mt-1">مدیریت و مشاهده تمامی پک‌های ساخته شده در فروشگاه</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('pack.create') }}" class="pf-btn-primary flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                ایجاد پک جدید
            </a>
        </div>
    </div>
</header>

<!-- آمار سریع -->
<section class="max-w-7xl mx-auto mb-6 px-4">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="pf-card p-4 flex items-center gap-3">
            <div class="pf-icon-box">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-xs pf-text-muted">کل پک‌ها</p>
                <p class="text-lg font-bold pf-text in-fa">{{ count($packs) }}</p>
            </div>
        </div>
        <div class="pf-card p-4 flex items-center gap-3">
            <div class="pf-icon-box-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs pf-text-muted">پک‌های فعال</p>
                <p class="text-lg font-bold pf-text in-fa">{{ $packData['activeCount'] }}</p>
            </div>
        </div>
        <div class="pf-card p-4 flex items-center gap-3">
            <div class="pf-icon-box-danger">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
            </div>
            <div>
                <p class="text-xs pf-text-muted">غیرفعال</p>
                <p class="text-lg font-bold pf-text in-fa">{{ $packData['inactiveCount'] }}</p>
            </div>
        </div>
    </div>
</section>

<!-- نوار جستجو و فیلتر -->
<section class="max-w-7xl mx-auto mb-6 px-4">
    <div class="pf-card p-4">
        <div class="flex flex-col md:flex-row gap-3 items-stretch md:items-center">
            <!-- جستجو -->
            <div class="relative flex-1">
                <input type="text" id="searchInput" placeholder="جستجوی عنوان پک..." class="pf-input pr-10">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 pf-text-muted absolute right-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- فیلتر وضعیت -->
            <select id="statusFilter" class="pf-select md:w-48">
                <option value="">همه وضعیت‌ها</option>
                <option value="active">فعال</option>
                <option value="inactive">غیرفعال</option>
            </select>

            <!-- فیلتر مرتب‌سازی -->
            <select id="sortFilter" class="pf-select md:w-48">
                <option value="newest">جدیدترین</option>
                <option value="oldest">قدیمی‌ترین</option>
                <option value="price-high">بیشترین قیمت</option>
                <option value="price-low">کمترین قیمت</option>
            </select>

            <!-- دکمه پاک کردن فیلتر -->
            <button id="clearFilters" class="pf-btn-ghost whitespace-nowrap flex items-center gap-2 justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                پاک کردن
            </button>
        </div>

        <!-- فیلترهای فعال -->
        <div class="flex flex-wrap items-center gap-2 mt-3 pt-3 border-t border-[#F0EAE2]" id="activeFilters">
            <span class="text-xs pf-text-muted">فیلترهای فعال:</span>
            <span class="hidden pf-badge-primary" id="filterSearchTag">جستجو: <span id="filterSearchValue"></span></span>
            <span class="hidden pf-badge-success" id="filterStatusTag">وضعیت: <span id="filterStatusValue"></span></span>
            <span class="hidden pf-badge-accent" id="filterSortTag">مرتب‌سازی: <span id="filterSortValue"></span></span>
        </div>
    </div>
</section>

<!-- لیست پک‌ها -->
<section class="max-w-7xl mx-auto px-4 pb-8">
    <div class="pf-card overflow-hidden">

        <!-- نمای دسکتاپ: جدول -->
        <div class="hidden md:block overflow-x-auto custom-scroll">
            <table class="w-full text-sm">
                <thead class="pf-table-head">
                    <tr class="text-right pf-text-secondary">
                        <th class="py-3 px-4 font-medium w-12">
                            <input type="checkbox" id="selectAllPacks" class="pf-checkbox w-4 h-4 rounded">
                        </th>
                        <th class="py-3 px-4 font-medium">پک</th>
                        <th class="py-3 px-4 font-medium">تعداد کتاب</th>
                        <th class="py-3 px-4 font-medium">قیمت</th>
                        <th class="py-3 px-4 font-medium">تخفیف</th>
                        <th class="py-3 px-4 font-medium">تاریخ ایجاد</th>
                        <th class="py-3 px-4 font-medium w-32">عملیات</th>
                    </tr>
                </thead>
                <tbody id="packsTableBody" class="divide-y divide-[#F0EAE2]">

                    @foreach ($packs as $pack)
                    <tr class="pf-table-row">
                        <td class="py-3 px-4">
                            <input type="checkbox" class="pack-checkbox pf-checkbox w-4 h-4 rounded">
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('pack.single', $pack->id) }}" class="block w-12 h-12 rounded-lg bg-[#f8f9fb] overflow-hidden flex-shrink-0">
                                    <img src="{{ $pack->image ? asset('storage/'.$pack->image) : asset('storage/default.png') }}" alt="" class="w-full h-full object-cover">
                                </a>
                                <a href="{{ route('pack.single', $pack->id) }}" class="min-w-0">
                                    <p class="font-bold pf-text truncate">{{ $pack->title }}</p>
                                    <p class="text-xs pf-text-muted truncate mt-0.5">{{ $pack->summary }}</p>
                                </a>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 pf-text-secondary in-fa">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 pf-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                {{ count($pack->products) }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            @if ($pack->secondary_price)
                            <div class="flex flex-col">
                                <span class="font-bold pf-text in-fa">{{ $pack->secondary_price }} تومان</span>
                                <span class="text-xs pf-text-muted line-through in-fa">{{ $pack->primary_price }} تومان</span>
                            </div>
                            @else
                            <div class="flex flex-col">
                                <span class="font-bold pf-text in-fa">{{ $pack->primary_price }} تومان</span>
                            </div>
                            @endif
                        </td>
                        @if($pack->percent)
                        <td class="py-3 px-4">
                            <span class="pf-badge-danger in-fa" dir="ltr">{{ $pack->percent }} %</span>
                        </td>
                        @else
                        <td class="py-3 px-4">
                            <span class="pf-badge-danger">-</span>
                        </td>
                        @endif
                        <td class="py-3 px-4 pf-text-muted text-xs in-fa">{{ $pack->date }}</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('pack.single', $pack->id) }}" class="pf-action-view tooltip-wrapper relative p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span class="tooltip pf-tooltip absolute bottom-full right-1/2 translate-x-1/2 mb-1 text-xs px-2 py-1 rounded whitespace-nowrap">مشاهده</span>
                                </a>
                                <a href="{{ route('pack.edit', $pack->id) }}" class="pf-action-edit tooltip-wrapper relative p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span class="tooltip pf-tooltip absolute bottom-full right-1/2 translate-x-1/2 mb-1 text-xs px-2 py-1 rounded whitespace-nowrap">ویرایش</span>
                                </a>
                                <a href="{{ route('pack.delete', $pack->id) }}" class="pf-action-delete tooltip-wrapper relative p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span class="tooltip pf-tooltip absolute bottom-full right-1/2 translate-x-1/2 mb-1 text-xs px-2 py-1 rounded whitespace-nowrap">حذف</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- نمای موبایل: کارت‌ها -->
        <div class="md:hidden divide-y divide-[#F0EAE2]" id="packsMobileList">
            @foreach ($packs as $pack)
            <div class="p-4">
                <div class="flex items-start gap-3">
                    <input type="checkbox" class="pack-checkbox pf-checkbox w-4 h-4 mt-1 rounded flex-shrink-0">
                    <a href="{{ route('pack.single', $pack->id) }}" class="w-14 h-14 rounded-lg bg-[#f8f9fb] overflow-hidden flex-shrink-0">
                        <img src="{{ $pack->image ? asset('storage/'.$pack->image) : asset('storage/default.png') }}" alt="" class="w-full h-full object-cover">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('pack.single', $pack->id) }}" class="flex justify-between items-start gap-2">
                            <h3 class="font-bold pf-text text-sm">{{ $pack->title }}</h3>
                        </a>
                        <a href="{{ route('pack.single', $pack->id) }}" class="text-xs pf-text-muted mt-1 line-clamp-1 in-fa">{{ $pack->summary }}</a>

                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <span class="inline-flex items-center gap-1 text-xs pf-text-secondary bg-[#f8f9fb] px-2 py-0.5 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                {{ count($pack->products) }}
                            </span>
                            @if ($pack->percent)
                            <span class="pf-badge-danger in-fa">{{ $pack->percent }} % تخفیف</span>
                            @else
                            <span class="pf-badge-danger">-</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between mt-3">
                            @if($pack->secondary_price)
                            <div class="flex flex-col">
                                <span class="font-bold pf-text text-sm in-fa">{{ $pack->secondary_price }} تومان</span>
                                <span class="text-xs pf-text-muted line-through in-fa">{{ $pack->primary_price }} تومان</span>
                            </div>
                            @else
                            <div class="flex flex-col">
                                <span class="font-bold pf-text text-sm in-fa">{{ $pack->primary_price }} تومان</span>
                            </div>
                            @endif
                            <div class="flex items-center gap-1">
                                <a href="{{ route('pack.single', $pack->id) }}" class="pf-action-view p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('pack.edit', $pack->id) }}" class="pf-action-edit p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <a href="{{ route('pack.delete', $pack->id) }}" class="pf-action-delete p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <p class="text-xs pf-text-muted mt-2 in-fa">{{ $pack->date }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- نوار عملیات گروهی -->
        <div id="bulkActionsBar" class="hidden pf-bulk-bar px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-sm" style="color: var(--ecommerce-primary-dark);">
                <span class="font-bold" id="selectedCount">۰</span>
                <span>پک انتخاب شده</span>
            </div>
            <div class="flex items-center gap-2">
                <button class="pf-btn-soft flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    فعال‌سازی
                </button>
                <button class="pf-btn-soft flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                    غیرفعال‌سازی
                </button>
                <button class="pf-btn-danger flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    حذف انتخاب شده‌ها
                </button>
            </div>
        </div>

    </div>
</section>

<!-- ==================== اسکریپت‌ها ==================== -->
<script>
    // ========== انتخاب همه ==========
    const selectAllCheckbox = document.getElementById('selectAllPacks');
    const packCheckboxes = document.querySelectorAll('.pack-checkbox');
    const bulkActionsBar = document.getElementById('bulkActionsBar');
    const selectedCountSpan = document.getElementById('selectedCount');

    function updateBulkBar() {
        const checked = document.querySelectorAll('.pack-checkbox:checked');
        const count = checked.length;
        if (selectedCountSpan) selectedCountSpan.textContent = count.toLocaleString('fa-IR');
        if (bulkActionsBar) {
            if (count > 0) bulkActionsBar.classList.remove('hidden');
            else bulkActionsBar.classList.add('hidden');
        }
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            packCheckboxes.forEach(cb => cb.checked = this.checked);
            updateBulkBar();
        });
    }

    packCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            const allChecked = Array.from(packCheckboxes).every(c => c.checked);
            const anyChecked = Array.from(packCheckboxes).some(c => c.checked);
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = anyChecked && !allChecked;
            }
            updateBulkBar();
        });
    });

    // ========== فیلترها ==========
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const sortFilter = document.getElementById('sortFilter');
    const clearFilters = document.getElementById('clearFilters');

    const filterSearchTag = document.getElementById('filterSearchTag');
    const filterSearchValue = document.getElementById('filterSearchValue');
    const filterStatusTag = document.getElementById('filterStatusTag');
    const filterStatusValue = document.getElementById('filterStatusValue');
    const filterSortTag = document.getElementById('filterSortTag');
    const filterSortValue = document.getElementById('filterSortValue');

    function updateFilterTags() {
        if (searchInput.value.trim()) {
            filterSearchTag.classList.remove('hidden');
            filterSearchValue.textContent = searchInput.value.trim();
        } else {
            filterSearchTag.classList.add('hidden');
        }

        if (statusFilter.value) {
            filterStatusTag.classList.remove('hidden');
            filterStatusValue.textContent = statusFilter.options[statusFilter.selectedIndex].text;
        } else {
            filterStatusTag.classList.add('hidden');
        }

        if (sortFilter.value && sortFilter.value !== 'newest') {
            filterSortTag.classList.remove('hidden');
            filterSortValue.textContent = sortFilter.options[sortFilter.selectedIndex].text;
        } else {
            filterSortTag.classList.add('hidden');
        }
    }

    if (searchInput) searchInput.addEventListener('input', updateFilterTags);
    if (statusFilter) statusFilter.addEventListener('change', updateFilterTags);
    if (sortFilter) sortFilter.addEventListener('change', updateFilterTags);

    if (clearFilters) {
        clearFilters.addEventListener('click', function() {
            searchInput.value = '';
            statusFilter.value = '';
            sortFilter.value = 'newest';
            updateFilterTags();
        });
    }
</script>
@endsection