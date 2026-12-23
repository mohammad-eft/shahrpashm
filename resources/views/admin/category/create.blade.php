@extends('admin.app.dashboard')
@section('title', 'شهرپشم | ایجاد دسته')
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

        .pf-input {
            width: 100%;
            padding: 12px 20px;
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            background: var(--ecommerce-bg);
            font-size: 14px;
            color: var(--ecommerce-text-secondary);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .pf-input:focus {
            border-color: var(--ecommerce-sage);
            background: var(--ecommerce-surface);
            box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
        }

        .pf-input::placeholder {
            color: var(--ecommerce-text-placeholder);
        }

        .pf-select {
            width: 100%;
            padding: 12px 20px;
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            background: var(--ecommerce-bg);
            font-size: 14px;
            color: var(--ecommerce-text-secondary);
            outline: none;
            cursor: pointer;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .pf-select:focus {
            border-color: var(--ecommerce-sage);
            background: var(--ecommerce-surface);
            box-shadow: 0 0 0 4px var(--ecommerce-focus-ring);
        }

        .pf-btn-primary {
            background: var(--ecommerce-primary);
            color: #fff;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            padding: 12px 40px;
            transition: background .2s, transform .2s;
            box-shadow: var(--ecommerce-shadow-btn);
            cursor: pointer;
        }

        .pf-btn-primary:hover {
            background: var(--ecommerce-primary-dark);
            transform: translateY(-1px);
        }

        .pf-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--ecommerce-text-secondary);
            margin-bottom: 8px;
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
            color: var(--ecommerce-error);
        }

        .pf-title {
            color: var(--ecommerce-text);
            font-weight: 800;
        }

        .pf-error-box {
            border: 1px solid var(--ecommerce-danger-soft);
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
            border-radius: 12px;
            padding: 12px;
            font-size: 13px;
        }

        .pf-toast {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            border: 1px solid var(--ecommerce-border-soft);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-md);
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

        /* ===== ویژگی‌ها ===== */
        .attributes-card {
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 14px;
            padding: 18px;
            background: var(--ecommerce-surface);
            box-shadow: var(--ecommerce-shadow-sm);
        }

        .attribute-row {
            animation: fadeIn 0.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .attribute-key-input {
            width: 83.3333%;
            padding: 8px 12px;
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 8px;
            background: var(--ecommerce-surface);
            font-size: 13px;
            color: var(--ecommerce-text-secondary);
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .attribute-key-input::placeholder {
            color: var(--ecommerce-text-placeholder);
        }

        .attribute-key-input:focus {
            border-color: var(--ecommerce-primary);
            box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
        }

        .remove-attribute-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--ecommerce-danger);
            background: var(--ecommerce-danger-soft);
            border: none;
            cursor: pointer;
            transition: background .15s, transform .15s;
        }

        .remove-attribute-btn:hover {
            background: var(--ecommerce-danger-hover);
        }

        .remove-attribute-btn:active {
            transform: scale(0.97);
        }

        .add-attribute-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px;
            border-radius: 12px;
            border: 2px dashed var(--ecommerce-border-dashed);
            background: transparent;
            cursor: pointer;
            transition: border-color .2s, background .2s, transform .15s;
        }

        .add-attribute-btn:hover {
            border-color: var(--ecommerce-primary);
            background: rgba(76, 107, 98, 0.05);
        }

        .add-attribute-btn:active {
            transform: scale(0.99);
        }

        .add-attribute-btn:focus-visible {
            outline: none;
            box-shadow: 0 0 0 2px var(--ecommerce-primary);
            outline-offset: 2px;
        }

        .add-attribute-btn .icon-circle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(76, 107, 98, 0.10);
            transition: background .2s;
        }

        .add-attribute-btn:hover .icon-circle {
            background: rgba(76, 107, 98, 0.15);
        }

        .add-attribute-btn .icon-circle svg {
            width: 14px;
            fill: var(--ecommerce-primary);
        }

        .add-attribute-btn .label {
            font-size: 13px;
            font-weight: 700;
            color: var(--ecommerce-primary);
        }
    </style>

    @if (session('message'))
        <div class="modal py-5 px-8 pf-toast fixed top-10 right-10 z-5 flex justify-center items-center transition-all duration-300">
            <span class="font-bold text-sm" style="color: var(--ecommerce-primary-dark);"> {{ session('message') }} </span>
        </div>
    @endif
    <div class="w-full h-full pb-10">
        <h2 class="text-3xl text-center font-bold py-10 pf-title">فرم ایجاد دسته بندی</h2>
        <div class="lg:w-2/3 w-full mx-auto pf-card p-5">
            <form action="{{ route('category.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="w-full flex flex-col">
                    <label for="catTitle" class="pf-label flex flex-row items-center">
                        <span>
                            عنوان دسته بندی:
                            <span class="pf-text-danger">*</span>
                        </span>
                    </label>
                    <input type="text" class="pf-input"
                        name="title" id="catTitle" placeholder="نام دسته را وارد کنید" value="{{ old('title') }}" required>
                    @error('title')
                        <span class="text-xs pf-text-danger mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="w-full flex flex-col mt-5">
                    <label for="cat_desc" class="pf-label">توضیحات دسته بندی:</label>
                    <input type="text" class="pf-input"
                        placeholder="توضیحات" name="description" id="cat_desc" value="{{ old('description') }}">
                </div>
                <div class="flex flex-col-reverse md:flex-row gap-5 md:gap-10 mt-5">
                    <div class="md:w-1/2 flex flex-col">
                        <label for="parent_id" class="pf-label">دسته بندی :</label>
                        <select name="parent_id" id="parent_id" class="pf-select md:w-1/2">
                            <option value="0">بدون والد</option>
                            @foreach ($categories as $category)
                                @if($category->id!=1)
                                    <option value="{{ $category->id }}" @if (old('parent_id') == $category->id) selected @endif>
                                        {{ $category->title }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="md:w-1/2 flex flex-col">
                        <label for="image" class="pf-label">تصویر دسته بندی:</label>
                        <input type="file" class="pf-input" name="image" id="image">
                        @error('image')
                            <span class="text-xs pf-text-danger mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="lg:w-3/12 flex items-center justify-between gap-3 rounded-xl bg-[#f8f9fb] p-3 mt-3">
                    <span class="text-sm font-semibold text-[#465F56]">نمایش در صفحه اصلی</span>
                    <label for="show_in_home" class="pf-switch mb-0">
                        <input type="checkbox" name="show_in_home" value="1" id="show_in_home" @if (old('show_in_home')) checked @endif>
                        <span></span><span></span>
                    </label>
                </div>
                <div class="attributes-card mt-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold pf-text-primary flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4" style="fill: var(--ecommerce-primary);"
                                viewBox="0 0 512 512">
                                <path
                                    d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                            </svg>
                            ویژگی‌ها
                        </h3>
                        <span class="text-xs pf-text-muted font-medium" id="attributes-count">۰ مورد</span>
                    </div>
                    <p class="text-xs pf-text-muted mt-2">
                        اینجا فقط «کلید» ویژگی را تعریف کنید (مثلاً رنگ، سایز). مقدار آن هنگام ایجاد محصول وارد می‌شود.
                    </p>

                    <!-- لیست ویژگی‌ها (خالی در ابتدا) -->
                    <div id="attributes-list" class="mt-4 flex flex-col gap-3"></div>

                    <!-- دکمه افزودن -->
                    <button type="button" id="add-attribute-btn" aria-label="افزودن ویژگی جدید"
                        class="add-attribute-btn mt-4">
                        <span class="icon-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path
                                    d="M248 72c0-13.3-10.7-24-24-24s-24 10.7-24 24V232H40c-13.3 0-24 10.7-24 24s10.7 24 24 24H200V440c0 13.3 10.7 24 24 24s24-10.7 24-24V280H408c13.3 0 24-10.7 24-24s-10.7-24-24-24H248V72z" />
                            </svg>
                        </span>
                        <span class="label">افزودن ویژگی</span>
                    </button>
                    <template id="attribute-row-template">
                        <div class="attribute-row flex items-center justify-center gap-3">
                            <input type="hidden" data-field="id">
                            <input type="text" data-field="key" placeholder="مثلاً: رنگ، سایز، جنس"
                                class="attribute-key-input" />
                            <button type="button"
                                class="remove-attribute-btn"
                                aria-label="حذف ویژگی">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5" style="fill: currentColor;" viewBox="0 0 448 512">
                                    <path
                                        d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                </svg>
                                حذف
                            </button>
                        </div>
                    </template>
                </div>
                <div class="mt-5 text-center">
                    <button type="submit" class="pf-btn-primary">ثبت</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.OLD_ATTRS = @json(old('attributes', []));
    </script>
    <script src="{{ asset('js/createCategory.js') }}"></script>
@endsection