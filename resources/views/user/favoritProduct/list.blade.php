```blade
@extends('admin.app.dashboard')

@section('title', 'محصولات پسندیده من')

@section('content')
    <section class="container mx-auto px-4 py-8" dir="rtl">

        <div class="mb-6">
            <h1 class="text-xl font-bold text-gray-800">
                محصولات پسندیده من
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                محصولاتی که به لیست پسندیده‌های خود اضافه کرده‌اید.
            </p>
        </div>

        @if(isset($favorites) && $favorites->count() > 0)

            <div class="space-y-4">

                @foreach($favorites as $favorite)

                    @if($favorite)

                        <div class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">

                            {{-- تصویر محصول --}}
                            <div class="h-28 w-full shrink-0 overflow-hidden rounded-lg bg-gray-50 sm:w-28">
                                <img 
                                    @if($favorite->media_path)
                                        src="{{asset('storage/'.$favorite->media_path)}}"
                                    @else
                                        src="{{asset('img/defaultPicture.jpg')}}"
                                    @endif
                                    alt="{{ $favorite->title }}"
                                    class="h-full w-full object-contain"
                                >
                            </div>

                            {{-- اطلاعات محصول --}}
                            <div class="flex-1">
                                <h2 class="text-base font-bold text-gray-800">
                                    {{ $favorite->title }}
                                </h2>

                                <p class="mt-2 line-clamp-2 text-sm leading-7 text-gray-500">
                                    {{ $favorite->summary ?? 'توضیحاتی برای این محصول ثبت نشده است.' }}
                                </p>
                            </div>

                            {{-- مشاهده محصول --}}
                            <div class="shrink-0">
                                <a
                                    href="{{ route('product.show', $favorite->id) }}"
                                    class="inline-flex w-full items-center justify-center rounded-lg bg-gray-800 px-5 py-3 text-sm font-medium text-white transition hover:bg-gray-700 sm:w-auto"
                                >
                                    مشاهده محصول
                                </a>
                            </div>

                        </div>

                    @endif

                @endforeach

            </div>

            <div class="mt-6">
                {{ $favorites->links() }}
            </div>

        @else

            <div class="rounded-xl border border-gray-200 bg-white px-4 py-12 text-center">

                <div class="mb-4 text-4xl text-gray-300">
                    ♡
                </div>

                <h2 class="text-base font-bold text-gray-700">
                    هنوز محصولی را نپسندیده‌اید
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    محصولات مورد علاقه خود را به لیست پسندیده‌ها اضافه کنید.
                </p>

                <a
                    href="{{ route('product.index') }}"
                    class="mt-5 inline-flex rounded-lg bg-gray-800 px-5 py-3 text-sm text-white transition hover:bg-gray-700"
                >
                    مشاهده محصولات
                </a>

            </div>

        @endif

    </section>
@endsection
```