<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <link rel="shortcut icon" href="{{ asset('logo/faveicon.png') }}" type="image/x-icon">
    <title>ذخیره رمز عبور | شهرپشم</title>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <style>
        input:focus {
            border-color: #4D806D !important;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1) !important;
            outline: none !important;
        }

        input:focus + span svg,
        .group:focus-within span svg {
            color:  #4D806D !important;
        }

        input {
            transition: all 0.3s ease;
            color: #7AB39D !important;
        }

        input::placeholder {
            color: #9ca3af !important;
            opacity: 1;
        }

        input:focus::placeholder {
            color: #6AA28D !important;
            opacity: 0.8;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-background-clip: text;
            -webkit-text-fill-color: #6AA28D !important;
            transition: background-color 5000s ease-in-out 0s;
            box-shadow: inset 0 0 20px 20px #f5f3ff !important;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fadeIn {
            animation: fadeIn 0.8s ease-out;
        }

        .bg-purple-gradient {
            background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 50%, #7c3aed 100%);
        }

        .btn-purple {
            background: linear-gradient(to left, #8b5cf6, #a78bfa);
            transition: all 0.3s ease;
        }

        .btn-purple:hover {
            background: linear-gradient(to left, #7c3aed, #8b5cf6);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(139, 92, 246, 0.3);
        }

        .btn-purple:disabled {
            background: linear-gradient(to left, #d1d5db, #9ca3af);
            transform: none;
            box-shadow: none;
            cursor: not-allowed;
        }

        .footer-purple {
            background: linear-gradient(to right, #8b5cf6, #a78bfa, #8b5cf6);
        }

        .closeButtonXmark:hover svg path {
            fill: #8b5cf6 !important;
        }
    </style>
</head>

<body class="">
<div class="absolute -top-5 invisible opacity-0 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out" id="message"></div>
<div class="w-full flex justify-center items-center flex-row-reverse">
    <div class="md:w-6/12">
        <img class="hidden md:block" src="{{ asset('img/login.png') }}" alt="">
    </div>

    <!-- بخش فرم ثبت نام -->
    <div class="w-full bg-white flex justify-center md:px-5 mt-20 lg:w-1/2">
        <div class="flex flex-col items-center justify-center w-full animate-fadeIn">

            <h1 class="md:text-2xl font-bold text-gray-800 text-base">ذخیره رمز عبور</h1>
            <p class="text-gray-500 text-sm mb-4">اطلاعات شما قبلا ذخیره شده است. لطفا رمز عبور خود را ذخیره کنید</p>

            <div class="w-10/12 md:w-1/2 mx-auto flex flex-col">
                <form action="{{ route('savePassword', $user->id) }}"
                      class="w-full flex flex-col items-center my-2 gap-3 md:gap-4" method="post" id="signupForm">
                    @csrf
                    <!-- فیلد شماره تلفن -->
                    <div class="relative w-full group @error('phoneNumber') mb-5 @enderror">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#1E3F34] transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </span>
                        <input type="number" min="0"
                               class="w-full pr-10 in-fa pl-4 py-3 rounded-xl border-2 @error('phoneNumber') border-red-500 @enderror border-gray-200 focus:border-purple-500 focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#1E3F34]/30 bg-gray-50/50"
                               name="phoneNumber"
                               id="phoneNumber"
                               readonly
                               placeholder="شماره تلفن" value="{{ old('phoneNumber', $user->phoneNumber) }}" required>
                        @error('phoneNumber')
                        <span class="text-red-500 text-sm absolute bg-white right-3 -bottom-6">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- فیلد کلمه عبور -->
                    <div class="relative w-full group @error('password') mb-5 @enderror">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-purple-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </span>
                        <input type="password"
                               class="w-full pr-10 pl-4 py-3 rounded-xl border-2 @error('password') border-red-500 @enderror border-gray-200 focus:border-purple-500 focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#1E3F34]/30 bg-gray-50/50"
                               name="password" id="password" placeholder="کلمه عبور" required value="{{ old('password') }}">
                        @error('password')
                        <span class="text-red-500 text-sm absolute bg-white right-3 -bottom-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- دکمه ثبت نام -->
                    <button type="submit"
                            class="bg-[#1E3F34] w-full text-center text-white p-3.5 rounded-xl font-medium text-lg mt-4 cursor-pointer shadow-lg shadow-[#1E3F34]/20"
                            id="signupButton">
                        ذخیره
                    </button>

                    <!-- لینک ورود -->
                    <div class="w-full text-center mt-2">
                            <span class="text-sm text-gray-600">
                                قبلاً ثبت نام کرده‌اید؟
                                <a href="{{ route('login') }}" class="text-[#1E3F34]/90 font-bold hover:text-[#1E3F34] transition-colors mr-1">
                                    وارد شوید
                                </a>
                            </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="fixed w-full h-dvh top-0 right-0 bg-black/50 transition-all duration-300 flex justify-center items-center invisible opacity-0" id="loader">
    <div class="w-11/12 lg:w-1/3 p-5 rounded-xl bg-white flex flex-col items-center justify-center gap-4 lg:gap-8">
        <div class="size-16 rounded-full border-4 border-(--primary-text-color) border-t-4 border-t-white animate-spin"></div>
        <span class="lg:text-lg font-bold text-(--primary-text-color)">لطفا شکیبا باشید ...</span>
    </div>
</div>

<!-- فوتر موبایل -->
<footer class="md:hidden">
    <div class="footer-purple w-full h-12 absolute bottom-0 flex flex-row gap-4 justify-center items-center text-white shadow-lg">
        <div class="flex items-center gap-2">
            <span class="text-sm">آکادمی فائوس</span>
        </div>
        <a href="tel:09147794595" class="text-sm hover:underline flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="#1E3F34" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
            </svg>
            <b>09147794595</b>
        </a>
    </div>
</footer>



<!-- فوتر دسکتاپ -->
<div class="hidden md:block fixed bottom-4 left-4">
    <a href="tel:09147794595" class="flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow-lg hover:shadow-xl transition-shadow border border-purple-100">
        <div class="w-8 h-8 bg-[#1E3F34]/10 rounded-full flex items-center justify-center">
            <svg class="w-4 h-4 text-[#1E3F34]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
            </svg>
        </div>
        <span class="text-gray-700 font-medium">09147794595</span>
    </a>
</div>
<a href="https://shahrpashm.com" class="absolute top-5 right-5 flex items-center gap-2 bg-[#1E3F34]/10 hover:bg-[#1E3F34]/30 text-[#1E3F34]/90 hover:text-[#1E3F34] px-4 py-2.5 rounded-2xl transition-all duration-300 shadow-sm hover:shadow-md border border-[#1E3F34]/60 backdrop-blur-sm font-medium text-sm group">
    <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"></path>
    </svg>
    <span>خانه</span>
</a>

</body>

</html>