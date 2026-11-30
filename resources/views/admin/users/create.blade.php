
@extends('admin.app.dashboard')
@section('title', 'شهرپشم | ایجاد کاربر')

@section('content')
<div class="max-w-5xl mx-auto mt-5 lg:mt-8 px-3 lg:px-5 pb-8">

    <form action="{{ route('user.store_user') }}" method="post"
        class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
        enctype="multipart/form-data">

        @csrf

        {{-- Header --}}
        <div class="px-6 py-6 border-b border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EAF2EE] flex items-center justify-center">
                <svg class="w-6 h-6 text-[#1E3F34]" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M12 4v16m8-8H4m16 0a8 8 0 11-16 0 8 8 0 0116 0z"/>
                </svg>
            </div>

            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    ایجاد کاربر جدید
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    اطلاعات کاربر جدید را برای ایجاد حساب وارد کنید.
                </p>
            </div>
        </div>

        {{-- Form --}}
        <div class="p-6 lg:p-8 space-y-7">

            <div>
                <h3 class="text-sm font-bold text-[#1E3F34] mb-5">
                    اطلاعات شخصی
                </h3>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            نام
                        </label>
                        <input type="text" name="name"
                            placeholder="نام کاربر را وارد کنید"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            نام خانوادگی
                        </label>
                        <input type="text" name="family"
                            placeholder="نام خانوادگی کاربر را وارد کنید"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            شماره تلفن
                        </label>
                        <input type="number" name="phoneNumber"
                            placeholder="شماره تلفن"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            ایمیل
                        </label>
                        <input type="email" name="email"
                            placeholder="example@email.com"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-sm font-bold text-[#1E3F34] mb-5">
                    تنظیمات حساب کاربری
                </h3>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            رمز عبور
                        </label>
                        <input type="password" name="password"
                            placeholder="رمز عبور کاربر را وارد کنید"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            نقش کاربری
                        </label>
                        <select name="role"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15 cursor-pointer">

                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">
                                    {{ $role->fa_title }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>
            </div>

        </div>

        {{-- Footer --}}
        <div class="px-6 lg:px-8 py-5 bg-gray-50 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-end gap-3">

            <button type="reset"
                class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 text-sm hover:bg-gray-100 transition">
                پاک کردن اطلاعات
            </button>

            <button type="submit"
                class="px-7 py-3 rounded-xl bg-[#1E3F34] text-white text-sm font-medium hover:bg-[#2B5949] transition shadow-sm">
                ایجاد کاربر
            </button>

        </div>

    </form>
</div>
@endsection
