
@extends('admin.app.dashboard')
@section('title', 'درباره ما')
@section('content')

<div class="w-full pb-6">
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="px-5 py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800">مدیریت درباره ما</h2>
                <p class="text-xs text-gray-500 mt-1">اطلاعات معرفی فروشگاه و تصویر صفحه</p>
            </div>
        </div>

        <div class="p-4 lg:p-6">

            <div class="overflow-x-auto rounded-xl border border-gray-100">

                <table class="w-full min-w-[750px] text-sm text-center">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-4 font-bold">ردیف</th>
                            <th class="px-4 py-4 font-bold">عنوان</th>
                            <th class="px-4 py-4 font-bold">تصویر</th>
                            <th class="px-4 py-4 font-bold">اطلاعات تصویر</th>
                            <th class="px-4 py-4 font-bold">عملیات</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($allAboutUs as $key => $aboutUs)

                            <tr class="hover:bg-gray-50 transition">

                                <!-- Row -->
                                <td class="px-4 py-4 text-gray-600">
                                    {{ $key + 1 }}
                                </td>

                                <!-- Title -->
                                <td class="px-4 py-4">
                                    <span class="font-bold text-gray-800">
                                        {{ $aboutUs->title }}
                                    </span>
                                </td>

                                <!-- Image -->
                                <td class="px-4 py-4">
                                    @if($aboutUs->image)
                                        <img
                                            src="{{ asset('storage/' . $aboutUs->image) }}"
                                            alt="{{ $aboutUs->image_title }}"
                                            class="w-20 h-16 object-cover rounded-lg mx-auto border border-gray-200"
                                        >
                                    @else
                                        <span class="text-xs text-gray-400">
                                            تصویری ثبت نشده
                                        </span>
                                    @endif
                                </td>

                                <!-- Image Information -->
                                <td class="px-4 py-4 text-right">
                                    <div class="flex flex-col gap-2">
                                        <span class="font-bold text-gray-800">
                                            {{ $aboutUs->image_title ?: 'بدون عنوان' }}
                                        </span>

                                        <span class="text-xs text-gray-500">
                                            {{ $aboutUs->image_subtitle ?: 'بدون زیرعنوان' }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        @can('access',['aboutUs'])
                                            <a
                                                href="{{ route('aboutUs.create_edit', [$aboutUs]) }}"
                                                class="w-9 h-9 flex items-center justify-center rounded-lg bg-green-500 hover:bg-green-600 transition"
                                                title="ویرایش"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="w-4 h-4" viewBox="0 0 512 512">
                                                    <path fill="white"
                                                        d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1 377.9 88 407 58.9c9.4-9.4 24.5-9.4 34 0zM209.8 256.2L344 121.9 390.1 168 255.8 302.2c-2.9 2.9-6.5 5-10.4 6.1l-58.5 16.7 16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4z"/>
                                                </svg>
                                            </a>

                                            <a
                                                href="{{ route('aboutUs.delete', [$aboutUs]) }}"
                                                onclick="return confirm('از حذف این اطلاعات مطمئن هستید؟')"
                                                class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-500 hover:bg-red-600 transition"
                                                title="حذف"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="w-4 h-4" viewBox="0 0 448 512">
                                                    <path fill="white"
                                                        d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zM368 128V432c0 17.7-14.3 32-32 32H112c-17.7 0-32-14.3-32-32V128h288z"/>
                                                </svg>
                                            </a>
                                        @endcan

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                        @if($allAboutUs->isEmpty())
                            <tr>
                                <td colspan="5" class="py-10 text-gray-400">
                                    هنوز اطلاعاتی برای درباره ما ثبت نشده است.
                                </td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </div>

        </div>
    </div>
</div>

@endsection
