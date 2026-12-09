@extends('app.document')
@section('title', 'فروشگاه پهباد | سبد خرید')
@section('content')
        <!-- Header -->
        <header class="bg-white border-b border-gray-100">
            <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
                <a href="{{ route('home') }}" class="text-lg font-bold text-gray-800">فروشگاه پهباد</a>
                {{-- <a href="#" class="text-sm text-gray-500 hover:text-gray-800 transition">ادامه خرید</a> --}}
            </div>
        </header>

        <!-- Main -->
        <main class="max-w-5xl mx-auto px-4 py-4 lg:py-8">
            <h1 class="text-lg lg:text-2xl font-bold text-gray-800 mb-3 lg:mb-6">سبد خرید</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" >

                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-3" id="cartItemsBlock">
                   {{--  @foreach(Auth::user()->carts as $cart)
                    <!-- Item 1 -->
                        @if ($cart->product)
                            <div class="bg-white rounded-2xl p-4 flex gap-4 items-center shadow-sm border border-gray-100 parentItem">
                                <div
                                    class="w-16 h-20 sm:w-20 sm:h-24 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-xl flex items-center justify-center text-2xl shrink-0">
                                    <img src="{{ asset('storage/'.$cart->product->image) }}" class="size-full object-cover" alt="">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 text-sm sm:text-base truncate">{{ $cart->product->title }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5 mb-5">{{ $cart->product->summary }}</p>
                                    <div class="w-full lg:w-1/4 p-2 bg-green-700 flex gap-2 justify-center items-center rounded-xl" data-product-id="{{ $cart->product_id }}">
                                        <button onclick="setCount(this)" class="w-1/3 text-lg font-bold text-white flex justify-center items-center cursor-pointer" data-state="+">+</button>
                                        <input type="number" class="w-1/3 text-sm text-center outline-none text-white" readonly value="{{ $cart->quantity }}">
                                        <button onclick="setCount(this)" class="w-1/3 text-lg font-bold text-white flex justify-center items-center cursor-pointer" data-state="-">-</button>
                                    </div>
                                </div>
                                <div class="text-left shrink-0">
                                    <p class="font-bold text-gray-800 text-sm sm:text-base in-fa price">{{ $cart->product->secondary_price ? $cart->product->secondary_price*$cart->quantity : $cart->product->primary_price*$cart->quantity }}</p>
                                    <p class="text-xs text-gray-400">تومان</p>
                                </div>
                            </div>
                        @endif
                        @if ($cart->pack)
                            <div class="bg-white rounded-2xl p-4 flex gap-4 items-center shadow-sm border border-gray-100 parentItem">
                                <div
                                    class="w-16 h-20 sm:w-20 sm:h-24 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-xl flex items-center justify-center text-2xl shrink-0">
                                    <img src="{{ asset('storage/'.$cart->pack->image) }}" class="size-full object-cover" alt="">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 text-sm sm:text-base truncate">{{ $cart->pack->title }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5 mb-5">{{ $cart->pack->summary }}</p>
                                    <div class="w-full lg:w-1/4 p-2 bg-green-700 flex gap-2 justify-center items-center rounded-xl" data-pack-id="{{ $cart->pack_id }}">
                                        <button onclick="setPackCount(this)" class="w-1/3 text-lg font-bold text-white flex justify-center items-center cursor-pointer" data-state="+">+</button>
                                        <input type="number" class="w-1/3 text-sm text-center outline-none text-white" readonly value="{{ $cart->quantity }}">
                                        <button onclick="setPackCount(this)" class="w-1/3 text-lg font-bold text-white flex justify-center items-center cursor-pointer" data-state="-">-</button>
                                    </div>
                                </div>
                                <div class="text-left shrink-0">
                                    <p class="font-bold text-gray-800 text-sm sm:text-base in-fa price">{{ $cart->pack->secondary_price ? $cart->pack->secondary_price*$cart->quantity : $cart->pack->primary_price*$cart->quantity }}</p>
                                    <p class="text-xs text-gray-400">تومان</p>
                                </div>
                            </div>
                        @endif
                    @endforeach --}}
                </div>

                <!-- Summary -->
                {{-- @if(count(Auth::user()->carts)) --}}
                <aside class="lg:col-span-1 hidden" id="totalBlock">
                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 lg:sticky lg:top-6">
                        <h2 class="font-bold text-gray-800 mb-4">خلاصه سفارش</h2>

                        <div class="space-y-2.5 text-sm discountBlock">
                            {{-- <div class="flex justify-between text-gray-600">
                                <span>جمع کالاها</span>
                                <span class="in-fa">{{ $totalPrice }} تومان</span>
                            </div> 
                            <div class="flex justify-between text-gray-600">
                                <span>هزینه ارسال</span>
                                <span>۳۵,۰۰۰ تومان</span>
                            </div> --}}
                            {{-- @if ($totalDiscount) --}}
                                <div class="justify-between text-emerald-600 hidden">
                                    <span>تخفیف</span>
                                    <span class="in-fa" id="discountEl">0</span>
                                </div>
                            {{-- @endif --}}
                        </div>

                        <div class="border-t border-dashed border-gray-200 my-4"></div>

                        <div class="flex justify-between items-center mb-5">
                            <span class="font-bold text-gray-700">مبلغ قابل پرداخت</span>
                            <div class="text-left">
                                <p class="font-bold text-lg text-gray-900 in-fa" id="totalPriceEl">0</p>
                                <p class="text-xs text-gray-400">تومان</p>
                            </div>
                        </div>
                        
                        <a href="{{ route('checkout') }}"
                            class="w-full block text-center bg-gray-900 hover:bg-gray-800 text-white font-medium py-3 rounded-xl transition">
                            تکمیل خرید
                        </a>
                       
                        <p class="text-xs text-gray-400 text-center mt-3">
                            ارسال رایگان برای خرید بالای ۵۰۰ هزار تومان
                        </p>
                    </div>
                </aside>
                {{-- @endif --}}

            </div>
        </main>
        <script>
            window.currentPage = 'cart'
        </script>
<script src="{{ asset('js/cartPage.js') }}"></script>
@endsection
        