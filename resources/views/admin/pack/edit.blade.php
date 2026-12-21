@extends('admin.app.dashboard')
@section('title')
    شهرپشم | ویرایش پک {{ $pack->title }}
@endsection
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

        /* ===== MultiSelect Base Styles ===== */
        .multi-select {
            position: relative;
            width: 100%;
        }

        .multi-select .multi-select-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            min-height: 46px;
            padding: 8px 12px;
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            background: var(--ecommerce-surface);
            cursor: pointer;
            transition: all 0.2s;
            direction: rtl;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .multi-select .multi-select-header:hover {
            border-color: var(--ecommerce-sage);
        }

        .multi-select .multi-select-header.multi-select-header-active {
            border-color: var(--ecommerce-primary);
            box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
        }

        .multi-select-header-placeholder {
            color: var(--ecommerce-text-placeholder);
            font-size: 14px;
        }

        .multi-select-header-option {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            padding: 3px 8px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            direction: rtl;
            flex-direction: row;
        }

        .multi-select-header-option small {
            color: var(--ecommerce-primary);
            font-size: 11px;
        }

        .multi-select-header-remove {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--ecommerce-danger);
            color: #fff;
            border: none;
            cursor: pointer;
            padding: 0;
            font-size: 12px;
            line-height: 1;
            transition: background 0.15s;
            flex-shrink: 0;
        }

        .multi-select-header-remove:hover {
            background: var(--ecommerce-error);
        }

        .multi-select-header-max {
            font-size: 11px;
            color: var(--ecommerce-text-muted);
            margin-right: auto;
        }

        .multi-select-options {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 100;
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-lg);
            padding: 8px;
            margin-top: 4px;
            max-height: 320px;
            overflow-y: auto;
            direction: rtl;
        }

        .multi-select-header-active+.multi-select-options {
            display: block;
        }

        .multi-select-search {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 8px 12px;
            margin-bottom: 6px;
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            background: var(--ecommerce-bg);
            direction: rtl;
            text-align: right;
        }

        .multi-select-search:focus {
            border-color: var(--ecommerce-primary);
            background: var(--ecommerce-surface);
        }

        .multi-select-option,
        .multi-select-all,
        .multi-select-group {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.15s;
            direction: rtl;
            text-align: right;
        }

        .multi-select-option:hover,
        .multi-select-all:hover,
        .multi-select-group:hover {
            background: var(--ecommerce-bg);
        }

        .multi-select-option.multi-select-selected,
        .multi-select-all.multi-select-selected,
        .multi-select-group.multi-select-selected {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            font-weight: 500;
        }

        .multi-select-option-radio {
            width: 16px;
            height: 16px;
            min-width: 16px;
            border: 2px solid var(--ecommerce-border-dashed);
            border-radius: 50%;
            position: relative;
            transition: all 0.15s;
            flex-shrink: 0;
        }

        .multi-select-option.multi-select-selected .multi-select-option-radio,
        .multi-select-all.multi-select-selected .multi-select-option-radio,
        .multi-select-group.multi-select-selected .multi-select-option-radio {
            border-color: var(--ecommerce-primary);
            background: var(--ecommerce-primary);
        }

        .multi-select-option.multi-select-selected .multi-select-option-radio::after,
        .multi-select-all.multi-select-selected .multi-select-option-radio::after,
        .multi-select-group.multi-select-selected .multi-select-option-radio::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 6px;
            height: 6px;
            background: #fff;
            border-radius: 50%;
        }

        .multi-select-option-text {
            flex: 1;
        }

        .multi-select-all {
            border-bottom: 1px solid var(--ecommerce-border-light);
            border-radius: 8px 8px 0 0;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .multi-select-group {
            font-weight: 600;
            color: var(--ecommerce-text-secondary);
            margin-top: 4px;
        }

        .multi-select.disabled .multi-select-header {
            background: var(--ecommerce-bg);
            cursor: not-allowed;
            opacity: 0.6;
        }

        .multi-select-invalid .multi-select-header {
            border-color: var(--ecommerce-error);
        }

        /* ===== کلاس‌های کمکی جستجو ===== */
        .multi-select-option.multi-select-hidden,
        .multi-select-group.multi-select-hidden,
        .multi-select-all.multi-select-hidden {
            display: none !important;
        }

        /* ===== ردیف‌های ترکیب محصولات متغیر ===== */
        .multi-select-variant-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 40px;
            margin: 3px 22px 3px 0;
            padding: 8px 12px;
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 9px;
            background: var(--ecommerce-surface);
            cursor: pointer;
            direction: rtl;
            transition: background .15s, border-color .15s;
        }

        .multi-select-variant-option:hover {
            background: var(--ecommerce-bg);
            border-color: var(--ecommerce-primary-muted);
        }

        .multi-select-variant-option.is-selected {
            background: var(--ecommerce-primary-soft);
            border-color: var(--ecommerce-sage);
        }

        .multi-select-variant-main {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .multi-select-variant-checkbox {
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            accent-color: var(--ecommerce-primary);
        }

        .multi-select-variant-path {
            color: var(--ecommerce-text-secondary);
            font-size: 12px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .multi-select-variant-price {
            flex-shrink: 0;
            color: var(--ecommerce-primary);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .multi-select-option.is-variable-parent {
            cursor: default;
            background: var(--ecommerce-bg);
            font-weight: 700;
        }

        .multi-select-option.is-variable-parent .multi-select-option-radio {
            display: none;
        }

        .multi-select-option.is-variable-parent:hover {
            background: var(--ecommerce-primary-soft);
        }

        .multi-select-variant-option.multi-select-hidden {
            display: none !important;
        }

        .multi-select-no-result {
            text-align: center;
            padding: 16px;
            color: var(--ecommerce-text-placeholder);
            font-size: 13px;
            font-style: italic;
        }

        .multi-select-filter-hidden {
            display: none !important;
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

        .pf-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--ecommerce-text-secondary);
            margin-bottom: 6px;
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

        .pf-icon-box {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary);
            border-radius: 12px;
            padding: 8px;
        }

        .pf-danger-text {
            color: var(--ecommerce-error);
        }

        .pf-error-box {
            border: 1px solid var(--ecommerce-danger-soft);
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
            border-radius: 12px;
            padding: 12px;
            font-size: 13px;
        }

        .pf-switch {
            position: relative;
            display: inline-flex;
            width: 48px;
            height: 27px;
            cursor: pointer;
        }

        .pf-switch input {
            position: absolute;
            opacity: 0;
        }

        .pf-switch span:first-of-type {
            width: 100%;
            height: 100%;
            border-radius: 99px;
            background: var(--ecommerce-border-dashed);
            transition: .2s;
        }

        .pf-switch span:last-of-type {
            position: absolute;
            top: 4px;
            left: 4px;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 4px #0002;
            transition: .2s;
        }

        .pf-switch input:checked+span:first-of-type {
            background: var(--ecommerce-primary);
        }

        .pf-switch input:checked~span:last-of-type {
            transform: translateX(21px);
        }

        .pf-dropzone {
            border: 2px dashed var(--ecommerce-border-dashed);
            border-radius: 12px;
            background: var(--ecommerce-bg);
            transition: border-color .2s, background .2s;
        }

        .pf-dropzone:hover {
            border-color: var(--ecommerce-sage);
        }

        .pf-dropzone-active {
            border-color: var(--ecommerce-primary);
            background: var(--ecommerce-primary-soft);
        }

        .pf-gallery-item {
            background: var(--ecommerce-bg);
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }

        .pf-gallery-remove {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--ecommerce-danger);
            color: #fff;
            border-radius: 50%;
            padding: 2px;
            font-size: 10px;
        }

        .pf-summary-box {
            background: linear-gradient(135deg, var(--ecommerce-primary-soft) 0%, var(--ecommerce-surface) 100%);
            border: 1px solid var(--ecommerce-border-soft);
            border-radius: 16px;
            box-shadow: var(--ecommerce-shadow-sm);
        }

        .pf-summary-total {
            border-top: 1px solid var(--ecommerce-border-soft);
        }

        .pf-modal-backdrop {
            background: rgba(52, 75, 67, 0.55);
        }

        .pf-modal {
            background: var(--ecommerce-surface);
            border-radius: 16px;
            box-shadow: var(--ecommerce-shadow-lg);
        }

        .pf-modal-header {
            border-bottom: 1px solid var(--ecommerce-border);
        }

        .pf-modal-footer {
            border-top: 1px solid var(--ecommerce-border);
        }

        .pf-variant-price {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            border-radius: 12px;
            padding: 14px;
            font-size: 13px;
        }

        .pf-help-box {
            background: var(--ecommerce-bg);
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            color: var(--ecommerce-text-muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .pf-filter-dropdown {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-md);
        }

        .pf-filter-summary {
            border: 1px solid var(--ecommerce-border-input);
            background: var(--ecommerce-surface);
            border-radius: 12px;
            cursor: pointer;
            list-style: none;
        }

        .pf-filter-summary:hover {
            border-color: var(--ecommerce-sage);
        }

        .pf-selected-row {
            border-bottom: 1px solid var(--ecommerce-border-light);
        }

        .pf-selected-row:last-child {
            border-bottom: 0;
        }

        .pf-text-input-icon {
            color: var(--ecommerce-primary);
        }
    </style>

    <!-- هدر -->
    <header class="max-w-7xl mx-auto mb-8">
        <div class="pf-card p-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="pf-icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h1 class="text-xl md:text-2xl font-bold pf-text">ویرایش پک: {{ $pack->title }}</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm pf-text-muted">تعداد انتخاب شده: <span id="selectedCount"
                        class="font-bold pf-text-primary">0</span></span>
                <button type="button" id="headerSubmitBtn"
                    class="pf-btn-primary flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    بروزرسانی پک
                </button>
            </div>
        </div>
    </header>

    <!-- محتوای اصلی -->
    <form id="packForm" method="POST" action="{{ route('pack.update', $pack->id) }}" enctype="multipart/form-data"
        class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ستون فرم اطلاعات پک -->
        <div class="lg:col-span-1 space-y-6">
            <div class="pf-card p-5 md:p-6">
                <h2 class="text-lg font-bold pf-text mb-5 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 pf-text-input-icon" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    اطلاعات پک
                </h2>

                <div class="space-y-5">
                    @csrf

                    {{-- نمایش خطاهای اعتبارسنجی --}}
                    @if ($errors->any())
                        <div class="pf-error-box">
                            <p class="mb-1 font-bold">پک ذخیره نشد:</p>
                            <ul class="list-disc space-y-1 pr-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- عنوان -->
                    <div>
                        <label class="pf-label">عنوان پک <span class="pf-danger-text">*</span></label>
                        <input type="text" id="packTitle" name="title" required
                            value="{{ old('title', $pack->title) }}" placeholder="مثلا پک لباسهای زمستانی"
                            class="pf-input">
                    </div>

                    <!-- خلاصه -->
                    <div>
                        <label class="pf-label">خلاصه</label>
                        <textarea id="packSummary" name="summary" rows="2" placeholder="توضیح کوتاه درباره پک..."
                            class="pf-input resize-none">{{ old('summary', $pack->summary) }}</textarea>
                    </div>
                    <!-- وزن -->
                    <div>
                        <label class="pf-label">وزن (کیلو)</label>
                        <input id="packWeight" name="weight" value="{{ old('weight', $pack->weight ?? 0) }}" inputmode="decimal"
                            class="pf-input in-fa">
                    </div>
                    <div>
                        <label class="pf-label">تعداد</label>
                        <div class="flex items-center gap-2" dir="ltr">
                            <button type="button" onclick="calculatePackQuantity('-')"
                                class="size-10 shrink-0 rounded-xl bg-[#4C6B62] text-white hover:bg-[#3B554D] transition-colors flex items-center justify-center text-xl font-bold"
                                aria-label="کاهش تعداد">−</button>
                            <input type="number" id="packQuantity" name="quantity"
                                value="{{ old('quantity', $pack->quantity ?? 0) }}"
                                min="0" step="1" inputmode="numeric"
                                class="pf-input in-fa text-center min-w-0">
                            <button type="button" onclick="calculatePackQuantity('+')"
                                class="size-10 shrink-0 rounded-xl bg-[#4C6B62] text-white hover:bg-[#3B554D] transition-colors flex items-center justify-center text-xl font-bold"
                                aria-label="افزایش تعداد">+</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-xl bg-[#f8f9fb] p-3 mt-3">
                        <span class="text-sm font-semibold text-[#465F56]">فعال بودن پکیج</span>
                        <label for="is_active" class="pf-switch mb-0">
                            <input type="checkbox" name="is_active" value="1" id="is_active" @checked($errors->any() ? old('is_active') : $pack->is_active)>
                            <span></span><span></span>
                        </label>
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-xl bg-[#f8f9fb] p-3 mt-3">
                        <span class="text-sm font-semibold text-[#465F56]">نمایش در خانه</span>
                        <label for="show_in_home" class="pf-switch mb-0">
                            <input type="checkbox" name="show_in_home" value="1" id="show_in_home" @checked($errors->any() ? old('show_in_home') : $pack->show_in_home)>
                            <span></span><span></span>
                        </label>
                    </div>

                    <!-- قیمت و تخفیف -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="pf-label">قیمت (تومان)</label>
                            <input type="number" id="packPrice" name="price" value="{{ old('price', $pack->primary_price) }}" placeholder="۰"
                                class="pf-input">
                        </div>
                        <div>
                            <label class="pf-label">تخفیف (٪)</label>
                            <input type="number" id="packDiscount" name="discount" value="{{ old('discount', $pack->percent ?: '') }}" min="0" max="100" step="any" placeholder="۰"
                                class="pf-input">
                        </div>
                    </div>

                    <!-- تصویر اصلی -->
                    <div>
                        <label class="pf-label">تصویر اصلی</label>
                        <div id="mainImageDropzone"
                            class="pf-dropzone p-4 text-center cursor-pointer relative overflow-hidden">
                            <input type="file" id="mainImageInput" name="main_image"
                                accept="image/png, image/jpeg, image/jpg" class="hidden">
                            <input type="hidden" name="remove_main_image" id="removeMainImageFlag" value="0">
                            @if (!empty($pack->image))
                                <div id="mainImagePreviewWrapper">
                                    <img id="mainImagePreview" src="{{ asset('storage/' . $pack->image) }}" alt="پیش‌نمایش"
                                    class="w-full h-32 object-cover rounded-lg mb-2">
                                <button type="button" id="removeMainImage"
                                    class="text-xs pf-danger-text font-medium">
                                    حذف تصویر
                                </button>
                                </div>
                                <div id="mainImagePlaceholder" class="hidden">
                            @else
                            <div id="mainImagePreviewWrapper" class="hidden">
                                <img id="mainImagePreview" src="" alt="پیش‌نمایش" class="w-full h-32 object-cover rounded-lg mb-2">
                                <button type="button" id="removeMainImage" class="text-xs pf-danger-text font-medium">حذف تصویر</button>
                            </div>
                            <div id="mainImagePlaceholder">
                            @endif
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto pf-text-muted mb-2"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-xs pf-text-muted">برای آپلود کلیک کنید یا فایل را بکشید</p>
                                <p class="text-xs pf-text-muted mt-1">PNG, JPG تا 5MB</p>
                            </div>
                        </div>
                    </div>

                    <!-- گالری تصاویر -->
                    <div>
                        <label class="pf-label">گالری تصاویر
                            <span class="text-xs font-normal pf-text-muted">(با افزودن عکس جدید، گالری قبلی جایگزین می‌شود)</span></label>
                        <input type="file" id="galleryInput" name="gallery[]"
                            accept="image/png, image/jpeg, image/jpg" multiple class="hidden">
                        <div id="galleryContainer" class="flex flex-wrap gap-2">
                            @foreach ($pack->gallery as $galleryImage)
                                <div class="pf-gallery-item w-16 h-16">
                                    <img src="{{ asset('storage/' . $galleryImage->image) }}" alt="گالری" class="w-full h-full object-cover">
                                </div>
                            @endforeach
                            <div id="addGalleryBtn"
                                class="pf-gallery-item w-16 h-16 flex items-center justify-center pf-text-muted cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- خلاصه پک -->
            <div class="pf-summary-box p-5 md:p-6">
                <h3 class="text-md font-bold pf-text mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 pf-text-input-icon" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    خلاصه انتخاب‌ها
                </h3>
                <div id="selectedItemsList" class="space-y-2 text-sm pf-text-secondary">
                    <p class="pf-text-muted italic text-center py-4">هنوز محصولی انتخاب نشده است</p>
                </div>
                <div class="mt-4 pt-4 pf-summary-total flex justify-between items-center">
                    <span class="text-sm font-medium pf-text-secondary">مجموع قیمت محصولات:</span>
                    <span id="totalPrice" class="font-bold pf-text-primary">۰ تومان</span>
                </div>
            </div>
        </div>

        <!-- ستون انتخاب محصولات با MultiSelect -->
        <div class="lg:col-span-2">
            <div class="pf-card p-5 md:p-6 h-full">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <h2 class="text-lg font-bold pf-text flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 pf-text-input-icon" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        انتخاب محصولات
                    </h2>
                    <span class="text-xs pf-text-muted">با کلیک روی محصولات، آن‌ها را به پک اضافه کنید</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">

                    <!-- فیلتر دسته‌بندی -->
                    <div>
                        <label class="pf-label">
                            فیلتر دسته‌بندی
                        </label>

                        <details id="categoryFilterDetails" class="relative">
                            <summary class="pf-filter-summary w-full px-4 py-3 text-sm pf-text-secondary flex justify-between items-center">
                                <span id="categoryFilterLabel">انتخاب دسته‌بندی‌ها</span>
                                <span>⌄</span>
                            </summary>

                            <div id="categoryFilterList"
                                class="pf-filter-dropdown absolute top-full right-0 left-0 z-50 mt-2 max-h-64 overflow-y-auto p-3">
                            </div>
                        </details>
                    </div>

                    <!-- فیلتر برند -->
                    <div>
                        <label for="brandFilter" class="pf-label">
                            فیلتر برند
                        </label>

                        <select id="brandFilter"
                            class="pf-input">
                            <option value="">همه برندها</option>

                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">
                                    {{ $brand->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{-- name="product[]" --}}
                <select id="booksMultiSelect" class="w-full" data-placeholder="جستجو و انتخاب محصولات..." multiple
                    data-multi-select>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(in_array($product->id, $selectedProductIds ?? []))
                            data-html="<strong>{{ $product->title }}</strong>
                            @if (!isset($variableProducts[$product->id]))
                                <small class='in-fa'>{{ number_format($product->primary_price ?? 0) }} تومان</small>
                            @endif">
                            {{ $product->title }}
                        </option>
                    @endforeach
                </select>

                <div id="productItemsInputs"></div>

                <div id="variantModal"
                    class="fixed inset-0 z-[9999] hidden items-center justify-center pf-modal-backdrop p-4">

                    <div class="w-full max-w-lg pf-modal overflow-hidden">

                        <div class="flex items-center justify-between pf-modal-header p-5">
                            <div>
                                <h3 id="variantProductTitle" class="font-bold pf-text">
                                    انتخاب ترکیب محصول
                                </h3>
                                <p class="mt-1 text-xs pf-text-muted">
                                    ویژگی‌های موردنظر را به‌ترتیب انتخاب کنید.
                                </p>
                            </div>

                            <button type="button" id="closeVariantModal"
                                class="pf-text-muted hover:text-[#C65D6D] text-xl">
                                &times;
                            </button>
                        </div>

                        <div class="space-y-4 p-5">
                            <div id="variantLevels" class="space-y-4"></div>

                            <div id="variantPrice" class="hidden pf-variant-price">
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 pf-modal-footer p-5">
                            <button type="button" id="cancelVariant"
                                class="pf-btn-ghost">
                                انصراف
                            </button>

                            <button type="button" id="confirmVariant"
                                class="pf-btn-primary disabled:opacity-40"
                                disabled>
                                افزودن ترکیب
                            </button>
                        </div>

                    </div>
                </div>

                <!-- راهنما و دکمه‌ها -->
                <div class="mt-6 pf-help-box p-4">
                    <p class="mb-1"><span class="font-bold pf-text">راهنما:</span> روی باکس بالا کلیک کنید تا
                        لیست محصولات باز شود. می‌توانید جستجو کنید، همه را انتخاب کنید یا هر محصول را به صورت جداگانه تیک
                        بزنید.</p>
                    <p>محصولات انتخاب شده در باکس نمایش داده می‌شوند و با کلیک روی ضربدر هر کدام، بدون باز کردن لیست،
                        حذف می‌شوند.</p>
                </div>

                <!-- توضیحات -->
                <div>
                    <label class="pf-label">توضیحات کامل</label>
                    <textarea id="editor" name="description" rows="4" placeholder="توضیحات مفصل درباره محتوا، ویژگی‌ها و..."
                        class="pf-input resize-none">{{ old('description', $pack->description) }}</textarea>
                </div>

                <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-[#E9E2D9] pt-5">
                    <button type="button" id="clearSelectionBtn"
                        class="pf-btn-ghost">
                        پاک کردن انتخاب‌ها
                    </button>
                    <button type="button" id="submitPackBtn"
                        class="pf-btn-primary flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        ثبت نهایی پک
                    </button>
                </div>
            </div>
        </div>

    </form>

    <script src="{{ asset('js/edit-packs.js') }}"></script>
    <!-- ===== اسکریپت MultiSelect ===== -->
    <script>
        const variableProducts = @json($variableProducts);
        const initialSelectedVariants = @json($selectedVariantIds ?? []);

        function findVariantDetails(features, valueId, path = []) {
            for (const feature of features || []) {
                for (const value of feature.values || []) {
                    const nextPath = [...path, { feature: feature.name || '', value: value.name || '' }];
                    if (String(value.id) === String(valueId)) {
                        return { path: nextPath, value };
                    }
                    const found = findVariantDetails(value.children || [], valueId, nextPath);
                    if (found) return found;
                }
            }
            return null;
        }
        /* =========================================================
                   MultiSelect - Created by David Adams
                   https://codeshack.io/multi-select-dropdown-html-javascript/
                   Released under the MIT license
                   (with RTL header + Persian search modifications)
                   ========================================================= */
        class MultiSelect {
            constructor(element, options = {}) {
                let defaults = {
                    placeholder: 'Select item(s)',
                    max: null,
                    min: null,
                    disabled: false,
                    search: true,
                    selectAll: true,
                    listAll: true,
                    closeListOnItemSelect: false,
                    name: '',
                    width: '',
                    height: '',
                    dropdownWidth: '',
                    dropdownHeight: '',
                    theme: 'auto',
                    required: false,
                    data: [],
                    onChange: function() {
                        renderSelectedItems()
                    },
                    onSelect: function() {
                        renderSelectedItems()
                    },
                    onUnselect: function() {
                        renderSelectedItems()
                    },
                    onMaxReached: function() {}
                };
                this.options = Object.assign(defaults, options);
                this.selectElement = typeof element === 'string' ? document.querySelector(element) : element;
                if (this.selectElement._multiSelect) {
                    this.selectElement._multiSelect.destroy();
                }
                this.selectElement._multiSelect = this;
                this.originalStyle = this.selectElement.getAttribute('style') || '';
                this.originalTabIndex = this.selectElement.getAttribute('tabindex');
                this._isBatching = false;
                for (const prop in this.selectElement.dataset) {
                    if (this.options[prop] !== undefined) {
                        if (typeof this.options[prop] === 'boolean' || this.selectElement.dataset[prop] === 'true' ||
                            this
                            .selectElement.dataset[prop] === 'false') {
                            this.options[prop] = this.selectElement.dataset[prop] === 'true';
                        } else {
                            this.options[prop] = this.selectElement.dataset[prop];
                        }
                    }
                }
                if (this.selectElement.hasAttribute('required')) this.options.required = true;
                if (this.selectElement.hasAttribute('disabled')) this.options.disabled = true;
                this.name = this.selectElement.getAttribute('name') ? this.selectElement.getAttribute('name') :
                    'multi-select-' + Math.floor(Math.random() * 1000000);
                if (!this.options.data.length) {
                    let options = this.selectElement.querySelectorAll('option');
                    for (let i = 0; i < options.length; i++) {
                        let parent = options[i].parentElement;
                        let group = parent.tagName.toLowerCase() === 'optgroup' ? parent.getAttribute('label') : '';
                        this.options.data.push({
                            value: options[i].value,
                            text: options[i].textContent,
                            selected: options[i].selected,
                            disabled: options[i].disabled,
                            html: options[i].getAttribute('data-html'),
                            group: group
                        });
                    }
                }
                this.originalData = JSON.parse(JSON.stringify(this.options.data));
                this.element = this._template();
                this.selectElement.insertAdjacentElement('beforebegin', this.element);
                this.element.appendChild(this.selectElement);
                this.selectElement.multiple = true;
                this.selectElement.setAttribute('tabindex', '-1');
                this.selectElement.style.position = 'absolute';
                this.selectElement.style.left = '0';
                this.selectElement.style.top = '0';
                this.selectElement.style.width = '100%';
                this.selectElement.style.height = '100%';
                this.selectElement.style.opacity = '0';
                this.selectElement.style.zIndex = '-1';
                this.selectElement.style.pointerEvents = 'none';
                this.outsideClickHandler = this._outsideClick.bind(this);
                this._buildOriginalSelect();
                this._updateSelected();
                this._eventHandlers();
                if (this.options.disabled) this.disable();
                if (this.selectElement.form) {
                    this.formResetHandler = () => setTimeout(() => this.reset(), 0);
                    this.selectElement.form.addEventListener('reset', this.formResetHandler);
                }
            }

            _escapeHTML(str) {
                return str !== undefined && str !== null ? str.toString().replace(/[&<>'"]/g, tag => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    "'": '&#39;',
                    '"': '&quot;'
                } [tag] || tag)) : '';
            }

            _normalizeText(text) {
                return (text || '')
                    .toString()
                    .toLowerCase()
                    .replace(/ي/g, 'ی')
                    .replace(/ك/g, 'ک')
                    .replace(/[ًٌٍَُِّْ]/g, '')
                    .replace(/\u200c/g, ' ')
                    .replace(/\s+/g, ' ')
                    .trim();
            }

            _variableTreeHTML(features, productId, path = []) {
                if (!Array.isArray(features) || !features.length) return '';

                let html = '';

                features.forEach(feature => {
                    (feature.values || []).forEach(value => {
                        const isColor = feature.name === 'رنگ';
                        const nextPath = [...path, {
                            feature: feature.name || '',
                            value: value.name || ''
                        }];

                        const children = value.children || [];

                        if (children.length) {
                            html += this._variableTreeHTML(children, productId, nextPath);
                            return;
                        }

                        const price = Number(value.special_price || value.original_price || 0);

                        const pathText = nextPath.map(item => {
                            return `${item.feature}: ${item.value}`;
                        }).join(' / ');

                        const pathHTML = nextPath.map(item => {
                            if (item.feature === 'رنگ') {
                                return `
                                    <span class="inline-flex items-center gap-2">
                                        <span>${this._escapeHTML(item.feature)}:</span>
                                        <span
                                            class="inline-block w-4 h-4 rounded-full border border-gray-300"
                                            style="background-color: ${this._escapeHTML(item.value)}"
                                            title="${this._escapeHTML(item.value)}"
                                        ></span>
                                    </span>
                                `;
                            }

                            return `${this._escapeHTML(item.feature)}: ${this._escapeHTML(item.value)}`;
                        }).join(' / ');
                        const selected = selectedItems.some(item =>
                            String(item.product_id) === String(productId) &&
                            String(item.product_feature_value_id) === String(value.id)
                        );

                        html += `
                            <div class="multi-select-variant-option${selected ? ' is-selected' : ''}"
                                data-product-id="${this._escapeHTML(productId)}"
                                data-value-id="${this._escapeHTML(value.id)}"
                                data-path="${this._escapeHTML(JSON.stringify(nextPath))}"
                                data-price="${price}"
                                data-search="${this._escapeHTML(pathText)}">
                                <span class="multi-select-variant-main">
                                    <input type="checkbox" class="multi-select-variant-checkbox" ${selected ? 'checked' : ''} tabindex="-1">
                                    <span class="multi-select-variant-path">${pathHTML}</span>
                                </span>
                                <span class="multi-select-variant-price">${price.toLocaleString('en-US')} تومان</span>
                            </div>
                        `;
                    });
                });

                return html;
            }

            _template() {
                let optionsHTML = '';
                let groupedData = {};
                this.data.forEach(item => {
                    let g = item.group || '';
                    if (!groupedData[g]) groupedData[g] = [];
                    groupedData[g].push(item);
                });
                for (const [groupName, items] of Object.entries(groupedData)) {
                    if (groupName) {
                        let enabledItems = items.filter(i => !i.disabled);
                        let allGroupSelected = enabledItems.length > 0 && enabledItems.every(i => i.selected);
                        optionsHTML += `
                            <div class="multi-select-group${allGroupSelected ? ' multi-select-selected' : ''}" data-group="${this._escapeHTML(groupName)}" role="option" tabindex="-1">
                                <span class="multi-select-option-radio"></span>
                                <span class="multi-select-option-text">${this._escapeHTML(groupName)}</span>
                            </div>
                        `;
                    }
                    items.forEach(item => {
                        const isSelected = item.selected;
                        const isDisabled = item.disabled;
                        optionsHTML += `
                            <div class="multi-select-option${isSelected ? ' multi-select-selected' : ''}" data-value="${this._escapeHTML(item.value)}" data-group="${this._escapeHTML(groupName)}" role="option" aria-selected="${isSelected}" tabindex="-1" ${isDisabled ? 'style="opacity: 0.5; pointer-events: none;"' : ''}>
                                <span class="multi-select-option-radio"></span>
                                <span class="multi-select-option-text">${item.html ? item.html : this._escapeHTML(item.text)}</span>
                            </div>
                        `;

                        const productId = String(item.value);
                        const variableProduct = variableProducts[productId];

                        if (variableProduct) {
                            const parentOption = optionsHTML.lastIndexOf('<div class="multi-select-option');
                            const parentEnd = optionsHTML.indexOf('>', parentOption);
                            if (parentOption !== -1 && parentEnd !== -1) {
                                optionsHTML = optionsHTML.slice(0, parentOption) +
                                    optionsHTML.slice(parentOption, parentEnd).replace('multi-select-option', 'multi-select-option is-variable-parent') +
                                    optionsHTML.slice(parentEnd);
                            }

                            optionsHTML += this._variableTreeHTML(
                                variableProduct.features || [],
                                productId
                            );
                        }
                    });
                }
                let selectAllHTML = '';
                if (this.options.selectAll) {
                    let enabledData = this.data.filter(d => !d.disabled && !variableProducts[String(d.value)]);
                    let allSelected = enabledData.length > 0 && enabledData.every(d => d.selected);
                    selectAllHTML = `<div class="multi-select-all${allSelected ? ' multi-select-selected' : ''}" role="option" tabindex="-1">
                        <span class="multi-select-option-radio"></span>
                        <span class="multi-select-option-text">انتخاب همه</span>
                    </div>`;
                }
                let template = `
                    <div class="multi-select ${this.name}"${this.selectElement.id ? ' id="ms-' + this._escapeHTML(this.selectElement.id) + '"' : ''} style="${this.width ? 'width:' + this.width + ';' : ''}${this.height ? 'height:' + this.height + ';' : ''}" role="combobox" aria-haspopup="listbox" aria-expanded="false" data-theme="${this.options.theme}">
                        <div class="multi-select-header" style="${this.width ? 'width:' + this.width + ';' : ''}${this.height ? 'height:' + this.height + ';' : ''}" tabindex="0">
                            <span class="multi-select-header-max">${this.options.max ? this.selectedValues.length + '/' + this.options.max : ''}</span>
                            <span class="multi-select-header-placeholder">${this._escapeHTML(this.options.placeholder)}</span>
                        </div>
                        <div class="multi-select-options" style="${this.options.dropdownWidth ? 'width:' + this.options.dropdownWidth + ';' : ''}${this.options.dropdownHeight ? 'height:' + this.options.dropdownHeight + ';' : ''}" role="listbox">
                            ${this.options.search ? '<input type="text" class="multi-select-search" placeholder="جست و جو" role="searchbox">' : ''}
                            ${selectAllHTML}
                            ${optionsHTML}
                            <div class="multi-select-no-result" style="display:none;">نتیجه‌ای یافت نشد</div>
                        </div>
                    </div>
                `;
                let element = document.createElement('div');
                element.innerHTML = template;
                return element.firstElementChild;
            }

            _eventHandlers() {
                let headerElement = this.element.querySelector('.multi-select-header');
                const toggleDropdown = (forceClose = false) => {
                    if (this.element.classList.contains('disabled')) return;
                    if (forceClose || headerElement.classList.contains('multi-select-header-active')) {
                        headerElement.classList.remove('multi-select-header-active');
                        this.element.setAttribute('aria-expanded', 'false');
                    } else {
                        headerElement.classList.add('multi-select-header-active');
                        this.element.setAttribute('aria-expanded', 'true');
                        if (this.options.search) {
                            const searchInput = this.element.querySelector('.multi-select-search');
                            if (searchInput) {
                                searchInput.value = '';
                                searchInput.dispatchEvent(new Event('input'));
                                setTimeout(() => searchInput.focus(), 50);
                            }
                        }
                    }
                };
                this.element.querySelectorAll('.multi-select-option').forEach(option => {
                    option.onclick = (e) => {
                        e.stopPropagation();
                        if (this.element.classList.contains('disabled')) return;
                        let dataItem = this.data.find(d => String(d.value) === String(option.dataset
                            .value));
                        if (!dataItem || dataItem.disabled) return;
                        const productId = String(option.dataset.value);
                        if (variableProducts[productId]) return;
                        let selected = true;
                        if (!option.classList.contains('multi-select-selected')) {
                            if (this.options.max && this.selectedValues.length >= this.options.max) {
                                if (!this._isBatching) this.options.onMaxReached(this.options.max);
                                return;
                            }
                            option.classList.add('multi-select-selected');
                            option.setAttribute('aria-selected', 'true');
                            dataItem.selected = true;
                            console.log('Selected product:', this.data.filter(item => item.selected));
                        } else {
                            option.classList.remove('multi-select-selected');
                            option.setAttribute('aria-selected', 'false');
                            dataItem.selected = false;
                            selected = false;
                        }
                        if (!this._isBatching) {
                            this._updateSelected();
                            this._syncOriginalSelect();
                            if (this.options.closeListOnItemSelect) {
                                if (this.options.search) {
                                    this.element.querySelector('.multi-select-search').value = '';
                                    this.element.querySelectorAll(
                                        '.multi-select-option, .multi-select-group, .multi-select-variant-option').forEach(opt => opt.classList.remove('multi-select-hidden'));
                                }
                                toggleDropdown(true);
                            }
                        }
                        this.options.onChange(option.dataset.value, option.querySelector(
                            '.multi-select-option-text').innerHTML, option);
                        if (selected) {
                            this.options.onSelect(option.dataset.value, option.querySelector(
                                '.multi-select-option-text').innerHTML, option);
                        } else {
                            this.options.onUnselect(option.dataset.value, option.querySelector(
                                '.multi-select-option-text').innerHTML, option);
                        }
                    };
                });

                this.element.querySelectorAll('.multi-select-variant-option').forEach(variantOption => {
                    variantOption.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const productId = String(variantOption.dataset.productId);
                        const valueId = String(variantOption.dataset.valueId);
                        const existingIndex = selectedItems.findIndex(item =>
                            String(item.product_id) === productId &&
                            String(item.product_feature_value_id) === valueId
                        );

                        if (existingIndex !== -1) {
                            selectedItems.splice(existingIndex, 1);
                        } else {
                            const path = JSON.parse(variantOption.dataset.path || '[]');
                            selectedItems.push({
                                product_id: productId,
                                product_feature_value_id: valueId,
                                title: variableProducts[productId].title,
                                attributes: path,
                                price: Number(variantOption.dataset.price || 0),
                                weight: Number(
                                    findVariantWeight(variableProducts[productId].features, valueId) ??
                                    variableProducts[productId].weight ?? 0
                                ) || 0
                            });
                        }

                        const isSelected = existingIndex === -1;
                        variantOption.classList.toggle('is-selected', isSelected);
                        const checkbox = variantOption.querySelector('.multi-select-variant-checkbox');
                        if (checkbox) checkbox.checked = isSelected;
                        renderSelectedItems();
                        this._updateSelectAll();
                    });
                });

                this.element.querySelectorAll('.multi-select-group').forEach(groupEl => {
                    groupEl.onclick = (e) => {
                        e.stopPropagation();
                        if (this.element.classList.contains('disabled')) return;
                        let groupName = groupEl.dataset.group;
                        let isSelected = groupEl.classList.contains('multi-select-selected');
                        let hitMax = false;
                        this._isBatching = true;
                        this.element.querySelectorAll('.multi-select-option').forEach(option => {
                            if (option.dataset.group === groupName && !option.classList.contains(
                                    'multi-select-hidden')) {
                                let dataItem = this.data.find(d => String(d.value) === String(option
                                    .dataset.value));
                                if (dataItem && !dataItem.disabled && !variableProducts[String(dataItem.value)] && ((!isSelected && !dataItem
                                        .selected) || (isSelected && dataItem.selected))) {
                                    if (this.options.max && this.selectedValues.length >= this
                                        .options.max && !isSelected) {
                                        hitMax = true;
                                        return;
                                    }
                                    option.click();
                                }
                            }
                        });
                        this._isBatching = false;
                        this._updateSelected();
                        this._syncOriginalSelect();
                        if (this.options.closeListOnItemSelect) {
                            toggleDropdown(true);
                        }
                        if (hitMax) this.options.onMaxReached(this.options.max);
                    };
                });
                headerElement.onclick = () => toggleDropdown();

                if (this.options.search) {
                    let search = this.element.querySelector('.multi-select-search');
                    let noResultEl = this.element.querySelector('.multi-select-no-result');

                    search.oninput = () => {
                        const searchValue = this._normalizeText(search.value);
                        let visibleCount = 0;

                        this.element.querySelectorAll('.multi-select-variant-option').forEach(option => {
                            const text = this._normalizeText(option.dataset.search || option.textContent);
                            if (!searchValue || text.includes(searchValue)) {
                                option.classList.remove('multi-select-hidden');
                                if (searchValue) visibleCount++;
                            } else {
                                option.classList.add('multi-select-hidden');
                            }
                        });

                        this.element.querySelectorAll('.multi-select-option').forEach(option => {
                            const textEl = option.querySelector('.multi-select-option-text');
                            const optionText = this._normalizeText(textEl ? textEl.textContent : '');
                            const productId = String(option.dataset.value);
                            const matchingTreeNode = Array.from(
                                this.element.querySelectorAll(`.multi-select-variant-option[data-product-id="${CSS.escape(productId)}"]`)
                            ).some(node => !node.classList.contains('multi-select-hidden'));

                            if (!searchValue || optionText.includes(searchValue) || matchingTreeNode) {
                                option.classList.remove('multi-select-hidden');
                                visibleCount++;
                            } else {
                                option.classList.add('multi-select-hidden');
                            }

                            if (searchValue && optionText.includes(searchValue)) {
                                this.element.querySelectorAll(`.multi-select-variant-option[data-product-id="${CSS.escape(productId)}"]`)
                                    .forEach(node => node.classList.remove('multi-select-hidden'));
                            }
                        });

                        this.element.querySelectorAll('.multi-select-group').forEach(group => {
                            const groupName = group.dataset.group || '';
                            const groupText = this._normalizeText(group.querySelector(
                                '.multi-select-option-text')?.textContent || '');
                            const groupMatches = searchValue && groupText.includes(searchValue);

                            const hasVisibleChildren = Array.from(this.element.querySelectorAll(
                                    `.multi-select-option[data-group="${CSS.escape(groupName)}"]`))
                                .some(opt => !opt.classList.contains('multi-select-hidden'));

                            if (!searchValue) {
                                group.classList.remove('multi-select-hidden');
                            } else if (groupMatches) {
                                group.classList.remove('multi-select-hidden');
                                this.element.querySelectorAll(
                                        `.multi-select-option[data-group="${CSS.escape(groupName)}"]`)
                                    .forEach(opt => {
                                        if (opt.classList.contains('multi-select-hidden')) {
                                            opt.classList.remove('multi-select-hidden');
                                            visibleCount++;
                                        }
                                    });
                            } else if (hasVisibleChildren) {
                                group.classList.remove('multi-select-hidden');
                            } else {
                                group.classList.add('multi-select-hidden');
                            }
                        });

                        const selectAllBtn = this.element.querySelector('.multi-select-all');
                        if (selectAllBtn) {
                            if (searchValue) {
                                selectAllBtn.classList.add('multi-select-hidden');
                            } else {
                                selectAllBtn.classList.remove('multi-select-hidden');
                            }
                        }

                        if (noResultEl) {
                            noResultEl.style.display = (searchValue && visibleCount === 0) ?
                                'block' : 'none';
                        }
                    };

                    search.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape') {
                            search.value = '';
                            search.dispatchEvent(new Event('input'));
                            e.stopPropagation();
                        }
                    });
                }

                if (this.options.selectAll) {
                    let selectAllButton = this.element.querySelector('.multi-select-all');

                    selectAllButton.onclick = (e) => {
                        e.stopPropagation();

                        if (this.element.classList.contains('disabled')) return;

                        const isSelected = selectAllButton.classList.contains('multi-select-selected');

                        this._isBatching = true;

                        this.element.querySelectorAll('.multi-select-option').forEach(option => {

                            if (
                                option.classList.contains('multi-select-hidden') ||
                                option.classList.contains('multi-select-filter-hidden')
                            ) return;

                            const productId = String(option.dataset.value);

                            const dataItem = this.data.find(
                                d => String(d.value) === productId
                            );

                            if (
                                !dataItem ||
                                dataItem.disabled ||
                                variableProducts[productId]
                            ) return;

                            if (!isSelected && !dataItem.selected) {
                                option.click();
                            } else if (isSelected && dataItem.selected) {
                                option.click();
                            }
                        });

                        this.element.querySelectorAll('.multi-select-variant-option').forEach(option => {

                            if (
                                option.classList.contains('multi-select-hidden') ||
                                option.classList.contains('multi-select-filter-hidden')
                            ) return;

                            const variantSelected = option.classList.contains('is-selected');

                            if (!isSelected && !variantSelected) {
                                option.click();
                            } else if (isSelected && variantSelected) {
                                option.click();
                            }
                        });

                        this._isBatching = false;

                        this._updateSelected();
                        this._syncOriginalSelect();

                        if (this.options.closeListOnItemSelect) {
                            toggleDropdown(true);
                        }
                    };

                }
                if (this.selectElement.id) {
                    if (this.labelClickHandler) {
                        document.querySelectorAll(`label[for="${CSS.escape(this.selectElement.id)}"]`).forEach(
                            label => {
                                label.removeEventListener('click', this.labelClickHandler);
                            });
                    }
                    this.labelClickHandler = (e) => {
                        e.preventDefault();
                        toggleDropdown();
                        headerElement.focus();
                    };
                    document.querySelectorAll(`label[for="${CSS.escape(this.selectElement.id)}"]`).forEach(label => {
                        label.addEventListener('click', this.labelClickHandler);
                    });
                }
                this.element.addEventListener('focusout', (e) => {
                    if (!this.element.contains(e.relatedTarget)) {
                        if (headerElement.classList.contains('multi-select-header-active')) {
                            headerElement.classList.remove('multi-select-header-active');
                            this.element.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
                document.addEventListener('click', this.outsideClickHandler);
                headerElement.addEventListener('keydown', (e) => {
                    if (['Enter', ' ', 'ArrowDown', 'ArrowUp'].includes(e.key)) {
                        e.preventDefault();
                        toggleDropdown();
                        const firstElement = this.element.querySelector('[role="searchbox"]') || this.element
                            .querySelector('[role="option"]');
                        if (firstElement) firstElement.focus();
                    }
                });
                this.element.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        toggleDropdown(true);
                        headerElement.focus();
                    }
                });
                const optionsContainer = this.element.querySelector('.multi-select-options');
                optionsContainer.addEventListener('keydown', (e) => {
                    const currentFocused = document.activeElement;
                    if (currentFocused.closest('.multi-select-options')) {
                        if (['ArrowDown', 'ArrowUp'].includes(e.key)) {
                            e.preventDefault();
                            const direction = e.key === 'ArrowDown' ? 'nextElementSibling' :
                                'previousElementSibling';
                            let nextElement = currentFocused[direction];

                            while (nextElement && (nextElement.classList.contains('multi-select-hidden') ||
                                    nextElement.style.pointerEvents === 'none' || !nextElement
                                    .matches('[role="option"],[role="searchbox"]'))) {
                                nextElement = nextElement[direction];
                            }
                            if (nextElement) nextElement.focus();
                        } else if (e.key === 'Enter') {
                            if (currentFocused.matches('[role="searchbox"]')) {
                                e.preventDefault();
                            } else if (currentFocused.matches('[role="option"]')) {
                                e.preventDefault();
                                currentFocused.click();
                            }
                        } else if (e.key === ' ' && currentFocused.matches('[role="option"]')) {
                            e.preventDefault();
                            currentFocused.click();
                        }
                    }
                });
            }

            _updateHeader() {
                this.element.querySelectorAll('.multi-select-header-option, .multi-select-header-placeholder').forEach(
                    el => el.remove());

                const headerEl = this.element.querySelector('.multi-select-header');

                if (this.selectedValues.length > 0) {
                    if (this.options.listAll) {
                        this.selectedItems.forEach(item => {
                            const el = document.createElement('span');
                            el.className = 'multi-select-header-option';
                            el.dataset.value = item.value;

                            const textSpan = document.createElement('span');
                            textSpan.innerHTML = item.html ? item.html : this._escapeHTML(item.text);

                            const removeBtn = document.createElement('button');
                            removeBtn.type = 'button';
                            removeBtn.className = 'multi-select-header-remove';
                            removeBtn.innerHTML = '&times;';
                            removeBtn.title = 'حذف';
                            removeBtn.dataset.value = item.value;

                            removeBtn.addEventListener('click', (e) => {
                                e.stopPropagation();
                                e.preventDefault();
                                this.unselect(item.value);
                            });

                            el.appendChild(textSpan);
                            el.appendChild(removeBtn);
                            headerEl.appendChild(el);
                        });
                    } else {
                        headerEl.insertAdjacentHTML('afterbegin',
                            `<span class="multi-select-header-option">${this.selectedValues.length} selected</span>`
                        );
                    }
                } else {
                    headerEl.insertAdjacentHTML('beforeend',
                        `<span class="multi-select-header-placeholder">${this._escapeHTML(this.options.placeholder)}</span>`
                    );
                }
                if (this.options.max) {
                    this.element.querySelector('.multi-select-header-max').innerHTML = this.selectedValues.length +
                        '/' + this.options.max;
                }
            }

            _updateSelectAll() {
                if (!this.options.selectAll) return;

                const selectAllBtn = this.element.querySelector('.multi-select-all');

                if (!selectAllBtn) return;

                const staticOptions = Array.from(
                    this.element.querySelectorAll('.multi-select-option')
                ).filter(option => {
                    const productId = String(option.dataset.value);

                    return (
                        !variableProducts[productId] &&
                        !option.classList.contains('multi-select-hidden') &&
                        !option.classList.contains('multi-select-filter-hidden')
                    );
                });

                const staticSelected = staticOptions.every(option => {
                    const dataItem = this.data.find(
                        d => String(d.value) === String(option.dataset.value)
                    );

                    return dataItem && dataItem.selected;
                });

                const variantOptions = Array.from(
                    this.element.querySelectorAll('.multi-select-variant-option')
                ).filter(option => (
                    !option.classList.contains('multi-select-hidden') &&
                    !option.classList.contains('multi-select-filter-hidden')
                ));

                const variantsSelected = variantOptions.every(option =>
                    option.classList.contains('is-selected')
                );

                const hasOptions = staticOptions.length > 0 || variantOptions.length > 0;

                const allSelected = hasOptions && staticSelected && variantsSelected;

                selectAllBtn.classList.toggle('multi-select-selected', allSelected);
            }

            _updateGroups() {
                this.element.querySelectorAll('.multi-select-group').forEach(groupEl => {
                    const groupName = groupEl.dataset.group;
                    const enabledItems = this.data.filter(d => d.group === groupName && !d.disabled && !variableProducts[String(d.value)]);
                    if (enabledItems.length > 0 && enabledItems.every(d => d.selected)) {
                        groupEl.classList.add('multi-select-selected');
                    } else {
                        groupEl.classList.remove('multi-select-selected');
                    }
                });
            }

            _updateSelected() {
                this._updateHeader();
                this._updateSelectAll();
                this._updateGroups();
                this._validate();
            }

            _validate() {
                let isValid = true;
                if (this.options.required) isValid = this.selectedValues.length > 0;
                if (this.options.min && this.selectedValues.length < this.options.min) isValid = false;
                if (!isValid) {
                    this.element.classList.add('multi-select-invalid');
                    if (this.selectElement && this.options.required) this.selectElement.setCustomValidity(
                        'Please fill out this field.');
                } else {
                    this.element.classList.remove('multi-select-invalid');
                    if (this.selectElement) this.selectElement.setCustomValidity('');
                }
            }

            _buildOriginalSelect() {
                if (!this.selectElement) return;
                this.selectElement.innerHTML = '';
                let groupedData = {};
                this.data.forEach(item => {
                    let g = item.group || '';
                    if (!groupedData[g]) groupedData[g] = [];
                    groupedData[g].push(item);
                });
                for (const [groupName, items] of Object.entries(groupedData)) {
                    let parent = this.selectElement;
                    if (groupName) {
                        let optgroup = document.createElement('optgroup');
                        optgroup.label = groupName;
                        this.selectElement.appendChild(optgroup);
                        parent = optgroup;
                    }
                    items.forEach(item => {
                        let opt = document.createElement('option');
                        opt.value = item.value;
                        opt.textContent = item.text !== undefined && item.text !== null ? item.text : (item
                            .html ? item.html.replace(/<[^>]*>?/gm, '') : '');
                        opt.selected = item.selected;
                        opt.disabled = item.disabled || false;
                        if (item.html) opt.setAttribute('data-html', item.html);
                        parent.appendChild(opt);
                    });
                }
            }

            _syncOriginalSelect() {
                if (!this.selectElement) return;
                let changed = false;
                for (let option of this.selectElement.options) {
                    let dataItem = this.data.find(d => String(d.value) === String(option.value));
                    if (dataItem && option.selected !== dataItem.selected) {
                        option.selected = dataItem.selected;
                        changed = true;
                    }
                }
                if (changed) {
                    this.selectElement.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                }
            }

            _outsideClick(event) {
                if (!this.selectElement.isConnected) {
                    document.removeEventListener('click', this.outsideClickHandler);
                    return;
                }
                const labelSelector = this.selectElement.id ? `label[for="${CSS.escape(this.selectElement.id)}"]` :
                    null;
                const clickedOnLabel = labelSelector ? event.target.closest(labelSelector) : false;
                if (!this.element.contains(event.target) && !clickedOnLabel) {
                    let headerElement = this.element.querySelector('.multi-select-header');
                    if (headerElement.classList.contains('multi-select-header-active')) {
                        headerElement.classList.remove('multi-select-header-active');
                        this.element.setAttribute('aria-expanded', 'false');
                    }
                }
            }

            select(value) {
                const option = Array.from(this.element.querySelectorAll('.multi-select-option')).find(el => String(el
                    .dataset.value) === String(value));
                if (option && !option.classList.contains('multi-select-selected')) option.click();
            }

            unselect(value) {
                const option = Array.from(this.element.querySelectorAll('.multi-select-option')).find(el => String(el
                    .dataset.value) === String(value));
                if (option && option.classList.contains('multi-select-selected')) option.click();
            }

            setValues(values) {
                const valArray = Array.isArray(values) ? values : [values];
                const stringValues = valArray.map(String);
                let changed = false;
                this.data.forEach(item => {
                    const isSelected = stringValues.includes(String(item.value));
                    if (item.selected !== isSelected && !item.disabled) {
                        item.selected = isSelected;
                        changed = true;
                    }
                });
                if (changed) {
                    this.refresh();
                    this.selectElement.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                }
            }

            disable() {
                this.options.disabled = true;
                this.element.classList.add('disabled');
                this.element.querySelector('.multi-select-header').removeAttribute('tabindex');
                const searchInput = this.element.querySelector('.multi-select-search');
                if (searchInput) searchInput.disabled = true;
                if (this.selectElement) this.selectElement.disabled = true;
                let headerElement = this.element.querySelector('.multi-select-header');
                if (headerElement && headerElement.classList.contains('multi-select-header-active')) {
                    headerElement.classList.remove('multi-select-header-active');
                    this.element.setAttribute('aria-expanded', 'false');
                }
            }

            enable() {
                this.options.disabled = false;
                this.element.classList.remove('disabled');
                this.element.querySelector('.multi-select-header').setAttribute('tabindex', '0');
                const searchInput = this.element.querySelector('.multi-select-search');
                if (searchInput) searchInput.disabled = false;
                if (this.selectElement) this.selectElement.disabled = false;
            }

            destroy() {
                this.element.insertAdjacentElement('beforebegin', this.selectElement);
                this.element.remove();
                if (this.originalStyle) {
                    this.selectElement.setAttribute('style', this.originalStyle);
                } else {
                    this.selectElement.removeAttribute('style');
                }
                if (this.originalTabIndex !== null) {
                    this.selectElement.setAttribute('tabindex', this.originalTabIndex);
                } else {
                    this.selectElement.removeAttribute('tabindex');
                }
                if (this.selectElement.form && this.formResetHandler) {
                    this.selectElement.form.removeEventListener('reset', this.formResetHandler);
                }
                if (this.selectElement.id && this.labelClickHandler) {
                    document.querySelectorAll(`label[for="${CSS.escape(this.selectElement.id)}"]`).forEach(label => {
                        label.removeEventListener('click', this.labelClickHandler);
                    });
                }
                document.removeEventListener('click', this.outsideClickHandler);
                delete this.selectElement._multiSelect;
            }

            refresh() {
                this.element.insertAdjacentElement('beforebegin', this.selectElement);
                const newElement = this._template();
                this.element.replaceWith(newElement);
                this.element = newElement;
                this.element.appendChild(this.selectElement);
                this._buildOriginalSelect();
                this._updateSelected();
                this._eventHandlers();
            }

            addItem(item) {
                this.options.data.push(item);
                this.originalData.push(JSON.parse(JSON.stringify(item)));
                this.refresh();
            }

            addItems(items) {
                this.options.data.push(...items);
                this.originalData.push(...JSON.parse(JSON.stringify(items)));
                this.refresh();
            }

            async fetch(url, options = {}) {
                try {
                    const response = await window.fetch(url, options);
                    if (!response.ok) throw new Error('Network response was not ok');
                    const data = await response.json();
                    this.addItems(data);
                    if (this.options.onload) {
                        this.options.onload(data, this.options);
                    }
                } catch (error) {
                    console.error('MultiSelect Fetch Error:', error);
                }
            }

            removeItem(value) {
                this.options.data = this.options.data.filter(item => String(item.value) !== String(value));
                this.originalData = this.originalData.filter(item => String(item.value) !== String(value));
                this.refresh();
            }

            clear() {
                this.options.data = [];
                this.refresh();
                this.selectElement.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
            }

            deselectAll() {
                let changed = false;
                this.data.forEach(item => {
                    if (item.selected && !item.disabled) {
                        item.selected = false;
                        changed = true;
                    }
                });
                if (changed) {
                    this.refresh();
                    this.selectElement.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                }
            }

            reset() {
                this.data = JSON.parse(JSON.stringify(this.originalData));
                this.refresh();
                this.selectElement.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
            }

            selectAll() {
                let changed = false;
                this.data.forEach(item => {
                    if (!item.selected && !item.disabled && !variableProducts[String(item.value)]) {
                        item.selected = true;
                        changed = true;
                    }
                });
                if (changed) {
                    this.refresh();
                    this.selectElement.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                }
            }

            get selectedValues() {
                return this.data.filter(d => d.selected).map(d => d.value);
            }
            get selectedItems() {
                return this.data.filter(d => d.selected);
            }
            get data() {
                return this.options.data;
            }
            set data(value) {
                this.options.data = value;
            }

            set selectElement(value) {
                this.options.selectElement = value;
            }
            get selectElement() {
                return this.options.selectElement;
            }

            set element(value) {
                this.options.element = value;
            }
            get element() {
                return this.options.element;
            }

            set placeholder(value) {
                this.options.placeholder = value;
            }
            get placeholder() {
                return this.options.placeholder;
            }

            set name(value) {
                this.options.name = value;
            }
            get name() {
                return this.options.name;
            }

            set width(value) {
                this.options.width = value;
            }
            get width() {
                return this.options.width;
            }

            set height(value) {
                this.options.height = value;
            }
            get height() {
                return this.options.height;
            }
        }

        /* =========================================================
           راه‌اندازی MultiSelect برای محصولات
           ========================================================= */
        const booksData = {
            @foreach ($products as $product)
                '{{ $product->id }}': {
                    title: @json($product->title),
                    price: @json((float) ($product->primary_price ?? 0)),
                    weight: @json((float) ($product->weight ?? 0))
                },
            @endforeach
        };

        const productsFilterData = {
            @foreach ($products as $product)
                '{{ $product->id }}': {
                    categories: @json($product->categories->pluck('id')->map(fn($id) => (string) $id)->values()),
                    brand_id: @json((string) ($product->brand_id ?? ''))
                },
            @endforeach
        };

        const categoriesData = @json($categories);

        const selectedCountSpan = document.getElementById('selectedCount');
        const selectedItemsList = document.getElementById('selectedItemsList');
        const totalPriceSpan = document.getElementById('totalPrice');

        const initialPackWeight = Number(@json($pack->weight ?? 0));
        const initialSelectedProductIds = @json($selectedProductIds ?? []);
        const initialSelectedProductQuantities = @json($selectedProductQuantities ?? []);

        function updateSummary() {
            renderSelectedItems();
        }

        const booksMultiSelectEl = document.querySelector('#booksMultiSelect');
        let booksMultiSelect;

        if (booksMultiSelectEl) {
            booksMultiSelect = new MultiSelect(booksMultiSelectEl, {
                placeholder: 'جستجو و انتخاب محصولات...',
                search: true,
                selectAll: true,
                listAll: true,
                closeListOnItemSelect: false,
                onChange: function() {
                    updateSummary(booksMultiSelect.selectedValues);
                },
                onSelect: function() {
                    updateSummary(booksMultiSelect.selectedValues);
                },
                onUnselect: function() {
                    updateSummary(booksMultiSelect.selectedValues);
                }
            });
            initialSelectedProductIds.forEach(productId => {
                booksMultiSelect.select(productId);
            });

            Object.entries(initialSelectedProductQuantities).forEach(([productId, quantity]) => {
                itemQuantities[`${productId}-fixed`] = Math.max(1, Number(quantity) || 1);
            });

            initialSelectedVariants.forEach(item => {
                const productId = String(item.product_id);
                const valueId = String(item.product_feature_value_id);
                const product = variableProducts[productId];
                if (!product) return;

                const details = findVariantDetails(product.features || [], valueId);
                if (!details) return;

                const value = details.value;
                selectedItems.push({
                    product_id: productId,
                    product_feature_value_id: valueId,
                    title: product.title,
                    attributes: details.path,
                    price: Number(value.special_price || value.original_price || 0),
                    weight: Number(value.weight ?? product.weight ?? 0) || 0,
                    quantity: Number(item.quantity || 1)
                });

                const variantOption = booksMultiSelect.element.querySelector(
                    `.multi-select-variant-option[data-product-id="${CSS.escape(productId)}"][data-value-id="${CSS.escape(valueId)}"]`
                );
                if (variantOption) {
                    variantOption.classList.add('is-selected');
                    const checkbox = variantOption.querySelector('.multi-select-variant-checkbox');
                    if (checkbox) checkbox.checked = true;
                }
            });

            updateSummary(booksMultiSelect.selectedValues);
        }

        const categoryFilterList = document.getElementById('categoryFilterList');
        const categoryFilterLabel = document.getElementById('categoryFilterLabel');
        const brandFilter = document.getElementById('brandFilter');

        const selectedCategoryIds = new Set();

        function renderCategoryFilters(categories, level = 0) {

            categories.forEach(category => {

                const wrapper = document.createElement('div');

                wrapper.style.paddingRight = `${level * 18}px`;

                const label = document.createElement('label');

                label.className = 'flex items-center gap-2 py-2 text-sm pf-text-secondary cursor-pointer';

                const checkbox = document.createElement('input');

                checkbox.type = 'checkbox';
                checkbox.value = category.id;
                checkbox.className = 'category-filter-checkbox accent-[#4C6B62]';

                checkbox.addEventListener('change', function () {

                    if (this.checked) {
                        selectedCategoryIds.add(String(this.value));
                    } else {
                        selectedCategoryIds.delete(String(this.value));
                    }

                    updateCategoryFilterLabel();
                    applyProductFilters();

                });

                const title = document.createElement('span');
                title.textContent = category.title;

                label.appendChild(checkbox);
                label.appendChild(title);

                wrapper.appendChild(label);
                categoryFilterList.appendChild(wrapper);

                if (category.children && category.children.length) {
                    renderCategoryFilters(category.children, level + 1);
                }

            });

        }

        function updateCategoryFilterLabel() {

            if (selectedCategoryIds.size === 0) {
                categoryFilterLabel.textContent = 'انتخاب دسته‌بندی‌ها';
            } else {
                categoryFilterLabel.textContent =
                    `${selectedCategoryIds.size} دسته انتخاب شده`;
            }

        }

        function applyProductFilters() {

            const selectedBrandId = String(brandFilter.value || '');

            document.querySelectorAll(
                '#ms-booksMultiSelect .multi-select-option'
            ).forEach(option => {

                const productId = String(option.dataset.value);

                const product = productsFilterData[productId];

                if (!product) return;

                const categoryMatch =
                    selectedCategoryIds.size === 0 ||
                    product.categories.some(id => selectedCategoryIds.has(String(id)));

                const brandMatch =
                    selectedBrandId === '' ||
                    String(product.brand_id) === selectedBrandId;

                const visible = categoryMatch && brandMatch;

                option.classList.toggle(
                    'multi-select-filter-hidden',
                    !visible
                );

                document.querySelectorAll(
                    `.multi-select-variant-option[data-product-id="${CSS.escape(productId)}"]`
                ).forEach(variant => {

                    variant.classList.toggle(
                        'multi-select-filter-hidden',
                        !visible
                    );

                });

            });

        }

        brandFilter.addEventListener('change', applyProductFilters);

        renderCategoryFilters(categoriesData);

        document.getElementById('clearSelectionBtn')?.addEventListener('click', () => {
            selectedItems.length = 0;
            Object.keys(itemQuantities).forEach(key => delete itemQuantities[key]);

            if (booksMultiSelect) {
                booksMultiSelect.deselectAll();
            }

            renderSelectedItems();
        });

        /* =========================================================
           مدیریت آپلود تصاویر
           ========================================================= */

        // --- تصویر اصلی ---
        const mainImageDropzone = document.getElementById('mainImageDropzone');
        const mainImageInput = document.getElementById('mainImageInput');
        const mainImagePreview = document.getElementById('mainImagePreview');
        const mainImagePreviewWrapper = document.getElementById('mainImagePreviewWrapper');
        const mainImagePlaceholder = document.getElementById('mainImagePlaceholder');
        const removeMainImage = document.getElementById('removeMainImage');

        if (mainImageDropzone && mainImageInput) {
            mainImageDropzone.addEventListener('click', (e) => {
                if (e.target.closest('#removeMainImage')) return;
                mainImageInput.click();
            });

            mainImageInput.addEventListener('change', (e) => {
                handleMainImage(e.target.files[0]);
            });

            ['dragenter', 'dragover'].forEach(eventName => {
                mainImageDropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    mainImageDropzone.classList.add('pf-dropzone-active');
                });
            });

            ['dragleave', 'drop'].forEach(eventName => {
                mainImageDropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    mainImageDropzone.classList.remove('pf-dropzone-active');
                });
            });

            mainImageDropzone.addEventListener('drop', (e) => {
                const file = e.dataTransfer.files[0];
                if (file) {
                    mainImageInput.files = e.dataTransfer.files;
                    handleMainImage(file);
                }
            });

            removeMainImage.addEventListener('click', (e) => {
                e.stopPropagation();
                const removeFlag = document.getElementById('removeMainImageFlag');
                if (removeFlag) removeFlag.value = '1';
                mainImageInput.value = '';
                mainImagePreview.src = '';
                mainImagePreviewWrapper.classList.add('hidden');
                mainImagePlaceholder.classList.remove('hidden');
            });

            function handleMainImage(file) {
                if (!file) return;

                if (!file.type.match('image/(png|jpeg|jpg)')) {
                    alert('فقط فرمت‌های PNG و JPG مجاز هستند.');
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    alert('حجم تصویر نباید بیشتر از ۵ مگابایت باشد.');
                    return;
                }

                const reader = new FileReader();
                reader.onload = (ev) => {
                    mainImagePreview.src = ev.target.result;
                    mainImagePreviewWrapper.classList.remove('hidden');
                    mainImagePlaceholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        // --- گالری تصاویر ---
        const galleryInput = document.getElementById('galleryInput');
        const galleryContainer = document.getElementById('galleryContainer');
        const addGalleryBtn = document.getElementById('addGalleryBtn');

        if (galleryInput && galleryContainer && addGalleryBtn) {
            let galleryFiles = new DataTransfer();

            addGalleryBtn.addEventListener('click', () => {
                galleryInput.click();
            });

            galleryInput.addEventListener('change', (e) => {
                const newFiles = Array.from(e.target.files);

                newFiles.forEach(file => {
                    if (!file.type.match('image/(png|jpeg|jpg)')) {
                        alert('فقط فرمت‌های PNG و JPG مجاز هستند.');
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        alert('حجم هر تصویر نباید بیشتر از ۵ مگابایت باشد.');
                        return;
                    }

                    galleryFiles.items.add(file);

                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'pf-gallery-item w-16 h-16';
                        wrapper.dataset.fileName = file.name + '_' + file.size + '_' + file
                        .lastModified;
                        wrapper.innerHTML = `
                            <img src="${ev.target.result}" alt="گالری" class="w-full h-full object-cover">
                            <button type="button" class="pf-gallery-remove remove-gallery-item opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        `;

                        galleryContainer.insertBefore(wrapper, addGalleryBtn);

                        wrapper.querySelector('.remove-gallery-item').addEventListener('click', () => {
                            const uniqueId = wrapper.dataset.fileName;
                            wrapper.remove();

                            const newDT = new DataTransfer();
                            Array.from(galleryFiles.files).forEach(f => {
                                const fId = f.name + '_' + f.size + '_' + f
                                .lastModified;
                                if (fId !== uniqueId) {
                                    newDT.items.add(f);
                                }
                            });
                            galleryFiles = newDT;
                            galleryInput.files = galleryFiles.files;
                        });
                    };
                    reader.readAsDataURL(file);
                });

                galleryInput.files = galleryFiles.files;
            });
        }

        function calculatePackQuantity(state) {
            const quantity = document.getElementById('packQuantity');
            if (!quantity) return;

            const current = Math.max(0, parseInt(toLatinDigits(quantity.value), 10) || 0);
            quantity.value = state === '+'
                ? current + 1
                : Math.max(0, current - 1);

            quantity.dispatchEvent(new Event('input', { bubbles: true }));
            quantity.dispatchEvent(new Event('change', { bubbles: true }));
        }

        /* =========================================================
           ارسال فرم
           ========================================================= */
        function submitPackForm() {
            const title = document.getElementById('packTitle').value.trim();
            if (!title) {
                alert('لطفاً عنوان پک را وارد کنید.');
                document.getElementById('packTitle').focus();
                return;
            }
            const selectedBooks = booksMultiSelect ? booksMultiSelect.selectedValues : [];
            if (selectedBooks.length === 0 && selectedItems.length === 0) {
                alert('لطفاً حداقل یک محصول برای پک انتخاب کنید.');
                return;
            }

            syncRichEditors();

            ['packWeight', 'packQuantity', 'packPrice', 'packDiscount'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = toLatinDigits(el.value);
            });

            document.getElementById('packForm').submit();
        }

        document.getElementById('submitPackBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            submitPackForm();
        });

        document.getElementById('headerSubmitBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            submitPackForm();
        });

        function toLatinDigits(str) {
            return String(str ?? '')
                .replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
                .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d))
                .replace(/[٫]/g, '.')
                .replace(/[٬،,]/g, '');
        }

        function syncRichEditors() {
            try {
                if (window.CKEDITOR && CKEDITOR.instances) {
                    Object.values(CKEDITOR.instances).forEach(i => i.updateElement());
                }
                if (window.tinymce) tinymce.triggerSave();
                if (window.editor && typeof window.editor.getData === 'function') {
                    const ta = document.getElementById('editor');
                    if (ta) ta.value = window.editor.getData();
                }
            } catch (err) {
                console.error('sync editor failed', err);
            }
        }

        function findVariantWeight(features, valueId) {

            for (const feature of features || []) {

                for (const value of feature.values || []) {

                    if (String(value.id) === String(valueId)) {
                        return value.weight;
                    }

                    const result = findVariantWeight(value.children, valueId);

                    if (result !== undefined) {
                        return result;
                    }
                }
            }

            return undefined;
        }
    </script>
    <script>
        // بستن فقط منوی فیلتر دسته‌بندی با کلیک بیرون از آن
        document.addEventListener('pointerdown', function (event) {
            const categoryDetails = document.getElementById('categoryFilterDetails');

            if (categoryDetails && categoryDetails.open && !categoryDetails.contains(event.target)) {
                categoryDetails.open = false;
            }
        }, true);
    </script>
    <script src="{{ asset('js/product.js') }}"></script>
    @php $savedPrice = old('price', $pack->primary_price); @endphp
    <script>
        // اول قیمت ذخیره‌شده پک؛ بعد از تغییر محصولات، جمع قیمت محصولات
        window.addEventListener('load', () => {
            const priceInput = document.getElementById('packPrice');
            const totalEl = document.getElementById('totalPrice');
            const readTotal = () => Number(toLatinDigits(totalEl.textContent).replace(/[^\d.]/g, '')) || 0;

            let lastTotal = readTotal();
            priceInput.value = @json($savedPrice);

            new MutationObserver(() => {
                const total = readTotal();
                if (total === lastTotal) return;
                lastTotal = total;
                priceInput.value = total;
            }).observe(totalEl, { childList: true, characterData: true, subtree: true });
        });
    </script>

@endsection