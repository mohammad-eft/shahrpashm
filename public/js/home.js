let addToCartBtns = document.querySelectorAll('.addToCartBtns')
localProducts = JSON.parse(localStorage.getItem('products'))
localPacks = JSON.parse(localStorage.getItem('packs'))
orderBasket = document.getElementById('orderBasket')
let totalCartQuantity = 0
// در صفحه سبد، ردیف‌ها را cartPage.js خودش می‌سازد؛ این بخش فقط برای صفحات دیگر است
const isCartPage = window.currentPage === 'cart'
addToCartBtns.forEach(product => {
    if (isCartPage) return
    if (localProducts) {
        const wrap = product.closest('.products')
        const pid = wrap && wrap.dataset.productId
        const fvId = product.dataset.featureValueId
        const cardKey = product.dataset.cartKey || (fvId ? `${pid}:${fvId}` : `product:${pid}`)
        localProducts.forEach(cartPro => {
            if (getProductCartKey(cartPro) === cardKey) {
                product.innerHTML = `
                    <div class="w-full p-2 h-full transition-all duration-300 hover:brightness-110 group cursor-pointer bg-[#07563D] hover:bg-[#0B3F2F] text-whtie flex gap-2 justify-center items-center rounded-xl">
                        <button onclick="setCount(this)" class="w-1/3 transition-all duration-300 flex justify-center text-white items-center text-lg font-bold ${cartPro.count == cartPro.quantity ? 'cursor-no-drop' : 'cursor-pointer'}" ${cartPro.count == cartPro.quantity ? 'disabled' : ''} data-state="+">+</button>
                        <input type="number" class="w-1/3 transition-all duration-300 text-sm text-center outline-none text-white in-fa" readonly value="${cartPro.quantity}">
                        <button onclick="setCount(this)" class="w-1/3 transition-all duration-300 flex justify-center text-white items-center text-lg font-bold cursor-pointer" data-state="-">-</button>
                    </div>`

                product.dataset.cartKey = getProductCartKey(cartPro)
                product.dataset.count = cartPro.count
                if (cartPro.count == 0) {
                    product.innerHTML = `
                    <button class="w-full px-4 h-full bg-(--pastel-pink) flex gap-2 justify-center items-center rounded-xl relative after:absolute after:w-full after:h-full after:content-[''] after:top-0 after:right-0 after:bg-white/30 after:rounded-xl transition-all duration-300 hover:bg-(--discount-color) cursor-no-drop group">
                        <span class="lg:text-sm text-[10px] text-white font-bold transition-all duration-300">عدم موجودی</span>
                    </button>`
                }
            }
        })
    }
    if (localPacks) {
        localPacks.forEach(cartPro => {
            if (cartPro.id == (product.closest('.products') && product.closest('.products').dataset.productId)) {
                product.innerHTML = `
    <div class="w-full p-2 h-full transition-all duration-300 hover:brightness-110 group cursor-pointer bg-[#07563D] hover:bg-[#0B3F2F] text-whtie flex gap-2 justify-center items-center rounded-xl">
        <button onclick="setPackCount(this)" class="w-1/3 transition-all duration-300 text-white flex justify-center text-white items-center text-lg font-bold ${cartPro.count == cartPro.quantity ? 'cursor-no-drop' : 'cursor-pointer'}" ${cartPro.count == cartPro.quantity ? 'disabled' : ''} data-state="+">+</button>
        <input type="number" class="w-1/3 transition-all duration-300 text-white text-sm text-center outline-none text-white in-fa" readonly value="${cartPro.quantity}">
        <button onclick="setPackCount(this)" class="w-1/3 transition-all duration-300 text-white flex justify-center text-white items-center text-lg font-bold cursor-pointer" data-state="-">-</button>
    </div>`
            }
        })
    }
})
if (localProducts) {
    localProducts.forEach(item => {
        totalCartQuantity += item.quantity
    })
    cartLink.classList.remove('hidden')
}
if (localPacks) {
    localPacks.forEach(item => {
        totalCartQuantity += item.quantity
    })
    cartLink.classList.remove('hidden')
}
orderBasket.children[1].innerText = totalCartQuantity

function getProductCartKey(product) {
    if (product.cart_key) return String(product.cart_key)
    if (product.feature_value_id) return `${product.id}:${product.feature_value_id}`
    return `product:${product.id}`
}