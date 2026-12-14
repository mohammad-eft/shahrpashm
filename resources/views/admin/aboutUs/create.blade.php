@extends('admin.app.dashboard')

@section('title', 'شهرپشم | درباره ما')

@section('content')

    <div id="message" class="fixed top-[-100px] left-1/2 -translate-x-1/2 z-[200] transition-all duration-500">
        <div class="bg-white rounded-xl shadow-lg px-5 py-3"></div>
    </div>

    <div id="successMessage"
        class="fixed z-[9999] top-24 lg:top-10 right-1/2 translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800 text-center lg:text-start">
               {{ session('success') }}
            </p>
            
        </div>

        <button type="button"
            onclick="this.closest('#successMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="w-full px-3 lg:px-6 py-6">

        <div class="bg-white rounded-3xl shadow-lg border border-[#EAE6D9] overflow-hidden">

            {{-- Header --}}
            <div class="bg-[#EAF0E7] px-6 py-6 lg:px-8 flex items-center gap-4 border-b border-[#DCE5D8]">
                <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center shadow-sm">
                    <svg class="w-7 h-7 text-[#42634F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 6.5c-4.5 0-8 2.5-8 5.5s3.5 5.5 8 5.5 8-2.5 8-5.5-3.5-5.5-8-5.5Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl lg:text-2xl font-black text-[#294A38]">
                        مدیریت صفحه درباره ما
                    </h1>
                    <p class="text-sm text-[#718574] mt-1">
                        اطلاعات و محتوای معرفی فروشگاه را ویرایش کنید.
                    </p>
                </div>
            </div>

            <form action="{{ route('aboutUs.updateOrcreate') }}" method="post" id="form" enctype="multipart/form-data"
                class="p-5 lg:p-8">

                @csrf

                @if ($aboutUs)
                    <input type="hidden" name="id" value="{{ $aboutUs->id }}">
                @endif

                {{-- Main information --}}
                <div class="rounded-2xl border border-[#E8E2D3] overflow-hidden mb-7">

                    <div class="bg-[#F7F4EA] px-5 py-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#E9EEDC] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#647449]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M4 6h16M4 12h16M4 18h10" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-[#354C3C]">اطلاعات اصلی</h2>
                            <p class="text-xs text-[#8B8B76] mt-1">عنوان و توضیحات صفحه درباره ما</p>
                        </div>
                    </div>

                    <div class="p-5 lg:p-6 grid grid-cols-1 gap-5">

                        <div>
                            <label for="title" class="block text-sm font-bold text-[#405444] mb-2">
                                عنوان صفحه
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="text" name="title" id="title" value="{{ $aboutUs?->title }}"
                                placeholder="عنوان درباره ما را وارد کنید..."
                                class="w-full rounded-xl border border-[#E2DED1] bg-[#FCFBF7] px-4 py-3 text-sm text-[#354C3C] outline-none transition focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#405444] mb-2">
                                توضیحات صفحه
                            </label>

                            <textarea name="description" rows="7" placeholder="متن معرفی فروشگاه را وارد کنید..."
                                class="w-full rounded-xl border border-[#E2DED1] bg-[#FCFBF7] px-4 py-3 text-sm text-[#354C3C] outline-none resize-y transition focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20">{{ $aboutUs?->description }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Image information --}}
                <div class="rounded-2xl border border-[#E5DEC9] overflow-hidden">

                    <div class="bg-[#F3F0E3] px-5 py-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#E8E6D1] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#7B8050]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16v14H4z" />
                                <circle cx="9" cy="10" r="1.5" stroke-width="1.8" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="m20 15-5-5L5 19" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-[#514F36]">تصویر صفحه</h2>
                            <p class="text-xs text-[#89856B] mt-1">تصویر و متن همراه آن</p>
                        </div>
                    </div>

                    <div class="p-5 lg:p-6 space-y-5">

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                            <div>
                                <label for="image_title" class="block text-sm font-bold text-[#405444] mb-2">
                                    عنوان تصویر
                                </label>

                                <input type="text" name="image_title" id="image_title"
                                    value="{{ $aboutUs?->image_title }}" placeholder="عنوان تصویر را وارد کنید..."
                                    class="w-full rounded-xl border border-[#E2DED1] bg-[#FCFBF7] px-4 py-3 text-sm text-[#354C3C] outline-none transition focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20">
                            </div>

                            <div>
                                <label for="image_subtitle" class="block text-sm font-bold text-[#405444] mb-2">
                                    زیرعنوان تصویر
                                </label>

                                <input type="text" name="image_subtitle" id="image_subtitle"
                                    value="{{ $aboutUs?->image_subtitle }}" placeholder="زیرعنوان تصویر را وارد کنید..."
                                    class="w-full rounded-xl border border-[#E2DED1] bg-[#FCFBF7] px-4 py-3 text-sm text-[#354C3C] outline-none transition focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20">
                            </div>

                        </div>

                        <div>
                            <label for="image" class="block text-sm font-bold text-[#405444] mb-2">
                                انتخاب تصویر
                            </label>

                            <div class="rounded-2xl border-2 border-dashed border-[#B8C5A5] bg-[#F8F7EF] p-5 lg:p-7">

                                <div class="flex flex-col lg:flex-row items-center gap-5">

                                    <div class="w-full lg:w-1/3">
                                        @if ($aboutUs?->image)
                                            <img src="{{ asset('storage/' . $aboutUs->image) }}" alt="تصویر درباره ما"
                                                class="w-full max-h-52 object-contain rounded-xl">
                                        @else
                                            <div
                                                class="h-40 rounded-xl bg-[#EAEBDD] flex flex-col items-center justify-center gap-3">
                                                <svg class="w-12 h-12 text-[#87936B]" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5" d="M4 5h16v14H4z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5" d="m4 16 5-5 4 4 3-3 4 4" />
                                                </svg>
                                                <span class="text-xs text-[#81876C]">پیش‌نمایش تصویر</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex-1 text-center lg:text-right">
                                        <p class="text-sm font-bold text-[#405444] mb-2">
                                            تصویر موردنظر خود را انتخاب کنید
                                        </p>

                                        <p class="text-xs text-[#898B78] mb-4">
                                            فرمت‌های مجاز: JPG، PNG و WEBP
                                        </p>

                                        <input type="file" name="image" id="image" accept="image/*"
                                            class="block w-full text-sm text-[#69745E]
                                        file:ml-4 file:rounded-lg file:border-0
                                        file:bg-[#647B58] file:px-4 file:py-2.5
                                        file:text-sm file:font-bold file:text-white
                                        hover:file:bg-[#506747] file:cursor-pointer">
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end mt-7">
                    <button type="button" onclick="showText(this)"
                        class="flex items-center justify-center gap-2 rounded-xl bg-[#294A38] hover:bg-[#1E3F34] text-white font-bold text-sm px-9 py-3.5 shadow-md shadow-[#294A38]/20 transition duration-200 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        ذخیره اطلاعات
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        let message = document.getElementById('message');
        let messageContent = message.children[0];

        function showText(el) {
            let title = document.getElementById('title');

            if (title.value.trim() === '') {
                messageContent.innerHTML = `
                <div class="text-sm font-bold text-red-500">
                    لطفاً یک عنوان وارد کنید.
                </div>
            `;

                showMessage('open');
                setTimeout(() => showMessage('close'), 2000);
                title.focus();
            } else {
                messageContent.innerHTML = `
                <div class="text-sm font-bold text-[#42634F]">
                    در حال ذخیره اطلاعات...
                </div>
            `;

                showMessage('open');

                el.disabled = true;
                el.classList.add('opacity-60', 'cursor-not-allowed');

                document.getElementById('form').submit();
            }
        }

        function showMessage(state) {
            if (state === 'open') {
                message.classList.remove('top-[-100px]');
                message.classList.add('top-5');
            } else {
                message.classList.remove('top-5');
                message.classList.add('top-[-100px]');
            }
        }
 
        const successMessage = document.getElementById('successMessage')

        if (successMessage && !successMessage.classList.contains('invisible')) {
            setTimeout(() => {
                successMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        const passwordUpdate = document.getElementById('passwordUpdate')

        if (passwordUpdate && !passwordUpdate.classList.contains('invisible')) {
            setTimeout(() => {
                passwordUpdate.classList.add(
                    'invisible',
                    'opacity-0',
                    '-translate-y-4'
                )
            }, 3000)
        }
    </script>

@endsection
