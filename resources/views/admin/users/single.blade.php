@extends('admin.app.dashboard')

@section('title', 'شهرپشم | حساب کاربری')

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
    .account-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 20px;
        box-shadow: var(--ecommerce-shadow-sm);
        overflow: hidden;
        position: relative;
        transition: box-shadow .3s ease;
    }

    .account-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        z-index: 1;
    }

    .account-card:hover {
        box-shadow: var(--ecommerce-shadow-md);
    }

    /* ===== هدر کارت ===== */
    .account-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--ecommerce-border-light);
        margin-bottom: 22px;
    }

    .account-header-icon {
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

    .account-header-icon svg {
        width: 24px;
        height: 24px;
    }

    .account-header h1 {
        color: var(--ecommerce-text);
        font-size: 18px;
        font-weight: 800;
        margin: 0;
    }

    .account-header p {
        color: var(--ecommerce-text-muted);
        font-size: 12px;
        margin: 4px 0 0;
    }

    /* ===== گرید اطلاعات ===== */
    .account-info-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
    }

    @media (min-width: 640px) {
        .account-info-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    /* ===== آیتم اطلاعات ===== */
    .account-info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        border-radius: 14px;
        background: var(--ecommerce-bg);
        border: 1px solid var(--ecommerce-border-light);
        transition: all 0.25s ease;
    }

    .account-info-item:hover {
        border-color: var(--ecommerce-sage);
        background: var(--ecommerce-surface);
        box-shadow: var(--ecommerce-shadow-sm);
        transform: translateY(-1px);
    }

    .account-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .account-info-icon svg {
        width: 20px;
        height: 20px;
    }

    /* رنگ‌های آیکون */
    .account-info-icon.primary {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary);
    }

    .account-info-icon.success {
        background: var(--ecommerce-success-bg);
        color: var(--ecommerce-success);
    }

    .account-info-icon.accent {
        background: var(--ecommerce-accent-soft);
        color: var(--ecommerce-accent);
    }

    .account-info-icon.lavender {
        background: var(--ecommerce-lavender-soft);
        color: var(--ecommerce-lavender);
    }

    .account-info-content {
        min-width: 0;
        flex: 1;
    }

    .account-info-label {
        color: var(--ecommerce-text-muted);
        font-size: 11px;
        font-weight: 600;
        margin: 0 0 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .account-info-value {
        color: var(--ecommerce-text);
        font-size: 14px;
        font-weight: 600;
        margin: 0;
        word-break: break-word;
    }

    .account-info-value.ltr {
        direction: ltr;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .account-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 999px;
        background: var(--ecommerce-lavender-soft);
        color: var(--ecommerce-lavender);
        border: 1px solid rgba(180, 160, 212, 0.30);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 480px) {
        .account-header-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
        }

        .account-header-icon svg {
            width: 20px;
            height: 20px;
        }

        .account-header h1 {
            font-size: 16px;
        }

        .account-info-item {
            padding: 12px;
            gap: 10px;
        }

        .account-info-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
        }

        .account-info-icon svg {
            width: 17px;
            height: 17px;
        }

        .account-info-value {
            font-size: 13px;
        }
    }
</style>

<div class="w-full py-4 lg:py-8">
    <div class="account-card p-4 sm:p-6 lg:p-8">

        {{-- عنوان --}}
        <div class="account-header">
            <div class="account-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20 21a8 8 0 00-16 0" />
                    <circle cx="12" cy="8" r="4" />
                </svg>
            </div>

            <div>
                <h1>حساب کاربری</h1>
                <p>اطلاعات و مشخصات حساب شما</p>
            </div>
        </div>

        {{-- اطلاعات کاربر --}}
        <div class="account-info-grid">

            {{-- نام کامل --}}
            <div class="account-info-item">
                <div class="account-info-icon primary">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 21a7 7 0 0114 0" />
                    </svg>
                </div>

                <div class="account-info-content">
                    <p class="account-info-label">نام کامل</p>
                    <p class="account-info-value">
                        {{ trim(($user->name ?? '') . ' ' . ($user->family ?? '')) ?: '-' }}
                    </p>
                </div>
            </div>

            {{-- شماره تلفن --}}
            <div class="account-info-item">
                <div class="account-info-icon success">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 5a2 2 0 012-2h3l2 5-2 1.5a12 12 0 005.5 5.5L15 13l5 2v3a2 2 0 01-2 2A15 15 0 013 5z" />
                    </svg>
                </div>

                <div class="account-info-content">
                    <p class="account-info-label">شماره تلفن</p>
                    <p class="account-info-value ltr">
                        {{ $user->phoneNumber ?: '-' }}
                    </p>
                </div>
            </div>

            {{-- ایمیل --}}
            <div class="account-info-item">
                <div class="account-info-icon accent">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 7l9 7 9-7" />
                    </svg>
                </div>

                <div class="account-info-content">
                    <p class="account-info-label">ایمیل</p>
                    <p class="account-info-value">
                        {{ $user->email ?: '-' }}
                    </p>
                </div>
            </div>

            {{-- نقش --}}
            <div class="account-info-item">
                <div class="account-info-icon lavender">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4" />
                    </svg>
                </div>

                <div class="account-info-content">
                    <p class="account-info-label">نقش کاربری</p>
                    <p class="account-info-value">
                        <span class="account-role-badge">
                            {{ $user->roles[0]->fa_title ?? '-' }}
                        </span>
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection