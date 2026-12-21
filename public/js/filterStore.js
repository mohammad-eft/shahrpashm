// مدیریت فیلترها، دریافت محصولات و صفحه‌بندی AJAX در صفحه جستجو
const categories = document.querySelectorAll('.categories');
const brands = document.querySelectorAll('.brands');
const minPrice = document.getElementById('minPrice');
const maxPrice = document.getElementById('maxPrice');
const hasDescount = document.getElementById('hasDescount');
const exists = document.getElementById('exists');
const sortBtn = document.querySelectorAll('.sort-btn');
const productsElement = document.getElementById('products');
const empty = document.getElementById('empty');
const filterSection = document.getElementById('filterSection');
const filterBg = document.getElementById('filterBg');
const chips = document.getElementById('chips');
const resetFilters = document.getElementById('resetFilters');
const searchInp = document.getElementById('searchInp');
const title = document.getElementById('title');
const pagination = document.getElementById('pagination');
const resultCount = document.getElementById('resultCount');
const searchPage = document.getElementById('searchPage');

let timeout = null;
let activeRequest = null;
const paginationUrl = searchPage?.dataset.paginationUrl;

const faNumber = value => Number(value || 0).toLocaleString('fa-IR');

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    })[char]);
}

function resetToFirstPage() {
    filters.page = 1;
}

function renderProducts(products) {
    productsElement.innerHTML = '';

    if (!Array.isArray(products) || products.length === 0) {
        empty?.classList.remove('hidden');
        productsElement.classList.add('hidden');
        return;
    }

    empty?.classList.add('hidden');
    productsElement.classList.remove('hidden');

    products.forEach(product => {
        const link = document.createElement('a');
        link.href = product.type == 'product' ? `${url}product/show/${product.id}` : `${url}pack/single/${product.id}`;
        link.className = 'group relative min-w-0 bg-white p-[17px] border-l border-b border-[#e4e4e7] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_6px_22px_rgba(0,0,0,.08)]';

        const image = `${imgPath}${product.image || 'default.png'}`;
        const discount = Number(product.percent || 0);
        const originalPrice = Number(product.display_price ?? product.primary_price ?? 0);
        const thirdPrice = Number(product.display_third_price || product.third_price || 0);
        const secondaryPrice = Number(product.display_secondary_price ?? product.secondary_price ?? 0);
        const specialPrice = thirdPrice > 0 && (originalPrice <= 0 || thirdPrice < originalPrice)
            ? thirdPrice
            : secondaryPrice;
        const displayDiscount = originalPrice > 0 && specialPrice > 0 && specialPrice < originalPrice
            ? Math.round(((originalPrice - specialPrice) / originalPrice) * 100)
            : discount;
        const stock = product.type == 'product' ? Number(product.count || 0) : Number(product.quantity || 0);

        let html = '';
        if (displayDiscount > 0) {
            html += `<span class="absolute top-[25px] right-[25px] z-10 bg-[#ef394e] text-white rounded-[5px] text-[10px] px-[7px] py-1 in-fa">${faNumber(displayDiscount)}٪</span>`;
        }

        html += `
            <img src="${escapeHtml(image)}" alt="${escapeHtml(product.title)}" loading="lazy"
                class="w-full aspect-square object-contain rounded-lg bg-[#f8f8f8] block mb-3.5">
            <h3 class="m-0 mb-2.5 text-[13px] leading-[1.9] h-[50px] overflow-hidden">${escapeHtml(product.title)}</h3>`;

        if (specialPrice > 0) {
            html += `
                <div class="flex items-center justify-between gap-2">
                    <strong class="text-[15px] in-fa">${faNumber(specialPrice)}</strong>
                    <span class="text-[10px] text-[#71717a]">تومان</span>
                </div>
                <div class="line-through text-[#a1a1aa] text-[10px] in-fa">${faNumber(originalPrice)} تومان</div>`;
        } else {
            html += `
                <div class="flex items-center justify-between gap-2">
                    <strong class="text-[15px] in-fa">${faNumber(originalPrice)}</strong>
                    <span class="text-[10px] text-[#71717a]">تومان</span>
                </div>`;
        }

        html += stock > 0
            ? '<div class="mt-2.5 text-[10px] text-[#16a34a]">● موجود در انبار</div>'
            : '<div class="mt-2.5 text-[10px] text-[#a31616]">● ناموجود</div>';

        link.innerHTML = html;
        productsElement.append(link);
    });
}

function renderPagination(meta) {
    if (!pagination) return;

    const current = Number(meta.current_page || 1);
    const last = Number(meta.last_page || 1);
    const total = Number(meta.total || 0);
    const perPage = Number(meta.per_page || 12);

    pagination.dataset.currentPage = current;
    pagination.dataset.lastPage = last;
    pagination.dataset.perPage = perPage;
    pagination.dataset.total = total;
    pagination.innerHTML = '';

    if (total <= perPage || last <= 1) {
        pagination.classList.add('hidden');
        return;
    }

    pagination.classList.remove('hidden');

    const makeButton = (label, page, options = {}) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = label;
        button.disabled = Boolean(options.disabled);
        button.className = options.active
            ? 'min-w-10 h-10 px-3 rounded-xl bg-[#ef394e] text-white font-bold shadow-md shadow-rose-200 ring-2 ring-rose-100 transition'
            : 'min-w-10 h-10 px-3 rounded-xl border border-[#f1d5da] bg-white text-[#52525b] hover:bg-[#fff0f2] hover:text-[#d92d48] disabled:opacity-40 disabled:cursor-not-allowed transition';
        if (!options.disabled) {
            button.dataset.page = String(page);
            button.classList.add('pagination-page');
        }
        pagination.append(button);
    };

    makeButton('قبلی', current - 1, { disabled: current <= 1 });

    let start = Math.max(1, current - 2);
    let end = Math.min(last, current + 2);
    if (current <= 3) end = Math.min(last, 5);
    if (current >= last - 2) start = Math.max(1, last - 4);

    if (start > 1) {
        makeButton('۱', 1);
        if (start > 2) {
            const dots = document.createElement('span');
            dots.className = 'px-1 text-[#a1a1aa]';
            dots.textContent = '…';
            pagination.append(dots);
        }
    }

    for (let page = start; page <= end; page++) {
        makeButton(faNumber(page), page, { active: page === current });
    }

    if (end < last) {
        if (end < last - 1) {
            const dots = document.createElement('span');
            dots.className = 'px-1 text-[#a1a1aa]';
            dots.textContent = '…';
            pagination.append(dots);
        }
        makeButton(faNumber(last), last);
    }

    makeButton('بعدی', current + 1, { disabled: current >= last });

    const summary = document.createElement('span');
    summary.className = 'w-full pt-1 text-center text-[11px] text-[#888]';
    const from = total ? ((current - 1) * perPage) + 1 : 0;
    const to = Math.min(current * perPage, total);
    summary.textContent = `نمایش ${faNumber(from)} تا ${faNumber(to)} از ${faNumber(total)} محصول`;
    pagination.append(summary);
}

// رویداد صفحه‌بندی به‌صورت delegation است تا دکمه‌های اولیه Blade و دکمه‌های AJAX هر دو کار کنند.
pagination?.addEventListener('click', event => {
    const control = event.target.closest('[data-page]');
    if (!control || !pagination.contains(control) || control.hasAttribute('disabled')) return;

    event.preventDefault();
    const page = Number(control.dataset.page);
    const last = Number(pagination.dataset.lastPage || 1);

    if (!Number.isInteger(page) || page < 1 || page > last) return;

    filters.page = page;
    getFilters();
    productsElement?.scrollIntoView({ behavior: 'smooth', block: 'start' });
});

function getFilters() {
    if (!paginationUrl) {
        console.error('آدرس صفحه‌بندی در صفحه جستجو تعریف نشده است.');
        return;
    }

    if (activeRequest && activeRequest.readyState !== 4) {
        activeRequest.abort();
    }

    activeRequest = $.ajax({
        url: paginationUrl,
        type: 'POST',
        dataType: 'json',
        data: { filters },
        headers: {
            'X-CSRF-TOKEN': searchPage?.dataset.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        success: response => {
            console.log(response)
            renderProducts(response.data || []);
            renderPagination(response);
            if (resultCount) resultCount.textContent = `${faNumber(response.total || 0)} محصول پیدا شد`;
        },
        error: xhr => {
            if (xhr.statusText !== 'abort') {
                console.error('خطا در دریافت محصولات:', xhr.responseText || xhr.statusText);
            }
        }
    });
}

// دسته‌بندی
categories.forEach(category => {
    category.addEventListener('change', () => {
        filters.category = Array.from(categories)
            .filter(input => input.checked)
            .map(input => input.dataset.filter);
        resetToFirstPage();
        getFilters();
    });
});

// برندها
brands.forEach(brand => {
    brand.addEventListener('change', () => {
        filters.brand = Array.from(brands)
            .filter(input => input.checked)
            .map(input => input.dataset.filter);
        resetToFirstPage();
        getFilters();
    });
});

// محدوده قیمت
minPrice?.addEventListener('input', () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        filters.fromPrice = minPrice.value || 0;
        resetToFirstPage();
        getFilters();
    }, 450);
});

maxPrice?.addEventListener('input', () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        filters.toPrice = maxPrice.value || null;
        resetToFirstPage();
        getFilters();
    }, 450);
});

// عبارت جستجو
searchInp?.addEventListener('input', () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        filters.keyword = searchInp.value.trim() || null;
        if (title) {
            title.textContent = `نتایج جستجو برای «${searchInp.value}»`;
            title.classList.toggle('hidden', !searchInp.value.trim());
        }
        resetToFirstPage();
        getFilters();
    }, 450);
});

// تخفیف و موجودی
hasDescount?.addEventListener('change', () => {
    filters.hasDescount = hasDescount.checked ? 1 : 0;
    resetToFirstPage();
    getFilters();
});

exists?.addEventListener('change', () => {
    filters.exists = exists.checked ? 1 : 0;
    resetToFirstPage();
    getFilters();
});

// مرتب‌سازی
sortBtn.forEach(button => {
    button.addEventListener('click', () => {
        sortBtn.forEach(item => {
            item.classList.remove('font-bold', 'text-[#ef394e]');
            item.classList.add('text-[#52525b]');
        });
        button.classList.remove('text-[#52525b]');
        button.classList.add('font-bold', 'text-[#ef394e]');
        filters.sortBy = button.dataset.sortBy;
        filters.sortType = button.dataset.sortType;
        resetToFirstPage();
        getFilters();
    });
});

// باز و بسته کردن فیلتر موبایل
const openFilterButton = chips?.querySelector('button');
openFilterButton?.addEventListener('click', () => {
    filterBg?.classList.remove('invisible', 'opacity-0');
    filterSection?.classList.remove('invisible', 'opacity-0');
});

filterBg?.addEventListener('click', () => {
    filterBg.classList.add('invisible', 'opacity-0');
    filterSection?.classList.add('invisible', 'opacity-0');
});

// پاک کردن همه فیلترها
resetFilters?.addEventListener('click', () => {
    filters = {
        keyword: null,
        exists: 0,
        fromPrice: 0,
        toPrice: null,
        hasDescount: 0,
        sortType: 'desc',
        sortBy: 'created_at',
        page: 1,
        category: [],
        brand: []
    };

    categories.forEach(input => input.checked = false);
    brands.forEach(input => input.checked = false);
    if (minPrice) minPrice.value = '';
    if (maxPrice) maxPrice.value = '';
    if (searchInp) searchInp.value = '';
    if (hasDescount) hasDescount.checked = false;
    if (exists) exists.checked = false;
    if (title) title.classList.add('hidden');

    sortBtn.forEach((button, index) => {
        button.classList.remove('font-bold', 'text-[#ef394e]');
        button.classList.add('text-[#52525b]');
        if (index === 0) {
            button.classList.remove('text-[#52525b]');
            button.classList.add('font-bold', 'text-[#ef394e]');
        }
    });

    filterBg?.classList.add('invisible', 'opacity-0');
    filterSection?.classList.add('invisible', 'opacity-0');
    getFilters();
});

// ساخت صفحه‌بندی اولیه از اطلاعاتی که کنترلر در Blade قرار داده است.
if (pagination) {
    renderPagination({
        current_page: Number(pagination.dataset.currentPage || 1),
        last_page: Number(pagination.dataset.lastPage || 1),
        per_page: Number(pagination.dataset.perPage || 12),
        total: Number(pagination.dataset.total || 0)
    });
}

if (pagination && Number(pagination.dataset.total || 0) === 0) {
    productsElement?.classList.add('hidden');
    empty?.classList.remove('hidden');
}
