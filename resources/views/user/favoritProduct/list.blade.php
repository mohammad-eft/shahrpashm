```blade
@extends('admin.app.dashboard')

@section('title', 'محصولات پسندیده من')

@section('content')

    <section dir="rtl" class="mx-auto w-full max-w-7xl px-3 py-6 sm:px-5 lg:px-8 lg:py-9">

        {{-- Header --}}
        <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-500">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                        </svg>
                    </span>
                    <h1 class="text-xl font-extrabold text-gray-800 sm:text-2xl">
                        محصولات پسندیده من
                    </h1>
                </div>

                <p class="mt-2 text-xs leading-6 text-gray-500 sm:text-sm">
                    محصولاتی که برای دسترسی سریع‌تر به لیست علاقه‌مندی‌های خود اضافه کرده‌اید.
                </p>
            </div>

            @if(isset($favorites) && $favorites->count() > 0)

                <div id="favorite-count-wrapper"
                    class="flex w-fit items-center gap-2 rounded-xl border border-rose-100 bg-rose-50/70 px-4 py-2.5">

                    <span class="text-sm text-rose-500">
                        تعداد محصولات
                    </span>

                    <span id="favorite-count" class="text-sm font-extrabold text-rose-600">
                        {{ $favorites->total() }}
                    </span>

                </div>

            @endif

        </div>


        {{-- Products --}}
        @if(isset($favorites) && $favorites->count() > 0)

            <div id="favorite-products-list" class="grid grid-cols-1 gap-4 lg:grid-cols-2">

                @foreach($favorites as $favorite)

                    @if($favorite)

                        <article
                            class="favorite-card group flex min-w-0 flex-col gap-4 rounded-2xl border border-gray-100 bg-white p-3 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-rose-100 hover:shadow-md sm:flex-row sm:items-center sm:gap-5 sm:p-4"
                            data-product-id="{{ $favorite->id }}">

                            {{-- Product Image --}}
                            <a href="{{ route('product.show', $favorite->id) }}"
                                class="relative h-40 w-full shrink-0 overflow-hidden rounded-xl bg-gray-50 sm:h-28 sm:w-28">

                                <img
                                    src="{{ $favorite->media_path ? asset('storage/'.$favorite->media_path) : asset('img/defaultPicture.jpg') }}"
                                    alt="{{ $favorite->title }}"
                                    loading="lazy"
                                    class="h-full w-full object-contain p-2 transition duration-500 group-hover:scale-105"
                                >

                            </a>


                            {{-- Product Information --}}
                            <div class="flex min-w-0 flex-1 flex-col justify-between gap-3">

                                <div>
                                    <a href="{{ route('product.show', $favorite->id) }}"
                                        class="line-clamp-1 text-sm font-bold leading-7 text-gray-800 transition hover:text-rose-600 sm:text-base">

                                        {{ $favorite->title }}

                                    </a>

                                    <p class="mt-1 line-clamp-2 text-xs leading-7 text-gray-500 sm:text-sm">
                                        {{ $favorite->summary ?? 'توضیحاتی برای این محصول ثبت نشده است.' }}
                                    </p>
                                </div>


                                {{-- Actions --}}
                                <div class="flex items-center justify-between gap-3 border-t border-gray-100 pt-3">

                                    <span class="flex items-center gap-1.5 text-[11px] text-gray-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M15 10l4.5 4.5L15 19M19.5 14.5H9a5 5 0 0 1 0-10h2"/>
                                        </svg>

                                        مشاهده جزئیات
                                    </span>


                                    <div class="flex shrink-0 items-center gap-2">

                                        {{-- Remove Favorite AJAX --}}
                                        <button
                                            type="button"
                                            class="favorite-remove-btn flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-gray-200 bg-gray-50 text-gray-500 transition duration-300 hover:border-gray-400 hover:bg-gray-200 hover:text-gray-800 disabled:cursor-not-allowed disabled:opacity-50"
                                            data-remove-url="{{ route('favoriteProduct.remove', $favorite->id) }}"
                                            title="حذف از پسندیده‌ها"
                                            aria-label="حذف از پسندیده‌ها">

                                            <svg class="favorite-remove-icon h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v5m4-5v5"/>
                                            </svg>

                                        </button>


                                        {{-- Show Product --}}
                                        <a
                                            href="{{ route('product.show', $favorite->id) }}"
                                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-xs font-semibold text-white transition duration-300 hover:bg-rose-600 sm:px-5">

                                            مشاهده محصول

                                            <svg class="h-4 w-4 transition duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 19l-7-7 7-7"/>
                                            </svg>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endif

                @endforeach

            </div>


            {{-- Pagination --}}
            @if($favorites->hasPages())

                <div id="favorite-pagination"
                    class="mt-8 flex justify-center rounded-2xl border border-gray-100 bg-white px-3 py-4 shadow-sm">

                    {{ $favorites->links() }}

                </div>

            @endif

        @endif


        {{-- Empty State --}}
        <div id="favorite-empty-state"
            class="{{ isset($favorites) && $favorites->count() > 0 ? 'hidden' : '' }} flex flex-col items-center justify-center rounded-2xl border border-dashed border-gray-200 bg-white px-5 py-14 text-center sm:py-20">

            <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-rose-50">

                <svg class="h-10 w-10 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                </svg>

            </div>

            <h2 class="text-base font-extrabold text-gray-800 sm:text-lg">
                لیست پسندیده‌های شما خالی است!
            </h2>

            <p class="mt-3 max-w-sm text-xs leading-7 text-gray-500 sm:text-sm">
                هنوز محصولی به این لیست اضافه نکرده‌اید.
                می‌توانید محصولات مورد علاقه خود را پیدا کرده و ذخیره کنید.
            </p>

            <a
                href="{{ route('product.index') }}"
                class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition duration-300 hover:bg-rose-600">

                مشاهده محصولات

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 19l-7-7 7-7"/>
                </svg>

            </a>

        </div>

    </section>


    {{-- AJAX Scripts --}}
    <script>

        // ==========================================
        // Favorite Add / Remove Toggle
        // ==========================================

        document.addEventListener('click', function (event) {

            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');

            if (!url || !icon) return;

            const previousIcon = icon.innerHTML;

            button.disabled = true;

            icon.innerHTML = `
                <circle cx="12" cy="12" r="9" fill="none"
                    stroke="currentColor" stroke-width="2" opacity=".25"></circle>

                <path d="M21 12a9 9 0 0 0-9-9"
                    fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round"></path>
            `;

            icon.classList.add('animate-spin');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',

                success: function (response) {

                    if (response.success) {

                        const newState = !isFavorite;
                        const label = newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول';

                        document.querySelectorAll('.favorite-btn').forEach(favoriteButton => {

                            favoriteButton.dataset.favorited = newState ? '1' : '0';

                            favoriteButton.setAttribute('aria-pressed', newState ? 'true' : 'false');
                            favoriteButton.setAttribute('aria-label', label);
                            favoriteButton.setAttribute('title', label);

                            const favoriteIcon = favoriteButton.querySelector('.favorite-icon');

                            if (!favoriteIcon) return;

                            favoriteIcon.innerHTML = `
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            `;

                            favoriteIcon.setAttribute('fill', newState ? 'currentColor' : 'none');

                            favoriteIcon.classList.toggle('text-red-500', newState);
                            favoriteIcon.classList.toggle('text-gray-500', !newState);

                        });

                    } else {

                        icon.innerHTML = previousIcon;

                        alert(response.message || 'عملیات انجام نشد.');

                    }

                },

                error: function (xhr) {

                    icon.innerHTML = previousIcon;

                    alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');

                },

                complete: function () {

                    icon.classList.remove('animate-spin');

                    button.disabled = false;

                }

            });

        });



        // ==========================================
        // Remove Favorite AJAX
        // ==========================================

        document.addEventListener('click', function (event) {

            const button = event.target.closest('.favorite-remove-btn');

            if (!button || button.disabled) return;

            const url = button.dataset.removeUrl;
            const card = button.closest('.favorite-card');
            const icon = button.querySelector('.favorite-remove-icon');

            if (!url || !card || !icon) return;

            const previousIcon = icon.innerHTML;

            button.disabled = true;

            // Loading
            icon.innerHTML = `
                <circle cx="12" cy="12" r="9"
                    fill="none" stroke="currentColor"
                    stroke-width="2" opacity=".25"></circle>

                <path d="M21 12a9 9 0 0 0-9-9"
                    fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round"></path>
            `;

            icon.classList.add('animate-spin');

            $.ajax({

                url: url,
                type: 'GET',
                dataType: 'json',

                success: function (response) {

                    if (response.success) {

                        // Remove Card Animation
                        card.style.transition = 'all .25s ease';
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(8px)';

                        setTimeout(function () {

                            card.remove();

                            // Update Favorite Count
                            const countElement = document.getElementById('favorite-count');

                            if (countElement) {

                                let count = parseInt(countElement.textContent.trim()) || 0;

                                count = Math.max(0, count - 1);

                                countElement.textContent = count;

                                // No Favorite Products Remaining
                                if (count === 0) {

                                    const productsList = document.getElementById('favorite-products-list');
                                    const pagination = document.getElementById('favorite-pagination');
                                    const countWrapper = document.getElementById('favorite-count-wrapper');
                                    const emptyState = document.getElementById('favorite-empty-state');

                                    if (productsList) productsList.remove();

                                    if (pagination) pagination.remove();

                                    if (countWrapper) countWrapper.remove();

                                    if (emptyState) emptyState.classList.remove('hidden');

                                }

                            }

                        }, 250);

                    } else {

                        icon.innerHTML = previousIcon;

                        alert(response.message || 'حذف محصول انجام نشد.');

                    }

                },

                error: function (xhr) {

                    icon.innerHTML = previousIcon;

                    alert(xhr.responseJSON?.message || 'خطا در حذف محصول.');

                },

                complete: function () {

                    icon.classList.remove('animate-spin');

                    button.disabled = false;

                }

            });

        });

    </script>

@endsection
```