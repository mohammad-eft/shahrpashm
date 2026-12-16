
@extends('admin.app.dashboard')

@section('title', 'لیست نقش‌ها')

@section('content')

<div class="w-full" id="table">

    {{-- هدر لیست --}}
    <div class="mb-6 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-[#344B43]">لیست نقش‌ها</h2>
            <p class="mt-1 text-sm text-[#87978F]">مدیریت نقش‌های کاربری و دسترسی‌ها</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span class="vafadar-counter inline-flex items-center gap-2 rounded-full border border-[#E9E2D9] bg-[#f8f9fb] px-4 py-1.5 text-[13px] font-bold text-[#87978F] max-[480px]:px-2.5 max-[480px]:py-1 max-[480px]:text-[11px]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                {{ count($roles) }} نقش
            </span>

            <a href="{{ route('role.create') }}"
                class="vafadar-add-btn inline-flex items-center gap-2 rounded-[11px] bg-[#4C6B62] px-5 py-2.5 text-sm font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#3B554D] hover:shadow-[0_8px_18px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-[0.97]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                نقش جدید
            </a>
        </div>
    </div>


    {{-- کارت جدول --}}
    <div class="vafadar-table-card overflow-hidden rounded-[20px] border border-[#E9E2D9] bg-[#FCFCFC] shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)]">

        {{-- جستجو --}}
        <div class="border-b border-[#F0EAE2] p-4">
            <div class="vafadar-search-wrap relative">
                <svg class="search-icon absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-[#87978F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>

                <input type="text" id="searchRole" placeholder="جستجوی نقش‌ها..."
                    class="vafadar-search w-full max-w-[300px] rounded-xl border border-[#E9E2D9] bg-[#f8f9fb] py-2.5 pl-11 pr-4 text-sm text-[#344B43] outline-none transition-all duration-300 placeholder:text-[#87978F] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[768px]:max-w-full max-[768px]:text-[13px]">
            </div>
        </div>


        {{-- جدول --}}
        <div class="vafadar-table-wrap overflow-x-auto [&::-webkit-scrollbar]:h-1 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-[#87978F] [&::-webkit-scrollbar-track]:bg-transparent">

            <table class="w-full" id="roleTable">

                <thead class="vafadar-table-header border-b-2 border-[#E9E2D9] bg-[#f8f9fb]">
                    <tr>
                        <th class="px-5 py-4 text-right text-[11px] font-bold text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[480px]:px-2" style="width:60px;">ردیف</th>

                        <th class="px-5 py-4 text-right text-[11px] font-bold text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[480px]:px-2">
                            عنوان فارسی
                        </th>

                        <th class="hidden px-5 py-4 text-right text-[11px] font-bold text-[#87978F] sm:table-cell max-[768px]:px-3 max-[768px]:py-2.5">
                            عنوان انگلیسی
                        </th>

                        <th class="px-5 py-4 text-center text-[11px] font-bold text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[480px]:px-2">
                            عملیات
                        </th>
                    </tr>
                </thead>

                <tbody id="roleTableBody">

                    @forelse($roles as $role)

                    <tr class="vafadar-table-row border-b border-[#E9E2D9] transition-all duration-300 last:border-b-0 hover:bg-[#f8f9fb]"
                        data-id="{{ $role->id }}"
                        data-fa="{{ $role->fa_title }}"
                        data-ea="{{ $role->en_title }}">

                        <td class="px-5 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[480px]:px-2">
                            <span class="inline-flex items-center rounded-full border border-[#E9E2D9] bg-[#f8f9fb] px-3.5 py-1 text-xs font-semibold text-[#87978F]">
                                {{ $role->id }}
                            </span>
                        </td>

                        <td class="px-5 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[480px]:px-2">
                            <span class="font-semibold text-[#344B43]">
                                {{ $role->fa_title }}
                            </span>
                        </td>

                        <td class="hidden px-5 py-3.5 align-middle text-sm text-[#344B43] sm:table-cell max-[768px]:px-3 max-[768px]:py-2.5">
                            <code class="rounded bg-[#f8f9fb] px-2 py-1 text-sm text-[#87978F]">
                                {{ $role->en_title }}
                            </code>
                        </td>

                        <td class="px-5 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[480px]:px-2">

                            <div class="flex flex-wrap items-center justify-center gap-1.5">

                                @can('access', ['user_role'])

                                <button type="button"
                                    onclick="showUsers({{ $role->id }})"
                                    title="مشاهده کاربران"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#E9E2D9] bg-[#f8f9fb] px-3.5 py-[7px] text-xs font-semibold text-[#87978F] transition-all hover:-translate-y-0.5 hover:border-[#4C6B62] hover:bg-[#4C6B62] hover:text-white max-[768px]:px-2.5 max-[480px]:px-2">

                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>

                                    <span class="hidden sm:inline">کاربران</span>
                                </button>

                                @endcan


                                @can('access', ['permision_role'])

                                <button type="button"
                                    onclick="showPermisions({{ $role->id }})"
                                    title="مشاهده دسترسی‌ها"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#E9E2D9] bg-[#f8f9fb] px-3.5 py-[7px] text-xs font-semibold text-[#87978F] transition-all hover:-translate-y-0.5 hover:border-[#4C6B62] hover:bg-[#4C6B62] hover:text-white max-[768px]:px-2.5 max-[480px]:px-2">

                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>

                                    <span class="hidden sm:inline">دسترسی‌ها</span>
                                </button>

                                @endcan


                                @can('access', ['edit_role'])

                                <button type="button"
                                    onclick="editForm({{ $role->id }}, @js($permisions))"
                                    title="ویرایش نقش"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#4C6B62] bg-[#4C6B62] px-3.5 py-[7px] text-xs font-semibold text-white transition-all hover:-translate-y-0.5 hover:bg-[#3B554D] max-[768px]:px-2.5 max-[480px]:px-2">

                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>

                                    <span class="hidden sm:inline">ویرایش</span>
                                </button>

                                @endcan


                                @can('access', ['delete_role'])

                                <a href="{{ route('role.delete', ['role' => $role->id]) }}"
                                    title="حذف نقش"
                                    onclick="return confirm('آیا از حذف نقش «{{ $role->fa_title }}» مطمئن هستید؟')"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#F2DCDD] bg-[#FBEAEC] px-3.5 py-[7px] text-xs font-semibold text-[#C65D6D] transition-all hover:-translate-y-0.5 hover:bg-[#F6DADD] max-[768px]:px-2.5 max-[480px]:px-2">

                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>

                                    <span class="hidden sm:inline">حذف</span>
                                </a>

                                @endcan

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="4">
                            <div class="px-5 py-[60px] text-center">

                                <svg class="mx-auto mb-4 h-16 w-16 text-[#E9E2D9]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>

                                <h3 class="text-lg font-semibold text-[#344B43]">
                                    هیچ نقشی یافت نشد
                                </h3>

                                <p class="mt-1 text-sm text-[#87978F]">
                                    برای شروع، روی دکمه «نقش جدید» کلیک کنید
                                </p>

                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

        </div>


        {{-- فوتر جدول --}}
        <div class="border-t border-[#E9E2D9] bg-[#f8f9fb] px-4 py-3">

            <div class="flex flex-col items-center justify-between gap-2 text-xs text-[#87978F] sm:flex-row">

                <span>
                    تعداد کل:
                    <strong class="text-[#344B43]">{{ count($roles) }}</strong>
                    نقش
                </span>

                <span>
                    آخرین بروزرسانی:
                    <strong class="text-[#344B43]">{{ now()->format('Y/m/d H:i') }}</strong>
                </span>

            </div>

        </div>

    </div>

</div>


<style>
    @keyframes roleModalShow {
        from {
            opacity: 0;
            transform: translateY(12px) scale(.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .role-modal-animation {
        animation: roleModalShow .22s ease-out;
    }

    .role-modal-overlay {
        animation: fadeInRole .2s ease-out;
    }

    @keyframes fadeInRole {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .role-modal-content::-webkit-scrollbar {
        width: 5px;
    }

    .role-modal-content::-webkit-scrollbar-thumb {
        background: #D7E0DA;
        border-radius: 20px;
    }

    .role-modal-content::-webkit-scrollbar-track {
        background: transparent;
    }
</style>


<script>

    // ==================== جستجوی نقش‌ها ====================

    document.addEventListener('DOMContentLoaded', function() {

        const searchInput = document.getElementById('searchRole');
        const table = document.getElementById('roleTable');

        if (!searchInput || !table) return;

        const rows = table.querySelectorAll('tbody tr');

        searchInput.addEventListener('input', function() {

            const query = this.value.toLowerCase().trim();

            rows.forEach(row => {

                const fa = row.getAttribute('data-fa')?.toLowerCase() || '';
                const ea = row.getAttribute('data-ea')?.toLowerCase() || '';
                const id = row.getAttribute('data-id') || '';

                const match =
                    fa.includes(query) ||
                    ea.includes(query) ||
                    id.includes(query);

                row.style.display = match ? '' : 'none';

            });

        });

    });


    // ==================== ابزارهای مشترک پنجره‌ها ====================

    function escapeHtml(value) {

        return String(value ?? '').replace(/[&<>"']/g, function(char) {

            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[char];

        });

    }


    function createModal(title, subtitle = '') {

        // جلوگیری از باز ماندن چند پنجره
        document.querySelectorAll('.role-modal-overlay').forEach(item => {
            item.remove();
        });

        const overlay = document.createElement('div');

        overlay.className = `
            role-modal-overlay
            fixed inset-0 z-[9999]
            flex items-center justify-center
            bg-[#17251F]/55 backdrop-blur-sm
            p-3 sm:p-5
        `;

        const modal = document.createElement('div');

        modal.className = `
            role-modal-animation
            relative flex max-h-[90vh] w-full max-w-2xl
            flex-col overflow-hidden
            rounded-2xl border border-[#E9E2D9]
            bg-[#FCFCFC]
            shadow-[0_20px_70px_rgba(20,40,30,0.22)]
        `;

        modal.innerHTML = `

            <div class="flex items-center justify-between gap-3
                        border-b border-[#E9E2D9]
                        bg-[#F8F9F7] px-4 py-4 sm:px-6">

                <div class="min-w-0">

                    <h3 class="text-base font-bold text-[#344B43] sm:text-lg">
                        ${escapeHtml(title)}
                    </h3>

                    <p class="mt-1 text-xs text-[#87978F] sm:text-sm">
                        ${escapeHtml(subtitle)}
                    </p>

                </div>

                <button type="button"
                    class="modal-close flex h-9 w-9 shrink-0 items-center
                           justify-center rounded-xl border border-[#E9E2D9]
                           bg-white text-[#87978F] transition
                           hover:border-[#F2DCDD] hover:bg-[#FBEAEC]
                           hover:text-[#C65D6D]">

                    <svg class="h-4 w-4" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>

                </button>

            </div>

            <div class="role-modal-content overflow-y-auto p-4 sm:p-6">
            </div>

        `;

        overlay.appendChild(modal);
        document.body.appendChild(overlay);

        const close = function() {
            overlay.remove();
            document.removeEventListener('keydown', escapeHandler);
        };

        const escapeHandler = function(e) {

            if (e.key === 'Escape') {
                close();
            }

        };

        modal.querySelector('.modal-close').addEventListener('click', close);

        overlay.addEventListener('click', function(e) {

            if (e.target === overlay) {
                close();
            }

        });

        document.addEventListener('keydown', escapeHandler);

        return {
            overlay: overlay,
            modal: modal,
            content: modal.querySelector('.role-modal-content'),
            close: close
        };

    }


    function ajaxSetupRole() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });

    }


    // ==================== ویرایش نقش ====================


function editForm(id, permisions) {

    ajaxSetupRole();

    // دریافت اطلاعات نقش و دسترسی‌های اختصاص‌یافته به آن
    $.when(
        $.ajax({
            url: "{{ url('role/getRole') }}/" + id,
            type: "get",
            dataType: "json"
        }),

        $.ajax({
            url: "{{ url('role/get/role/permisions/') }}/" + id,
            type: "get",
            dataType: "json"
        })

    ).done(function (roleResponse, permissionsResponse) {

        const data = roleResponse[0];
        const selectedPermissions = permissionsResponse[0];

        const selectedIds = Array.isArray(selectedPermissions)
            ? selectedPermissions.map(item => Number(item.id))
            : [];

        const modal = createModal(
            'ویرایش نقش',
            'اطلاعات نقش و دسترسی‌های مربوط به آن را ویرایش کنید.'
        );

        const form = document.createElement('form');

        form.action = "{{ route('role.update') }}";
        form.method = 'post';
        form.className = 'flex flex-col gap-5';

        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="role_id" value="${escapeHtml(id)}">
            <input type="hidden" name="id" value="${escapeHtml(id)}">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#465F56]">
                        عنوان فارسی
                    </label>

                    <input type="text"
                        name="fa_title"
                        value="${escapeHtml(data.fa_title)}"
                        required
                        class="w-full rounded-xl border border-[#E9E2D9] bg-[#F8F9F7] px-4 py-3 text-sm text-[#344B43] outline-none transition focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/10">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#465F56]">
                        عنوان انگلیسی
                    </label>

                    <input type="text"
                        name="en_title"
                        value="${escapeHtml(data.en_title)}"
                        required
                        class="w-full rounded-xl border border-[#E9E2D9] bg-[#F8F9F7] px-4 py-3 text-sm text-[#344B43] outline-none transition focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/10">
                </div>

            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E9E2D9]">

                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E9E2D9] bg-[#F8F9F7] px-4 py-3">

                    <span class="text-sm font-bold text-[#344B43]">
                        دسترسی‌های نقش
                    </span>

                    <span class="text-xs text-[#87978F]">
                        دسترسی‌های موردنظر را انتخاب کنید
                    </span>

                </div>

                <div id="permisions-container"
                    class="grid grid-cols-1 gap-2 p-3 sm:grid-cols-2">
                </div>

            </div>

            <button type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#4C6B62] py-3 text-sm font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.15)] transition hover:-translate-y-0.5 hover:bg-[#3B554D] active:scale-[0.98]">

                <svg class="h-4 w-4" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>

                ذخیره تغییرات
            </button>
        `;

        const container = form.querySelector('#permisions-container');

        if (!Array.isArray(permisions) || permisions.length === 0) {

            container.innerHTML = `
                <div class="col-span-full rounded-xl border border-dashed border-[#E9E2D9] bg-[#F8F9F7] px-3 py-8 text-center">
                    <p class="text-sm font-semibold text-[#87978F]">
                        دسترسی‌ای برای انتخاب وجود ندارد.
                    </p>
                </div>
            `;

        } else {

            permisions.forEach(permision => {

                const item = document.createElement('label');

                item.className = `
                    flex cursor-pointer items-center gap-3
                    rounded-xl border border-[#E9E2D9]
                    bg-white px-3 py-3 transition
                    hover:border-[#95ADA2] hover:bg-[#F8FAF8]
                `;

                // بررسی اینکه دسترسی به این نقش اختصاص داده شده است یا خیر
                const checked = selectedIds.includes(Number(permision.id));

                item.innerHTML = `
                    <input type="checkbox"
                        value="${escapeHtml(permision.id)}"
                        name="permisions[]"
                        ${checked ? 'checked' : ''}
                        class="h-4 w-4 shrink-0 cursor-pointer accent-[#4C6B62]">

                    <span class="text-xs font-semibold text-[#465F56]">
                        ${escapeHtml(permision.fa_title || permision.en_title || '')}
                    </span>
                `;

                container.appendChild(item);

            });

        }

        modal.content.appendChild(form);

    }).fail(function () {

        alert('خطا در دریافت اطلاعات نقش و دسترسی‌های آن');

    });

}


    // ==================== مشاهده کاربران ====================

    function showUsers(id) {

        ajaxSetupRole();

        $.ajax({

            url: "{{ url('role/get/role/users/') }}/" + id,
            type: "get",
            dataType: "json",

            success: function(data) {

                const modal = createModal(
                    'کاربران این نقش',
                    'فهرست کاربرانی که این نقش به آن‌ها اختصاص داده شده است.'
                );

                const wrapper = document.createElement('div');

                wrapper.innerHTML = `

                    <div class="mb-4 flex items-center justify-between gap-3">

                        <span class="text-sm font-bold text-[#344B43]">
                            فهرست کاربران
                        </span>

                        <span class="rounded-full bg-[#EDF3EF] px-3 py-1
                                     text-xs font-bold text-[#4C6B62]">
                            ${Array.isArray(data) ? data.length : 0} کاربر
                        </span>

                    </div>


                    <div class="overflow-x-auto rounded-xl border border-[#E9E2D9]">

                        <table class="w-full min-w-[480px] text-right">

                            <thead class="bg-[#F8F9F7]">

                                <tr>

                                    <th class="px-4 py-3 text-xs font-bold text-[#87978F]">
                                        نام
                                    </th>

                                    <th class="px-4 py-3 text-xs font-bold text-[#87978F]">
                                        نام خانوادگی
                                    </th>

                                    <th class="px-4 py-3 text-xs font-bold text-[#87978F]">
                                        شماره موبایل
                                    </th>

                                </tr>

                            </thead>

                            <tbody id="users-modal-body"
                                class="divide-y divide-[#E9E2D9]">
                            </tbody>

                        </table>

                    </div>

                `;

                const tbody = wrapper.querySelector('#users-modal-body');

                if (!Array.isArray(data) || data.length === 0) {

                    tbody.innerHTML = `

                        <tr>

                            <td colspan="3" class="px-4 py-12 text-center">

                                <div class="mx-auto mb-3 flex h-12 w-12
                                            items-center justify-center
                                            rounded-2xl bg-[#F8F9F7]">

                                    <svg class="h-6 w-6 text-[#87978F]"
                                        viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.7">

                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>

                                    </svg>

                                </div>

                                <p class="text-sm font-semibold text-[#87978F]">
                                    کاربری برای این نقش ثبت نشده است.
                                </p>

                            </td>

                        </tr>

                    `;

                } else {

                    data.forEach(user => {

                        const row = document.createElement('tr');

                        row.className = 'transition hover:bg-[#F8F9F7]';

                        row.innerHTML = `

                            <td class="px-4 py-3 text-sm font-semibold text-[#344B43]">
                                ${escapeHtml(user.name || '-')}
                            </td>

                            <td class="px-4 py-3 text-sm font-semibold text-[#344B43]">
                                ${escapeHtml(user.family || '-')}
                            </td>

                            <td class="px-4 py-3 text-sm text-[#87978F]">
                                ${escapeHtml(user.phoneNumber || '-')}
                            </td>

                        `;

                        tbody.appendChild(row);

                    });

                }

                modal.content.appendChild(wrapper);

            },

            error: function() {
                alert('خطا در دریافت اطلاعات کاربران');
            }

        });

    }


    // ==================== مشاهده دسترسی‌ها ====================

    function showPermisions(id) {

        ajaxSetupRole();

        $.ajax({

            url: "{{ url('role/get/role/permisions/') }}/" + id,
            type: "get",
            dataType: "json",

            success: function(data) {

                const modal = createModal(
                    'دسترسی‌های نقش',
                    'تمام دسترسی‌های اختصاص داده شده به این نقش.'
                );

                const wrapper = document.createElement('div');

                wrapper.innerHTML = `

                    <div class="mb-4 flex items-center justify-between gap-3">

                        <span class="text-sm font-bold text-[#344B43]">
                            دسترسی‌های فعال
                        </span>

                        <span class="rounded-full bg-[#EDF3EF] px-3 py-1
                                     text-xs font-bold text-[#4C6B62]">
                            ${Array.isArray(data) ? data.length : 0} دسترسی
                        </span>

                    </div>


                    <div id="permissions-list"
                        class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    </div>

                `;

                const list = wrapper.querySelector('#permissions-list');

                if (!Array.isArray(data) || data.length === 0) {

                    list.innerHTML = `

                        <div class="col-span-full rounded-xl border border-dashed
                                    border-[#E9E2D9] bg-[#F8F9F7]
                                    px-3 py-10 text-center">

                            <p class="text-sm font-semibold text-[#87978F]">
                                هیچ دسترسی‌ای برای این نقش ثبت نشده است.
                            </p>

                        </div>

                    `;

                } else {

                    data.forEach(permision => {

                        const item = document.createElement('div');

                        item.className = `
                            flex items-center gap-3 rounded-xl
                            border border-[#E9E2D9] bg-white
                            px-3 py-3 transition
                            hover:border-[#95ADA2] hover:bg-[#F8FAF8]
                        `;

                        item.innerHTML = `

                            <span class="flex h-8 w-8 shrink-0 items-center
                                         justify-center rounded-lg bg-[#EDF3EF]
                                         text-[#4C6B62]">

                                <svg class="h-4 w-4" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">

                                    <path d="M5 12l4 4L19 6"/>

                                </svg>

                            </span>

                            <span class="text-xs font-semibold text-[#465F56]">
                                ${escapeHtml(permision.fa_title || permision.en_title || '')}
                            </span>

                        `;

                        list.appendChild(item);

                    });

                }

                modal.content.appendChild(wrapper);

            },

            error: function() {
                alert('خطا در دریافت اطلاعات دسترسی‌ها');
            }

        });

    }


    // ==================== بستن پنجره‌ها ====================

    function hiddenList(el) {

        const overlay = el.closest('.role-modal-overlay');

        if (overlay) {
            overlay.remove();
        }

    }

    function deleteFom(el) {

        const overlay = el.closest('.role-modal-overlay');

        if (overlay) {
            overlay.remove();
        }

    }

</script>

@endsection
