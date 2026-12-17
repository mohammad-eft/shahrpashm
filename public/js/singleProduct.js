let localProducts = JSON.parse(localStorage.getItem('shahrpashProducts') || '[]');
let addToCartBtns = document.querySelectorAll('.addToCartBtns');

const hasFeatureSelector = !!document.getElementById('productFeatureSelector');

// بازیابی سبد خرید برای محصولات ساده
// صفحه محصولات متغیر توسط اسکریپت اختصاصی خودش مدیریت می‌شود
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
            const finalPrice = specialPrice > 0 ? specialPrice : originalPrice;

            if (stock < 1 || finalPrice <= 0) {
                btn.innerHTML = `
                    <button type="button" disabled aria-label="تماس جهت استعلام" title="تماس جهت استعلام"
                        class="w-full px-4 h-full bg-(--pastel-pink) flex gap-2 justify-center items-center rounded-xl relative after:absolute after:w-full after:h-full after:content-[''] after:top-0 after:right-0 after:bg-white/30 after:rounded-xl transition-all duration-300 cursor-not-allowed opacity-50">
                        <span class="lg:text-sm text-[10px] text-white font-bold transition-all duration-300">تماس جهت استعلام</span>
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

        const primaryPrice = Number(variant.dataset.primaryPrice || 0);
        const specialPrice = Number(variant.dataset.secondaryPrice || 0);

        if (specialPrice > 0 && primaryPrice > specialPrice) {

            const discountPercent = Math.round(
                (1 - specialPrice / primaryPrice) * 100
            );

            priceBox.classList.remove('hidden');
            priceBox.classList.add('flex');

            const abolishedPrice = priceBox.querySelector('.abolished');
            const mainPrice = priceBox.querySelector('.mainPrice');
            const percent = priceBox.querySelector('.percent');

            if (abolishedPrice) {
                abolishedPrice.innerText = primaryPrice.toLocaleString('fa-IR');
            }

            if (mainPrice) {
                mainPrice.innerText = specialPrice.toLocaleString('fa-IR');
            }

            if (percent) {
                percent.innerText = discountPercent.toLocaleString('fa-IR') + '٪';
            }

            const footerOldPrice = footerPrice.querySelector('.abolished');
            const footerMainPrice = footerPrice.querySelector('.mainPrice');

            if (footerOldPrice) {
                footerOldPrice.classList.remove('hidden');
                footerOldPrice.classList.add('flex');
                footerOldPrice.innerText = primaryPrice.toLocaleString('fa-IR');
            }

            if (footerMainPrice) {
                footerMainPrice.innerText = specialPrice.toLocaleString('fa-IR');
            }

        } else {

            const finalPrice = primaryPrice;

            const mainPrice = priceBox.querySelector('.mainPrice');
            const footerMainPrice = footerPrice.querySelector('.mainPrice');
            const footerOldPrice = footerPrice.querySelector('.abolished');

            if (mainPrice) {
                mainPrice.innerText = finalPrice.toLocaleString('fa-IR');
            }

            if (footerMainPrice) {
                footerMainPrice.innerText = finalPrice.toLocaleString('fa-IR');
            }

            if (footerOldPrice) {
                footerOldPrice.classList.add('hidden');
                footerOldPrice.classList.remove('flex');
            }

            const priceOldWrap = priceBox.querySelector('.secondary-price');

            if (priceOldWrap) {
                priceOldWrap.classList.add('hidden');
                priceOldWrap.classList.remove('flex');
            }

            const percent = priceBox.querySelector('.percent');

            if (percent) {
                percent.classList.add('hidden');
            }
        }
    });
});
