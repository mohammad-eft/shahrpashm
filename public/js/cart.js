let totalPriceEl = document.getElementById('totalPriceEl')
let discountEl = document.getElementById('discountEl')
let addPackToCartBtn = document.getElementById('addPackToCartBtn')
let cartItemsBlock = document.getElementById('cartItemsBlock')
let cartLink = document.getElementById('cartLink')
orderBasket = document.getElementById('orderBasket')
localProducts = JSON.parse(localStorage.getItem('products'))
localPacks = JSON.parse(localStorage.getItem('packs'))
let popupFlag = false

function readCartProducts() {
    try {
        const value = JSON.parse(localStorage.getItem('products') || '[]')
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

function getProductPrice(product) {
    const special = Number(product.secondary_price || 0)
    const primary = Number(product.primary_price || 0)
    return special > 0 ? special : primary
}

// function renderProductQuantityControl(container, product) {
//     if (!container) return
//
//     container.dataset.cartKey = getProductCartKey(product)
//     container.dataset.count = String(Number(product.count || 0))
//     container.dataset.featureValueId = product.feature_value_id ? String(product.feature_value_id) : ''
//
//     const quantity = Number(product.quantity || 0)
//     const count = Math.max(0, Number(product.count || 0))
//     const reachedStock = count < 1 || quantity >= count
//     container.innerHTML = `
//         <div class="w-full h-full p-2 transition-all duration-300 hover:brightness-110 group cursor-pointer bg-[#A2DDCE] flex gap-2 justify-center items-center rounded-xl">
//             <button onclick="event.stopPropagation(); setCount(this)" class="w-1/3 transition-all duration-300 text-black flex justify-center items-center text-lg font-bold ${reachedStock ? 'cursor-no-drop opacity-50' : 'cursor-pointer'}" ${reachedStock ? 'disabled' : ''} data-state="+">+</button>
//             <input type="number" class="w-1/3 transition-all duration-300 text-black text-sm text-center outline-none in-fa" readonly value="${quantity}">
//             <button onclick="event.stopPropagation(); setCount(this)" class="w-1/3 transition-all duration-300 text-black flex justify-center items-center text-lg font-bold cursor-pointer" data-state="-">-</button>
//         </div>
//     `
// }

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

function restoreProductAddButton(container) {
    if (!container) return

    const cartKey = container.dataset.cartKey || ''
    const stock = Number(container.dataset.count || 0)
    const unavailable = stock < 1

    container.innerHTML = `
        <button type="button"
            ${unavailable ? 'disabled' : 'onclick="addToCart(this)"'}
            aria-label="${unavailable ? 'ناموجود' : 'افزودن به سبد خرید'}"
            title="${unavailable ? 'ناموجود' : 'افزودن به سبد خرید'}"
            class="w-full h-full flex items-center justify-center gap-2 bg-[#07563D] hover:bg-[#0B3F2F] text-white text-xs rounded-xl transition cursor-pointer">

           <span class="font-bold">افزودن به سبد خرید</span>

                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg>
        </button>`
    if (cartKey) container.dataset.cartKey = cartKey
}

function syncProductQuantityControls(product) {
    const key = getProductCartKey(product)
    document.querySelectorAll('.addToCartBtns').forEach(container => {
        const containerKey = getContainerCartKey(container)
        if (product.feature_value_id) {
            if (containerKey !== key) return
        } else {
            if (containerKey && containerKey !== key) return
            if (String(container.dataset.productId) !== String(product.id)) return
        }
        renderProductQuantityControl(container, product)
    })
}

// function addToCart(btn) {
//     const container = btn.closest('.addToCartBtns')
//     if (!container) return

//     const productId = container.dataset.productId
//     if (!productId) return

//     const featureValueId = container.dataset.featureValueId || ''
//     const cartKey = getContainerCartKey(container) || (featureValueId
//         ? `${productId}:${featureValueId}`
//         : `product:${productId}`)

//     // وقتی محصول درخت ویژگی دارد، فقط یک ترکیب نهایی قابل افزودن است.
//     if (container.closest('#productFeatureSelector') || document.getElementById('productFeatureSelector')) {
//         if (!featureValueId || !container.dataset.count || Number(container.dataset.count) < 1) return
//     }

//     let selectedFeatures = []
//     try {
//         selectedFeatures = JSON.parse(container.dataset.selectedFeatures || '[]')
//         if (!Array.isArray(selectedFeatures)) selectedFeatures = []
//     } catch (error) {
//         selectedFeatures = []
//     }

//     const selectedStock = container.dataset.count !== undefined && container.dataset.count !== ''
//         ? Number(container.dataset.count)
//         : null

//     // موجودی صفر نباید حتی وارد درخواست AJAX شود.
//     if (selectedStock !== null && selectedStock < 1) {
//         btn.disabled = true
//         btn.removeAttribute('onclick')
//         btn.classList.add('opacity-50', 'cursor-not-allowed')
//         btn.innerHTML = '<span class="text-xs font-bold">ناموجود</span>'
//         return
//     }

//     const originalPrice = container.dataset.originalPrice !== undefined && container.dataset.originalPrice !== ''
//         ? Number(container.dataset.originalPrice)
//         : null
//     const specialPrice = container.dataset.specialPrice !== undefined && container.dataset.specialPrice !== ''
//         ? Number(container.dataset.specialPrice)
//         : null

//     if (cartLink) cartLink.classList.remove('hidden')
//     btn.disabled = true
//     btn.removeAttribute('onclick')
//     btn.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-(--primary-text-color) rounded-full animate-spin"></div>`

//     $.ajax({
//         url: api + 'findProduct/' + productId,
//         type: 'GET',
//         dataType: 'json',
//         success: function (response) {
//             const products = readCartProducts()
//             const existing = products.find(product => getProductCartKey(product) === cartKey)

//             // قیمت و موجودی ترکیب از داده درختی صفحه سینگل می‌آید، نه از محصول مادر.
//             if (featureValueId) {
//                 response.feature_value_id = String(featureValueId)
//                 response.cart_key = cartKey
//                 response.selected_features = selectedFeatures
//                 if (selectedStock !== null) response.count = selectedStock
//                 if (originalPrice !== null) response.primary_price = originalPrice
//                 if (specialPrice !== null) response.secondary_price = specialPrice
//             } else {
//                 response.cart_key = cartKey
//             }

//             const stock = Number(response.count || 0)
//             const currentQuantity = Number(existing?.quantity || 0)

//             if (stock < 1 || currentQuantity >= stock) {
//                 if (existing) {
//                     syncProductQuantityControls(existing)
//                 } else {
//                     container.dataset.count = String(stock)
//                     restoreProductAddButton(container)
//                 }
//                 return
//             }

//             if (existing) {
//                 existing.quantity = currentQuantity + 1
//                 // داده‌های جاری ترکیب را نگه می‌داریم تا قیمت/موجودی قدیمی نشود.
//                 Object.assign(existing, {
//                     count: response.count,
//                     primary_price: response.primary_price,
//                     secondary_price: response.secondary_price,
//                     feature_value_id: response.feature_value_id || null,
//                     cart_key: cartKey,
//                     selected_features: response.selected_features || existing.selected_features || []
//                 })
//             } else {
//                 response.quantity = 1
//                 products.push(response)
//             }

//             const savedProduct = existing || response
//             localStorage.setItem('products', JSON.stringify(products))
//             localProducts = products
//             updateBasketQuantity(1)
//             syncProductQuantityControls(savedProduct)
//         },
//         error: function () {
//             btn.disabled = false
//             btn.setAttribute('onclick', 'addToCart(this)')
//             btn.innerHTML = `
//                 <span class="lg:text-sm text-[10px] text-(--primary-text-color) font-bold transition-all duration-300 group-hover:text-white">افزودن به سبد خرید</span>
//             `
//             console.log('failed to load product data')
//         }
//     })
// }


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

    if (selectedStock !== null && selectedStock < 1) {
        btn.disabled = true
        btn.removeAttribute('onclick')
        btn.classList.add('opacity-50', 'cursor-not-allowed')
        btn.innerHTML = '<span class="text-xs font-bold">ناموجود</span>'
        return
    }

    const originalPrice = container.dataset.originalPrice !== undefined && container.dataset.originalPrice !== ''
        ? Number(container.dataset.originalPrice)
        : null

    const specialPrice = container.dataset.specialPrice !== undefined && container.dataset.specialPrice !== ''
        ? Number(container.dataset.specialPrice)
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
            const products = readCartProducts()

            const existing = products.find(product =>
                getProductCartKey(product) === cartKey
            )

            if (featureValueId) {
                response.feature_value_id = String(featureValueId)
                response.cart_key = cartKey
                response.selected_features = selectedFeatures

                if (selectedStock !== null) response.count = selectedStock
                if (originalPrice !== null) response.primary_price = originalPrice
                if (specialPrice !== null) response.secondary_price = specialPrice
            } else {
                response.cart_key = cartKey
            }

            const stock = Number(response.count || 0)
            const currentQuantity = Number(existing?.quantity || 0)

            if (stock < 1 || currentQuantity >= stock) {
                if (existing) {
                    syncProductQuantityControls(existing)
                } else {
                    container.dataset.count = String(stock)
                    restoreProductAddButton(container)
                }

                return
            }

            if (existing) {
                existing.quantity = currentQuantity + 1

                Object.assign(existing, {
                    count: response.count,
                    primary_price: response.primary_price,
                    secondary_price: response.secondary_price,
                    feature_value_id: response.feature_value_id || null,
                    cart_key: cartKey,
                    selected_features: response.selected_features || existing.selected_features || []
                })
            } else {
                response.quantity = 1
                products.push(response)
            }

            const savedProduct = existing || response

            localStorage.setItem('products', JSON.stringify(products))

            localProducts = products

            updateBasketQuantity(1)

            // همگام‌سازی تمام دکمه‌های مربوط به همین محصول یا ترکیب
            syncProductQuantityControls(savedProduct)

            // اطمینان از اینکه دکمه اولیه در حالت لودینگ باقی نماند
            if (container.querySelector('.animate-spin')) {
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
    const cartKey = getContainerCartKey(container)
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

    updateBasketQuantity(difference)

    if (nextQuantity === 0) {
        localProducts = localProducts.filter(item => getProductCartKey(item) !== cartKey)

        document.querySelectorAll('.addToCartBtns').forEach(button => {
            if (getContainerCartKey(button) === cartKey) {
                restoreProductAddButton(button)
            }
        })

        if (window.currentPage === 'cart') {
            document.querySelectorAll('.cartPages').forEach(item => {
                if (String(item.dataset.cartKey || '') === cartKey) {
                    item.remove()
                }
            })

            // اگر هیچ محصول و پکیجی در سبد باقی نمانده، انتقال به صفحه هوم
            const packs = JSON.parse(localStorage.getItem('packs') || '[]')

            if (localProducts.length === 0 && packs.length === 0) {
                localStorage.setItem('products', JSON.stringify(localProducts))
                window.location.href = url
                return
            }
        }

        if (popupFlag && parentItem) {
            orderBasket.parentElement.children[1].classList.add('invisible', 'opacity-0')
            parentItem.remove()
        }
    } else {
        syncProductQuantityControls(product)
    }

    localStorage.setItem('products', JSON.stringify(localProducts))

    if (orderBasket && orderBasket.children[1]) {
        orderBasket.children[1].innerText = totalCartQuantity
    }
}

function addPackToCart(btn) {
    let container = btn.closest('.addPackToCartBtn')
    if (!container) return

    let packId = container.dataset.packId
    if (!packId) return
    cartLink.classList.remove('hidden')

    btn.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-(--primary-text-color) rounded-full animate-spin"></div>`

    $.ajax({
        url: api + 'findPack/' + packId,
        type: "GET",
        dataType: "json",
        success: function (response) {
            // if (orderBasket && orderBasket.children[1]) {
            //     orderBasket.children[1].innerText = (parseInt(orderBasket.children[1].innerText) || 0) + 1
            // }
            totalCartQuantity++
            orderBasket.children[1].innerText = totalCartQuantity

            response.quantity = 1

            document.querySelectorAll('.addPackToCartBtn').forEach(button => {
                if (String(button.dataset.packId) !== String(packId)) return

                let input = button.querySelector('input[type=number]')
                if (input) {
                    input.value = response.quantity
                } else {
                    let innerBtn = button.querySelector('button')
                    if (innerBtn) {
                        innerBtn.removeAttribute('onclick')
                        innerBtn.innerHTML = `
                            <button onclick="setPackCount(this)" class="w-1/3 transition-all duration-300 text-(--primary-text-color) group-hover:text-white flex justify-center items-center text-lg font-bold cursor-pointer" data-state="+">+</button>
                            <input type="number" class="w-1/3 transition-all duration-300 text-(--primary-text-color) group-hover:text-white text-sm text-center outline-none in-fa" readonly value="${response.quantity}">
                            <button onclick="setPackCount(this)" class="w-1/3 transition-all duration-300 text-(--primary-text-color) group-hover:text-white flex justify-center items-center text-lg font-bold cursor-pointer" data-state="-">-</button>
                        `
                    }
                }
                if (response.quantity == response.count) {
                    button.children[0].children[0].disabled = true
                    button.children[0].children[0].classList.remove('cursor-pointer')
                    button.children[0].children[0].classList.add('cursor-no-drop')
                } else {
                    button.children[0].children[0].disabled = false
                    button.children[0].children[0].classList.remove('cursor-no-drop')
                    button.children[0].children[0].classList.add('cursor-pointer')
                }
            })

            let packs = []
            if (localStorage.getItem('packs')) {
                try {
                    packs = JSON.parse(localStorage.getItem('packs')) || []
                } catch (e) {
                    packs = []
                }
            }

            let existing = packs.find(pck => String(pck.id) === String(response.id))
            if (existing) {
                existing.quantity = (existing.quantity || 1) + 1
            } else {
                response.quantity = 1
                packs.push(response)
            }
            localStorage.setItem('packs', JSON.stringify(packs))
            localPacks = packs
        },
        error: function () {
            console.log('failed to load data')
        }
    })
}

function setPackCount(btn) {
    let container = btn.closest('.addPackToCartBtn')
    if (!container) return

    let packId = container.dataset.packId
    if (!packId) return

    localPacks = JSON.parse(localStorage.getItem('packs')) || []

    let pack = localPacks.find(p => String(p.id) === String(packId))
    if (!pack) return

    let finalPrice = pack.secondary_price ? pack.secondary_price : pack.primary_price

    if (btn.dataset.state === '+') {
        btn.parentElement.children[1].value++
        pack.quantity++
        totalCartQuantity++
        if (totalPriceEl) {
            let currentPrice = parseInt(totalPriceEl.innerText) || 0
            totalPriceEl.innerText = currentPrice + finalPrice
        }
    }

    if (btn.dataset.state === '-') {
        btn.parentElement.children[1].value--
        pack.quantity--
        totalCartQuantity--
        if (totalPriceEl) {
            let currentPrice = parseInt(totalPriceEl.innerText) || 0
            totalPriceEl.innerText = currentPrice - finalPrice
        }
    }

    if (pack.quantity == pack.count) {
        btn.disabled = true
        btn.classList.remove('cursor-pointer')
        btn.classList.add('cursor-no-drop')
    } else {
        btn.parentElement.children[0].disabled = false
        btn.parentElement.children[0].classList.remove('cursor-no-drop')
        btn.parentElement.children[0].classList.add('cursor-pointer')
    }

    document.querySelectorAll('.addPackToCartBtn').forEach(button => {
        if (button === container) return
        if (String(button.dataset.packId) !== String(packId)) return

        let input = button.querySelector('input[type=number]')
        if (input) {
            input.value = btn.parentElement.children[1].value
        }
    })

    localStorage.setItem('packs', JSON.stringify(localPacks))

    if (btn.parentElement.children[1].value == 0) {
        localPacks = localPacks.filter(cart => String(cart.id) !== String(packId))
        localStorage.setItem('packs', JSON.stringify(localPacks))

        let initialHtml = `
            <button onclick="addPackToCart(this)" class="w-full p-3 h-full bg-(--light-green-btn) flex gap-2 justify-center items-center rounded-xl cursor-pointer transition-all duration-300 hover:bg-(--green-btn) group">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="lg:size-4 size-3 fill-(--primary-text-color) transition-all duration-300 group-hover:fill-white">
                        <path d="M16 0H0V32H16 67.2l77.2 339.5 2.8 12.5H160 496h16V352H496 172.8l-14.5-64H496L566 64l10-32H542.5 100L95.6 12.5 92.8 0H80 16zm91.3 64H532.5l-60 192H151L107.3 64zM184 432a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm0 80a56 56 0 1 0 0-112 56 56 0 1 0 0 112zm248-56a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm80 0a56 56 0 1 0 -112 0 56 56 0 1 0 112 0z">
                        </path>
                    </svg>
                </div>
                <span class="lg:text-sm text-[10px] text-(--primary-text-color) font-bold transition-all duration-300 group-hover:text-white">افزودن به سبد خرید</span>
            </button>
        `

        if (!popupFlag) {
            document.querySelectorAll('.addPackToCartBtn').forEach(button => {
                if (String(button.dataset.packId) === String(packId)) {
                    button.innerHTML = initialHtml
                }
            })
        } else {
            let parentItem = btn.closest('.parentItem')
            if (parentItem && parentItem.parentElement) {
                parentItem.parentElement.remove()
            } else if (parentItem) {
                parentItem.remove()
            }

            document.querySelectorAll('.addPackToCartBtn').forEach(button => {
                if (String(button.dataset.packId) === String(packId)) {
                    button.innerHTML = initialHtml
                }
            })
        }
    }
    orderBasket.children[1].innerText = totalCartQuantity
}

if (orderBasket) {
    orderBasket.addEventListener('click', () => {
        let hasProducts = (() => {
            try {
                let p = JSON.parse(localStorage.getItem('products'))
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

                localProducts = JSON.parse(localStorage.getItem('products')) || []
                if (localProducts.length) {
                    localProducts.forEach((prod) => {
                        let element = document.createElement('div')
                        element.classList = 'bg-[#00000] rounded-2xl p-4 flex gap-4 items-center shadow-sm border border-(--border-color) parentItem'
                        element.innerHTML = `
                            <div class="w-16 h-20 sm:w-20 sm:h-24 rounded-xl flex items-center justify-center text-2xl shrink-0">
                                <img src="${imgPath + prod.mainImg}" class="size-full object-cover" alt="">
                            </div>
                            <div class="flex-1 min-w-0 products">
                                <h3 class="text-gray-600 text-sm sm:text-base truncate">${prod.title}</h3>
<!--                                <p class="text-xs text-gray-500 mt-0.5 mb-2 max-w-full max-h-8 overflow-hidden ellipsis-2">${prod.summary != null ? prod.summary : ''}</p>-->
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
                                <p class="text-gray-600 text-sm sm:text-base in-fa price">${prod.secondary_price ? prod.secondary_price : prod.primary_price}</p>
                                <p class="text-xs text-gray-400">تومان</p>
                            </div>
                        `
                        if (parentCart) parentCart.append(element)
                    })
                }

                localPacks = JSON.parse(localStorage.getItem('packs')) || []
                if (localPacks.length) {
                    localPacks.forEach((pack) => {
                        let element = document.createElement('div')
                        element.classList = 'bg-[#00000] rounded-2xl p-4 flex gap-4 items-center shadow-sm border border-(--border-color) parentItem'
                        element.innerHTML = `
    <div class="w-16 h-20 sm:w-20 sm:h-24 shrink-0 rounded-xl overflow-hidden bg-[#111]">
        <img src="${imgPath + prod.mainImg}" class="size-full object-cover" alt="${prod.title}">
    </div>

    <div class="flex-1 min-w-0 flex flex-col justify-between gap-2">

        <div class="flex flex-col gap-1 min-w-0">
            <h3 class="font-bold text-gray-200 text-sm leading-6 whitespace-normal break-words">
                ${prod.title}
            </h3>

            <p class="text-xs text-gray-500 leading-5 max-h-10 overflow-hidden ellipsis-2">
                ${prod.summary ? prod.summary : prod.description || ''}
            </p>

            ${Array.isArray(prod.selected_features) && prod.selected_features.length
                                ? `<p class="text-[11px] text-gray-400 leading-5 break-words">
                    ${prod.selected_features.map(item => `${item.feature}: ${item.value}`).join('، ')}
                </p>`
                                : ''}
        </div>

        <div class="w-full bg-[#07563D] hover:bg-[#0B3F2F] text-white transition-all duration-300 group flex gap-2 justify-center items-center rounded-xl addToCartBtns"
            data-product-id="${prod.id}"
            data-cart-key="${getProductCartKey(prod)}"
            data-feature-value-id="${prod.feature_value_id || ''}"
            data-count="${prod.count || 0}">

            <button onclick="event.stopPropagation(); setCount(this)"
                class="w-1/3 text-lg font-bold text-black transition-all duration-300 flex justify-center items-center ${Number(prod.count || 0) < 1 || Number(prod.quantity || 0) >= Number(prod.count || 0) ? 'cursor-no-drop opacity-50' : 'cursor-pointer'}"
                ${Number(prod.count || 0) < 1 || Number(prod.quantity || 0) >= Number(prod.count || 0) ? 'disabled' : ''}
                data-state="+">+</button>

            <input type="number"
                class="w-1/3 text-sm text-center outline-none text-black in-fa"
                readonly value="${prod.quantity}">

            <button onclick="event.stopPropagation(); setCount(this)"
                class="w-1/3 text-lg font-bold text-black flex justify-center items-center cursor-pointer"
                data-state="-">-</button>
        </div>
    </div>

    <div class="shrink-0 self-start text-left min-w-[65px]">
        <p class="font-bold text-gray-200 text-sm in-fa price whitespace-nowrap">
            ${prod.secondary_price ? prod.secondary_price : prod.primary_price}
        </p>
        <p class="text-xs text-gray-400">تومان</p>
    </div>
`
                        if (parentCart) parentCart.append(element)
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