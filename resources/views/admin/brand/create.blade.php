@extends('admin.app.dashboard')

@section('content')

<style>
    /* ===== پالت رنگی Ecommerce (برای مرجع) ===== */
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
        --ecommerce-shadow-lg: 0 12px 28px rgba(76, 107, 98, .16);
        --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);
        --ecommerce-focus-ring: rgba(76, 107, 98, .12);
    }
</style>

<div class="w-full flex justify-center py-6">
    <div class="w-full max-w-4xl overflow-hidden rounded-[20px] border border-[#E9E2D9] bg-white text-[#344B43] shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)]">

        <!-- ===== هدر ===== -->
        <div class="rounded-t-[20px] border-b border-[#F0EAE2] bg-gradient-to-br from-[#EDF3EF] to-[#F6F9F5] px-7 py-[18px] max-[480px]:px-4 max-[480px]:py-3.5">
            <h2 class="flex items-center gap-2.5 text-xl font-extrabold text-[#344B43] max-[768px]:text-[17px] max-[480px]:text-[15px]">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#4C6B62] to-[#3B554D] text-white shadow-[0_4px_12px_rgba(76,107,98,0.25)]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M4 7h16M4 12h16M4 17h10"/>
                        <rect x="2" y="3" width="20" height="18" rx="2"/>
                    </svg>
                </span>
                ایجاد برند جدید
            </h2>
            <p class="mr-12 mt-1 text-sm text-[#87978F]">اطلاعات برند را وارد کنید</p>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{route('brand.store')}}" method="POST" id='form' enctype='multipart/form-data' class="p-6 max-[480px]:p-4">
            @csrf

            <!-- ===== گرید فیلدها ===== -->
            <div class="grid grid-cols-2 gap-6 max-[768px]:grid-cols-1 max-[768px]:gap-4 max-[420px]:flex max-[420px]:flex-col">

                <!-- عنوان -->
                <div>
                    <label class="mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]" for="title">عنوان</label>
                    <input type="text" id="title" required placeholder="عنوان برند را وارد کنید" name='title' value="{{old('title')}}"
                        class="w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-[13px] py-[11px] text-[13px] text-[#465F56] outline-none transition-all duration-300 placeholder:text-xs placeholder:text-[#A6ADA6] hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[480px]:px-3 max-[480px]:py-2.5 max-[480px]:text-xs">
                    @error('title') <span class="mt-1.5 block pr-1 text-[11px] text-[#C65D6D]">{{$message}}</span> @enderror
                </div>

                <!-- لوگو -->
                <div>
                    <label class="mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]" for="logo_path">لوگو</label>
                    <input type="file" id="logo_path" placeholder="لوگو را وارد کنید" name='logo_path'
                        class="w-full rounded-[11px] border border-dashed border-[#D8D0C5] bg-[#FBF6EF] p-3 text-xs text-[#65766E] outline-none transition-all duration-300 hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12">
                    @error('logo_path') <span class="mt-1.5 block pr-1 text-[11px] text-[#C65D6D]">{{$message}}</span> @enderror
                </div>

                <!-- اسلاگ -->
                <div>
                    <label class="mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]" for="slug">اسلاگ</label>
                    <input type="text" id="slug" placeholder="اسلاگ برند را وارد کنید" name='slug' value="{{old('slug')}}"
                        class="w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-[13px] py-[11px] text-[13px] text-[#465F56] outline-none transition-all duration-300 placeholder:text-xs placeholder:text-[#A6ADA6] hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[480px]:px-3 max-[480px]:py-2.5 max-[480px]:text-xs">
                    @error('slug') <span class="mt-1.5 block pr-1 text-[11px] text-[#C65D6D]">{{$message}}</span> @enderror
                </div>

                <!-- توضیحات -->
                <div class="col-span-2">
                    <label class="mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]">توضیحات</label>
                    <textarea id="editor" placeholder="توضیحات محصول" rows='4' name='description'
                        class="w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-[13px] py-[11px] text-[13px] text-[#465F56] outline-none transition-all duration-300 placeholder:text-xs placeholder:text-[#A6ADA6] hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[480px]:px-3 max-[480px]:py-2.5 max-[480px]:text-xs"></textarea>
                    @error('description') <span class="mt-1.5 block pr-1 text-[11px] text-[#C65D6D]">{{$message}}</span> @enderror
                </div>

                <!-- ===== توگل‌ها ===== -->
                <div class="col-span-2 flex items-center justify-start gap-8 max-[768px]:flex-col max-[768px]:items-start max-[768px]:gap-3">

                    <!-- نمایش در خانه -->
                    <div class="flex items-center gap-2.5">
                        <span class="text-[13px] font-semibold text-[#465F56]">نمایش در خانه</span>
                        <div class="pf-toggle flex h-[27px] w-12 cursor-pointer items-center rounded-full bg-[#D8D0C5] p-1 transition-all duration-200 [&.active]:bg-[#4C6B62] max-[480px]:h-[25px] max-[480px]:w-11"
                            onclick="toggleState(this)">
                            <div class="h-[19px] w-[19px] rounded-full bg-white shadow-[0_1px_4px_rgba(0,0,0,0.15)] transition-all duration-200 [.active_&]:-translate-x-[21px] max-[480px]:h-[17px] max-[480px]:w-[17px] max-[480px]:[.active_&]:-translate-x-[19px]"></div>
                        </div>
                        <input type="number" name='show_in_home' value="0" class="invisible absolute">
                    </div>

                    <!-- فعال -->
                    <div class="flex items-center gap-2.5">
                        <span class="text-[13px] font-semibold text-[#465F56]">فعال</span>
                        <div class="pf-toggle flex h-[27px] w-12 cursor-pointer items-center rounded-full bg-[#D8D0C5] p-1 transition-all duration-200 [&.active]:bg-[#4C6B62] max-[480px]:h-[25px] max-[480px]:w-11"
                            onclick="toggleState(this)">
                            <div class="h-[19px] w-[19px] rounded-full bg-white shadow-[0_1px_4px_rgba(0,0,0,0.15)] transition-all duration-200 [.active_&]:-translate-x-[21px] max-[480px]:h-[17px] max-[480px]:w-[17px] max-[480px]:[.active_&]:-translate-x-[19px]"></div>
                        </div>
                        <input type="number" name='is_active' value="0" class="invisible absolute">
                    </div>

                </div>

            </div>

            <!-- ===== فوتر ===== -->
            <div class="mt-6 flex items-center justify-between border-t border-[#F0EAE2] pt-6 max-[768px]:flex-col max-[768px]:items-stretch max-[768px]:gap-3">
                <button type="submit"
                    class="inline-flex items-center gap-[7px] rounded-[11px] bg-[#4C6B62] px-[22px] py-2.5 text-[13px] font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition-all duration-200 hover:-translate-y-px hover:bg-[#3B554D] hover:shadow-[0_8px_18px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-[0.97] max-[768px]:w-full max-[768px]:justify-center max-[768px]:px-5 max-[768px]:text-xs">
                    <span>ثبت برند</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                </button>
                <span class="text-xs text-[#87978F]">* تمامی فیلدها ضروری هستند</span>
            </div>

        </form>

    </div>
</div>

<script>
    function toggleState(el) {
        let input = el.parentElement.querySelector('input[type="number"]');

        if (el.classList.contains('active')) {
            el.classList.remove('active');
            if (input) input.value = 0;
        } else {
            el.classList.add('active');
            if (input) input.value = 1;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.pf-toggle').forEach(function(toggle) {
            let input = toggle.parentElement.querySelector('input[type="number"]');

            if (input && input.value == 1) {
                toggle.classList.add('active');
            }
        });
    });
</script>
    <script src="{{asset('assets/js/jaditAJAX.js')}}"></script>

@endsection