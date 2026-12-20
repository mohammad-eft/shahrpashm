@extends('admin.app.dashboard')
@section('content')
@section('title', 'شهر پشم | ایجاد تخفیفات ویژه')

@php
    $isEdit = $isEdit ?? false;
    $selectedProducts = $selectedProducts ?? [];
    $selectedVariants = $selectedVariants ?? [];
    $selectedPacks    = $selectedPacks ?? [];

    // موارد تیک‌خورده: اول old() (بعد از خطای اعتبارسنجی)، بعد موارد دارای قیمت ویژه (حالت ویرایش)
    $checkedProducts = old('products', $selectedProducts);
    $checkedPacks    = old('packs', $selectedPacks);
    $oldVariants     = old('product_variants');
    $checkedVariants = $oldVariants !== null ? \Illuminate\Support\Arr::flatten($oldVariants) : $selectedVariants;
@endphp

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
    }

    /* ===== کارت اصلی ===== */
    .vafadar-form-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 20px;
        box-shadow: var(--ecommerce-shadow-sm);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .vafadar-form-card:hover {
        box-shadow: var(--ecommerce-shadow-md);
    }

    /* ===== هدر فرم ===== */
    .vafadar-form-header {
        background: var(--ecommerce-bg);
        border-bottom: 2px solid var(--ecommerce-border-light);
        padding: 18px 28px;
    }

    .vafadar-form-header h2 {
        color: var(--ecommerce-text);
        font-size: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .vafadar-form-header .header-icon {
        width: 40px;
        height: 40px;
        background: var(--ecommerce-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        box-shadow: 0 4px 12px rgba(76, 107, 98, 0.25);
    }

    /* ===== فیلدها ===== */
    .vafadar-label {
        color: var(--ecommerce-text-secondary);
        font-size: 12px;
        font-weight: 600;
        display: block;
        margin-bottom: 5px;
        padding-right: 4px;
        transition: all 0.3s ease;
    }

    .vafadar-input {
        width: 100%;
        padding: 12px 16px;
        background: var(--ecommerce-bg);
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 12px;
        color: var(--ecommerce-text-secondary);
        font-size: 13px;
        transition: all 0.3s ease;
        outline: none;
    }

    .vafadar-input::placeholder {
        color: var(--ecommerce-text-placeholder);
        font-size: 12px;
    }

    .vafadar-input:hover {
        border-color: var(--ecommerce-sage);
    }

    .vafadar-input:focus {
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
        background: var(--ecommerce-surface);
    }

    /* ===== سلکت ===== */
    .vafadar-select {
        width: 100%;
        padding: 12px 16px;
        background: var(--ecommerce-bg);
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 12px;
        color: var(--ecommerce-text-secondary);
        font-size: 13px;
        transition: all 0.3s ease;
        outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2387978F' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: left 14px center;
        cursor: pointer;
    }

    .vafadar-select:hover {
        border-color: var(--ecommerce-sage);
    }

    .vafadar-select:focus {
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
        background: var(--ecommerce-surface);
    }

    /* =====================================================
       مقدار تخفیف
    ===================================================== */

    .discount-value-row {
        display: flex;
        align-items: stretch;
        gap: 8px;
        width: 100%;
    }

    .discount-value-input {
        flex: 1;
        min-width: 0;
    }

    .discount-type-btn {
        min-width: 95px;
        padding: 0 14px;
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 12px;
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-muted);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all .25s ease;
        white-space: nowrap;
    }

    .discount-type-btn:hover {
        border-color: var(--ecommerce-primary);
        color: var(--ecommerce-primary);
        background: var(--ecommerce-primary-soft);
    }

    .discount-type-btn.active {
        background: var(--ecommerce-primary);
        border-color: var(--ecommerce-primary);
        color: #fff;
        box-shadow: var(--ecommerce-shadow-btn);
    }

    /* =====================================================
       وضعیت تخفیف
    ===================================================== */

    .discount-status-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        min-height: 47px;
        padding: 10px 14px;
        border: 1.5px solid var(--ecommerce-border-input);
        background: var(--ecommerce-bg);
        border-radius: 12px;
        transition: all .25s ease;
    }

    .discount-status-text {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .discount-status-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--ecommerce-text-secondary);
    }

    .discount-status-description {
        font-size: 10px;
        color: var(--ecommerce-text-muted);
    }

    .discount-status-toggle {
        width: 48px;
        height: 27px;
        min-width: 48px;
        position: relative;
        border: none;
        border-radius: 30px;
        background: var(--ecommerce-border-dashed);
        cursor: pointer;
        transition: all .3s ease;
        padding: 3px;
    }

    .discount-status-toggle .toggle-dot {
        display: block;
        width: 21px;
        height: 21px;
        border-radius: 50%;
        background: #fff;
        transition: transform .3s ease;
        box-shadow: 0 1px 4px rgba(0,0,0,.12);
    }

    .discount-status-toggle.active {
        background: var(--ecommerce-primary);
    }

    .discount-status-toggle.active .toggle-dot {
        transform: translateX(-21px);
    }

    /* =====================================================
       انتخاب محصولات / کاربران / دسته‌بندی‌ها
    ===================================================== */

    .picker-box {
        width: 100%;
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 14px;
        background: var(--ecommerce-surface);
        padding: 12px;
        transition: border-color .25s ease, box-shadow .25s ease;
    }

    .picker-box:focus-within {
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
    }

    .picker-search {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid var(--ecommerce-border-input);
        border-radius: 10px;
        outline: none;
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-secondary);
        font-size: 12px;
        transition: all .2s ease;
        margin-bottom: 10px;
    }

    .picker-search::placeholder {
        color: var(--ecommerce-text-placeholder);
    }

    .picker-search:focus {
        border-color: var(--ecommerce-primary);
        background: var(--ecommerce-surface);
    }

    .picker-list {
        max-height: 380px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 3px;
    }

    .picker-list::-webkit-scrollbar {
        width: 5px;
    }

    .picker-list::-webkit-scrollbar-track {
        background: var(--ecommerce-bg);
        border-radius: 10px;
    }

    .picker-list::-webkit-scrollbar-thumb {
        background: var(--ecommerce-primary-muted);
        border-radius: 10px;
    }

    .picker-option {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 10px 12px;
        margin: 0;
        border: 1px solid transparent;
        border-radius: 9px;
        cursor: pointer;
        transition: all .2s ease;
        background: var(--ecommerce-surface);
    }

    .picker-option:hover {
        background: var(--ecommerce-primary-soft);
        border-color: var(--ecommerce-primary-muted);
    }

    .picker-option.selected {
        background: var(--ecommerce-primary-soft);
        border-color: var(--ecommerce-sage);
    }

    .picker-option input[type="checkbox"] {
        width: 16px;
        height: 16px;
        min-width: 16px;
        accent-color: var(--ecommerce-primary);
        cursor: pointer;
        margin: 0;
    }

    .picker-option span {
        color: var(--ecommerce-text-secondary);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.8;
        flex: 1;
    }

    .picker-option.selected span {
        color: var(--ecommerce-primary-dark);
        font-weight: 700;
    }

    .picker-count {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 5px 5px;
        margin-top: 8px;
        border-top: 1px solid var(--ecommerce-border-light);
        color: var(--ecommerce-text-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .picker-no-result {
        padding: 20px 10px;
        text-align: center;
        color: var(--ecommerce-text-muted);
        font-size: 12px;
    }

    .picker-selected-items {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 8px;
    }

    .picker-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        background: var(--ecommerce-primary-soft);
        border: 1px solid var(--ecommerce-primary-muted);
        color: var(--ecommerce-primary-dark);
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        max-width: 100%;
    }

    .picker-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 180px;
    }

    .picker-chip button {
        border: none;
        background: transparent;
        color: var(--ecommerce-danger);
        font-size: 16px;
        line-height: 1;
        cursor: pointer;
        padding: 0;
    }

    /* ===== دکمه ثبت ===== */
    .vafadar-btn {
        padding: 12px 32px;
        background: var(--ecommerce-primary);
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: var(--ecommerce-shadow-btn);
        white-space: nowrap;
    }

    .vafadar-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.25);
        background: var(--ecommerce-primary-dark);
    }

    .vafadar-btn:active {
        transform: translateY(0) scale(0.97);
    }

    /* ===== خطا ===== */
    .vafadar-error {
        color: var(--ecommerce-error);
        font-size: 12px;
        margin-top: 4px;
        display: block;
        padding-right: 4px;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
        .vafadar-form-grid {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }

        .vafadar-form-header h2 {
            font-size: 17px;
        }

        .vafadar-btn {
            padding: 10px 24px;
            font-size: 13px;
        }

        .vafadar-form-footer {
            flex-direction: column;
            align-items: stretch !important;
            gap: 12px !important;
        }

        .vafadar-form-footer .vafadar-btn {
            width: 100%;
            justify-content: center;
        }

        .discount-value-row {
            flex-wrap: wrap;
        }

        .discount-value-input {
            flex-basis: 100%;
        }

        .discount-type-btn {
            flex: 1;
            min-height: 42px;
        }
    }

    @media (max-width: 480px) {
        .vafadar-form-header {
            padding: 14px 16px;
        }

        .vafadar-form-header h2 {
            font-size: 15px;
        }

        .vafadar-form-body {
            padding: 16px !important;
        }

        .vafadar-input {
            padding: 10px 14px;
            font-size: 12px;
        }

        .vafadar-select {
            padding: 10px 14px;
            font-size: 12px;
        }

        .picker-box {
            padding: 9px;
        }
    }

    .free-shipping-option {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px;
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 13px;
        background: var(--ecommerce-bg);
        cursor: pointer;
        transition: all .25s ease;
    }

    .free-shipping-option:hover {
        border-color: var(--ecommerce-primary);
        background: var(--ecommerce-primary-soft);
    }

    .free-shipping-option input {
        display: none;
    }

    .free-shipping-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary);
        border-radius: 11px;
        font-size: 18px;
    }

    .free-shipping-content {
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex: 1;
    }

    .free-shipping-content strong {
        font-size: 13px;
        color: var(--ecommerce-text-secondary);
    }

    .free-shipping-content small {
        font-size: 11px;
        color: var(--ecommerce-text-muted);
        line-height: 1.8;
    }

    .free-shipping-check {
        width: 23px;
        height: 23px;
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: transparent;
        font-size: 11px;
        transition: all .25s ease;
    }

    .free-shipping-option:has(input:checked) {
        border-color: var(--ecommerce-primary);
        background: var(--ecommerce-primary-soft);
    }

    .free-shipping-option:has(input:checked) .free-shipping-check {
        background: var(--ecommerce-primary);
        border-color: var(--ecommerce-primary);
        color: white;
    }

    .picker-extra-info {
        color: var(--ecommerce-primary);
        background: var(--ecommerce-primary-soft);
        border: 1px solid var(--ecommerce-primary-muted);
        border-radius: 7px;
        padding: 5px 9px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        direction: ltr;
        margin-right: auto;
    }

    .picker-option {
        justify-content: space-between;
    }

    @media (max-width: 480px) {
        .picker-option {
            flex-wrap: wrap;
        }

        .picker-extra-info {
            margin-right: 26px;
        }
    }

    /* ===== پیام موفقیت / خطا ===== */
    .vafadar-alert {
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 16px;
    }
    .vafadar-alert.success {
        background: var(--ecommerce-primary-soft);
        border: 1px solid var(--ecommerce-border-soft, #DCE8DF);
        color: var(--ecommerce-primary-dark);
    }
    .vafadar-alert.error {
        background: var(--ecommerce-danger-soft);
        border: 1px solid var(--ecommerce-danger-soft);
        color: var(--ecommerce-danger);
    }

    .vafadar-btn-danger {
        background: var(--ecommerce-surface);
        color: var(--ecommerce-danger);
        border: 1.5px solid var(--ecommerce-danger-soft);
        box-shadow: none;
    }
    .vafadar-btn-danger:hover {
        background: var(--ecommerce-danger-soft);
        box-shadow: 0 6px 18px rgba(198, 93, 109, .12);
    }

    /* ===== محصول متغیر و زیرمجموعه‌ها ===== */
    .discount-product-group { display: flex; flex-direction: column; }
    .discount-product-group + .discount-product-group,
    .discount-product-group + .picker-option,
    .picker-option + .discount-product-group { margin-top: 4px; }

    .discount-variable-parent {
        background: var(--ecommerce-primary-soft);
        border: 1px solid var(--ecommerce-primary-muted);
        border-right: 4px solid var(--ecommerce-primary);
        cursor: default;
    }
    .discount-variable-parent:hover {
        background: var(--ecommerce-primary-soft);
        border-color: var(--ecommerce-primary-muted);
        border-right-color: var(--ecommerce-primary);
    }

    .discount-variant-list {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin: 4px 22px 0 0;
        padding: 2px 16px 2px 0;
        border-right: 2px solid var(--ecommerce-primary-muted);
    }
    .discount-variant-option {
        position: relative;
        background: var(--ecommerce-surface);
        padding: 8px 12px;
    }
    .discount-variant-option::before {
        content: '';
        position: absolute;
        right: -18px;
        top: 50%;
        width: 16px;
        border-top: 2px solid var(--ecommerce-primary-muted);
    }

    .variant-parts {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        flex: 1;
    }
    .variant-part {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 9px;
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border-input);
        border-radius: 7px;
        font-size: 11px;
        font-style: normal;
        color: var(--ecommerce-text-secondary);
        line-height: 1.6;
    }
    .variant-part em {
        font-style: normal;
        color: var(--ecommerce-text-muted);
        font-weight: 500;
    }
    .variant-part b { font-weight: 700; }

    .color-swatch {
        display: inline-block;
        width: 18px;
        height: 18px;
        min-width: 18px;
        border-radius: 50%;
        border: 1px solid rgba(0, 0, 0, .22);
        box-shadow: inset 0 0 0 2px #fff;
        vertical-align: middle;
    }

    .picker-special-badge {
        color: var(--ecommerce-primary-dark);
        background: var(--ecommerce-primary-soft);
        border: 1px solid var(--ecommerce-primary-muted);
        border-radius: 7px;
        padding: 4px 8px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .variant-select-all {
        border: 1px solid var(--ecommerce-primary-muted);
        background: var(--ecommerce-surface);
        color: var(--ecommerce-primary);
        border-radius: 7px;
        padding: 4px 10px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }
    .variant-select-all:hover {
        background: var(--ecommerce-primary);
        color: #fff;
    }

    .picker-chip .chip-body {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
    }
    .picker-chip .variant-part { padding: 1px 7px; font-size: 10px; }
    .picker-chip .color-swatch { width: 14px; height: 14px; min-width: 14px; }
</style>

<div class="w-full flex justify-center py-6">
    <div class="w-full max-w-4xl vafadar-form-card">

        <!-- ===== هدر ===== -->
        <div class="vafadar-form-header">
            <h2>
                <span class="header-icon">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M4 7h16M4 12h16M4 17h10"/>
                        <rect x="2" y="3" width="20" height="18" rx="2"/>
                    </svg>
                </span>
                {{ $isEdit ? 'ویرایش قیمت ویژه محصولات' : 'ایجاد قیمت ویژه برای محصولات' }}
            </h2>
            <p class="text-sm mt-1 mr-12" style="color: var(--ecommerce-text-muted);">
                {{ $isEdit ? 'موارد دارای قیمت ویژه از قبل انتخاب شده‌اند؛ مقدار جدید را وارد کنید یا تیک موارد را بردارید' : 'مقدار تخفیف را تعیین و موارد مشمول را انتخاب کنید' }}
            </p>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{ $isEdit ? route('discuntCode.add_discunt_to_products_update') : route('discuntCode.add_discunt_to_products_store') }}" method="POST" id="form" class="vafadar-form-body p-6">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="{{ $isEdit ? 'PUT' : 'POST' }}">

            @if(session('success'))
                <div class="vafadar-alert success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="vafadar-alert error">{{ session('error') }}</div>
            @endif

            <!-- ===== مقدار و نوع تخفیف ===== -->
            <div class="vafadar-form-grid grid grid-cols-1 gap-6">
                <div id="percentBox">
                    <label class="vafadar-label" for="number">مقدار تخفیف</label>
                    <div class="discount-value-row">
                        <input type="number" name="number" id="number" value="{{ old('number') }}"
                            placeholder="مثلاً ۲۰" min="0" max="100"
                            class="vafadar-input discount-value-input">
                        <button type="button" class="discount-type-btn" data-discount-type="percent">درصدی</button>
                        <button type="button" class="discount-type-btn" data-discount-type="number">مبلغ ثابت (تومان)</button>
                    </div>
                    @error('number')
                        <span class="vafadar-error">{{ $message }}</span>
                    @enderror
                </div>

                <div id="fixedBox" class="hidden">
                    <label class="vafadar-label" for="price">مقدار تخفیف</label>
                    <div class="discount-value-row">
                        <input type="number" name="price" id="price" value="{{ old('price') }}"
                            placeholder="مبلغ تخفیف را به تومان وارد کنید" min="0"
                            class="vafadar-input discount-value-input" disabled>
                        <button type="button" class="discount-type-btn" data-discount-type="percent">درصدی</button>
                        <button type="button" class="discount-type-btn" data-discount-type="number">مبلغ ثابت (تومان)</button>
                    </div>
                    @error('price')
                        <span class="vafadar-error">{{ $message }}</span>
                    @enderror
                </div>

                <input type="hidden" name="discunt_type" id="discunt_type"
                    value="{{ old('discunt_type', 'percent') }}">
                @error('discunt_type')
                    <span class="vafadar-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- ===== انتخاب محصول، ترکیب‌های متغیر و پک ===== --}}
            <div class="mt-6" id="discountProductPicker">
                <label class="vafadar-label mb-2">انتخاب محصولات و پک‌های مشمول تخفیف</label>
                <div class="picker-box">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="vafadar-label">فیلتر دسته‌بندی</label>
                            <details class="relative">
                                <summary class="cursor-pointer list-none w-full rounded-xl px-4 py-3 text-sm flex justify-between items-center"
                                    style="border: 1px solid var(--ecommerce-border-input); background: var(--ecommerce-surface); color: var(--ecommerce-text-secondary);">
                                    <span id="discountCategoryFilterLabel">انتخاب دسته‌بندی‌ها</span><span>⌄</span>
                                </summary>
                                <div id="discountCategoryFilterList"
                                    class="absolute top-full right-0 left-0 z-50 mt-2 max-h-64 overflow-y-auto p-3"
                                    style="border: 1px solid var(--ecommerce-border-input); border-radius: 12px; background: var(--ecommerce-surface); box-shadow: var(--ecommerce-shadow-md);">
                                </div>
                            </details>
                        </div>
                        <div>
                            <label class="vafadar-label" for="discountBrandFilter">فیلتر برند</label>
                            <select id="discountBrandFilter" class="vafadar-select">
                                <option value="">همه برندها</option>
                                @foreach($brand as $item)
                                    <option value="{{ $item->id }}">{{ $item->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <input type="search" id="discountProductSearch" class="picker-search"
                        placeholder="جستجوی محصول، ترکیب یا پک بر اساس نام..." autocomplete="off">

                    @php
                        // تبدیل درخت ویژگی‌ها به لیست ترکیب‌ها (هر ترکیب = مسیر ویژگی‌ها تا انتهای درخت)
                        $flattenDiscountVariants = function ($features, $path = []) use (&$flattenDiscountVariants) {
                            $rows = [];
                            foreach ($features as $feature) {
                                foreach (($feature['values'] ?? []) as $value) {
                                    $next = array_merge($path, [[
                                        'feature' => $feature['name'],
                                        'name'    => $value['name'],
                                        'label'   => $value['label'] ?? $value['name'],
                                        'color'   => $value['color'] ?? null,
                                    ]]);
                                    if (!empty($value['children'])) {
                                        $rows = array_merge($rows, $flattenDiscountVariants($value['children'], $next));
                                    } else {
                                        $rows[] = [
                                            'id'       => $value['id'],
                                            'parts'    => $next,
                                            'search'   => mb_strtolower(collect($next)->map(fn ($p) => $p['feature'] . ' ' . $p['name'] . ' ' . $p['label'])->implode(' ')),
                                            'original' => (float) ($value['original_price'] ?? 0),
                                            'third'    => $value['third_price'] ?? null,
                                        ];
                                    }
                                }
                            }
                            return $rows;
                        };
                    @endphp

                    <div class="picker-list" id="discountProductList">
                        @foreach($products as $product)
                            @php $isVariable = isset($variableProducts[$product->id]); @endphp
                            <div class="discount-product-group" data-discount-item data-item-type="product"
                                data-product-title="{{ $product->title }}"
                                data-title="{{ mb_strtolower($product->title) }}"
                                data-brand="{{ $product->brand_id ?? '' }}"
                                data-categories="{{ $product->categories->pluck('id')->implode(',') }}">
                                @if(!$isVariable)
                                    <label class="picker-option">
                                        <input type="checkbox" name="products[]" value="{{ $product->id }}"
                                            {{ in_array($product->id, $checkedProducts) ? 'checked' : '' }}>
                                        <span class="picker-title">{{ $product->title }}</span>
                                        @if($product->third_price !== null)
                                            <small class="picker-special-badge">ویژه فعلی: {{ number_format((float) $product->third_price) }}</small>
                                        @endif
                                        <small class="picker-extra-info">محصول ساده | {{ number_format((float)($product->primary_price ?? 0)) }} تومان</small>
                                    </label>
                                @else
                                    @php $discountVariants = $flattenDiscountVariants($variableProducts[$product->id]['features']); @endphp

                                    {{-- محصول اصلی (فقط عنوان گروه؛ خودش قابل انتخاب نیست) --}}
                                    <div class="picker-option discount-variable-parent">
                                        <span class="picker-title font-bold">{{ $product->title }}</span>
                                        <small class="picker-extra-info">محصول متغیر | {{ number_format(count($discountVariants)) }} ترکیب</small>
                                        <button type="button" class="variant-select-all" data-select-variants>انتخاب همه ترکیب‌ها</button>
                                    </div>

                                    {{-- ترکیب‌ها به‌صورت زیرمجموعه محصول اصلی --}}
                                    <div class="discount-variant-list">
                                        @foreach($discountVariants as $variant)
                                            <label class="picker-option discount-variant-option" data-variant-title="{{ $variant['search'] }}">
                                                <input type="checkbox" name="product_variants[{{ $product->id }}][]" value="{{ $variant['id'] }}"
                                                    {{ in_array($variant['id'], $checkedVariants) ? 'checked' : '' }}>
                                                <div class="variant-parts">
                                                    @foreach($variant['parts'] as $part)
                                                        <em class="variant-part">
                                                            <em>{{ $part['feature'] }}:</em>
                                                            @if(!empty($part['color']))
                                                                <i class="color-swatch" style="background: {{ $part['color'] }}" title="{{ $part['name'] }}"></i>
                                                            @endif
                                                            @if($part['label'] !== '' && $part['label'] !== null)
                                                                <b>{{ $part['label'] }}</b>
                                                            @endif
                                                        </em>
                                                    @endforeach
                                                </div>
                                                @if($variant['third'] !== null)
                                                    <small class="picker-special-badge">ویژه فعلی: {{ number_format((float) $variant['third']) }}</small>
                                                @endif
                                                <small class="picker-extra-info">{{ number_format($variant['original']) }} تومان</small>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        @foreach($packs as $pack)
                            <label class="picker-option" data-discount-item data-item-type="pack"
                                data-title="{{ mb_strtolower($pack->title) }}" data-brand="" data-categories="">
                                <input type="checkbox" name="packs[]" value="{{ $pack->id }}"
                                    {{ in_array($pack->id, $checkedPacks) ? 'checked' : '' }}>
                                <span class="picker-title">{{ $pack->title }}</span>
                                @if($pack->third_price !== null)
                                    <small class="picker-special-badge">ویژه فعلی: {{ number_format((float) $pack->third_price) }}</small>
                                @endif
                                <small class="picker-extra-info">پک محصول | {{ number_format((float)($pack->primary_price ?? 0)) }} تومان</small>
                            </label>
                        @endforeach
                    </div>
                    <div class="picker-no-result hidden" id="discountProductNoResult">موردی با این مشخصات پیدا نشد.</div>
                    <div class="picker-count" id="discountProductCount">۰ محصول و ۰ پک انتخاب شده</div>
                    <div class="picker-selected-items" id="discountSelectedProducts"></div>
                </div>
                @error('products') <span class="vafadar-error">{{ $message }}</span> @enderror
                @error('product_variants') <span class="vafadar-error">{{ $message }}</span> @enderror
                @error('packs') <span class="vafadar-error">{{ $message }}</span> @enderror
            </div>

            <!-- ===== فوتر ===== -->
            <div class="vafadar-form-footer flex items-center justify-between mt-6 pt-6 border-t"
                style="border-color: var(--ecommerce-border-light);">

                <div class="flex items-center gap-3 flex-wrap">
                    <button type="submit" class="vafadar-btn">
                        <span>{{ $isEdit ? 'به‌روزرسانی قیمت ویژه' : 'ثبت قیمت ویژه' }}</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5">
                            <path d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>

                    @if($isEdit)
                        <button type="button" class="vafadar-btn vafadar-btn-danger" id="discountDeleteBtn"
                            data-action="{{ route('discuntCode.add_discunt_to_products_delete') }}">
                            <span>حذف قیمت ویژه از موارد انتخاب‌شده</span>
                        </button>
                    @endif
                </div>

                <span class="text-xs" style="color: var(--ecommerce-text-muted);">
                    * مقدار تخفیف و حداقل یک مورد الزامی است
                </span>

            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       انتخاب نوع تخفیف: درصدی / مبلغ ثابت
    ===================================================== */

    const percentBox = document.getElementById('percentBox');
    const fixedBox = document.getElementById('fixedBox');
    const discountTypeInput = document.getElementById('discunt_type');
    const discountButtons = document.querySelectorAll('[data-discount-type]');

    function setDiscountType(type) {

        if (!percentBox || !fixedBox || !discountTypeInput) return;

        discountTypeInput.value = type;

        const percentInput = document.getElementById('number');
        const fixedInput = document.getElementById('price');

        if (type === 'percent') {
            percentBox.classList.remove('hidden');
            fixedBox.classList.add('hidden');
            percentInput.disabled = false;
            fixedInput.disabled = true;
        } else {
            percentBox.classList.add('hidden');
            fixedBox.classList.remove('hidden');
            percentInput.disabled = true;
            fixedInput.disabled = false;
        }

        discountButtons.forEach(function (button) {
            const isActive = button.dataset.discountType === type;
            button.classList.toggle('active', isActive);
            button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    }

    discountButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            setDiscountType(this.dataset.discountType);
        });
    });

    // مقدار اولیه از old یا مقدار پیش‌فرض
    setDiscountType(discountTypeInput?.value || 'percent');

    /* =====================================================
       جستجو و انتخاب محصول ساده، ترکیب محصول متغیر و پک
    ===================================================== */
    const productPicker = document.getElementById('discountProductPicker');
    if (productPicker) {
        const searchInput = document.getElementById('discountProductSearch');
        const brandFilter = document.getElementById('discountBrandFilter');
        const categoryList = document.getElementById('discountCategoryFilterList');
        const categoryLabel = document.getElementById('discountCategoryFilterLabel');
        const itemGroups = Array.from(productPicker.querySelectorAll('[data-discount-item]'));
        const noResult = document.getElementById('discountProductNoResult');
        const count = document.getElementById('discountProductCount');
        const selectedContainer = document.getElementById('discountSelectedProducts');
        const categoriesData = @json($categories);
        const selectedCategoryIds = new Set();
        const toFa = value => Number(value).toLocaleString('fa-IR');

        function renderCategories(categories, level = 0) {
            (categories || []).forEach(category => {
                const label = document.createElement('label');
                label.className = 'flex items-center gap-2 py-2 text-sm cursor-pointer';
                label.style.color = 'var(--ecommerce-text-secondary)';
                label.style.paddingRight = `${level * 18}px`;
                const input = document.createElement('input');
                input.type = 'checkbox';
                input.value = category.id;
                input.className = 'accent-[#4C6B62]';
                input.addEventListener('change', () => {
                    input.checked ? selectedCategoryIds.add(String(input.value)) : selectedCategoryIds.delete(String(input.value));
                    categoryLabel.textContent = selectedCategoryIds.size ? `${toFa(selectedCategoryIds.size)} دسته انتخاب شده` : 'انتخاب دسته‌بندی‌ها';
                    filterItems();
                });
                const title = document.createElement('span');
                title.textContent = category.title;
                label.append(input, title);
                categoryList.appendChild(label);
                if (category.children?.length) renderCategories(category.children, level + 1);
            });
        }

        const selectableInputs = () => Array.from(productPicker.querySelectorAll('input[type="checkbox"][name]'));

        function updateSelected() {
            const all = selectableInputs();
            const selected = all.filter(input => input.checked);

            all.forEach(input => input.closest('.picker-option')?.classList.toggle('selected', input.checked));

            const products = selected.filter(input => input.name === 'products[]');
            const variants = selected.filter(input => input.name.startsWith('product_variants'));
            const packs = selected.filter(input => input.name === 'packs[]');
            count.textContent = `${toFa(products.length)} محصول، ${toFa(variants.length)} ترکیب متغیر و ${toFa(packs.length)} پک انتخاب شده`;

            selectedContainer.innerHTML = '';
            selected.forEach(input => {
                const label = input.closest('label');
                const group = input.closest('.discount-product-group');
                const isVariant = input.name.startsWith('product_variants');
                const isPack = input.name === 'packs[]';

                const chip = document.createElement('div');
                chip.className = 'picker-chip';
                const body = document.createElement('div');
                body.className = 'chip-body';

                if (isVariant) {
                    const prefix = document.createElement('b');
                    prefix.textContent = 'ترکیب: ' + (group?.dataset.productTitle || '') + ' ‹';
                    body.appendChild(prefix);
                    const parts = label?.querySelector('.variant-parts');
                    if (parts) body.appendChild(parts.cloneNode(true));
                } else {
                    const title = document.createElement('span');
                    title.textContent = (isPack ? 'پک: ' : 'محصول: ') + (label?.querySelector('.picker-title')?.textContent.trim() || '');
                    body.appendChild(title);
                }

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.textContent = '×';
                remove.addEventListener('click', () => { input.checked = false; updateSelected(); });

                chip.append(body, remove);
                selectedContainer.appendChild(chip);
            });
        }

        function filterItems() {
            const query = (searchInput.value || '').trim().toLocaleLowerCase();
            const brandId = String(brandFilter.value || '');
            let visible = 0;
            itemGroups.forEach(group => {
                const isPack = group.dataset.itemType === 'pack';
                const titleMatch = !query || (group.dataset.title || '').includes(query);
                const categoryIds = (group.dataset.categories || '').split(',').filter(Boolean);
                const categoryMatch = isPack || !selectedCategoryIds.size || categoryIds.some(id => selectedCategoryIds.has(id));
                const brandMatch = isPack || !brandId || String(group.dataset.brand || '') === brandId;
                const variants = Array.from(group.querySelectorAll('.discount-variant-option'));
                const matchingVariantExists = variants.some(variant => !query || titleMatch || (variant.dataset.variantTitle || '').includes(query));
                const parentMatch = (titleMatch || (!isPack && matchingVariantExists)) && categoryMatch && brandMatch;
                group.style.display = parentMatch ? '' : 'none';
                if (parentMatch) {
                    if (isPack || !variants.length) visible++;
                    variants.forEach(variant => {
                        const variantMatch = !query || titleMatch || (variant.dataset.variantTitle || '').includes(query);
                        variant.style.display = variantMatch ? 'flex' : 'none';
                        if (variantMatch) visible++;
                    });
                }
            });
            noResult.classList.toggle('hidden', visible > 0);
        }

        renderCategories(categoriesData);
        searchInput.addEventListener('input', filterItems);
        brandFilter.addEventListener('change', filterItems);
        productPicker.addEventListener('change', event => {
            if (event.target.matches('input[type="checkbox"][name]')) updateSelected();
        });

        productPicker.addEventListener('click', event => {
            const button = event.target.closest('[data-select-variants]');
            if (!button) return;
            const group = button.closest('.discount-product-group');
            const boxes = Array.from(group.querySelectorAll('.discount-variant-option'))
                .filter(option => option.style.display !== 'none')
                .map(option => option.querySelector('input[type="checkbox"]'));
            const allChecked = boxes.length && boxes.every(box => box.checked);
            boxes.forEach(box => { box.checked = !allChecked; });
            updateSelected();
        });
        filterItems();
        updateSelected();
    }

    /* =====================================================
       اعتبارسنجی نوع تخفیف
    ===================================================== */

    const form = document.getElementById('form');

    const deleteBtn = document.getElementById('discountDeleteBtn');
    if (deleteBtn && form) {
        deleteBtn.addEventListener('click', function () {
            if (!confirm('قیمت ویژه موارد انتخاب‌شده حذف شود؟')) return;
            form.action = this.dataset.action;
            document.getElementById('methodField').value = 'DELETE';
            form.submit();
        });
    }

    if (form) {
        form.addEventListener('submit', function (event) {
            const type = discountTypeInput.value;
            const percentInput = document.getElementById('number');
            const fixedInput = document.getElementById('price');
            if (type === 'percent') {
                percentInput.disabled = false;
                fixedInput.disabled = true;
            } else {
                percentInput.disabled = true;
                fixedInput.disabled = false;
            }
        });
    }

});

</script>

@endsection