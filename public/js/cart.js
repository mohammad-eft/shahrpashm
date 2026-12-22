// آیتم‌هایی که بدون قیمت (و بدون قیمت سوم) وارد سبد شده‌اند حذف می‌شوند؛ آیتم رایگان (قیمت سوم = ۰) می‌ماند
; (function purgeZeroPriceItems() {
    try {
        const list = JSON.parse(localStorage.getItem('shahrpashProducts') || '[]')
        if (!Array.isArray(list)) return

        const clean = list.filter(item => hasThirdPrice(item) || getProductPrice(item) > 0)

        if (clean.length !== list.length) {
            localStorage.setItem('shahrpashProducts', JSON.stringify(clean))
        }
    } catch (error) { }
})()

    // پک‌های بدون قیمت یا با قیمت نهایی صفر از سبد حذف می‌شوند.
    ; (function purgeZeroPricePacks() {
        try {
            const list = JSON.parse(localStorage.getItem('packs') || '[]')
            if (!Array.isArray(list)) return

            const clean = list.filter(item => getPackPrice(item) > 0)

            if (clean.length !== list.length) {
                localStorage.setItem('packs', JSON.stringify(clean))
            }
        } catch (error) { }
    })()

// آیتم‌هایی که از قبل در سبد بوده‌اند هم فیلد جدید را بگیرند
; (function fillBasketPrices() {
    ['shahrpashProducts', 'packs'].forEach(key => {
        try {
            const list = JSON.parse(localStorage.getItem(key) || '[]')
            if (!Array.isArray(list)) return
            localStorage.setItem(key, JSON.stringify(list.map(setBasketPrices)))
        } catch (error) { }
    })
})()

let totalPriceEl = document.getElementById('totalPriceEl')
let discountEl = document.getElementById('discountEl')
let addPackToCartBtn = document.getElementById('addPackToCartBtn')
let cartItemsBlock = document.getElementById('cartItemsBlock')
let cartLink = document.getElementById('cartLink')
orderBasket = document.getElementById('orderBasket')
localProducts = JSON.parse(localStorage.getItem('shahrpashProducts'))
localPacks = JSON.parse(localStorage.getItem('packs'))
let popupFlag = false

function readCartProducts() {
    try {
        const value = JSON.parse(localStorage.getItem('shahrpashProducts') || '[]')
        return Array.isArray(value) ? value : []
    } catch (error) {
        return []
    }
}

function getProductCartKey(product) {
    if (product.cart_key) return String(product.cart_key)
    if (product.feature_value_id) return `${product.id}:${product.feature_value_id}`
    return `product:${product.id}`
}

function getContainerCartKey(container) {
    return String(container.dataset.cartKey || '')
}

function updateBasketQuantity(change) {
    if (typeof totalCartQuantity === 'undefined') {
        let packs = []
        try {
            packs = JSON.parse(localStorage.getItem('packs') || '[]') || []
        } catch (error) {
            packs = []
        }
        totalCartQuantity = readCartProducts().reduce((sum, item) => sum + Number(item.quantity || 0), 0)
            + packs.reduce((sum, item) => sum + Number(item.quantity || 0), 0)
    }

    totalCartQuantity = Math.max(0, Number(totalCartQuantity || 0) + Number(change || 0))
    if (orderBasket && orderBasket.children[1]) {
        orderBasket.children[1].innerText = totalCartQuantity
    }
}


// شماره تماس استعلام قیمت؛ مقدار از صفحه‌ی لاراول به صورت داینامیک ارسال می‌شود.
function getPriceInquiryText() {
    const phone = window.footerPhone
        ?? window.settingFooterPhone
        ?? document.querySelector('[data-footer-phone]')?.dataset.footerPhone
        ?? '';
    const cleanPhone = String(phone || '').trim();
    return cleanPhone ? `جهت استعلام قیمت ${cleanPhone}` : 'جهت استعلام قیمت';
}

/* ======================================================================
 *  قوانین قیمت (مشترک بین محصول و پک)
 *   - third_price خالی/null  = قیمت سوم ندارد
 *   - third_price = 0        = رایگان (قیمت ۰ حساب می‌شود و جمع سبد را خراب نمی‌کند)
 *   - بدون قیمت سوم: قیمت دوم (اگر > 0) وگرنه قیمت اصلی
 *   - قیمت نهایی ۰ و بدون قیمت سوم = «جهت استعلام قیمت + شماره»
 * ====================================================================== */
function hasPriceValue(value) {
    return value !== undefined && value !== null && value !== ''
}

function isTruthyFlag(value) {
    return value === true || value === 1 || value === '1' || value === 'true'
}

function hasThirdPrice(item) {
    if (!item) return false

    // وجود خود فیلد قیمت سوم ملاک اصلی است؛ مقدار 0 نیز قیمت معتبر و رایگان است.
    const raw = item.third_price ?? item.thirdPrice
    if (hasPriceValue(raw)) return true

    // فقط وقتی مقدار قیمت سوم واقعاً ارسال نشده، به فلگ تکیه می‌کنیم.
    return isTruthyFlag(item.has_third_price)
}

// پاسخ تازه‌ی API را استاندارد می‌کند (قبل از ذخیره در سبد)
function normalizePriceFields(item) {
    const raw = item.third_price ?? item.thirdPrice
    // third_price = 0 باید از null/undefined تفکیک شود.
    const has = hasPriceValue(raw) || isTruthyFlag(item.has_third_price)

    item.has_third_price = has
    item.third_price = has ? Number(raw ?? 0) : null
    item.primary_price = Number(item.primary_price ?? item.primaryPrice ?? item.original_price ?? item.price ?? 0)
    item.secondary_price = Number(item.secondary_price ?? item.secondaryPrice ?? item.special_price ?? 0)
    return item
}

// قیمت‌های واحدی که در ستون‌های سبد خرید ذخیره می‌شوند (بدون ضرب در تعداد)
// secendary_price: اول قیمت سوم (حتی صفر)، بعد قیمت دوم، وگرنه null
function setBasketPrices(item) {
    const secondary = Number(item.secondary_price ?? 0)

    item.primary_price = Number(item.primary_price ?? 0)
    item.secendary_price = hasThirdPrice(item)
        ? Number(item.third_price ?? item.thirdPrice ?? 0)
        : (secondary > 0 ? secondary : null)

    return item
}

function getProductPrice(product) {
    const special = Number(product.secondary_price ?? product.special_price ?? product.secondaryPrice ?? 0)
    const primary = Number(product.primary_price ?? product.original_price ?? product.primaryPrice ?? product.price ?? 0)

    // اولویت قطعی: قیمت سوم (حتی صفر)، سپس دوم، سپس اصلی
    if (hasThirdPrice(product)) return Number(product.third_price ?? product.thirdPrice ?? 0)
    return special > 0 ? special : primary
}

function isFreeItem(item) {
    return hasThirdPrice(item) && getProductPrice(item) === 0
}

function isInquiryItem(item) {
    return !hasThirdPrice(item) && getProductPrice(item) <= 0
}

// متن قیمت برای نمایش در سبد: رایگان / استعلام قیمت / عدد
function getCartPriceLabel(item) {
    if (isFreeItem(item)) return 'رایگان'
    if (isInquiryItem(item)) return getPriceInquiryText()
    return getProductPrice(item).toLocaleString('fa-IR')
}

// لینک «استعلام قیمت» (برای محصول و پکی که قیمت ندارد)؛ با کلیک تماس گرفته می‌شود
function getPriceInquiryLinkHtml(classes) {
    const phone = String(window.footerPhone || window.settingFooterPhone || '').trim()
    return `<a href="tel:${escapeCartHtml(phone)}" class="${classes}"><span class="font-bold">استعلام قیمت</span></a>`
}

function renderProductQuantityControl(container, product) {
    if (!container) return

    container.dataset.cartKey = getProductCartKey(product)
    container.dataset.count = String(Number(product.count || 0))
    container.dataset.featureValueId = product.feature_value_id ? String(product.feature_value_id) : ''

    const quantity = Number(product.quantity || 0)
    const count = Math.max(0, Number(product.count || 0))
    const reachedStock = count < 1 || quantity >= count

    const isPopup = container.closest('.parentItem') !== null

    container.innerHTML = `
        <div class="${isPopup ? 'w-full' : 'w-full h-full p-2'} transition-all py-2 duration-300 hover:brightness-110 group cursor-pointer bg-[#07563D] hover:bg-[#0B3F2F] text-white flex gap-2 justify-center items-center rounded-xl">

            <button
                onclick="event.stopPropagation(); setCount(this)"
                class="w-1/3 transition-all duration-300 text-white flex justify-center items-center text-lg font-bold ${reachedStock ? 'cursor-no-drop opacity-50' : 'cursor-pointer'}"
                ${reachedStock ? 'disabled' : ''}
                data-state="+">
                +
            </button>

            <input
                type="number"
                class="w-1/3 transition-all duration-300 text-white text-sm text-center outline-none in-fa"
                readonly
                value="${quantity}">

            <button
                onclick="event.stopPropagation(); setCount(this)"
                class="w-1/3 transition-all duration-300 text-white flex justify-center items-center text-lg font-bold cursor-pointer"
                data-state="-">
                -
            </button>

        </div>
    `
}

// قیمت صفر (یا ثبت‌نشده) = غیرقابل خرید
function containerHasNoPrice(container) {
    if (container.dataset.noPrice === '1') return true

    const original = container.dataset.originalPrice
    const special = container.dataset.specialPrice
    const third = container.dataset.thirdPrice
    // ویژگی data موجود ولی خالی (قیمت null در دیتابیس) هم یعنی «بدون قیمت»
    const hasPriceData = [original, special, third].some(value => value !== undefined)
    if (third !== undefined && third !== '') return false // قیمت سوم صفر هم قیمت معتبر و رایگان است

    return hasPriceData && !(Number(special || 0) > 0 || Number(original || 0) > 0)
}

function restoreProductAddButton(container) {
    if (!container) return

    const cartKey = container.dataset.cartKey || ''

    // اولویت: بدون قیمت ← استعلام قیمت | بدون موجودی ← ناموجود | وگرنه ← افزودن به سبد خرید
    if (containerHasNoPrice(container)) {
        container.innerHTML = getPriceInquiryLinkHtml('w-full h-full flex items-center justify-center bg-[#07563D] hover:bg-[#0B3F2F] text-white text-xs rounded-xl transition cursor-pointer')
    } else {
        const outOfStock = Number(container.dataset.count || 0) < 1
        const text = outOfStock ? 'ناموجود' : 'افزودن به سبد خرید'

        container.innerHTML = `
        <button type="button"
            ${outOfStock ? 'disabled' : 'onclick="addToCart(this)"'}
            aria-label="${text}"
            title="${text}"
            class="w-full h-full flex items-center justify-center gap-2 bg-[#07563D] hover:bg-[#0B3F2F] text-white text-xs rounded-xl transition ${outOfStock ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'}">
            <span class="font-bold">${text}</span>
        </button>`
    }

    if (cartKey) container.dataset.cartKey = cartKey
}

// همه‌ی دکمه‌های همین محصول/ترکیب (دسکتاپ و نوار موبایل)
function getSameProductContainers(container, cartKey) {
    const others = Array.from(document.querySelectorAll('.addToCartBtns')).filter(el =>
        el !== container
        && el.dataset.productId === container.dataset.productId
        && (el.dataset.cartKey === cartKey
            || (!el.dataset.cartKey && el.dataset.featureValueId === container.dataset.featureValueId)))
    return [container, ...others]
}

function syncProductQuantityControls(product) {
    const key = getProductCartKey(product)
    document.querySelectorAll('.addToCartBtns').forEach(container => {
        // کارت‌هایی که data-cart-key ندارند (مثل کارت‌های هوم) کلیدشان از شناسه ترکیب ساخته می‌شود
        const containerKey = getContainerCartKey(container) || (container.dataset.featureValueId
            ? `${container.dataset.productId}:${container.dataset.featureValueId}`
            : '')
        if (product.feature_value_id) {
            if (containerKey !== key) return
        } else {
            if (containerKey && containerKey !== key) return
            if (String(container.dataset.productId) !== String(product.id)) return
        }
        renderProductQuantityControl(container, product)
    })
}

function getCartTotalWeight() {
    const productsWeight = readCartProducts().reduce((sum, item) =>
        sum + Number(item.weight || 0) * Number(item.quantity || 0), 0)

    // وزن پک‌ها هم (وزن هر پک × تعداد) در وزن کل سبد حساب می‌شود
    const packsWeight = readCartPacks().reduce((sum, item) =>
        sum + Number(item.weight || 0) * Number(item.quantity || 0), 0)

    return productsWeight + packsWeight
}

// خط «تخفیف» خلاصه‌ی سفارش را با تغییر تعداد (بر اساس قیمت سوم/دوم/اصلی هر آیتم) به‌روز می‌کند
function updateCartDiscount(item, difference) {
    const el = document.getElementById('discountEl')
    if (!el) return

    const primary = Number(item.primary_price ?? item.original_price ?? 0)
    const perUnit = Math.max(0, primary - getProductPrice(item))
    const current = Number(el.dataset.discount || 0)
    const next = Math.max(0, current + perUnit * difference)

    el.dataset.discount = String(next)
    el.innerText = next.toLocaleString('fa-IR') + ' تومان'

    const block = el.closest('.discountBlock')
    if (block) {
        block.classList.toggle('hidden', next <= 0)
        block.classList.toggle('flex', next > 0)
    }
}

function addToCart(btn) {
    const container = btn.closest('.addToCartBtns')
    if (!container) return

    const productId = container.dataset.productId
    if (!productId) return

    const featureValueId = container.dataset.featureValueId || ''

    const cartKey = getContainerCartKey(container) || (featureValueId
        ? `${productId}:${featureValueId}`
        : `product:${productId}`)

    if (container.closest('#productFeatureSelector') || document.getElementById('productFeatureSelector')) {
        if (!featureValueId || !container.dataset.count || Number(container.dataset.count) < 1) return
    }

    let selectedFeatures = []

    try {
        selectedFeatures = JSON.parse(container.dataset.selectedFeatures || '[]')
        if (!Array.isArray(selectedFeatures)) selectedFeatures = []
    } catch (error) {
        selectedFeatures = []
    }

    const selectedStock = container.dataset.count !== undefined && container.dataset.count !== ''
        ? Number(container.dataset.count)
        : null

    const originalRaw = container.dataset.originalPrice ?? container.dataset.primaryPrice
    const specialRaw = container.dataset.specialPrice ?? container.dataset.secondaryPrice
    const thirdRaw = container.dataset.thirdPrice

    const originalPrice = originalRaw !== undefined && originalRaw !== ''
        ? Number(originalRaw)
        : null

    const specialPrice = specialRaw !== undefined && specialRaw !== ''
        ? Number(specialRaw)
        : null

    const thirdPrice = thirdRaw !== undefined && thirdRaw !== ''
        ? Number(thirdRaw)
        : null
    const hasThirdPriceData = thirdPrice !== null

    // قیمت صفر (و بدون قیمت سوم): افزودن ممنوع است و «استعلام قیمت» نمایش داده می‌شود
    // محصول متغیر باید قیمت ترکیب را داشته باشد؛ قیمت خود محصول معتبر نیست
    if ((containerHasNoPrice(container) && !hasThirdPriceData) || (featureValueId && originalPrice === null && specialPrice === null && thirdPrice === null)) {
        container.dataset.noPrice = '1'
        restoreProductAddButton(container)
        return
    }

    // قیمت معتبر است ولی موجودی تمام شده
    if (selectedStock !== null && selectedStock < 1) {
        restoreProductAddButton(container)
        return
    }
    const selectedWeight = container.dataset.weight !== undefined && container.dataset.weight !== ''
        ? Number(container.dataset.weight)
        : null

    if (cartLink) cartLink.classList.remove('hidden')

    btn.disabled = true
    btn.removeAttribute('onclick')
    btn.innerHTML = `
        <div class="w-5 h-5 border-2 border-white border-t-(--primary-text-color) rounded-full animate-spin"></div>
    `

    $.ajax({
        url: api + 'findProduct/' + productId,
        type: 'GET',
        dataType: 'json',

        success: function (response) {
            try {

                const products = readCartProducts()

                // یکسان‌سازی فیلدهای قیمت پاسخ API؛ third_price خالی (null) یعنی «قیمت سوم ندارد» و صفر یعنی «رایگان»
                normalizePriceFields(response)

                const existing = products.find(product =>
                    getProductCartKey(product) === cartKey
                )

                if (featureValueId) {
                    response.feature_value_id = String(featureValueId)
                    response.cart_key = cartKey
                    response.selected_features = selectedFeatures

                    if (selectedStock !== null) response.count = selectedStock

                    // قیمت محصول متغیر فقط از خود ترکیب می‌آید؛ قیمت‌های محصول اصلی نباید با آن قاطی شود
                    // اگر داده‌ی قیمت ترکیب روی دکمه وجود دارد، همان اولویت دارد؛
                    // در غیر این صورت قیمت‌های خود پاسخ API حفظ می‌شوند.
                    // برای محصول متغیر، تمام قیمت‌ها فقط متعلق به برگ انتخاب‌شده هستند؛
                    // قیمت‌های محصول مادر نباید به ترکیب انتخاب‌شده نشت کنند.
                    if (originalPrice !== null) response.primary_price = originalPrice
                    response.secondary_price = specialPrice ?? 0
                    response.third_price = thirdPrice !== null ? Number(thirdPrice) : null
                    response.has_third_price = thirdPrice !== null
                } else {
                    response.cart_key = cartKey
                    if (originalPrice !== null) response.primary_price = originalPrice
                    if (specialPrice !== null) response.secondary_price = specialPrice
                    if (thirdPrice !== null) { response.third_price = thirdPrice; response.has_third_price = true }
                }

                response.price = getProductPrice(response)
                setBasketPrices(response)

                // وزن: اگر از دکمه (محصول ثابت یا ترکیب متغیر) اومده همون، وگرنه از API
                if (selectedWeight !== null) response.weight = selectedWeight
                response.weight = Number(response.weight || 0)

                // قیمت نهایی صفر یا نامشخص: به سبد اضافه نشود
                if (getProductPrice(response) <= 0 && !hasThirdPrice(response)) {
                    getSameProductContainers(container, cartKey).forEach(el => {
                        el.dataset.noPrice = '1'
                        restoreProductAddButton(el)
                    })
                    return
                }

                const stock = Number(response.count || 0)
                const currentQuantity = Number(existing?.quantity || 0)

                if (stock < 1 || currentQuantity >= stock) {
                    if (existing) {
                        syncProductQuantityControls(existing)
                    } else {
                        getSameProductContainers(container, cartKey).forEach(el => {
                            el.dataset.count = String(stock)
                            restoreProductAddButton(el)
                        })
                    }

                    return
                }

                if (existing) {
                    existing.quantity = currentQuantity + 1

                    Object.assign(existing, {
                        count: response.count,
                        primary_price: response.primary_price,
                        secondary_price: response.secondary_price,
                        secendary_price: response.secendary_price,
                        third_price: response.third_price,
                        has_third_price: hasThirdPrice(response),
                        price: getProductPrice(response),
                        feature_value_id: response.feature_value_id || null,
                        cart_key: cartKey,
                        selected_features: response.selected_features || existing.selected_features || [],
                        weight: response.weight,
                    })
                } else {
                    response.quantity = 1
                    products.push(response)
                }

                const savedProduct = existing || response

                localStorage.setItem('shahrpashProducts', JSON.stringify(products))

                localProducts = products

                updateBasketQuantity(1)

                // دکمه‌ی کلیک‌شده همیشه به + / - تبدیل می‌شود
                renderProductQuantityControl(container, savedProduct)

                // همگام‌سازی بقیه‌ی دکمه‌های مربوط به همین محصول یا ترکیب
                syncProductQuantityControls(savedProduct)

                // اطمینان از اینکه دکمه اولیه در حالت لودینگ باقی نماند
                if (container.querySelector('.animate-spin')) {
                    restoreProductAddButton(container)
                }
            } catch (error) {
                console.error('addToCart failed:', error)
                restoreProductAddButton(container)
            }
        },

        error: function () {
            restoreProductAddButton(container)
            console.log('failed to load product data')
        }
    })
}


function restoreAddToCartButton(btn) {
    btn.disabled = false
    btn.setAttribute('onclick', 'addToCart(this)')
    btn.innerHTML = `
        <span class="lg:text-sm text-[10px] text-(--primary-text-color) font-bold transition-all duration-300 group-hover:text-white">
            افزودن به سبد خرید
        </span>
    `
}

function setCount(btn) {
    const container = btn.closest('.addToCartBtns')
    if (!container) return
    const parentItem = btn.closest('.parentItem')
    const productId = container.dataset.productId
    // در صفحه سبد، کلید از خود ردیف خوانده می‌شود تا با کلید کنترل‌ها اشتباه نشود
    const row = btn.closest('.cartPages')
    const cartKey = (row && row.dataset.cartKey) || getContainerCartKey(container)
    if (!productId || !cartKey) return

    localProducts = readCartProducts()
    const product = localProducts.find(item => getProductCartKey(item) === cartKey)
    if (!product) return

    const input = btn.parentElement.querySelector('input[type="number"]')
    if (!input) return

    const currentQuantity = Number(product.quantity || 0)
    const stock = Number(product.count || 0)
    let nextQuantity = currentQuantity

    if (btn.dataset.state === '+') {
        if (currentQuantity >= stock) return
        nextQuantity++
    } else if (btn.dataset.state === '-') {
        nextQuantity = Math.max(0, currentQuantity - 1)
    } else {
        return
    }

    const difference = nextQuantity - currentQuantity
    if (difference === 0) return

    product.quantity = nextQuantity
    input.value = nextQuantity

    if (totalPriceEl) {
        const currentTotal = Number(totalPriceEl.dataset.price || 0)
        const newTotal = currentTotal + (getProductPrice(product) * difference)

        totalPriceEl.innerText = newTotal.toLocaleString('fa-IR')
        totalPriceEl.dataset.price = newTotal
    }
    updateCartDiscount(product, difference)

    updateBasketQuantity(difference)

    if (nextQuantity === 0) {
        localProducts = localProducts.filter(item => getProductCartKey(item) !== cartKey)

        if (window.currentPage !== 'cart') {
            document.querySelectorAll('.addToCartBtns').forEach(button => {
                if (getContainerCartKey(button) === cartKey) {
                    restoreProductAddButton(button)
                }
            })
        }

        if (window.currentPage === 'cart') {
            document.querySelectorAll('.cartPages').forEach(item => {
                if (String(item.dataset.cartKey || '') === cartKey) {
                    item.remove()
                }
            })

            // اگر هیچ محصول و پکیجی در سبد باقی نمانده، انتقال به صفحه هوم
            const packs = JSON.parse(localStorage.getItem('packs') || '[]')

            if (localProducts.length === 0 && packs.length === 0) {
                localStorage.setItem('shahrpashProducts', JSON.stringify(localProducts))
                window.location.href = url
                return
            }
        }

        if (popupFlag && parentItem) {
            orderBasket.parentElement.children[1].classList.add('invisible', 'opacity-0')
            parentItem.remove()
        }
    } else {
        if (window.currentPage === 'cart') {
            // در صفحه سبد فقط همین ردیف به‌روز می‌شود
            const plus = btn.parentElement.querySelector('button[data-state="+"]')
            if (plus) {
                const reached = nextQuantity >= stock
                plus.disabled = reached
                plus.classList.toggle('cursor-no-drop', reached)
                plus.classList.toggle('cursor-pointer', !reached)
            }
        } else {
            syncProductQuantityControls(product)
        }
    }

    localStorage.setItem('shahrpashProducts', JSON.stringify(localProducts))

    if (orderBasket && orderBasket.children[1]) {
        orderBasket.children[1].innerText = totalCartQuantity
    }
}

/* ======================================================================
 *  پک‌ها
 * ====================================================================== */

function readCartPacks() {
    try {
        const value = JSON.parse(localStorage.getItem('packs') || '[]')
        return Array.isArray(value) ? value : []
    } catch (error) {
        return []
    }
}

function saveCartPacks(packs) {
    localStorage.setItem('packs', JSON.stringify(packs))
    localPacks = packs
}

// قوانین قیمت پک دقیقاً همان قوانین محصول است
function hasPackThirdPrice(pack) {
    return hasThirdPrice(pack)
}

function getPackPrice(pack) {
    return getProductPrice(pack)
}

function escapeCartHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]))
}

// موجودی ثبت‌شده روی دکمه (تازه از سرور)، وگرنه موجودی ذخیره‌شده در سبد
function getPackContainerStock(container, pack) {
    if (container && container.dataset.count !== undefined && container.dataset.count !== '') {
        return Number(container.dataset.count)
    }
    return Number((pack && pack.count) || 0)
}

function packContainerHasNoPrice(container) {
    if (container.dataset.noPrice === '1') return true

    const primaryRaw = container.dataset.originalPrice
    const secondaryRaw = container.dataset.specialPrice
    const thirdRaw = container.dataset.thirdPrice

    const hasThirdPriceData = thirdRaw !== undefined && thirdRaw !== ''
    const hasTierData = [primaryRaw, secondaryRaw, thirdRaw]
        .some(value => value !== undefined && value !== '')

    // در پک‌ها قیمت سوم اولویت دارد؛ مقدار صفر هم یعنی قیمت نهایی صفر و استعلام قیمت.
    if (hasThirdPriceData) return Number(thirdRaw) <= 0

    if (hasTierData) {
        const finalPrice = Number(secondaryRaw || 0) > 0
            ? Number(secondaryRaw)
            : Number(primaryRaw || 0)
        return finalPrice <= 0
    }

    return container.dataset.price !== undefined
        && container.dataset.price !== ''
        && Number(container.dataset.price) <= 0
}

// دکمه‌ی «افزودن به سبد خرید» (یا «استعلام قیمت» / «ناموجود»)
function restorePackButton(container) {
    if (!container) return

    const packIdAttr = escapeCartHtml(container.dataset.packId)

    // اولویت: بدون قیمت ← استعلام قیمت | بدون موجودی ← ناموجود | وگرنه ← افزودن به سبد خرید
    if (packContainerHasNoPrice(container)) {
        container.innerHTML = getPriceInquiryLinkHtml('w-full px-2 py-3 min-h-12 h-full flex justify-center items-center rounded-xl bg-(--light-green-btn) text-(--primary-text-color) lg:text-sm text-[10px] cursor-pointer')
        return
    }

    const hasStockData = container.dataset.count !== undefined && container.dataset.count !== ''
    const outOfStock = hasStockData && getPackContainerStock(container, null) < 1
    const text = outOfStock ? 'ناموجود' : 'افزودن به سبد خرید'

    container.innerHTML = `
        <button type="button"
            ${outOfStock ? 'disabled' : 'onclick="addPackToCart(this)"'}
            data-pack-id="${packIdAttr}"
            class="w-full px-2 py-3 min-h-12 h-full flex gap-2 justify-center items-center rounded-xl transition-all duration-300 bg-(--light-green-btn) group ${outOfStock ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer hover:bg-(--green-btn)'}">
            ${outOfStock ? '' : `
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="lg:size-4 size-3 fill-(--primary-text-color) transition-all duration-300 group-hover:fill-white">
                    <path d="M16 0H0V32H16 67.2l77.2 339.5 2.8 12.5H160 496h16V352H496 172.8l-14.5-64H496L566 64l10-32H542.5 100L95.6 12.5 92.8 0H80 16zm91.3 64H532.5l-60 192H151L107.3 64zM184 432a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm0 80a56 56 0 1 0 0-112 56 56 0 1 0 0 112zm248-56a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm80 0a56 56 0 1 0 -112 0 56 56 0 1 0 112 0z"></path>
                </svg>
            </div>`}
            <span class="lg:text-sm text-[10px] text-(--primary-text-color) font-bold transition-all duration-300 ${outOfStock ? '' : 'group-hover:text-white'}">${text}</span>
        </button>`
}

// کنترل + / تعداد / − برای پکی که در سبد است
function renderPackQuantityControl(container, pack) {
    if (!container) return

    const quantity = Number(pack.quantity || 0)
    const stock = getPackContainerStock(container, pack)
    const reached = stock < 1 || quantity >= stock

    container.dataset.count = String(stock)

    // داخل پاپ‌آپ سبد، رنگ دکمه‌ها مثل محصولات (سبز تیره) است
    const isPopup = container.closest('.parentItem') !== null

    const wrapClass = isPopup
        ? 'w-full py-2 bg-[#07563D] hover:bg-[#0B3F2F] text-white'
        : 'w-full min-h-12 p-2 h-full hover:bg-(--green-btn) bg-(--light-green-btn)'

    const textClass = isPopup
        ? 'text-white'
        : 'text-(--primary-text-color) group-hover:text-white'

    container.innerHTML = `
        <div class="${wrapClass} transition-all duration-300 group cursor-pointer flex gap-2 justify-center items-center rounded-xl">
            <button type="button"
                onclick="event.stopPropagation(); setPackCount(this)"
                class="w-1/3 transition-all duration-300 ${textClass} flex justify-center items-center text-lg font-bold ${reached ? 'cursor-no-drop opacity-50' : 'cursor-pointer'}"
                ${reached ? 'disabled' : ''}
                data-state="+">+</button>
            <input type="number"
                class="w-1/3 transition-all duration-300 ${textClass} text-sm text-center outline-none in-fa"
                readonly
                value="${quantity}">
            <button type="button"
                onclick="event.stopPropagation(); setPackCount(this)"
                class="w-1/3 transition-all duration-300 ${textClass} flex justify-center items-center text-lg font-bold cursor-pointer"
                data-state="-">-</button>
        </div>`
}

// همه‌ی دکمه‌های همین پک (صفحه‌ی پک، هوم، پاپ‌آپ، سبد) را هم‌حالت می‌کند
function syncPackQuantityControls(pack) {
    document.querySelectorAll('.addPackToCartBtn').forEach(container => {
        if (String(container.dataset.packId) !== String(pack.id)) return

        // ردیف صفحه‌ی سبد: فقط عدد و وضعیت دکمه‌ی + به‌روز می‌شود
        if (container.closest('.cartPages')) {
            const input = container.querySelector('input[type="number"]')
            if (input) input.value = pack.quantity

            const plus = container.querySelector('button[data-state="+"]')
            if (plus) {
                const reached = Number(pack.quantity) >= getPackContainerStock(container, pack)
                plus.disabled = reached
                plus.classList.toggle('cursor-no-drop', reached)
                plus.classList.toggle('cursor-pointer', !reached)
            }
            return
        }

        renderPackQuantityControl(container, pack)
    })
}

// وضعیت اولیه‌ی دکمه‌ی پک‌ها هنگام لود صفحه (در سبد است؟ ناموجود است؟ بدون قیمت است؟)
function initPackButtons() {
    const packs = readCartPacks()

    document.querySelectorAll('.addPackToCartBtn').forEach(container => {
        // ردیف‌های صفحه‌ی سبد را cartPage.js خودش می‌سازد
        if (container.closest('.cartPages')) return

        const cartPack = packs.find(p => String(p.id) === String(container.dataset.packId))

        if (cartPack) {
            renderPackQuantityControl(container, cartPack)
            return
        }

        const hasStockData = container.dataset.count !== undefined && container.dataset.count !== ''
        if ((hasStockData && Number(container.dataset.count) < 1) || packContainerHasNoPrice(container)) {
            restorePackButton(container)
        }
    })
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPackButtons)
} else {
    initPackButtons()
}

function addPackToCart(btn) {
    const container = btn.closest('.addPackToCartBtn')
    if (!container) return

    const packId = container.dataset.packId
    if (!packId) return

    if (btn.disabled) return

    // اولویت وضعیت پک: بدون قیمت/قیمت صفر = استعلام؛ موجودی صفر = ناموجود.
    const noPriceBeforeRequest = packContainerHasNoPrice(container)
    const hasStockDataBeforeRequest = container.dataset.count !== undefined && container.dataset.count !== ''
    const outOfStockBeforeRequest = hasStockDataBeforeRequest
        && getPackContainerStock(container, null) < 1

    if (noPriceBeforeRequest || outOfStockBeforeRequest) {
        restorePackButton(container)
        return
    }

    btn.disabled = true
    btn.removeAttribute('onclick')
    btn.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-(--primary-text-color) rounded-full animate-spin"></div>`

    $.ajax({
        url: api + 'findPack/' + packId,
        type: 'GET',
        dataType: 'json',

        success: function (response) {
            try {
                const packs = readCartPacks()
                normalizePriceFields(response)

                // قیمت‌هایی که روی کارت پک نمایش داده شده (از جمله third_price) همان‌هایی هستند که باید به سبد بروند
                const ds = container.dataset
                if (hasPriceValue(ds.originalPrice)) response.primary_price = Number(ds.originalPrice)
                if (hasPriceValue(ds.specialPrice)) response.secondary_price = Number(ds.specialPrice)
                if (hasPriceValue(ds.thirdPrice)) {
                    response.third_price = Number(ds.thirdPrice)
                    response.has_third_price = true
                }

                response.price = getPackPrice(response)
                setBasketPrices(response)

                const existing = packs.find(pck => String(pck.id) === String(response.id))

                const stock = Number(response.count || 0)
                response.weight = Number(response.weight || 0)

                const samePackContainers = Array.from(document.querySelectorAll('.addPackToCartBtn'))
                    .filter(el => String(el.dataset.packId) === String(packId))

                // قیمت نهایی صفر یا نامشخص (حتی third_price = 0) یعنی استعلام قیمت.
                if (getPackPrice(response) <= 0) {
                    samePackContainers.forEach(el => {
                        el.dataset.noPrice = '1'
                        restorePackButton(el)
                    })
                    return
                }

                const currentQuantity = Number(existing?.quantity || 0)

                // ناموجود، یا تعداد سبد به سقف موجودی رسیده
                if (stock < 1 || currentQuantity >= stock) {
                    samePackContainers.forEach(el => { el.dataset.count = String(stock) })

                    if (existing) {
                        existing.count = stock
                        saveCartPacks(packs)
                        syncPackQuantityControls(existing)
                    } else {
                        samePackContainers.forEach(el => restorePackButton(el))
                    }
                    return
                }

                let savedPack

                if (existing) {
                    // اطلاعات تازه (قیمت، وزن، موجودی) جایگزین می‌شود؛ تعداد یکی زیاد می‌شود
                    Object.assign(existing, response)
                    existing.quantity = currentQuantity + 1
                    savedPack = existing
                } else {
                    response.quantity = 1
                    packs.push(response)
                    savedPack = response
                }

                // اول شمارنده‌ی سبد، بعد ذخیره (تا اگر شمارنده از localStorage محاسبه شود دوبار شمرده نشود)
                updateBasketQuantity(1)

                saveCartPacks(packs)

                if (cartLink) cartLink.classList.remove('hidden')

                samePackContainers.forEach(el => { el.dataset.count = String(stock) })
                syncPackQuantityControls(savedPack)
            } catch (error) {
                console.error('addPackToCart failed:', error)
                restorePackButton(container)
            }
        },

        error: function () {
            restorePackButton(container)
            console.log('failed to load pack data')
        }
    })
}

function setPackCount(btn) {
    const container = btn.closest('.addPackToCartBtn')
    if (!container) return

    const packId = container.dataset.packId
    if (!packId) return

    const packs = readCartPacks()
    const pack = packs.find(p => String(p.id) === String(packId))
    if (!pack) return

    const currentQuantity = Number(pack.quantity || 0)
    const stock = getPackContainerStock(container, pack)
    let nextQuantity = currentQuantity

    if (btn.dataset.state === '+') {
        if (currentQuantity >= stock) return
        nextQuantity++
    } else if (btn.dataset.state === '-') {
        nextQuantity = Math.max(0, currentQuantity - 1)
    } else {
        return
    }

    const difference = nextQuantity - currentQuantity
    if (difference === 0) return

    pack.quantity = nextQuantity

    // مجموع قیمت در صفحه‌ی سبد (از dataset، نه از متن فارسی‌شده)
    if (totalPriceEl) {
        const newTotal = Number(totalPriceEl.dataset.price || 0) + getPackPrice(pack) * difference
        totalPriceEl.innerText = newTotal.toLocaleString('fa-IR')
        totalPriceEl.dataset.price = newTotal
    }
    updateCartDiscount(pack, difference)

    updateBasketQuantity(difference)

    if (nextQuantity > 0) {
        saveCartPacks(packs)
        syncPackQuantityControls(pack)
        return
    }

    // تعداد صفر: پک از سبد حذف می‌شود
    const remaining = packs.filter(p => String(p.id) !== String(packId))
    saveCartPacks(remaining)

    const parentItem = container.closest('.parentItem')

    if (window.currentPage === 'cart') {
        const row = container.closest('.cartPages')
        if (row) row.remove()

        if (remaining.length === 0 && readCartProducts().length === 0) {
            window.location.href = url
            return
        }
    } else if (popupFlag && parentItem) {
        orderBasket.parentElement.children[1].classList.add('invisible', 'opacity-0')
        parentItem.remove()
    }

    // دکمه‌های همین پک در بقیه‌ی جاها به «افزودن به سبد خرید» برگردند
    document.querySelectorAll('.addPackToCartBtn').forEach(el => {
        if (String(el.dataset.packId) !== String(packId)) return
        if (el.closest('.cartPages') || el.closest('.parentItem')) return
        restorePackButton(el)
    })
}

if (orderBasket) {
    orderBasket.addEventListener('click', () => {
        let hasProducts = (() => {
            try {
                let p = JSON.parse(localStorage.getItem('shahrpashProducts'))
                return p && p.length > 0
            } catch (e) { return false }
        })()

        let hasPacks = (() => {
            try {
                let p = JSON.parse(localStorage.getItem('packs'))
                return p && p.length > 0
            } catch (e) { return false }
        })()

        let popup = orderBasket.parentElement.children[1]
        let parentCart = orderBasket.parentElement.querySelector('.parentHeaderCarts')

        if (hasProducts || hasPacks) {
            if (popup.classList.contains('invisible')) {
                popupFlag = true
                popup.classList.remove('invisible')
                popup.classList.remove('opacity-0')

                if (parentCart) parentCart.innerHTML = ''

                localProducts = JSON.parse(localStorage.getItem('shahrpashProducts')) || []
                if (localProducts.length) {
                    localProducts.forEach((prod) => {
                        let element = document.createElement('div')
                        element.classList = 'bg-[#00000] rounded-2xl p-4 flex gap-4 items-center shadow-sm border border-(--border-color) parentItem'
                        element.innerHTML = `
                            <div class="w-16 h-20 sm:w-20 sm:h-24 rounded-xl flex items-center justify-center text-2xl shrink-0">
                                <img src="${imgPath + (prod.mainImg ?? 'default.png')}" class="size-full object-cover" alt="">
                            </div>
                            <div class="flex-1 min-w-0 products">
                                <h3 class="text-gray-600 text-sm sm:text-base truncate">${prod.title}</h3>
                                    <!-- <p class="text-xs text-gray-500 mt-0.5 mb-2 max-w-full max-h-8 overflow-hidden ellipsis-2">${prod.summary != null ? prod.summary : ''}</p>-->
                                                                    ${Array.isArray(prod.selected_features) && prod.selected_features.length ? `
                                        <div class="flex flex-wrap items-center gap-2 mb-3">
                                            ${prod.selected_features.map(item =>
                            item.feature === 'رنگ'
                                ? `<div class="w-5 h-5 rounded-full border border-gray-300 shrink-0" style="background-color: ${item.value}" title="${item.value}"></div>`
                                : `<span class="text-[11px] text-gray-500">${item.feature}: ${item.value}</span>`
                        ).join('')}
                                        </div>
                                    ` : ''}
                                <div class="w-full  bg-[#07563D] hover:bg-[#0B3F2F] text-whtie transition-all duration-300 group flex gap-2 justify-center items-center rounded-xl addToCartBtns" data-product-id="${prod.id}" data-cart-key="${getProductCartKey(prod)}" data-feature-value-id="${prod.feature_value_id || ''}" data-count="${prod.count || 0}">
                                    <button onclick="event.stopPropagation(); setCount(this)" class="w-1/3 text-lg font-bold text-white transition-all duration-300 group-hover:text-white flex justify-center items-center ${Number(prod.count || 0) < 1 || Number(prod.quantity || 0) >= Number(prod.count || 0) ? 'cursor-no-drop opacity-50' : 'cursor-pointer'}" ${Number(prod.count || 0) < 1 || Number(prod.quantity || 0) >= Number(prod.count || 0) ? 'disabled' : ''} data-state="+">+</button>
                                    <input type="number" class="w-1/3 text-sm text-center outline-none text-white transition-all duration-300 group-hover:text-white in-fa" readonly value="${prod.quantity}">
                                    <button onclick="event.stopPropagation(); setCount(this)" class="w-1/3 text-lg font-bold text-white transition-all duration-300 group-hover:text-white flex justify-center items-center cursor-pointer" data-state="-">-</button>
                                </div>
                            </div>
                            <div class="text-left shrink-0">
                                ${Number(prod.primary_price || 0) > 0 && getProductPrice(prod) < Number(prod.primary_price || 0) && !isInquiryItem(prod)
                                ? `<p class="text-gray-400 text-xs line-through in-fa">${Number(prod.primary_price).toLocaleString('fa-IR')}</p>` : ''}
                                <p class="text-gray-600 text-sm sm:text-base in-fa price">${escapeCartHtml(getCartPriceLabel(prod))}</p>
                                <p class="text-xs text-gray-400">${isFreeItem(prod) || isInquiryItem(prod) ? '' : 'تومان'}</p>
                            </div>
                        `
                        if (parentCart) parentCart.append(element)
                    })
                }

                localPacks = readCartPacks()
                if (localPacks.length) {
                    localPacks.forEach((pack) => {
                        let element = document.createElement('div')
                        element.classList = 'bg-[#00000] rounded-2xl p-4 flex gap-4 items-center shadow-sm border border-(--border-color) parentItem'
                        element.innerHTML = `
                            <div class="w-16 h-20 sm:w-20 sm:h-24 rounded-xl flex items-center justify-center text-2xl shrink-0 overflow-hidden">
                                <img src="${escapeCartHtml(imgPath + (pack.image || 'default.png'))}" class="size-full object-cover" alt="">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-gray-600 text-sm sm:text-base truncate mb-2">${escapeCartHtml(pack.title)}</h3>
                                <div class="w-full addPackToCartBtn" data-pack-id="${escapeCartHtml(pack.id)}" data-count="${Number(pack.count || 0)}"></div>
                            </div>
                            <div class="text-left shrink-0">
                                ${Number(pack.primary_price || 0) > 0 && getPackPrice(pack) < Number(pack.primary_price || 0) && !isInquiryItem(pack)
                                ? `<p class="text-gray-400 text-xs line-through in-fa">${Number(pack.primary_price).toLocaleString('fa-IR')}</p>` : ''}
                                <p class="text-gray-600 text-sm sm:text-base in-fa price">${escapeCartHtml(getCartPriceLabel(pack))}</p>
                                <p class="text-xs text-gray-400">${isFreeItem(pack) || isInquiryItem(pack) ? '' : 'تومان'}</p>
                            </div>
                        `
                        if (parentCart) parentCart.append(element)

                        renderPackQuantityControl(element.querySelector('.addPackToCartBtn'), pack)
                    })
                }
            } else {
                popup.classList.add('invisible')
                popup.classList.add('opacity-0')
                popupFlag = false
            }
        } else {
            popup.classList.remove('invisible')
            popup.classList.remove('opacity-0')
            if (parentCart) {
                parentCart.innerHTML = `
                    <div class="w-full flex flex-col items-center justify-center gap-2 p-5 border border-gray-300 rounded-md cursor-pointer">
                        <h2 class="text-center lg:text-lg font-bold text-gray-400">سبد خرید خالی است</h2>
                        <svg class="w-[29px] h-[29px] text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312" />
                        </svg>
                    </div>
                `
                cartLink.classList.add('hidden')

            }
            popupFlag = true
        }
    })

    document.addEventListener('click', (e) => {
        let popup = orderBasket.parentElement.children[1]
        if (!orderBasket.contains(e.target) && !popup.contains(e.target)) {
            popupFlag = false
            popup.classList.add('invisible')
            popup.classList.add('opacity-0')
        }
    })

    // document.addEventListener('click', (e) => {
    //     let popup = orderBasket.parentElement.children[1]

    //     if(!orderBasket.children[0].contains(e.target)){
    //         popup.classList.add('invisible')
    //         popup.classList.add('opacity-0')
    //     }

    //     if (orderBasket.contains(e.target) || popup.contains(e.target)) {
    //         return
    //     }

    //     const products = readCartProducts()
    //     const packs = JSON.parse(localStorage.getItem('packs') || '[]')

    //     if (products.length === 0 && packs.length === 0) {
    //         popupFlag = false
    //         popup.classList.add('invisible')
    //         popup.classList.add('opacity-0')
    //     }
    // })
}