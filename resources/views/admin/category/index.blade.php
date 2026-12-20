@extends('admin.app.dashboard')
@section('title', 'شهرپشم | لیست دسته‌بندی‌ها')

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

        /* ===== استایل‌های کمکی پالت ===== */
        .pf-card {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border);
            border-radius: 16px;
            box-shadow: var(--ecommerce-shadow-sm);
        }

        .pf-surface-gradient {
            background: linear-gradient(135deg, var(--ecommerce-primary-soft) 0%, var(--ecommerce-surface) 100%);
        }

        .pf-header-gradient {
            background: linear-gradient(270deg, var(--ecommerce-primary-soft) 0%, var(--ecommerce-surface) 50%, var(--ecommerce-surface) 100%);
        }

        .pf-modal-gradient {
            background: linear-gradient(270deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        }

        .pf-modal-gradient-accent {
            background: linear-gradient(270deg, var(--ecommerce-primary-dark) 0%, var(--ecommerce-primary) 50%, var(--ecommerce-sage) 100%);
        }

        .pf-icon-box {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box svg {
            fill: var(--ecommerce-primary);
        }

        .pf-icon-box-success {
            background: var(--ecommerce-success-bg);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-success svg {
            fill: var(--ecommerce-success);
        }

        .pf-icon-box-danger {
            background: var(--ecommerce-danger-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-danger svg {
            fill: var(--ecommerce-danger);
        }

        .pf-icon-box-accent {
            background: var(--ecommerce-accent-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-accent svg {
            fill: var(--ecommerce-accent);
        }

        .pf-icon-box-lavender {
            background: rgba(180, 160, 212, 0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-lavender svg {
            fill: var(--ecommerce-lavender);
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

        .pf-text-success {
            color: var(--ecommerce-success);
        }

        .pf-btn-primary {
            background: var(--ecommerce-primary);
            color: #fff;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
            padding: 8px 16px;
            transition: background .2s, transform .2s;
            box-shadow: var(--ecommerce-shadow-sm);
            cursor: pointer;
        }

        .pf-btn-primary:hover {
            background: var(--ecommerce-primary-dark);
        }

        .pf-btn-danger {
            background: var(--ecommerce-danger);
            color: #fff;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
            padding: 8px 16px;
            transition: background .2s;
            cursor: pointer;
        }

        .pf-btn-danger:hover {
            background: var(--ecommerce-error);
        }

        .pf-btn-danger:disabled {
            background: var(--ecommerce-border-input);
            color: var(--ecommerce-text-muted);
            cursor: not-allowed;
        }

        .pf-btn-ghost {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-input);
            color: var(--ecommerce-text-secondary);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
            padding: 8px 16px;
            transition: background .2s, border-color .2s;
            cursor: pointer;
        }

        .pf-btn-ghost:hover {
            background: var(--ecommerce-bg);
            border-color: var(--ecommerce-sage);
        }

        .pf-input {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 10px;
            background: var(--ecommerce-bg);
            font-size: 13px;
            color: var(--ecommerce-text-secondary);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .pf-input:focus {
            border-color: var(--ecommerce-sage);
            background: var(--ecommerce-surface);
            box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
        }

        .pf-input::placeholder {
            color: var(--ecommerce-text-placeholder);
        }

        .pf-checkbox {
            accent-color: var(--ecommerce-primary);
            cursor: pointer;
        }

        .pf-badge-success {
            background: var(--ecommerce-success-bg);
            color: var(--ecommerce-success);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-badge-danger {
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-badge-primary {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-dot-success {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-success);
            flex-shrink: 0;
        }

        .pf-dot-danger {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-danger);
            flex-shrink: 0;
        }

        .pf-dot-primary {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-sage);
            flex-shrink: 0;
        }

        .pf-table-head {
            background: var(--ecommerce-bg);
            border-bottom: 1px solid var(--ecommerce-border-light);
            color: var(--ecommerce-text-muted);
        }

        .pf-table-row {
            transition: background .15s;
            border-color: var(--ecommerce-border-light);
        }

        .pf-table-row:hover {
            background: var(--ecommerce-primary-soft);
        }

        .pf-thumb {
            background: var(--ecommerce-bg);
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-thumb:hover {
            border-color: var(--ecommerce-sage);
        }

        .pf-thumb-placeholder svg {
            fill: var(--ecommerce-border-dashed);
        }

        .pf-subcat-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            color: var(--ecommerce-primary);
            background: var(--ecommerce-primary-soft);
            border: none;
            cursor: pointer;
            transition: background .2s;
        }

        .pf-subcat-btn:hover {
            background: var(--ecommerce-primary-muted);
        }

        .pf-subcat-btn svg {
            fill: currentColor;
        }

        .pf-subcat-list {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-lg);
            position: absolute;
            width: 14rem;
            top: 100%;
            margin-top: 4px;
            right: 0;
            max-height: 0;
            overflow: hidden;
            transition: all .3s;
            opacity: 0;
            visibility: hidden;
            z-index: 20;
            display: flex;
            flex-direction: column;
        }

        .pf-subcat-list.is-open {
            opacity: 1;
            visibility: visible;
            max-height: 15rem;
        }

        .pf-subcat-list ul {
            width: 100%;
            overflow: auto;
            max-height: 15rem;
        }

        .pf-subcat-list li {
            width: 100%;
            padding: 8px 12px;
            font-size: 11px;
            color: var(--ecommerce-text-secondary);
            text-align: right;
            transition: background .15s;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--ecommerce-border-light);
        }

        .pf-subcat-list li:last-child {
            border-bottom: 0;
        }

        .pf-subcat-list li:hover {
            background: var(--ecommerce-primary-soft);
        }

        .pf-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
            cursor: pointer;
            border: none;
        }

        .pf-action-view {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary);
        }

        .pf-action-view:hover {
            background: var(--ecommerce-primary);
            color: #fff;
        }

        .pf-action-edit {
            background: var(--ecommerce-success-bg);
            color: var(--ecommerce-success);
        }

        .pf-action-edit:hover {
            background: var(--ecommerce-success);
            color: #fff;
        }

        .pf-action-delete {
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
        }

        .pf-action-delete:hover {
            background: var(--ecommerce-danger);
            color: #fff;
        }

        .pf-modal-backdrop {
            background: rgba(52, 75, 67, 0.55);
            backdrop-filter: blur(4px);
        }

        .pf-modal {
            background: var(--ecommerce-surface);
            border-radius: 16px;
            box-shadow: var(--ecommerce-shadow-lg);
        }

        .pf-modal-header {
            color: #fff;
            flex-shrink: 0;
        }

        .pf-modal-icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.20);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .pf-modal-icon-circle svg {
            fill: #fff;
        }

        .pf-modal-close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .2s;
            cursor: pointer;
            border: none;
        }

        .pf-modal-close:hover {
            background: rgba(255, 255, 255, 0.30);
        }

        .pf-modal-close svg {
            fill: #fff;
        }

        .pf-modal-content {
            background: var(--ecommerce-bg);
            overflow: auto;
        }

        .pf-modal-card {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-light);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-sm);
            padding: 16px;
            transition: all .2s;
        }

        .pf-modal-card:hover {
            box-shadow: var(--ecommerce-shadow-md);
            border-color: var(--ecommerce-border-soft);
        }

        .pf-modal-footer {
            background: var(--ecommerce-surface);
            border-top: 1px solid var(--ecommerce-border-light);
            flex-shrink: 0;
        }

        .pf-toast {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-soft);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-lg);
        }

        .pf-toast-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--ecommerce-success-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .pf-toast-icon svg {
            fill: var(--ecommerce-success);
        }

        .pf-empty-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--ecommerce-primary-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-empty-icon svg {
            fill: var(--ecommerce-sage);
        }

        .pf-attr-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            border: 1px solid var(--ecommerce-primary-muted);
            transition: background .2s;
        }

        .pf-attr-chip:hover {
            background: var(--ecommerce-primary-muted);
        }

        .pf-attr-chip .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-sage);
            flex-shrink: 0;
        }

        .pf-edit-attr-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pf-edit-attr-row .attr-key {
            flex: 1;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid var(--ecommerce-border-input);
            background: var(--ecommerce-bg);
            font-size: 13px;
            color: var(--ecommerce-text-secondary);
            outline: none;
            transition: all .15s;
        }

        .pf-edit-attr-row .attr-key:focus {
            background: var(--ecommerce-surface);
            border-color: var(--ecommerce-sage);
            box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
        }

        .pf-edit-attr-row .remove-edit-attribute-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
            border: none;
            cursor: pointer;
            transition: all .15s;
        }

        .pf-edit-attr-row .remove-edit-attribute-btn:hover {
            background: var(--ecommerce-danger);
            color: #fff;
        }

        .pf-edit-attr-row .remove-edit-attribute-btn svg {
            fill: currentColor;
        }

        .pf-add-attr-btn {
            margin-top: 12px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            border-radius: 8px;
            border: 2px dashed var(--ecommerce-primary-muted);
            background: transparent;
            font-size: 11px;
            font-weight: 500;
            color: var(--ecommerce-primary);
            cursor: pointer;
            transition: all .2s;
        }

        .pf-add-attr-btn:hover {
            border-color: var(--ecommerce-primary);
            background: var(--ecommerce-primary-soft);
        }

        .pf-add-attr-btn svg {
            fill: currentColor;
        }

        .pf-file-input {
            width: 100%;
            font-size: 11px;
            color: var(--ecommerce-text-secondary);
            background: var(--ecommerce-bg);
            border-radius: 10px;
            padding: 6px;
            cursor: pointer;
            outline: none;
        }

        .pf-file-input::file-selector-button {
            margin-left: 12px;
            padding: 8px 16px;
            border-radius: 8px;
            border: 0;
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            transition: background .15s;
        }

        .pf-file-input::file-selector-button:hover {
            background: var(--ecommerce-primary-muted);
        }

        .pf-switch-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-radius: 12px;
            background: var(--ecommerce-bg);
            padding: 12px;
            margin-top: 12px;
        }

        .pf-switch-row .label {
            font-size: 13px;
            font-weight: 600;
            color: var(--ecommerce-text-secondary);
        }

        .pf-checkbox-lg {
            width: 20px;
            height: 20px;
            accent-color: var(--ecommerce-primary);
            cursor: pointer;
        }

        .pf-delete-icon-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--ecommerce-danger-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-delete-icon-circle svg {
            fill: var(--ecommerce-danger);
        }

        .pf-preview-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--ecommerce-border-input);
        }

        .pf-img-remove-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all .15s;
        }

        .pf-img-remove-btn:hover {
            background: var(--ecommerce-danger);
            color: #fff;
        }

        .pf-img-remove-btn svg {
            fill: currentColor;
        }
    </style>

    {{-- پیام موفقیت --}}
    @if (session('message'))
        <div id="flash-message"
            class="pf-toast py-3 px-5 fixed top-6 left-6 z-50
                   flex items-center gap-3 transition-all duration-300">
            <span class="pf-toast-icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 512 512">
                    <path
                        d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z" />
                </svg>
            </span>
            <span class="font-bold text-sm pf-text-secondary">{{ session('message') }}</span>
            <button onclick="this.parentElement.remove()" class="pf-text-muted hover:pf-text-secondary mr-2">✕</button>
        </div>
    @endif

    <div class="w-11/12 mx-auto pb-6">
        <div class="pf-card pf-surface-gradient overflow-hidden">

            {{-- هدر --}}
            <div class="px-5 py-4 flex flex-row justify-between items-center gap-3 flex-wrap pf-header-gradient border-b border-[#F0EAE2]">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 pf-icon-box">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 512 512">
                            <path
                                d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-bold pf-text">لیست دسته‌بندی‌ها</h2>
                        <p class="text-xs pf-text-muted mt-0.5">مدیریت و سازمان‌دهی دسته‌ها</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <label class="flex items-center gap-2 px-3 py-2 rounded-lg bg-white border border-[#E8E3DA] cursor-pointer hover:border-[#95ADA2] transition-colors">
                        <input type="checkbox" id="all" class="pf-checkbox w-4 h-4">
                        <span class="text-xs pf-text-secondary select-none">انتخاب همه</span>
                    </label>
                    <span id="selected-count"
                        class="hidden text-xs font-medium pf-badge-primary"></span>
                    <button type="button" id="bulk-delete-btn" disabled
                        class="pf-btn-danger flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5 fill-current" viewBox="0 0 448 512">
                            <path
                                d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                        </svg>
                        حذف
                    </button>
                </div>
            </div>

            {{-- هدر ستون‌ها + ردیف‌ها --}}
            <div class="w-full overflow-x-auto [&::-webkit-scrollbar]:hidden">
                <div class="min-w-[700px]">
                    <div class="grid grid-cols-12 px-4 py-3 pf-table-head text-[11px] font-bold uppercase tracking-wide">
                        <div class="col-span-1 text-center">#</div>
                        <div class="col-span-4">دسته‌بندی</div>
                        <div class="col-span-3 text-center">زیر دسته‌ها</div>
                        <div class="col-span-2 text-center">نمایش در خانه</div>
                        <div class="col-span-2 text-center">عملیات</div>
                    </div>

                    <div class="divide-y divide-[#F0EAE2]">
                        @php $i = 1; @endphp
                        @forelse ($categories as $category)
                            <div class="pf-table-row grid grid-cols-12 items-center px-4 py-3 gap-2 row-item">
                                <div class="col-span-1 flex items-center justify-center gap-2">
                                    <input type="checkbox" class="check pf-checkbox w-4 h-4"
                                        name="categories[]" value="{{ $category->id }}">
                                    <span class="text-xs pf-text-muted tabular-nums">{{ $i }}</span>
                                </div>

                                <div class="col-span-4 flex items-center gap-3 min-w-0">
                                    <div class="pf-thumb w-12 h-12">
                                        @if ($category->image)
                                            <img class="w-full h-full object-cover" style="transition: transform .3s;"
                                                onmouseover="this.style.transform='scale(1.1)'"
                                                onmouseout="this.style.transform='scale(1)'"
                                                src="{{ asset('storage/' . $category->image) }}"
                                                alt="{{ $category->title }}" loading="lazy">
                                        @else
                                            <span class="pf-thumb-placeholder">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 512 512">
                                                    <path
                                                        d="M0 96C0 60.7 28.7 32 64 32H196.1c19.1 0 37.4 7.6 50.9 21.1L289.9 96H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM64 80c-8.8 0-16 7.2-16 16V416c0 8.8 7.2 16 16 16H448c8.8 0 16-7.2 16-16V160c0-8.8-7.2-16-16-16H289.9c-10.6 0-20.7-4.2-28.3-11.7l-42.9-42.9c-3.8-3.8-8.9-5.4-14.1-5.4H64z" />
                                                </svg>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold pf-text truncate" title="{{ $category->title }}">
                                            {{ $category->title }}
                                        </p>
                                        <p class="text-[11px] pf-text-muted mt-0.5">ID: {{ $category->id }}</p>
                                    </div>
                                </div>

                                <div class="col-span-3 flex justify-center relative">
                                    @if ($category->children->isNotEmpty())
                                        <button type="button"
                                            class="pf-subcat-btn subCats-btn"
                                            aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 448 512">
                                                <path
                                                    d="M201.4 342.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 274.7 86.6 137.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z" />
                                            </svg>
                                            {{ $category->children->count() }} زیردسته
                                        </button>
                                        <ul class="pf-subcat-list subCats-list">
                                            <div class="w-full overflow-auto max-h-60">
                                                @foreach ($category->children as $child)
                                                    <li>
                                                        <span class="pf-dot-primary"></span>
                                                        {{ $child->title }}
                                                    </li>
                                                @endforeach
                                            </div>
                                        </ul>
                                    @else
                                        <span class="text-xs pf-text-muted">—</span>
                                    @endif
                                </div>

                                <div class="col-span-2 flex justify-center">
                                    @if($category->show_in_home==1)
                                        <span class="pf-badge-success">
                                            <span class="pf-dot-success"></span>
                                            فعال
                                        </span>
                                    @else
                                        <span class="pf-badge-danger">
                                            <span class="pf-dot-danger"></span>
                                            غیر فعال
                                        </span>
                                    @endif
                                </div>

                                <div class="col-span-2 flex items-center justify-center gap-1.5">
                                    @can('access',['single_category'])
                                        <button type="button" data-action="show" data-id="{{ $category->id }}" title="مشاهده"
                                            class="pf-action-btn pf-action-view">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 576 512">
                                                <path
                                                    d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                                            </svg>
                                        </button>
                                    @endcan
                                    @can('access',['edit_category'])
                                        <button type="button" data-action="edit" data-id="{{ $category->id }}" title="ویرایش"
                                            class="pf-action-btn pf-action-edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 512 512">
                                                <path
                                                    d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z" />
                                            </svg>
                                        </button>
                                    @endcan
                                    @can('access',['delete_category'])
                                        <button type="button" data-action="delete" data-id="{{ $category->id }}"
                                            data-title="{{ $category->title }}" title="حذف"
                                            class="pf-action-btn pf-action-delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 448 512">
                                                <path
                                                    d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                            </svg>
                                        </button>
                                    @endcan
                                </div>
                            </div>
                            @php $i++; @endphp
                        @empty
                            <div class="w-full py-20 flex flex-col items-center justify-center gap-4">
                                <div class="pf-empty-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 512 512">
                                        <path
                                            d="M0 96C0 60.7 28.7 32 64 32H196.1c19.1 0 37.4 7.6 50.9 21.1L289.9 96H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM64 80c-8.8 0-16 7.2-16 16V416c0 8.8 7.2 16 16 16H448c8.8 0 16-7.2 16-16V160c0-8.8-7.2-16-16-16H289.9c-10.6 0-20.7-4.2-28.3-11.7l-42.9-42.9c-3.8-3.8-8.9-5.4-14.1-5.4H64zM176 256a16 16 0 1 1 32 0v48h48a16 16 0 1 1 0 32H208v48a16 16 0 1 1 -32 0V336H128a16 16 0 1 1 0-32h48V256z" />
                                    </svg>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm font-bold pf-text-secondary">هنوز دسته‌بندی‌ای ثبت نشده</p>
                                    <p class="text-xs pf-text-muted mt-1">اولین دسته‌بندی خود را بسازید</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ پاپ‌آپ مشاهده ═══════════════ --}}
    <div id="showSinglePopup" class="fixed inset-0 z-50 invisible opacity-0 transition-all duration-300">
        <div class="size-full relative flex items-center justify-center p-4">
            <div class="absolute inset-0 pf-modal-backdrop" data-close="show"></div>

            <div class="relative w-full max-w-3xl pf-modal max-h-[90vh] overflow-hidden flex flex-col"
                id="showSingleContent">

                {{-- هدر --}}
                <div class="flex items-center justify-between gap-3 px-6 py-4 pf-modal-header pf-modal-gradient shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="pf-modal-icon-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 576 512">
                                <path
                                    d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="font-bold text-base">جزئیات دسته‌بندی</h3>
                            <p class="text-xs text-white/80 mt-0.5">اطلاعات کامل این دسته</p>
                        </div>
                    </div>
                    <button type="button" data-close="show" class="pf-modal-close" aria-label="بستن">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 384 512">
                            <path
                                d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                        </svg>
                    </button>
                </div>

                {{-- محتوا --}}
                <div class="pf-modal-content p-6 flex flex-col gap-5">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="pf-modal-card">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="pf-icon-box w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                        <path d="M0 64C0 28.7 28.7 0 64 0H384c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V64z" />
                                    </svg>
                                </span>
                                <h4 class="text-xs font-bold pf-text-primary">عنوان</h4>
                            </div>
                            <p id="singleTitle" class="text-sm font-bold pf-text"></p>
                        </div>

                        <div class="pf-modal-card">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="pf-icon-box-success w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                        <path
                                            d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32L109.2 224 214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                    </svg>
                                </span>
                                <h4 class="text-xs font-bold pf-text-success">دسته والد</h4>
                            </div>
                            <p id="singleParent" class="text-sm font-bold pf-text"></p>
                        </div>
                    </div>

                    <div class="pf-modal-card">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm font-bold pf-text-secondary">نمایش در صفحه اصلی</span>
                            <span id="singleShowInHome"></span>
                        </div>
                    </div>

                    <div class="pf-modal-card">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="pf-icon-box-lavender w-7 h-7">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                    <path
                                        d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z" />
                                </svg>
                            </span>
                            <h4 class="text-xs font-bold" style="color: var(--ecommerce-lavender);">توضیحات</h4>
                        </div>
                        <div id="singleDesc" class="text-sm pf-text-secondary leading-7 max-h-32 overflow-auto"></div>
                    </div>

                    <div class="pf-modal-card">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="pf-icon-box-accent w-7 h-7">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                    <path
                                        d="M96 0C43 0 0 43 0 96V416c0 53 43 96 96 96H384h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V384c17.7 0 32-14.3 32-32V32c0-17.7-14.3-32-32-32H384 96zm0 384H352v64H96c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16H336c8.8 0 16 7.2 16 16s-7.2 16-16 16H144c-8.8 0-16-7.2-16-16zm16 48H336c8.8 0 16 7.2 16 16s-7.2 16-16 16H144c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                                </svg>
                            </span>
                            <h4 class="text-xs font-bold" style="color: var(--ecommerce-accent);">زیر دسته‌ها</h4>
                        </div>
                        <div id="singleChildren"
                            class="text-sm pf-text-secondary max-h-40 overflow-auto flex flex-wrap gap-2"></div>
                    </div>

                    {{-- ویژگی‌ها --}}
                    <div class="pf-modal-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <span class="pf-icon-box w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 512 512">
                                        <path
                                            d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM192 224c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM192 384c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                                    </svg>
                                </span>
                                <h4 class="text-xs font-bold pf-text-primary">ویژگی‌ها</h4>
                            </div>
                            <span id="singleAttributesCount" class="text-[11px] pf-text-muted">۰ مورد</span>
                        </div>
                        <div id="singleAttributes" class="flex flex-wrap gap-2 text-sm pf-text-secondary"></div>
                    </div>

                    <div class="pf-modal-card">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="pf-icon-box-accent w-7 h-7">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 512 512">
                                    <path
                                        d="M0 96C0 60.7 28.7 32 64 32H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6h96 32H424c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z" />
                                </svg>
                            </span>
                            <h4 class="text-xs font-bold" style="color: var(--ecommerce-accent);">تصویر</h4>
                        </div>
                        <div id="singleImg" class="flex justify-center"></div>
                    </div>
                </div>

                {{-- فوتر --}}
                <div class="px-6 py-3 pf-modal-footer flex justify-end shrink-0">
                    <button type="button" data-close="show" class="pf-btn-ghost">بستن</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ پاپ‌آپ ویرایش ═══════════════ --}}
    <div id="editFormPopup" class="fixed inset-0 z-50 invisible opacity-0 transition-all duration-300">
        <div class="size-full relative flex items-center justify-center p-4">
            <div class="absolute inset-0 pf-modal-backdrop" data-close="edit"></div>

            <div class="relative w-full max-w-2xl pf-modal max-h-[90vh] overflow-hidden flex flex-col">

                {{-- هدر --}}
                <div class="flex items-center justify-between gap-3 px-6 py-4 pf-modal-header pf-modal-gradient-accent shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="pf-modal-icon-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 512 512">
                                <path
                                    d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="font-bold text-base">ویرایش دسته‌بندی</h3>
                            <p class="text-xs text-white/80 mt-0.5">اطلاعات و ویژگی‌ها را به‌روزرسانی کنید</p>
                        </div>
                    </div>
                    <button type="button" data-close="edit" class="pf-modal-close" aria-label="بستن">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 384 512">
                            <path
                                d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                        </svg>
                    </button>
                </div>

                {{-- محتوا --}}
                <div class="pf-modal-content p-6">
                    <form action="{{ route('category.update') }}" method="post" enctype="multipart/form-data"
                        class="flex flex-col gap-4" id="editForm">
                        @csrf
                        <input type="hidden" name="cat_id" id="cat_id">

                        {{-- عنوان --}}
                        <div class="pf-modal-card">
                            <label for="catTitle" class="flex items-center gap-2 mb-3">
                                <span class="pf-icon-box w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                        <path d="M0 64C0 28.7 28.7 0 64 0H384c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V64z" />
                                    </svg>
                                </span>
                                <span class="text-xs font-bold pf-text-secondary">عنوان دسته‌بندی <span class="pf-text-danger">*</span></span>
                            </label>
                            <input type="text" name="title" id="catTitle" placeholder="نام دسته را وارد کنید"
                                required class="pf-input">
                        </div>

                        {{-- توضیحات --}}
                        <div class="pf-modal-card">
                            <label for="cat_desc" class="flex items-center gap-2 mb-3">
                                <span class="pf-icon-box-lavender w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                        <path
                                            d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z" />
                                    </svg>
                                </span>
                                <span class="text-xs font-bold pf-text-secondary">توضیحات</span>
                            </label>
                            <textarea name="description" id="cat_desc" placeholder="توضیحات دسته را وارد کنید" rows="3"
                                class="pf-input resize-none"></textarea>
                        </div>

                        {{-- والد + تصویر --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="pf-modal-card">
                                <label for="parent_id" class="flex items-center gap-2 mb-3">
                                    <span class="pf-icon-box-success w-7 h-7">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                            <path
                                                d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32L109.2 224 214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                        </svg>
                                    </span>
                                    <span class="text-xs font-bold pf-text-secondary">دسته والد</span>
                                </label>
                                <select name="parent_id" id="parent_id" class="pf-input">
                                    <option value="0">بدون والد</option>
                                </select>
                            </div>

                            <div class="pf-modal-card">
                                <label for="image" class="flex items-center gap-2 mb-3">
                                    <span class="pf-icon-box-accent w-7 h-7">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 512 512">
                                            <path
                                                d="M0 96C0 60.7 28.7 32 64 32H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6h96 32H424c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z" />
                                        </svg>
                                    </span>
                                    <span class="text-xs font-bold pf-text-secondary">تصویر دسته‌بندی</span>
                                </label>
                                <input type="file" name="image" id="image" accept="image/*" class="pf-file-input">
                            </div>
                        </div>

                        {{-- پیش‌نمایش تصویر فعلی --}}
                        <div id="cat_img" class="relative hidden"></div>
                        <div class="pf-switch-row">
                            <span class="label">نمایش در صفحه اصلی</span>
                            <input type="checkbox" name="show_in_home" value="1" id="edit_show_in_home" class="pf-checkbox-lg">
                        </div>

                        {{-- ویژگی‌ها --}}
                        <div class="pf-modal-card">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="pf-icon-box w-7 h-7">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 512 512">
                                            <path
                                                d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM192 224c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM192 384c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                                        </svg>
                                    </span>
                                    <span class="text-xs font-bold pf-text-secondary">ویژگی‌ها</span>
                                </div>
                                <span id="edit-attributes-count" class="text-[11px] pf-text-muted">۰ مورد</span>
                            </div>

                            <div id="edit-attributes-list" class="flex flex-col gap-2"></div>

                            <button type="button" id="edit-add-attribute-btn" class="pf-add-attr-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 448 512">
                                    <path
                                        d="M248 72c0-13.3-10.7-24-24-24s-24 10.7-24 24V232H40c-13.3 0-24 10.7-24 24s10.7 24 24 24H200V440c0 13.3 10.7 24 24 24s24-10.7 24-24V280H408c13.3 0 24-10.7 24-24s-10.7-24-24-24H248V72z" />
                                </svg>
                                افزودن ویژگی
                            </button>

                            {{-- تمپلیت ردیف ویژگی --}}
                            <template id="edit-attribute-row-template">
                                <div class="edit-attribute-row pf-edit-attr-row">
                                    <input type="hidden" name="attributes[__i__][id]" class="attr-id">
                                    <input type="text" name="attributes[__i__][key]" placeholder="مثلاً: جنس، سایز..."
                                        class="attr-key" />
                                    <button type="button"
                                        class="remove-edit-attribute-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                                            viewBox="0 0 448 512">
                                            <path
                                                d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </form>
                </div>

                {{-- فوتر --}}
                <div class="px-6 py-3 pf-modal-footer flex justify-end gap-2 shrink-0">
                    <button type="button" data-close="edit" class="pf-btn-ghost">انصراف</button>
                    <button type="submit" form="editForm" class="pf-btn-primary flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" style="fill: #fff;" viewBox="0 0 448 512">
                            <path
                                d="M64 32C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V173.3c0-17-6.7-33.3-18.7-45.3L352 50.7C340 38.7 323.7 32 306.7 32H64zm0 96c0-17.7 14.3-32 32-32H288c17.7 0 32 14.3 32 32v64c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V128zM224 288a64 64 0 1 1 0 128 64 64 0 1 1 0-128z" />
                        </svg>
                        ذخیره تغییرات
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ پاپ‌آپ تأیید حذف ═══════════════ --}}
    <div id="confirmDeletePopup" class="fixed inset-0 z-50 invisible opacity-0 transition-all duration-300">
        <div class="size-full relative flex items-center justify-center p-4">
            <div class="absolute inset-0 pf-modal-backdrop" data-close="delete"></div>
            <div class="w-full md:w-1/2 xl:w-1/3 pf-modal p-6 z-1">
                <div class="flex flex-col items-center text-center gap-4">
                    <div class="pf-delete-icon-circle">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 512 512">
                            <path
                                d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24V296c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z" />
                        </svg>
                    </div>
                    <p class="text-base font-bold pf-text">حذف دسته‌بندی</p>
                    <p class="text-sm pf-text-secondary leading-7">آیا از حذف
                        <span id="confirmDeleteCatName" class="font-bold pf-text"></span>
                        اطمینان دارید؟
                    </p>
                    <p class="text-xs pf-text-muted">این عملیات قابل بازگشت نیست.</p>
                    <div class="flex items-center justify-center gap-3 mt-2 w-full">
                        <a id="yes" href="#" class="flex-1 py-2.5 pf-btn-danger text-center">بله، حذف کن</a>
                        <button type="button" data-close="delete" class="flex-1 py-2.5 pf-btn-ghost">خیر</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ JavaScript ═══════════════ --}}
    <script>
        (function() {
            'use strict';

            const $ = (s, el = document) => el.querySelector(s);
            const $$ = (s, el = document) => [...el.querySelectorAll(s)];
            const csrfToken = "{{ csrf_token() }}";
            const storageUrl = "{{ asset('storage') }}/";

            /* Helpers */
            function toFa(n) {
                return n.toString().replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹' [d]);
            }

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = String(str);
                return div.innerHTML;
            }

            /* Flash */
            const flash = $('#flash-message');
            if (flash) setTimeout(() => {
                flash.style.opacity = '0';
                setTimeout(() => flash.remove(), 300);
            }, 4000);

            /* Popup helpers */
            function openPopup(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.remove('invisible', 'opacity-0');
            }

            function closePopup(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.add('invisible', 'opacity-0');
            }

            $$('[data-close]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const key = btn.dataset.close;
                    if (key === 'show') closePopup('showSinglePopup');
                    if (key === 'edit') closePopup('editFormPopup');
                    if (key === 'delete') closePopup('confirmDeletePopup');
                });
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    closePopup('showSinglePopup');
                    closePopup('editFormPopup');
                    closePopup('confirmDeletePopup');
                }
            });

            /* Selection / bulk */
            const allCheck = $('#all');
            const bulkDeleteBtn = $('#bulk-delete-btn');
            const selectedCount = $('#selected-count');
            const checks = () => $$('.check');

            function refreshSelection() {
                const total = checks().length;
                const selected = checks().filter(c => c.checked).length;
                if (selected > 0) {
                    selectedCount.textContent = `${toFa(selected)} انتخاب شده`;
                    selectedCount.classList.remove('hidden');
                    bulkDeleteBtn.disabled = false;
                } else {
                    selectedCount.classList.add('hidden');
                    bulkDeleteBtn.disabled = true;
                }
                allCheck.checked = selected === total && total > 0;
                allCheck.indeterminate = selected > 0 && selected < total;
            }
            allCheck.addEventListener('change', () => {
                checks().forEach(c => c.checked = allCheck.checked);
                refreshSelection();
            });
            document.addEventListener('change', e => {
                if (e.target.classList.contains('check')) refreshSelection();
            });
            bulkDeleteBtn.addEventListener('click', () => {
                const ids = checks().filter(c => c.checked).map(c => c.value);
                if (!ids.length) return;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('category.bulkDelete') }}";
                form.innerHTML = `
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">
                    ${ids.map(id => `<input type="hidden" name="ids[]" value="${id}">`).join('')}
                `;
                document.body.appendChild(form);
                form.submit();
            });

            /* Sub-cats dropdown */
            document.addEventListener('click', e => {
                const btn = e.target.closest('.subCats-btn');
                if (btn) {
                    const list = btn.parentElement.querySelector('.subCats-list');
                    const isOpen = list.classList.contains('is-open');
                    $$('.subCats-list').forEach(l => l.classList.remove('is-open'));
                    $$('.subCats-btn').forEach(b => b.setAttribute('aria-expanded', 'false'));
                    if (!isOpen) {
                        list.classList.add('is-open');
                        btn.setAttribute('aria-expanded', 'true');
                    }
                } else if (!e.target.closest('.subCats-list')) {
                    $$('.subCats-list').forEach(l => l.classList.remove('is-open'));
                }
            });

            /* ═══ ویژگی‌ها: مدیریت ردیف‌ها در پاپ‌آپ ویرایش ═══ */
            const editAttrList = $('#edit-attributes-list');
            const editAttrCount = $('#edit-attributes-count');
            const editAttrTmpl = $('#edit-attribute-row-template');
            let editAttrIndex = 0;

            function updateEditAttrCount() {
                const n = editAttrList.querySelectorAll('.edit-attribute-row').length;
                editAttrCount.textContent = n === 0 ? '۰ مورد' : toFa(n) + ' مورد';
            }

            function addEditAttributeRow(attr = {}) {
                const html = editAttrTmpl.innerHTML.replaceAll('__i__', editAttrIndex++);
                const wrap = document.createElement('div');
                wrap.innerHTML = html.trim();
                const row = wrap.firstElementChild;

                row.querySelector('.attr-id').value = attr.id ?? '';
                const input = row.querySelector('.attr-key');
                input.value = attr.key ?? '';

                row.querySelector('.remove-edit-attribute-btn').addEventListener('click', () => {
                    row.style.transition = 'opacity .15s, transform .15s';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-8px)';
                    setTimeout(() => {
                        row.remove();
                        updateEditAttrCount();
                    }, 150);
                });

                input.addEventListener('keydown', e => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        addEditAttributeRow().focus();
                    }
                });

                editAttrList.appendChild(row);
                updateEditAttrCount();
                return input;
            }

            $('#edit-add-attribute-btn').addEventListener('click', () => {
                addEditAttributeRow().focus();
            });

            /* ═══ Actions ═══ */
            document.addEventListener('click', e => {
                const btn = e.target.closest('[data-action]');
                if (!btn) return;
                const { action, id, title } = btn.dataset;
                if (action === 'show') showCategory(id);
                if (action === 'edit') editCategory(id);
                if (action === 'delete') openDeleteConfirm(id, title);
            });

            /* ═══ پاپ‌آپ مشاهده ═══ */
            function showCategory(id) {
                fetch("{{ route('category.adminShow') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ id })
                    })
                    .then(r => r.json())
                    .then(data => {
                        document.getElementById('singleTitle').textContent = data.title ?? '—';
                        document.getElementById('singleDesc').textContent = data.description ?? '—';
                        document.getElementById('singleParent').textContent = data.parent?.title ?? 'بدون والد';

                        const showHomeBox = document.getElementById('singleShowInHome');
                        if (data.show_in_home != 0) {
                            showHomeBox.innerHTML = `
                                <span class="pf-badge-success">
                                    <span class="pf-dot-success"></span>
                                    فعال
                                </span>
                            `;
                        } else {
                            showHomeBox.innerHTML = `
                                <span class="pf-badge-danger">
                                    <span class="pf-dot-danger"></span>
                                    غیرفعال
                                </span>
                            `;
                        }

                        const childrenBox = document.getElementById('singleChildren');
                        if (data.subCats && String(data.subCats).trim() !== '') {
                            childrenBox.innerHTML = data.subCats;
                        } else {
                            childrenBox.innerHTML =
                                '<span class="text-xs pf-text-muted italic">بدون زیردسته</span>';
                        }

                        const attrBox = document.getElementById('singleAttributes');
                        const attrCount = document.getElementById('singleAttributesCount');
                        attrBox.innerHTML = '';

                        const attrs = Array.isArray(data.attributes) ? data.attributes : [];

                        if (attrs.length > 0) {
                            attrs.forEach(name => {
                                const chip = document.createElement('span');
                                chip.className = 'pf-attr-chip';
                                chip.innerHTML =
                                    '<span class="dot"></span>' + escapeHtml(name);
                                attrBox.appendChild(chip);
                            });
                            attrCount.textContent = toFa(attrs.length) + ' مورد';
                        } else {
                            attrBox.innerHTML = '<span class="text-xs pf-text-muted italic">بدون ویژگی</span>';
                            attrCount.textContent = '۰ مورد';
                        }

                        const imgBox = document.getElementById('singleImg');
                        imgBox.innerHTML = '';
                        if (data.image) {
                            const img = document.createElement('img');
                            img.className = 'max-h-64 max-w-full object-contain rounded-xl';
                            img.style.border = '1px solid var(--ecommerce-border-input)';
                            img.src = data.image;
                            img.alt = data.title ?? '';
                            imgBox.appendChild(img);
                        } else {
                            imgBox.innerHTML = '<span class="text-xs pf-text-muted italic">بدون تصویر</span>';
                        }

                        openPopup('showSinglePopup');
                    })
                    .catch(err => {
                        console.error(err);
                        alert('خطا در دریافت اطلاعات');
                    });
            }

            /* ═══ پاپ‌آپ ویرایش ═══ */
            function editCategory(id) {
                fetch("{{ route('category.edit') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ id })
                    })
                    .then(r => r.json())
                    .then(data => {
                        const cat = data.cat;
                        $('#catTitle').value = cat.title ?? '';
                        $('#cat_desc').value = cat.description ?? '';
                        $('#cat_id').value = cat.id;
                        $('#edit_show_in_home').checked = Number(cat.show_in_home) == 1;

                        $$('#editForm input[name="removedImg"]').forEach(i => i.remove());

                        const imgBox = $('#cat_img');
                        imgBox.innerHTML = '';
                        if (cat.image) {
                            imgBox.className = 'relative pf-modal-card';

                            const wrapper = document.createElement('div');
                            wrapper.className = 'flex items-center gap-4';

                            const img = document.createElement('img');
                            img.className = 'pf-preview-img';
                            img.src = storageUrl + cat.image;
                            wrapper.appendChild(img);

                            const info = document.createElement('div');
                            info.className = 'flex-1';
                            info.innerHTML = `
                                <p class="text-xs font-medium pf-text-secondary">تصویر فعلی</p>
                                <p class="text-[11px] pf-text-muted mt-1">برای تغییر، فایل جدید انتخاب کنید</p>
                            `;
                            wrapper.appendChild(info);

                            const delBtn = document.createElement('button');
                            delBtn.type = 'button';
                            delBtn.className = 'pf-img-remove-btn';
                            delBtn.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                    <path d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"/>
                                </svg>
                            `;
                            delBtn.addEventListener('click', () => markImageForRemoval(imgBox, cat.image));
                            wrapper.appendChild(delBtn);

                            imgBox.appendChild(wrapper);
                        } else {
                            imgBox.className = 'relative hidden';
                        }

                        const select = $('#parent_id');
                        select.innerHTML = '<option value="0">بدون والد</option>';
                        (data.cats || []).forEach(c => {
                            if (c.id === cat.id) return;
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.title;
                            if (c.id === cat.parent_id) opt.selected = true;
                            select.appendChild(opt);
                        });
                        if (!cat.parent_id) select.value = '0';

                        editAttrList.innerHTML = '';
                        editAttrIndex = 0;
                        const attrs = Array.isArray(data.attributes) ? data.attributes : [];
                        attrs.forEach(attr => addEditAttributeRow(attr));
                        updateEditAttrCount();

                        openPopup('editFormPopup');
                    })
                    .catch(err => {
                        console.error(err);
                        alert('خطا در دریافت اطلاعات');
                    });
            }

            function markImageForRemoval(container, relativePath) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'removedImg';
                input.value = relativePath;
                $('#editForm').appendChild(input);
                container.innerHTML =
                    '<span class="text-xs pf-text-muted italic px-4 py-3">تصویر حذف شد (پس از ذخیره اعمال می‌شود)</span>';
            }

            function openDeleteConfirm(id, title) {
                $('#confirmDeleteCatName').textContent = title ?? '';
                $('#yes').setAttribute('href', `{{ url('category/delete') }}/${id}`);
                openPopup('confirmDeletePopup');
            }
        })();
    </script>
@endsection