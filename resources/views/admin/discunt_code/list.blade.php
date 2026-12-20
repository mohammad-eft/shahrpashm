@extends('admin.app.dashboard')

@section('title','لیست کد تخفیف ها')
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
        --ecommerce-danger: #C65D6D;
        --ecommerce-danger-soft: #FBEAEC;
        --ecommerce-danger-hover: #F6DADD;

        --ecommerce-bg: #f8f9fb;
        --ecommerce-surface: #FFFFFF;
        --ecommerce-border: #E9E2D9;
        --ecommerce-border-light: #F0EAE2;
        --ecommerce-border-input: #E8E3DA;
        --ecommerce-border-dashed: #D8D0C5;

        --ecommerce-text: #344B43;
        --ecommerce-text-secondary: #465F56;
        --ecommerce-text-muted: #87978F;
        --ecommerce-text-placeholder: #A6ADA6;

        --ecommerce-error: #D96F7D;
        --ecommerce-shadow-sm: 0 4px 14px rgba(76, 107, 98, .05);
        --ecommerce-shadow-md: 0 5px 22px rgba(76, 107, 98, .07);
        --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);
        --ecommerce-focus-ring: rgba(76, 107, 98, .12);

        /* سازگاری با HTML فعلی */
        --metronic-dark: var(--ecommerce-text);
        --metronic-content-bg: var(--ecommerce-surface);
        --metronic-form-bg: var(--ecommerce-surface);
        --metronic-shadow: var(--ecommerce-bg);
        --metronic-border: var(--ecommerce-border);
        --metronic-text-dark: var(--ecommerce-text-muted);
        --metronic-text-hover: var(--ecommerce-bg);
        --metronic-blue: var(--ecommerce-primary);
    }

    /* ===== کارت اصلی ===== */
    .vafadar-table-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 20px;
        box-shadow: var(--ecommerce-shadow-sm);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .vafadar-table-card:hover {
        box-shadow: var(--ecommerce-shadow-md);
    }
    .dark .vafadar-table-card {
        background: var(--ecommerce-text);
        border-color: var(--ecommerce-border);
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    .dark .vafadar-table-card:hover {
        box-shadow: 0 8px 40px rgba(0,0,0,0.4);
    }

    /* ===== هدر جدول ===== */
    .vafadar-table-header {
        background: var(--ecommerce-bg);
        border-bottom: 2px solid var(--ecommerce-border-light);
    }
    .dark .vafadar-table-header {
        background: var(--ecommerce-bg);
        border-bottom-color: var(--ecommerce-border);
    }

    .vafadar-table-header th {
        color: var(--ecommerce-text-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 20px;
        text-align: right;
        white-space: nowrap;
    }
    .dark .vafadar-table-header th {
        color: var(--ecommerce-text-muted);
    }

    /* ===== ردیف‌ها ===== */
    .vafadar-table-row {
        border-bottom: 1px solid var(--ecommerce-border-light);
        transition: all 0.3s ease;
    }
    .vafadar-table-row:hover {
        background: var(--ecommerce-primary-soft);
        transform: translateX(-4px);
    }
    .vafadar-table-row:last-child {
        border-bottom: none;
    }
    .dark .vafadar-table-row {
        border-bottom-color: var(--ecommerce-border);
    }
    .dark .vafadar-table-row:hover {
        background: var(--ecommerce-bg);
    }

    .vafadar-table-row td {
        padding: 14px 16px;
        color: var(--ecommerce-text);
        font-size: 14px;
        vertical-align: middle;
    }
    .dark .vafadar-table-row td {
        color: var(--ecommerce-surface);
    }

    /* ===== بج کد تخفیف ===== */
    .vafadar-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        border: 1px solid var(--ecommerce-primary-muted);
    }
    .dark .vafadar-code-badge {
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-muted);
        border-color: var(--ecommerce-border);
    }

    /* ===== وضعیت ===== */
    .vafadar-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .vafadar-status.active {
        background: var(--ecommerce-primary);
        color: #fff;
    }
    .vafadar-status.inactive {
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-muted);
    }
    .dark .vafadar-status.active {
        background: var(--ecommerce-primary);
        color: #fff;
    }
    .dark .vafadar-status.inactive {
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-muted);
    }

    .vafadar-status .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .vafadar-status.active .dot {
        background: #fff;
        animation: pulse-dot 2s infinite;
    }
    .vafadar-status.inactive .dot {
        background: var(--ecommerce-text-muted);
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }

    /* ===== دکمه‌های اکشن ===== */
    .vafadar-action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .vafadar-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }
    .vafadar-action-btn:hover {
        transform: translateY(-2px);
    }
    .vafadar-action-btn:active {
        transform: translateY(0) scale(0.95);
    }

    .vafadar-action-btn.view {
        color: var(--ecommerce-primary-dark);
        background: var(--ecommerce-primary-soft);
        border-color: var(--ecommerce-primary-muted);
    }
    .vafadar-action-btn.view:hover {
        background: var(--ecommerce-primary);
        color: #fff;
        box-shadow: var(--ecommerce-shadow-btn);
    }

    .vafadar-action-btn.edit {
        color: #fff;
        background: var(--ecommerce-primary);
        border-color: var(--ecommerce-primary);
    }
    .vafadar-action-btn.edit:hover {
        background: var(--ecommerce-primary-dark);
        color: #fff;
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.25);
    }

    .vafadar-action-btn.delete {
        color: var(--ecommerce-danger);
        background: var(--ecommerce-danger-soft);
        border-color: var(--ecommerce-danger-soft);
    }
    .vafadar-action-btn.delete:hover {
        background: var(--ecommerce-danger);
        color: #fff;
        box-shadow: 0 4px 16px rgba(198, 93, 109, 0.25);
    }

    .dark .vafadar-action-btn.view {
        color: var(--ecommerce-text-muted);
        background: var(--ecommerce-bg);
        border-color: var(--ecommerce-border);
    }
    .dark .vafadar-action-btn.view:hover {
        background: var(--ecommerce-primary);
        color: #fff;
    }

    .dark .vafadar-action-btn.edit {
        color: #fff;
        background: var(--ecommerce-primary);
        border-color: var(--ecommerce-primary);
    }
    .dark .vafadar-action-btn.edit:hover {
        background: var(--ecommerce-primary-dark);
        color: #fff;
    }

    .dark .vafadar-action-btn.delete {
        color: var(--ecommerce-danger);
        background: var(--ecommerce-danger-soft);
        border-color: var(--ecommerce-danger-soft);
    }
    .dark .vafadar-action-btn.delete:hover {
        background: var(--ecommerce-danger);
        color: #fff;
    }

    /* ===== شمارنده ===== */
    .vafadar-counter {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        font-size: 13px;
        font-weight: 700;
        padding: 6px 16px;
        border-radius: 50px;
        border: 1px solid var(--ecommerce-primary-muted);
    }
    .dark .vafadar-counter {
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-muted);
        border-color: var(--ecommerce-border);
    }

    /* ===== سرچ ===== */
    .vafadar-search {
        background: var(--ecommerce-bg);
        border: 1px solid var(--ecommerce-border-input);
        border-radius: 12px;
        padding: 10px 16px 10px 44px;
        color: var(--ecommerce-text);
        font-size: 14px;
        transition: all 0.3s ease;
        width: 100%;
        max-width: 300px;
        outline: none;
    }
    .vafadar-search::placeholder {
        color: var(--ecommerce-text-placeholder);
    }
    .vafadar-search:focus {
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
        background: var(--ecommerce-surface);
    }
    .dark .vafadar-search {
        background: var(--ecommerce-bg);
        border-color: var(--ecommerce-border);
        color: var(--ecommerce-surface);
    }
    .dark .vafadar-search::placeholder {
        color: var(--ecommerce-text-muted);
    }
    .dark .vafadar-search:focus {
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
        background: var(--ecommerce-bg);
    }

    .vafadar-search-wrap {
        position: relative;
    }
    .vafadar-search-wrap .search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ecommerce-text-muted);
    }
    .dark .vafadar-search-wrap .search-icon {
        color: var(--ecommerce-text-muted);
    }

    /* ===== اسکرول ===== */
    .vafadar-table-wrap {
        overflow-x: auto;
    }
    .vafadar-table-wrap::-webkit-scrollbar {
        height: 4px;
    }
    .vafadar-table-wrap::-webkit-scrollbar-track {
        background: transparent;
    }
    .vafadar-table-wrap::-webkit-scrollbar-thumb {
        background: var(--ecommerce-primary);
        border-radius: 10px;
    }
    .dark .vafadar-table-wrap::-webkit-scrollbar-thumb {
        background: var(--ecommerce-text-muted);
    }

    /* ===== خالی ===== */
    .vafadar-empty {
        padding: 60px 20px;
        text-align: center;
    }
    .vafadar-empty svg {
        width: 64px;
        height: 64px;
        fill: var(--ecommerce-border-dashed);
        margin: 0 auto 16px;
    }
    .dark .vafadar-empty svg {
        fill: var(--ecommerce-border);
    }
    .vafadar-empty h3 {
        color: var(--ecommerce-text);
        font-size: 18px;
        font-weight: 600;
    }
    .dark .vafadar-empty h3 {
        color: var(--ecommerce-surface);
    }
    .vafadar-empty p {
        color: var(--ecommerce-text-muted);
        font-size: 14px;
        margin-top: 4px;
    }

    /* ===== دکمه اضافه کردن ===== */
    .vafadar-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--ecommerce-primary);
        color: #fff;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
        box-shadow: var(--ecommerce-shadow-btn);
    }
    .vafadar-add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.25);
        color: #fff;
        background: var(--ecommerce-primary-dark);
    }
    .vafadar-add-btn:active {
        transform: translateY(0) scale(0.97);
    }
    .dark .vafadar-add-btn {
        background: var(--ecommerce-primary);
    }
    .dark .vafadar-add-btn:hover {
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.25);
    }

    /* ===== متفرقه ===== */
    .vafadar-date-cell {
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 12px;
        color: var(--ecommerce-text-secondary);
        line-height: 1.6;
    }
    .dark .vafadar-date-cell {
        color: var(--ecommerce-surface);
    }
    .vafadar-date-cell strong {
        color: var(--ecommerce-text-muted);
        font-weight: 700;
    }
    .vafadar-type-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        border: 1px solid var(--ecommerce-primary-muted);
    }
    .dark .vafadar-type-badge {
        background: rgba(76, 107, 98, .15);
        color: var(--ecommerce-sage);
        border-color: rgba(76, 107, 98, .3);
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
        .vafadar-table-row td {
            padding: 10px 12px;
            font-size: 13px;
        }
        .vafadar-table-header th {
            padding: 10px 12px;
            font-size: 10px;
        }
        .vafadar-action-btn {
            padding: 5px 10px;
            font-size: 11px;
        }
        .vafadar-action-btn span {
            display: none;
        }
        .vafadar-search {
            max-width: 100%;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .vafadar-table-row td {
            padding: 8px 8px;
            font-size: 12px;
        }
        .vafadar-table-header th {
            padding: 8px 8px;
            font-size: 9px;
        }
        .vafadar-action-btn {
            padding: 4px 7px;
            font-size: 10px;
        }
        .vafadar-counter {
            font-size: 11px;
            padding: 4px 10px;
        }
    }
</style>

<div class="w-full">

    <!-- ===== هدر لیست ===== -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold" style="color: var(--ecommerce-text);">لیست کد تخفیف ها</h2>
            <p class="text-sm mt-1" style="color: var(--ecommerce-text-muted);">مدیریت کد تخفیف ها</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <span class="vafadar-counter">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v3a2 2 0 0 1 0 4v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a2 2 0 0 1 0-4z"/>
                    <path d="M13 5v2"/>
                    <path d="M13 17v2"/>
                    <path d="M13 11v2"/>
                </svg>
                {{ count($codes) }} کد تخفیف
            </span>
            <a href="{{route('discuntCode.create')}}" class="vafadar-add-btn">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                کد تخفیف جدید
            </a>
        </div>
    </div>

    <!-- ===== کارت جدول ===== -->
    <div class="vafadar-table-card">

        <!-- ===== نوار جستجو ===== -->
        <div class="p-4 border-b" style="border-color: var(--ecommerce-border-light);">
            <div class="vafadar-search-wrap">
                <svg class="search-icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchBrand" placeholder="جستجوی کد تخفیف ها..." class="vafadar-search">
            </div>
        </div>

        <!-- ===== جدول ===== -->
        <div class="vafadar-table-wrap">
            <table class="w-full" id="brandTable">
                <thead class="vafadar-table-header">
                    <tr>
                        <th style="width: 50px;">ردیف</th>
                        <th>عنوان</th>
                        <th>کد تخفیف</th>
                        <th>نوع تخفیف</th>
                        <th>مقدار تخفیف</th>
                        <th>ارسال رایگان</th>
                        <th>بازه اعتبار</th>
                        <th>محدودیت استفاده</th>
                        <th>وضعیت</th>
                        <th class="text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody id="brandTableBody">
                    @forelse($codes as $code)
                    <tr class="vafadar-table-row"
                        data-id="{{ $code->id }}"
                        data-title="{{ $code->title }}"
                        data-code="{{ $code->code }}">

                        {{-- ردیف --}}
                        <td>
                            <span class="vafadar-code-badge">{{ $loop->iteration }}</span>
                        </td>

                        {{-- عنوان --}}
                        <td>
                            <span class="font-semibold" style="color: var(--ecommerce-text);">
                                {{ $code->title }}
                            </span>
                        </td>

                        {{-- کد تخفیف --}}
                        <td>
                            <span class="vafadar-code-badge" style="direction: ltr;">
                                {{ $code->code }}
                            </span>
                        </td>

                        {{-- نوع تخفیف --}}
                        <td>
                            @if($code->discunt_type === 'percent')
                                <span class="vafadar-type-badge">درصدی</span>
                            @else
                                <span class="vafadar-type-badge">مبلغ ثابت</span>
                            @endif
                        </td>

                        {{-- مقدار تخفیف --}}
                        <td>
                            @if($code->discunt_type === 'percent')
                                <span class="font-semibold" style="color: var(--ecommerce-text);">
                                    {{ $code->percent ?? $code->discunt_value }} %
                                </span>
                            @else
                                <span class="font-semibold" style="color: var(--ecommerce-text);">
                                    {{ number_format((float) ($code->number ?? $code->discunt_value)) }} تومان
                                </span>
                            @endif
                        </td>

                        {{-- ارسال رایگان --}}
                        <td>
                            @if($code->free_shipping)
                                <span class="vafadar-status active">
                                    <span class="dot"></span>
                                    فعال
                                </span>
                            @else
                                <span class="vafadar-status inactive">
                                    <span class="dot"></span>
                                    ندارد
                                </span>
                            @endif
                        </td>

                        {{-- بازه اعتبار --}}
                        <td>
                            <div class="vafadar-date-cell">
                                <span>
                                    <strong>از:</strong>
                                    {{ $code->start_date ?: '—' }}
                                </span>
                                <span>
                                    <strong>تا:</strong>
                                    {{ $code->end_date ?: '—' }}
                                </span>
                            </div>
                        </td>

                        {{-- محدودیت استفاده --}}
                        <td>
                            <span class="vafadar-code-badge">
                                {{ $code->usage_limit ? number_format($code->usage_limit) : 'نامحدود' }}
                            </span>
                        </td>

                        {{-- وضعیت --}}
                        <td>
                            <span class="vafadar-status {{ $code->is_active != 0 ? 'active' : 'inactive' }}">
                                <span class="dot"></span>
                                {{ $code->is_active != 0 ? 'فعال' : 'غیرفعال' }}
                            </span>
                        </td>

                        {{-- عملیات --}}
                        <td>
                            <div class="vafadar-action-group">
                                <a href="{{ route('discuntCode.edit', ['discuntCode' => $code->id]) }}"
                                   class="vafadar-action-btn edit" title="ویرایش کد تخفیف">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    <span class="hidden sm:inline">ویرایش</span>
                                </a>
                                <a href="{{ route('discuntCode.delete', ['discuntCode' => $code->id]) }}"
                                   class="vafadar-action-btn delete" title="حذف کد تخفیف"
                                   onclick="return confirm('آیا از حذف کد تخفیف «{{ $code->title }}» مطمئن هستید؟')">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    <span class="hidden sm:inline">حذف</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10">
                            <div class="vafadar-empty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M4 7h16M4 12h16M4 17h10"/>
                                    <rect x="2" y="3" width="20" height="18" rx="2"/>
                                </svg>
                                <h3>هیچ کد تخفیفی یافت نشد</h3>
                                <p>برای شروع، روی دکمه «کد تخفیف جدید» کلیک کنید</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== فوتر جدول ===== -->
        <div class="vafadar-table-header px-4 py-3 border-t" style="border-color: var(--ecommerce-border-light);">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs" style="color: var(--ecommerce-text-muted);">
                <span>تعداد کل: <strong style="color: var(--ecommerce-text);">{{ count($codes) }}</strong> کد تخفیف</span>
                <span>آخرین بروزرسانی: <strong style="color: var(--ecommerce-text);">{{ now()->format('Y/m/d H:i') }}</strong></span>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchBrand');
        const table = document.getElementById('brandTable');
        const rows = table.querySelectorAll('tbody tr');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();

                rows.forEach(row => {
                    const title = row.getAttribute('data-title')?.toLowerCase() || '';
                    const code  = row.getAttribute('data-code')?.toLowerCase() || '';
                    const id    = row.getAttribute('data-id') || '';

                    const match = title.includes(query) || code.includes(query) || id.includes(query);
                    row.style.display = match ? '' : 'none';
                });
            });
        }
    });
</script>

@endsection