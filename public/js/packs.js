/**
 * packs.js  —  مدیریت آیتم‌های انتخاب‌شده‌ی پک (ثابت + متغیر)، تعداد، قیمت و وزن
 *
 * نکته‌ی مهم: این فایل قبل از اسکریپت inline بلید لود می‌شود.
 * متغیرهای selectedItemsList / totalPriceSpan / selectedCountSpan / booksMultiSelect / booksData
 * بعداً در بلید تعریف می‌شوند، پس هیچ‌کدام نباید هنگام لود این فایل استفاده شوند؛
 * فقط داخل توابعی که بعد از لود صفحه صدا زده می‌شوند.
 */

const itemQuantities = {};   // تعداد محصولات ثابت: { 'productId-fixed': qty }
const selectedItems = [];    // ترکیب‌های محصولات متغیر

let currentProductId = null;
let currentVariantPath = [];
let currentVariantValue = null;

const variantModal = document.getElementById('variantModal');
const variantLevels = document.getElementById('variantLevels');
const variantPrice = document.getElementById('variantPrice');
const confirmVariant = document.getElementById('confirmVariant');

function formatPrice(price) {
    return Math.round(Number(price || 0))
        .toString()
        .replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// قیمت سوم اولویت دارد؛ در نبود آن قیمت دوم و سپس قیمت اصلی استفاده می‌شود.
// third_price خالی (null) = قیمت سوم ندارد | third_price = 0 = رایگان
function packBuilderHasValue(value) {
    return value !== undefined && value !== null && value !== '';
}

// خروجی: { has_third_price, third_price } استاندارد برای آیتم (null اگر قیمت سوم ندارد)
function packBuilderThirdFields(item) {
    const raw = item?.third_price ?? item?.thirdPrice;
    const flag = item?.has_third_price;
    // مقدار واقعی قیمت سوم، حتی صفر، بر فلگ قدیمی اولویت دارد.
    const has = packBuilderHasValue(raw) ||
        (flag === true || flag === 1 || flag === '1' || flag === 'true');

    return { has_third_price: has, third_price: has ? Number(raw ?? 0) : null };
}

function hasPackBuilderThirdPrice(item) {
    return packBuilderThirdFields(item).has_third_price;
}

function getPackBuilderItemPrice(item) {
    const secondary = Number(item.secondary_price ?? item.special_price ?? item.secondaryPrice ?? 0);
    const primary = Number(item.primary_price ?? item.original_price ?? item.primaryPrice ?? item.price ?? 0);
    const third = packBuilderThirdFields(item);

    if (third.has_third_price) return third.third_price;   // حتی صفر
    return secondary > 0 ? secondary : primary;
}

// شماره‌ی استعلام قیمت (window.footerPhone را لاراول در صفحه می‌فرستد)
function getPackBuilderInquiryText() {
    const phone = window.footerPhone ?? window.settingFooterPhone ?? document.querySelector('[data-footer-phone]')?.dataset.footerPhone ?? '';
    const cleanPhone = String(phone || '').trim();
    return cleanPhone ? `جهت استعلام قیمت ${cleanPhone}` : 'جهت استعلام قیمت';
}

function getPackBuilderPriceHtml(item) {
    const primary = Number(item.primary_price ?? item.original_price ?? item.primaryPrice ?? item.price ?? 0);
    const finalPrice = getPackBuilderItemPrice(item);
    const hasThird = hasPackBuilderThirdPrice(item);
    const hasSecondary = Number(item.secondary_price ?? item.special_price ?? item.secondaryPrice ?? 0) > 0;

    if (hasThird && finalPrice === 0) return `<strong class="text-emerald-700">رایگان</strong>`;
    if (finalPrice <= 0) {
        return `<strong class="text-amber-700">${escapeHtml(getPackBuilderInquiryText())}</strong>`;
    }

    if (primary > finalPrice && (hasThird || hasSecondary)) {
        return `<span class="inline-flex flex-wrap items-center gap-2">
            <del class="text-xs text-slate-400">${formatPrice(primary)} تومان</del>
            <strong class="text-emerald-700">${formatPrice(finalPrice)} تومان</strong>
        </span>`;
    }

    return `<strong>${formatPrice(finalPrice)} تومان</strong>`;
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

/* ------------------------------------------------------------------
 * مودال انتخاب ترکیب (قدیمی - در صورت استفاده)
 * ------------------------------------------------------------------ */
function openVariantModal(productId) {
    currentProductId = String(productId);
    currentVariantPath = [];
    currentVariantValue = null;

    const product = variableProducts[currentProductId];

    document.getElementById('variantProductTitle').textContent = product.title;

    variantModal.classList.remove('hidden');
    variantModal.classList.add('flex');

    renderVariantLevels(product.features);

    variantPrice.classList.add('hidden');
    confirmVariant.disabled = true;
}

function closeVariantModal() {
    variantModal.classList.add('hidden');
    variantModal.classList.remove('flex');
}

function renderVariantLevels(features) {
    variantLevels.innerHTML = '';

    if (!features || !features.length) {
        return;
    }

    features.forEach((feature, index) => {
        const wrapper = document.createElement('div');

        const label = document.createElement('label');
        label.className = 'mb-2 block text-sm font-medium text-slate-700';
        label.textContent = feature.name;

        const select = document.createElement('select');
        select.className =
            'w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500';

        select.innerHTML = `
            <option value="">انتخاب ${escapeHtml(feature.name)}</option>
            ${feature.values.map(value => `
                <option value="${escapeHtml(value.id)}">${escapeHtml(value.name)}</option>
            `).join('')}
        `;

        select.addEventListener('change', function () {
            currentVariantPath = currentVariantPath.slice(0, index);

            const selectedValue = feature.values.find(
                value => String(value.id) === this.value
            );

            if (!selectedValue) {
                currentVariantValue = null;
                variantPrice.classList.add('hidden');
                confirmVariant.disabled = true;
                return;
            }

            currentVariantPath.push({
                feature: feature.name,
                value: selectedValue.name,
            });

            currentVariantValue = selectedValue;

            const nextFeatures = selectedValue.children || [];

            if (nextFeatures.length) {
                renderVariantLevels(nextFeatures);
            } else {
                showVariantPrice(selectedValue);
            }
        });

        wrapper.appendChild(label);
        wrapper.appendChild(select);

        variantLevels.appendChild(wrapper);
    });
}

function showVariantPrice(value) {
    const price = getPackBuilderItemPrice(value);

    variantPrice.innerHTML = `
        <div class="flex items-center justify-between gap-3">
            <span>قیمت این ترکیب:</span>
            ${getPackBuilderPriceHtml(value)}
        </div>
    `;

    variantPrice.classList.remove('hidden');
    confirmVariant.disabled = false;
}

if (confirmVariant) {
    confirmVariant.addEventListener('click', function () {
        if (!currentVariantValue || !currentProductId) return;

        const product = variableProducts[currentProductId];

        const duplicate = selectedItems.some(item =>
            String(item.product_id) === currentProductId &&
            String(item.product_feature_value_id) === String(currentVariantValue.id)
        );

        if (duplicate) {
            alert('این ترکیب قبلاً به پک اضافه شده است.');
            return;
        }

        selectedItems.push({
            product_id: currentProductId,
            product_feature_value_id: currentVariantValue.id,
            title: product.title,
            attributes: [...currentVariantPath],
            primary_price: Number(currentVariantValue.primary_price ?? currentVariantValue.original_price ?? 0),
            secondary_price: Number(currentVariantValue.secondary_price ?? currentVariantValue.special_price ?? 0),
            ...packBuilderThirdFields(currentVariantValue),
            price: getPackBuilderItemPrice(currentVariantValue),
            weight: Number(currentVariantValue.weight ?? product.weight ?? 0) || 0,
            quantity: 1
        });

        renderSelectedItems();
        closeVariantModal();
    });
}

document.getElementById('closeVariantModal')?.addEventListener('click', closeVariantModal);
document.getElementById('cancelVariant')?.addEventListener('click', closeVariantModal);


/* ------------------------------------------------------------------
 * رندر لیست انتخاب‌ها + ساخت input های مخفی فرم
 * ------------------------------------------------------------------ */
function renderSelectedItems() {
    const selectedValues = booksMultiSelect
        ? booksMultiSelect.selectedValues.map(String)
        : [];

    // محصولات ثابت (محصول متغیر هرگز به‌عنوان «ثابت» ارسال نمی‌شود؛
    // چون بدون ترکیب، سرور آن را رد می‌کند)
    const fixedItems = selectedValues
        .filter(productId => booksData[productId] && !variableProducts[productId])
        .map(productId => {
            const product = booksData[productId];
            const key = `${productId}-fixed`;

            return {
                key,
                product_id: productId,
                product_feature_value_id: null,
                title: product.title,
                attributes: [],
                primary_price: Number(product.primary_price ?? product.price ?? 0),
                secondary_price: Number(product.secondary_price || 0),
                ...packBuilderThirdFields(product),
                price: getPackBuilderItemPrice(product),
                weight: Number(product.weight || 0),
                quantity: Math.max(1, Number(itemQuantities[key] || 1))
            };
        });

    // تعدادِ محصولاتی که دیگر انتخاب نیستند پاک شود (تا با انتخاب دوباره، تعداد قدیمی برنگردد)
    const activeKeys = new Set(fixedItems.map(item => item.key));
    Object.keys(itemQuantities).forEach(key => {
        if (!activeKeys.has(key)) delete itemQuantities[key];
    });

    // محصولات متغیر
    const variableItems = selectedItems.map(item => ({
        ...item,
        key: `${item.product_id}-${item.product_feature_value_id}`,
        quantity: Math.max(1, Number(item.quantity || 1))
    }));

    const allItems = [...fixedItems, ...variableItems];

    // ورودی‌های مخفی فرم (همین‌ها به سرور ارسال می‌شوند)
    const inputsContainer = document.getElementById('productItemsInputs');

    inputsContainer.innerHTML = allItems.map((item, index) => `
        <input type="hidden"
            name="product_items[${index}][product_id]"
            value="${escapeHtml(item.product_id)}">

        <input type="hidden"
            name="product_items[${index}][product_feature_value_id]"
            value="${escapeHtml(item.product_feature_value_id ?? '')}">

        <input type="hidden"
            name="product_items[${index}][quantity]"
            value="${escapeHtml(item.quantity)}">
    `).join('');

    selectedCountSpan.textContent = allItems.length;

    if (!allItems.length) {
        selectedItemsList.innerHTML =
            '<p class="text-slate-400 italic text-center py-4">هنوز محصولی انتخاب نشده است</p>';
    } else {
        selectedItemsList.innerHTML = allItems.map(item => {
            const attributes = (item.attributes || [])
                .map(attr => escapeHtml(attr.value))
                .join(' / ');

            const itemTotal = item.price * item.quantity;
            const itemTotalText = hasPackBuilderThirdPrice(item) && item.price === 0
                ? 'رایگان'
                : (item.price <= 0 ? escapeHtml(getPackBuilderInquiryText()) : formatPrice(itemTotal) + ' تومان');

            return `
                <div class="flex justify-between items-center gap-3 py-3 border-b border-slate-100 last:border-0">

                    <div class="min-w-0 flex-1">
                        <div class="font-medium text-slate-700">
                            ${escapeHtml(item.title)}
                        </div>

                        ${attributes ? `
                            <div class="mt-1 text-xs text-slate-400">
                                ${attributes}
                            </div>
                        ` : ''}

                        <div class="mt-2 text-xs text-slate-500">
                            قیمت واحد: ${getPackBuilderPriceHtml(item)}
                        </div>
                    </div>

                    <div class="shrink-0 flex flex-col items-end gap-2">

                        <div class="flex items-center gap-1.5">

                            <button type="button"
                                data-item-action="increase"
                                data-item-key="${escapeHtml(item.key)}"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-bold text-lg">
                                +
                            </button>

                            <span class="w-8 text-center font-semibold text-slate-700">
                                ${item.quantity}
                            </span>

                            <button type="button"
                                data-item-action="decrease"
                                data-item-key="${escapeHtml(item.key)}"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 font-bold text-lg">
                                −
                            </button>

                            <button type="button"
                                data-item-action="remove"
                                data-item-key="${escapeHtml(item.key)}"
                                title="حذف محصول"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                        </div>

                        <span class="font-medium text-indigo-600 text-sm">
                            ${itemTotalText}
                        </span>

                    </div>
                </div>
            `;
        }).join('');
    }

    // مجموع قیمت
    const total = allItems.reduce(
        (sum, item) => sum + (Number(item.price || 0) * Number(item.quantity || 1)),
        0
    );

    // مجموع وزن
    calculateTotalWeight(allItems);

    totalPriceSpan.textContent = formatPrice(total) + ' تومان';

    document.getElementById('packPrice').value = total;
}


/* ------------------------------------------------------------------
 * دکمه‌های + / − / حذف
 *
 * باگ اصلی قبلی: این listener همان لحظه‌ی لود packs.js روی selectedItemsList
 * ثبت می‌شد، ولی selectedItemsList تازه بعداً در بلید تعریف می‌شود
 * → ReferenceError و بقیه‌ی فایل اجرا نمی‌شد (دکمه‌ها کار نمی‌کردند و تعداد همیشه ۱ می‌ماند).
 * حالا بعد از آماده شدن DOM و با getElementById ثبت می‌شود.
 * ------------------------------------------------------------------ */
function handleSelectedItemsClick(e) {
    const button = e.target.closest('[data-item-action]');

    if (!button) return;

    const action = button.dataset.itemAction;
    const key = button.dataset.itemKey;

    // محصول متغیر
    const variableItem = selectedItems.find(item =>
        `${item.product_id}-${item.product_feature_value_id}` === key
    );

    if (variableItem) {
        if (action === 'increase') {
            variableItem.quantity = Number(variableItem.quantity || 1) + 1;
        }

        if (action === 'decrease') {
            variableItem.quantity = Number(variableItem.quantity || 1) - 1;
        }

        if (action === 'remove' || variableItem.quantity <= 0) {
            const productId = String(variableItem.product_id);
            const valueId = String(variableItem.product_feature_value_id);

            const index = selectedItems.indexOf(variableItem);
            if (index !== -1) {
                selectedItems.splice(index, 1);
            }

            // برداشتن تیک ترکیب از MultiSelect
            const variantOption = document.querySelector(
                `#ms-booksMultiSelect .multi-select-variant-option[data-product-id="${CSS.escape(productId)}"][data-value-id="${CSS.escape(valueId)}"]`
            );

            if (variantOption) {
                variantOption.classList.remove('is-selected');

                const checkbox = variantOption.querySelector('.multi-select-variant-checkbox');
                if (checkbox) checkbox.checked = false;
            }
        }

        renderSelectedItems();
        return;
    }

    // محصول ثابت
    const suffix = '-fixed';
    if (!key.endsWith(suffix)) return;

    const productId = key.slice(0, -suffix.length);

    let quantity = Number(itemQuantities[key] || 1);

    if (action === 'increase') quantity++;
    if (action === 'decrease') quantity--;

    if (action === 'remove' || quantity <= 0) {
        delete itemQuantities[key];

        // حذف انتخاب محصول از MultiSelect
        // (خودِ unselect از طریق onUnselect، renderSelectedItems را صدا می‌زند)
        if (booksMultiSelect) {
            booksMultiSelect.unselect(productId);
        }

        renderSelectedItems();
        return;
    }

    itemQuantities[key] = quantity;

    renderSelectedItems();
}

document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('selectedItemsList');

    if (list) {
        list.addEventListener('click', handleSelectedItemsClick);
    }
});


/* ------------------------------------------------------------------
 * مجموع وزن (وزن × تعداد) — با گرد کردن برای جلوگیری از 0.30000000000000004
 * ------------------------------------------------------------------ */
function calculateTotalWeight(allItems = []) {
    const totalWeight = allItems.reduce((sum, item) => {
        return sum + (Number(item.weight || 0) * Number(item.quantity || 1));
    }, 0);

    document.getElementById('packWeight').value = Math.round(totalWeight * 1000) / 1000;
}
