@extends('admin.app.dashboard')

@section('title','لیست برندها')
@section('content')

<style>
    /* ===== پالت رنگی Ecommerce (برای مرجع) ===== */
    :root {
        --ecommerce-primary: #4C6B62;
        --ecommerce-primary-dark: #3B554D;
        --ecommerce-sage: #95ADA2;
        --ecommerce-primary-soft: #EDF3EF;
        --ecommerce-primary-muted: #DCE8DF;

        --ecommerce-danger: #C65D6D;
        --ecommerce-danger-soft: #FBEAEC;
        --ecommerce-danger-hover: #F6DADD;

        --ecommerce-bg: #f8f9fb;
        --ecommerce-surface: #FFFFFF;
        --ecommerce-surface-warm: #FBF6EF;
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
    }
</style>

<div class="w-full">

    <!-- ===== هدر لیست ===== -->
    <div class="mb-6 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-[#344B43]">لیست برندها</h2>
            <p class="mt-1 text-sm text-[#87978F]">مدیریت برندهای محصولات</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <span class="vafadar-counter inline-flex items-center gap-2 rounded-full border border-[#E9E2D9] bg-[#f8f9fb] px-4 py-1.5 text-[13px] font-bold text-[#87978F] max-[480px]:px-2.5 max-[480px]:py-1 max-[480px]:text-[11px]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                {{ count($brands) }} برند
            </span>
            <a href="{{route('brand.create')}}"
                class="vafadar-add-btn inline-flex items-center gap-2 rounded-[11px] bg-[#4C6B62] px-5 py-2.5 text-sm font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#3B554D] hover:shadow-[0_8px_18px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-[0.97]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                برند جدید
            </a>
        </div>
    </div>

    <!-- ===== کارت جدول ===== -->
    <div class="vafadar-table-card overflow-hidden rounded-[20px] border border-[#E9E2D9] bg-white shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)]">

        <!-- ===== نوار جستجو ===== -->
        <div class="border-b border-[#F0EAE2] p-4">
            <div class="vafadar-search-wrap relative">
                <svg class="search-icon absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-[#87978F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchBrand" placeholder="جستجوی برندها..."
                    class="vafadar-search w-full max-w-[300px] rounded-xl border border-[#E9E2D9] bg-[#f8f9fb] py-2.5 pl-11 pr-4 text-sm text-[#344B43] outline-none transition-all duration-300 placeholder:text-[#87978F] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[768px]:max-w-full max-[768px]:text-[13px]">
            </div>
        </div>

        <!-- ===== جدول ===== -->
        <div class="vafadar-table-wrap overflow-x-auto [&::-webkit-scrollbar]:h-1 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-[#87978F] [&::-webkit-scrollbar-track]:bg-transparent">
            <table class="w-full" id="brandTable">
                <thead class="vafadar-table-header border-b-2 border-[#E9E2D9] bg-[#f8f9fb]">
                    <tr>
                        <th class="px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]" style="width: 50px;">ردیف</th>
                        <th class="hidden px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] md:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">لوگو</th>
                        <th class="px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">عنوان</th>
                        <th class="hidden px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] lg:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">توضیحات</th>
                        <th class="hidden px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] sm:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">نمایش در خانه</th>
                        <th class="hidden px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] sm:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">وضعیت</th>
                        <th class="px-5 py-4 text-center text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">عملیات</th>
                    </tr>
                </thead>
                <tbody id="brandTableBody">
                    @forelse($brands as $brand)
                    <tr class="vafadar-table-row border-b border-[#E9E2D9] transition-all duration-300 last:border-b-0 hover:bg-[#f8f9fb] hover:-translate-x-1"
                        data-id="{{$brand->id}}" data-title="{{$brand->title}}" data-slug="{{$brand->slug}}">
                        <td class="px-4 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <span class="vafadar-brand-badge inline-flex items-center gap-1.5 rounded-full border border-[#E9E2D9] bg-[#f8f9fb] px-3.5 py-1 text-xs font-semibold text-[#87978F]">{{$brand->id}}</span>
                        </td>
                        <td class="hidden px-4 py-3.5 align-middle text-sm text-[#344B43] md:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            @if($brand->logo_path)
                                <img class="vafadar-thumb min-h-10 min-w-10 max-h-15 max-w-15 rounded-[10px] border-2 border-[#E9E2D9] object-cover transition-all duration-300 hover:scale-110 hover:border-[#4C6B62] hover:shadow-[0_4px_12px_rgba(76,107,98,0.15)] sm:min-h-14 sm:min-w-14 sm:max-h-20 sm:max-w-20"
                                    src="{{asset('storage/'.$brand->logo_path)}}" alt="{{$brand->title}}">
                            @else
                                <img class="vafadar-thumb min-h-10 min-w-10 max-h-15 max-w-15 rounded-[10px] border-2 border-[#E9E2D9] object-cover transition-all duration-300 hover:scale-110 hover:border-[#4C6B62] hover:shadow-[0_4px_12px_rgba(76,107,98,0.15)] sm:min-h-14 sm:min-w-14 sm:max-h-20 sm:max-w-20"
                                    src="{{asset('storage/default.png')}}" alt="{{$brand->title}}">
                            @endif
                        </td>
                        <td class="px-4 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <span class="font-semibold text-[#344B43]">{{$brand->title}}</span>
                            <div class="text-xs text-[#87978F] lg:hidden">{{$brand->slug}}</div>
                        </td>
                        <td class="hidden px-4 py-3.5 align-middle text-sm text-[#344B43] lg:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            @if($brand->description)
                                <span class="text-sm text-[#87978F]">{{ Str::limit($brand->description, 30) }}</span>
                            @else
                                <span class="text-xs text-[#87978F]">—</span>
                            @endif
                        </td>
                        <td class="hidden px-4 py-3.5 text-center align-middle text-sm text-[#344B43] sm:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <span class="vafadar-status inline-flex items-center gap-1.5 rounded-full px-3.5 py-1 text-xs font-semibold {{ $brand->show_in_home != 0 ? 'active bg-[#4C6B62] text-white' : 'inactive bg-[#f8f9fb] text-[#87978F]' }}">
                                <span class="dot inline-block h-1.5 w-1.5 rounded-full {{ $brand->show_in_home != 0 ? 'bg-white animate-pulse' : 'bg-[#87978F]' }}"></span>
                                {{ $brand->show_in_home != 0 ? 'فعال' : 'غیرفعال' }}
                            </span>
                        </td>
                        <td class="hidden px-4 py-3.5 align-middle text-sm text-[#344B43] sm:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <span class="vafadar-status inline-flex items-center gap-1.5 rounded-full px-3.5 py-1 text-xs font-semibold {{ $brand->is_active != 0 ? 'active bg-[#4C6B62] text-white' : 'inactive bg-[#f8f9fb] text-[#87978F]' }}">
                                <span class="dot inline-block h-1.5 w-1.5 rounded-full {{ $brand->is_active != 0 ? 'bg-white animate-pulse' : 'bg-[#87978F]' }}"></span>
                                {{ $brand->is_active != 0 ? 'فعال' : 'غیرفعال' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <div class="vafadar-action-group flex flex-wrap items-center justify-center gap-1.5">
                                @can('access',['edit_brand'])
                                    <a href="{{route('brand.edit',['brand'=>$brand->id])}}" title="ویرایش برند"
                                        class="vafadar-action-btn edit inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#4C6B62] bg-[#4C6B62] px-3.5 py-[7px] text-xs font-semibold text-white transition-all duration-300 hover:-translate-y-0.5 hover:shadow-[0_4px_16px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-95 max-[768px]:px-2.5 max-[768px]:py-1.5 max-[768px]:text-[11px] max-[480px]:px-2 max-[480px]:py-1 max-[480px]:text-[10px]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        <span class="hidden sm:inline">ویرایش</span>
                                    </a>
                                @endcan
                                @can('access',['delete_brand'])
                                    <a href="{{route('brand.delete',['brand'=>$brand->id])}}" title="حذف برند"
                                        onclick="return confirm('آیا از حذف برند «{{$brand->title}}» مطمئن هستید؟')"
                                        class="vafadar-action-btn delete inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#F2DCDD] bg-[#FBEAEC] px-3.5 py-[7px] text-xs font-semibold text-[#C65D6D] transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#F6DADD] hover:shadow-[0_4px_16px_rgba(198,93,109,0.2)] active:translate-y-0 active:scale-95 max-[768px]:px-2.5 max-[768px]:py-1.5 max-[768px]:text-[11px] max-[480px]:px-2 max-[480px]:py-1 max-[480px]:text-[10px]">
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
                        <td colspan="7">
                            <div class="vafadar-empty px-5 py-[60px] text-center">
                                <svg class="mx-auto mb-4 h-16 w-16 fill-[#E9E2D9]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M4 7h16M4 12h16M4 17h10"/>
                                    <rect x="2" y="3" width="20" height="18" rx="2"/>
                                </svg>
                                <h3 class="text-lg font-semibold text-[#344B43]">هیچ برندی یافت نشد</h3>
                                <p class="mt-1 text-sm text-[#87978F]">برای شروع، روی دکمه «برند جدید» کلیک کنید</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== فوتر جدول ===== -->
        <div class="vafadar-table-header border-t border-[#E9E2D9] bg-[#f8f9fb] px-4 py-3">
            <div class="flex flex-col items-center justify-between gap-2 text-xs text-[#87978F] sm:flex-row">
                <span>تعداد کل: <strong class="text-[#344B43]">{{ count($brands) }}</strong> برند</span>
                <span>آخرین بروزرسانی: <strong class="text-[#344B43]">{{ now()->format('Y/m/d H:i') }}</strong></span>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchBrand');
        const table = document.getElementById('brandTable');
        const rows = table.querySelectorAll('tbody tr');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();

                rows.forEach(row => {
                    const title = row.getAttribute('data-title')?.toLowerCase() || '';
                    const slug = row.getAttribute('data-slug')?.toLowerCase() || '';
                    const id = row.getAttribute('data-id') || '';

                    const match = title.includes(query) || slug.includes(query) || id.includes(query);
                    row.style.display = match ? '' : 'none';
                });
            });
        }
    });
</script>

@endsection