@extends('admin.app.dashboard')
@section('title', 'شهرپشم | لیست قیمت‌های ویژه')

@section('content')
    {{-- پیام‌ها --}}
    @if (session('success') || session('message') || session('error'))
        <div id="flash-message"
            class="fixed top-6 left-6 z-50 flex items-center gap-3 rounded-xl border px-5 py-3 shadow-lg transition-all duration-300
            {{ session('error') ? 'border-red-200 bg-white' : 'border-emerald-200 bg-white' }}">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full
                {{ session('error') ? 'bg-red-100 text-red-500' : 'bg-emerald-100 text-emerald-500' }}">
                @if(session('error'))
                    <span class="text-lg font-bold">!</span>
                @else
                    <span class="text-lg font-bold">✓</span>
                @endif
            </span>
            <span class="text-sm font-bold text-gray-700">
                {{ session('error') ?? session('success') ?? session('message') }}
            </span>
            <button type="button" onclick="this.parentElement.remove()"
                class="mr-2 text-gray-400 transition hover:text-gray-600">✕</button>
        </div>
    @endif

    <div class="mx-auto w-11/12 pb-8">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-gradient-to-br from-slate-50 to-white shadow-sm">

            {{-- هدر --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 bg-gradient-to-l from-blue-50 via-white to-white px-5 py-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-current" viewBox="0 0 512 512">
                            <path d="M256 32c17.7 0 32 14.3 32 32v16h48c17.7 0 32 14.3 32 32s-14.3 32-32 32H176c-17.7 0-32 14.3-32 32v16h192c35.3 0 64 28.7 64 64v32c0 35.3-28.7 64-64 64h-48v16c0 17.7-14.3 32-32 32s-32-14.3-32-32v-16h-48c-17.7 0-32-14.3-32-32s14.3-32 32-32h160v-32H144c-35.3 0-64-28.7-64-64v-16c0-35.3 28.7-64 64-64h48V64c0-17.7 14.3-32 32-32h32z"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-bold text-gray-800">لیست قیمت‌های ویژه</h2>
                        <p class="mt-0.5 text-xs text-gray-400">محصولات، ترکیب‌های متغیر و پک‌های دارای قیمت ویژه</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 transition-colors hover:border-blue-300">
                        <input type="checkbox" id="select-all" class="h-4 w-4 cursor-pointer accent-blue-600">
                        <span class="select-none text-xs text-gray-600">انتخاب همه</span>
                    </label>
                    <span id="selected-count" class="hidden rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600"></span>
                    <button type="button" id="bulk-delete-btn" disabled
                        class="flex cursor-pointer items-center gap-1.5 rounded-lg bg-red-500 px-4 py-2 text-xs font-medium text-white shadow-sm transition-colors hover:bg-red-600 disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 fill-current" viewBox="0 0 448 512">
                            <path d="M135.2 17.7 128 32H32C14.3 32 0 46.3 0 64s14.3 32 32 32h384c17.7 0 32-14.3 32-32s-14.3-32-32-32h-96l-7.2-14.3C307.4 6.8 296.3 0 284.2 0h-120c-12.1 0-23.2 6.8-29 17.7zM416 128H32l21.2 339c1.6 25.3 22.6 45 47.9 45h245.8c25.3 0 46.3-19.7 47.9-45L416 128z"/>
                        </svg>
                        حذف قیمت ویژه
                    </button>
                </div>
            </div>

            <form id="special-price-delete-form" method="POST" action="{{ route('discuntCode.add_discunt_to_products_delete') }}">
                @csrf

                {{-- محصولات ساده --}}
                <section class="border-b border-gray-100">
                    <div class="flex items-center justify-between gap-2 bg-white/70 px-5 py-3">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                            <h3 class="text-sm font-bold text-gray-700">محصولات</h3>
                        </div>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-medium text-blue-600">{{ $specialProducts->count() }} مورد</span>
                    </div>

                    @if($specialProducts->isNotEmpty())
                        <div class="w-full overflow-x-auto [&::-webkit-scrollbar]:hidden">
                            <div class="min-w-[650px]">
                                <div class="grid grid-cols-12 border-y border-gray-100 bg-gray-50/70 px-4 py-3 text-[11px] font-bold text-gray-500">
                                    <div class="col-span-1 text-center">انتخاب</div>
                                    <div class="col-span-5">نام محصول</div>
                                    <div class="col-span-2 text-center">شناسه</div>
                                    <div class="col-span-4 text-center">قیمت ویژه</div>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    @foreach($specialProducts as $product)
                                        <div class="grid grid-cols-12 items-center gap-2 px-4 py-3 transition-colors hover:bg-blue-50/40">
                                            <div class="col-span-1 flex justify-center">
                                                <input type="checkbox" class="special-item h-4 w-4 cursor-pointer accent-blue-600"
                                                    name="products[]" value="{{ $product->id }}">
                                            </div>
                                            <div class="col-span-5 min-w-0">
                                                <p class="truncate text-sm font-bold text-gray-800">{{ $product->title }}</p>
                                                <p class="mt-0.5 text-[11px] text-gray-400">محصول ساده</p>
                                            </div>
                                            <div class="col-span-2 text-center text-xs tabular-nums text-gray-400">{{ $product->id }}</div>
                                            <div class="col-span-4 text-center">
                                                <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold tabular-nums text-emerald-600">
                                                    {{ number_format($product->third_price) }} تومان
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="px-5 py-7 text-center text-xs text-gray-400">محصول ساده‌ای با قیمت ویژه وجود ندارد.</p>
                    @endif
                </section>

                {{-- ترکیب‌های محصولات متغیر --}}
                <section class="border-b border-gray-100">
                    <div class="flex items-center justify-between gap-2 bg-white/70 px-5 py-3">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-violet-500"></span>
                            <h3 class="text-sm font-bold text-gray-700">ترکیب‌های محصولات متغیر</h3>
                        </div>
                        <span class="rounded-full bg-violet-50 px-2.5 py-1 text-[11px] font-medium text-violet-600">{{ $specialVariants->count() }} مورد</span>
                    </div>

                    @if($specialVariants->isNotEmpty())
                        <div class="w-full overflow-x-auto [&::-webkit-scrollbar]:hidden">
                            <div class="min-w-[700px]">
                                <div class="grid grid-cols-12 border-y border-gray-100 bg-gray-50/70 px-4 py-3 text-[11px] font-bold text-gray-500">
                                    <div class="col-span-1 text-center">انتخاب</div>
                                    <div class="col-span-4">محصول</div>
                                    <div class="col-span-3">ترکیب / مقدار</div>
                                    <div class="col-span-1 text-center">شناسه</div>
                                    <div class="col-span-3 text-center">قیمت ویژه</div>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    @foreach($specialVariants as $variant)
                                        <div class="grid grid-cols-12 items-center gap-2 px-4 py-3 transition-colors hover:bg-violet-50/30">
                                            <div class="col-span-1 flex justify-center">
                                                <input type="checkbox" class="special-item h-4 w-4 cursor-pointer accent-blue-600"
                                                    name="product_variants[{{ $variant->product_id }}][]"
                                                    value="{{ $variant->id }}">
                                            </div>
                                            <div class="col-span-4 min-w-0">
                                                <p class="truncate text-sm font-bold text-gray-800">{{ $variant->product_title }}</p>
                                                <p class="mt-0.5 text-[11px] text-gray-400">محصول متغیر</p>
                                            </div>
                                            <div class="col-span-3 min-w-0">
                                                <p class="truncate text-sm text-gray-700">{{ $variant->name }}</p>
                                                <p class="mt-0.5 truncate text-[11px] text-gray-400">{{ $variant->feature_name }}</p>
                                            </div>
                                            <div class="col-span-1 text-center text-xs tabular-nums text-gray-400">{{ $variant->id }}</div>
                                            <div class="col-span-3 text-center">
                                                <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold tabular-nums text-emerald-600">
                                                    {{ number_format($variant->third_price) }} تومان
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="px-5 py-7 text-center text-xs text-gray-400">ترکیب متغیری با قیمت ویژه وجود ندارد.</p>
                    @endif
                </section>

                {{-- پک‌ها --}}
                <section>
                    <div class="flex items-center justify-between gap-2 bg-white/70 px-5 py-3">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                            <h3 class="text-sm font-bold text-gray-700">پک‌ها</h3>
                        </div>
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-600">{{ $specialPacks->count() }} مورد</span>
                    </div>

                    @if($specialPacks->isNotEmpty())
                        <div class="w-full overflow-x-auto [&::-webkit-scrollbar]:hidden">
                            <div class="min-w-[650px]">
                                <div class="grid grid-cols-12 border-y border-gray-100 bg-gray-50/70 px-4 py-3 text-[11px] font-bold text-gray-500">
                                    <div class="col-span-1 text-center">انتخاب</div>
                                    <div class="col-span-5">نام پک</div>
                                    <div class="col-span-2 text-center">شناسه</div>
                                    <div class="col-span-4 text-center">قیمت ویژه</div>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    @foreach($specialPacks as $pack)
                                        <div class="grid grid-cols-12 items-center gap-2 px-4 py-3 transition-colors hover:bg-amber-50/30">
                                            <div class="col-span-1 flex justify-center">
                                                <input type="checkbox" class="special-item h-4 w-4 cursor-pointer accent-blue-600"
                                                    name="packs[]" value="{{ $pack->id }}">
                                            </div>
                                            <div class="col-span-5 min-w-0">
                                                <p class="truncate text-sm font-bold text-gray-800">{{ $pack->title }}</p>
                                                <p class="mt-0.5 text-[11px] text-gray-400">پک</p>
                                            </div>
                                            <div class="col-span-2 text-center text-xs tabular-nums text-gray-400">{{ $pack->id }}</div>
                                            <div class="col-span-4 text-center">
                                                <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold tabular-nums text-emerald-600">
                                                    {{ number_format($pack->third_price) }} تومان
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="px-5 py-7 text-center text-xs text-gray-400">پکی با قیمت ویژه وجود ندارد.</p>
                    @endif
                </section>

                @if($specialProducts->isEmpty() && $specialVariants->isEmpty() && $specialPacks->isEmpty())
                    <div class="flex flex-col items-center justify-center gap-3 px-5 py-14">
                        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 fill-current" viewBox="0 0 512 512">
                                <path d="M0 96C0 60.7 28.7 32 64 32h132.1c19.1 0 37.4 7.6 50.9 21.1L289.9 96H448c35.3 0 64 28.7 64 64v256c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96z"/>
                            </svg>
                        </span>
                        <div class="text-center">
                            <p class="text-sm font-bold text-gray-600">موردی با قیمت ویژه ثبت نشده است</p>
                            <p class="mt-1 text-xs text-gray-400">در حال حاضر محصول، ترکیب یا پکی دارای قیمت ویژه نیست.</p>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- پنجره تأیید حذف --}}
    <div id="delete-confirm-popup" class="invisible fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/50 p-4 opacity-0 backdrop-blur-sm transition-all duration-300">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl">
            <div class="flex flex-col items-center gap-4 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 fill-current" viewBox="0 0 512 512">
                        <path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7.2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8.2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24v112c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm0 224a32 32 0 1 0 0 64 32 32 0 1 0 0-64z"/>
                    </svg>
                </span>
                <div>
                    <h3 class="text-base font-bold text-gray-800">حذف قیمت ویژه</h3>
                    <p class="mt-2 text-sm leading-7 text-gray-600">قیمت ویژه موارد انتخاب‌شده حذف می‌شود. خود محصول یا پک حذف نخواهد شد.</p>
                    <p id="delete-selected-count" class="mt-1 text-xs font-bold text-red-500"></p>
                </div>
                <div class="mt-2 flex w-full gap-3">
                    <button type="button" id="cancel-delete"
                        class="flex-1 rounded-xl bg-gray-100 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-200">انصراف</button>
                    <button type="button" id="confirm-delete"
                        class="flex-1 rounded-xl bg-red-500 py-2.5 text-sm font-medium text-white transition hover:bg-red-600">تأیید حذف</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            'use strict';

            const selectAll = document.getElementById('select-all');
            const checkboxes = Array.from(document.querySelectorAll('.special-item'));
            const selectedCount = document.getElementById('selected-count');
            const deleteButton = document.getElementById('bulk-delete-btn');
            const popup = document.getElementById('delete-confirm-popup');
            const cancelButton = document.getElementById('cancel-delete');
            const confirmButton = document.getElementById('confirm-delete');
            const deleteForm = document.getElementById('special-price-delete-form');

            function getSelected() {
                return checkboxes.filter(function (checkbox) {
                    return checkbox.checked;
                });
            }

            function updateSelection() {
                const selected = getSelected();
                const count = selected.length;

                selectedCount.textContent = count.toLocaleString('fa-IR') + ' مورد انتخاب شده';
                selectedCount.classList.toggle('hidden', count === 0);
                deleteButton.disabled = count === 0;

                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && count === checkboxes.length;
                    selectAll.indeterminate = count > 0 && count < checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(function (checkbox) {
                        checkbox.checked = selectAll.checked;
                    });
                    updateSelection();
                });
            }

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', updateSelection);
            });

            function openPopup() {
                popup.classList.remove('invisible', 'opacity-0');
            }

            function closePopup() {
                popup.classList.add('invisible', 'opacity-0');
            }

            deleteButton.addEventListener('click', function () {
                const count = getSelected().length;
                if (!count) return;

                document.getElementById('delete-selected-count').textContent =
                    count.toLocaleString('fa-IR') + ' مورد انتخاب شده است.';
                openPopup();
            });

            cancelButton.addEventListener('click', closePopup);

            popup.addEventListener('click', function (event) {
                if (event.target === popup) closePopup();
            });

            confirmButton.addEventListener('click', function () {
                if (getSelected().length === 0) {
                    closePopup();
                    return;
                }

                confirmButton.disabled = true;
                confirmButton.textContent = 'در حال ارسال...';
                deleteForm.submit();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closePopup();
            });

            const flash = document.getElementById('flash-message');
            if (flash) {
                setTimeout(function () {
                    flash.style.opacity = '0';
                    setTimeout(function () {
                        flash.remove();
                    }, 300);
                }, 4000);
            }

            updateSelection();
        })();
    </script>
@endsection
