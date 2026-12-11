@extends('admin.app.dashboard')
@section('title', 'شهرپشم | لیست سفارشات من')
@section('content')

    <style>
        .shadow_box {
            box-shadow: 0px 0px 1px 1px #ebebeb;
        }

        .selected_shadow_box {
            box-shadow: 0px 0px 1px 1px var(--primary-color);
        }

        .through::after {
            content: '';
            position: absolute;
            height: 1px;
            width: 100%;
            background-color: gray;
            top: 35%;
        }

        .through {
            font-size: 8px !important;
        }

        @media print {

            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            html,
            body {
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
            }

            /* مخفی کردن تمام فرزندان مستقیم body به جز فاکتور */
            body.printing-invoice > *:not(#invoice) {
                display: none !important;
            }

            /* نمایش فاکتور */
            body.printing-invoice > #invoice {
                display: block !important;
                position: static !important;
                inset: auto !important;
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                max-height: none !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
                opacity: 1 !important;
                visibility: visible !important;
                background: white !important;
            }

            #invoice,
            #invoice * {
                visibility: visible !important;
            }

            /* حذف ساختارهای محدودکننده ارتفاع */
            #invoice > div {
                display: block !important;
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
            }

            #invoice .invoice-panel {
                position: relative !important;
                width: 100% !important;
                max-width: none !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
                box-shadow: none !important;
            }

            #invoice .invoice-panel > div,
            #invoice .invoice-panel > div > div {
                height: auto !important;
                max-height: none !important;
                overflow: visible !important;
            }

            /* مخفی کردن دکمه ضربدر و چاپ */
            #invoice [class~="print:hidden"] {
                display: none !important;
            }

            #invoice .overflow-x-auto {
                overflow: visible !important;
            }

            #invoice table {
                width: 100% !important;
                min-width: 0 !important;
            }
        }
    </style>

    <div class="absolute top-0 opacity-0 invisible right-1/2 translate-x-1/2 w-3/4 lg:w-1/3 bg-white rounded-lg shadow-md transition-all duration-500 z-99999999"
        id="message">
        <div class="relative">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 absolute top-1/2 -translate-y-1/2 right-3 cursor-pointer"
                onclick="showMessage('close')" viewBox="0 0 384 512">
                <path
                    d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />
            </svg>
        </div>
    </div>

    <div class="2xl:container w-full mx-auto flex flex-col gap-3 bg-(#f6f7fc) pb-5">
        <div class="w-full flex flex-row items-center justify-between">
            <div class="flex flex-col gap-1.5">
                <h2 class="text-md font-bold text-(--primary-text-color)">لیست سفارشات</h2>
                <span class="text-xs text-(--secondary-text-color)">مدیریت و مشاهده سفارشات</span>
            </div>
            <button
                class="flex flex-row items-center justify-center gap-2 px-3 py-1.5 rounded-md border-1 border-gray-200 bg-white cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 fill-(--primary-text-color)" viewBox="0 0 512 512">
                    <path
                        d="M0 73.7C0 50.7 18.7 32 41.7 32H470.3c23 0 41.7 18.7 41.7 41.7c0 9.6-3.3 18.9-9.4 26.3L336 304.5V447.7c0 17.8-14.5 32.3-32.3 32.3c-7.3 0-14.4-2.5-20.1-7l-92.5-73.4c-9.6-7.6-15.1-19.1-15.1-31.3V304.5L9.4 100C3.3 92.6 0 83.3 0 73.7zM55 80L218.6 280.8c3.5 4.3 5.4 9.6 5.4 15.2v68.4l64 50.8V296c0-5.5 1.9-10.9 5.4-15.2L457 80H55z" />
                </svg>
                <span class="text-xs font-bold text-(--primary-text-color)">فیلتر</span>
            </button>
        </div>

        <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm text-right">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">ردیف</th>
                        <th class="px-4 py-3 font-medium">شماره سفارش</th>
                        <th class="px-4 py-3 font-medium">مشتری</th>
                        <th class="px-4 py-3 font-medium">تاریخ</th>
                        <th class="px-4 py-3 font-medium">مبلغ</th>
                        <th class="px-4 py-3 font-medium">وضعیت</th>
                        <th class="px-4 py-3 font-medium text-left">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">

                @if (isset($orders))
                    @php
                        $i = 0;
                    @endphp
                    @foreach ($orders as $order)
                        @php
                            $i++;
                            $orderTotal = $order->carts->sum(function ($cart) {
                                $qty  = (int) ($cart->quantity ?? 0);
                                $line = (float) ($cart->line_total ?? 0);

                                if ($line > 0) {
                                    return $line;
                                }

                                $unit = (float) ($cart->unit_price ?? 0);

                                if ($unit <= 0) {
                                    $unit = (float) (
                                        $cart->pack
                                            ? ($cart->pack->secondary_price ?: $cart->pack->primary_price)
                                            : ($cart->featureValue?->special_price
                                                ?: $cart->featureValue?->original_price
                                                ?: $cart->product?->secondary_price
                                                ?: $cart->product?->primary_price)
                                    );
                                }

                                return $unit * $qty;
                            });
                        @endphp
                        <tr class="hover:bg-gray-50 orders" data-order-id="{{ $order->id }}">
                            <td class="px-4 py-3 font-medium whitespace-nowrap">{{ $i }}</td>
                            <td class="px-4 py-3 font-medium whitespace-nowrap in-fa">#{{ $order->order_code }}</td>
                            <td class="px-4 py-3 whitespace-nowrap in-fa">
                                {{ $order->user->name . ' ' . $order->user->family }}</td>
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap in-fa">
                                {{ $order->time . ' | ' . $order->date }}</td>
                            <td class="px-4 py-3 whitespace-nowrap in-fa">{{ number_format($orderTotal) }} تومان</td>
                            <td class="px-4 py-3">
                                    <span
                                            class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-[{{ $order->state->color }}] whitespace-nowrap order-status-desktop">{{ $order->state->title }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button onclick="showItems(this, {{ $order->id }})"
                                            class="px-2.5 py-1.5 cursor-pointer rounded-lg text-xs font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 transition whitespace-nowrap order-show-btn-desktop"
                                            title="مشاهده آیتم‌ها">
                                        📋 آیتم‌ها
                                    </button>
                                    <button onclick="showInvoice(this, {{ $order->id }})"
                                            class="px-2.5 py-1.5 cursor-pointer rounded-lg text-xs font-medium bg-violet-50 hover:bg-violet-100 text-violet-700 transition whitespace-nowrap border border-violet-100"
                                            title="مشاهده فاکتور">
                                        🧾 فاکتور
                                    </button>
                                    <button onclick="showReceipt(this, '{{ $order->receipt }}')"
                                            class="px-2.5 py-1.5 cursor-pointer rounded-lg text-xs font-medium bg-sky-50 hover:bg-sky-100 text-sky-700 transition whitespace-nowrap"
                                            title="مشاهده رسید">
                                        🧾 رسید
                                    </button>


                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif

                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-4" id="parentOrdersBlock">
            @if (isset($orders))
                @php
                    $i = 0;
                @endphp
                @foreach ($orders as $order)

                    @php
                        $i++;
                        $orderTotal = $order->carts->sum(function ($cart) {
                            $qty  = (int) ($cart->quantity ?? 0);
                            $line = (float) ($cart->line_total ?? 0);

                            if ($line > 0) {
                                return $line;
                            }

                            $unit = (float) ($cart->unit_price ?? 0);

                            if ($unit <= 0) {
                                $unit = (float) (
                                    $cart->pack
                                        ? ($cart->pack->secondary_price ?: $cart->pack->primary_price)
                                        : ($cart->featureValue?->special_price
                                            ?: $cart->featureValue?->original_price
                                            ?: $cart->product?->secondary_price
                                            ?: $cart->product?->primary_price)
                                );
                            }

                            return $unit * $qty;
                        });
                    @endphp

                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 space-y-3 orders"
                         data-order-id="{{ $order->id }}">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm text-gray-500 mt-1">{{ $i }}</p>
                            </div>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold in-fa">#{{ $order->order_code }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ $order->user->name . ' ' . $order->user->family }}
                                </p>
                            </div>
                            <span
                                    class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-[{{ $order->state->color }}] order-status">{{ $order->state->admin_title }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span class="in-fa">{{ $order->time . ' | ' . $order->date }}</span>
                            <span class="font-medium text-gray-900 in-fa">{{ number_format($orderTotal) }} تومان</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <button onclick="showItems(this, {{ $order->id }})"
                                    class="flex items-center justify-center gap-1 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium transition order-show-btn">📋
                                آیتم‌ها</button>
                            <button onclick="showInvoice(this, {{ $order->id }})"
                                    class="flex items-center justify-center gap-1 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium transition order-show-btn">🧾
                                فاکتور</button>
                            <button onclick="showReceipt(this, '{{ $order->receipt }}')"
                                    class="flex items-center justify-center gap-1 py-2 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-medium transition">🧾
                                رسید</button>

                        </div>
                    </div>
                @endforeach
            @endif
        </div>


    </div>

    <div id="orderBlock"
         class="fixed w-full h-dvh bg-black/50 top-0 right-0 z-999999 transition-all duration-300 invisible opacity-0">
        <div class="w-full h-full flex justify-center items-center lg:w-[calc(100%-265px)] lg:float-end">
            <div class="w-11/12 lg:w-3/4 max-h-[90dvh] overflow-hidden p-3 lg:p-5 rounded-xl bg-white relative pt-5">
                {{-- <span class="absolute -top-4 -right-2 text-md bg-white p-2 rounded-full cursor-pointer" onclick="hideItems()">❌</span> --}}
                <div class="w-full flex flex-row items-center gap-2">
                    <button type="button" onclick="hideItems()"
                            class="shrink-0 size-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600"
                            aria-label="بستن">✕</button>
                    <h2 class="w-1/3 text-sm font-bold text-(--primary-text-color) in-fa" id="tableName"></h2>
                    <div class="w-1/3 flex flex-row justify-center">
                        <span id="orderStatus"></span>
                    </div>
                    <h3 class="w-1/3 text-sm font-bold text-(--primary-text-color) in-fa text-end" id="orderCode"></h3>
                </div>
                <div class="mt-2 hidden">
                    <h4 class="text-xs text-(--primary-text-color) mb-2">آدرس :</h4>
                    <p class="text-xs text-(--secondary-text-color) text-center my-2 in-fa" id="address"></p>
                </div>
                <div class="w-full flex flex-col gap-3 max-h-[65dvh] overflow-y-auto p-1 lg:p-3 mt-3 border-t border-gray-200"
                     style="scrollbar-width: thin;" id="itemList"></div>
            </div>
        </div>
    </div>

    <div id="receiptBlock"
        class="fixed w-full h-dvh bg-black/50 top-0 right-0 z-9 invisible opacity-0 transition-all duration-300">
        <div class="w-full lg:w-[calc(100%-265px)] float-end flex justify-center items-center h-full">
            <div class="w-11/12 lg:w-1/2 p-5 flex justify-center items-center rounded-lg bg-white relative">
                <span class="absolute top-3 right-6 cursor-pointer" onclick="closeReceipt()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 fill-gray-600" viewBox="0 0 384 512">
                        <path
                            d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />
                    </svg>
                </span>
                <img src="" class="w-full h-100 mt-6" alt="">
            </div>
        </div>
    </div>

{{--    <div id="invoice"--}}
{{--         class="fixed inset-0 w-full h-dvh bg-black/50 z-[9999] invisible opacity-0 transition-all duration-300">--}}

{{--        <div class="w-full lg:w-[calc(100%-265px)] float-end flex justify-center items-center h-full p-2 sm:p-4">--}}

{{--            <div class="w-full sm:w-11/12 lg:w-3/4 max-h-full p-3 sm:p-5 flex justify-center items-center rounded-lg bg-white relative invoice-panel">--}}

{{--            <span class="absolute top-3 right-5 sm:right-6 cursor-pointer print:hidden z-10" onclick="closeInvoice()">--}}
{{--                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 fill-gray-600" viewBox="0 0 384 512">--}}
{{--                    <path--}}
{{--                            d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />--}}
{{--                </svg>--}}
{{--            </span>--}}

{{--                <div class="w-full min-w-0">--}}

{{--                    <div class="invoice-content rounded-xl p-3 sm:p-5 lg:p-10 print:rounded-none print:p-2 print:shadow-none max-h-[calc(100dvh-110px)] overflow-y-auto overflow-x-hidden">--}}

{{--                        <!-- HEADER -->--}}
{{--                        <header class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b-2 border-[#E8EEE9] pb-5 sm:pb-6">--}}

{{--                            <div class="flex items-center gap-3 w-full sm:w-auto">--}}
{{--                                <div class="grid h-11 w-11 sm:h-14 sm:w-14 shrink-0 place-items-center">--}}
{{--                                    <img src="{{ asset('storage/' . $setting['logo']) }}" alt="" class="w-full">--}}
{{--                                </div>--}}

{{--                                <div>--}}
{{--                                    <div class="text-lg sm:text-xl font-bold text-[#1E3F34]">شهر پشم</div>--}}
{{--                                    <div class="mt-1 sm:mt-2 text-xs text-gray-400">فروشگاه لوازم پشمی</div>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="text-right sm:text-left w-full sm:w-auto">--}}
{{--                                <h2 class="mb-1 sm:mb-2 text-lg sm:text-xl font-bold text-[#1E3F34]">فاکتور فروش</h2>--}}
{{--                                <span class="text-xs text-gray-400">نسخه مشتری</span>--}}
{{--                            </div>--}}

{{--                        </header>--}}

{{--                        <!-- INVOICE INFO -->--}}
{{--                        <div class="my-5 sm:my-6 grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3">--}}

{{--                            <div class="rounded-lg bg-[#F5F8F5] p-2.5 sm:p-3 min-w-0">--}}
{{--                                <span class="mb-2 block text-xs text-gray-400">شماره فاکتور</span>--}}
{{--                                <strong id="previewNumber" class="text-xs sm:text-sm text-[#1E3F34] in-fa">1001258</strong>--}}
{{--                            </div>--}}

{{--                            <div class="rounded-lg bg-[#F5F8F5] p-2.5 sm:p-3 min-w-0">--}}
{{--                                <span class="mb-2 block text-xs text-gray-400">تاریخ صدور</span>--}}
{{--                                <strong id="previewDate" class="text-xs sm:text-sm text-[#1E3F34] in-fa">۱۴۰۵/۰۹/۱۰</strong>--}}
{{--                            </div>--}}

{{--                            <div class="col-span-2 sm:col-span-1 rounded-lg bg-[#F5F8F5] p-2.5 sm:p-3 min-w-0">--}}
{{--                                <span class="mb-2 block text-xs text-gray-400">وضعیت سفارش</span>--}}
{{--                                <strong id="previewStatus" class="text-xs sm:text-sm text-[#1E3F34]">در انتظار بررسی</strong>--}}
{{--                            </div>--}}

{{--                        </div>--}}

{{--                        <!-- CUSTOMER -->--}}
{{--                        <section class="mb-6 sm:mb-7">--}}

{{--                            <div class="mb-4 flex items-center gap-2">--}}
{{--                                <div class="h-5 w-1 rounded-full bg-[#6AA28D]"></div>--}}
{{--                                <h3 class="font-bold text-sm sm:text-base text-[#1E3F34]">مشخصات مشتری</h3>--}}
{{--                            </div>--}}

{{--                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl border border-gray-100 p-3 sm:p-4">--}}

{{--                                <div class="text-xs sm:text-sm min-w-0">--}}
{{--                                    <span class="text-xs text-gray-400">نام مشتری:</span>--}}
{{--                                    <strong id="previewCustomerName" class="mr-1 break-words">-</strong>--}}
{{--                                </div>--}}

{{--                                <div class="text-xs sm:text-sm min-w-0">--}}
{{--                                    <span class="text-xs text-gray-400">شماره تماس:</span>--}}
{{--                                    <strong id="previewCustomerPhone" class="mr-1 in-fa break-words">-</strong>--}}
{{--                                </div>--}}

{{--                                <div class="text-xs sm:text-sm min-w-0">--}}
{{--                                    <span class="text-xs text-gray-400">استان و شهر:</span>--}}
{{--                                    <strong id="previewCustomerCity" class="mr-1 break-words">-</strong>--}}
{{--                                </div>--}}

{{--                                <div class="text-xs sm:text-sm min-w-0">--}}
{{--                                    <span class="text-xs text-gray-400">کد پستی:</span>--}}
{{--                                    <strong id="previewPostalCode" class="mr-1 in-fa break-words">-</strong>--}}
{{--                                </div>--}}

{{--                                <div class="text-xs sm:text-sm sm:col-span-2 min-w-0">--}}
{{--                                    <span class="text-xs text-gray-400">آدرس:</span>--}}
{{--                                    <strong id="previewAddress" class="mr-1 font-medium in-fa break-words">-</strong>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                        </section>--}}

{{--                        <!-- PRODUCTS TABLE -->--}}
{{--                        <section class="mb-6 sm:mb-7">--}}

{{--                            <div class="mb-4 flex items-center gap-2">--}}
{{--                                <div class="h-5 w-1 rounded-full bg-[#6AA28D]"></div>--}}
{{--                                <h3 class="font-bold text-sm sm:text-base text-[#1E3F34]">جزئیات سفارش</h3>--}}
{{--                            </div>--}}

{{--                            <div class="overflow-x-auto w-full">--}}
{{--                                <table class="w-full min-w-[550px] border-collapse text-right text-xs">--}}
{{--                                    <thead>--}}
{{--                                    <tr class="bg-[#1E3F34] text-white">--}}
{{--                                        <th class="rounded-r-lg p-3 text-center">ردیف</th>--}}
{{--                                        <th class="p-3">نام محصول</th>--}}
{{--                                        <th class="p-3">نوع</th>--}}
{{--                                        <th class="p-3 text-center">تعداد</th>--}}
{{--                                        <th class="p-3 text-left">قیمت واحد</th>--}}
{{--                                        <th class="rounded-l-lg p-3 text-left">مبلغ کل</th>--}}
{{--                                    </tr>--}}
{{--                                    </thead>--}}

{{--                                    <tbody id="previewProducts">--}}
{{--                                    <tr class="border-b border-gray-100">--}}
{{--                                        <td class="p-3 text-center">۱</td>--}}
{{--                                        <td class="p-3">محصول نمونه</td>--}}
{{--                                        <td class="p-3">محصول</td>--}}
{{--                                        <td class="p-3 text-center">۱</td>--}}
{{--                                        <td class="p-3 text-left">۰</td>--}}
{{--                                        <td class="p-3 text-left">۰</td>--}}
{{--                                    </tr>--}}
{{--                                    </tbody>--}}
{{--                                </table>--}}
{{--                            </div>--}}
{{--                        </section>--}}

{{--                        <!-- TOTALS -->--}}
{{--                        <section class="mb-6 sm:mb-7 flex justify-end">--}}

{{--                            <div class="w-full space-y-3 rounded-xl bg-[#F5F8F5] p-3 sm:p-4 sm:max-w-[320px]">--}}

{{--                                <div class="flex justify-between gap-2 text-xs sm:text-sm">--}}
{{--                                    <span class="text-gray-500">جمع کل محصولات</span>--}}
{{--                                    <strong id="previewSubtotal" class="in-fa text-left">۰ تومان</strong>--}}
{{--                                </div>--}}

{{--                                <div class="flex justify-between gap-2 text-xs sm:text-sm">--}}
{{--                                    <span class="text-gray-500">تخفیف</span>--}}
{{--                                    <strong id="previewDiscount" class="text-red-600 in-fa text-left">۰ تومان</strong>--}}
{{--                                </div>--}}

{{--                                <div class="flex justify-between gap-2 text-xs sm:text-sm hidden">--}}
{{--                                    <span class="text-gray-500">هزینه ارسال</span>--}}
{{--                                    <strong id="previewShipping" class="in-fa text-left">۰ تومان</strong>--}}
{{--                                </div>--}}

{{--                                <div class="border-t border-gray-200 pt-3">--}}
{{--                                    <div class="flex items-center justify-between gap-2">--}}
{{--                                        <span class="font-bold text-xs sm:text-sm text-[#1E3F34]">مبلغ قابل پرداخت</span>--}}
{{--                                        <strong id="previewTotal" class="text-base sm:text-lg font-bold text-[#1E3F34] in-fa text-left">--}}
{{--                                            ۰ تومان--}}
{{--                                        </strong>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                        </section>--}}

{{--                        <!-- DESCRIPTION -->--}}
{{--                        <section id="descriptionSection" class="mb-6 sm:mb-7 hidden">--}}
{{--                            <h3 class="mb-2 font-bold text-sm sm:text-base text-[#1E3F34]">توضیحات</h3>--}}
{{--                            <p id="previewDescription" class="whitespace-pre-line text-xs sm:text-sm leading-7 text-gray-600"></p>--}}
{{--                        </section>--}}

{{--                        <!-- FOOTER -->--}}
{{--                        <footer class="mt-7 sm:mt-10 border-t border-gray-200 pt-5 text-center">--}}
{{--                            <p class="text-sm font-bold text-[#1E3F34]">از خرید شما سپاسگزاریم</p>--}}
{{--                            <p class="mt-2 text-xs text-gray-400">شهر پشم | فروشگاه لوازم پشمی</p>--}}
{{--                        </footer>--}}

{{--                    </div>--}}

{{--                    <!-- PRINT BUTTON -->--}}
{{--                    <div class="mt-3 sm:mt-5 flex justify-center sm:justify-end print:hidden">--}}
{{--                        <button onclick="printInvoice()"--}}
{{--                                class="w-full sm:w-auto rounded-lg bg-[#1E3F34] px-7 py-3 text-sm font-bold text-white transition hover:bg-[#285344]">--}}
{{--                            چاپ فاکتور--}}
{{--                        </button>--}}
{{--                    </div>--}}

{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div id="invoice"
         class="fixed inset-0 z-[999] invisible opacity-0 transition-all duration-300 bg-black/50 overflow-y-auto">

        <div class="min-h-full w-full flex justify-center items-start lg:items-center lg:pr-[265px] p-2 sm:p-4">

            <div class="w-full max-w-5xl rounded-xl sm:rounded-2xl bg-white relative invoice-panel">

                <!-- Close Button -->
                <span onclick="closeInvoice()"
                      class="absolute top-3 left-3 sm:top-5 sm:left-5 z-10 cursor-pointer print:hidden w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 fill-gray-600"
                     viewBox="0 0 384 512">
                    <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                </svg>
            </span>

                <div class="p-3 sm:p-6 lg:p-8">

                    <div class="rounded-xl sm:rounded-2xl border border-gray-100 p-3 sm:p-6 lg:p-8">

                        <!-- HEADER -->
                        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b-2 border-[#E8EEE9] pb-5 sm:pb-6">

                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 shrink-0">
                                    <img src="{{ asset('storage/' . $setting['logo']) }}"
                                         alt=""
                                         class="w-full h-full object-contain">
                                </div>

                                <div>
                                    <div class="text-lg sm:text-xl font-bold text-[#1E3F34]">
                                        شهرپشم
                                    </div>
                                    <div class="mt-1 sm:mt-2 text-[11px] sm:text-xs text-gray-400">
                                        فروشگاه لوازم پشمی
                                    </div>
                                </div>
                            </div>

                            <div class="text-right sm:text-left">
                                <h2 class="mb-1 sm:mb-2 text-lg sm:text-xl font-bold text-[#1E3F34]">
                                    فاکتور فروش
                                </h2>
                                <span class="text-[11px] sm:text-xs text-gray-400">
                                نسخه فروشنده
                            </span>
                            </div>

                        </header>

                        <!-- INVOICE INFO -->
                        <div class="my-4 sm:my-6 grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3">

                            <div class="rounded-lg bg-[#F5F8F5] p-2 sm:p-3">
                            <span class="mb-1 sm:mb-2 block text-[10px] sm:text-xs text-gray-400">
                                شماره فاکتور
                            </span>
                                <strong id="previewNumber" class="text-xs sm:text-sm text-[#1E3F34] in-fa">
                                    1001258
                                </strong>
                            </div>

                            <div class="rounded-lg bg-[#F5F8F5] p-2 sm:p-3">
                            <span class="mb-1 sm:mb-2 block text-[10px] sm:text-xs text-gray-400">
                                تاریخ صدور
                            </span>
                                <strong id="previewDate" class="text-xs sm:text-sm text-[#1E3F34] in-fa">
                                    ۱۴۰۵/۰۹/۱۰
                                </strong>
                            </div>

                            <div class="col-span-2 sm:col-span-1 rounded-lg bg-[#F5F8F5] p-2 sm:p-3">
                            <span class="mb-1 sm:mb-2 block text-[10px] sm:text-xs text-gray-400">
                                وضعیت سفارش
                            </span>
                                <strong id="previewStatus" class="text-xs sm:text-sm text-[#1E3F34]">
                                    در انتظار بررسی
                                </strong>
                            </div>

                        </div>

                        <!-- CUSTOMER -->
                        <section class="mb-5 sm:mb-7">

                            <div class="mb-3 sm:mb-4 flex items-center gap-2">
                                <div class="h-5 w-1 rounded-full bg-[#6AA28D]"></div>
                                <h3 class="text-sm sm:text-base font-bold text-[#1E3F34]">
                                    مشخصات خریدار
                                </h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl border border-gray-100 p-3 sm:p-4">

                                <div class="text-xs sm:text-sm">
                                    <span class="text-[11px] sm:text-xs text-gray-400">نام خریدار:</span>
                                    <strong id="previewCustomerName" class="mr-1">-</strong>
                                </div>

                                <div class="text-xs sm:text-sm">
                                    <span class="text-[11px] sm:text-xs text-gray-400">شماره تماس:</span>
                                    <strong id="previewCustomerPhone" class="mr-1 in-fa">-</strong>
                                </div>

                                <div class="text-xs sm:text-sm">
                                    <span class="text-[11px] sm:text-xs text-gray-400">استان و شهر:</span>
                                    <strong id="previewCustomerCity" class="mr-1">-</strong>
                                </div>

                                <div class="text-xs sm:text-sm">
                                    <span class="text-[11px] sm:text-xs text-gray-400">کد پستی:</span>
                                    <strong id="previewPostalCode" class="mr-1 in-fa">-</strong>
                                </div>

                                <div class="text-xs sm:text-sm sm:col-span-2 leading-7">
                                    <span class="text-[11px] sm:text-xs text-gray-400">آدرس:</span>
                                    <strong id="previewAddress" class="mr-1 font-medium in-fa break-words">-</strong>
                                </div>

                            </div>
                        </section>

                        <!-- PRODUCTS TABLE -->
                        <section class="mb-5 sm:mb-7">

                            <div class="mb-3 sm:mb-4 flex items-center gap-2">
                                <div class="h-5 w-1 rounded-full bg-[#6AA28D]"></div>
                                <h3 class="text-sm sm:text-base font-bold text-[#1E3F34]">
                                    جزئیات سفارش
                                </h3>
                            </div>

                            <div class="overflow-x-auto rounded-lg border border-gray-100">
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
                        <section class="mb-5 sm:mb-7 flex justify-end">

                            <div class="w-full space-y-3 rounded-xl bg-[#F5F8F5] p-3 sm:p-4 sm:max-w-[320px]">

                                <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                    <span class="text-gray-500">جمع کل محصولات</span>
                                    <strong id="previewSubtotal" class="in-fa">۰ تومان</strong>
                                </div>

                                <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                    <span class="text-gray-500">تخفیف</span>
                                    <strong id="previewDiscount" class="text-red-600 in-fa">۰ تومان</strong>
                                </div>

                                <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                    <span class="text-gray-500">هزینه ارسال</span>
                                    <strong id="previewShipping" class="in-fa">۰ تومان</strong>
                                </div>

                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm sm:text-base font-bold text-[#1E3F34]">
                                        مبلغ قابل پرداخت
                                    </span>
                                        <strong id="previewTotal" class="text-base sm:text-lg font-bold text-[#1E3F34] in-fa">
                                            ۰ تومان
                                        </strong>
                                    </div>
                                </div>

                            </div>
                        </section>

                        <!-- DESCRIPTION -->
                        <section id="descriptionSection" class="mb-5 sm:mb-7 hidden">
                            <h3 class="mb-2 text-sm sm:text-base font-bold text-[#1E3F34]">
                                توضیحات
                            </h3>
                            <p id="previewDescription"
                               class="whitespace-pre-line text-xs sm:text-sm leading-7 text-gray-600"></p>
                        </section>

                        <!-- FOOTER -->
                        <footer class="mt-6 sm:mt-10 border-t border-gray-200 pt-4 sm:pt-5 text-center">
                            <p class="text-xs sm:text-sm font-bold text-[#1E3F34]">
                                از خرید شما سپاسگزاریم
                            </p>
                            <p class="mt-2 text-[10px] sm:text-xs text-gray-400">
                                شهرپشم | فروشگاه لوازم پشمی
                            </p>
                        </footer>

                    </div>

                    <!-- PRINT BUTTON -->
                    <div class="mt-3 sm:mt-5 flex justify-center sm:justify-end print:hidden">
                        <button onclick="printInvoice()"
                                class="w-full sm:w-auto rounded-lg bg-[#1E3F34] px-7 py-3 text-sm font-bold text-white transition hover:bg-[#285344]">
                            چاپ فاکتور
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- <script src="https://cdn.jsdeliver.net/npm/pusher-js8/dist/web/pusher.min.js"></script>
        <script src="{{ asset('assets/js/echo.js') }}"></script> --}}
    <script>
        let orderBlock = document.getElementById('orderBlock')
        let itemList = document.getElementById('itemList')
        let tableName = document.getElementById('tableName')
        let orderCode = document.getElementById('orderCode')
        let orderStatus = document.getElementById('orderStatus')
        let address = document.getElementById('address')
        let orders = document.querySelectorAll('.orders')
        let message = document.getElementById('message')
        let element = document.createElement('div')
        element.classList = "text-sm font-bold flex flex-row items-center justify-center py-3 gap-2 lg:gap-3"
        let receiptBlock = document.getElementById('receiptBlock')

        function printInvoice() {

            const invoice = document.getElementById('invoice');

            if (!invoice) return;

            // ذخیره محل و وضعیت قبلی فاکتور
            const originalParent = invoice.parentNode;
            const originalNextSibling = invoice.nextSibling;
            const originalClass = invoice.className;
            const originalStyle = invoice.getAttribute('style');

            const bodyWasPrinting = document.body.classList.contains('printing-invoice');

            let restored = false;

            // برگرداندن فاکتور به محل اولیه
            function restoreInvoice() {

                if (restored) return;

                restored = true;

                if (originalNextSibling && originalNextSibling.parentNode === originalParent) {
                    originalParent.insertBefore(invoice, originalNextSibling);
                } else {
                    originalParent.appendChild(invoice);
                }

                invoice.className = originalClass;

                if (originalStyle === null) {
                    invoice.removeAttribute('style');
                } else {
                    invoice.setAttribute('style', originalStyle);
                }

                if (!bodyWasPrinting) {
                    document.body.classList.remove('printing-invoice');
                }

                window.removeEventListener('afterprint', restoreInvoice);
            }

            // انتقال فاکتور به body
            document.body.appendChild(invoice);

            invoice.classList.remove('invisible', 'opacity-0');

            document.body.classList.add('printing-invoice');

            // بعد از بسته شدن پنجره چاپ، فاکتور به محل قبلی برگردد
            window.addEventListener('afterprint', restoreInvoice);

            try {
                window.print();
            } catch (error) {
                restoreInvoice();
                console.error('Print error:', error);
            }
        }

        const numberFormat = new Intl.NumberFormat('fa-IR');
        const money = (value) => `${numberFormat.format(Number(value || 0))} تومان`;
        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        } [char]));

        const invoice = document.getElementById('invoice')

        function printInvoice() {
            const invoice = document.querySelector('#invoice');
            const content = invoice?.querySelector('.invoice-content');

            if (!content) return;

            const iframe = document.createElement('iframe');

            iframe.style.cssText = `
        position: fixed;
        width: 0;
        height: 0;
        border: 0;
        left: -9999px;
        top: 0;
    `;

            document.body.appendChild(iframe);

            const printDocument = iframe.contentWindow.document;

            // دریافت استایل‌های اصلی پروژه
            const styles = [...document.querySelectorAll('link[rel="stylesheet"], style')]
                .map(el => el.outerHTML)
                .join('\n');

            // فقط محتوای اصلی فاکتور
            const invoiceContent = content.cloneNode(true);

            invoiceContent.id = 'invoice-print-root';

            // حذف عناصر غیرضروری
            invoiceContent.querySelectorAll('button, .print\\:hidden').forEach(el => {
                el.remove();
            });

            printDocument.open();

            printDocument.write(`
        <!DOCTYPE html>
        <html lang="fa" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <base href="${document.baseURI}">

            ${styles}

            <style>
                @page {
                    size: A4;
                    margin: 12mm;
                }

                html, body {
                    width: 100%;
                    margin: 0 !important;
                    padding: 0 !important;
                    background: #fff !important;
                    direction: rtl;
                }

                body {
                    display: block !important;
                    overflow: visible !important;
                }

                #invoice-print-root {
                    display: block !important;
                    position: static !important;
                    width: 100% !important;
                    height: auto !important;
                    max-height: none !important;
                    min-height: 0 !important;
                    margin: 0 auto !important;
                    padding: 0 !important;
                    overflow: visible !important;
                    opacity: 1 !important;
                    visibility: visible !important;
                    background: #fff !important;
                    border-radius: 0 !important;
                    box-shadow: none !important;
                }

                #invoice-print-root * {
                    max-height: none !important;
                    overflow: visible !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                #invoice-print-root header {
                    page-break-inside: avoid;
                }

                #invoice-print-root table {
                    width: 100% !important;
                    border-collapse: collapse;
                    page-break-inside: auto;
                }

                #invoice-print-root tr {
                    page-break-inside: avoid;
                }

                #invoice-print-root button {
                    display: none !important;
                }

                img {
                    max-width: 100%;
                }
            </style>
        </head>

        <body>
            ${invoiceContent.outerHTML}
        </body>
        </html>
    `);

            printDocument.close();

            iframe.onload = async function () {
                const images = [...printDocument.images];

                await Promise.all(images.map(img => {
                    if (img.complete) return Promise.resolve();

                    return new Promise(resolve => {
                        img.onload = resolve;
                        img.onerror = resolve;
                    });
                }));

                setTimeout(() => {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                }, 700);
            };

            iframe.contentWindow.addEventListener('afterprint', () => {
                iframe.remove();
            });
        }

        // تبدیل اعداد انگلیسی به فارسی
        function toFaNum(num) {
            if (num === null || num === undefined) return '-'
            const fa = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹']
            return String(num).replace(/\d/g, d => fa[d])
        }

        // فرمت قیمت با جداکننده هزارگان
        function formatPrice(num) {
            if (num === null || num === undefined) return '۰'
            return Number(num).toLocaleString('fa-IR')
        }

        function showInvoice(el, orderId) {

            invoice.classList.remove('invisible', 'opacity-0');
            document.body.style.overflow = 'hidden';

            const normalizePrice = (value) => {

                if (value === null || value === undefined || value === '') {
                    return 0;
                }

                const numbers = {
                    '۰': '0',
                    '۱': '1',
                    '۲': '2',
                    '۳': '3',
                    '۴': '4',
                    '۵': '5',
                    '۶': '6',
                    '۷': '7',
                    '۸': '8',
                    '۹': '9'
                };

                const result = Number(
                    String(value)
                        .replace(/[۰-۹]/g, d => numbers[d])
                        .replace(/[,٬]/g, '')
                );

                return Number.isFinite(result) ? result : 0;
            };

            $.ajax({
                url: api + 'order/showItems/invoice/' + orderId,
                type: 'GET',
                dataType: 'json',

                success: function(data) {

                    console.log(data)

                    console.log('اطلاعات فاکتور:', data);

                    // مشخصات فاکتور
                    document.getElementById('previewNumber').textContent =
                        toFaNum(data.order_code ?? data.id ?? '-');

                    document.getElementById('previewDate').textContent =
                        data.date ?? '-';

                    document.getElementById('previewStatus').textContent =
                        data.state?.title ?? '-';

                    // مشخصات خریدار
                    document.getElementById('previewCustomerName').textContent =
                        [data.user?.name, data.user?.family]
                            .filter(Boolean)
                            .join(' ') || '-';

                    document.getElementById('previewCustomerPhone').textContent =
                        data.user?.phoneNumber ?? '-';

                    document.getElementById('previewCustomerCity').textContent =
                        [
                            data.address?.city?.province?.title,
                            data.address?.city?.title
                        ]
                            .filter(Boolean)
                            .join('، ') || '-';

                    document.getElementById('previewPostalCode').textContent =
                        data.address?.postalCode ?? '-';

                    document.getElementById('previewAddress').textContent =
                        data.address?.address ?? '-';

                    // جدول محصولات
                    const tbody = document.getElementById('previewProducts');

                    tbody.innerHTML = '';

                    const carts = Array.isArray(data.carts) ? data.carts : [];

                    if (carts.length) {

                        carts.forEach((item, i) => {
                            console.log(item)
                            let type = 'محصول';

                            if (item.pack) {

                                type = item.pack.title
                                    ?? item.pack.name
                                    ?? 'پکیج';

                            } else if (
                                Array.isArray(item.snapshot_options) &&
                                item.snapshot_options.length
                            ) {

                                type = item.snapshot_options.map(option => {
                                    return `${option.feature_name}: ${option.value_name}`;
                                }).join('، ');

                            }
                            // else if (item.featureValue) {
                            //
                            //     type = item.featureValue.name ?? 'محصول';
                            // }

                            const quantity = normalizePrice(item.quantity);

                            // const unitPrice = normalizePrice(item.unit_price);
                            const unitPrice = item.product.secondary_price ? normalizePrice(item.product.secondary_price) : normalizePrice(item.product.primary_price)

                            const lineTotal = normalizePrice(
                                item.line_total ?? (unitPrice * quantity)
                            );

                            const tr = document.createElement('tr');

                            tr.className = 'border-b border-gray-100';

                            const values = [
                                [toFaNum(i + 1), 'p-3 text-center'],
                                [
                                    item.snapshot_title ?? item.product?.title ?? '-',
                                    'p-3'
                                ],
                                [type, 'p-3'],
                                [toFaNum(quantity), 'p-3 text-center'],
                                [formatPrice(unitPrice), 'p-3 text-left'],
                                [formatPrice(lineTotal), 'p-3 text-left']
                            ];

                            values.forEach(([value, className]) => {

                                const td = document.createElement('td');

                                td.className = className;
                                td.textContent = value;

                                tr.appendChild(td);
                            });

                            tbody.appendChild(tr);
                        });

                    } else {

                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" class="p-3 text-center text-gray-400">
                                    محصولی یافت نشد
                                </td>
                            </tr>
                        `;
                    }

                    // محاسبات مالی
                    const orderTotal = normalizePrice(data.orderTotal);

                    const productDiscount = normalizePrice(data.totalDiscount);

                    const productsFinalTotal = normalizePrice(data.productsFinalTotal);

                    const shipping = normalizePrice(data.shippingCost);

                    const payableTotal = productsFinalTotal + shipping;

                    // نمایش مبالغ
                    document.getElementById('previewSubtotal').textContent =
                        formatPrice(orderTotal) + ' تومان';

                    document.getElementById('previewDiscount').textContent =
                        formatPrice(productDiscount) + ' تومان';

                    document.getElementById('previewShipping').textContent =
                        formatPrice(shipping) + ' تومان';

                    document.getElementById('previewTotal').textContent =
                        formatPrice(payableTotal) + ' تومان';

                    // توضیحات
                    const desc = (data.description ?? '').trim();

                    const descSection =
                        document.getElementById('descriptionSection');

                    if (desc) {

                        descSection.classList.remove('hidden');

                        document.getElementById('previewDescription').textContent =
                            desc;

                    } else {

                        descSection.classList.add('hidden');

                        document.getElementById('previewDescription').textContent = '';
                    }
                },

                error: function(xhr) {

                    console.log('خطای دریافت فاکتور:', xhr);

                    showMessage('open');

                    closeInvoice();
                }
            });
        }

        function closeInvoice() {
            invoice.classList.add('invisible', 'opacity-0')
            document.body.style.overflow = ''
        }

        invoice.addEventListener('click', (e) => {
            if (!e.target.closest('.invoice-panel')) {
                closeInvoice()
            }
        })

        function showItems(button, orderId) {
            if (button) {
                button.disabled = true;
                button.classList.add('opacity-50', 'cursor-wait');
            }

            $.ajax({
                url: "{{ url('api/order/showItems') }}/" + encodeURIComponent(orderId),
                type: 'GET',
                dataType: 'json',
                success: function (order) {
                    itemList.innerHTML = '';
                    tableName.textContent = order.user ?
                        `${order.user.name || ''} ${order.user.family || ''}`.trim() :
                        'جزئیات سفارش';
                    orderCode.textContent = `#${order.order_code || ''}`;

                    if (order.state) {
                        orderStatus.textContent = order.state.title || '';
                        orderStatus.style.color = order.state.color || '#64748b';
                        orderStatus.style.backgroundColor = `${order.state.color || '#64748b'}18`;
                        orderStatus.style.border = `1px solid ${order.state.color || '#64748b'}`;
                        orderStatus.className =
                            'text-[10px] font-bold px-2 py-1 rounded-full whitespace-nowrap';
                    }

                    const carts = Array.isArray(order.carts) ? order.carts : [];
                    if (!carts.length) {
                        itemList.innerHTML =
                            '<p class="text-center text-sm text-gray-500 py-8">برای این سفارش آیتمی ثبت نشده است.</p>';
                    }

                    let calculatedTotal = 0;
                    carts.forEach((cart) => {
                        const isPack = Boolean(cart.pack_id && cart.pack);
                        const product = cart.product || null;
                        const pack = cart.pack || null;
                        const title = cart.snapshot_title || (isPack ? (pack.title || pack.name) :
                            product?.title) || 'محصول';
                        const quantity = Number(cart.quantity || 0);
                        const unitPrice = Number(cart.unit_price ?? (isPack ?
                            (pack?.secondary_price || pack?.primary_price) :
                            (cart.feature_value?.special_price ?? cart.feature_value
                                ?.original_price ?? product?.secondary_price ?? product
                                ?.primary_price)) ?? 0);
                        const lineTotal = Number(cart.line_total ?? (unitPrice * quantity));
                        calculatedTotal += lineTotal;

                        let options = cart.snapshot_options;
                        if (typeof options === 'string') {
                            try {
                                options = JSON.parse(options);
                            } catch (error) {
                                options = [];
                            }
                        }
                        if (!Array.isArray(options) || !options.length) {
                            options = cart.selected_features;
                            if (typeof options === 'string') {
                                try {
                                    options = JSON.parse(options);
                                } catch (error) {
                                    options = [];
                                }
                            }
                        }
                        if (!Array.isArray(options)) options = [];

                        const optionText = options.map((option) => {
                            if (typeof option === 'string') return option;
                            const featureName = option.feature_name || option.name || option
                                .feature || '';
                            const valueName = option.value_name || option.value || option
                                .title || '';
                            return [featureName, valueName].filter(Boolean).join(' : ');
                        }).filter(Boolean);

                        // const mediaPath = product?.media?.[0]?.media_path || product?.mainImg || null;
                        // const mainMedia = product?.media?.find((m) => Number(m.is_main) === 1) || product?.media?.[0];
                        const mainMedia = (product?.media || []).find((m) => Number(m.is_main) === 1)
                            || product?.media?.[0]
                            || null;

                        const mediaPath = mainMedia?.media_path || null;
                        const imagePath = isPack ? (pack?.image || null) : mediaPath;
                        const imageUrl = imagePath ?
                            `{{ asset('storage/') }}/${String(imagePath).replace(/^\/+/, '')}` :
                            "{{ asset('img/defaultPicture.jpg') }}";

                        const optionHtml = optionText.length ?
                            `<div class="flex flex-wrap gap-1.5 mt-2">${optionText.map((text) => `<span class="text-[11px] px-2 py-1 rounded-lg bg-indigo-50 text-indigo-700">${escapeHtml(text)}</span>`).join('')}</div>` :
                            '';

                        const card = document.createElement('article');
                        card.className =
                            'w-full rounded-xl border border-gray-100 bg-white p-3 shadow-sm';
                        card.innerHTML = `
                            <div class="flex gap-3 items-start">
                                <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(title)}" class="w-20 h-20 rounded-lg object-cover bg-gray-50 shrink-0" onerror="this.onerror=null; this.src='{{ asset('img/defaultPicture.jpg') }}';">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <span class="text-[10px] text-gray-400">${isPack ? 'پکیج' : 'محصول'}</span>
                                            <h3 class="text-sm font-bold text-gray-800 leading-6">${escapeHtml(title)}</h3>
                                        </div>
                                        <span class="text-[11px] text-gray-500 whitespace-nowrap">${numberFormat.format(quantity)} عدد</span>
                                    </div>
                                    ${optionHtml}
                                    <div class="flex flex-wrap justify-between gap-2 mt-3 pt-2 border-t border-dashed border-gray-200 text-xs">
                                        <span class="text-gray-500">قیمت واحد: <b class="text-gray-700">${money(unitPrice)}</b></span>
                                        <span class="font-bold text-(--primary-text-color)">جمع: ${money(lineTotal)}</span>
                                    </div>
                                </div>
                            </div>`;
                        itemList.appendChild(card);
                    });

                    const totalBox = document.createElement('div');
                    totalBox.className =
                        'sticky bottom-0 flex items-center justify-between rounded-xl bg-gray-50 border border-gray-200 px-4 py-3 text-sm';
                    totalBox.innerHTML =
                        `<span class="text-gray-600">جمع اقلام سفارش</span><strong class="text-(--primary-text-color)">${money(calculatedTotal)}</strong>`;
                    itemList.appendChild(totalBox);

                    if (order.description) {
                        const description = document.createElement('div');
                        description.className = 'rounded-lg bg-amber-50 text-amber-800 p-3 text-xs leading-6';
                        description.textContent = `توضیحات سفارش: ${order.description}`;
                        itemList.appendChild(description);
                    }

                    orderBlock.classList.remove('invisible', 'opacity-0');
                },
                error: function () {
                    showMessage('open');
                    const notice = document.createElement('div');
                    notice.className = 'text-sm font-bold text-red-500 text-center py-3';
                    notice.textContent = 'دریافت جزئیات سفارش با خطا مواجه شد.';
                    message.children[0].appendChild(notice);
                    setTimeout(() => {
                        showMessage('close');
                        notice.remove();
                    }, 2500);
                },
                complete: function () {
                    if (button) {
                        button.disabled = false;
                        button.classList.remove('opacity-50', 'cursor-wait');
                    }
                }
            });
        }

        function hideItems() {
            orderBlock.classList.add('invisible')
            orderBlock.classList.add('opacity-0')
            // orderStatus.innerText = ''
            // orderCode.innerText = ''
            // tableName.innerText = ''
            // address.innerText = ''
        }

        function showMessage(state) {
            if (state == 'open') {
                message.classList.remove('top-0')
                message.classList.remove('opacity-0')
                message.classList.remove('invisible')
                message.classList.add('top-1/10')
            }
            if (state == 'close') {
                message.classList.remove('top-1/10')
                message.classList.add('top-0')
                message.classList.add('opacity-0')
                message.classList.add('invisible')
            }
        }

     
        function showReceipt(el, img) {
            let path = "{{ asset('storage/') }}/" + img
            receiptBlock.classList.remove('invisible', 'opacity-0')
            receiptBlock.querySelector('img').src = path
        }

        function closeReceipt() {
            receiptBlock.classList.add('invisible', 'opacity-0')
        }
    </script>


@endsection
