<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('logo/faveicon.png') }}" type="image/x-icon">
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{asset('js/tailwind.js')}}"></script>

    <title>ورود | شهرپشم</title>
    <style>
        input {
            transition: all 0.3s ease;
            color: #7AB39D !important;
        }

        input::placeholder {
            color: #9ca3af !important;
            opacity: 1;
        }

        /* حالت focus */
        input:focus {
            border-color: #4D806D !important;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1) !important;
            color: #4D806D !important;
            outline: none !important;
        }


        input:focus::placeholder {
            color: #6AA28D !important;
            opacity: 0.8;
        }ً


        input:focus + span svg,
        .group:focus-within span svg {
            color: #4D806D !important;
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
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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


        .footer-purple {
            background: linear-gradient(to right, #8b5cf6, #a78bfa, #8b5cf6);
        }
    </style>
</head>

<body class="">

<div class="absolute -top-5 invisible opacity-0 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out"
     id="message"></div>

<div class="w-full min-h-screen flex justify-center items-center flex-row-reverse">
    <div class="hidden md:flex md:w-6/12 md:h-screen items-center justify-center overflow-hidden">
        @if(!empty($setting['loginImage']))
            <img class="hidden md:block w-full h-full max-h-screen object-contain object-center" src="{{ asset('storage/'.$setting['loginImage']) }}" alt="تصویر صفحه ورود">
        @else
            <img class="hidden md:block w-full h-full max-h-screen object-contain object-center" src="{{ asset('img/login.png') }}" alt="تصویر صفحه ورود">
        @endif
    </div>

    <!-- بخش فرم ورود -->
    <div class="w-full md:w-6/12 bg-white h-full flex flex-col max-md:justify-center justify-center mt-5 items-center px-4 lg:w-1/2">
        <div class="w-full flex flex-col items-center justify-center md:justify-center lg:w-115 md:w-10/12 px-4 animate-fadeIn">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">{{ $setting['loginTitle'] ?? 'ورود به حساب کاربری' }}</h1>
            <p class="text-gray-500 text-sm mb-8">{{ $setting['loginSubTitle'] ?? 'برای ورود اطلاعات خود را وارد کنید' }}</p>

            <div class="flex flex-col w-full">
                <form action="{{ route('user.check') }}" class="flex flex-col items-center my-2 gap-4 w-full"
                      id="loginForm"
                      method="post">
                    @csrf

                    <!-- فیلد شماره تلفن -->
                    {{-- <div class="relative w-full group">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#1E3F34]-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </span>
                        <input type="text"
                            class="w-full pr-10 pl-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#1E3F34]/20 focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#1E3F34] bg-gray-50/50"
                            name="phoneNumber"
                            placeholder="شماره تلفن"
                            dir="ltr">
                    </div> --}}
                    <div class="relative w-full group @error('phoneNumber') mb-5 @enderror">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#1E3F34]-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </span>
                        <input type="text"
                               inputmode="numeric"
                               autocomplete="tel"
                               class="w-full pr-10 pl-4 py-3 rounded-xl border-2 @error('phoneNumber') border-red-500 @enderror border-gray-200 focus:border-[#1E3F34]-500 focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#1E3F34]/30 bg-gray-50/50"
                               name="phoneNumber"
                               id="phoneNumber"
                               placeholder="شماره تلفن" value="{{ old('phoneNumber') }}" required>
                        @error('phoneNumber')
                        <span class="text-red-500 text-sm absolute bg-white right-3 -bottom-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- فیلد کلمه عبور -->
                    <div class="w-full" id="loginWay">
                        <div class="relative w-full group @error('code') mb-5 @enderror flex gap-3">
                            <div class="w-3/4">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#1E3F34]-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                    </span>
                                <input type="text"
                                       inputmode="numeric"
                                       autocomplete="one-time-code"
                                       class="w-full pr-10 pl-4 py-3 rounded-xl border-2 @error('code') border-red-500 @enderror border-gray-200 focus:border-[#1E3F34]-500 focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#1E3F34]/30 bg-gray-50/50"
                                       name="code"
                                       id="code"
                                       placeholder="کد ارسال شده">
                                @error('code')
                                <span class="text-red-500 text-sm absolute bg-white right-3 -bottom-6">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="button" id="countDown"
                                    class="w-1/4 text-sm rounded-xl bg-[#1E3F34] text-white cursor-pointer"
                                    onclick="sendCode(this)">ارسال کد
                            </button>
                        </div>
                        {{--                            <div class="relative w-full group">--}}
                        {{--                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#1E3F34]-500 transition-colors">--}}
                        {{--                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
                        {{--                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>--}}
                        {{--                                    </svg>--}}
                        {{--                                </span>--}}
                        {{--                                <input type="password"--}}
                        {{--                                    class="w-full pr-10 pl-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#1E3F34]-500 focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#1E3F34]/30 bg-gray-50/50"--}}
                        {{--                                    name="password" --}}
                        {{--                                    id="password"--}}
                        {{--                                    placeholder="کلمه عبور">--}}
                        {{--                            </div>--}}
                    </div>

                    <!-- گزینه‌های اضافی -->
                    <div class="w-full flex items-center justify-between mt-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox"
                                   class="w-4 h-4 rounded border-gray-300 text-[#1E3F34]/90 focus:[#1E3F34]">
                            <span class="text-sm text-gray-600">مرا به خاطر بسپار</span>
                        </label>
                        <button type="button"
                                id="changeLoginWay"
                                class="text-sm text-[#1E3F34]/90 hover:text-[#1E3F34] transition-colors font-medium cursor-pointer"
                                onclick="loginWithPassKey(this)">ورود با رمز عبور
                        </button>
                    </div>

                    <!-- دکمه ورود -->
                    <button type="submit"
                            id="submitBtn"
                            class="bg-[#1E3F34] w-full text-center text-white p-3.5 rounded-xl font-medium text-lg mt-4 cursor-pointer shadow-lg shadow-[#1E3F34]-200"
                            onclick="loginToAccount(event, 'code')">
                        ورود به حساب
                    </button>

                    <!-- لینک ثبت نام -->
                    <div class="w-full text-center mt-4">
                            <span class="text-gray-600">
                                حساب کاربری ندارید؟
                                <a href="{{ route('signup') }}"
                                   class="text-[#1E3F34] font-semibold hover:[#1E3F34] transition-colors mr-1">
                                    ثبت نام کنید!
                                </a>
                            </span>
                    </div>
                </form>
            </div>


        </div>
    </div>
</div>


<div class="fixed w-full h-dvh top-0 right-0 bg-black/50 transition-all duration-300 flex justify-center items-center invisible opacity-0"
     id="loader">
    <div class="w-11/12 lg:w-1/3 p-5 rounded-xl bg-white flex flex-col items-center justify-center gap-4 lg:gap-8">
        <div class="size-16 rounded-full border-4 border-[#6AA28D] border-t-4 border-t-white animate-spin"></div>
        <span class="lg:text-lg font-bold text-[#6AA28D]">لطفا شکیبا باشید ...</span>
    </div>
</div>

<!-- فوتر موبایل -->
<footer class="md:hidden">
    <div class="bg-[#1E3F34] w-full min-h-12 fixed bottom-0 right-0 flex flex-row gap-4 justify-center items-center text-white shadow-lg px-3 py-2 z-40">
        <div class="flex items-center gap-2"><span class="text-sm">آکادمی فائوس</span></div>
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting['loginPhoneNumber'] ?? '09147794595') }}" class="text-sm hover:underline flex items-center gap-1" dir="ltr">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 19 3 14.284 3 6V5z"></path></svg>
            <b>{{ $setting['loginPhoneNumber'] ?? '09147794595' }}</b>
        </a>
    </div>
</footer>

<!-- شماره تماس دسکتاپ -->
<div class="hidden md:block fixed bottom-4 left-4 z-40">
    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting['loginPhoneNumber'] ?? '09147794595') }}" class="flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow-lg hover:shadow-xl transition-shadow border border-[#1E3F34]-100">
        <div class="w-8 h-8 bg-[#1E3F34]/10 rounded-full flex items-center justify-center">
            <svg class="w-4 h-4 text-[#1E3F34]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
            </svg>
        </div>
        <span class="text-gray-700 font-medium">{{ $setting['loginPhoneNumber'] ?? '09147794595' }}</span>
    </a>
</div>

<!-- دکمه بازگشت به خانه -->
<a href="{{ route('home') }}" class="fixed top-5 right-5 z-40 flex items-center gap-2 bg-[#1E3F34]/10 hover:bg-[#1E3F34]/30 text-[#1E3F34]/90 hover:text-[#1E3F34] px-4 py-2.5 rounded-2xl transition-all duration-300 shadow-sm hover:shadow-md border border-[#1E3F34]/60 backdrop-blur-sm font-medium text-sm group">
    <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"></path></svg>
    <span>خانه</span>
</a>

<script>
    let message = document.getElementById('message');
    let submitBtn = document.getElementById('submitBtn');
    let loginForm = document.getElementById('loginForm');
    let phoneNumber = document.getElementById('phoneNumber');
    let password = document.getElementById('password');
    let loginWay = document.getElementById('loginWay');
    let code = document.getElementById('code');
    let changeLoginWayBtn = document.getElementById('changeLoginWay');
    let link = "{{ url('/') }}/";

    // تایمر مستقل از روش ورود باقی می‌ماند؛ تغییر روش، تایمر را متوقف نمی‌کند.
    let countdownInterval = null;
    let remainingSeconds = 0;
    let sendCodeRequestInProgress = false;

    function loader(status) {
        let loaderElement = document.getElementById('loader');
        if (!loaderElement) return;

        if (status === 'open') {
            loaderElement.classList.remove('invisible', 'opacity-0');
            loaderElement.classList.add('visible', 'opacity-100');
        } else if (status === 'close') {
            loaderElement.classList.remove('visible', 'opacity-100');
            loaderElement.classList.add('invisible', 'opacity-0');
        }
    }

    function loginToAccount(e, way) {
        e.preventDefault();

        password = document.getElementById('password');
        code = document.getElementById('code');

        if (phoneNumber.value.trim() === '') {
            openMessage('وارد کردن شماره تلفن الزامی است');
            return;
        }

        if (way === 'code' && (!code || code.value.trim() === '')) {
            openMessage('وارد کردن کد ارسال شده الزامی است');
            return;
        }

        if (way === 'password' && (!password || password.value === '')) {
            openMessage('وارد کردن رمز عبور الزامی است');
            return;
        }

        loader('open');

        if (way === 'code') {
            $.ajax({
                url: link + 'api/checkCode',
                type: 'POST',
                dataType: 'json',
                data: {
                    phoneNumber: phoneNumber.value,
                    code: code.value
                },
                success: function (response) {
                    if (response) {
                        loginForm.submit();
                    } else {
                        loader('close');
                        openMessage('کد وارد شده نامعتبر است');
                    }
                },
                error: function () {
                    loader('close');
                    openMessage('خطا در بارگیری اطلاعات');
                }
            });
        } else if (way === 'password') {
            $.ajax({
                url: link + 'api/checkPassKey',
                type: 'POST',
                dataType: 'json',
                data: {
                    phoneNumber: phoneNumber.value,
                    password: password.value
                },
                success: function (data) {
                    loader('close');

                    if (data.response === 'correct') {
                        loginForm.submit();
                    } else if (data.response === 'userNotFound') {
                        // کاربر ثبت‌نام نکرده است؛ فقط پیام نمایش داده می‌شود و در همین صفحه می‌ماند.
                        openMessage('شما قبلاً ثبت‌نام نکرده‌اید');
                    } else if (data.response === 'incorrectPassword') {
                        openMessage('رمز عبور نامعتبر');
                    } else if (data.response === 'passwordNull') {
                        location.assign("{{ url('/setPassword') }}/" + data.userId);
                    }
                },
                error: function () {
                    loader('close');
                    openMessage('خطا در دریافت اطلاعات');
                }
            });
        }
    }

    function loginWithActivationCode(el) {
        loginWay.innerHTML = '';
        submitBtn.setAttribute('onclick', 'loginToAccount(event, "code")');
        el.setAttribute('onclick', 'loginWithPassKey(this)');
        el.innerText = 'ورود با رمز عبور';

        let element = document.createElement('div');
        element.classList = 'relative w-full group flex gap-3';
        element.innerHTML = `
            <div class="w-3/4">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#1E3F34]-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </span>
                <input type="text" inputmode="numeric" autocomplete="one-time-code"
                    class="w-full pr-10 pl-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#1E3F34]-500 focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#1E3F34]-200 bg-gray-50/50"
                    name="code" id="code" placeholder="کد ارسال شده">
            </div>
            <button type="button" id="countDown"
                class="w-1/4 text-sm rounded-xl bg-[#1E3F34] text-white cursor-pointer"
                onclick="sendCode(this)">ارسال کد</button>
        `;
        loginWay.appendChild(element);
        updateSendCodeButton();
    }

    function loginWithPassKey(el) {
        loginWay.innerHTML = '';
        submitBtn.setAttribute('onclick', 'loginToAccount(event, "password")');
        el.setAttribute('onclick', 'loginWithActivationCode(this)');
        el.innerText = 'ورود با رمز یکبار مصرف';

        let element = document.createElement('div');
        element.classList = 'relative w-full group';
        element.innerHTML = `
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#1E3F34]-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </span>
            <input type="password"
                class="w-full pr-10 pl-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#1E3F34]-500 focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#1E3F34]-200 bg-gray-50/50"
                name="password" id="password" placeholder="کلمه عبور">
        `;
        loginWay.appendChild(element);
    }

    function updateSendCodeButton() {
        const button = document.getElementById('countDown');
        if (!button) return;

        if (sendCodeRequestInProgress) {
            button.disabled = true;
            button.classList.remove('cursor-pointer');
            button.classList.add('cursor-not-allowed');
            button.innerHTML = "<div class='size-8 mx-auto border-2 border-white border-t-transparent rounded-full animate-spin'></div>";
            return;
        }

        if (remainingSeconds > 0) {
            const minute = Math.floor(remainingSeconds / 60);
            const seconds = remainingSeconds % 60;

            button.disabled = true;
            button.classList.remove('cursor-pointer', 'bg-[#1E3F34]');
            button.classList.add('cursor-not-allowed', 'bg-[#1E3F34]/50');
            button.classList.add('opacity-70');
            button.setAttribute('dir', 'ltr');
            button.innerText = minute.toString().padStart(2, '0') + ' : ' + seconds.toString().padStart(2, '0');
        } else {
            button.disabled = false;
            button.classList.remove('cursor-not-allowed', 'bg-[#1E3F34]/50', 'opacity-70');
            button.classList.add('cursor-pointer', 'bg-[#1E3F34]');
            button.removeAttribute('dir');
            button.innerText = 'ارسال مجدد';
        }
    }

    function sendCode(el) {
        // در صورت فعال بودن درخواست یا باقی بودن زمان تایمر، ارسال مجدد ممنوع است.
        if (sendCodeRequestInProgress || remainingSeconds > 0 || el.disabled) return;

        if (phoneNumber.value.trim() === '') {
            openMessage('وارد کردن شماره تلفن الزامی است');
            return;
        }

        sendCodeRequestInProgress = true;
        updateSendCodeButton();

        $.ajax({
            url: link + 'api/sendActivationCode',
            type: 'POST',
            dataType: 'json',
            data: {
                phoneNumber: phoneNumber.value
            },
            success: function (response) {
                sendCodeRequestInProgress = false;

                if (!response) {
                    updateSendCodeButton();
                    openMessage('کاربر قبلاً با این شماره ثبت نام نکرده است');
                    setTimeout(closeMessage, 2000);
                    return;
                }

                // تایمر مستقل از نمایش فرم است؛ حتی با رفتن به حالت رمز عبور ادامه دارد.
                startActivationCodeTimer();
            },
            error: function () {
                sendCodeRequestInProgress = false;
                updateSendCodeButton();
                openMessage('خطا در دریافت داده!');
                setTimeout(closeMessage, 2000);
            }
        });
    }

    function startActivationCodeTimer() {
        if (countdownInterval) {
            clearInterval(countdownInterval);
        }

        remainingSeconds = 120; // دو دقیقه
        updateSendCodeButton();

        countdownInterval = setInterval(function () {
            if (remainingSeconds > 0) {
                remainingSeconds--;
            }

            updateSendCodeButton();

            if (remainingSeconds <= 0) {
                clearInterval(countdownInterval);
                countdownInterval = null;

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                });

                $.ajax({
                    url: link + 'api/removeActivationCode',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        phoneNumber: phoneNumber.value
                    },
                    error: function () {
                        openMessage('خطا در حذف کد منقضی شده');
                    }
                });
            }
        }, 1000);
    }

    function openMessage(content) {
        message.innerHTML = '';
        let element = document.createElement('div');
        element.classList = 'bg-white rounded-md flex items-center justify-center shadow-md';
        element.innerHTML = `
            <div class="p-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 fill-gray-800 cursor-pointer" onclick="closeMessage()" viewBox="0 0 384 512">
                    <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                </svg>
            </div>
            <span class="text-sm text-red-500 py-3 pl-3 pr-0 inline-block">${content}</span>`;
        message.appendChild(element);
        message.classList.remove('-top-5', 'invisible', 'opacity-0');
        message.classList.add('top-10');
    }

    function closeMessage() {
        message.classList.remove('top-10');
        message.classList.add('-top-5', 'invisible', 'opacity-0');
    }
</script>
</body>

</html>
