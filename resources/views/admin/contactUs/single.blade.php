@extends('admin.app.dashboard')

@section('title', 'جزئیات ارتباط با ما')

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
        --ecommerce-lavender-soft: rgba(180, 160, 212, 0.12);

        --ecommerce-danger: #C65D6D;
        --ecommerce-danger-soft: #FBEAEC;

        --ecommerce-bg: #f8f9fb;
        --ecommerce-surface: #FFFFFF;
        --ecommerce-border: #E9E2D9;
        --ecommerce-border-light: #F0EAE2;
        --ecommerce-border-input: #E8E3DA;

        --ecommerce-text: #344B43;
        --ecommerce-text-secondary: #465F56;
        --ecommerce-text-muted: #87978F;
        --ecommerce-text-placeholder: #A6ADA6;

        --ecommerce-success: #4C6B62;
        --ecommerce-success-bg: #EDF3EF;
        --ecommerce-error: #D96F7D;

        --ecommerce-shadow-sm: 0 4px 14px rgba(76, 107, 98, .05);
        --ecommerce-shadow-md: 0 5px 22px rgba(76, 107, 98, .07);
        --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);
        --ecommerce-focus-ring: rgba(76, 107, 98, .12);
    }

    /* ===== کارت اصلی ===== */
    .contact-single-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 20px;
        box-shadow: var(--ecommerce-shadow-sm);
        overflow: hidden;
        position: relative;
        transition: box-shadow .3s ease;
    }

    .contact-single-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        z-index: 1;
    }

    .contact-single-card:hover {
        box-shadow: var(--ecommerce-shadow-md);
    }

    /* ===== هدر ===== */
    .contact-single-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--ecommerce-border-light);
        margin-bottom: 22px;
    }

    .contact-single-header-icon {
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

    .contact-single-header-icon svg {
        width: 22px;
        height: 22px;
    }

    .contact-single-header h1 {
        color: var(--ecommerce-text);
        font-size: 18px;
        font-weight: 800;
        margin: 0;
    }

    .contact-single-header p {
        color: var(--ecommerce-text-muted);
        font-size: 12px;
        margin: 4px 0 0;
    }

    /* ===== آیتم اطلاعات ===== */
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border-radius: 14px;
        background: var(--ecommerce-bg);
        border: 1px solid var(--ecommerce-border-light);
        transition: all 0.25s ease;
    }

    .contact-info-item:hover {
        border-color: var(--ecommerce-sage);
        background: var(--ecommerce-surface);
        box-shadow: var(--ecommerce-shadow-sm);
        transform: translateY(-1px);
    }

    .contact-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .contact-info-icon svg {
        width: 20px;
        height: 20px;
    }

    .contact-info-icon.primary {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary);
    }

    .contact-info-icon.lavender {
        background: var(--ecommerce-lavender-soft);
        color: var(--ecommerce-lavender);
    }

    .contact-info-icon.success {
        background: var(--ecommerce-success-bg);
        color: var(--ecommerce-success);
    }

    .contact-info-content {
        min-width: 0;
        flex: 1;
    }

    .contact-info-label {
        color: var(--ecommerce-text-muted);
        font-size: 11px;
        font-weight: 600;
        margin: 0 0 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .contact-info-value {
        color: var(--ecommerce-text);
        font-size: 14px;
        font-weight: 600;
        margin: 0;
        word-break: break-word;
        line-height: 1.8;
    }

    .contact-info-value.ltr {
        direction: ltr;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 640px) {
        .contact-single-header {
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .contact-single-header-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
        }

        .contact-single-header-icon svg {
            width: 18px;
            height: 18px;
        }

        .contact-single-header h1 {
            font-size: 16px;
        }

        .contact-info-item {
            padding: 12px;
            gap: 10px;
        }

        .contact-info-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
        }

        .contact-info-icon svg {
            width: 17px;
            height: 17px;
        }

        .contact-info-value {
            font-size: 13px;
        }
    }
</style>

<div class="w-full pt-4 mt-4 lg:mt-8">
    <div class="contact-single-card p-4 sm:p-6 lg:p-8">

        {{-- عنوان صفحه --}}
        <div class="contact-single-header">
            <div class="contact-single-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                </svg>
            </div>

            <div>
                <h1>جزئیات ارتباط با ما</h1>
                <p>مشاهده اطلاعات ثبت‌شده</p>
            </div>
        </div>

        {{-- اطلاعات --}}
        <div class="flex flex-col gap-4">

            {{-- عنوان --}}
            <div class="contact-info-item">
                <div class="contact-info-icon primary">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6h16M4 12h10M4 18h7" />
                    </svg>
                </div>

                <div class="contact-info-content">
                    <p class="contact-info-label">عنوان</p>
                    <p class="contact-info-value">
                        {{ $contactUs->title ?: '-' }}
                    </p>
                </div>
            </div>

            {{-- توضیحات --}}
            <div class="contact-info-item">
                <div class="contact-info-icon lavender">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 10h8M8 14h5m-8 7l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H6a3 3 0 00-3 3v12a3 3 0 003 3z" />
                    </svg>
                </div>

                <div class="contact-info-content">
                    <p class="contact-info-label">توضیحات</p>
                    <p class="contact-info-value" style="white-space: pre-line;">
                        {{ $contactUs->description ?: '-' }}
                    </p>
                </div>
            </div>

            {{-- شماره تماس --}}
            <div class="contact-info-item">
                <div class="contact-info-icon success">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 5a2 2 0 012-2h3l2 5-2 1.5a12 12 0 005.5 5.5L17 11l5 2v3a2 2 0 01-2 2A15 15 0 013 5z" />
                    </svg>
                </div>

                <div class="contact-info-content">
                    <p class="contact-info-label">شماره تماس</p>
                    <p class="contact-info-value ltr">
                        {{ $contactUs->phoneNumber ?: '-' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection