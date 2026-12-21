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

    .vafadar-user-card {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 20px;
        padding: 0;
        box-shadow: var(--ecommerce-shadow-sm);
        transition: box-shadow 0.3s ease;
        max-width: 100%;
        margin: 0 auto;
        overflow: hidden;
        position: relative;
    }

    .vafadar-user-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        z-index: 1;
    }

    .vafadar-user-card:hover {
        box-shadow: var(--ecommerce-shadow-md);
    }

    .vafadar-form-header {
        background: var(--ecommerce-primary-dark);
        padding: 24px 32px;
        position: relative;
        overflow: hidden;
    }

    .vafadar-form-header::after {
        content: '';
        position: absolute;
        top: -40px; left: -40px;
        width: 160px; height: 160px;
        background: radial-gradient(circle, rgba(149, 173, 162, 0.35) 0%, transparent 70%);
        pointer-events: none;
    }

    .vafadar-form-header h2 {
        color: #fff;
        font-size: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 14px;
        position: relative;
        z-index: 1;
        margin: 0;
    }

    .vafadar-form-header .header-icon {
        width: 46px; height: 46px;
        background: var(--ecommerce-primary);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        box-shadow: 0 6px 20px rgba(76, 107, 98, 0.35);
        flex-shrink: 0;
    }

    .vafadar-form-header .header-icon svg {
        stroke: #fff !important;
    }

    .vafadar-form-header p {
        color: rgba(255, 255, 255, 0.65) !important;
        font-size: 14px;
        margin-top: 4px;
        margin-right: 60px;
    }

    .vafadar-user-card > form {
        padding: 28px 32px 0;
    }

    .vafadar-label {
        color: var(--ecommerce-text);
        font-size: 13px;
        font-weight: 600;
        display: block;
        margin-bottom: 6px;
        padding-right: 4px;
    }

    .vafadar-label::after {
        content: '';
        display: inline-block;
        width: 5px; height: 5px;
        background: var(--ecommerce-primary);
        border-radius: 50%;
        margin-right: 6px;
        vertical-align: middle;
        opacity: 0.8;
    }

    .vafadar-input {
        width: 100%;
        padding: 12px 16px;
        background: var(--ecommerce-bg);
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 10px;
        color: var(--ecommerce-text);
        font-size: 14px;
        transition: all 0.25s ease;
        outline: none;
    }

    .vafadar-input::placeholder {
        color: var(--ecommerce-text-placeholder);
        font-size: 13px;
    }

    .vafadar-input:hover {
        background: var(--ecommerce-surface);
        border-color: var(--ecommerce-sage);
    }

    .vafadar-input:focus {
        background: var(--ecommerce-surface);
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
    }

    .vafadar-select {
        width: 100%;
        padding: 12px 16px;
        background: var(--ecommerce-bg);
        border: 1.5px solid var(--ecommerce-border-input);
        border-radius: 10px;
        color: var(--ecommerce-text);
        font-size: 14px;
        transition: all 0.25s ease;
        outline: none;
        cursor: pointer;
    }

    .vafadar-select:hover {
        background: var(--ecommerce-surface);
        border-color: var(--ecommerce-sage);
    }

    .vafadar-select:focus {
        background: var(--ecommerce-surface);
        border-color: var(--ecommerce-primary);
        box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
    }

    .vafadar-submit-btn {
        width: 100%;
        padding: 15px;
        background: var(--ecommerce-primary);
        border: none;
        border-radius: 14px;
        color: #fff;
        font-size: 16px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: var(--ecommerce-shadow-btn);
        position: relative;
        overflow: hidden;
        letter-spacing: -0.2px;
    }

    .vafadar-submit-btn::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
        transition: left 0.6s ease;
    }

    .vafadar-submit-btn:hover::before {
        left: 100%;
    }

    .vafadar-submit-btn:hover {
        background: var(--ecommerce-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 10px 32px rgba(76, 107, 98, 0.45);
    }

    .vafadar-submit-btn:active {
        transform: translateY(0) scale(0.98);
    }

    .vafadar-error-box {
        border-radius: 10px;
        border: 1px solid var(--ecommerce-danger-soft);
        background: var(--ecommerce-danger-soft);
        padding: 16px;
        font-size: 13px;
        color: var(--ecommerce-danger);
    }

    .vafadar-error-text {
        font-size: 11px;
        color: var(--ecommerce-error);
        margin-top: 4px;
    }

    .vafadar-hint {
        font-size: 11px;
        color: var(--ecommerce-text-muted);
        margin-top: 8px;
        line-height: 1.9;
    }

    .vafadar-footer {
        text-align: center;
        padding: 20px 32px 24px;
        color: var(--ecommerce-text-muted);
        font-size: 12px;
        border-top: 1px solid var(--ecommerce-border-light);
        margin-top: 24px;
    }

    .vafadar-toast {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        border: 1px solid var(--ecommerce-border-soft);
        border-radius: 12px;
        box-shadow: var(--ecommerce-shadow-md);
    }

    @media (max-width: 640px) {
        .vafadar-form-header { padding: 20px; }
        .vafadar-form-header h2 { font-size: 18px; }
        .vafadar-form-header p { margin-right: 0; }
        .vafadar-user-card > form { padding: 22px 20px 0; }
        .vafadar-footer { padding: 16px 20px 20px; }
        .vafadar-input, .vafadar-select { padding: 10px 14px; font-size: 13px; }
        .vafadar-submit-btn { padding: 13px; font-size: 14px; }
    }

    @media (max-width: 480px) {
        .vafadar-form-header { padding: 16px; }
        .vafadar-form-header h2 { font-size: 16px; }
        .vafadar-form-header .header-icon { width: 38px; height: 38px; }
        .vafadar-user-card > form { padding: 16px 14px 0; }
        .vafadar-footer { padding: 14px 14px 16px; }
        .vafadar-input, .vafadar-select { padding: 9px 12px; font-size: 12px; }
        .vafadar-submit-btn { padding: 12px; font-size: 14px; }
    }

    /* ===== Upload field ===== */
    .story-upload {
        position: relative;
        display: block;
        width: 100%;
        min-height: 174px;
        padding: 22px;
        border: 1.5px dashed var(--ecommerce-border-dashed, #D8D0C5);
        border-radius: 16px;
        background: linear-gradient(145deg, #FBFCFA 0%, #F4F7F4 100%);
        text-align: center;
        cursor: pointer;
        transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
        overflow: hidden;
    }
    .story-upload:hover,
    .story-upload.is-dragover {
        border-color: var(--ecommerce-primary, #4C6B62);
        background: #EDF3EF;
        box-shadow: 0 0 0 4px rgba(76,107,98,.08);
    }
    .story-upload input[type="file"] {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0,0,0,0);
        white-space: nowrap;
        border: 0;
    }
    .story-upload-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--ecommerce-primary, #4C6B62);
        background: #E5EEE8;
        border-radius: 14px;
    }
    .story-upload-title {
        display: block;
        color: var(--ecommerce-text, #344B43);
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
    }
    .story-upload-subtitle {
        display: block;
        color: var(--ecommerce-text-muted, #87978F);
        font-size: 12px;
        line-height: 1.8;
    }
    .story-upload-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 12px;
        padding: 8px 16px;
        border-radius: 9px;
        background: var(--ecommerce-primary, #4C6B62);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }
    .story-upload-filename {
        display: none;
        margin: 12px auto 0;
        max-width: 100%;
        padding: 8px 12px;
        border-radius: 9px;
        background: #fff;
        border: 1px solid var(--ecommerce-border-soft, #DCE8DF);
        color: var(--ecommerce-text-secondary, #465F56);
        font-size: 12px;
        overflow-wrap: anywhere;
    }
    .story-upload-filename.is-visible { display: block; }
    .story-upload-hint {
        margin-top: 9px;
        color: var(--ecommerce-text-muted, #87978F);
        font-size: 11px;
        line-height: 1.9;
    }
    @media (max-width: 480px) {
        .story-upload { min-height: 158px; padding: 18px 12px; }
    }

</style>

<div class="w-full flex justify-center py-6 px-4">
    <div class="vafadar-user-card w-full">

        @if(session('message'))
            <div id="messagee" class="vafadar-toast py-5 px-8 mx-8 fixed top-5 left-10 z-40 flex justify-center items-center transition-all duration-300">
                <span class="font-bold text-sm" style="color: var(--ecommerce-primary-dark);">{{ session('message') }}</span>
            </div>
        @endif

        <!-- ===== هدر ===== -->
        <div class="vafadar-form-header">
            <h2>
                <span class="header-icon">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M20 7h-4.5L15 4h-6L8.5 7H4v11h16V7z"/>
                        <circle cx="9" cy="13" r="2"/>
                        <circle cx="15" cy="13" r="2"/>
                        <path d="M9 13h6"/>
                    </svg>
                </span>
                ایجاد استوری جدید
            </h2>
            <p class="text-sm mt-1 mr-12" style="color: rgba(255,255,255,.65);">اطلاعات محتوای استوری را وارد کنید</p>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{ route('story.store') }}" method="post" class="flex flex-col sm:grid sm:grid-cols-2 gap-2" enctype="multipart/form-data">
            @csrf

            {{-- نمایش خطاهای ولیدیشن --}}
            @if ($errors->any())
                <div class="sm:col-span-2 vafadar-error-box">
                    <ul class="list-disc pr-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- عنوان -->
            <div class="mb-4">
                <label class="vafadar-label">عنوان</label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="عنوان خود را وارد کنید"
                    class="vafadar-input"
                    maxlength="255"
                >
                @error('title')
                    <p class="vafadar-error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- کپشن -->
            <div class="mb-4">
                <label class="vafadar-label">کپشن</label>
                <input
                    type="text"
                    name="summry"
                    value="{{ old('summry') }}"
                    placeholder="کپشن خود را وارد کنید"
                    class="vafadar-input"
                >
                @error('summry')
                    <p class="vafadar-error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- عکس یا ویدیو -->
            <div class="mb-4">
                <label class="vafadar-label">عکس یا ویدیو</label>
                <label class="story-upload" for="story-upload-file">
                    <input
                        id="story-upload-file"
                        type="file"
                        name="img"
                        accept=".jpg,.jpeg,.png,.webp,.mp4,image/jpeg,image/png,image/webp,video/mp4"
                        required
                    >
                    <span class="story-upload-icon" aria-hidden="true">
                        <svg width="25" height="25" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5z"/><path d="m10 8 6 4-6 4z"/>
                        </svg>
                    </span>
                    <span class="story-upload-title">عکس یا ویدیوی استوری را انتخاب کنید</span>
                    <span class="story-upload-subtitle">فایل را اینجا رها کنید یا از دکمه زیر انتخاب کنید</span>
                    <span class="story-upload-action">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 16V4m-5 5 5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>
                        </svg>
                        انتخاب فایل
                    </span>
                    <span class="story-upload-filename" aria-live="polite"></span>
                </label>
                <p class="story-upload-hint">فرمت‌های مجاز: JPG، JPEG، PNG، WEBP و MP4 · حداکثر حجم: ۳۰ مگابایت</p>
                @error('img')
                    <p class="vafadar-error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- انتخاب استوری -->
            <div class="w-full col-span-2">
                <label class="vafadar-label" for="main_story_id">استوری ها</label>

                <select
                    name="main_story_id"
                    id="main_story_id"
                    class="vafadar-select"
                >
                    <option value="" disabled {{ old('main_story_id') ? '' : 'selected' }}>
                        یک استوری انتخاب کنید
                    </option>

                    @foreach($main_story as $story)
                        <option
                            value="{{ $story->id }}"
                            {{ old('main_story_id') == $story->id ? 'selected' : '' }}
                        >
                            {{ $story->title }}
                        </option>
                    @endforeach
                </select>

                @error('main_story_id')
                    <p class="vafadar-error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- دکمه ثبت -->
            <button type="submit" class="vafadar-submit-btn sm:col-span-2 mt-3">
                <span>ثبت محتوای برای استوری</span>
            </button>

        </form>

        <!-- ===== فوتر ===== -->
        <div class="vafadar-footer">
            <span>© ۱۴۰۳ · تمام حقوق محفوظ است</span>
        </div>

    </div>
</div>

<script>
    const messageElement = document.getElementById('messagee');

    if (messageElement) {
        setTimeout(function () {
            messageElement.classList.add('opacity-0');
        }, 4000);
    }
</script>


<script>
    (function () {
        const uploadBox = document.querySelector('.story-upload');
        if (!uploadBox) return;

        const fileInput = uploadBox.querySelector('input[type="file"]');
        const fileName = uploadBox.querySelector('.story-upload-filename');

        function showSelectedFile(file) {
            if (!file) {
                fileName.textContent = '';
                fileName.classList.remove('is-visible');
                return;
            }
            fileName.textContent = 'فایل انتخاب‌شده: ' + file.name;
            fileName.classList.add('is-visible');
        }

        fileInput.addEventListener('change', function () {
            showSelectedFile(this.files && this.files[0]);
        });

        ['dragenter', 'dragover'].forEach(function (eventName) {
            uploadBox.addEventListener(eventName, function (event) {
                event.preventDefault();
                uploadBox.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (eventName) {
            uploadBox.addEventListener(eventName, function (event) {
                event.preventDefault();
                uploadBox.classList.remove('is-dragover');
            });
        });

        uploadBox.addEventListener('drop', function (event) {
            const files = event.dataTransfer && event.dataTransfer.files;
            if (!files || !files.length) return;

            try {
                fileInput.files = files;
                showSelectedFile(files[0]);
            } catch (error) {
                // In browsers that prevent assigning dropped files, the user can use the picker.
            }
        });
    })();
</script>

@endsection