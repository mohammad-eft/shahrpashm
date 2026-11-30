
@extends('admin.app.dashboard')

@section('title', 'شهرپشم | ویرایش اطلاعات کاربری')

@section('content')

<div class="w-full px-3 lg:px-6 py-15">

    <div class="w-full bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- عنوان صفحه --}}
        <div class="px-6 py-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-gray-100 text-[#1E3F34] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.1a7.5 7.5 0 0115 0A17.9 17.9 0 0112 22.5c-2.7 0-5.25-.6-7.5-2.4z" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        اطلاعات حساب کاربری
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        اطلاعات حساب خود را در این قسمت ویرایش کنید.
                    </p>
                </div>
            </div>
        </div>

        {{-- فرم --}}
        <form action="{{ route('user.save') }}"
            method="post"
            enctype="multipart/form-data"
            class="w-full p-6 lg:p-8">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                <div class="flex flex-col gap-3">
                    <label class="text-sm font-semibold text-gray-700">نام</label>
                    <input type="text"
                        value="{{ Auth::user()->name }}"
                        name="name"
                        placeholder="نام خود را وارد کنید"
                        class="w-full p-3.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-800 outline-none transition focus:bg-white focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20">
                </div>

                <div class="flex flex-col gap-3">
                    <label class="text-sm font-semibold text-gray-700">نام خانوادگی</label>
                    <input type="text"
                        value="{{ Auth::user()->family }}"
                        name="family"
                        placeholder="نام خانوادگی خود را وارد کنید"
                        class="w-full p-3.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-800 outline-none transition focus:bg-white focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20">
                </div>

                <div class="flex flex-col gap-3 md:col-span-2">
                    <label class="text-sm font-semibold text-gray-700">ایمیل</label>
                    <input type="email"
                        value="{{ Auth::user()->email }}"
                        name="email"
                        placeholder="example@email.com"
                        class="w-full p-3.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-800 outline-none transition focus:bg-white focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20">
                </div>

            </div>

            <div class="flex justify-end mt-8 pt-6 border-t border-gray-100">
                <button type="submit"
                    class="w-full md:w-auto md:min-w-48 bg-[#1E3F34] hover:bg-[#2B5948] text-white font-semibold px-10 py-3.5 rounded-xl cursor-pointer transition duration-200 shadow-sm">
                    ذخیره تغییرات
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
