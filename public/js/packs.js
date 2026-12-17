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
    const price = Number(value.special_price || value.original_price || 0);

    variantPrice.innerHTML = `
        <div class="flex items-center justify-between gap-3">
            <span>قیمت این ترکیب:</span>
            <strong>${formatPrice(price)} تومان</strong>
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
            price: Number(
                currentVariantValue.special_price ||
                currentVariantValue.original_price ||
                0
            ),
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
                price: Number(product.price || 0),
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
                            قیمت واحد: ${formatPrice(item.price)} تومان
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
                            ${formatPrice(itemTotal)} تومان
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
