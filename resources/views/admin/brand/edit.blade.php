@extends('admin.app.dashboard')
@section('title','edit brand')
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

<div class="min-h-screen bg-[#f8f9fb] px-5 py-[30px]">

    <!-- ===== عنوان ===== -->
    <h1 class="relative mb-[30px] pb-3 text-center text-2xl font-bold text-[#344B43] after:absolute after:bottom-0 after:left-1/2 after:h-1 after:w-20 after:-translate-x-1/2 after:rounded after:bg-gradient-to-br after:from-[#4C6B62] after:to-[#3B554D] max-[768px]:text-xl max-[480px]:text-[17px]">
        ویرایش برند
    </h1>

    <!-- ===== فرم ===== -->
    <form action="{{route('brand.update',['brand'=>$brand->id])}}" method="POST" id='form'
        class="vafadar-brand-form mx-auto max-w-[900px] rounded-[20px] border border-[#E9E2D9] bg-white px-[35px] pb-[35px] pt-[30px] text-[#344B43] shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)] max-[768px]:mx-2.5 max-[768px]:px-[18px] max-[768px]:pb-6 max-[768px]:pt-5 max-[480px]:px-3 max-[480px]:pb-[18px] max-[480px]:pt-3.5"
        enctype='multipart/form-data'>
        @csrf

        <!-- ===== گرید فیلدها ===== -->
        <div class="vafadar-form-grid grid grid-cols-2 gap-6 max-[768px]:flex max-[768px]:flex-col max-[768px]:gap-[18px]">

            <!-- عنوان -->
            <div>
                <label class="vafadar-label mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]" for="title"> عنوان</label>
                <input type="text" id="title" value="{{$brand->title}}" placeholder="عنوان برند را وارد کنید" name='title'
                    class="vafadar-input w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-4 py-3 text-[13px] text-[#465F56] outline-none transition-all duration-300 placeholder:text-xs placeholder:text-[#A6ADA6] hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[480px]:px-3.5 max-[480px]:py-2.5 max-[480px]:text-xs">
                @error('title') <span class="vafadar-error mt-1.5 block pr-1 text-[11px] text-[#C65D6D]">{{$message}}</span> @enderror
            </div>

            <!-- لوگو -->
            <div>
                <label class="vafadar-label mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]" for="logo_path"> لوگو</label>
                <input type="file" id="logo_path" placeholder="=لوگو را وارد کنید" name='logo_path'
                    class="vafadar-input w-full rounded-[11px] border border-dashed border-[#D8D0C5] bg-[#FBF6EF] p-3 text-xs text-[#65766E] outline-none transition-all duration-300 hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12">
                @error('logo_path') <span class="vafadar-error mt-1.5 block pr-1 text-[11px] text-[#C65D6D]">{{$message}}</span> @enderror
            </div>

            <!-- اسلاگ -->
            <div>
                <label class="vafadar-label mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]" for="slug"> اسلاگ</label>
                <input type="text" id="slug" value="{{$brand->slug}}" placeholder="اسلاگ برند را وارد کنید" name='slug'
                    class="vafadar-input w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-4 py-3 text-[13px] text-[#465F56] outline-none transition-all duration-300 placeholder:text-xs placeholder:text-[#A6ADA6] hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[480px]:px-3.5 max-[480px]:py-2.5 max-[480px]:text-xs">
                @error('slug') <span class="vafadar-error mt-1.5 block pr-1 text-[11px] text-[#C65D6D]">{{$message}}</span> @enderror
            </div>

            <!-- توضیحات -->
            <div class='col-span-2'>
                <label class="vafadar-label mb-2 block pr-1 text-[13px] font-semibold text-[#465F56]"> توضیحات</label>
                <textarea id="editor" placeholder="توضیحات محصول" rows='4' name='description'
                    class="vafadar-input w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-4 py-3 text-[13px] text-[#465F56] outline-none transition-all duration-300 placeholder:text-xs placeholder:text-[#A6ADA6] hover:border-[#95ADA2] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[480px]:px-3.5 max-[480px]:py-2.5 max-[480px]:text-xs">{{$brand->description}}</textarea>
                @error('description') <span class="vafadar-error mt-1.5 block pr-1 text-[11px] text-[#C65D6D]">{{$message}}</span> @enderror
            </div>

            <!-- تصویر -->
            <div class="vafadar-image-box relative h-[100px] w-[200px] overflow-hidden rounded-xl border-2 border-[#E9E2D9] p-2.5 transition-all duration-300 hover:border-[#4C6B62] hover:shadow-[0_5px_22px_rgba(76,107,98,0.07)]">
                @if($brand->logo_path!=null)
                    <img src="{{asset('storage/'.$brand->logo_path)}}" alt="{{$brand->title}}" class="h-full w-full object-cover">
                @else
                    <img src="{{asset('storage/default.png')}}" alt="{{$brand->title}}" class="h-full w-full object-cover">
                @endif
            </div>

            <!-- ===== توگل‌ها ===== -->
            <div class="col-span-2">
                <div class="vafadar-toggle-group flex flex-wrap items-center justify-start gap-8 max-[768px]:!flex-col max-[768px]:!items-start max-[768px]:!gap-3">

                    <!-- نمایش در خانه -->
                    <div class="vafadar-toggle-wrapper relative flex items-center gap-3">
                        <span class="vafadar-label text-[13px] font-semibold text-[#465F56]"> نمایش در خانه</span>
                        <div class="vafadar-toggle-track flex h-[30px] w-[52px] flex-shrink-0 cursor-pointer items-center rounded-full border border-[#E9E2D9] bg-[#f8f9fb] p-0.5 shadow-[inset_0_2px_4px_rgba(0,0,0,0.04)] transition-all duration-300 [&.active]:border-[#4C6B62] [&.active]:bg-[#4C6B62] max-[480px]:h-[26px] max-[480px]:w-[46px] {{$brand->show_in_home == 1 ? 'active' : ''}}" onclick="toggleState(this)">
                            <div class="vafadar-toggle-dot h-6 w-6 rounded-full bg-white shadow-[0_2px_8px_rgba(0,0,0,0.08)] transition-all duration-300 [.active_&]:-translate-x-[22px] max-[480px]:h-5 max-[480px]:w-5 max-[480px]:[.active_&]:-translate-x-5"></div>
                        </div>
                        <input type="number" name='show_in_home' value="{{$brand->show_in_home}}" class="invisible absolute">
                    </div>

                    <!-- فعال -->
                    <div class="vafadar-toggle-wrapper relative flex items-center gap-3">
                        <span class="vafadar-label text-[13px] font-semibold text-[#465F56]"> فعال</span>
                        <div class="vafadar-toggle-track flex h-[30px] w-[52px] flex-shrink-0 cursor-pointer items-center rounded-full border border-[#E9E2D9] bg-[#f8f9fb] p-0.5 shadow-[inset_0_2px_4px_rgba(0,0,0,0.04)] transition-all duration-300 [&.active]:border-[#4C6B62] [&.active]:bg-[#4C6B62] max-[480px]:h-[26px] max-[480px]:w-[46px] {{$brand->is_active == 1 ? 'active' : ''}}" onclick="toggleState(this)">
                            <div class="vafadar-toggle-dot h-6 w-6 rounded-full bg-white shadow-[0_2px_8px_rgba(0,0,0,0.08)] transition-all duration-300 [.active_&]:-translate-x-[22px] max-[480px]:h-5 max-[480px]:w-5 max-[480px]:[.active_&]:-translate-x-5"></div>
                        </div>
                        <input type="number" name='is_active' value="{{$brand->is_active}}" class="invisible absolute">
                    </div>

                </div>
            </div>

        </div>

        <!-- ===== فوتر ===== -->
        <div class="vafadar-form-footer mt-7 flex items-center justify-between border-t border-[#F0EAE2] pt-5 max-[768px]:flex-col max-[768px]:items-stretch max-[768px]:gap-3">
            <button type="submit"
                class="vafadar-submit-btn inline-flex items-center gap-2 rounded-[11px] bg-[#4C6B62] px-8 py-3 text-sm font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#3B554D] hover:shadow-[0_8px_18px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-[0.97] max-[768px]:w-full max-[768px]:justify-center max-[480px]:px-5 max-[480px]:py-2.5 max-[480px]:text-[13px]">
                <span> ذخیره تغییرات</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 13l4 4L19 7"/>
                </svg>
            </button>
            <span class="text-xs text-[#87978F]">* تمامی فیلدها ضروری هستند</span>
        </div>

    </form>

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
</script>
    <script src="{{asset('assets/js/jaditAJAX.js')}}"></script>

@endsection