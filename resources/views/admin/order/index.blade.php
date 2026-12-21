@extends('admin.app.dashboard')
@section('title', 'شهر پشم | لیست سفارشات')
@section('content')

    <style>
        /* ===== پالت رنگی Ecommerce ===== */
        :root {
            --ecommerce-primary: #4C6B62;
            --ecommerce-primary-dark: #3B554D;
            --ecommerce-sage: #95ADA2;
            --ecommerce-primary-soft: #EDF3EF;
            --ecommerce-primary-muted: #DCE8DF;

            --ecommerce-accent: #EA9CA1;
            --ecommerce-accent-soft: #F5E8E6;
            --ecommerce-danger: #C65D6D;
            --ecommerce-danger-soft: #FBEAEC;
            --ecommerce-danger-hover: #F6DADD;

            --ecommerce-bg: #f8f9fb;
            --ecommerce-surface: #FFFFFF;
            --ecommerce-border: #E9E2D9;
            --ecommerce-border-light: #F0EAE2;
            --ecommerce-border-input: #E8E3DA;
            --ecommerce-border-dashed: #D8D0C5;

            --ecommerce-text: #344B43;
            --ecommerce-text-secondary: #465F56;
            --ecommerce-text-muted: #87978F;
            --ecommerce-text-placeholder: #A6ADA6;

            --ecommerce-error: #D96F7D;
            --ecommerce-shadow-sm: 0 4px 14px rgba(76, 107, 98, .05);
            --ecommerce-shadow-md: 0 5px 22px rgba(76, 107, 98, .07);
            --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);
            --ecommerce-focus-ring: rgba(76, 107, 98, .12);

            /* سازگاری با متغیرهای قدیمی */
            --primary-color: var(--ecommerce-primary);
            --primary-text-color: var(--ecommerce-text);
            --secondary-text-color: var(--ecommerce-text-muted);
        }

        .shadow_box {
            box-shadow: 0px 0px 1px 1px #ebebeb;
        }

        .selected_shadow_box {
            box-shadow: 0px 0px 1px 1px var(--ecommerce-primary);
        }

        .through::after {
            content: '';
            position: absolute;
            height: 1px;
            width: 100%;
            background-color: var(--ecommerce-text-muted);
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

            body.printing-invoice > *:not(#invoice) {
                display: none !important;
            }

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

            body.printing-receipt > *:not(#receiptBlock) {
                display: none !important;
            }

            body.printing-receipt > #receiptBlock {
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

            #receiptBlock,
            #receiptBlock * {
                visibility: visible !important;
            }

            #receiptBlock > div {
                display: block !important;
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
            }

            #receiptBlock .receipt-panel {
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

            #receiptBlock .receipt-panel > div {
                height: auto !important;
                max-height: none !important;
                overflow: visible !important;
            }

            #receiptBlock [class~="print:hidden"] {
                display: none !important;
            }

            #receiptBlock img {
                width: 100% !important;
                height: auto !important;
                max-height: none !important;
                object-fit: contain !important;
            }
        }
    </style>

    @php
        $deleteStateId = 6;

        $visibleOrders = isset($orders)
            ? $orders->filter(function ($order) use ($deleteStateId) {
                return (int) ($order->state_id ?? $order->state?->id ?? 0) !== $deleteStateId;
            })
            : collect();
    @endphp

    <div class="absolute top-0 opacity-0 invisible right-1/2 translate-x-1/2 w-3/4 lg:w-1/3 bg-white rounded-lg shadow-md transition-all duration-500 z-99999999"
         id="message">
        <div class="relative">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="size-4 absolute top-1/2 -translate-y-1/2 right-3 cursor-pointer"
                 onclick="showMessage('close')" viewBox="0 0 384 512">
                <path
                        d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
            </svg>
        </div>
    </div>

    <div class="2xl:container w-full mx-auto flex flex-col gap-3 pb-5 mt-10 lg:mt-0">
        <div class="w-full flex flex-row items-center justify-between">
            <div class="flex flex-col gap-1.5">
                <h2 class="text-md font-bold" style="color: var(--ecommerce-text);">لیست سفارشات</h2>
                <span class="text-xs" style="color: var(--ecommerce-text-muted);">مدیریت و مشاهده سفارشات</span>
            </div>
            <button
                    class="flex flex-row items-center justify-center gap-2 px-3 py-1.5 rounded-md border border-[#E9E2D9] bg-white cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" style="fill: var(--ecommerce-primary);"
                     viewBox="0 0 512 512">
                    <path
                            d="M0 73.7C0 50.7 18.7 32 41.7 32H470.3c23 0 41.7 18.7 41.7 41.7c0 9.6-3.3 18.9-9.4 26.3L336 304.5V447.7c0 17.8-14.5 32.3-32.3 32.3c-7.3 0-14.4-2.5-20.1-7l-92.5-73.4c-9.6-7.6-15.1-19.1-15.1-31.3V304.5L9.4 100C3.3 92.6 0 83.3 0 73.7zM55 80L218.6 280.8c3.5 4.3 5.4 9.6 5.4 15.2v68.4l64 50.8V296c0-5.5 1.9-10.9 5.4-15.2L457 80H55z"/>
                </svg>
                <span class="text-xs font-bold" style="color: var(--ecommerce-primary);">فیلتر</span>
            </button>
        </div>

        <div class="hidden md:block bg-white rounded-xl shadow-sm border border-[#F0EAE2] overflow-x-auto">
            <table class="w-full text-sm text-right">
                <thead style="background: var(--ecommerce-bg); color: var(--ecommerce-text-secondary);">
                <tr>
                    <th class="px-4 py-3 font-medium">شماره سفارش</th>
                    <th class="px-4 py-3 font-medium">مشتری</th>
                    <th class="px-4 py-3 font-medium">تاریخ</th>
                    <th class="px-4 py-3 font-medium">مبلغ</th>
                    <th class="px-4 py-3 font-medium">وضعیت</th>
                    <th class="px-4 py-3 font-medium text-left">عملیات</th>
                </tr>
                </thead>
                <tbody class="divide-y" style="border-color: var(--ecommerce-border-light);">

                @if (isset($orders))
                  
                    @foreach ($visibleOrders as $order)
                        @php
                           
                            $itemsTotal = $order->carts->sum(function ($cart) {
                                $qty = (int) ($cart->quantity ?? 0);
                                $line = (float) ($cart->line_total ?? 0);
                                if ($line > 0) return $line;
                                $unit = (float) ($cart->unit_price ?? 0);
                                if ($unit <= 0) {
                                    $unit = (float) (
                                        $cart->pack
                                            ? ($cart->pack->third_price ?: $cart->pack->secondary_price ?: $cart->pack->primary_price)
                                            : ($cart->featureValue?->third_price
                                                ?: $cart->featureValue?->special_price
                                                ?: $cart->featureValue?->original_price
                                                ?: $cart->product?->third_price
                                                ?: $cart->product?->secondary_price
                                                ?: $cart->product?->primary_price)
                                    );
                                }
                                return $unit * $qty;
                            });

                            $isFreeShipping = (bool) ($order->is_free_shipping ?? false) || (bool) ($order->free_shipping ?? false);
                            $shipping = $isFreeShipping ? 0 : max((float) ($order->shipping_cost ?? 0), 0);
                            $grossOrderTotal = $itemsTotal + $shipping;
                            $orderDiscount = isset($order->cost)
                                ? max(0, $grossOrderTotal - (float) $order->cost)
                                : 0;
                            $orderTotal = $grossOrderTotal;
                            if ($order->discuntCode_id && (float) $order->cost > 0) {
                                $orderTotal = min($orderTotal, (float) $order->cost);
                            }
                        @endphp
                        <tr class="hover:bg-[#f8f9fb] orders" data-order-id="{{ $order->id }}">
                            <td class="px-4 py-3 font-medium whitespace-nowrap in-fa" style="color: var(--ecommerce-text);">#{{ $order->order_code }}</td>
                            <td class="px-4 py-3 whitespace-nowrap in-fa" style="color: var(--ecommerce-text-secondary);">
                                {{ $order->user->name . ' ' . $order->user->family }}</td>
                            <td class="px-4 py-3 whitespace-nowrap in-fa" style="color: var(--ecommerce-text-muted);">
                                {{ $order->time . ' | ' . $order->date }}</td>
                            <td class="px-4 py-3 whitespace-nowrap in-fa" style="color: var(--ecommerce-text);">
                                <div class="in-fa">{{ number_format($orderTotal) }} تومان</div>
                                <div class="mt-1 text-xs in-fa @if($orderDiscount == 0) hidden @endif" style="color: var(--ecommerce-primary);">تخفیف: {{ number_format($orderDiscount) }} تومان</div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                        class="px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap order-status-desktop"
                                        style="background: var(--ecommerce-primary-soft); color: {{ $order->state->color }};">{{ $order->state->title }}</span>
                            </td>
                            @can('access',['list_order'])
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button onclick="showItems(this, {{ $order->id }})"
                                                class="px-2.5 py-1.5 cursor-pointer rounded-lg text-xs font-medium transition whitespace-nowrap order-show-btn-desktop"
                                                style="background: var(--ecommerce-bg); color: var(--ecommerce-text-secondary);"
                                                title="مشاهده آیتم‌ها">
                                            📋 آیتم‌ها
                                        </button>
                                        <button onclick="showInvoice(this, {{ $order->id }})"
                                                class="px-2.5 py-1.5 cursor-pointer rounded-lg text-xs font-medium transition whitespace-nowrap"
                                                style="background: var(--ecommerce-primary-soft); color: var(--ecommerce-primary-dark); border: 1px solid var(--ecommerce-primary-muted);"
                                                title="مشاهده فاکتور">
                                            🧾 فاکتور
                                        </button>
                                        <button onclick="showReceipt(this, '{{ $order->receipt }}')"
                                                class="px-2.5 py-1.5 cursor-pointer rounded-lg text-xs font-medium transition whitespace-nowrap"
                                                style="background: var(--ecommerce-bg); color: var(--ecommerce-text-secondary);"
                                                title="مشاهده رسید">
                                            🧾 رسید
                                        </button>

                                        <div class="relative">
                                            <select onchange='changeOrderState("{{ $order->id }}", this, "{{ $order->user->phoneNumber }}")'
                                                    data-previous="{{ $order->state->id }}"
                                                    class="appearance-none pr-8 pl-3 py-1.5 cursor-pointer rounded-lg text-xs font-medium border outline-none transition whitespace-nowrap order-state-select"
                                                    style="border-color: var(--ecommerce-border-input); background: white; color: var(--ecommerce-text-secondary);"
                                                    title="تغییر وضعیت سفارش">
                                                @foreach ($states as $state)
                                                    @if ((int) $state->id !== 6)
                                                        <option value="{{ $state->id }}"
                                                                @if ($state->id == $order->state->id) selected @endif>
                                                            {{ $state->admin_title }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="size-3.5 absolute left-2 top-1/2 -translate-y-1/2 pointer-events-none"
                                                 style="color: var(--ecommerce-text-muted);"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>

                                        @can('access',['delete_order'])
                                            <button onclick='deleteOrder(this, "{{ $order->id }}")'
                                                    data-delete-state="6"
                                                    class="px-2.5 py-1.5 cursor-pointer rounded-lg text-xs font-medium transition whitespace-nowrap"
                                                    style="background: var(--ecommerce-danger-soft); color: var(--ecommerce-danger);"
                                                    title="حذف سفارش">
                                                🗑️ حذف
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            @endcan
                        </tr>
                    @endforeach
                @endif

                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-4" id="parentOrdersBlock">
            @if (isset($orders))
                @php $i = 0; @endphp
                @foreach ($visibleOrders as $order)
                    @php
                        $i++;
                        $itemsTotal = $order->carts->sum(function ($cart) {
                                $qty = (int) ($cart->quantity ?? 0);
                                $line = (float) ($cart->line_total ?? 0);
                                if ($line > 0) return $line;
                                $unit = (float) ($cart->unit_price ?? 0);
                                if ($unit <= 0) {
                                    $unit = (float) (
                                        $cart->pack
                                            ? ($cart->pack->third_price ?: $cart->pack->secondary_price ?: $cart->pack->primary_price)
                                            : ($cart->featureValue?->third_price
                                                ?: $cart->featureValue?->special_price
                                                ?: $cart->featureValue?->original_price
                                                ?: $cart->product?->third_price
                                                ?: $cart->product?->secondary_price
                                                ?: $cart->product?->primary_price)
                                    );
                                }
                                return $unit * $qty;
                            });
                            $isFreeShipping = (bool) ($order->is_free_shipping ?? false) || (bool) ($order->free_shipping ?? false);
                            $shipping = $isFreeShipping ? 0 : max((float) ($order->shipping_cost ?? 0), 0);
                            $grossOrderTotal = $itemsTotal + $shipping;
                            $orderDiscount = isset($order->cost)
                                ? max(0, $grossOrderTotal - (float) $order->cost)
                                : 0;
                            $orderTotal = $grossOrderTotal;
                            if ($order->discuntCode_id && (float) $order->cost > 0) {
                                $orderTotal = min($orderTotal, (float) $order->cost);
                            }
                    @endphp

                    <div class="bg-white rounded-xl p-4 shadow-sm border space-y-3 orders"
                         style="border-color: var(--ecommerce-border-light);"
                         data-order-id="{{ $order->id }}">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm mt-1" style="color: var(--ecommerce-text-muted);">{{ $i }}</p>
                            </div>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold in-fa" style="color: var(--ecommerce-text);">#{{ $order->order_code }}</p>
                                <p class="text-sm mt-1" style="color: var(--ecommerce-text-muted);">{{ $order->user->name . ' ' . $order->user->family }}
                                </p>
                            </div>
                            <span
                                    class="px-2.5 py-1 rounded-full text-xs font-medium order-status"
                                    style="background: var(--ecommerce-primary-soft); color: {{ $order->state->color }};">{{ $order->state->admin_title }}</span>
                        </div>
                        <div class="flex justify-between text-sm" style="color: var(--ecommerce-text-secondary);">
                            <span class="in-fa">{{ $order->time . ' | ' . $order->date }}</span>
                            <span class="font-medium in-fa text-left" style="color: var(--ecommerce-text);">
                                <span class="block in-fa">{{ number_format($orderTotal) }} تومان</span>
                                <span class="mt-1 text-xs in-fa @if($orderDiscount == 0) hidden @else block @endif" style="color: var(--ecommerce-primary);">تخفیف: {{ number_format($orderDiscount) }} تومان</span>
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <button onclick="showItems(this, {{ $order->id }})"
                                    class="flex items-center justify-center gap-1 py-2 rounded-lg text-xs font-medium transition order-show-btn"
                                    style="background: var(--ecommerce-bg); color: var(--ecommerce-text-secondary);">
                                📋 آیتم‌ها
                            </button>
                            <button onclick="showInvoice(this, {{ $order->id }})"
                                    class="flex items-center justify-center gap-1 py-2 rounded-lg text-xs font-medium transition order-show-btn"
                                    style="background: var(--ecommerce-bg); color: var(--ecommerce-text-secondary);">
                                🧾 فاکتور
                            </button>
                            <button onclick="showReceipt(this, '{{ $order->receipt }}')"
                                    class="flex items-center justify-center gap-1 py-2 rounded-lg text-xs font-medium transition"
                                    style="background: var(--ecommerce-bg); color: var(--ecommerce-text-secondary);">
                                🧾 رسید
                            </button>

                            <div class="relative col-span-2">
                                <select onchange='changeOrderState("{{ $order->id }}", this, "{{ $order->user->phoneNumber }}")'
                                        data-previous="{{ $order->state->id }}"
                                        class="appearance-none w-full pr-8 pl-3 py-2 rounded-lg text-xs font-medium transition border cursor-pointer outline-none order-state-select"
                                        style="background: var(--ecommerce-primary-soft); color: var(--ecommerce-primary-dark); border-color: var(--ecommerce-primary-muted);">
                                    @foreach ($states as $state)
                                        @if ((int) $state->id !== 6)
                                            <option value="{{ $state->id }}"
                                                    @if ($state->id == $order->state->id) selected @endif>
                                                {{ $state->admin_title }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="size-3.5 absolute left-2 top-1/2 -translate-y-1/2 pointer-events-none"
                                     style="color: var(--ecommerce-primary);"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>

                            <button onclick='deleteOrder(this, "{{ $order->id }}")'
                                    data-delete-state="6"
                                    class="flex items-center justify-center gap-1 py-2 rounded-lg text-xs font-medium transition col-span-2"
                                    style="background: var(--ecommerce-danger-soft); color: var(--ecommerce-danger);">
                                🗑️ حذف
                            </button>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- مودال آیتم‌ها --}}
    <div id="orderBlock"
         class="fixed w-full h-dvh top-0 right-0 z-999999 transition-all duration-300 invisible opacity-0"
         style="background: rgba(52, 75, 67, 0.55);">
        <div class="w-full h-full flex justify-center items-center lg:w-[calc(100%-265px)] lg:float-end">
            <div class="w-11/12 lg:w-3/4 max-h-[90dvh] overflow-hidden p-3 lg:p-5 rounded-xl bg-white relative pt-5">
                <div class="w-full flex flex-row items-center gap-2">
                    <button type="button" onclick="hideItems()"
                            class="shrink-0 size-8 rounded-lg transition"
                            style="background: var(--ecommerce-bg); color: var(--ecommerce-text-secondary);"
                            aria-label="بستن">✕
                    </button>
                    <h2 class="w-1/3 text-sm font-bold in-fa" style="color: var(--ecommerce-text);" id="tableName"></h2>
                    <div class="w-1/3 flex flex-row justify-center">
                        <span id="orderStatus"></span>
                    </div>
                    <h3 class="w-1/3 text-sm font-bold in-fa text-end" style="color: var(--ecommerce-text);" id="orderCode"></h3>
                </div>
                <div class="mt-2 hidden">
                    <h4 class="text-xs mb-2" style="color: var(--ecommerce-text);">آدرس :</h4>
                    <p class="text-xs text-center my-2 in-fa" style="color: var(--ecommerce-text-muted);" id="address"></p>
                </div>
                <div class="w-full flex flex-col gap-3 max-h-[65dvh] overflow-y-auto p-1 lg:p-3 mt-3 border-t"
                     style="scrollbar-width: thin; border-color: var(--ecommerce-border-light);" id="itemList"></div>
            </div>
        </div>
    </div>

    {{-- مودال رسید --}}
    <div id="receiptBlock"
         class="fixed w-full h-dvh top-0 right-0 z-9 invisible opacity-0 transition-all duration-300"
         style="background: rgba(52, 75, 67, 0.55);">
        <div class="w-full lg:w-[calc(100%-265px)] float-end flex justify-center items-center h-full">
            <div class="w-11/12 lg:w-1/2 p-5 flex flex-col justify-center items-center rounded-lg bg-white relative receipt-panel">
                <span class="absolute top-3 right-6 cursor-pointer print:hidden" onclick="closeReceipt()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4" style="fill: var(--ecommerce-text-muted);" viewBox="0 0 384 512">
                        <path
                                d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                    </svg>
                </span>
                <img src="" class="w-full h-100 mt-6" alt="">
                <div class="mt-4 w-full flex justify-center print:hidden">
                    <button onclick="printReceipt()"
                            class="rounded-lg px-7 py-3 text-sm font-bold text-white transition"
                            style="background: var(--ecommerce-primary);">
                        چاپ رسید
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- مودال فاکتور --}}
    <div id="invoice"
         class="fixed inset-0 z-[999] invisible opacity-0 transition-all duration-300 overflow-y-auto"
         style="background: rgba(52, 75, 67, 0.55);">

        <div class="min-h-full w-full flex justify-center items-start lg:items-center lg:pr-[265px] p-2 sm:p-4">
            <div class="w-full max-w-5xl rounded-xl sm:rounded-2xl bg-white relative invoice-panel">

                <span onclick="closeInvoice()"
                      class="absolute top-3 left-3 sm:top-5 sm:left-5 z-10 cursor-pointer print:hidden w-8 h-8 rounded-full flex items-center justify-center"
                      style="background: var(--ecommerce-bg);">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4" style="fill: var(--ecommerce-text-muted);"
                         viewBox="0 0 384 512">
                        <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                    </svg>
                </span>

                <div class="p-3 sm:p-6 lg:p-8">
                    <div class="rounded-xl sm:rounded-2xl border p-3 sm:p-6 lg:p-8" style="border-color: var(--ecommerce-border-light);">

                        <!-- HEADER -->
                        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between pb-5 sm:pb-6"
                                style="border-bottom: 2px solid var(--ecommerce-border-soft);">

                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 shrink-0">
                                    <img src="{{ isset($setting['logo']) ? asset('storage/' . $setting['logo']) : asset('storage/default.png')}}"
                                         alt=""
                                         class="w-full h-full object-contain">
                                </div>

                                <div>
                                    <div class="text-lg sm:text-xl font-bold" style="color: var(--ecommerce-text);">
                                        شهرپشم
                                    </div>
                                    <div class="mt-1 sm:mt-2 text-[11px] sm:text-xs" style="color: var(--ecommerce-text-muted);">
                                        فروشگاه لوازم پشمی
                                    </div>
                                </div>
                            </div>

                            <div class="text-right sm:text-left">
                                <h2 class="mb-1 sm:mb-2 text-lg sm:text-xl font-bold" style="color: var(--ecommerce-text);">
                                    فاکتور فروش
                                </h2>
                                <span class="text-[11px] sm:text-xs" style="color: var(--ecommerce-text-muted);">
                                    نسخه فروشنده
                                </span>
                            </div>
                        </header>

                        <!-- INVOICE INFO -->
                        <div class="my-4 sm:my-6 grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3">
                            <div class="rounded-lg p-2 sm:p-3" style="background: var(--ecommerce-primary-soft);">
                                <span class="mb-1 sm:mb-2 block text-[10px] sm:text-xs" style="color: var(--ecommerce-text-muted);">
                                    شماره فاکتور
                                </span>
                                <strong id="previewNumber" class="text-xs sm:text-sm in-fa" style="color: var(--ecommerce-text);">
                                    1001258
                                </strong>
                            </div>

                            <div class="rounded-lg p-2 sm:p-3" style="background: var(--ecommerce-primary-soft);">
                                <span class="mb-1 sm:mb-2 block text-[10px] sm:text-xs" style="color: var(--ecommerce-text-muted);">
                                    تاریخ صدور
                                </span>
                                <strong id="previewDate" class="text-xs sm:text-sm in-fa" style="color: var(--ecommerce-text);">
                                    ۱۴۰۵/۰۹/۱۰
                                </strong>
                            </div>

                            <div class="col-span-2 sm:col-span-1 rounded-lg p-2 sm:p-3" style="background: var(--ecommerce-primary-soft);">
                                <span class="mb-1 sm:mb-2 block text-[10px] sm:text-xs" style="color: var(--ecommerce-text-muted);">
                                    وضعیت سفارش
                                </span>
                                <strong id="previewStatus" class="text-xs sm:text-sm" style="color: var(--ecommerce-text);">
                                    در انتظار بررسی
                                </strong>
                            </div>
                        </div>

                        <!-- CUSTOMER -->
                        <section class="mb-5 sm:mb-7">
                            <div class="mb-3 sm:mb-4 flex items-center gap-2">
                                <div class="h-5 w-1 rounded-full" style="background: var(--ecommerce-sage);"></div>
                                <h3 class="text-sm sm:text-base font-bold" style="color: var(--ecommerce-text);">
                                    مشخصات خریدار
                                </h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl border p-3 sm:p-4"
                                 style="border-color: var(--ecommerce-border-light);">

                                <div class="text-xs sm:text-sm">
                                    <span class="text-[11px] sm:text-xs" style="color: var(--ecommerce-text-muted);">نام خریدار:</span>
                                    <strong id="previewCustomerName" class="mr-1" style="color: var(--ecommerce-text);">-</strong>
                                </div>

                                <div class="text-xs sm:text-sm">
                                    <span class="text-[11px] sm:text-xs" style="color: var(--ecommerce-text-muted);">شماره تماس:</span>
                                    <strong id="previewCustomerPhone" class="mr-1 in-fa" style="color: var(--ecommerce-text);">-</strong>
                                </div>

                                <div class="text-xs sm:text-sm">
                                    <span class="text-[11px] sm:text-xs" style="color: var(--ecommerce-text-muted);">استان و شهر:</span>
                                    <strong id="previewCustomerCity" class="mr-1" style="color: var(--ecommerce-text);">-</strong>
                                </div>

                                <div class="text-xs sm:text-sm">
                                    <span class="text-[11px] sm:text-xs" style="color: var(--ecommerce-text-muted);">کد پستی:</span>
                                    <strong id="previewPostalCode" class="mr-1 in-fa" style="color: var(--ecommerce-text);">-</strong>
                                </div>

                                <div class="text-xs sm:text-sm sm:col-span-2 leading-7">
                                    <span class="text-[11px] sm:text-xs" style="color: var(--ecommerce-text-muted);">آدرس:</span>
                                    <strong id="previewAddress" class="mr-1 font-medium in-fa break-words" style="color: var(--ecommerce-text);">-</strong>
                                </div>
                            </div>
                        </section>

                        <!-- PRODUCTS TABLE -->
                        <section class="mb-5 sm:mb-7">
                            <div class="mb-3 sm:mb-4 flex items-center gap-2">
                                <div class="h-5 w-1 rounded-full" style="background: var(--ecommerce-sage);"></div>
                                <h3 class="text-sm sm:text-base font-bold" style="color: var(--ecommerce-text);">
                                    جزئیات سفارش
                                </h3>
                            </div>

                            <div class="overflow-x-auto rounded-lg border" style="border-color: var(--ecommerce-border-light);">
                                <table class="w-full min-w-[550px] border-collapse text-right text-xs">
                                    <thead>
                                    <tr style="background: var(--ecommerce-primary); color: white;">
                                        <th class="rounded-r-lg p-3 text-center">ردیف</th>
                                        <th class="p-3">نام محصول</th>
                                        <th class="p-3">نوع</th>
                                        <th class="p-3 text-center">تعداد</th>
                                        <th class="p-3 text-left">قیمت واحد</th>
                                        <th class="rounded-l-lg p-3 text-left">مبلغ کل</th>
                                    </tr>
                                    </thead>
                                    <tbody id="previewProducts">
                                    <tr class="border-b" style="border-color: var(--ecommerce-border-light);">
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
                            <div class="w-full space-y-3 rounded-xl p-3 sm:p-4 sm:max-w-[320px]"
                                 style="background: var(--ecommerce-primary-soft);">
                                <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                    <span style="color: var(--ecommerce-text-muted);">جمع کل محصولات</span>
                                    <strong id="previewSubtotal" class="in-fa" style="color: var(--ecommerce-text);">۰ تومان</strong>
                                </div>

                                <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                    <span style="color: var(--ecommerce-text-muted);">تخفیف</span>
                                    <strong id="previewDiscount" class="in-fa" style="color: var(--ecommerce-danger);">۰ تومان</strong>
                                </div>

                                <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                    <span style="color: var(--ecommerce-text-muted);">هزینه ارسال</span>
                                    <strong id="previewShipping" class="in-fa" style="color: var(--ecommerce-text);">۰ تومان</strong>
                                </div>

                                <div class="border-t pt-3" style="border-color: var(--ecommerce-border);">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm sm:text-base font-bold" style="color: var(--ecommerce-text);">
                                            مبلغ قابل پرداخت
                                        </span>
                                        <strong id="previewTotal" class="text-base sm:text-lg font-bold in-fa" style="color: var(--ecommerce-text);">
                                            ۰ تومان
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- DESCRIPTION -->
                        <section id="descriptionSection" class="mb-5 sm:mb-7 hidden">
                            <h3 class="mb-2 text-sm sm:text-base font-bold" style="color: var(--ecommerce-text);">
                                توضیحات
                            </h3>
                            <p id="previewDescription"
                               class="whitespace-pre-line text-xs sm:text-sm leading-7" style="color: var(--ecommerce-text-secondary);"></p>
                        </section>

                        <!-- FOOTER -->
                        <footer class="mt-6 sm:mt-10 border-t pt-4 sm:pt-5 text-center" style="border-color: var(--ecommerce-border-light);">
                            <p class="text-xs sm:text-sm font-bold" style="color: var(--ecommerce-text);">
                                از خرید شما سپاسگزاریم
                            </p>
                            <p class="mt-2 text-[10px] sm:text-xs" style="color: var(--ecommerce-text-muted);">
                                شهرپشم | فروشگاه لوازم پشمی
                            </p>
                        </footer>
                    </div>

                    <!-- PRINT BUTTON -->
                    <div class="mt-3 sm:mt-5 flex justify-center sm:justify-end print:hidden">
                        <button onclick="printInvoice()"
                                class="w-full sm:w-auto rounded-lg px-7 py-3 text-sm font-bold text-white transition"
                                style="background: var(--ecommerce-primary);">
                            چاپ فاکتور
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const orderBlock = document.getElementById('orderBlock');
        const itemList = document.getElementById('itemList');
        const tableName = document.getElementById('tableName');
        const orderCode = document.getElementById('orderCode');
        const orderStatus = document.getElementById('orderStatus');
        const address = document.getElementById('address');
        const message = document.getElementById('message');
        const receiptBlock = document.getElementById('receiptBlock');
        const invoice = document.getElementById('invoice')

        function printInvoice() {
            const invoice = document.getElementById('invoice');
            if (!invoice) return;
            const originalParent = invoice.parentNode;
            const originalNextSibling = invoice.nextSibling;
            const originalClass = invoice.className;
            const originalStyle = invoice.getAttribute('style');
            const bodyWasPrinting = document.body.classList.contains('printing-invoice');
            let restored = false;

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

            document.body.appendChild(invoice);
            invoice.classList.remove('invisible', 'opacity-0');
            document.body.classList.add('printing-invoice');
            window.addEventListener('afterprint', restoreInvoice);
            try {
                window.print();
            } catch (error) {
                restoreInvoice();
                console.error('Print error:', error);
            }
        }

        function printReceipt() {
            const receipt = document.getElementById('receiptBlock');
            if (!receipt) return;
            const originalParent = receipt.parentNode;
            const originalNextSibling = receipt.nextSibling;
            const originalClass = receipt.className;
            const originalStyle = receipt.getAttribute('style');
            const bodyWasPrinting = document.body.classList.contains('printing-receipt');
            let restored = false;

            function restoreReceipt() {
                if (restored) return;
                restored = true;
                if (originalNextSibling && originalNextSibling.parentNode === originalParent) {
                    originalParent.insertBefore(receipt, originalNextSibling);
                } else {
                    originalParent.appendChild(receipt);
                }
                receipt.className = originalClass;
                if (originalStyle === null) {
                    receipt.removeAttribute('style');
                } else {
                    receipt.setAttribute('style', originalStyle);
                }
                if (!bodyWasPrinting) {
                    document.body.classList.remove('printing-receipt');
                }
                window.removeEventListener('afterprint', restoreReceipt);
            }

            document.body.appendChild(receipt);
            receipt.classList.remove('invisible', 'opacity-0');
            document.body.classList.add('printing-receipt');
            window.addEventListener('afterprint', restoreReceipt);
            try {
                window.print();
            } catch (error) {
                restoreReceipt();
                console.error('Print error:', error);
            }
        }

        function firstPositive(list) {
            for (var i = 0; i < list.length; i++) {
                var value = toNumber(list[i]);
                if (value > 0) {
                    return value;
                }
            }
            return 0;
        }

        function getUnitPrice(item) {
            var pack = item.pack;
            var feature = item.feature_value;
            var product = item.product || {};
            if (pack) {
                return firstPositive([
                    pack.third_price,
                    pack.secondary_price,
                    pack.primary_price
                ]);
            }
            if (feature) {
                return firstPositive([
                    feature.third_price,
                    feature.special_price,
                    feature.original_price,
                    product.third_price,
                    product.secondary_price,
                    product.primary_price
                ]);
            }
            return firstPositive([
                product.third_price,
                product.secondary_price,
                product.primary_price
            ]);
        }

        function getOriginalPrice(item, unitPrice) {
            var pack = item.pack;
            var feature = item.feature_value;
            var product = item.product || {};
            var original = 0;
            if (pack) {
                original = toNumber(pack.primary_price);
            } else if (feature) {
                original = firstPositive([feature.original_price, product.primary_price]);
            } else {
                original = toNumber(product.primary_price);
            }
            if (original < unitPrice) {
                original = unitPrice;
            }
            return original;
        }

        function toFaNum(num) {
            if (num === null || num === undefined) return '-';
            var fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
            return String(num).replace(/\d/g, function (d) {
                return fa[d];
            });
        }

        function formatPrice(num) {
            if (num === null || num === undefined) return '۰';
            return Number(num).toLocaleString('fa-IR');
        }

        function toNumber(value) {
            if (value === null || value === undefined || value === '') return 0;
            var text = String(value);
            text = text.replace(/[۰-۹]/g, function (d) {
                return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d);
            });
            text = text.replace(/[,٬]/g, '');
            var result = Number(text);
            if (isNaN(result)) return 0;
            return result;
        }

        function setInvoiceText(id, text) {
            document.getElementById(id).textContent = text;
        }

        function fillInvoiceInfo(data) {
            var user = data.user || {};
            var address = data.address || {};
            var city = address.city || {};
            var province = city.province || {};
            var state = data.state || {};
            setInvoiceText('previewNumber', toFaNum(data.order_code || data.id || '-'));
            setInvoiceText('previewDate', data.date || '-');
            setInvoiceText('previewStatus', state.title || '-');
            var fullName = [user.name, user.family].filter(Boolean).join(' ');
            setInvoiceText('previewCustomerName', fullName || '-');
            setInvoiceText('previewCustomerPhone', user.phoneNumber || '-');
            var place = [province.title, city.title].filter(Boolean).join('، ');
            setInvoiceText('previewCustomerCity', place || '-');
            setInvoiceText('previewPostalCode', address.postalCode || '-');
            setInvoiceText('previewAddress', address.address || '-');
        }

        function getItemType(item) {
            if (item.pack) {
                return item.pack.title || item.pack.name || 'پکیج';
            }
            if (Array.isArray(item.snapshot_options) && item.snapshot_options.length > 0) {
                var parts = [];
                for (var i = 0; i < item.snapshot_options.length; i++) {
                    var option = item.snapshot_options[i];
                    parts.push(option.feature_name + ': ' + option.value_name);
                }
                return parts.join('، ');
            }
            if (item.feature_value) {
                return item.feature_value.name || 'محصول';
            }
            return 'محصول';
        }

        function fillInvoiceProducts(carts) {
            var tbody = document.getElementById('previewProducts');
            tbody.innerHTML = '';
            var totals = { original: 0, final: 0 };

            if (carts.length === 0) {
                tbody.innerHTML =
                    '<tr><td colspan="6" class="p-3 text-center" style="color: var(--ecommerce-text-muted);">محصولی یافت نشد</td></tr>';
                return totals;
            }

            for (var i = 0; i < carts.length; i++) {
                var item = carts[i];
                var title = item.snapshot_title || '-';
                if (title === '-' && item.product) {
                    title = item.product.title || '-';
                }
                var quantity = toNumber(item.quantity);
                var unitPrice = getUnitPrice(item);
                var originalPrice = getOriginalPrice(item, unitPrice);
                var lineTotal = quantity * unitPrice;
                totals.original += quantity * originalPrice;
                totals.final += lineTotal;

                var columns = [
                    [toFaNum(i + 1), 'p-3 text-center'],
                    [title, 'p-3'],
                    [getItemType(item), 'p-3'],
                    [toFaNum(quantity), 'p-3 text-center'],
                    [formatPrice(unitPrice), 'p-3 text-left'],
                    [formatPrice(lineTotal), 'p-3 text-left']
                ];
                var tr = document.createElement('tr');
                tr.className = 'border-b';
                tr.style.borderColor = 'var(--ecommerce-border-light)';
                for (var j = 0; j < columns.length; j++) {
                    var td = document.createElement('td');
                    td.textContent = columns[j][0];
                    td.className = columns[j][1];
                    td.style.color = 'var(--ecommerce-text-secondary)';
                    tr.appendChild(td);
                }
                tbody.appendChild(tr);
            }
            return totals;
        }

        function fillInvoiceTotals(data, totals) {
            var productsTotal = totals.final;
            var shipping = toNumber(data.shipping_cost);
            var payable = toNumber(data.cost);
            var discount = productsTotal + shipping - payable;
            if (discount < 0) {
                discount = 0;
            }
            setInvoiceText('previewSubtotal', formatPrice(productsTotal) + ' تومان');
            setInvoiceText('previewDiscount', formatPrice(discount) + ' تومان');
            setInvoiceText('previewShipping', formatPrice(shipping) + ' تومان');
            setInvoiceText('previewTotal', formatPrice(payable) + ' تومان');
        }

        function fillInvoiceDescription(data) {
            var description = String(data.description || '').trim();
            var section = document.getElementById('descriptionSection');
            if (description !== '') {
                section.classList.remove('hidden');
                setInvoiceText('previewDescription', description);
            } else {
                section.classList.add('hidden');
                setInvoiceText('previewDescription', '');
            }
        }

        function showInvoice(el, orderId) {
            invoice.classList.remove('invisible', 'opacity-0');
            document.body.style.overflow = 'hidden';
            $.ajax({
                url: api + 'order/showItems/' + orderId,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    var carts = [];
                    if (Array.isArray(data.carts)) {
                        carts = data.carts;
                    }
                    fillInvoiceInfo(data);
                    var totals = fillInvoiceProducts(carts);
                    fillInvoiceTotals(data, totals);
                    fillInvoiceDescription(data);
                },
                error: function (xhr) {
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

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !invoice.classList.contains('invisible')) {
                closeInvoice()
            }
        })

        const numberFormat = new Intl.NumberFormat('fa-IR');
        const money = (value) => `${numberFormat.format(Number(value || 0))} تومان`;
        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        } [char]));

        // ردیف قیمت محصول متغیر (product_featured) را از داده‌ی آیتم پیدا می‌کند.
        function getVariantRow(cart) {
            const featuredList = cart.product?.product_featured || cart.product?.product_featureds || [];
            const matched = Array.isArray(featuredList)
                ? featuredList.find((row) => Number(row.id) === Number(cart.product_featured_id))
                : null;
            const rows = [
                cart.product_featured,
                cart.productFeatured,
                cart.featured,
                matched,
                cart.feature_value
            ].filter(Boolean);

            return rows.find((row) => toNumber(row.third_price) > 0) || rows[0] || null;
        }

        function getSpecialPriceBadge(cart) {
            const pack = cart.pack || null;
            const variant = getVariantRow(cart);
            const product = cart.product || null;

            let specialPrice = 0;
            let originalPrice = 0;

            if (pack) {
                specialPrice = toNumber(pack.third_price);
                originalPrice = toNumber(pack.primary_price);
            } else if (variant) {
                specialPrice = toNumber(variant.third_price);
                originalPrice = firstPositive([
                    variant.original_price,
                    variant.primary_price,
                    product?.primary_price
                ]);
            } else if (product) {
                specialPrice = toNumber(product.third_price);
                originalPrice = toNumber(product.primary_price);
            }

            // فقط زمانی برچسب نمایش داده شود که قیمت ویژه واقعاً کمتر از قیمت اصلی باشد.
            if (specialPrice <= 0 || originalPrice <= 0 || specialPrice >= originalPrice) {
                return '';
            }

            const discountPercent = Math.round(((originalPrice - specialPrice) / originalPrice) * 100);
            if (discountPercent <= 0) return '';

            return `<div class="flex flex-wrap items-center gap-1.5 mt-1">
                <span class="inline-flex items-center rounded-md px-2 py-1 text-[10px] font-bold" style="background:#fff1f2;color:#be123c;">قیمت ویژه</span>
                <span class="text-[10px] font-bold" style="color:#e11d48;">${toFaNum(discountPercent)}٪ تخفیف</span>
            </div>`;
        }

        // اگر مقدار ویژگی کد رنگ باشد، به جای کد، خود رنگ نمایش داده می‌شود.
        function formatOptionHtml(text) {
            const value = String(text);
            const hex = '(?:[0-9a-f]{8}|[0-9a-f]{6}|[0-9a-f]{3,4})(?![0-9a-z])';
            let pattern = `#${hex}|(?:rgb|hsl)a?\\([0-9\\s.,%\\/]+\\)`;
            // کد رنگ بدون # فقط برای ویژگی «رنگ» در نظر گرفته می‌شود.
            if (/^\s*(رنگ|color)[^:]*:/i.test(value)) {
                pattern += `|(?<![0-9a-z#])(?:[0-9a-f]{6})(?![0-9a-z])`;
            }

            return value.split(new RegExp(`(${pattern})`, 'i')).map((part, index) => {
                if (index % 2 === 0) return escapeHtml(part);
                const color = /^[0-9a-f]{6}$/i.test(part) ? `#${part}` : part;
                return `<span role="img" aria-label="رنگ" style="display:inline-block;width:16px;height:16px;border-radius:50%;vertical-align:middle;border:1px solid #cbd5e1;background-color:${color};print-color-adjust:exact;"></span>`;
            }).join('');
        }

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
                            '<p class="text-center text-sm py-8" style="color: var(--ecommerce-text-muted);">برای این سفارش آیتمی ثبت نشده است.</p>';
                    }

                    let calculatedTotal = 0;
                    carts.forEach((cart) => {
                        const isPack = Boolean(cart.pack_id && cart.pack);
                        const product = cart.product || null;
                        const pack = cart.pack || null;
                        const title = cart.snapshot_title || (isPack ? (pack.title || pack.name) :
                            product?.title) || 'محصول';
                        const quantity = Number(cart.quantity || 0);
                        const specialPriceBadge = getSpecialPriceBadge(cart);
                        const unitPrice = firstPositive([cart.unit_price]) || getUnitPrice(cart);
                        const lineTotal = firstPositive([cart.line_total]) || (unitPrice * quantity);
                        calculatedTotal += lineTotal;

                        let options = cart.snapshot_options;
                        if (typeof options === 'string') {
                            try { options = JSON.parse(options); } catch (error) { options = []; }
                        }
                        if (!Array.isArray(options) || !options.length) {
                            options = cart.selected_features;
                            if (typeof options === 'string') {
                                try { options = JSON.parse(options); } catch (error) { options = []; }
                            }
                        }
                        if (!Array.isArray(options)) options = [];

                        const optionText = options.map((option) => {
                            if (typeof option === 'string') return option;
                            const featureName = option.feature_name || option.name || option.feature || '';
                            const valueName = option.value_name || option.value || option.title || '';
                            return [featureName, valueName].filter(Boolean).join(' : ');
                        }).filter(Boolean);

                        const mainMedia = (product?.media || []).find((m) => Number(m.is_main) === 1)
                            || product?.media?.[0] || null;

                        const mediaPath = mainMedia?.media_path || null;
                        const imagePath = isPack ? (pack?.image || null) : mediaPath;
                        const imageUrl = imagePath ?
                            `{{ asset('storage/') }}/${String(imagePath).replace(/^\/+/, '')}` :
                            "{{ asset('storage/default.png') }}";

                        const optionHtml = optionText.length ?
                            `<div class="flex flex-wrap gap-1.5 mt-2">${optionText.map((text) => `<span class="text-[11px] px-2 py-1 rounded-lg" style="background: var(--ecommerce-primary-soft); color: var(--ecommerce-primary-dark);">${formatOptionHtml(text)}</span>`).join('')}</div>` :
                            '';

                        const card = document.createElement('article');
                        card.className =
                            'w-full rounded-xl border bg-white p-3 shadow-sm';
                        card.style.borderColor = 'var(--ecommerce-border-light)';
                        card.innerHTML = `
                            <div class="flex gap-3 items-start">
                                <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(title)}" class="w-20 h-20 rounded-lg object-cover shrink-0" style="background: var(--ecommerce-bg);" onerror="this.onerror=null; this.src='{{ asset('img/defaultPicture.jpg') }}';">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <span class="text-[10px]" style="color: var(--ecommerce-text-muted);">${isPack ? 'پکیج' : 'محصول'}</span>
                                            <h3 class="text-sm font-bold leading-6" style="color: var(--ecommerce-text);">${escapeHtml(title)}</h3>
                                            ${specialPriceBadge}
                                        </div>
                                        <span class="text-[11px] whitespace-nowrap" style="color: var(--ecommerce-text-muted);">${numberFormat.format(quantity)} عدد</span>
                                    </div>
                                    ${optionHtml}
                                    <div class="flex flex-wrap justify-between gap-2 mt-3 pt-2 border-t border-dashed text-xs" style="border-color: var(--ecommerce-border);">
                                        <span style="color: var(--ecommerce-text-muted);">قیمت واحد: <b style="color: var(--ecommerce-text-secondary);">${money(unitPrice)}</b></span>
                                        <span class="font-bold" style="color: var(--ecommerce-primary);">جمع: ${money(lineTotal)}</span>
                                    </div>
                                </div>
                            </div>`;
                        itemList.appendChild(card);
                    });

                    const totalBox = document.createElement('div');
                    totalBox.className = 'sticky bottom-0 flex items-center justify-between rounded-xl border px-4 py-3 text-sm';
                    totalBox.style.background = 'var(--ecommerce-bg)';
                    totalBox.style.borderColor = 'var(--ecommerce-border-input)';
                    totalBox.innerHTML = `<span style="color: var(--ecommerce-text-secondary);">جمع اقلام سفارش</span><strong style="color: var(--ecommerce-primary);">${money(calculatedTotal)}</strong>`;
                    itemList.appendChild(totalBox);

                    const orderShipping = Math.max(Number(order.shipping_cost || 0), 0);
                    if (orderShipping > 0) {
                        const shippingBox = document.createElement('div');
                        shippingBox.className = 'flex items-center justify-between rounded-xl border px-4 py-3 text-sm';
                        shippingBox.style.background = 'var(--ecommerce-bg)';
                        shippingBox.style.borderColor = 'var(--ecommerce-border-input)';
                        shippingBox.innerHTML = `<span style="color: var(--ecommerce-text-secondary);">هزینه ارسال</span><strong style="color: var(--ecommerce-primary);">${money(orderShipping)}</strong>`;
                        itemList.appendChild(shippingBox);
                    }

                    const payableBox = document.createElement('div');
                    payableBox.className = 'flex items-center justify-between rounded-xl border px-4 py-3 text-sm';
                    payableBox.style.background = 'var(--ecommerce-primary-soft)';
                    payableBox.style.borderColor = 'var(--ecommerce-primary-muted)';
                    payableBox.innerHTML = `<span class="font-bold" style="color: var(--ecommerce-primary-dark);">مبلغ قابل پرداخت</span><strong style="color: var(--ecommerce-primary-dark);">${money(order.cost)}</strong>`;
                    itemList.appendChild(payableBox);

                    if (order.description) {
                        const description = document.createElement('div');
                        description.className = 'rounded-lg p-3 text-xs leading-6';
                        description.style.background = 'var(--ecommerce-accent-soft)';
                        description.style.color = 'var(--ecommerce-text-secondary)';
                        description.textContent = `توضیحات سفارش: ${order.description}`;
                        itemList.appendChild(description);
                    }

                    orderBlock.classList.remove('invisible', 'opacity-0');
                },
                error: function () {
                    showMessage('open');
                    const notice = document.createElement('div');
                    notice.className = 'text-sm font-bold text-center py-3';
                    notice.style.color = 'var(--ecommerce-error)';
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
            orderBlock.classList.add('invisible', 'opacity-0');
        }

        function showMessage(state) {
            if (state === 'open') {
                message.classList.remove('top-0', 'opacity-0', 'invisible');
                message.classList.add('top-1/10');
            } else {
                message.classList.remove('top-1/10');
                message.classList.add('top-0', 'opacity-0', 'invisible');
            }
        }

        function changeOrderState(orderId, selectElement, phoneNumber) {
            if (!selectElement) return;
            const newStateId = String(selectElement.value);
            const previousValue = String(selectElement.dataset.previous || '');
            if (newStateId === previousValue) return;
            const relatedSelects = Array.from(document.querySelectorAll('.order-state-select'))
                .filter((element) => {
                    const row = element.closest('.orders');
                    return row && String(row.dataset.orderId) === String(orderId);
                });

            relatedSelects.forEach((element) => {
                element.disabled = true;
                element.classList.add('opacity-60', 'cursor-wait');
            });

            $.ajax({
                url: "{{ url('api/order/acceptOrder') }}",
                type: 'POST',
                dataType: 'json',
                data: {
                    status: newStateId,
                    order_id: orderId,
                    phoneNumber: phoneNumber,
                    _token: "{{ csrf_token() }}"
                },
                success: function (data) {

                    console.log(data);

                    const state = data?.order?.state;

                    if (!data || data.status === 'error' || data.success === false || !state) {
                        relatedSelects.forEach((element) => {
                            element.value = previousValue;
                            element.dataset.previous = previousValue;
                        });

                        alert((data && data.message) || 'تغییر وضعیت سفارش انجام نشد.');
                        return;
                    }

                    document.querySelectorAll('.orders').forEach((card) => {

                        if (String(card.dataset.orderId) !== String(orderId)) return;

                        card.querySelectorAll('.order-status, .order-status-desktop').forEach((badge) => {

                            badge.textContent = badge.classList.contains('order-status-desktop')
                                ? (state.title || state.admin_title || '')
                                : (state.admin_title || state.title || '');

                            badge.style.color = state.color || '';
                            badge.style.borderColor = state.color || '';
                        });

                        card.querySelectorAll('.order-state-select').forEach((element) => {
                            element.value = String(state.id);
                            element.dataset.previous = String(state.id);
                        });
                    });

                    if (Number(state.id) === 6) {
                        document.querySelectorAll('.orders').forEach((element) => {
                            if (String(element.dataset.orderId) === String(orderId)) {
                                element.remove();
                            }
                        });
                    }

                    const successNotice = document.createElement('div');

                    successNotice.className =
                        'fixed bottom-4 left-1/2 -translate-x-1/2 px-4 py-2 rounded-lg shadow-lg text-sm font-bold z-[9999] transition-all duration-300';

                    successNotice.style.background = 'var(--ecommerce-primary)';
                    successNotice.style.color = 'white';
                    successNotice.textContent = 'وضعیت سفارش با موفقیت تغییر کرد';

                    document.body.appendChild(successNotice);

                    setTimeout(() => {
                        successNotice.style.opacity = '0';
                        setTimeout(() => successNotice.remove(), 300);
                    }, 2000);
                },
                error: function (xhr) {
                    relatedSelects.forEach((element) => {
                        element.value = previousValue;
                        element.dataset.previous = previousValue;
                    });
                    console.error('خطای تغییر وضعیت سفارش:', xhr);
                    alert('تغییر وضعیت سفارش انجام نشد. دوباره تلاش کنید.');
                },
                complete: function () {
                    relatedSelects.forEach((element) => {
                        element.disabled = false;
                        element.classList.remove('opacity-60', 'cursor-wait');
                    });
                }
            });
        }

        function accept(orderId, button, status) {
            if (!button) return;
            button.disabled = true;
            $.ajax({
                url: "{{ url('api/order/acceptOrder') }}",
                type: 'POST',
                dataType: 'json',
                data: {
                    status: status,
                    order_id: orderId,
                    _token: "{{ csrf_token() }}"
                },
                success: function (data) {
                    const card = button.closest('.orders');
                    if (!card || !data.state) return;
                    const state = data.state;
                    const statusElements = card.querySelectorAll('.order-status, .order-status-desktop');
                    statusElements.forEach((element) => {
                        element.textContent = state.title || '';
                        element.style.color = state.color || '';
                        element.style.borderColor = state.color || '';
                    });
                    const actionButtons = card.querySelectorAll('.order-accept-btn, .order-accept-btn-desktop');
                    actionButtons.forEach((element) => {
                        element.textContent = state.admin_title || 'وضعیت';
                        element.setAttribute('onclick',
                            `accept(${Number(data.id)}, this, ${Number(state.id)})`);
                    });
                },
                error: function () {
                    alert('تغییر وضعیت سفارش انجام نشد. دوباره تلاش کنید.');
                },
                complete: function () {
                    button.disabled = false;
                }
            });
        }

        function deleteOrder(button, orderId) {
            if (!button || !confirm('از حذف این سفارش مطمئن هستید؟')) return;
            const deleteStateId = 6;
            button.disabled = true;
            button.classList.add('opacity-50', 'cursor-wait');
            $.ajax({
                url: "{{ url('api/order/acceptOrder') }}",
                type: 'POST',
                dataType: 'json',
                data: {
                    status: deleteStateId,
                    order_id: orderId,
                    _token: "{{ csrf_token() }}"
                },
                success: function (data) {
                    if (data && (data.status === 'error' || data.success === false)) {
                        alert(data.message || 'وضعیت سفارش به حذف تغییر نکرد.');
                        return;
                    }

                    document.querySelectorAll('.orders').forEach(function (element) {
                        if (String(element.dataset.orderId) === String(orderId)) {
                            element.remove();
                        }
                    });

                    const successNotice = document.createElement('div');
                    successNotice.className =
                        'fixed bottom-4 left-1/2 -translate-x-1/2 px-4 py-2 rounded-lg shadow-lg text-sm font-bold z-[9999] transition-all duration-300';
                    successNotice.style.background = 'var(--ecommerce-primary)';
                    successNotice.style.color = 'white';
                    successNotice.textContent = 'سفارش با موفقیت به وضعیت حذف تغییر کرد';
                    document.body.appendChild(successNotice);

                    setTimeout(function () {
                        successNotice.style.opacity = '0';
                        setTimeout(function () {
                            successNotice.remove();
                        }, 300);
                    }, 2000);
                },
                error: function (xhr) {
                    console.error('خطای تغییر وضعیت سفارش به حذف:', xhr);
                    alert('حذف سفارش انجام نشد. دوباره تلاش کنید.');
                },
                complete: function () {
                    if (button.isConnected) {
                        button.disabled = false;
                        button.classList.remove('opacity-50', 'cursor-wait');
                    }
                }
            });
        }

        function showReceipt(button, image) {
            if (!image) {
                alert('برای این سفارش رسیدی ثبت نشده است.');
                return;
            }
            const path = `{{ asset('storage/') }}/${String(image).replace(/^\/+/, '')}`;
            const imageElement = receiptBlock.querySelector('img');
            imageElement.src = path;
            receiptBlock.classList.remove('invisible', 'opacity-0');
        }

        function closeReceipt() {
            receiptBlock.classList.add('invisible', 'opacity-0');
            receiptBlock.querySelector('img').src = '';
        }

        orderBlock?.addEventListener('click', (event) => {
            if (event.target === orderBlock) hideItems();
        });
        receiptBlock?.addEventListener('click', (event) => {
            if (event.target === receiptBlock) closeReceipt();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                hideItems();
                closeReceipt();
            }
        });
        document.getElementById("orderBlock").addEventListener('click', (e)=>{
            if(!document.getElementById('orderBlock').children[0].children[0].contains(e.target)){
                hideItems()
            }
        })
        document.getElementById("receiptBlock").addEventListener('click', (e)=>{
            if(!document.getElementById('receiptBlock').children[0].children[0].contains(e.target)){
                closeReceipt()
            }
        })
    </script>

@endsection