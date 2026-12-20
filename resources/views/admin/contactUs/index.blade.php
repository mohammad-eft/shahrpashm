@extends('admin.app.dashboard')

@section('title', 'ارتباط با ما')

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
        --ecommerce-border-soft: #DCE8DF;

        --ecommerce-text: #344B43;
        --ecommerce-text-secondary: #465F56;
        --ecommerce-text-muted: #87978F;
        --ecommerce-text-placeholder: #A6ADA6;

        --ecommerce-success: #4C6B62;
        --ecommerce-success-bg: #EDF3EF;
        --ecommerce-error: #D96F7D;
        --ecommerce-error-bg: #FBEAEC;

        --ecommerce-shadow-sm: 0 4px 14px rgba(76, 107, 98, .05);
        --ecommerce-shadow-md: 0 5px 22px rgba(76, 107, 98, .07);
        --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);
        --ecommerce-focus-ring: rgba(76, 107, 98, .12);
    }

    /* ===== Toast ===== */
    .pf-toast {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border-soft);
        border-radius: 14px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.10);
    }

    .pf-toast-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--ecommerce-success-bg);
        color: var(--ecommerce-success);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .pf-toast-icon svg {
        width: 20px;
        height: 20px;
    }

    .pf-toast-text {
        font-size: 14px;
        font-weight: 700;
        color: var(--ecommerce-text);
        margin: 0;
    }

    .pf-toast-close {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--ecommerce-text-muted);
        transition: background .2s, color .2s;
        flex-shrink: 0;
        border: none;
        background: transparent;
        cursor: pointer;
    }

    .pf-toast-close:hover {
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text);
    }

    /* ===== کارت اصلی ===== */
    .contact-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 20px;
        box-shadow: var(--ecommerce-shadow-sm);
        overflow: hidden;
        position: relative;
        transition: box-shadow .3s ease;
    }

    .contact-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        z-index: 1;
    }

    .contact-card:hover {
        box-shadow: var(--ecommerce-shadow-md);
    }

    /* ===== هدر ===== */
    .contact-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--ecommerce-border-light);
        margin-bottom: 22px;
    }

    .contact-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        color: #fff;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(76, 107, 98, 0.25);
    }

    .contact-header-icon svg {
        width: 22px;
        height: 22px;
    }

    .contact-header h1 {
        color: var(--ecommerce-text);
        font-size: 18px;
        font-weight: 800;
        margin: 0;
    }

    .contact-header p {
        color: var(--ecommerce-text-muted);
        font-size: 12px;
        margin: 4px 0 0;
    }

    /* ===== چک‌باکس ===== */
    .pf-checkbox {
        accent-color: var(--ecommerce-primary);
        cursor: pointer;
        width: 16px;
        height: 16px;
        border-radius: 4px;
    }

    /* ===== دکمه حذف گروهی ===== */
    .pf-btn-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 10px;
        background: var(--ecommerce-danger-soft);
        color: var(--ecommerce-danger);
        font-size: 12px;
        font-weight: 600;
        border: 1px solid var(--ecommerce-danger-soft);
        cursor: pointer;
        transition: all .2s ease;
        white-space: nowrap;
    }

    .pf-btn-danger:hover {
        background: var(--ecommerce-danger);
        color: #fff;
        border-color: var(--ecommerce-danger);
        box-shadow: 0 4px 16px rgba(198, 93, 109, 0.25);
    }

    .pf-btn-danger:active {
        transform: scale(0.97);
    }

    .pf-btn-danger svg {
        width: 16px;
        height: 16px;
        fill: currentColor;
    }

    /* ===== جدول ===== */
    .contact-table-wrap {
        width: 100%;
        overflow-x: auto;
        border-radius: 14px;
        border: 1px solid var(--ecommerce-border-light);
        scrollbar-width: thin;
        scrollbar-color: var(--ecommerce-primary) transparent;
    }

    .contact-table-wrap::-webkit-scrollbar {
        height: 6px;
    }

    .contact-table-wrap::-webkit-scrollbar-track {
        background: transparent;
    }

    .contact-table-wrap::-webkit-scrollbar-thumb {
        background: var(--ecommerce-primary);
        border-radius: 10px;
    }

    .contact-table {
        width: 100%;
        min-width: 650px;
        text-align: center;
    }

    .contact-table thead {
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-muted);
    }

    .contact-table thead th {
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .contact-table tbody {
        background: var(--ecommerce-surface);
    }

    .contact-table tbody tr {
        border-bottom: 1px solid var(--ecommerce-border-light);
        transition: background .2s;
    }

    .contact-table tbody tr:last-child {
        border-bottom: none;
    }

    .contact-table tbody tr:hover {
        background: var(--ecommerce-primary-soft);
    }

    .contact-table td {
        padding: 14px 16px;
        font-size: 13px;
        color: var(--ecommerce-text-secondary);
        vertical-align: middle;
    }

    .contact-index {
        color: var(--ecommerce-text-muted);
        font-weight: 700;
        font-size: 12px;
    }

    .contact-title-link {
        color: var(--ecommerce-text);
        font-weight: 600;
        text-decoration: none;
        transition: color .2s;
    }

    .contact-title-link:hover {
        color: var(--ecommerce-primary);
    }

    .contact-phone {
        direction: ltr;
        font-variant-numeric: tabular-nums;
        color: var(--ecommerce-text-secondary);
    }

    /* ===== دکمه‌های عملیات ===== */
    .contact-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .contact-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all .2s ease;
        text-decoration: none;
    }

    .contact-action-btn:hover {
        transform: translateY(-2px);
    }

    .contact-action-btn:active {
        transform: translateY(0) scale(0.95);
    }

    .contact-action-btn svg {
        width: 14px;
        height: 14px;
        fill: currentColor;
    }

    .contact-action-btn.view {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        border-color: var(--ecommerce-primary-muted);
    }

    .contact-action-btn.view:hover {
        background: var(--ecommerce-primary);
        color: #fff;
        border-color: var(--ecommerce-primary);
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.25);
    }

    .contact-action-btn.delete {
        background: var(--ecommerce-danger-soft);
        color: var(--ecommerce-danger);
        border-color: var(--ecommerce-danger-soft);
    }

    .contact-action-btn.delete:hover {
        background: var(--ecommerce-danger);
        color: #fff;
        border-color: var(--ecommerce-danger);
        box-shadow: 0 4px 16px rgba(198, 93, 109, 0.25);
    }

    /* ===== حالت خالی ===== */
    .contact-empty {
        padding: 48px 16px;
        text-align: center;
    }

    .contact-empty svg {
        width: 48px;
        height: 48px;
        color: var(--ecommerce-sage);
        margin: 0 auto 12px;
    }

    .contact-empty p {
        color: var(--ecommerce-text-muted);
        font-size: 13px;
        font-weight: 500;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 640px) {
        .contact-header {
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .contact-header-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
        }

        .contact-header-icon svg {
            width: 18px;
            height: 18px;
        }

        .contact-header h1 {
            font-size: 16px;
        }

        .contact-table thead th,
        .contact-table td {
            padding: 10px 12px;
            font-size: 12px;
        }

        .pf-btn-danger {
            padding: 7px 12px;
            font-size: 11px;
        }

        .contact-action-btn {
            width: 28px;
            height: 28px;
        }

        .contact-action-btn svg {
            width: 12px;
            height: 12px;
        }
    }
</style>

{{-- پیام‌ها --}}
<div id="message"
    class="pf-toast fixed z-[9999] top-6 left-1/2 -translate-x-1/2
        w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
        flex items-center gap-3 px-4 py-3
        transition-all duration-500
        @if (!session('message')) invisible opacity-0 -translate-y-4 @endif">

    <div class="pf-toast-icon">
        !
    </div>

    <div class="flex-1 min-w-0">
        <p class="pf-toast-text">
            {{ session('message') }}
        </p>
    </div>

    <button type="button"
        onclick="this.closest('#message').classList.add('invisible','opacity-0','-translate-y-4')"
        class="pf-toast-close">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>

<div id="success"
    class="pf-toast fixed z-[9999] top-6 left-1/2 -translate-x-1/2
        w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
        flex items-center gap-3 px-4 py-3
        transition-all duration-500
        @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

    <div class="pf-toast-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
    </div>

    <div class="flex-1 min-w-0">
        <p class="pf-toast-text">
            {{ session('success') }}
        </p>
    </div>

    <button type="button"
        onclick="this.closest('#success').classList.add('invisible','opacity-0','-translate-y-4')"
        class="pf-toast-close">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>

<div class="w-full flex flex-col pb-6 pt-3 mt-4 lg:mt-8">
    <div class="contact-card p-4 sm:p-5 lg:p-6">

        {{-- عنوان صفحه --}}
        <div class="contact-header">
            <div class="contact-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                </svg>
            </div>

            <div>
                <h1>لیست ارتباط با ما</h1>
                <p>مشاهده و مدیریت پیام‌های ثبت‌شده</p>
            </div>
        </div>

        <form action="{{ route('contactUs.deleteAll') }}" method="post" class="flex flex-col gap-4">
            @csrf

            {{-- انتخاب همه و حذف گروهی --}}
            <div class="flex flex-wrap items-center justify-between gap-3">

                <label for="all" class="flex items-center gap-2.5 cursor-pointer text-sm"
                    style="color: var(--ecommerce-text-secondary);">
                    <input type="checkbox" id="all" onchange="checkAll()"
                        class="pf-checkbox">
                    انتخاب همه
                </label>

                <button type="submit"
                    onclick="return confirm('آیا از حذف موارد انتخاب‌شده مطمئن هستید؟')"
                    class="pf-btn-danger">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                        <path
                            d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80z" />
                    </svg>

                    حذف انتخاب‌شده‌ها
                </button>
            </div>

            {{-- جدول --}}
            <div class="contact-table-wrap">
                <table class="contact-table">

                    <thead>
                        <tr>
                            <th style="width: 70px;">انتخاب</th>
                            <th style="width: 80px;">ردیف</th>
                            <th>عنوان</th>
                            <th>شماره تماس</th>
                            <th style="width: 120px;">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($allContactUs as $index => $contactUs)

                            <tr>

                                {{-- چک‌باکس --}}
                                <td>
                                    <input type="checkbox"
                                        class="check pf-checkbox"
                                        name="allContactUs[]"
                                        value="{{ $contactUs->id }}">
                                </td>

                                {{-- ردیف --}}
                                <td class="contact-index">
                                    {{ $index + 1 }}
                                </td>

                                {{-- عنوان --}}
                                <td>
                                    <a href="{{ route('contactUs.single', [$contactUs]) }}"
                                        class="contact-title-link">
                                        {{ $contactUs->title ?: '-' }}
                                    </a>
                                </td>

                                {{-- شماره تماس --}}
                                <td class="contact-phone">
                                    {{ $contactUs->phoneNumber ?: '-' }}
                                </td>

                                {{-- عملیات --}}
                                <td>
                                    <div class="contact-actions">

                                        {{-- مشاهده --}}
                                        <a href="{{ route('contactUs.single', [$contactUs]) }}"
                                            class="contact-action-btn view"
                                            title="مشاهده">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 576 512">
                                                <path
                                                    d="M288 80c-65.2 0-118.8 29.6-159.9 67.7C89.6 183.5 63 226 49.4 256c13.6 30 40.2 72.5 78.6 108.3C169.2 402.4 222.8 432 288 432s118.8-29.6 159.9-67.7C486.4 328.5 513 286 526.6 256c-13.6-30-40.2-72.5-78.6-108.3C406.8 109.6 353.2 80 288 80zM95.4 112.6C142.5 68.8 207.2 32 288 32s145.5 36.8 192.6 80.6c46.8 43.5 78.1 95.4 93 131.1c3.3 7.9 3.3 16.7 0 24.6c-14.9 35.7-46.2 87.7-93 131.1C433.5 443.2 368.8 480 288 480s-145.5-36.8-192.6-80.6C48.6 356 17.3 304 2.5 268.3c-3.3-7.9-3.3-16.7 0-24.6C17.3 208 48.6 156 95.4 112.6zM288 336c44.2 0 80-35.8 80-80s-35.8-80-80-80c-.7 0-1.3 0-2 0c1.3 5.1 2 10.5 2 16c0 35.3-28.7 64-64 64c-5.5 0-10.9-.7-16-2c0 .7 0 1.3 0 2c0 44.2 35.8 80 80 80zm0-208a128 128 0 1 1 0 256 128 128 0 0 1 0-256z" />
                                            </svg>
                                        </a>

                                        {{-- حذف --}}
                                        <a href="{{ route('contactUs.delete', [$contactUs]) }}"
                                            onclick="return confirm('آیا از حذف این مورد مطمئن هستید؟')"
                                            class="contact-action-btn delete"
                                            title="حذف">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 448 512">
                                                <path
                                                    d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80z" />
                                            </svg>
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="contact-empty">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 10h8M8 14h5m-8 7l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H6a3 3 0 00-3 3v12a3 3 0 003 3z" />
                                    </svg>

                                    <p>هنوز موردی ثبت نشده است.</p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </form>

        <script>
            const message = document.getElementById('message')

            if (message && !message.classList.contains('invisible')) {
                setTimeout(() => {
                    message.classList.add('invisible', 'opacity-0', '-translate-y-4')
                }, 3000)
            }

            const success = document.getElementById('success')

            if (success && !success.classList.contains('invisible')) {
                setTimeout(() => {
                    success.classList.add('invisible', 'opacity-0', '-translate-y-4')
                }, 3000)
            }
        </script>

        <script src="{{ asset('assets/js/checkAll.js') }}"></script>

    </div>
</div>
@endsection