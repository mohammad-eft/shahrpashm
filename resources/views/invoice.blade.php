
@extends('app.document')

@section('title', 'فروشگاه شهرپشم')

@section('content')


<div class="mx-auto max-w-[1250px] print:max-w-none">

    <h1 class="mb-6 text-xl font-bold text-[#1E3F34] print:hidden">
        ساخت فاکتور فروش
    </h1>

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[370px_minmax(0,1fr)] print:block">

        <!-- FORM -->
        <div class="rounded-xl bg-white p-5 shadow-sm sm:p-6 print:hidden">

            <h2 class="mb-5 text-base font-bold text-[#1E3F34]">اطلاعات فاکتور</h2>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">شماره فاکتور</label>
                <input id="invoiceNumber" value="1001258"
                    class="w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">تاریخ صدور</label>
                <input id="invoiceDate" value="۱۴۰۵/۰۹/۱۰"
                    class="w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
            </div>

            <hr class="my-6 border-gray-100">

            <h2 class="mb-5 text-base font-bold text-[#1E3F34]">اطلاعات خریدار</h2>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">نام و نام خانوادگی</label>
                <input id="customerName" placeholder="نام مشتری"
                    class="w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">شماره تماس</label>
                <input id="customerPhone" placeholder="0912..."
                    class="w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">استان و شهر</label>
                <input id="customerCity" placeholder="مثلاً تهران، تهران"
                    class="w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">کد پستی</label>
                <input id="postalCode" placeholder="کد پستی"
                    class="w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">آدرس کامل</label>
                <textarea id="customerAddress" rows="3" placeholder="آدرس مشتری"
                    class="w-full resize-y rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]"></textarea>
            </div>

            <hr class="my-6 border-gray-100">

            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-base font-bold text-[#1E3F34]">محصولات سفارش</h2>
                <span id="productCount" class="rounded-full bg-[#EAF2ED] px-3 py-1 text-xs text-[#1E3F34]">۱ محصول</span>
            </div>

            <div id="productsForm" class="space-y-4"></div>

            <button type="button" onclick="addProduct()"
                class="mt-4 w-full rounded-lg bg-[#EAF2ED] p-3 text-sm font-bold text-[#1E3F34] transition hover:bg-[#DCEBE1]">
                + افزودن محصول جدید
            </button>

            <hr class="my-6 border-gray-100">

            <h2 class="mb-5 text-base font-bold text-[#1E3F34]">محاسبات فاکتور</h2>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">تخفیف (تومان)</label>
                <input type="number" id="discount" value="0" min="0"
                    class="w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">هزینه ارسال (تومان)</label>
                <input type="number" id="shipping" value="0" min="0"
                    class="w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">وضعیت سفارش</label>
                <select id="orderStatus"
                    class="w-full rounded-lg border border-gray-200 bg-white p-3 text-sm outline-none focus:border-[#6AA28D]">
                    <option>در انتظار بررسی</option>
                    <option>تأیید شده</option>
                    <option>در حال آماده‌سازی</option>
                    <option>ارسال شده</option>
                    <option>تحویل داده شده</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-xs text-gray-500">توضیحات</label>
                <textarea id="description" rows="3" placeholder="توضیحات سفارش..."
                    class="w-full resize-y rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]"></textarea>
            </div>

        </div>

        <!-- INVOICE PREVIEW -->
        <div>

            <div class="rounded-xl bg-white p-5 shadow-sm sm:p-10 print:rounded-none print:p-2 print:shadow-none">

                <!-- HEADER -->
                <header class="flex items-center justify-between border-b-2 border-[#E8EEE9] pb-6">

                    <div class="flex items-center gap-3">
                        <div class="grid h-14 w-14 place-items-center rounded-xl bg-[#1E3F34] text-2xl font-bold text-white">
                            ش
                        </div>

                        <div>
                            <div class="text-xl font-bold text-[#1E3F34]">شهرپشم</div>
                            <div class="mt-2 text-xs text-gray-400">فروشگاه محصولات پشمی</div>
                        </div>
                    </div>

                    <div class="text-left">
                        <h2 class="mb-2 text-xl font-bold text-[#1E3F34]">فاکتور فروش</h2>
                        <span class="text-xs text-gray-400">نسخه مشتری</span>
                    </div>

                </header>

                <!-- INVOICE INFO -->
                <div class="my-6 grid grid-cols-2 gap-3 sm:grid-cols-3">

                    <div class="rounded-lg bg-[#F5F8F5] p-3">
                        <span class="mb-2 block text-xs text-gray-400">شماره فاکتور</span>
                        <strong id="previewNumber" class="text-sm text-[#1E3F34]">1001258</strong>
                    </div>

                    <div class="rounded-lg bg-[#F5F8F5] p-3">
                        <span class="mb-2 block text-xs text-gray-400">تاریخ صدور</span>
                        <strong id="previewDate" class="text-sm text-[#1E3F34]">۱۴۰۵/۰۹/۱۰</strong>
                    </div>

                    <div class="col-span-2 rounded-lg bg-[#F5F8F5] p-3 sm:col-span-1">
                        <span class="mb-2 block text-xs text-gray-400">وضعیت سفارش</span>
                        <strong id="previewStatus" class="text-sm text-[#1E3F34]">در انتظار بررسی</strong>
                    </div>

                </div>

                <!-- CUSTOMER -->
                <section class="mb-7">
                    <div class="mb-4 flex items-center gap-2">
                        <div class="h-5 w-1 rounded-full bg-[#6AA28D]"></div>
                        <h3 class="font-bold text-[#1E3F34]">مشخصات خریدار</h3>
                    </div>

                    <div class="grid grid-cols-1 gap-3 rounded-xl border border-gray-100 p-4 sm:grid-cols-2">

                        <div class="text-sm">
                            <span class="text-xs text-gray-400">نام خریدار:</span>
                            <strong id="previewCustomerName" class="mr-1">-</strong>
                        </div>

                        <div class="text-sm">
                            <span class="text-xs text-gray-400">شماره تماس:</span>
                            <strong id="previewCustomerPhone" class="mr-1">-</strong>
                        </div>

                        <div class="text-sm">
                            <span class="text-xs text-gray-400">استان و شهر:</span>
                            <strong id="previewCustomerCity" class="mr-1">-</strong>
                        </div>

                        <div class="text-sm">
                            <span class="text-xs text-gray-400">کد پستی:</span>
                            <strong id="previewPostalCode" class="mr-1">-</strong>
                        </div>

                        <div class="text-sm sm:col-span-2">
                            <span class="text-xs text-gray-400">آدرس:</span>
                            <strong id="previewAddress" class="mr-1 font-medium">-</strong>
                        </div>

                    </div>
                </section>

                <!-- PRODUCTS TABLE -->
                <section class="mb-7">
                    <div class="mb-4 flex items-center gap-2">
                        <div class="h-5 w-1 rounded-full bg-[#6AA28D]"></div>
                        <h3 class="font-bold text-[#1E3F34]">جزئیات سفارش</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[550px] border-collapse text-right text-xs">
                            <thead>
                                <tr class="bg-[#1E3F34] text-white">
                                    <th class="rounded-r-lg p-3 text-center">ردیف</th>
                                    <th class="p-3">نام محصول</th>
                                    <th class="p-3">نوع</th>
                                    <th class="p-3 text-center">تعداد</th>
                                    <th class="p-3 text-left">قیمت واحد</th>
                                    <th class="rounded-l-lg p-3 text-left">مبلغ کل</th>
                                </tr>
                            </thead>

                            <tbody id="previewProducts">
                                <tr class="border-b border-gray-100">
                                    <td class="p-3 text-center">۱</td>
                                    <td class="p-3">محصول نمونه</td>
                                    <td class="p-3">محصول</td>
                                    <td class="p-3 text-center">۱</td>
                                    <td class="p-3 text-left">۰</td>
                                    <td class="p-3 text-left">۰</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- TOTALS -->
                <section class="mb-7 flex justify-end">
                    <div class="w-full space-y-3 rounded-xl bg-[#F5F8F5] p-4 sm:max-w-[320px]">

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">جمع کل محصولات</span>
                            <strong id="previewSubtotal">۰ تومان</strong>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">تخفیف</span>
                            <strong id="previewDiscount" class="text-red-600">۰ تومان</strong>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">هزینه ارسال</span>
                            <strong id="previewShipping">۰ تومان</strong>
                        </div>

                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-[#1E3F34]">مبلغ قابل پرداخت</span>
                                <strong id="previewTotal" class="text-lg font-bold text-[#1E3F34]">۰ تومان</strong>
                            </div>
                        </div>

                    </div>
                </section>

                <!-- DESCRIPTION -->
                <section id="descriptionSection" class="mb-7 hidden">
                    <h3 class="mb-2 font-bold text-[#1E3F34]">توضیحات</h3>
                    <p id="previewDescription" class="whitespace-pre-line text-sm leading-7 text-gray-600"></p>
                </section>

                <!-- FOOTER -->
                <footer class="mt-10 border-t border-gray-200 pt-5 text-center">
                    <p class="text-sm font-bold text-[#1E3F34]">از خرید شما سپاسگزاریم</p>
                    <p class="mt-2 text-xs text-gray-400">شهرپشم | تجربه‌ای گرم و متفاوت</p>
                </footer>

            </div>

            <!-- PRINT BUTTON -->
            <div class="mt-5 flex justify-end print:hidden">
                <button onclick="window.print()"
                    class="rounded-lg bg-[#1E3F34] px-7 py-3 text-sm font-bold text-white transition hover:bg-[#285344]">
                    چاپ فاکتور
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    const productsForm = document.getElementById('productsForm');

    let productIndex = 0;

    function formatPrice(number) {
        return Number(number || 0).toLocaleString('fa-IR');
    }

    function getValue(id) {
        return document.getElementById(id).value.trim();
    }

    function addProduct() {
        productIndex++;

        const product = document.createElement('div');

        product.className = 'rounded-xl border border-gray-200 p-4';

        product.innerHTML = `
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-bold text-[#1E3F34]">
                    محصول جدید
                </span>

                <button type="button"
                    class="remove-product rounded-lg px-3 py-1.5 text-xs text-red-600 transition hover:bg-red-50">
                    حذف محصول
                </button>
            </div>

            <div class="mb-3">
                <label class="mb-2 block text-xs text-gray-500">نام محصول</label>
                <input type="text" class="product-name w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]"
                    placeholder="نام محصول">
            </div>

            <div class="mb-3">
                <label class="mb-2 block text-xs text-gray-500">نوع محصول</label>
                <select class="product-type w-full rounded-lg border border-gray-200 bg-white p-3 text-sm outline-none focus:border-[#6AA28D]">
                    <option value="محصول">محصول</option>
                    <option value="پک">پک</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-2 block text-xs text-gray-500">تعداد</label>
                    <input type="number" min="1" value="1"
                        class="product-quantity w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
                </div>

                <div>
                    <label class="mb-2 block text-xs text-gray-500">قیمت واحد (تومان)</label>
                    <input type="number" min="0" value="0"
                        class="product-price w-full rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-[#6AA28D]">
                </div>
            </div>
        `;

        productsForm.appendChild(product);

        updateInvoice();
    }

    function updateInvoice() {

        const products = [...document.querySelectorAll('#productsForm > div')];

        let subtotal = 0;
        let productsHTML = '';

        products.forEach((product, index) => {

            const name = product.querySelector('.product-name').value.trim() || '-';
            const type = product.querySelector('.product-type').value;
            const quantity = Math.max(0, Number(product.querySelector('.product-quantity').value) || 0);
            const price = Math.max(0, Number(product.querySelector('.product-price').value) || 0);

            const total = quantity * price;

            subtotal += total;

            productsHTML += `
                <tr class="border-b border-gray-100">
                    <td class="p-3 text-center">${formatPrice(index + 1)}</td>
                    <td class="p-3">${escapeHTML(name)}</td>
                    <td class="p-3">${escapeHTML(type)}</td>
                    <td class="p-3 text-center">${formatPrice(quantity)}</td>
                    <td class="p-3 text-left">${formatPrice(price)}</td>
                    <td class="p-3 text-left font-bold">${formatPrice(total)}</td>
                </tr>
            `;
        });

        if (!products.length) {
            productsHTML = `
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-400">
                        محصولی به فاکتور اضافه نشده است.
                    </td>
                </tr>
            `;
        }

        const discount = Math.max(0, Number(getValue('discount')) || 0);
        const shipping = Math.max(0, Number(getValue('shipping')) || 0);
        const finalTotal = Math.max(0, subtotal - discount + shipping);

        document.getElementById('previewProducts').innerHTML = productsHTML;

        document.getElementById('previewNumber').textContent = getValue('invoiceNumber') || '-';
        document.getElementById('previewDate').textContent = getValue('invoiceDate') || '-';

        document.getElementById('previewCustomerName').textContent = getValue('customerName') || '-';
        document.getElementById('previewCustomerPhone').textContent = getValue('customerPhone') || '-';
        document.getElementById('previewCustomerCity').textContent = getValue('customerCity') || '-';
        document.getElementById('previewPostalCode').textContent = getValue('postalCode') || '-';
        document.getElementById('previewAddress').textContent = getValue('customerAddress') || '-';

        document.getElementById('previewStatus').textContent = getValue('orderStatus');

        document.getElementById('previewSubtotal').textContent = formatPrice(subtotal) + ' تومان';
        document.getElementById('previewDiscount').textContent = formatPrice(discount) + ' تومان';
        document.getElementById('previewShipping').textContent = formatPrice(shipping) + ' تومان';
        document.getElementById('previewTotal').textContent = formatPrice(finalTotal) + ' تومان';

        document.getElementById('productCount').textContent = formatPrice(products.length) + ' محصول';

        const description = getValue('description');
        const descriptionSection = document.getElementById('descriptionSection');

        if (description) {
            descriptionSection.classList.remove('hidden');
            document.getElementById('previewDescription').textContent = description;
        } else {
            descriptionSection.classList.add('hidden');
        }
    }

    function escapeHTML(value) {
        return value.replace(/[&<>"']/g, function(character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    productsForm.addEventListener('input', updateInvoice);
    productsForm.addEventListener('change', updateInvoice);

    productsForm.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-product')) {
            event.target.closest('#productsForm > div').remove();
            updateInvoice();
        }
    });

    document.querySelectorAll('input, textarea, select').forEach(element => {
        if (element.closest('#productsForm')) return;

        element.addEventListener('input', updateInvoice);
        element.addEventListener('change', updateInvoice);
    });

    addProduct();
</script>
@endsection
