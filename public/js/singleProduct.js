// شماره تماس استعلام قیمت از متغیر داینامیک صفحه دریافت می‌شود.
function getSingleProductInquiryText() {
    const phone = window.footerPhone
        ?? window.settingFooterPhone
        ?? document.querySelector('[data-footer-phone]')?.dataset.footerPhone
        ?? '';
    const cleanPhone = String(phone || '').trim();
    return cleanPhone ? ` استعلام قیمت ${cleanPhone}` : ' استعلام قیمت';
}

function escapeSingleHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    }[char]));
}

// برای قیمت «رایگان» یا «استعلام قیمت» کلمه‌ی «تومان» کنار قیمت نمایش داده نمی‌شود
function toggleCurrencyUnit(priceEl, hide) {
    const unit = priceEl?.nextElementSibling;
    if (unit && unit.textContent.trim() === 'تومان') {
        unit.classList.toggle('hidden', hide);
    }
}

let localProducts = JSON.parse(localStorage.getItem('shahrpashProducts') || '[]');
let addToCartBtns = document.querySelectorAll('.addToCartBtns');

const hasFeatureSelector = !!document.getElementById('productFeatureSelector');

// بازیابی سبد خرید برای محصولات ساده
// محصولات متغیر توسط اسکریپت اختصاصی خودشان مدیریت می‌شوند
if (!hasFeatureSelector) {

    addToCartBtns.forEach(btn => {
        const cartItem = localProducts.find(item =>
            String(item.id) === String(productId) &&
            !item.feature_value_id
        );

        if (cartItem) {
            btn.dataset.cartKey = cartItem.cart_key || `product:${cartItem.id}`;

            if (typeof renderProductQuantityControl === 'function') {
                renderProductQuantityControl(btn, cartItem);
            }
        }
    });

    // بررسی موجودی
    addToCartBtns.forEach(btn => {
        const cartItem = localProducts.find(item =>
            String(item.id) === String(productId) &&
            !item.feature_value_id
        );

        if (!cartItem) {
            const stock = Number(btn.dataset.count || 0);
            const originalPrice = Number(btn.dataset.originalPrice || 0);
            const specialPrice = Number(btn.dataset.specialPrice || 0);
            const hasThirdPrice = btn.dataset.thirdPrice !== undefined && btn.dataset.thirdPrice !== '';
            const thirdPrice = Number(btn.dataset.thirdPrice || 0);
            const finalPrice = hasThirdPrice ? thirdPrice : (specialPrice > 0 ? specialPrice : originalPrice);

            // قیمت سوم = ۰ یعنی رایگان و خرید مجاز است؛ بدون قیمت سوم و با قیمت ۰ یعنی استعلام قیمت
            const noPrice = finalPrice <= 0 && !hasThirdPrice;
            if (noPrice) {
                const label = ' استعلام کلیک کنید';
                const safeLabel = escapeSingleHtml(label);
                const phone = String(window.footerPhone || window.settingFooterPhone || '').trim();
                btn.innerHTML = `
                    <a href="tel:${phone}"
                       aria-label="${safeLabel}" title="${safeLabel}"
                       class="w-full h-full px-4 bg-(--pastel-pink) flex gap-2 justify-center items-center rounded-xl transition-all duration-300 cursor-pointer">
                        <span class="lg:text-sm text-[10px] text-white font-bold transition-all duration-300">${safeLabel}</span>
                    </a>
                `;
            } else if (stock < 1) {
                const label = escapeSingleHtml(getSingleProductInquiryText());
                btn.innerHTML = `
                    <button type="button" disabled aria-label="${label}" title="${label}"
                        class="w-full px-4 h-full bg-(--pastel-pink) flex gap-2 justify-center items-center rounded-xl relative after:absolute after:w-full after:h-full after:content-[''] after:top-0 after:right-0 after:bg-white/30 after:rounded-xl transition-all duration-300 cursor-not-allowed opacity-50">
                        <span class="lg:text-sm text-[10px] text-white font-bold transition-all duration-300">${label}</span>
                    </button>
                `;
            }
        }
    });
}

// گالری تصاویر
document.querySelectorAll('.gallery').forEach(item => {
    item.addEventListener('click', () => {
        const mainImage = document.querySelector('#mainImage');
        const image = item.querySelector('img');

        if (mainImage && image) {
            mainImage.src = image.src;
        }
    });
});

// انتخاب متغیرهای قدیمی
let allVariants = document.querySelectorAll('.variants');
let priceBox = document.getElementById('priceBox');
let footerPrice = document.getElementById('footer-price');

allVariants.forEach(variant => {
    variant.addEventListener('click', () => {

        allVariants.forEach(vari => {
            vari.classList.remove('ring-4', 'ring-offset-2', 'ring-blue-500');
            vari.classList.add('ring-1', 'ring-offset-5', 'ring-gray-300');
            vari.innerHTML = '';
        });

        variant.classList.remove('ring-1', 'ring-offset-5', 'ring-gray-300');
        variant.classList.add('ring-4', 'ring-offset-2', 'ring-blue-500');

        variant.innerHTML = `
            <svg class="size-5 text-white" aria-hidden="true"
                 xmlns="http://www.w3.org/2000/svg"
                 width="24" height="24" fill="none"
                 viewBox="0 0 24 24">
                <path stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M5 11.917 9.724 16.5 19 7.5" />
            </svg>
        `;

        if (!priceBox || !footerPrice) return;

        const primaryRaw = variant.dataset.primaryPrice ?? variant.dataset.originalPrice;
        const secondaryRaw = variant.dataset.secondaryPrice ?? variant.dataset.specialPrice;
        const thirdRaw = variant.dataset.thirdPrice;

        const primaryPrice = primaryRaw !== undefined && primaryRaw !== '' ? Number(primaryRaw) : 0;
        const specialPrice = secondaryRaw !== undefined && secondaryRaw !== '' ? Number(secondaryRaw) : 0;
        // فقط null/رشته خالی یعنی قیمت ویژه وجود ندارد؛ صفر یعنی رایگان.
        const hasThirdPrice = thirdRaw !== undefined && thirdRaw !== '';
        const thirdPrice = hasThirdPrice ? Number(thirdRaw) : null;
        const finalPrice = hasThirdPrice ? thirdPrice : (specialPrice > 0 ? specialPrice : primaryPrice);

        const hasSecondary = specialPrice > 0;
        const hasThird = hasThirdPrice;

        // قیمت انتخاب‌شده باید دقیقاً با همان ترکیب به addToCart برسد.
        // همه‌ی دکمه‌ها (دسکتاپ + نوار موبایل) باید همین قیمت‌ها را داشته باشند.
        document.querySelectorAll('.addToCartBtns').forEach(selectedCartButton => {
            selectedCartButton.dataset.originalPrice = String(primaryPrice);
            selectedCartButton.dataset.specialPrice = String(specialPrice);
            if (hasThirdPrice) {
                selectedCartButton.dataset.thirdPrice = String(thirdPrice);
            } else {
                delete selectedCartButton.dataset.thirdPrice;
            }
        });
        const isFree = hasThird && finalPrice === 0;          // قیمت سوم صفر = رایگان
        const isInquiry = !hasThird && finalPrice <= 0;       // قیمت صفر و بدون قیمت سوم = استعلام قیمت
        const showOldPrice = primaryPrice > 0 && (hasSecondary || hasThird) && finalPrice < primaryPrice && !isInquiry;
        const priceLabel = isFree
            ? 'رایگان'
            : (isInquiry ? ' استعلام کلیک کنید' : finalPrice.toLocaleString('fa-IR'));

        priceBox.classList.remove('hidden');
        priceBox.classList.add('flex');

        const abolishedPrice = priceBox.querySelector('.abolished');
        const mainPrice = priceBox.querySelector('.mainPrice');
        const percent = priceBox.querySelector('.percent');
        const footerOldPrice = footerPrice.querySelector('.abolished');
        const footerMainPrice = footerPrice.querySelector('.mainPrice');
        const oldPriceWrap = priceBox.querySelector('.secondary-price');

        if (abolishedPrice) {
            abolishedPrice.innerText = showOldPrice ? primaryPrice.toLocaleString('fa-IR') : '';
            abolishedPrice.classList.toggle('hidden', !showOldPrice);
        }

        if (mainPrice) {
            mainPrice.innerText = priceLabel;
            toggleCurrencyUnit(mainPrice, isFree || isInquiry);
        }

        if (footerOldPrice) {
            footerOldPrice.innerText = showOldPrice ? primaryPrice.toLocaleString('fa-IR') : '';
            footerOldPrice.classList.toggle('hidden', !showOldPrice);
            footerOldPrice.classList.toggle('flex', showOldPrice);
        }

        if (footerMainPrice) {
            footerMainPrice.innerText = priceLabel;
            toggleCurrencyUnit(footerMainPrice, isFree || isInquiry);
        }

        if (oldPriceWrap) {
            oldPriceWrap.classList.toggle('hidden', !showOldPrice);
            oldPriceWrap.classList.toggle('flex', showOldPrice);
        }

        if (percent) {
            if (showOldPrice && !isInquiry && finalPrice < primaryPrice) {
                percent.innerText = Math.round((1 - finalPrice / primaryPrice) * 100).toLocaleString('fa-IR') + '٪';
                percent.classList.remove('hidden');
            } else {
                percent.innerText = '';
                percent.classList.add('hidden');
            }
        }
    });
});
