@extends('admin.app.dashboard')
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
        --ecommerce-shadow-lg: 0 12px 28px rgba(76, 107, 98, .16);
        --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);
        --ecommerce-focus-ring: rgba(76, 107, 98, .12);
    }

    /* ===== کارت اصلی ===== */
    .project-table-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 16px;
        box-shadow: var(--ecommerce-shadow-sm);
        transition: box-shadow 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    .project-table-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        z-index: 1;
    }
    .project-table-card:hover { box-shadow: var(--ecommerce-shadow-md); }

    /* ===== هدر جدول ===== */
    .project-table-header {
        background: var(--ecommerce-bg);
        border-bottom: 2px solid var(--ecommerce-border-light);
    }
    .project-table-header th {
        color: var(--ecommerce-text-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        text-align: right;
        white-space: nowrap;
    }

    /* ===== ردیف‌ها ===== */
    .project-table-row {
        border-bottom: 1px solid var(--ecommerce-border-light);
        transition: background 0.25s ease, transform 0.25s ease;
    }
    .project-table-row:hover {
        background: var(--ecommerce-primary-soft);
        transform: translateX(-4px);
    }
    .project-table-row:last-child { border-bottom: none; }
    .project-table-row td {
        padding: 12px 16px;
        color: var(--ecommerce-text);
        font-size: 13px;
        vertical-align: middle;
    }

    /* ===== بج دسته‌بندی ===== */
    .project-category-badge {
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

    /* ===== وضعیت ===== */
    .project-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
    }
    .project-status.active {
        background: var(--ecommerce-primary);
        color: #fff;
        box-shadow: var(--ecommerce-shadow-btn);
    }
    .project-status.inactive {
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-muted);
        border: 1px solid var(--ecommerce-border-input);
    }
    .project-status .dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .project-status.active .dot {
        background: #fff;
        animation: pulse-dot 2s infinite;
    }
    .project-status.inactive .dot { background: var(--ecommerce-text-muted); }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }

    /* ===== دکمه‌های اکشن ===== */
    .project-action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .project-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }
    .project-action-btn:hover { transform: translateY(-2px); }
    .project-action-btn:active { transform: translateY(0) scale(0.95); }

    .project-action-btn.view {
        color: var(--ecommerce-primary-dark);
        background: var(--ecommerce-primary-soft);
        border-color: var(--ecommerce-primary-muted);
    }
    .project-action-btn.view:hover {
        background: var(--ecommerce-primary);
        color: #fff;
        border-color: var(--ecommerce-primary);
        box-shadow: var(--ecommerce-shadow-btn);
    }

    .project-action-btn.edit {
        color: #fff;
        background: var(--ecommerce-primary);
        border-color: var(--ecommerce-primary);
        box-shadow: var(--ecommerce-shadow-btn);
    }
    .project-action-btn.edit:hover {
        background: var(--ecommerce-primary-dark);
        border-color: var(--ecommerce-primary-dark);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.40);
    }

    .project-action-btn.delete {
        color: var(--ecommerce-danger);
        background: var(--ecommerce-danger-soft);
        border-color: var(--ecommerce-danger-soft);
    }
    .project-action-btn.delete:hover {
        background: var(--ecommerce-danger);
        color: #fff;
        border-color: var(--ecommerce-danger);
        box-shadow: 0 4px 16px rgba(198, 93, 109, 0.25);
    }

    /* ===== شمارنده ===== */
    .project-counter {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text);
        font-size: 13px;
        font-weight: 700;
        padding: 6px 16px;
        border-radius: 50px;
        border: 1px solid var(--ecommerce-border-input);
    }

    /* ===== سرچ ===== */
    .project-search {
        background: var(--ecommerce-bg);
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 10px;
        padding: 10px 16px 10px 44px;
        color: var(--ecommerce-text);
        font-size: 14px;
        transition: all 0.3s ease;
        width: 100%;
        max-width: 300px;
        outline: none;
    }
    .project-search::placeholder { color: var(--ecommerce-text-placeholder); }
    .project-search:hover {
        background: var(--ecommerce-surface);
        border-color: var(--ecommerce-sage);
    }
    .project-search:focus {
        background: var(--ecommerce-surface);
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
    }

    .project-search-wrap { position: relative; }
    .project-search-wrap .search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ecommerce-text-muted);
    }

    /* ===== اسکرول ===== */
    .project-table-wrap {
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--ecommerce-primary) transparent;
    }
    .project-table-wrap::-webkit-scrollbar { height: 6px; }
    .project-table-wrap::-webkit-scrollbar-track { background: transparent; }
    .project-table-wrap::-webkit-scrollbar-thumb {
        background: var(--ecommerce-primary);
        border-radius: 10px;
    }
    .project-table-wrap::-webkit-scrollbar-thumb:hover {
        background: var(--ecommerce-primary-dark);
    }

    /* ===== خالی ===== */
    .project-empty {
        padding: 60px 20px;
        text-align: center;
    }
    .project-empty svg {
        width: 64px; height: 64px;
        fill: none;
        stroke: var(--ecommerce-sage);
        margin: 0 auto 16px;
    }
    .project-empty h3 {
        color: var(--ecommerce-text);
        font-size: 18px;
        font-weight: 600;
    }
    .project-empty p {
        color: var(--ecommerce-text-muted);
        font-size: 14px;
        margin-top: 4px;
    }

    /* ===== دکمه اضافه کردن ===== */
    .project-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--ecommerce-primary);
        color: #fff;
        border-radius: 14px;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        text-decoration: none;
        border: none;
        box-shadow: var(--ecommerce-shadow-btn);
        position: relative;
        overflow: hidden;
    }
    .project-add-btn::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
        transition: left 0.6s ease;
    }
    .project-add-btn:hover::before { left: 100%; }
    .project-add-btn:hover {
        background: var(--ecommerce-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.45);
        color: #fff;
    }
    .project-add-btn:active { transform: translateY(0) scale(0.97); }

    /* ===== تگ والد ===== */
    .project-parent-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
        background: var(--ecommerce-bg);
        color: var(--ecommerce-text-muted);
        border: 1px solid var(--ecommerce-border-input);
    }

    /* ===== فوتر جدول ===== */
    .project-table-footer {
        background: var(--ecommerce-bg);
        border-top: 1px solid var(--ecommerce-border-light);
        padding: 12px 16px;
    }

    /* ===== عناوین صفحه ===== */
    .story-page-title {
        color: var(--ecommerce-text);
        font-weight: 700;
    }

    .story-page-subtitle {
        color: var(--ecommerce-text-muted);
        font-size: 13px;
        margin-top: 4px;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
        .project-table-row td { padding: 10px 12px; font-size: 12px; }
        .project-table-header th { padding: 10px 12px; font-size: 10px; }
        .project-action-btn { padding: 5px 10px; font-size: 11px; }
        .project-action-btn span { display: none; }
        .project-search { max-width: 100%; font-size: 13px; }
        .project-counter { font-size: 12px; padding: 4px 12px; }
        .project-add-btn { padding: 8px 14px; font-size: 13px; }
    }
    @media (max-width: 480px) {
        .project-table-row td { padding: 8px 8px; font-size: 11px; }
        .project-table-header th { padding: 8px 8px; font-size: 9px; }
        .project-action-btn { padding: 4px 7px; font-size: 10px; }
    }
</style>

<div class="w-full">

    <!-- ===== هدر لیست ===== -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl story-page-title">لیست محتوای استوری</h2>
            <p class="story-page-subtitle">مدیریت محتوای استوری ها</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{route('story.create')}}" class="project-add-btn">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                محتوای جدید
            </a>
        </div>
    </div>

    <!-- ===== کارت جدول ===== -->
    <div class="project-table-card">

        <!-- ===== نوار جستجو ===== -->
        <div class="p-4 border-b" style="border-color: var(--ecommerce-border-light);">
            <div class="project-search-wrap">
                <svg class="search-icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchCategory" placeholder="جستجوی محتوا..." class="project-search">
            </div>
        </div>

        <!-- ===== جدول ===== -->
        <div class="project-table-wrap">
            <table class="w-full" id="categoryTable">
                <thead class="project-table-header">
                    <tr>
                        <th style="width:50px;">#</th>
                        <th>عنوان</th>
                        <th class="hidden md:table-cell">خلاصه</th>
                        <th class="hidden sm:table-cell">استوری</th>
                        <th class="hidden sm:table-cell">فورمت فایل</th>
                        <th class="text-center" style="min-width:140px;">عملیات</th>
                    </tr>
                </thead>
                <tbody id="categoryTableBody">
                    @forelse($stories as $story)
                    <tr class="project-table-row" data-id="{{$story->id}}" data-title="{{$story->title}}" data-slug="{{$story->slug}}">
                        <td>
                            <span class="project-category-badge">#{{$story->id}}</span>
                        </td>
                        <td>
                            <div class="font-semibold" style="color: var(--ecommerce-text);">{{$story->title}}</div>
                        </td>
                        <td class="hidden md:table-cell">
                            @if($story->summry)
                                <span class="text-sm" style="color: var(--ecommerce-text-secondary);">{{ $story->summry}}</span>
                            @else
                                <span class="text-xs" style="color: var(--ecommerce-text-muted);">—</span>
                            @endif
                        </td>
                        <td class="hidden sm:table-cell">
                            <span class="project-status inactive">
                                {{$story->main_story->title}}
                            </span>
                        </td>
                        <td class="hidden sm:table-cell r">
                            <span style="color: var(--ecommerce-text-muted);" class="text-lg">{{$story->format}}</span>
                        </td>

                        <td>
                            <div class="project-action-group">
                                <a href="{{route('story.edit',['story'=>$story->id])}}" class="project-action-btn edit" title="ویرایش دسته‌بندی">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    <span class="hidden sm:inline">ویرایش</span>
                                </a>
                                <a href="{{route('story.delete',['story'=>$story->id])}}" class="project-action-btn delete" title="حذف دسته‌بندی" onclick="return confirm('آیا از حذف دسته‌بندی «{{$story->title}}» مطمئن هستید؟')">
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
                        <td colspan="8">
                            <div class="project-empty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M4 7h16M4 12h16M4 17h10"/>
                                    <rect x="2" y="3" width="20" height="18" rx="2"/>
                                </svg>
                                <h3>هیچ دسته‌بندی‌ای یافت نشد</h3>
                                <p>برای شروع، روی دکمه «دسته‌بندی جدید» کلیک کنید</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== فوتر جدول ===== -->
        <div class="project-table-footer px-4 py-3 border-t" style="border-color: var(--ecommerce-border-light);">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs" style="color: var(--ecommerce-text-muted);">
                <span>آخرین بروزرسانی: <strong style="color: var(--ecommerce-text);">{{ now()->format('Y/m/d H:i') }}</strong></span>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchCategory');
        const table = document.getElementById('categoryTable');
        const rows = table.querySelectorAll('tbody tr');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();

                rows.forEach(row => {
                    const title = row.getAttribute('data-title')?.toLowerCase() || '';
                    const slug = row.getAttribute('data-slug')?.toLowerCase() || '';
                    const id = row.getAttribute('data-id') || '';

                    const match = title.includes(query) || slug.includes(query) || id.includes(query);
                    row.style.display = match ? '' : 'none';
                });
            });
        }
    });
</script>

@endsection