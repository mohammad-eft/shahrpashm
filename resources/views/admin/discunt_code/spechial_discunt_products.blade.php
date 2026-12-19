@extends('admin.app.dashboard')
@section('content')


<style>
    :root {
        --metronic-primary: #1B84FF;
        --metronic-primary-dark: #0a6fd6;
        --metronic-primary-light: #4a9fff;
        --metronic-bg-content: #FCFCFC;
        --metronic-bg-form: #FFFFFF;
        --metronic-shadow-form: #F5F5F5;
        --metronic-border: #DBDFE9;
        --metronic-text: #9A9CAE;
        --metronic-text-dark: #4A5568;
        --metronic-text-hover: #1B84FF;
        --metronic-danger: #dc2626;

        --shadow-sm: 0 2px 8px rgba(27, 132, 255, 0.06);
        --shadow-md: 0 4px 20px rgba(27, 132, 255, 0.10);
    }

    /* ===== کارت اصلی ===== */
    .vafadar-form-card {
        background: var(--metronic-bg-form);
        border: 1px solid var(--metronic-border);
        border-radius: 20px;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .vafadar-form-card:hover {
        box-shadow: var(--shadow-md);
    }

    /* ===== هدر فرم ===== */
    .vafadar-form-header {
        background: var(--metronic-shadow-form);
        border-bottom: 2px solid var(--metronic-border);
        padding: 18px 28px;
    }

    .vafadar-form-header h2 {
        color: var(--metronic-text-dark);
        font-size: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .vafadar-form-header .header-icon {
        width: 40px;
        height: 40px;
        background: var(--metronic-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        box-shadow: 0 4px 12px rgba(27, 132, 255, 0.25);
    }

    /* ===== فیلدها ===== */
    .vafadar-label {
        color: var(--metronic-text);
        font-size: 12px;
        font-weight: 600;
        display: block;
        margin-bottom: 5px;
        padding-right: 4px;
        transition: all 0.3s ease;
    }

    .vafadar-input {
        width: 100%;
        padding: 12px 16px;
        background: var(--metronic-shadow-form);
        border: 1.5px solid var(--metronic-border);
        border-radius: 12px;
        color: var(--metronic-text-dark);
        font-size: 13px;
        transition: all 0.3s ease;
        outline: none;
    }

    .vafadar-input::placeholder {
        color: var(--metronic-text);
        font-size: 12px;
    }

    .vafadar-input:hover {
        border-color: var(--metronic-primary-light);
    }

    .vafadar-input:focus {
        border-color: var(--metronic-primary);
        box-shadow: 0 0 0 4px rgba(27, 132, 255, 0.08);
        background: var(--metronic-bg-form);
    }

    /* ===== سلکت ===== */
    .vafadar-select {
        width: 100%;
        padding: 12px 16px;
        background: var(--metronic-shadow-form);
        border: 1.5px solid var(--metronic-border);
        border-radius: 12px;
        color: var(--metronic-text-dark);
        font-size: 13px;
        transition: all 0.3s ease;
        outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%239A9CAE' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: left 14px center;
        cursor: pointer;
    }

    .vafadar-select:hover {
        border-color: var(--metronic-primary-light);
    }

    .vafadar-select:focus {
        border-color: var(--metronic-primary);
        box-shadow: 0 0 0 4px rgba(27, 132, 255, 0.08);
        background: var(--metronic-bg-form);
    }

    /* =====================================================
       مقدار تخفیف
    ===================================================== */

    .discount-value-row {
        display: flex;
        align-items: stretch;
        gap: 8px;
        width: 100%;
    }

    .discount-value-input {
        flex: 1;
        min-width: 0;
    }

    .discount-type-btn {
        min-width: 95px;
        padding: 0 14px;
        border: 1.5px solid var(--metronic-border);
        border-radius: 12px;
        background: var(--metronic-shadow-form);
        color: var(--metronic-text);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all .25s ease;
        white-space: nowrap;
    }

    .discount-type-btn:hover {
        border-color: var(--metronic-primary);
        color: var(--metronic-primary);
        background: #EFF7FF;
    }

    .discount-type-btn.active {
        background: var(--metronic-primary);
        border-color: var(--metronic-primary);
        color: #fff;
        box-shadow: 0 4px 12px rgba(27, 132, 255, .18);
    }

    /* =====================================================
       وضعیت تخفیف
    ===================================================== */

    .discount-status-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        min-height: 47px;
        padding: 10px 14px;
        border: 1.5px solid var(--metronic-border);
        background: var(--metronic-shadow-form);
        border-radius: 12px;
        transition: all .25s ease;
    }

    .discount-status-text {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .discount-status-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--metronic-text-dark);
    }

    .discount-status-description {
        font-size: 10px;
        color: var(--metronic-text);
    }

    .discount-status-toggle {
        width: 48px;
        height: 27px;
        min-width: 48px;
        position: relative;
        border: none;
        border-radius: 30px;
        background: #CBD0DA;
        cursor: pointer;
        transition: all .3s ease;
        padding: 3px;
    }

    .discount-status-toggle .toggle-dot {
        display: block;
        width: 21px;
        height: 21px;
        border-radius: 50%;
        background: #fff;
        transition: transform .3s ease;
        box-shadow: 0 1px 4px rgba(0,0,0,.12);
    }

    .discount-status-toggle.active {
        background: var(--metronic-primary);
    }

    .discount-status-toggle.active .toggle-dot {
        transform: translateX(-21px);
    }

    /* =====================================================
       انتخاب محصولات / کاربران / دسته‌بندی‌ها
    ===================================================== */

    .picker-box {
        width: 100%;
        border: 1.5px solid var(--metronic-border);
        border-radius: 14px;
        background: #fff;
        padding: 12px;
        transition: border-color .25s ease, box-shadow .25s ease;
    }

    .picker-box:focus-within {
        border-color: var(--metronic-primary);
        box-shadow: 0 0 0 4px rgba(27, 132, 255, .06);
    }

    .picker-search {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid var(--metronic-border);
        border-radius: 10px;
        outline: none;
        background: var(--metronic-shadow-form);
        color: var(--metronic-text-dark);
        font-size: 12px;
        transition: all .2s ease;
        margin-bottom: 10px;
    }

    .picker-search::placeholder {
        color: var(--metronic-text);
    }

    .picker-search:focus {
        border-color: var(--metronic-primary);
        background: #fff;
    }

    .picker-list {
        max-height: 190px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 3px;
    }

    .picker-list::-webkit-scrollbar {
        width: 5px;
    }

    .picker-list::-webkit-scrollbar-track {
        background: #F1F3F6;
        border-radius: 10px;
    }

    .picker-list::-webkit-scrollbar-thumb {
        background: #C9DDF5;
        border-radius: 10px;
    }

    .picker-option {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 10px 12px;
        margin: 0;
        border: 1px solid transparent;
        border-radius: 9px;
        cursor: pointer;
        transition: all .2s ease;
        background: #fff;
    }

    .picker-option:hover {
        background: #F3F8FF;
        border-color: #DCEBFC;
    }

    .picker-option.selected {
        background: #EFF7FF;
        border-color: #B9DAFF;
    }

    .picker-option input[type="checkbox"] {
        width: 16px;
        height: 16px;
        min-width: 16px;
        accent-color: var(--metronic-primary);
        cursor: pointer;
        margin: 0;
    }

    .picker-option span {
        color: var(--metronic-text-dark);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.8;
        flex: 1;
    }

    .picker-option.selected span {
        color: var(--metronic-primary-dark);
        font-weight: 700;
    }

    .picker-count {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 5px 5px;
        margin-top: 8px;
        border-top: 1px solid var(--metronic-border);
        color: var(--metronic-text);
        font-size: 11px;
        font-weight: 600;
    }

    .picker-no-result {
        padding: 20px 10px;
        text-align: center;
        color: var(--metronic-text);
        font-size: 12px;
    }

    .picker-selected-items {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 8px;
    }

    .picker-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        background: #EFF7FF;
        border: 1px solid #CDE4FF;
        color: var(--metronic-primary-dark);
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        max-width: 100%;
    }

    .picker-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 180px;
    }

    .picker-chip button {
        border: none;
        background: transparent;
        color: #E05252;
        font-size: 16px;
        line-height: 1;
        cursor: pointer;
        padding: 0;
    }

    /* ===== دکمه ثبت ===== */
    .vafadar-btn {
        padding: 12px 32px;
        background: var(--metronic-primary);
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(27, 132, 255, 0.15);
        white-space: nowrap;
    }

    .vafadar-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(27, 132, 255, 0.25);
    }

    .vafadar-btn:active {
        transform: translateY(0) scale(0.97);
    }

    /* ===== خطا ===== */
    .vafadar-error {
        color: var(--metronic-danger);
        font-size: 12px;
        margin-top: 4px;
        display: block;
        padding-right: 4px;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
        .vafadar-form-grid {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }

        .vafadar-form-header h2 {
            font-size: 17px;
        }

        .vafadar-btn {
            padding: 10px 24px;
            font-size: 13px;
        }

        .vafadar-form-footer {
            flex-direction: column;
            align-items: stretch !important;
            gap: 12px !important;
        }

        .vafadar-form-footer .vafadar-btn {
            width: 100%;
            justify-content: center;
        }

        .discount-value-row {
            flex-wrap: wrap;
        }

        .discount-value-input {
            flex-basis: 100%;
        }

        .discount-type-btn {
            flex: 1;
            min-height: 42px;
        }
    }

    @media (max-width: 480px) {
        .vafadar-form-header {
            padding: 14px 16px;
        }

        .vafadar-form-header h2 {
            font-size: 15px;
        }

        .vafadar-form-body {
            padding: 16px !important;
        }

        .vafadar-input {
            padding: 10px 14px;
            font-size: 12px;
        }

        .vafadar-select {
            padding: 10px 14px;
            font-size: 12px;
        }

        .picker-box {
            padding: 9px;
        }
    }


.free-shipping-option {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px;
    border: 1.5px solid var(--metronic-border);
    border-radius: 13px;
    background: var(--metronic-shadow-form);
    cursor: pointer;
    transition: all .25s ease;
}

.free-shipping-option:hover {
    border-color: var(--metronic-primary);
    background: #F3F8FF;
}

.free-shipping-option input {
    display: none;
}

.free-shipping-icon {
    width: 43px;
    height: 43px;
    min-width: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #E8F3FF;
    color: var(--metronic-primary);
    border-radius: 11px;
    font-size: 18px;
}

.free-shipping-content {
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex: 1;
}

.free-shipping-content strong {
    font-size: 13px;
    color: var(--metronic-text-dark);
}

.free-shipping-content small {
    font-size: 11px;
    color: var(--metronic-text);
    line-height: 1.8;
}

.free-shipping-check {
    width: 23px;
    height: 23px;
    border: 1.5px solid var(--metronic-border);
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: transparent;
    font-size: 11px;
    transition: all .25s ease;
}

.free-shipping-option:has(input:checked) {
    border-color: var(--metronic-primary);
    background: #EFF7FF;
}

.free-shipping-option:has(input:checked) .free-shipping-check {
    background: var(--metronic-primary);
    border-color: var(--metronic-primary);
    color: white;
}
.picker-extra-info {
    color: var(--metronic-primary);
    background: #EFF7FF;
    border: 1px solid #DCEBFC;
    border-radius: 7px;
    padding: 5px 9px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
    direction: ltr;
    margin-right: auto;
}

.picker-option {
    justify-content: space-between;
}

@media (max-width: 480px) {
    .picker-option {
        flex-wrap: wrap;
    }

    .picker-extra-info {
        margin-right: 26px;
    }
}
</style>

<div class="w-full flex justify-center py-6">
    <div class="w-full max-w-4xl vafadar-form-card">

        <!-- ===== هدر ===== -->
        <div class="vafadar-form-header">
            <h2>
                <span class="header-icon">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M4 7h16M4 12h16M4 17h10"/>
                        <rect x="2" y="3" width="20" height="18" rx="2"/>
                    </svg>
                </span>
                ایجاد کد تخفیف جدید
            </h2>
            <p class="text-sm text-[#9A9CAE] mt-1 mr-12">اطلاعات کد تخفیف را وارد کنید</p>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{route('discuntCode.add_discunt_to_products_store')}}" method="POST" id="form" class="vafadar-form-body p-6">
            @csrf

            <!-- ===== مقدار و نوع تخفیف ===== -->
            <div class="vafadar-form-grid grid grid-cols-1 gap-6">
                <div id="percentBox">
                    <label class="vafadar-label" for="number">مقدار تخفیف</label>
                    <div class="discount-value-row">
                        <input type="number" name="number" id="number" value="{{ old('number') }}"
                            placeholder="مثلاً ۲۰" min="0" max="100"
                            class="vafadar-input discount-value-input">
                        <button type="button" class="discount-type-btn" data-discount-type="percent">درصدی</button>
                        <button type="button" class="discount-type-btn" data-discount-type="number">مبلغ ثابت (تومان)</button>
                    </div>
                    @error('number')
                        <span class="vafadar-error">{{ $message }}</span>
                    @enderror
                </div>

                <div id="fixedBox" class="hidden">
                    <label class="vafadar-label" for="price">مقدار تخفیف</label>
                    <div class="discount-value-row">
                        <input type="number" name="price" id="price" value="{{ old('price') }}"
                            placeholder="مبلغ تخفیف را به تومان وارد کنید" min="0"
                            class="vafadar-input discount-value-input" disabled>
                        <button type="button" class="discount-type-btn" data-discount-type="percent">درصدی</button>
                        <button type="button" class="discount-type-btn" data-discount-type="number">مبلغ ثابت (تومان)</button>
                    </div>
                    @error('price')
                        <span class="vafadar-error">{{ $message }}</span>
                    @enderror
                </div>

                <input type="hidden" name="discunt_type" id="discunt_type"
                    value="{{ old('discunt_type', 'percent') }}">
            </div>

            {{-- ===== انتخاب محصول با فیلتر دسته‌بندی و برند ===== --}}
            <div class="mt-6" id="discountProductPicker">
                <label class="vafadar-label mb-2">انتخاب محصولات مشمول تخفیف</label>

                <div class="picker-box">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="vafadar-label" for="discountCategoryFilter">فیلتر دسته‌بندی</label>
                            <select id="discountCategoryFilter" class="vafadar-select">
                                <option value="">همه دسته‌بندی‌ها</option>
                                @foreach($categories as $category)
                                    @if($category->id != 1)
                                        <option value="{{ $category->id }}">{{ $category->title }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="vafadar-label" for="discountBrandFilter">فیلتر برند</label>
                            <select id="discountBrandFilter" class="vafadar-select">
                                <option value="">همه برندها</option>
                                @foreach($brand as $item)
                                    <option value="{{ $item->id }}">{{ $item->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <input type="search" id="discountProductSearch" class="picker-search"
                        placeholder="جستجو بر اساس نام محصول..." autocomplete="off">

                    <div class="picker-list" id="discountProductList">
                        @foreach($products as $product)
                            <label class="picker-option"
                                data-discount-product
                                data-title="{{ mb_strtolower($product->title) }}"
                                data-brand="{{ $product->brand_id ?? '' }}"
                                data-categories="{{ $product->categories->pluck('id')->implode(',') }}">
                                <input type="checkbox" name="products[]" value="{{ $product->id }}"
                                    {{ in_array($product->id, old('products', [])) ? 'checked' : '' }}>
                                <span>{{ $product->title }}</span>
                                <small class="picker-extra-info">
                                    {{ number_format((float)($product->primary_price ?? 0)) }} تومان
                                </small>
                            </label>
                        @endforeach
                    </div>

                    <div class="picker-no-result hidden" id="discountProductNoResult">محصولی با این مشخصات پیدا نشد.</div>
                    <div class="picker-count" id="discountProductCount">۰ محصول انتخاب شده</div>
                    <div class="picker-selected-items" id="discountSelectedProducts"></div>
                </div>

                @error('products')
                    <span class="vafadar-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- ===== فوتر ===== -->
            <div class="vafadar-form-footer flex items-center justify-between mt-6 pt-6 border-t border-[#DBDFE9]">

                <button type="submit" class="vafadar-btn">
                    <span>ثبت کد تخفیف</span>

                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                </button>

                <span class="text-xs text-[#9A9CAE]">
                    * تمامی فیلدها ضروری هستند
                </span>

            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       انتخاب نوع تخفیف: درصدی / مبلغ ثابت
    ===================================================== */

    const percentBox = document.getElementById('percentBox');
    const fixedBox = document.getElementById('fixedBox');
    const discountTypeInput = document.getElementById('discunt_type');

    const discountButtons = document.querySelectorAll('[data-discount-type]');

    function setDiscountType(type) {

        if (!percentBox || !fixedBox || !discountTypeInput) return;

        discountTypeInput.value = type;

        const percentInput = document.getElementById('number');
        const fixedInput = document.getElementById('price');

        if (type === 'percent') {

            percentBox.classList.remove('hidden');
            fixedBox.classList.add('hidden');

            percentInput.disabled = false;
            fixedInput.disabled = true;

        } else {

            percentBox.classList.add('hidden');
            fixedBox.classList.remove('hidden');

            percentInput.disabled = true;
            fixedInput.disabled = false;

        }

        discountButtons.forEach(function (button) {

            const isActive = button.dataset.discountType === type;

            button.classList.toggle('active', isActive);

            button.setAttribute(
                'aria-pressed',
                isActive ? 'true' : 'false'
            );

        });
    }

    discountButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            setDiscountType(this.dataset.discountType);

        });

    });

    // مقدار اولیه از old یا مقدار پیش‌فرض
    setDiscountType(discountTypeInput?.value || 'percent');


    /* =====================================================
       انتخاب محصولات با فیلتر دسته‌بندی، برند و جستجو
    ===================================================== */

    const productPicker = document.getElementById('discountProductPicker');

    if (productPicker) {
        const searchInput = document.getElementById('discountProductSearch');
        const categoryFilter = document.getElementById('discountCategoryFilter');
        const brandFilter = document.getElementById('discountBrandFilter');
        const productOptions = Array.from(productPicker.querySelectorAll('[data-discount-product]'));
        const noResult = document.getElementById('discountProductNoResult');
        const count = document.getElementById('discountProductCount');
        const selectedContainer = document.getElementById('discountSelectedProducts');

        const toPersianNumber = value => Number(value).toLocaleString('fa-IR');

        function updateSelectedProducts() {
            const checked = productOptions.filter(option =>
                option.querySelector('input[type="checkbox"]').checked
            );

            count.textContent = toPersianNumber(checked.length) + ' محصول انتخاب شده';
            selectedContainer.innerHTML = '';

            checked.forEach(option => {
                option.classList.add('selected');

                const checkbox = option.querySelector('input[type="checkbox"]');
                const chip = document.createElement('div');
                chip.className = 'picker-chip';

                const title = document.createElement('span');
                title.textContent = option.querySelector('span').textContent.trim();

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.innerHTML = '&times;';
                remove.setAttribute('aria-label', 'حذف محصول انتخاب‌شده');
                remove.addEventListener('click', () => {
                    checkbox.checked = false;
                    updateSelectedProducts();
                });

                chip.append(title, remove);
                selectedContainer.appendChild(chip);
            });

            productOptions.forEach(option => {
                const checkbox = option.querySelector('input[type="checkbox"]');
                option.classList.toggle('selected', checkbox.checked);
            });
        }

        function filterProducts() {
            const query = (searchInput.value || '').trim().toLocaleLowerCase();
            const categoryId = String(categoryFilter.value || '');
            const brandId = String(brandFilter.value || '');
            let visible = 0;

            productOptions.forEach(option => {
                const title = (option.dataset.title || '').toLocaleLowerCase();
                const productBrand = String(option.dataset.brand || '');
                const categories = (option.dataset.categories || '')
                    .split(',')
                    .map(id => id.trim())
                    .filter(Boolean);

                const matchesSearch = !query || title.includes(query);
                const matchesCategory = !categoryId || categories.includes(categoryId);
                const matchesBrand = !brandId || productBrand === brandId;
                const show = matchesSearch && matchesCategory && matchesBrand;

                option.style.display = show ? 'flex' : 'none';
                if (show) visible++;
            });

            noResult.classList.toggle('hidden', visible > 0);
        }

        searchInput.addEventListener('input', filterProducts);
        categoryFilter.addEventListener('change', filterProducts);
        brandFilter.addEventListener('change', filterProducts);

        productOptions.forEach(option => {
            option.querySelector('input[type="checkbox"]').addEventListener('change', updateSelectedProducts);
        });

        searchInput.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                searchInput.value = '';
                filterProducts();
            }
        });

        updateSelectedProducts();
        filterProducts();
    }

    /* =====================================================
       اعتبارسنجی نوع تخفیف
    ===================================================== */

    const form = document.getElementById('form');

    if (form) {

        form.addEventListener('submit', function (event) {

            const type = discountTypeInput.value;

            const percentInput = document.getElementById('number');
            const fixedInput = document.getElementById('price');

            if (type === 'percent') {

                percentInput.disabled = false;
                fixedInput.disabled = true;

            } else {

                percentInput.disabled = true;
                fixedInput.disabled = false;

            }

        });

    }

});

</script>

@endsection