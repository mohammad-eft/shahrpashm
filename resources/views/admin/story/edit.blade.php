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
        --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);
        --ecommerce-focus-ring: rgba(76, 107, 98, .12);
    }

    .story-edit-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 16px;
        box-shadow: var(--ecommerce-shadow-sm);
        overflow: hidden;
    }

    .story-edit-card .top-bar {
        height: 6px;
        background: linear-gradient(90deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
    }

    .story-btn-primary {
        background: var(--ecommerce-primary);
        color: #fff;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        padding: 12px 24px;
        transition: background .2s, transform .2s;
        box-shadow: var(--ecommerce-shadow-btn);
        cursor: pointer;
        border: none;
    }

    .story-btn-primary:hover {
        background: var(--ecommerce-primary-dark);
        transform: translateY(-1px);
    }

    .story-btn-ghost {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border-input);
        color: var(--ecommerce-text-secondary);
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        padding: 12px 24px;
        transition: background .2s;
        cursor: pointer;
    }

    .story-btn-ghost:hover {
        background: var(--ecommerce-bg);
    }

    /* ===== دکمه ذخیره (بهبودیافته) ===== */
    .story-btn-save {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 32px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: -0.2px;
        cursor: pointer;
        overflow: hidden;
        box-shadow:
            0 6px 18px rgba(76, 107, 98, 0.35),
            inset 0 1px 0 rgba(255, 255, 255, 0.15);
        transition:
            transform .25s cubic-bezier(0.34, 1.56, 0.64, 1),
            box-shadow .25s ease,
            background .25s ease;
    }

    /* افکت درخشش عبوری */
    .story-btn-save::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent 0%,
            rgba(255, 255, 255, 0.35) 50%,
            transparent 100%
        );
        transition: left .7s ease;
        pointer-events: none;
    }

    .story-btn-save:hover::before {
        left: 100%;
    }

    .story-btn-save:hover {
        transform: translateY(-3px);
        box-shadow:
            0 12px 28px rgba(76, 107, 98, 0.45),
            inset 0 1px 0 rgba(255, 255, 255, 0.20);
    }

    .story-btn-save:active {
        transform: translateY(-1px) scale(0.97);
        box-shadow:
            0 4px 12px rgba(76, 107, 98, 0.35),
            inset 0 1px 0 rgba(255, 255, 255, 0.10);
    }

    .story-btn-save:focus-visible {
        outline: none;
        box-shadow:
            0 0 0 3px var(--ecommerce-focus-ring),
            0 6px 18px rgba(76, 107, 98, 0.35);
    }

    .story-btn-save svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        transition: transform .3s ease;
    }

    .story-btn-save:hover svg {
        transform: rotate(-8deg) scale(1.05);
    }

    .story-btn-save .label {
        position: relative;
        z-index: 1;
    }

    /* حالت لودینگ */
    .story-btn-save.is-loading {
        pointer-events: none;
        opacity: 0.85;
    }

    .story-btn-save.is-loading .label,
    .story-btn-save.is-loading svg {
        opacity: 0;
    }

    .story-btn-save.is-loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        margin: -10px 0 0 -10px;
        border: 2.5px solid rgba(255, 255, 255, 0.35);
        border-top-color: #fff;
        border-radius: 50%;
        animation: story-spin 0.8s linear infinite;
    }

    @keyframes story-spin {
        to { transform: rotate(360deg); }
    }

    .story-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--ecommerce-text);
        margin-bottom: 8px;
    }

    .story-input {
        width: 100%;
        height: 48px;
        padding: 0 16px;
        border-radius: 12px;
        border: 1px solid var(--ecommerce-border-input);
        background: var(--ecommerce-bg);
        font-size: 14px;
        color: var(--ecommerce-text-secondary);
        outline: none;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .story-input:focus {
        background: var(--ecommerce-surface);
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
    }

    .story-input::placeholder {
        color: var(--ecommerce-text-placeholder);
    }

    .story-textarea {
        width: 100%;
        padding: 16px;
        border-radius: 12px;
        border: 1px solid var(--ecommerce-border-input);
        background: var(--ecommerce-bg);
        font-size: 14px;
        color: var(--ecommerce-text-secondary);
        outline: none;
        resize: none;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .story-textarea:focus {
        background: var(--ecommerce-surface);
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
    }

    .story-file-drop {
        border: 2px dashed var(--ecommerce-border-dashed);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        background: var(--ecommerce-bg);
        transition: border-color .2s, background .2s;
        cursor: pointer;
    }

    .story-file-drop:hover {
        border-color: var(--ecommerce-sage);
    }

    .story-error-box {
        border-radius: 12px;
        border: 1px solid var(--ecommerce-danger-soft);
        background: var(--ecommerce-danger-soft);
        padding: 16px;
        font-size: 13px;
        color: var(--ecommerce-danger);
    }

    .story-error-text {
        font-size: 11px;
        color: var(--ecommerce-error);
        margin-top: 8px;
    }

    .story-hint {
        font-size: 11px;
        color: var(--ecommerce-text-muted);
        margin-top: 8px;
        line-height: 1.9;
    }

    .story-divider {
        border-top: 1px solid var(--ecommerce-border-light);
    }

    .story-page-title {
        color: var(--ecommerce-text);
        font-weight: 700;
    }

    .story-page-subtitle {
        color: var(--ecommerce-text-muted);
        font-size: 13px;
        margin-top: 8px;
    }
</style>

<div class="w-full p-5 md:p-7" style="background-color: var(--ecommerce-bg);" dir="rtl">

    <!-- عنوان صفحه -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-7">
        <div>
            <h2 class="text-xl story-page-title">
                ویرایش استوری
            </h2>
            <p class="story-page-subtitle">
                مدیریت و ویرایش اطلاعات استوری
            </p>
        </div>

        <a href="{{ route('story.index') }}"
           class="story-btn-primary inline-block">
            بازگشت به لیست
        </a>
    </div>

    <!-- فرم -->
    <div class="story-edit-card">

        <div class="top-bar"></div>

        <form action="{{ route('story.update') }}" method="post"
              class="p-5 md:p-8" enctype="multipart/form-data"
              id="storyEditForm">

            @csrf

            <input type="hidden" name="id" value="{{ $story->id }}">

            {{-- نمایش خطاهای ولیدیشن --}}
            @if ($errors->any())
                <div class="mb-6 story-error-box">
                    <ul class="list-disc pr-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- عنوان -->
                <div>
                    <label class="story-label">
                        عنوان محتوا
                    </label>

                    <input
                        value="{{ old('title', $story->title) }}"
                        name="title"
                        type="text"
                        maxlength="255"
                        placeholder="عنوان استوری را وارد کنید"
                        class="story-input">

                    @error('title')
                        <p class="story-error-text">{{ $message }}</p>
                    @enderror
                </div>

                <!-- استوری اصلی -->
                <div>
                    <label class="story-label">
                        وضعیت نمایش
                    </label>

                    <select
                        name="main_story_id"
                        class="story-input">

                        <option value="" disabled>یک استوری انتخاب کنید</option>

                        @foreach($main_stories as $stories)
                            <option
                                value="{{ $stories->id }}"
                                {{ old('main_story_id', $story->main_story_id) == $stories->id ? 'selected' : '' }}>
                                {{ $stories->title }}
                            </option>
                        @endforeach

                    </select>

                    @error('main_story_id')
                        <p class="story-error-text">{{ $message }}</p>
                    @enderror
                </div>

                <!-- توضیحات -->
                <div class="md:col-span-2">
                    <label class="story-label">
                        کپشن
                    </label>

                    <textarea
                        name="summry"
                        rows="4"
                        placeholder="توضیحات استوری را وارد کنید..."
                        class="story-textarea">{{ old('summry', $story->summry) }}</textarea>

                    @error('summry')
                        <p class="story-error-text">{{ $message }}</p>
                    @enderror
                </div>

                <!-- فایل استوری -->
                <div >
                    <label class="story-label" >
                        تصویر یا ویدیو
                    </label>

                    <div class="story-file-drop" >
                        <div class="media-input-wrap">
                            <input
                                id="mediaBox"
                                name="file"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,.mp4,image/jpeg,image/png,image/webp,video/mp4"
                                class="media-input"
                            >
                            <span class="media-input-placeholder">برای آپلود مدیا کلیک کنید</span>
                        </div>

                        <p class="story-hint">
                            فرمت‌های مجاز: JPG، JPEG، PNG، WEBP و MP4
                            <br>
                            حداکثر حجم: ۳۰ مگابایت
                        </p>
                    </div>

                    @error('file')
                        <p class="story-error-text">{{ $message }}</p>
                    @enderror

                    <p class="story-hint">
                        در صورت انتخاب نکردن فایل جدید، فایل فعلی حفظ می‌شود.
                    </p>
                </div>

            </div>

            <!-- دکمه ها -->
            <div class="flex flex-wrap justify-end gap-3 mt-8 pt-6 story-divider">

                <a href="{{ route('story.index') }}" class="story-btn-ghost">
                    انصراف
                </a>

                <button type="submit" class="story-btn-save" id="saveStoryBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <span class="label">ذخیره تغییرات</span>
                </button>

            </div>

        </form>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('storyEditForm');
        const saveBtn = document.getElementById('saveStoryBtn');

        if (!form || !saveBtn) return;

        form.addEventListener('submit', function () {
            saveBtn.classList.add('is-loading');
            const label = saveBtn.querySelector('.label');
            if (label) label.textContent = 'در حال ذخیره...';
        });
    })();
</script>

@endsection