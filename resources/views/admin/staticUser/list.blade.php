@extends('admin.app.dashboard')
@section('content')

<div class="w-full px-4 py-4">
    <div class="metronic-table-card overflow-hidden rounded-[20px] border border-[#E9E2D9] bg-[#FCFCFC] shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)]">

        <!-- ===== هدر ===== -->
        <div class="metronic-table-header flex flex-wrap items-center justify-between gap-3 border-b-2 border-[#E9E2D9] bg-[#f8f9fb] px-5 py-4">
            <div class="title-section flex items-center gap-3">
                <div class="header-icon flex h-10 w-10 items-center justify-center rounded-xl bg-[#4C6B62] text-lg text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M4 7h16M4 12h16M4 17h10"/>
                        <rect x="2" y="3" width="20" height="18" rx="2"/>
                    </svg>
                </div>
                <div>
                    <h2 class="m-0 text-lg font-bold text-[#344B43] max-[768px]:text-base">لیست اطلاعات کاربر های استاتیک</h2>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="metronic-counter inline-flex items-center gap-1.5 rounded-full border border-[#E9E2D9] bg-[#f8f9fb] px-3.5 py-1 text-xs font-bold text-[#87978F] max-[768px]:px-2.5 max-[768px]:py-[3px] max-[768px]:text-[11px]">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                    {{ count($users) }} مورد
                </span>
            </div>
        </div>

        <!-- ===== جدول ===== -->
        <div class="metronic-table-wrap overflow-x-auto [&::-webkit-scrollbar]:h-1 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-[#87978F] [&::-webkit-scrollbar-track]:bg-transparent">
            <table class="metronic-table w-full min-w-[600px] border-collapse max-[768px]:min-w-[500px] max-[480px]:min-w-[400px]">
                <thead>
                    <tr>
                        <th class="border-b-2 border-[#E9E2D9] px-4 py-3 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-[10px] max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[9px]" style="width:50px;">#</th>
                        <th class="border-b-2 border-[#E9E2D9] px-4 py-3 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-[10px] max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[9px]">نام</th>
                        <th class="hidden border-b-2 border-[#E9E2D9] px-4 py-3 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] sm:table-cell max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-[10px] max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[9px]">نقش</th>
                        <th class="border-b-2 border-[#E9E2D9] px-4 py-3 text-center text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-[10px] max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[9px]" style="min-width:140px;">پیام</th>
                        <th class="border-b-2 border-[#E9E2D9] px-4 py-3 text-center text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-[10px] max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[9px]" style="min-width:140px;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr class="border-b border-[#E9E2D9] transition-all duration-300 last:border-b-0 hover:bg-[#f8f9fb]">
                        <td class="px-4 py-3 align-middle text-[13px] text-[#344B43] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-xs max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[11px]">
                            <span class="metronic-badge inline-flex items-center gap-1.5 rounded-full border border-[#E9E2D9] bg-[#f8f9fb] px-3 py-1 text-xs font-semibold text-[#87978F] max-[480px]:px-2 max-[480px]:py-0.5 max-[480px]:text-[10px]">#{{$user->id}}</span>
                        </td>
                        <td class="px-4 py-3 align-middle text-[13px] text-[#344B43] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-xs max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[11px]">
                            <div class="font-semibold">{{$user->name}}</div>
                        </td>
                        <td class="px-4 py-3 align-middle text-[13px] text-[#344B43] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-xs max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[11px]">
                            <div class="font-semibold">{{$user->role}}</div>
                        </td>
                        <td class="px-4 py-3 align-middle text-[13px] text-[#344B43] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-xs max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[11px]">
                            <div class="font-semibold">{{$user->message}}</div>
                        </td>
                        @can('access',['staticUser'])
                            <td class="flex gap-2 px-4 py-3 align-middle text-[13px] text-[#344B43] max-[768px]:px-2.5 max-[768px]:py-2 max-[768px]:text-xs max-[480px]:px-1.5 max-[480px]:py-1.5 max-[480px]:text-[11px]">
                                <a href="{{route('staticUser.edit',['staticUser'=>$user->id])}}"
                                    class="metronic-action-btn inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#4C6B62] bg-[#4C6B62] px-3 py-1.5 text-xs font-semibold text-white transition-all duration-300 hover:-translate-y-0.5 hover:shadow-[0_4px_16px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-95 max-[768px]:px-2.5 max-[768px]:py-1 max-[768px]:text-[11px] max-[480px]:px-1.5 max-[480px]:py-[3px] max-[480px]:text-[10px]">
                                    ویرایش
                                </a>
                                <a href="{{route('staticUser.delete',['staticUser'=>$user->id])}}"
                                    class="metronic-action-btn inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#F2DCDD] bg-[#FBEAEC] px-3 py-1.5 text-xs font-semibold text-[#C65D6D] transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#F6DADD] hover:shadow-[0_4px_16px_rgba(198,93,109,0.2)] active:translate-y-0 active:scale-95 max-[768px]:px-2.5 max-[768px]:py-1 max-[768px]:text-[11px] max-[480px]:px-1.5 max-[480px]:py-[3px] max-[480px]:text-[10px]">
                                    حذف
                                </a>
                            </td>
                        @endcan
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- ===== فوتر ===== -->
        <div class="metronic-table-footer flex flex-wrap items-center justify-between gap-2 border-t-2 border-[#E9E2D9] bg-[#f8f9fb] px-5 py-3 text-xs text-[#87978F]">
            <span>تعداد کل: <strong class="text-[#344B43]">{{ count($users) }}</strong> مورد</span>
            <span>آخرین بروزرسانی: <strong class="text-[#344B43]">{{ now()->format('Y/m/d H:i') }}</strong></span>
        </div>

    </div>
</div>

@endsection