
const itemQuantities = {};
const selectedItems = [];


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

function openVariantModal(productId) {
    currentProductId = String(productId);
    currentVariantPath = [];
    currentVariantValue = null;

    const product = variableProducts[currentProductId];

    document.getElementById('variantProductTitle').textContent =
        product.title;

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
            <option value="">انتخاب ${feature.name}</option>
            ${feature.values.map(value => `
                <option value="${value.id}">
                    ${value.name}
                </option>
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

                wrapper.querySelectorAll('select').forEach(el => {
                    el.value = '';
                });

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
    const price = Number(
        value.special_price || value.original_price || 0
    );

    variantPrice.innerHTML = `
        <div class="flex items-center justify-between gap-3">
            <span>قیمت این ترکیب:</span>
            <strong>${formatPrice(price)} تومان</strong>
        </div>
    `;

    variantPrice.classList.remove('hidden');
    confirmVariant.disabled = false;
}

confirmVariant?.addEventListener('click', function () {
    if (!currentVariantValue || !currentProductId) return;

    const product = variableProducts[currentProductId];

    const duplicate = selectedItems.some(item =>
        String(item.product_id) === currentProductId &&
        String(item.product_feature_value_id) ===
        String(currentVariantValue.id)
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

document.getElementById('closeVariantModal')
    ?.addEventListener('click', closeVariantModal);

document.getElementById('cancelVariant')
    ?.addEventListener('click', closeVariantModal);


function renderSelectedItems() {
    const selectedValues = booksMultiSelect
        ? booksMultiSelect.selectedValues.map(String)
        : [];

    // محصولات ثابت
    // (محصول متغیر هرگز به‌عنوان «ثابت» ارسال نمی‌شود؛ سرور آن را رد می‌کند)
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

    // محصولات متغیر
    const variableItems = selectedItems.map(item => ({
        ...item,
        key: `${item.product_id}-${item.product_feature_value_id}`,
        quantity: Number(item.quantity || 1)
    }));

    const allItems = [
        ...fixedItems,
        ...variableItems
    ];

    // تعدادِ محصولاتی که دیگر انتخاب نیستند پاک شود
    const activeKeys = new Set(fixedItems.map(item => item.key));
    Object.keys(itemQuantities).forEach(key => {
        if (!activeKeys.has(key)) delete itemQuantities[key];
    });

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
            value="${item.quantity}">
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
                        <div class="flex items-center gap-2" dir="ltr">
                            <button
                                type="button"
                                data-item-action="decrease"
                                data-item-key="${escapeHtml(item.key)}"
                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-300 bg-white text-lg font-bold text-slate-600 transition hover:bg-slate-100"
                                aria-label="کاهش تعداد"
                            >−</button>

                            <span class="min-w-[28px] text-center text-sm font-bold text-slate-700">
                                ${item.quantity}
                            </span>

                            <button
                                type="button"
                                data-item-action="increase"
                                data-item-key="${escapeHtml(item.key)}"
                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-300 bg-white text-lg font-bold text-slate-600 transition hover:bg-slate-100"
                                aria-label="افزایش تعداد"
                            >+</button>
                        </div>

                        <span class="font-medium text-indigo-600 text-sm">
                            ${formatPrice(itemTotal)} تومان
                        </span>

                        <button
                            type="button"
                            data-item-action="remove"
                            data-item-key="${escapeHtml(item.key)}"
                            class="text-xs font-medium text-rose-500 transition hover:text-rose-700"
                        >حذف از پک</button>
                    </div>

                </div>
            `;
        }).join('');
    }

    // مجموع قیمت با احتساب تعداد
    const total = allItems.reduce(
        (sum, item) =>
            sum + (Number(item.price || 0) * Number(item.quantity || 1)),
        0
    );

    // مجموع وزن با احتساب تعداد
    calculateTotalWeight(allItems);

    totalPriceSpan.textContent = formatPrice(total) + ' تومان';

    document.getElementById('packPrice').value = total;
}


// مدیریت تعداد و حذف محصولات از پک
// باگ قبلی: این listener هنگام لود فایل روی selectedItemsList ثبت می‌شد، در حالی که
// آن متغیر بعداً در بلید تعریف می‌شود → ReferenceError و دکمه‌های + / − کار نمی‌کردند.
function handleSelectedItemsClick(e) {
    const button = e.target.closest('[data-item-action][data-item-key]');
    if (!button) return;

    const key = button.dataset.itemKey;
    const action = button.dataset.itemAction;

    // محصول متغیر
    const variableIndex = selectedItems.findIndex(item =>
        `${item.product_id}-${item.product_feature_value_id}` === key
    );

    if (variableIndex !== -1) {
        const item = selectedItems[variableIndex];

        if (action === 'increase') {
            item.quantity = Number(item.quantity || 1) + 1;
        } else if (action === 'decrease') {
            item.quantity = Number(item.quantity || 1) - 1;
        }

        if (action === 'remove' || item.quantity <= 0) {
            const productId = String(item.product_id);
            const valueId = String(item.product_feature_value_id);

            selectedItems.splice(variableIndex, 1);

            // تیک ترکیب حذف‌شده را از لیست انتخاب محصولات هم بردار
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
    const fixedProductId = key.replace(/-fixed$/, '');
    const isFixedItem = key.endsWith('-fixed');

    if (!isFixedItem || !booksMultiSelect) return;

    const currentQuantity = Number(itemQuantities[key] || 1);

    if (action === 'increase') {
        itemQuantities[key] = currentQuantity + 1;
        renderSelectedItems();
    } else if (action === 'decrease') {
        const nextQuantity = currentQuantity - 1;

        if (nextQuantity <= 0) {
            delete itemQuantities[key];
            booksMultiSelect.unselect(fixedProductId);
        } else {
            itemQuantities[key] = nextQuantity;
            renderSelectedItems();
        }
    } else if (action === 'remove') {
        delete itemQuantities[key];
        booksMultiSelect.unselect(fixedProductId);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('selectedItemsList');

    if (list) {
        list.addEventListener('click', handleSelectedItemsClick);
    }
});

function calculateTotalWeight(allItems = []) {
    const totalWeight = allItems.reduce((sum, item) => {
        return sum +
            (Number(item.weight || 0) * Number(item.quantity || 1));
    }, 0);

    document.getElementById('packWeight').value = Math.round(totalWeight * 1000) / 1000;
}
