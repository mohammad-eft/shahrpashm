@extends('admin.app.dashboard')
@section('title', 'شهرپشم | لیست تخفیفات ویژه')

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
            --ecommerce-lavender: #B4A0D4;
            --ecommerce-danger: #C65D6D;
            --ecommerce-danger-soft: #FBEAEC;
            --ecommerce-danger-hover: #F6DADD;

            --ecommerce-bg: #f8f9fb;
            --ecommerce-surface: #FFFFFF;
            --ecommerce-border: #E9E2D9;
            --ecommerce-border-light: #F0EAE2;
            --ecommerce-border-input: #E8E3DA;
            --ecommerce-border-dashed: #D8D0C5;
            --ecommerce-border-soft: #DCE8DF;

            --ecommerce-text: #344B43;
            --ecommerce-text-secondary: #465F56;
            --ecommerce-text-muted: #87978F;
            --ecommerce-text-placeholder: #A6ADA6;

            --ecommerce-success: #4C6B62;
            --ecommerce-success-bg: #EDF3EF;
            --ecommerce-error: #D96F7D;
            --ecommerce-error-bg: #FBEAEC;

            --ecommerce-shadow-sm: 0 4px 14px rgba(76, 107, 98, .05);
            --ecommerce-shadow-md: 0 5px 22px rgba(76, 107, 98, .07);
            --ecommerce-shadow-lg: 0 12px 28px rgba(76, 107, 98, .16);
            --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);

            --ecommerce-focus-ring: rgba(76, 107, 98, .12);
        }

        /* ===== استایل‌های کمکی پالت ===== */
        .pf-card {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border);
            border-radius: 16px;
            box-shadow: var(--ecommerce-shadow-sm);
        }

        .pf-surface-gradient {
            background: linear-gradient(135deg, var(--ecommerce-primary-soft) 0%, var(--ecommerce-surface) 100%);
        }

        .pf-header-gradient {
            background: linear-gradient(270deg, var(--ecommerce-primary-soft) 0%, var(--ecommerce-surface) 50%, var(--ecommerce-surface) 100%);
        }

        .pf-icon-box {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box svg { fill: var(--ecommerce-primary); }

        .pf-icon-box-accent {
            background: var(--ecommerce-accent-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-accent svg { fill: var(--ecommerce-accent); }

        .pf-icon-box-danger {
            background: var(--ecommerce-danger-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-danger svg { fill: var(--ecommerce-danger); }

        .pf-icon-box-success {
            background: var(--ecommerce-success-bg);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-success svg { fill: var(--ecommerce-success); }

        .pf-text { color: var(--ecommerce-text); }
        .pf-text-secondary { color: var(--ecommerce-text-secondary); }
        .pf-text-muted { color: var(--ecommerce-text-muted); }
        .pf-text-primary { color: var(--ecommerce-primary); }
        .pf-text-danger { color: var(--ecommerce-danger); }

        .pf-btn-danger {
            background: var(--ecommerce-danger);
            color: #fff;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
            padding: 8px 16px;
            transition: background .2s;
            cursor: pointer;
            border: none;
        }

        .pf-btn-danger:hover { background: var(--ecommerce-error); }

        .pf-btn-danger:disabled {
            background: var(--ecommerce-border-input);
            color: var(--ecommerce-text-muted);
            cursor: not-allowed;
        }

        .pf-btn-ghost {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-input);
            color: var(--ecommerce-text-secondary);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
            padding: 8px 16px;
            transition: background .2s, border-color .2s;
            cursor: pointer;
        }

        .pf-btn-ghost:hover {
            background: var(--ecommerce-bg);
            border-color: var(--ecommerce-sage);
        }

        .pf-badge-primary {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-badge-accent {
            background: var(--ecommerce-accent-soft);
            color: var(--ecommerce-primary-dark);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-badge-success {
            background: var(--ecommerce-success-bg);
            color: var(--ecommerce-success);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-dot-primary {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-primary);
            flex-shrink: 0;
        }

        .pf-dot-accent {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-accent);
            flex-shrink: 0;
        }

        .pf-dot-lavender {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-lavender);
            flex-shrink: 0;
        }

        .pf-table-head {
            background: var(--ecommerce-bg);
            border-bottom: 1px solid var(--ecommerce-border-light);
            color: var(--ecommerce-text-muted);
        }

        .pf-table-divider {
            border-color: var(--ecommerce-border-light);
        }

        .pf-table-row {
            transition: background .15s;
            border-color: var(--ecommerce-border-light);
        }

        .pf-table-row:hover { background: var(--ecommerce-primary-soft); }

        .pf-checkbox {
            accent-color: var(--ecommerce-primary);
            cursor: pointer;
        }

        .pf-toast {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-soft);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-lg);
        }

        .pf-toast-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--ecommerce-success-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .pf-toast-icon svg, .pf-toast-icon span { color: var(--ecommerce-success); }

        .pf-toast-icon.is-error {
            background: var(--ecommerce-danger-soft);
        }

        .pf-toast-icon.is-error svg, .pf-toast-icon.is-error span {
            color: var(--ecommerce-danger);
        }

        .pf-modal-backdrop {
            background: rgba(52, 75, 67, 0.55);
            backdrop-filter: blur(4px);
        }

        .pf-modal {
            background: var(--ecommerce-surface);
            border-radius: 16px;
            box-shadow: var(--ecommerce-shadow-lg);
            border: 1px solid var(--ecommerce-border-light);
        }

        .pf-delete-icon-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--ecommerce-danger-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-delete-icon-circle svg { fill: var(--ecommerce-danger); }

        .pf-empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--ecommerce-primary-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-empty-icon svg { fill: var(--ecommerce-sage); }

        .pf-selected-count {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .pf-select-all-label {
            border: 1px solid var(--ecommerce-border-input);
            background: var(--ecommerce-surface);
            border-radius: 8px;
            cursor: pointer;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: border-color .2s;
        }

        .pf-select-all-label:hover {
            border-color: var(--ecommerce-sage);
        }

        .pf-price-badge {
            background: var(--ecommerce-success-bg);
            color: var(--ecommerce-success);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            font-variant-numeric: tabular-nums;
        }
    </style>

    {{-- پیام‌ها --}}
    @if (session('success') || session('message') || session('error'))
        <div id="flash-message"
            class="pf-toast fixed top-6 left-6 z-50 flex items-center gap-3 px-5 py-3 transition-all duration-300">
            <span class="pf-toast-icon {{ session('error') ? 'is-error' : '' }}">
                @if(session('error'))
                    <span class="text-lg font-bold">!</span>
                @else
                    <span class="text-lg font-bold">✓</span>
                @endif
            </span>
            <span class="text-sm font-bold pf-text-secondary">
                {{ session('error') ?? session('success') ?? session('message') }}
            </span>
            <button type="button" onclick="this.parentElement.remove()"
                class="mr-2 pf-text-muted hover:pf-text-secondary transition">✕</button>
        </div>
    @endif

    <div class="mx-auto w-11/12 pb-8">
        <div class="pf-card pf-surface-gradient overflow-hidden">

            {{-- هدر --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F0EAE2] pf-header-gradient px-5 py-4">
                <div class="flex items-center gap-3">
                    <span class="pf-icon-box h-10 w-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 512 512">
                            <path d="M256 32c17.7 0 32 14.3 32 32v16h48c17.7 0 32 14.3 32 32s-14.3 32-32 32H176c-17.7 0-32 14.3-32 32v16h192c35.3 0 64 28.7 64 64v32c0 35.3-28.7 64-64 64h-48v16c0 17.7-14.3 32-32 32s-32-14.3-32-32v-16h-48c-17.7 0-32-14.3-32-32s14.3-32 32-32h160v-32H144c-35.3 0-64-28.7-64-64v-16c0-35.3 28.7-64 64-64h48V64c0-17.7 14.3-32 32-32h32z"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-bold pf-text">لیست قیمت‌های ویژه</h2>
                        <p class="mt-0.5 text-xs pf-text-muted">محصولات، ترکیب‌های متغیر و پک‌های دارای قیمت ویژه</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <label class="pf-select-all-label">
                        <input type="checkbox" id="select-all" class="pf-checkbox h-4 w-4">
                        <span class="select-none text-xs pf-text-secondary">انتخاب همه</span>
                    </label>
                    <span id="selected-count" class="hidden pf-selected-count"></span>
                    <button type="button" id="bulk-delete-btn" disabled
                        class="pf-btn-danger flex items-center gap-1.5">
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
                <section class="border-b border-[#F0EAE2]">
                    <div class="flex items-center justify-between gap-2 bg-white/70 px-5 py-3">
                        <div class="flex items-center gap-2">
                            <span class="pf-dot-primary"></span>
                            <h3 class="text-sm font-bold pf-text-secondary">محصولات</h3>
                        </div>
                        <span class="pf-badge-primary">{{ $specialProducts->count() }} مورد</span>
                    </div>

                    @if($specialProducts->isNotEmpty())
                        <div class="w-full overflow-x-auto [&::-webkit-scrollbar]:hidden">
                            <div class="min-w-[650px]">
                                <div class="pf-table-head grid grid-cols-12 px-4 py-3 text-[11px] font-bold">
                                    <div class="col-span-1 text-center">انتخاب</div>
                                    <div class="col-span-5">نام محصول</div>
                                    <div class="col-span-2 text-center">شناسه</div>
                                    <div class="col-span-4 text-center">قیمت ویژه</div>
                                </div>
                                <div class="divide-y divide-[#F0EAE2]">
                                    @foreach($specialProducts as $product)
                                        <div class="pf-table-row grid grid-cols-12 items-center gap-2 px-4 py-3">
                                            <div class="col-span-1 flex justify-center">
                                                <input type="checkbox" class="special-item pf-checkbox h-4 w-4"
                                                    name="products[]" value="{{ $product->id }}">
                                            </div>
                                            <div class="col-span-5 min-w-0">
                                                <p class="truncate text-sm font-bold pf-text">{{ $product->title }}</p>
                                                <p class="mt-0.5 text-[11px] pf-text-muted">محصول ساده</p>
                                            </div>
                                            <div class="col-span-2 text-center text-xs tabular-nums pf-text-muted">{{ $product->id }}</div>
                                            <div class="col-span-4 text-center">
                                                <span class="pf-price-badge">
                                                    {{ number_format($product->third_price) }} تومان
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="px-5 py-7 text-center text-xs pf-text-muted">محصول ساده‌ای با قیمت ویژه وجود ندارد.</p>
                    @endif
                </section>

                {{-- ترکیب‌های محصولات متغیر --}}
                <section class="border-b border-[#F0EAE2]">
                    <div class="flex items-center justify-between gap-2 bg-white/70 px-5 py-3">
                        <div class="flex items-center gap-2">
                            <span class="pf-dot-lavender"></span>
                            <h3 class="text-sm font-bold pf-text-secondary">ترکیب‌های محصولات متغیر</h3>
                        </div>
                        <span class="pf-badge-primary">{{ $specialVariants->count() }} مورد</span>
                    </div>

                    @if($specialVariants->isNotEmpty())
                        <div class="w-full overflow-x-auto [&::-webkit-scrollbar]:hidden">
                            <div class="min-w-[700px]">
                                <div class="pf-table-head grid grid-cols-12 px-4 py-3 text-[11px] font-bold">
                                    <div class="col-span-1 text-center">انتخاب</div>
                                    <div class="col-span-4">محصول</div>
                                    <div class="col-span-3">ترکیب / مقدار</div>
                                    <div class="col-span-1 text-center">شناسه</div>
                                    <div class="col-span-3 text-center">قیمت ویژه</div>
                                </div>
                                <div class="divide-y divide-[#F0EAE2]">
                                    @foreach($specialVariants as $variant)
                                        <div class="pf-table-row grid grid-cols-12 items-center gap-2 px-4 py-3">
                                            <div class="col-span-1 flex justify-center">
                                                <input type="checkbox" class="special-item pf-checkbox h-4 w-4"
                                                    name="product_variants[{{ $variant->product_id }}][]"
                                                    value="{{ $variant->id }}">
                                            </div>
                                            <div class="col-span-4 min-w-0">
                                                <p class="truncate text-sm font-bold pf-text">{{ $variant->product_title }}</p>
                                                <p class="mt-0.5 text-[11px] pf-text-muted">محصول متغیر</p>
                                            </div>
                                            <div class="col-span-3 min-w-0">
                                                <p class="truncate text-sm pf-text-secondary">{{ $variant->name }}</p>
                                                <p class="mt-0.5 truncate text-[11px] pf-text-muted">{{ $variant->feature_name }}</p>
                                            </div>
                                            <div class="col-span-1 text-center text-xs tabular-nums pf-text-muted">{{ $variant->id }}</div>
                                            <div class="col-span-3 text-center">
                                                <span class="pf-price-badge">
                                                    {{ number_format($variant->third_price) }} تومان
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="px-5 py-7 text-center text-xs pf-text-muted">ترکیب متغیری با قیمت ویژه وجود ندارد.</p>
                    @endif
                </section>

                {{-- پک‌ها --}}
                <section>
                    <div class="flex items-center justify-between gap-2 bg-white/70 px-5 py-3">
                        <div class="flex items-center gap-2">
                            <span class="pf-dot-accent"></span>
                            <h3 class="text-sm font-bold pf-text-secondary">پک‌ها</h3>
                        </div>
                        <span class="pf-badge-accent">{{ $specialPacks->count() }} مورد</span>
                    </div>

                    @if($specialPacks->isNotEmpty())
                        <div class="w-full overflow-x-auto [&::-webkit-scrollbar]:hidden">
                            <div class="min-w-[650px]">
                                <div class="pf-table-head grid grid-cols-12 px-4 py-3 text-[11px] font-bold">
                                    <div class="col-span-1 text-center">انتخاب</div>
                                    <div class="col-span-5">نام پک</div>
                                    <div class="col-span-2 text-center">شناسه</div>
                                    <div class="col-span-4 text-center">قیمت ویژه</div>
                                </div>
                                <div class="divide-y divide-[#F0EAE2]">
                                    @foreach($specialPacks as $pack)
                                        <div class="pf-table-row grid grid-cols-12 items-center gap-2 px-4 py-3">
                                            <div class="col-span-1 flex justify-center">
                                                <input type="checkbox" class="special-item pf-checkbox h-4 w-4"
                                                    name="packs[]" value="{{ $pack->id }}">
                                            </div>
                                            <div class="col-span-5 min-w-0">
                                                <p class="truncate text-sm font-bold pf-text">{{ $pack->title }}</p>
                                                <p class="mt-0.5 text-[11px] pf-text-muted">پک</p>
                                            </div>
                                            <div class="col-span-2 text-center text-xs tabular-nums pf-text-muted">{{ $pack->id }}</div>
                                            <div class="col-span-4 text-center">
                                                <span class="pf-price-badge">
                                                    {{ number_format($pack->third_price) }} تومان
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="px-5 py-7 text-center text-xs pf-text-muted">پکی با قیمت ویژه وجود ندارد.</p>
                    @endif
                </section>

                @if($specialProducts->isEmpty() && $specialVariants->isEmpty() && $specialPacks->isEmpty())
                    <div class="flex flex-col items-center justify-center gap-3 px-5 py-14">
                        <span class="pf-empty-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 512 512">
                                <path d="M0 96C0 60.7 28.7 32 64 32h132.1c19.1 0 37.4 7.6 50.9 21.1L289.9 96H448c35.3 0 64 28.7 64 64v256c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96z"/>
                            </svg>
                        </span>
                        <div class="text-center">
                            <p class="text-sm font-bold pf-text-secondary">موردی با قیمت ویژه ثبت نشده است</p>
                            <p class="mt-1 text-xs pf-text-muted">در حال حاضر محصول، ترکیب یا پکی دارای قیمت ویژه نیست.</p>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- پنجره تأیید حذف --}}
    <div id="delete-confirm-popup" class="pf-modal-backdrop invisible fixed inset-0 z-[60] flex items-center justify-center p-4 opacity-0 transition-all duration-300">
        <div class="pf-modal w-full max-w-md p-6">
            <div class="flex flex-col items-center gap-4 text-center">
                <span class="pf-delete-icon-circle">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 512 512">
                        <path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7.2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8.2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24v112c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm0 224a32 32 0 1 0 0 64 32 32 0 1 0 0-64z"/>
                    </svg>
                </span>
                <div>
                    <h3 class="text-base font-bold pf-text">حذف قیمت ویژه</h3>
                    <p class="mt-2 text-sm leading-7 pf-text-secondary">قیمت ویژه موارد انتخاب‌شده حذف می‌شود. خود محصول یا پک حذف نخواهد شد.</p>
                    <p id="delete-selected-count" class="mt-1 text-xs font-bold pf-text-danger"></p>
                </div>
                <div class="mt-2 flex w-full gap-3">
                    <button type="button" id="cancel-delete" class="pf-btn-ghost flex-1 py-2.5">انصراف</button>
                    <button type="button" id="confirm-delete" class="pf-btn-danger flex-1 py-2.5">تأیید حذف</button>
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