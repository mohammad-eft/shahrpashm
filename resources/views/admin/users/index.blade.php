@extends('admin.app.dashboard')
@section('title', 'شهرپشم | لیست کاربران')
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
    .users-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 20px;
        box-shadow: var(--ecommerce-shadow-sm);
        overflow: hidden;
        position: relative;
        transition: box-shadow .3s ease;
    }

    .users-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        z-index: 1;
    }

    .users-card:hover {
        box-shadow: var(--ecommerce-shadow-md);
    }

    /* ===== هدر کارت ===== */
    .users-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--ecommerce-border-light);
        background: linear-gradient(270deg, var(--ecommerce-primary-soft) 0%, var(--ecommerce-surface) 50%, var(--ecommerce-surface) 100%);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .users-header-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .users-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--ecommerce-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        box-shadow: 0 4px 12px rgba(76, 107, 98, 0.25);
        flex-shrink: 0;
    }

    .users-header-icon svg {
        fill: #fff;
        width: 20px;
        height: 20px;
    }

    .users-header h2 {
        color: var(--ecommerce-text);
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .users-header p {
        color: var(--ecommerce-text-muted);
        font-size: 12px;
        margin: 2px 0 0;
    }

    .users-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 50px;
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        font-size: 12px;
        font-weight: 700;
        border: 1px solid var(--ecommerce-primary-muted);
    }

    /* ===== نوار جستجو ===== */
    .users-search-wrap {
        padding: 18px 24px;
        border-bottom: 1px solid var(--ecommerce-border-light);
    }

    .users-search {
        position: relative;
        max-width: 420px;
        width: 100%;
    }

    .users-search input {
        width: 100%;
        padding: 11px 44px 11px 16px;
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 12px;
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text);
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .users-search input::placeholder {
        color: var(--ecommerce-text-placeholder);
    }

    .users-search input:hover {
        border-color: var(--ecommerce-sage);
    }

    .users-search input:focus {
        border-color: var(--ecommerce-primary);
        background: var(--ecommerce-surface);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
    }

    .users-search svg {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: var(--ecommerce-text-muted);
        pointer-events: none;
    }

    /* ===== جدول ===== */
    .users-table-wrap {
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--ecommerce-primary) transparent;
    }

    .users-table-wrap::-webkit-scrollbar {
        height: 6px;
    }

    .users-table-wrap::-webkit-scrollbar-track {
        background: transparent;
    }

    .users-table-wrap::-webkit-scrollbar-thumb {
        background: var(--ecommerce-primary);
        border-radius: 10px;
    }

    .users-table {
        width: 100%;
        min-width: 720px;
    }

    .users-table-head {
        display: grid;
        grid-template-columns: 60px 2fr 2fr 1fr 2fr;
        background: var(--ecommerce-bg);
        border-bottom: 1px solid var(--ecommerce-border-light);
    }

    .users-table-head > div {
        padding: 14px 16px;
        text-align: center;
        font-size: 11px;
        font-weight: 700;
        color: var(--ecommerce-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .users-table-row {
        display: grid;
        grid-template-columns: 60px 2fr 2fr 1fr 2fr;
        align-items: center;
        border-bottom: 1px solid var(--ecommerce-border-light);
        transition: background .2s;
    }

    .users-table-row:last-child {
        border-bottom: none;
    }

    .users-table-row:hover {
        background: var(--ecommerce-primary-soft);
    }

    .users-table-row > div {
        padding: 12px 16px;
        font-size: 13px;
        color: var(--ecommerce-text);
        text-align: center;
    }

    /* ===== ردیف ===== */
    .user-index {
        font-size: 12px;
        font-weight: 700;
        color: var(--ecommerce-text-muted);
    }

    /* ===== اطلاعات کاربر ===== */
    .user-cell {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
        border: 1px solid var(--ecommerce-primary-muted);
    }

    .user-name {
        font-weight: 600;
        color: var(--ecommerce-text);
    }

    .user-phone {
        direction: ltr;
        font-variant-numeric: tabular-nums;
        color: var(--ecommerce-text-secondary);
    }

    .user-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        border: 1px solid var(--ecommerce-primary-muted);
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* ===== دکمه‌های عملیات ===== */
    .user-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .user-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all .2s ease;
        white-space: nowrap;
    }

    .user-action-btn:hover {
        transform: translateY(-2px);
    }

    .user-action-btn:active {
        transform: translateY(0) scale(0.95);
    }

    .user-action-btn svg {
        width: 14px;
        height: 14px;
        fill: currentColor;
    }

    .user-action-btn.view {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        border-color: var(--ecommerce-primary-muted);
    }

    .user-action-btn.view:hover {
        background: var(--ecommerce-primary);
        color: #fff;
        border-color: var(--ecommerce-primary);
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.25);
    }

    .user-action-btn.edit {
        background: var(--ecommerce-primary);
        color: #fff;
        border-color: var(--ecommerce-primary);
        box-shadow: var(--ecommerce-shadow-btn);
    }

    .user-action-btn.edit:hover {
        background: var(--ecommerce-primary-dark);
        border-color: var(--ecommerce-primary-dark);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.35);
    }

    .user-action-btn.delete {
        background: var(--ecommerce-danger-soft);
        color: var(--ecommerce-danger);
        border-color: var(--ecommerce-danger-soft);
    }

    .user-action-btn.delete:hover {
        background: var(--ecommerce-danger);
        color: #fff;
        border-color: var(--ecommerce-danger);
        box-shadow: 0 4px 16px rgba(198, 93, 109, 0.25);
    }

    /* ===== حالت خالی ===== */
    .users-empty {
        padding: 60px 20px;
        text-align: center;
    }

    .users-empty svg {
        width: 64px;
        height: 64px;
        fill: var(--ecommerce-sage);
        margin: 0 auto 16px;
    }

    .users-empty h3 {
        color: var(--ecommerce-text);
        font-size: 16px;
        font-weight: 600;
    }

    .users-empty p {
        color: var(--ecommerce-text-muted);
        font-size: 13px;
        margin-top: 4px;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 640px) {
        .users-header {
            padding: 16px;
        }

        .users-header h2 {
            font-size: 16px;
        }

        .users-header-icon {
            width: 38px;
            height: 38px;
        }

        .users-search-wrap {
            padding: 14px 16px;
        }

        .users-table-row > div,
        .users-table-head > div {
            padding: 10px 10px;
            font-size: 12px;
        }

        .user-action-btn {
            padding: 6px 9px;
            font-size: 11px;
        }
    }
</style>

<div class="w-full flex flex-col pb-4">
    <div class="users-card">

        {{-- هدر --}}
        <div class="users-header">
            <div class="users-header-title">
                <span class="users-header-icon">
                    <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                        <path d="M256 0a256 256 0 1 1 0 512A256 256 0 1 1 256 0zM112 256a32 32 0 1 0 64 0 32 32 0 1 0-64 0zm128 0a32 32 0 1 0 64 0 32 32 0 1 0-64 0zm160 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
                    </svg>
                </span>
                <div>
                    <h2>لیست کاربران</h2>
                    <p>مدیریت کاربران ثبت‌شده در فروشگاه</p>
                </div>
            </div>
            <span class="users-count-badge">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                {{ count($users) }} کاربر
            </span>
        </div>

        {{-- نوار جستجو --}}
        <div class="users-search-wrap">
            <div class="users-search">
                <input
                    type="text"
                    id="userSearch"
                    placeholder="جستجو بر اساس نام یا شماره تلفن..."
                >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m21 21-4.35-4.35M19 10.5a8.5 8.5 0 1 1-17 0 8.5 8.5 0 0 1 17 0Z" />
                </svg>
            </div>
        </div>

        {{-- جدول --}}
        <div class="users-table-wrap">
            <div class="users-table">

                {{-- سر جدول --}}
                <div class="users-table-head">
                    <div>ردیف</div>
                    <div>نام</div>
                    <div>شماره تلفن</div>
                    <div>نقش</div>
                    <div>عملیات</div>
                </div>

                {{-- ردیف‌ها --}}
                @php $i = 1; @endphp
                @forelse ($users as $user)
                    <div class="users-table-row user-row">

                        {{-- ردیف --}}
                        <div class="user-index">{{ $i }}</div>

                        {{-- نام --}}
                        <div>
                            <div class="user-cell">
                                <span class="user-avatar">
                                    @if($user->name)
                                        {{ mb_substr($user->name, 0, 1) }}
                                    @else
                                        ?
                                    @endif
                                </span>
                                <span class="user-name">
                                    @if($user->name && $user->family)
                                        {{ $user->name }} {{ $user->family }}
                                    @else
                                        کاربر عادی
                                    @endif
                                </span>
                            </div>
                        </div>

                        {{-- شماره تلفن --}}
                        <div class="user-phone">
                            {{ $user->phoneNumber ?: '—' }}
                        </div>

                        {{-- نقش --}}
                        <div>
                            <span class="user-role-badge">
                                {{ $user->roles[0]->fa_title ?? '—' }}
                            </span>
                        </div>

                        {{-- عملیات --}}
                        <div>
                            <div class="user-actions">
                                @can('access',['single_user'])
                                    <a href="{{ route('user.show', [$user]) }}"
                                        class="user-action-btn view"
                                        title="مشاهده">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                            <path d="M288 80c-65.2 0-118.8 29.6-159.9 67.7C89.6 183.5 63 226 49.4 256c13.6 30 40.2 72.5 78.6 108.3C169.2 402.4 222.8 432 288 432s118.8-29.6 159.9-67.7C486.4 328.5 513 286 526.6 256c-13.6-30-40.2-72.5-78.6-108.3C406.8 109.6 353.2 80 288 80zM95.4 112.6C142.5 68.8 207.2 32 288 32s145.5 36.8 192.6 80.6c46.8 43.5 78.1 95.4 93 131.1c3.3 7.9 3.3 16.7 0 24.6c-14.9 35.7-46.2 87.7-93 131.1C433.5 443.2 368.8 480 288 480s-145.5-36.8-192.6-80.6C48.6 356 17.3 304 2.5 268.3c-3.3-7.9-3.3-16.7 0-24.6C17.3 208 48.6 156 95.4 112.6zM288 336c44.2 0 80-35.8 80-80s-35.8-80-80-80c-.7 0-1.3 0-2 0c1.3 5.1 2 10.5 2 16c0 35.3-28.7 64-64 64c-5.5 0-10.9-.7-16-2c0 .7 0 1.3 0 2c0 44.2 35.8 80 80 80zm0-208a128 128 0 1 1 0 256 128 128 0 1 1 0-256z" />
                                        </svg>
                                        <span>مشاهده</span>
                                    </a>
                                @endcan
                                @can('access',['edit_user'])
                                    <a href="{{ route('user.edit', [$user]) }}"
                                        class="user-action-btn edit"
                                        title="ویرایش">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1 377.9 88 407 58.9c9.4-9.4 24.6-9.4 33.9 0zM209.8 256.2L344 121.9 390.1 168 255.8 302.2c-2.9 2.9-6.5 5-10.4 6.1l-58.5 16.7 16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4zM373.1 25L175.8 222.2c-8.7 8.7-15 19.4-18.3 31.1l-28.6 100c-2.4 8.4-.1 17.4 6.1 23.6s15.2 8.5 23.6 6.1l100-28.6c11.8-3.4 22.5-9.7 31.1-18.3L487 138.9c28.1-28.1 28.1-73.7 0-101.8L474.9 25C446.8-3.1 401.2-3.1 373.1 25zM88 64C39.4 64 0 103.4 0 152V424c0 48.6 39.4 88 88 88H360c48.6 0 88-39.4 88-88V312c0-13.3-10.7-24-24-24s-24 10.7-24 24V424c0 22.1-17.9 40-40 40H88c-22.1 0-40-17.9-40-40V152c0-22.1 17.9-40 40-40H200c13.3 0 24-10.7 24-24s-10.7-24-24-24H88z" />
                                        </svg>
                                        <span>ویرایش</span>
                                    </a>
                                @endcan
                                @can('access',['delete_user'])
                                    <a href="{{ route('user.delete', [$user]) }}"
                                        class="user-action-btn delete"
                                        title="حذف"
                                        onclick="return confirm('آیا از حذف کاربر «{{ $user->name }} {{ $user->family }}» مطمئن هستید؟')">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80zm80 64V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16z" />
                                        </svg>
                                        <span>حذف</span>
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    @php $i++; @endphp
                @empty
                    <div class="users-empty">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                            <path d="M4 7h16M4 12h16M4 17h10"/>
                            <rect x="2" y="3" width="20" height="18" rx="2"/>
                        </svg>
                        <h3>هیچ کاربری یافت نشد</h3>
                        <p>هنوز کاربری در سیستم ثبت نشده است</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('userSearch').addEventListener('input', function () {
        let searchValue = this.value.trim().toLowerCase();

        document.querySelectorAll('.user-row').forEach(function (row) {
            let userName = row.children[1].innerText.toLowerCase();
            let userPhone = row.children[2].innerText.toLowerCase();

            if (userName.includes(searchValue) || userPhone.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

@endsection