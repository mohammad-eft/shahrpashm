const selectedItems = [];


let currentProductId = null;
let currentVariantPath = [];
let currentVariantValue = null;

const variantModal = document.getElementById('variantModal');
const variantLevels = document.getElementById('variantLevels');
const variantPrice = document.getElementById('variantPrice');
const confirmVariant = document.getElementById('confirmVariant');

function formatPrice(price) {
    return Number(price || 0).toLocaleString('en-US');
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

confirmVariant.addEventListener('click', function () {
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

    // selectedItems.push({
    //     product_id: currentProductId,
    //     product_feature_value_id: currentVariantValue.id,
    //     title: product.title,
    //     attributes: [...currentVariantPath],
    //     price: Number(
    //         currentVariantValue.special_price ||
    //         currentVariantValue.original_price ||
    //         0
    //     ),
    // });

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
        weight: Number(currentVariantValue.weight ?? product.weight ?? 0)
    }); 

    renderSelectedItems();
    closeVariantModal();
});

document.getElementById('closeVariantModal')
    .addEventListener('click', closeVariantModal);

document.getElementById('cancelVariant')
    .addEventListener('click', closeVariantModal);

function renderSelectedItems() {
    const selectedValues = booksMultiSelect
        ? booksMultiSelect.selectedValues.map(String)
        : [];

    // const fixedItems = selectedValues.map(productId => {
    //     const product = booksData[productId];

    //     return {
    //         product_id: productId,
    //         product_feature_value_id: null,
    //         title: product.title,
    //         attributes: [],
    //         price: Number(product.price || 0),
    //     };
    // });

    const fixedItems = selectedValues.map(productId => {
        const product = booksData[productId];

        return {
            product_id: productId,
            product_feature_value_id: null,
            title: product.title,
            attributes: [],
            price: Number(product.price || 0),
            weight: Number(product.weight || 0)
        };
    });

    const allItems = [
        ...fixedItems,
        ...selectedItems,
    ];

    const inputsContainer = document.getElementById('productItemsInputs');

    inputsContainer.innerHTML = allItems.map((item, index) => `
        <input type="hidden"
            name="product_items[${index}][product_id]"
            value="${item.product_id}">

        <input type="hidden"
            name="product_items[${index}][product_feature_value_id]"
            value="${item.product_feature_value_id ?? ''}">
    `).join('');

    selectedCountSpan.textContent = allItems.length;

    if (!allItems.length) {
        selectedItemsList.innerHTML =
            '<p class="text-slate-400 italic text-center py-4">هنوز محصولی انتخاب نشده است</p>';
    } else {
        selectedItemsList.innerHTML = allItems.map(item => {
            const attributes = item.attributes
                .map(attr => attr.value)
                .join(' / ');

            return `
                <div class="flex justify-between items-center gap-3 py-2 border-b border-slate-100 last:border-0">
                    <div class="min-w-0">
                        <div class="font-medium text-slate-700">
                            ${item.title}
                        </div>

                        ${attributes ? `
                            <div class="mt-1 text-xs text-slate-400">
                                ${attributes}
                            </div>
                        ` : ''}
                    </div>

                    <span class="shrink-0 font-medium text-indigo-600">
                        ${formatPrice(item.price)} تومان
                    </span>
                </div>
            `;
        }).join('');
    }

    // محاسبه مجموع قیمت محصولات
    const total = allItems.reduce(
        (sum, item) => sum + Number(item.price || 0),
        0
    );

    // محاسبه مجموع وزن محصولات
   
    calculateTotalWeight();
    // نمایش مجموع قیمت
    totalPriceSpan.textContent = formatPrice(total) + ' تومان';

    // قرار دادن قیمت نهایی در فیلد قیمت پک
    document.getElementById('packPrice').value = total;


    
}

function calculateTotalWeight() {
    const initialFixedWeight = initialSelectedProductIds.reduce(
        (sum, productId) => {
            return sum + Number(booksData[String(productId)]?.weight || 0);
        },
        0
    );

    const currentFixedWeight = booksMultiSelect.data
        .filter(item => item.selected)
        .reduce((sum, item) => {
            return sum + Number(booksData[String(item.value)]?.weight || 0);
        }, 0);

    const initialVariableWeight = initialSelectedVariants.reduce(
        (sum, item) => {
            const product = variableProducts[String(item.product_id)];
            if (!product) return sum;

            const details = findVariantDetails(
                product.features || [],
                String(item.product_feature_value_id)
            );

            return sum + Number(
                details?.value?.weight ?? product.weight ?? 0
            );
        },
        0
    );

    const currentVariableWeight = selectedItems.reduce(
        (sum, item) => sum + Number(item.weight || 0),
        0
    );

    const addedWeight =
        (currentFixedWeight - initialFixedWeight) +
        (currentVariableWeight - initialVariableWeight);

    document.getElementById('packWeight').value =
        Math.max(0, initialPackWeight + addedWeight);
}