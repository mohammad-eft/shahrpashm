
(() => {
    const totalBlock = document.getElementById('totalBlock');
    const cartItemsBlock = document.getElementById('cartItemsBlock');
    const orderBasket = document.getElementById('orderBasket');

    if (!totalBlock || !cartItemsBlock) return;

    // خواندن اطلاعات LocalStorage
    const readArray = (key) => {
        try {
            const value = JSON.parse(localStorage.getItem(key) || '[]');
            return Array.isArray(value) ? value : [];
        } catch (error) {
            console.error(`خطا در خواندن ${key}:`, error);
            return [];
        }
    };

    const products = readArray('shahrpashProducts');
    const packs = readArray('packs');

    // تبدیل مقادیر به عدد
    const number = (value) => {
        const parsed = Number(value);
        return Number.isFinite(parsed) ? parsed : 0;
    };

    // فرمت قیمت
    const formatPrice = (value) => {
        return number(value).toLocaleString('fa-IR');
    };

    // جلوگیری از تزریق HTML
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));

    // شناسه محصول
    const getProductId = (product) => {
        return product.id || product.product_id;
    };

    // شناسه یکتای ردیف محصول
    const productCartKey = (product) => {
        if (product.cart_key) {
            return String(product.cart_key);
        }

        const productId = getProductId(product);
        const featureValueId = product.feature_value_id;

        if (featureValueId) {
            return `${productId}:${featureValueId}`;
        }

        return `product:${productId}`;
    };

    // قیمت اصلی محصول
    const getOriginalPrice = (item) => {
        return number(
            item.primary_price ??
            item.original_price ??
            item.primaryPrice ??
            item.price
        );
    };

    // قیمت نهایی: سوم، سپس دوم، سپس اول
    // third_price خالی = قیمت سوم ندارد | third_price = 0 = رایگان
    const hasValue = (value) => value !== undefined && value !== null && value !== '';

    const hasThirdPrice = (item) => {
        if (!item) return false;

        // وجود مقدار third_price (حتی صفر) از فلگ قدیمی مهم‌تر است.
        const raw = item.third_price ?? item.thirdPrice;
        if (hasValue(raw)) return true;

        return item.has_third_price === true || item.has_third_price === 1 ||
            item.has_third_price === '1' || item.has_third_price === 'true';
    };

    // شماره‌ی استعلام قیمت که لاراول به صورت window.footerPhone می‌فرستد
    const inquiryText = () => {
        const phone = window.footerPhone
            ?? window.settingFooterPhone
            ?? document.querySelector('[data-footer-phone]')?.dataset.footerPhone
            ?? '';
        const cleanPhone = String(phone || '').trim();
        return cleanPhone ? `جهت استعلام قیمت ${cleanPhone}` : 'جهت استعلام قیمت';
    };

    const getPrice = (item) => {
        const thirdPrice = hasThirdPrice(item) ? number(item.third_price ?? item.thirdPrice) : 0;
        const secondaryPrice = number(item.secondary_price ?? item.special_price ?? item.secondaryPrice);
        const primaryPrice = getOriginalPrice(item);

        if (hasThirdPrice(item)) return thirdPrice;
        if (secondaryPrice > 0) return secondaryPrice;
        if (primaryPrice > 0) return primaryPrice;

        // سازگاری با ساختار قدیمی سبد خرید
        if (item.price !== undefined && item.discunt === undefined) {
            return number(item.price);
        }

        return Math.max(0, primaryPrice - number(item.discunt));
    };

    // اختلاف قیمت اصلی و قیمت نهایی؛ در صورت وجود قیمت سوم، قیمت دوم کاملاً نادیده گرفته می‌شود.
    const getDiscount = (item) => {
        const originalPrice = getOriginalPrice(item);
        return Math.max(0, originalPrice - getPrice(item));
    };

    // نمایش قیمت مطابق اولویت: قیمت سوم، سپس دوم، سپس اول.
    // در حالت تخفیف، فقط قیمت اصلی خط‌خورده و قیمت نهایی نمایش داده می‌شود.
    const getPriceHtml = (item) => {
        const originalPrice = getOriginalPrice(item);
        const finalPrice = getPrice(item);
        const isFree = hasThirdPrice(item) && finalPrice === 0;
        const isInquiry = !hasThirdPrice(item) && finalPrice <= 0;
        const hasSpecialPrice = hasThirdPrice(item) || number(item.secondary_price ?? item.special_price ?? item.secondaryPrice) > 0;

        if (isInquiry) {
            return `<span class="font-bold text-amber-700 text-xs sm:text-sm">${escapeHtml(inquiryText())}</span>`;
        }

        if (isFree) {
            return `<div class="flex flex-col items-start gap-0.5">${originalPrice > 0 ? `<span class="text-xs text-gray-400 line-through in-fa">${formatPrice(originalPrice)}</span>` : ''}<span class="font-bold text-emerald-700 text-sm sm:text-base price">رایگان</span></div>`;
        }

        if (hasSpecialPrice && originalPrice > finalPrice) {
            return `
                <div class=\"flex flex-col items-start gap-0.5\">
                    <span class=\"text-xs text-gray-400 line-through in-fa\">${formatPrice(originalPrice)}</span>
                    <span class=\"font-bold text-gray-800 text-sm sm:text-base in-fa price\">${formatPrice(finalPrice)}</span>
                </div>
            `;
        }

        return `<p class=\"font-bold text-gray-800 text-sm sm:text-base in-fa price\">${formatPrice(finalPrice)}</p>`;
    };

    // تصویر محصول
    const getImage = (item) => {
        return item.img ||
            item.mainImg ||
            item.image ||
            item.path ||
            '';
    };

    // عنوان محصول
    const getTitle = (item) => {
        return item.product_name ||
            item.title ||
            item.name ||
            'محصول';
    };

    // توضیحات محصول
    const getDescription = (item) => {
        return item.summary ||
            item.description ||
            '';
    };

    // موجودی
    const getStock = (item) => {
        return Math.max(
            0,
            number(item.stock ?? item.count)
        );
    };

    // نمایش ویژگی‌های محصول
    const getFeatureHtml = (product) => {
        let features = product.selected_features;

        if (!Array.isArray(features)) {
            features = [];
        }

        return features.map((feature) => {

            if (typeof feature === 'string') {
                return `<span>${escapeHtml(feature)}</span>`;
            }

            const name = String(
                feature.feature ||
                feature.name ||
                feature.feature_name ||
                ''
            ).trim();

            const value = String(
                feature.value ||
                feature.value_name ||
                feature.title ||
                ''
            ).trim();

            if (!value) return '';

            if (name === 'رنگ') {
                return `
                    <span
                        class="inline-block size-5 shrink-0 rounded-full border border-gray-300"
                        style="background-color:${escapeHtml(value)}"
                        title="${escapeHtml(value)}">
                    </span>
                `;
            }

            return `
                <span>
                    ${escapeHtml(name ? `${name}: ${value}` : value)}
                </span>
            `;

        }).filter(Boolean).join('');
    };

    let totalPrice = 0;
    let totalDiscount = 0;
    let hasItems = false;

    // مسیر تصویر
    const getImagePath = (image) => {
        const basePath = typeof imgPath !== 'undefined' ? imgPath : '';

        if (!image) return '';

        if (
            image.startsWith('http://') ||
            image.startsWith('https://') ||
            image.startsWith('/')
        ) {
            return image;
        }

        return basePath + image;
    };

    // نمایش محصول
    const renderProduct = (product) => {

        const productId = getProductId(product);

        if (!productId) return;

        const key = productCartKey(product);

        const quantity = Math.max(
            0,
            number(product.quantity)
        );

        const stock = getStock(product);
        const unitPrice = getPrice(product);
        const discount = getDiscount(product);

        const featureHtml = getFeatureHtml(product);
        const image = getImage(product);
        const title = getTitle(product);
        const description = getDescription(product);

        const wrapper = document.createElement('div');

        wrapper.className = 'lg:col-span-2 space-y-3 products cartPages parentItem';

        wrapper.dataset.productId = productId;
        wrapper.dataset.cartKey = key;

        wrapper.innerHTML = `
            <div class="bg-white rounded-2xl p-4 flex gap-4 items-center shadow-sm border border-gray-100">

                <div class="w-16 h-20 sm:w-20 sm:h-24 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-xl flex items-center justify-center text-2xl shrink-0 overflow-hidden">

                    ${
                        image
                            ? `<img src="${escapeHtml(getImagePath(image))}" class="size-full object-cover" alt="">`
                            : ''
                    }

                </div>

                <div class="flex-1 min-w-0">

                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-bold text-gray-800 text-sm sm:text-base">
                            ${escapeHtml(title)}
                        </h3>
                        ${hasThirdPrice(product) ? '<span class="inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-amber-100 to-orange-100 border border-amber-200 px-2.5 py-1 text-[10px] font-extrabold text-amber-700 shadow-sm">★ قیمت ویژه</span>' : ''}
                    </div>

                    ${
                        description
                            ? `<p class="text-xs text-gray-500 mt-0.5 mb-2">${escapeHtml(description)}</p>`
                            : ''
                    }

                    ${
                        featureHtml
                            ? `<div class="flex flex-wrap items-center gap-2 text-xs text-indigo-700 mb-3">${featureHtml}</div>`
                            : ''
                    }

                    <div
                        class="w-full lg:w-1/4 p-2 flex gap-2 justify-center items-center rounded-xl addToCartBtns"
                        data-product-id="${escapeHtml(productId)}"
                        data-cart-key="${escapeHtml(key)}"
                        data-feature-value-id="${escapeHtml(product.feature_value_id || '')}"
                        data-count="${stock}"
                        data-original-price="${getOriginalPrice(product)}"
                        data-special-price="${number(product.secondary_price ?? product.special_price)}"
                        data-third-price="${hasThirdPrice(product) ? number(product.third_price ?? product.thirdPrice) : ''}"
                        data-selected-features="${escapeHtml(JSON.stringify(product.selected_features || []))}"
                    >

                        <button
                            type="button"
                            onclick="setCount(this)"
                            class="w-1/3 text-lg font-bold text-white flex justify-center items-center ${quantity >= stock ? 'cursor-no-drop' : 'cursor-pointer'}"
                            ${quantity >= stock ? 'disabled' : ''}
                            data-state="+">
                            +
                        </button>

                        <input
                            type="number"
                            class="w-1/3 text-sm text-center outline-none text-white"
                            readonly
                            value="${quantity}"
                        >

                        <button
                            type="button"
                            onclick="setCount(this)"
                            class="w-1/3 text-lg font-bold text-white flex justify-center items-center cursor-pointer"
                            data-state="-">
                            -
                        </button>

                    </div>
                </div>

                <div class="text-left shrink-0">

                    ${getPriceHtml(product)}

                    <p class="text-xs text-gray-400">
                        ${getPrice(product) <= 0 ? '' : 'تومان'}
                    </p>

                </div>

            </div>
        `;

        cartItemsBlock.append(wrapper);

        totalPrice += unitPrice * quantity;
        totalDiscount += discount * quantity;

        hasItems = true;
    };

    // نمایش پکیج
    const renderPack = (pack) => {

        const packId = pack.id || pack.pack_id;

        if (!packId) return;

        const quantity = Math.max(
            0,
            number(pack.quantity)
        );

        const stock = getStock(pack);
        const unitPrice = getPrice(pack);
        const discount = getDiscount(pack);

        const image = getImage(pack);
        const title = pack.product_name ||
            pack.title ||
            pack.name ||
            'پکیج';

        const description = getDescription(pack);

        const wrapper = document.createElement('div');

        wrapper.className = 'lg:col-span-2 space-y-3 products cartPages parentItem';

        wrapper.dataset.packId = packId;

        wrapper.innerHTML = `
            <div class="bg-white rounded-2xl p-4 flex gap-4 items-center shadow-sm border border-gray-100">

                <div class="w-16 h-20 sm:w-20 sm:h-24 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-xl flex items-center justify-center text-2xl shrink-0 overflow-hidden">

                    ${
                        image
                            ? `<img src="${escapeHtml(getImagePath(image))}" class="size-full object-cover" alt="">`
                            : ''
                    }

                </div>

                <div class="flex-1 min-w-0">

                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-bold text-gray-800 text-sm sm:text-base">
                            ${escapeHtml(title)}
                        </h3>
                        ${hasThirdPrice(pack) ? '<span class="inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-amber-100 to-orange-100 border border-amber-200 px-2.5 py-1 text-[10px] font-extrabold text-amber-700 shadow-sm">★ ویژه</span>' : ''}
                    </div>

                    ${
                        description
                            ? `<p class="text-xs text-gray-500 mt-0.5 mb-3">${escapeHtml(description)}</p>`
                            : ''
                    }

                    <div
                        class="w-full lg:w-1/4 p-2 flex gap-2 justify-center transition-all duration-300 hover:bg-(--green-btn) group cursor-pointer bg-(--light-green-btn) items-center rounded-xl addPackToCartBtn"
                        data-pack-id="${escapeHtml(packId)}"
                    >

                        <button
                            type="button"
                            onclick="setPackCount(this)"
                            class="w-1/3 text-lg font-bold transition-all duration-300 text-(--primary-text-color) group-hover:text-white flex justify-center items-center ${quantity >= stock ? 'cursor-no-drop' : 'cursor-pointer'}"
                            ${quantity >= stock ? 'disabled' : ''}
                            data-state="+">
                            +
                        </button>

                        <input
                            type="number"
                            class="w-1/3 text-sm text-center outline-none transition-all duration-300 text-(--primary-text-color) group-hover:text-white in-fa"
                            readonly
                            value="${quantity}"
                        >

                        <button
                            type="button"
                            onclick="setPackCount(this)"
                            class="w-1/3 text-lg font-bold transition-all duration-300 text-(--primary-text-color) group-hover:text-white flex justify-center items-center cursor-pointer"
                            data-state="-">
                            -
                        </button>

                    </div>
                </div>

                <div class="text-left shrink-0">

                    ${getPriceHtml(pack)}

                    <p class="text-xs text-gray-400">
                        ${getPrice(pack) <= 0 ? '' : 'تومان'}
                    </p>

                </div>

            </div>
        `;

        cartItemsBlock.append(wrapper);

        totalPrice += unitPrice * quantity;
        totalDiscount += discount * quantity;

        hasItems = true;
    };

    // نمایش محصولات و پکیج‌ها
    products.forEach(renderProduct);
    packs.forEach(renderPack);

    // محاسبه جمع کل
    if (hasItems) {

        totalBlock.classList.remove('hidden');

        const totalPriceEl = totalBlock.querySelector('#totalPriceEl');
        const discountEl = totalBlock.querySelector('#discountEl');
        const discountBlock = totalBlock.querySelector('.discountBlock');

        if (totalPriceEl) {
            totalPriceEl.innerText = formatPrice(totalPrice);
            totalPriceEl.dataset.price = totalPrice;
        }

        if (discountEl) {
            discountEl.innerText = `${formatPrice(totalDiscount)} تومان`;
        }

        if (discountBlock) {
            discountBlock.classList.toggle('hidden', totalDiscount <= 0);
            discountBlock.classList.toggle('flex', totalDiscount > 0);
        }

    } else {

        totalBlock.classList.add('hidden');

        cartItemsBlock.innerHTML = `
            <div class="lg:col-span-2 bg-white rounded-2xl p-8 text-center text-gray-500">
                سبد خرید شما خالی است.
            </div>
        `;
    }

    // بستن پاپ‌آپ با کلیک بیرون آن
    const closePopupOnOutsideClick = () => {

        if (
            !orderBasket ||
            !orderBasket.parentElement ||
            !orderBasket.parentElement.children[1]
        ) {
            return;
        }

        document.addEventListener('click', (event) => {

            const popup = orderBasket.parentElement.children[1];

            if (
                !orderBasket.contains(event.target) &&
                !popup.contains(event.target)
            ) {

                if (typeof popupFlag !== 'undefined') {
                    popupFlag = false;
                }

                popup.classList.add('invisible', 'opacity-0');
            }
        });
    };

    closePopupOnOutsideClick();

})();
