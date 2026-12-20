
@extends('admin.app.dashboard')
@section('title', 'شهرپشم | ویرایش پروفایل')

@section('content')
<div class="max-w-5xl mx-auto mt-5 lg:mt-8 px-3 lg:px-5 pb-8">

    <form action="{{ route('user.update') }}" method="post"
        class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
        enctype="multipart/form-data">

        @csrf
        <input type="hidden" name="id" value="{{ $user->id }}">

        {{-- Header --}}
        <div class="px-6 py-6 border-b border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EAF2EE] flex items-center justify-center">
                <svg class="w-6 h-6 text-[#1E3F34]" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 100-8m4 18v-2a4 4 0 00-3-3.87M14 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>

            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    اطلاعات پروفایل
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    اطلاعات حساب کاربری خود را مدیریت کنید.
                </p>
            </div>
        </div>

        <div class="p-6 lg:p-8 space-y-7">

            {{-- نمایش خطاهای کلی --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <p class="text-sm font-bold text-red-700 mb-2">
                        لطفاً خطاهای زیر را بررسی کنید:
                    </p>
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <h3 class="text-sm font-bold text-[#1E3F34] mb-5">
                    اطلاعات شخصی
                </h3>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                    {{-- نام --}}
                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            نام
                        </label>
                        <input type="text" name="name"
                            value="{{ old('name', $user->name) }}"
                            placeholder="نام خود را وارد کنید"
                            class="w-full bg-gray-50 border {{ $errors->has('name') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">

                        @error('name')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- نام خانوادگی --}}
                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            نام خانوادگی
                        </label>
                        <input type="text" name="family"
                            value="{{ old('family', $user->family) }}"
                            placeholder="نام خانوادگی خود را وارد کنید"
                            class="w-full bg-gray-50 border {{ $errors->has('family') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">

                        @error('family')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- شماره تلفن --}}
                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            شماره تلفن
                        </label>
                        <input type="text" inputmode="numeric" name="phoneNumber"
                            value="{{ old('phoneNumber', $user->phoneNumber) }}"
                            placeholder="شماره تلفن"
                            required
                            class="w-full bg-gray-50 border {{ $errors->has('phoneNumber') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">

                        @error('phoneNumber')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ایمیل --}}
                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            ایمیل
                        </label>
                        <input type="email" name="email"
                            value="{{ old('email', $user->email) }}"
                            placeholder="example@email.com"
                            class="w-full bg-gray-50 border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">

                        @error('email')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-sm font-bold text-[#1E3F34] mb-5">
                    تنظیمات حساب کاربری
                </h3>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                    {{-- رمز عبور --}}
                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            رمز عبور جدید
                        </label>
                        <input type="password" name="password"
                            placeholder="در صورت تغییر وارد کنید"
                            class="w-full bg-gray-50 border {{ $errors->has('password') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15">

                        <p class="text-xs text-gray-400 mt-2">
                            اگر قصد تغییر رمز را ندارید، این قسمت را خالی بگذارید.
                        </p>

                        @error('password')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- نقش کاربری --}}
                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            نقش کاربری
                        </label>
                        <select name="role"
                            class="w-full bg-gray-50 border {{ $errors->has('role') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-2 focus:ring-[#6AA28D]/15 cursor-pointer">

                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}"
                                    @selected(old('role', $user->roles->first()?->id) == $role->id)>
                                    {{ $role->fa_title }}
                                </option>
                            @endforeach
                        </select>

                        @error('role')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

        </div>

        {{-- Footer --}}
        <div class="px-6 lg:px-8 py-5 bg-gray-50 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-end gap-3">

            <button type="reset"
                class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 text-sm hover:bg-gray-100 transition">
                لغو تغییرات
            </button>

            @can('access',['edit_user'])
                <button type="submit"
                    class="px-7 py-3 rounded-xl bg-[#1E3F34] text-white text-sm font-medium hover:bg-[#2B5949] transition shadow-sm">
                    ذخیره تغییرات
                </button>
            @endcan

        </div>

    </form>
</div>
@endsection
