@extends('admin.app.dashboard')
@section('title', 'شهرپشم | لیست سفارشات')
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
        
    </div>
    <div class="w-full md:w-1/2 lg:w-1/3 mt-2">
    <div class="relative">
        <input
            type="text"
            id="orderSearch"
            placeholder="جستجو شماره سفارش، نام مشتری، تلفن..."
            class="w-full bg-white border border-gray-200 rounded-xl py-3 pr-11 pl-4 text-sm outline-none focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20 transition"
        >

        <svg xmlns="http://www.w3.org/2000/svg"
            class="w-5 h-5 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"
            fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m21 21-4.35-4.35M19 10.5a8.5 8.5 0 1 1-17 0 8.5 8.5 0 0 1 17 0Z" />
        </svg>
    </div>
</div>

   
<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden overflow-x-auto">
    <table class="w-full table-fixed text-sm text-right pb-3">
        <colgroup>
            <col style="width: 5%">
            <col style="width: 10%">
            <col style="width: 13%">
            <col style="width: 16%">
            <col style="width: 14%">
            <col style="width: 12%">
            <col style="width: 30%">
        </colgroup>

        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-2 py-3 font-medium text-center">ردیف</th>
                <th class="px-2 py-3 font-medium text-center">شماره سفارش</th>
                <th class="px-2 py-3 font-medium text-center">مشتری</th>
                <th class="px-2 py-3 font-medium text-center">تاریخ</th>
                <th class="px-2 py-3 font-medium text-center">مبلغ</th>
                <th class="px-2 py-3 font-medium text-center">وضعیت</th>
                <th class="px-2 py-3 font-medium text-center">عملیات</th>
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
                    @endphp

                    <tr class="hover:bg-gray-50 orders order-search-item"
                        data-search="{{ $order->order_code }} {{ $order->user->name }} {{ $order->user->family }} {{ $order->user->phoneNumber }} {{ $order->date }} {{ $order->time }} {{ $order->state->title }} {{ $order->state->admin_title }}">
                        <td class="px-2 py-3 text-center font-medium whitespace-nowrap">
                            {{ $i }}
                        </td>

                        <td class="px-2 py-3 text-center font-medium whitespace-nowrap in-fa">
                            #{{ $order->order_code }}
                        </td>

                        <td class="px-2 py-3 text-center whitespace-nowrap in-fa max-w-[134px] truncate" title="{{ $order->user->name.' '.$order->user->family }}">
                            <a href="{{ route('user.show', $order->user->id) }}">
                                {{ $order->user->name.' '.$order->user->family }}
                            </a>
                        </td>

                        <td class="px-2 py-3 text-center text-gray-500 whitespace-nowrap in-fa">
                            {{ $order->time . ' | ' . $order->date }}
                        </td>

                        <td class="px-2 py-3 text-center whitespace-nowrap in-fa">
                            {{ number_format($order->totalPrice) }} تومان
                        </td>

                        <td class="px-2 py-3 text-center">
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-[{{ $order->state->color }}] whitespace-nowrap order-status-desktop">
                                {{ $order->state->title }}
                            </span>
                        </td>

                        <td class="px-2 py-3">
                            <div class="flex items-center justify-center gap-1.5 flex-nowrap">

                                <button onclick="showItems(this, {{ $order->id }})"
                                    class="px-2 py-1.5 rounded-lg text-xs font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 transition whitespace-nowrap order-show-btn-desktop"
                                    title="مشاهده آیتم‌ها">
                                    📋 آیتم‌ها
                                </button>

                                <button onclick="showInvoice(this, {{ $order->id }})"
                                        class="px-2.5 py-1.5 cursor-pointer rounded-lg text-xs font-medium bg-violet-50 hover:bg-violet-100 text-violet-700 transition whitespace-nowrap border border-violet-100"
                                        title="مشاهده فاکتور">
                                    🧾 فاکتور
                                </button>

                                <button onclick="showReceipt(this, '{{ $order->receipt }}')"
                                    class="px-2 py-1.5 rounded-lg text-xs font-medium bg-sky-50 hover:bg-sky-100 text-sky-700 transition whitespace-nowrap"
                                    title="مشاهده رسید">
                                    🧾 رسید
                                </button>

                                <button onclick='accept("{{ $order->id }}", this, "{{ $order->state->id }}" , "{{ $order->user->phoneNumber }}")'
                                    class="px-2 py-1.5 rounded-lg text-xs font-medium bg-emerald-50 hover:bg-emerald-100 text-[{{ $order->state->color }}] transition whitespace-nowrap order-accept-btn-desktop"
                                    title="{{ $order->state->admin_title }}">
                                    {{ $order->state->admin_title }}
                                </button>

                                <button onclick='deleteOrder(this, "{{ $order->id }}")'
                                    class="px-2 py-1.5 rounded-lg text-xs font-medium bg-rose-50 hover:bg-rose-100 text-rose-600 transition whitespace-nowrap">
                                    🗑️ حذف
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
        {{-- <div class="w-full p-3 bg-white rounded-md flex flex-col shadow-[0px_0px_2px_1px_#e7e7ef] orders"
                             >
                            <div class="w-full flex flex-row items-center justify-between pb-3 border-b border-[#e4e5ea]">
                                <div class="flex flex-row items-center gap-2">
                                    <div class="size-8 bg-[#f4f4f6] rounded-full flex justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="size-6"
                                             viewBox="0 0 48 48"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <!-- Table -->
                                            <path d="M19 10H29"/>
                                            <path d="M19 10V16"/>
                                            <path d="M29 10V16"/>
                                            <!-- Left chair -->
                                            <path d="M10 10V36"/>
                                            <path d="M10 24H20"/>
                                            <path d="M20 24V36"/>
                                            <!-- Right chair -->
                                            <path d="M38 10V36"/>
                                            <path d="M28 24H38"/>
                                            <path d="M28 24V36"/>
                                        </svg>
                                    </div>
                                    <span class="font-bold text-xs text-(--primary-text-color) in-fa order-table">{{ $order->user->name.' '.$order->user->family.' | '.$order->user->phoneNumber }}</span>
        <span class="text-[10px] px-2 py-0.5 bg-[{{ $order->state->color }}]/20 font-bold text-[{{ $order->state->color }}] rounded-full border-1 border-[{{ $order->state->color }}] order-status">{{ $order->state->title }}</span>
    </div>
    <div class="flex flex-col gap-1.5 items-end">
        <span class="text-[10px] text-(--secondary-text-color)">شماره سفارش</span>
        <span class="text-xs font-bold text-(--primary-text-color) order-code">#{{ $order->order_code }}</span>
    </div>
</div>
<div class="pt-3 w-full flex flex-col gap-3.5">
    <div class="w-full flex flex-row items-center">
        <div class="w-1/3 flex flex-col items-center justify-center gap-1.5 border-l-1 border-[#e4e5ea]">
            <div class="flex flex-row items-center gap-0.5">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="size-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="black"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <!-- Bag body -->
                    <path d="M6 8H18L19 20H5L6 8Z" />
                    <!-- Handle -->
                    <path d="M8.5 8V6.8
                                     C8.5 4.7 10 3.5 12 3.5
                                     C14 3.5 15.5 4.7 15.5 6.8V8" />
                </svg>
                <span class="text-[10px] text-(--secondary-text-color)">تعداد آیتم</span>
            </div>
            <span class="text-xs font-bold text-(--primary-text-color) in-fa order-item-count">{{ count($order->carts) }} آیتم</span>
        </div>
        <div class="w-1/3 flex flex-col items-center justify-center gap-1.5 border-l-1 border-[#e4e5ea]">
            <div class="flex flex-row items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="size-4 fill-(--secondary-text-color)" viewBox="0 0 448 512">
                    <path d="M112 0c8.8 0 16 7.2 16 16V64H320V16c0-8.8 7.2-16 16-16s16 7.2 16 16V64h32c35.3 0 64 28.7 64 64v32 32V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V192 160 128C0 92.7 28.7 64 64 64H96V16c0-8.8 7.2-16 16-16zM416 192H312v72H416V192zm0 104H312v80H416V296zm0 112H312v72h72c17.7 0 32-14.3 32-32V408zM280 376V296H168v80H280zM168 408v72H280V408H168zm-32-32V296H32v80H136zM32 408v40c0 17.7 14.3 32 32 32h72V408H32zm0-144H136V192H32v72zm136 0H280V192H168v72zM384 96H64c-17.7 0-32 14.3-32 32v32H416V128c0-17.7-14.3-32-32-32z" />
                </svg>
                <span class="text-[10px] text-(--secondary-text-color)">تاریخ</span>
            </div>
            <span class="text-xs font-bold text-(--primary-text-color) in-fa order-date">{{ $order->date }}</span>
        </div>
        <div class="w-1/3 flex flex-col items-center justify-center gap-1.5">
            <div class="flex flex-row items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="size-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="black"
                    stroke-width="1.6"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="12" r="6.8" />
                    <path d="M12 8.5V12" />
                    <path d="M12 12L14.8 13.8" />
                </svg>
                <span class="text-[10px] text-(--secondary-text-color)">زمان ثبت</span>
            </div>
            <span class="text-xs font-bold text-(--primary-text-color) in-fa order-time">{{ $order->time }}</span>
        </div>
    </div>
    <div class="w-full flex flex-col gap-1">

        <div class="w-full flex flex-row items-center gap-2">
            <button class="w-1/2 flex flex-row gap-1 items-center justify-center py-1.5 rounded-md border-1 border-[{{ $order->state->color }}] bg-[{{ $order->state->color }}]/20 text-[{{ $order->state->color }}] text-xs cursor-pointer order-show-btn" onclick="showItems(this, {{ $order->id }})">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 fill-[{{ $order->state->color }}]"
                    viewBox="0 0 576 512">
                    <path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                </svg>
                مشاهده آیتم ها
            </button>
            <button onclick="showReceipt(this, '{{ $order->receipt }}')" class="w-[25%] flex flex-row gap-1 items-center justify-center py-1.5 rounded-md border-1 border-[#e4e5ea] text-(--secondary-text-color) text-xs cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="size-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="black"
                    stroke-width="1.4"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="8.2" y="4" width="7.6" height="3.8" rx="0.4" />
                    <rect x="4.8" y="8" width="14.4" height="6.8" rx="0.8" />
                    <rect x="8.2" y="13.2" width="7.6" height="6.8" rx="0.4" />
                    <circle cx="17" cy="11.2" r="0.5" fill="currentColor" stroke="none" />
                </svg>
                مشاهده رسید
            </button>
            <button class="w-[20%] flex flex-row gap-1 items-center justify-center py-1.5 rounded-md border-1 border-rose-500 text-rose-500 text-xs cursor-pointer"
                onclick='deleteOrder(this, "{{ $order->id }}")'>
                حذف
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 fill-rose-500"
                    viewBox="0 0 448 512">
                    <path d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80zm80 64V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16z" />
                </svg>
            </button>
        </div>
        <div class="w-full flex justify-center">
            <button class="min-w-full max-w-full flex items-center justify-center gap-0.5 bg-green-500 py-1 rounded-lg cursor-pointer order-accept-btn"
                onclick='accept("{{ $order->id }}", this, "{{ $order->state->id }}" , "{{ $order->user->phoneNumber }}")'>
                <span class="text-white text-sm font-bold">{{ $order->state->admin_title }}</span>
                <svg class="size-6 rounded-lg" viewBox="0 0 36 36" fill="white">
                    <path class="clr-i-outline clr-i-outline-path-1"
                        d="M18,6A12,12,0,1,0,30,18,12,12,0,0,0,18,6Zm0,22A10,10,0,1,1,28,18,10,10,0,0,1,18,28Z"></path>
                    <path d="M16.34,23.74l-5-5a1,1,0,0,1,1.41-1.41l3.59,3.59,6.78-6.78a1,1,0,0,1,1.41,1.41Z"></path>
                    <path class="clr-i-solid clr-i-solid-path-1"
                        d="M30,18A12,12,0,1,1,18,6,12,12,0,0,1,30,18Zm-4.77-2.16a1.4,1.4,0,0,0-2-2l-6.77,6.77L13,17.16a1.4,1.4,0,0,0-2,2l5.45,5.45Z"
                        style="display:none"></path>
                </svg>
            </button>
        </div>
    </div>
</div>
</div> --}}

@php
$i++;
@endphp

<div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 space-y-3 orders order-search-item"
    data-search="{{ $order->order_code }} {{ $order->user->name }} {{ $order->user->family }} {{ $order->user->phoneNumber }} {{ $order->date }} {{ $order->time }} {{ $order->state->title }} {{ $order->state->admin_title }}">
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
        <span class="font-medium text-gray-900 in-fa">{{ number_format($order->totalPrice) }} تومان</span>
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
        <button onclick='accept("{{ $order->id }}", this, "{{ $order->state->id }}" , "{{ $order->user->phoneNumber }}")'
            class="flex items-center justify-center gap-1 py-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-medium transition order-accept-btn">{{ $order->state->admin_title }}</button>
        <button onclick='deleteOrder(this, "{{ $order->id }}")'
            class="flex items-center justify-center gap-1 py-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-medium transition">🗑️
            حذف</button>
    </div>
</div>
@endforeach
@endif
</div>


</div>

<div id="orderBlock"
    class="fixed w-full h-dvh bg-black/50 top-0 right-0 z-999999 transition-all duration-300 invisible opacity-0">
    <div class="w-full h-full flex justify-center items-center lg:w-[calc(100%-265px)] lg:float-end">
        <div class="w-11/12 lg:w-3/4 p-3 lg:p-5 rounded-xl bg-white relative pt-5">
            {{-- <span class="absolute -top-4 -right-2 text-md bg-white p-2 rounded-full cursor-pointer" onclick="hideItems()">❌</span> --}}
            <div class="w-full flex flex-row items-center">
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
            <div class="w-full flex flex-col gap-2 max-h-[calc(100vh-150px)] overflow-y-auto p-3 mt-3 border-t-1 border-gray-200"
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
            <img src="" class="max-w-full max-h-[calc(100vh-100px)] overflow-y-auto mt-6" alt="">
        </div>
    </div>
</div>

<div id="invoice"
     class="fixed inset-0 w-full h-dvh bg-black/50 z-[9999] invisible opacity-0 transition-all duration-300">

    <div class="w-full lg:w-[calc(100%-265px)] float-end flex justify-center items-center h-full p-2 sm:p-4">

        <div class="w-full sm:w-11/12 lg:w-3/4 max-h-full p-3 sm:p-5 flex justify-center items-center rounded-lg bg-white relative invoice-panel">

            <span class="absolute top-3 right-5 sm:right-6 cursor-pointer print:hidden z-10" onclick="closeInvoice()">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 fill-gray-600" viewBox="0 0 384 512">
                    <path
                            d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />
                </svg>
            </span>

            <div class="w-full min-w-0">

                <div class="invoice-content rounded-xl p-3 sm:p-5 lg:p-10 print:rounded-none print:p-2 print:shadow-none max-h-[calc(100dvh-110px)] overflow-y-auto overflow-x-hidden">

                    <!-- HEADER -->
                    <header class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b-2 border-[#E8EEE9] pb-5 sm:pb-6">

                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <div class="grid h-11 w-11 sm:h-14 sm:w-14 shrink-0 place-items-center">
                                <img src="{{ asset('storage/' . $setting['logo']) }}" alt="" class="w-full">
                            </div>

                            <div>
                                <div class="text-lg sm:text-xl font-bold text-[#1E3F34]">شهر پشم</div>
                                <div class="mt-1 sm:mt-2 text-xs text-gray-400">فروشگاه لوازم پشمی</div>
                            </div>
                        </div>

                        <div class="text-right sm:text-left w-full sm:w-auto">
                            <h2 class="mb-1 sm:mb-2 text-lg sm:text-xl font-bold text-[#1E3F34]">فاکتور فروش</h2>
                            <span class="text-xs text-gray-400">نسخه فروشنده</span>
                        </div>

                    </header>

                    <!-- INVOICE INFO -->
                    <div class="my-5 sm:my-6 grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3">

                        <div class="rounded-lg bg-[#F5F8F5] p-2.5 sm:p-3 min-w-0">
                            <span class="mb-2 block text-xs text-gray-400">شماره فاکتور</span>
                            <strong id="previewNumber" class="text-xs sm:text-sm text-[#1E3F34] in-fa">1001258</strong>
                        </div>

                        <div class="rounded-lg bg-[#F5F8F5] p-2.5 sm:p-3 min-w-0">
                            <span class="mb-2 block text-xs text-gray-400">تاریخ صدور</span>
                            <strong id="previewDate" class="text-xs sm:text-sm text-[#1E3F34] in-fa">۱۴۰۵/۰۹/۱۰</strong>
                        </div>

                        <div class="col-span-2 sm:col-span-1 rounded-lg bg-[#F5F8F5] p-2.5 sm:p-3 min-w-0 hidden">
                            <span class="mb-2 block text-xs text-gray-400">وضعیت سفارش</span>
                            <strong id="previewStatus" class="text-xs sm:text-sm text-[#1E3F34]">در انتظار بررسی</strong>
                        </div>

                    </div>

                    <!-- CUSTOMER -->
                    <section class="mb-6 sm:mb-7">

                        <div class="mb-4 flex items-center gap-2">
                            <div class="h-5 w-1 rounded-full bg-[#6AA28D]"></div>
                            <h3 class="font-bold text-sm sm:text-base text-[#1E3F34]">مشخصات مشتری</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl border border-gray-100 p-3 sm:p-4">

                            <div class="text-xs sm:text-sm min-w-0">
                                <span class="text-xs text-gray-400">نام مشتری:</span>
                                <strong id="previewCustomerName" class="mr-1 break-words">-</strong>
                            </div>

                            <div class="text-xs sm:text-sm min-w-0">
                                <span class="text-xs text-gray-400">شماره تماس:</span>
                                <strong id="previewCustomerPhone" class="mr-1 in-fa break-words">-</strong>
                            </div>

                            <div class="text-xs sm:text-sm min-w-0">
                                <span class="text-xs text-gray-400">استان و شهر:</span>
                                <strong id="previewCustomerCity" class="mr-1 break-words">-</strong>
                            </div>

                            <div class="text-xs sm:text-sm min-w-0">
                                <span class="text-xs text-gray-400">کد پستی:</span>
                                <strong id="previewPostalCode" class="mr-1 in-fa break-words">-</strong>
                            </div>

                            <div class="text-xs sm:text-sm sm:col-span-2 min-w-0">
                                <span class="text-xs text-gray-400">آدرس:</span>
                                <strong id="previewAddress" class="mr-1 font-medium in-fa break-words">-</strong>
                            </div>

                        </div>
                    </section>

                    <!-- PRODUCTS TABLE -->
                    <section class="mb-6 sm:mb-7">

                        <div class="mb-4 flex items-center gap-2">
                            <div class="h-5 w-1 rounded-full bg-[#6AA28D]"></div>
                            <h3 class="font-bold text-sm sm:text-base text-[#1E3F34]">جزئیات سفارش</h3>
                        </div>

                        <div class="overflow-x-auto w-full">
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
                    <section class="mb-6 sm:mb-7 flex justify-end">

                        <div class="w-full space-y-3 rounded-xl bg-[#F5F8F5] p-3 sm:p-4 sm:max-w-[320px]">

                            <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                <span class="text-gray-500">جمع کل محصولات</span>
                                <strong id="previewSubtotal" class="in-fa text-left">۰ تومان</strong>
                            </div>

                            <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                <span class="text-gray-500">تخفیف</span>
                                <strong id="previewDiscount" class="text-red-600 in-fa text-left">۰ تومان</strong>
                            </div>

                            <div class="flex justify-between gap-2 text-xs sm:text-sm hidden">
                                <span class="text-gray-500">هزینه ارسال</span>
                                <strong id="previewShipping" class="in-fa text-left">۰ تومان</strong>
                            </div>

                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-xs sm:text-sm text-[#1E3F34]">مبلغ قابل پرداخت</span>
                                    <strong id="previewTotal" class="text-base sm:text-lg font-bold text-[#1E3F34] in-fa text-left">
                                        ۰ تومان
                                    </strong>
                                </div>
                            </div>

                        </div>
                    </section>

                    <!-- DESCRIPTION -->
                    <section id="descriptionSection" class="mb-6 sm:mb-7 hidden">
                        <h3 class="mb-2 font-bold text-sm sm:text-base text-[#1E3F34]">توضیحات</h3>
                        <p id="previewDescription" class="whitespace-pre-line text-xs sm:text-sm leading-7 text-gray-600"></p>
                    </section>

                    <!-- FOOTER -->
                    <footer class="mt-7 sm:mt-10 border-t border-gray-200 pt-5 text-center">
                        <p class="text-sm font-bold text-[#1E3F34]">از خرید شما سپاسگزاریم</p>
                        <p class="mt-2 text-xs text-gray-400">شهر پشم | فروشگاه لوازم پشمی</p>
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

    const invoice = document.getElementById('invoice')




    async function printInvoice() {
        const invoice = document.querySelector('#invoice');
        const content = invoice?.querySelector('.invoice-content');

        if (!content) {
            console.error('محتوای فاکتور پیدا نشد.');
            return;
        }

        const iframe = document.createElement('iframe');

        // iframe نباید ابعاد صفر داشته باشد
        iframe.style.cssText = `
        position: fixed;
        width: 100vw;
        height: 100vh;
        left: -10000px;
        top: 0;
        border: 0;
        opacity: 0;
        pointer-events: none;
    `;

        document.body.appendChild(iframe);

        const printWindow = iframe.contentWindow;
        const printDocument = printWindow.document;

        // دریافت استایل‌های اصلی پروژه
        const styles = [...document.querySelectorAll(
            'link[rel="stylesheet"], style'
        )].map(el => el.outerHTML).join('\n');

        // کپی محتوای فاکتور
        const invoiceContent = content.cloneNode(true);
        invoiceContent.id = 'invoice-print-root';

        invoiceContent.querySelectorAll(
            'button, .print\\:hidden'
        ).forEach(el => el.remove());

        // ابتدا رویداد بارگذاری را ثبت می‌کنیم
        const loaded = new Promise(resolve => {
            iframe.addEventListener('load', resolve, { once: true });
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
                    width: 100% !important;
                    height: auto !important;
                    min-height: 0 !important;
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
                    box-shadow: none !important;
                    border-radius: 0 !important;
                }

                #invoice-print-root * {
                    max-height: none !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                #invoice-print-root .invoice-panel,
                #invoice-print-root .invoice-content {
                    width: 100% !important;
                    height: auto !important;
                    max-height: none !important;
                    min-height: 0 !important;
                    overflow: visible !important;
                    box-shadow: none !important;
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

                #invoice-print-root img {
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

        try {
            // صبر برای بارگذاری سند
            await loaded;

            // صبر برای بارگذاری استایل‌ها
            await Promise.all(
                [...printDocument.querySelectorAll('link[rel="stylesheet"]')]
                    .map(link => {
                        if (link.sheet) return Promise.resolve();

                        return new Promise(resolve => {
                            link.addEventListener('load', resolve, { once: true });
                            link.addEventListener('error', resolve, { once: true });
                        });
                    })
            );

            // صبر برای بارگذاری تصاویر
            await Promise.all(
                [...printDocument.images].map(img => {
                    if (img.complete) return Promise.resolve();

                    return new Promise(resolve => {
                        img.addEventListener('load', resolve, { once: true });
                        img.addEventListener('error', resolve, { once: true });
                    });
                })
            );

            // صبر برای آماده شدن فونت‌ها
            if (printDocument.fonts) {
                await printDocument.fonts.ready;
            }

            setTimeout(() => {
                printWindow.focus();
                printWindow.print();
            }, 500);

            // حذف iframe بعد از چاپ
            printWindow.addEventListener('afterprint', () => {
                iframe.remove();
            }, { once: true });

        } catch (error) {
            console.error('خطا در آماده‌سازی فاکتور:', error);
            iframe.remove();
        }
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


    function showItems(el, orderId) {
        el.disabled = true;
        el.classList.add('cursor-no-drop', 'opacity-50');
        el.classList.remove('cursor-pointer');

        $.ajax({
            url: "{{ url('api/order/showItems') }}/" + orderId,
            type: "GET",

            success: function(data) {

                let formatter = new Intl.NumberFormat('en-US');

                itemList.innerHTML = "";
                orderBlock.classList.remove('invisible', 'opacity-0');

                el.disabled = false;
                el.classList.remove('cursor-no-drop', 'opacity-50');
                el.classList.add('cursor-pointer');

                tableName.innerHTML = data.qr_code
                    ? (data.qr_code.description || data.qr_code.slug)
                    : `<svg xmlns="http://www.w3.org/2000/svg"
                    onclick="hideItems()"
                    class="w-4 h-4 cursor-pointer fill-gray-500 hover:fill-red-500 transition"
                    viewBox="0 0 384 512">
                    <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                </svg>`;

                orderStatus.classList =
                    `text-[10px] sm:text-xs font-bold px-3 py-1 rounded-full border
                border-[${data.state.color}] text-[${data.state.color}]
                bg-[${data.state.color}]/10`;

                orderStatus.innerText = data.state.title;
                orderCode.innerText = '#' + data.order_code;

                if (data.address) {
                    address.parentElement.classList.remove('hidden');
                    address.innerText = data.address;
                } else {
                    address.parentElement.classList.add('hidden');
                }

                data.carts.forEach((cart) => {

                    const product = cart.product;
                    const pack = cart.pack;
                    const itemData = product || pack;

                    if (!itemData) return;

                    const isProduct = !!product;

                    const imagePath = isProduct
                        ? (product.media?.[0]?.media_path
                            ? "{{ asset('storage/') }}/" + product.media[0].media_path
                            : "{{ asset('storage/resturan_img/807c88cc-7948-4f75-88e5-4c4598ab8175_1767800481_6872954f6e4630ba6c0eda84b2ca1882.jpg') }}")
                        : (pack.image
                            ? "{{ asset('storage/') }}/" + pack.image
                            : "{{ asset('storage/resturan_img/807c88cc-7948-4f75-88e5-4c4598ab8175_1767800481_6872954f6e4630ba6c0eda84b2ca1882.jpg') }}");

                    const item = document.createElement('div');

                    item.className = `
                    w-full bg-white border border-gray-100 rounded-xl
                    p-2.5 sm:p-3 flex items-center gap-3
                    shadow-sm hover:shadow-md transition duration-200
                    menuItems
                `;

                    item.setAttribute('data-menu-item-id', cart.product_id);

                    const oldPrice = itemData.primary_price;
                    const newPrice = itemData.secondary_price;

                    item.innerHTML = `
                    <div class="flex items-center gap-3 w-full min-w-0">

                        <!-- Product Image -->
                        <a href="${url+'product/show/'+itemData.id}" class="block w-24 sm:w-28 shrink-0">
                            <img
                                src="${imagePath}"
                                alt=""
                                class="w-full h-24 sm:h-28 object-cover rounded-xl bg-gray-100"
                            >
                        </a>

                        <!-- Product Information -->
                        <div class="flex-1 min-w-0 flex flex-col justify-center gap-2">

                            <a href="${url+'product/show/'+itemData.id}" class="flex items-center gap-2 min-w-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>

                                <h3 class="text-xs sm:text-sm font-bold text-gray-800 truncate">
                                    ${itemData.title}
                                </h3>
                            </a>

                            <!-- Prices -->
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">

                                <div class="flex items-center gap-1 ${newPrice ? 'line-through opacity-50' : ''}">
                                    <span class="text-[10px] sm:text-xs text-gray-400 in-fa">
                                        ${formatter.format(oldPrice)}
                                    </span>
                                    <span class="text-[9px] text-gray-400">تومان</span>
                                </div>

                                ${newPrice ? `
                                    <div class="flex items-center gap-1">
                                        <span class="text-xs sm:text-sm font-bold text-indigo-600 in-fa">
                                            ${formatter.format(newPrice)}
                                        </span>
                                        <span class="text-[9px] text-gray-500">تومان</span>
                                    </div>
                                ` : ''}

                            </div>



                            <!-- Item Type -->
                            <div>
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[9px]
                                    ${isProduct
                        ? 'bg-indigo-50 text-indigo-600'
                        : 'bg-orange-50 text-orange-600'}">
                                    ${isProduct ? 'محصول' : 'پکیج'}
                                </span>
                            </div>

                        </div>

                        <!-- Quantity -->
                        <div class="shrink-0 flex flex-col items-center justify-center
                            min-w-[55px] self-stretch rounded-xl bg-gray-50 border border-gray-100 p-2">

                            <span class="text-[9px] sm:text-[10px] text-gray-400 mb-2">
                                تعداد
                            </span>

                            <span class="text-sm sm:text-base font-bold text-gray-800 in-fa">
                                ${cart.quantity}
                            </span>

                            <span class="text-[9px] text-gray-400 mt-1">
                                عدد
                            </span>

                        </div>

                    </div>
                `;

                    console.log(cart);

                    itemList.appendChild(item);

                });

            },

            error: function() {

                el.disabled = false;
                el.classList.remove('cursor-no-drop', 'opacity-50');
                el.classList.add('cursor-pointer');

                showMessage('open');

                element.innerHTML = `
                <span>خطا در دریافت اطلاعات</span>
                <span class="text-red-500">!</span>
            `;

                message.children[0].appendChild(element);

                setTimeout(() => {
                    showMessage('close');
                }, 2000);

            }
        });
    }

    function hideItems() {
        orderBlock.classList.add('invisible', 'opacity-0');
    }

    orderBlock.addEventListener('click', (e)=>{
        if(!orderBlock.children[0].children[0].contains(e.target)){
            hideItems()
        }
    })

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

    function accept(orderId, el, status, phoneNumber) {
        orders = document.querySelectorAll('.orders')
        $.ajax({
            url: "{{ url('api/order/acceptOrder') }}",
            type: "POST",
            dataType: "json",
            data: {
                'status': status,
                'order_id': orderId,
                'phoneNumber': phoneNumber
            },
            success: function(data) {
               
                if (el.closest('.orders').querySelector('.order-status') && el.closest('.orders').querySelector('.order-show-btn') && el.closest('.orders').querySelector('.order-accept-btn')) {
                    el.closest('.orders').querySelector('.order-status').classList =
                        `px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-[${data.order.state.color}] order-status`
                    el.closest('.orders').querySelector('.order-status').innerText = data.order.state.title
                    el.closest('.orders').querySelector('.order-show-btn').classList =
                        `flex items-center justify-center gap-1 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium transition order-show-btn`
                    el.closest('.orders').querySelector('.order-accept-btn').innerText = data.order.state.admin_title
                }
                // el.setAttribute('onclick', `accept(${data.order.id}, this, ${data.order.state.id})`)

                if (el.closest('.orders').querySelector('.order-status-desktop') && el.closest('.orders').querySelector('.order-show-btn-desktop') && el.closest('.orders').querySelector('.order-accept-btn-desktop')) {
                    el.closest('.orders').querySelector('.order-status-desktop').classList =
                        `px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-[${data.order.state.color}] whitespace-nowrap order-status-desktop`
                    el.closest('.orders').querySelector('.order-status-desktop').innerText = data.order.state.title
                    el.closest('.orders').querySelector('.order-show-btn-desktop').classList =
                        `px-2.5 py-1.5 rounded-lg text-xs font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 transition whitespace-nowrap order-show-btn-desktop`
                    el.closest('.orders').querySelector('.order-accept-btn-desktop').innerText = data.order.state.admin_title
                }
                el.setAttribute('onclick', `accept(${data.order.id}, this, ${data.order.state.id} , ${data.phoneNumber})`)

            },
            error: function() {
                alert('error')
            }
        })
    }



    function showReceipt(el, img) {
        let path = "{{ asset('storage/') }}/" + img
        receiptBlock.classList.remove('invisible', 'opacity-0')
        receiptBlock.querySelector('img').src = path
    }


    function closeReceipt() {
        receiptBlock.classList.add('invisible', 'opacity-0')
    }

    receiptBlock.addEventListener('click', (e)=>{
        if(!receiptBlock.children[0].children[0].contains(e.target)){
            closeReceipt()
        }
    })
    
    document.getElementById('orderSearch').addEventListener('input', function () {

    let searchValue = this.value.trim().toLowerCase();

    document.querySelectorAll('.order-search-item').forEach(function (order) {

        let orderInfo = order.getAttribute('data-search').toLowerCase();

        if (orderInfo.includes(searchValue)) {
            order.style.display = '';
        } else {
            order.style.display = 'none';
        }

    });

});
</script>


@endsection