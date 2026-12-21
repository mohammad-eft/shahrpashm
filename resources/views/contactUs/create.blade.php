
@extends('app.document')
@section('title', ' ارتباط با ما')
@section('content')

    <div class="fixed -top-5 invisible opacity-0 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out"
        id="message"></div>

    <div dir="rtl" class="min-h-screen bg-gradient-to-b from-[#EDF5F0] via-[#F7FAF8] to-white py-8 lg:py-14 mt-20">

        <div class="max-w-6xl w-11/12 mx-auto">

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

                {{-- RIGHT: Ticket Form --}}
                <div class="lg:col-span-3 order-1">

                    <form action="{{ route('contactUs.store') }}" method="post">
                        @csrf

                        <div class="bg-white rounded-3xl border border-[#E4EDE7] shadow-[0_12px_40px_rgba(30,63,52,0.07)] overflow-hidden">

                            {{-- Form Header --}}
                            <div class="px-6 lg:px-9 py-6 border-b border-gray-100 flex items-center gap-3">

                                <div class="w-11 h-11 rounded-xl bg-[#E9F3EB] flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#286044]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M8 7h8M8 11h8M8 15h4m-9 6V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H3z" />
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="font-bold text-gray-800">
                                        ارسال تیکت
                                    </h2>
                                    <p class="text-xs text-gray-400 mt-1">
                                        پیام خود را برای تیم پشتیبانی ارسال کنید.
                                    </p>
                                </div>

                            </div>

                            {{-- Form Fields --}}
                            <div class="p-6 lg:p-8">

                                <div class="space-y-5">

                                    {{-- Phone --}}
                                    <div>
                                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#79A989]"></span>
                                            شماره تماس
                                        </label>

                                        <div class="relative">

                                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[#6AA28D]">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                        d="M3 5a2 2 0 0 1 2-2h3l2 5-2 1.5a16 16 0 0 0 6.5 6.5L16 14l5 2v3a2 2 0 0 1-2 2A18 18 0 0 1 3 5z" />
                                                </svg>
                                            </span>

                                            <input type="tel" name="phoneNumber" id="phoneNumber"
                                                placeholder="09123456789" title="شماره تماس" required dir="ltr"
                                                class="w-full bg-[#F4F8F5] border border-[#E2ECE4] rounded-xl pr-12 pl-4 py-4 text-sm text-gray-700 outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-4 focus:ring-[#6AA28D]/10 placeholder:text-gray-400">

                                        </div>
                                    </div>

                                    {{-- Title --}}
                                    <div>
                                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#79A989]"></span>
                                            عنوان درخواست
                                        </label>

                                        <div class="relative">

                                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[#6AA28D]">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                                </svg>
                                            </span>

                                            <input type="text" name="title"
                                                placeholder="موضوع تیکت را وارد کنید"
                                                required
                                                class="w-full bg-[#F4F8F5] border border-[#E2ECE4] rounded-xl pr-12 pl-4 py-4 text-sm text-gray-700 outline-none transition focus:border-[#6AA28D] focus:bg-white focus:ring-4 focus:ring-[#6AA28D]/10 placeholder:text-gray-400">

                                        </div>
                                    </div>

                                    {{-- Description --}}
                                    <div>
                                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#79A989]"></span>
                                            توضیحات درخواست
                                        </label>

                                        <div class="relative">

                                            <span class="absolute right-4 top-4 text-[#6AA28D]">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                        d="M8 10h8m-8 4h5m-9 6 1.5-4.5A8 8 0 1 1 12 20H4z" />
                                                </svg>
                                            </span>

                                            <textarea name="description" rows="7"
                                                placeholder="پیام خود را با جزئیات اینجا بنویسید..."
                                                required
                                                class="w-full bg-[#F4F8F5] border border-[#E2ECE4] rounded-xl pr-12 pl-4 py-4 text-sm text-gray-700 outline-none transition resize-y focus:border-[#6AA28D] focus:bg-white focus:ring-4 focus:ring-[#6AA28D]/10 placeholder:text-gray-400"></textarea>

                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- Verification Section --}}
                            <div class="px-6 lg:px-8 py-6 bg-gradient-to-br from-[#F3F8F4] to-[#EAF3EC] border-t border-[#E2ECE4]">

                                <div class="mb-4">

                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="w-2 h-2 rounded-full bg-[#397453]"></span>

                                        <p class="text-sm font-bold text-[#254B38]">
                                            تأیید شماره تماس
                                        </p>
                                    </div>

                                    <p class="text-xs text-[#84988B] leading-6">
                                        برای ثبت درخواست، ابتدا شماره تماس خود را با کد پیامکی تأیید کنید.
                                    </p>

                                </div>

                                <div class="flex flex-col sm:flex-row items-stretch gap-3">

                                    {{-- Verification Code --}}
                                    <div class="relative flex-1">

                                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-[#6AA28D]">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm12-10V7a6 6 0 00-12 0v4" />
                                            </svg>
                                        </div>

                                        <input type="text"
                                            name="verificationCode"
                                            id="code"
                                            placeholder="کد تأیید پیامک شده"
                                            maxlength="6"
                                            inputmode="numeric"
                                            autocomplete="one-time-code"
                                            class="w-full min-h-[54px] pr-12 pl-4 rounded-2xl border border-[#DCE8DF] bg-white text-center text-sm font-bold tracking-[0.35em] text-[#254B38] placeholder:text-[#A3B3A8] placeholder:tracking-normal outline-none transition-all duration-300 focus:border-[#397453] focus:ring-4 focus:ring-[#397453]/10 hover:border-[#A9C6B1]">

                                    </div>

                                    {{-- Send Code --}}
                                    <button type="button"
                                        id="countDown"
                                        onclick="sendCode(this)"
                                        class="min-h-[54px] sm:min-w-[180px] flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-white border border-[#BFD7C5] text-[#286044] text-sm font-bold shadow-sm hover:bg-[#E4F0E7] hover:border-[#8EB99A] active:scale-[0.98] transition-all duration-300 cursor-pointer">

                                        <svg class="w-5 h-5 shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M3 8l9 5 9-5M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>

                                        ارسال کد تأیید

                                    </button>

                                    {{-- Submit --}}
                                    <button type="submit"
                                        id="submitButton"
                                        disabled
                                        class="min-h-[54px] sm:min-w-[135px] flex items-center justify-center gap-2 px-7 py-3.5 rounded-2xl bg-gradient-to-l from-[#1E3F34] to-[#397453] text-white text-sm font-bold shadow-md shadow-[#1E3F34]/15 hover:shadow-lg hover:-translate-y-0.5 active:scale-[0.98] transition-all duration-300 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed disabled:shadow-none disabled:hover:translate-y-0">

                                        ثبت درخواست

                                        <svg class="w-5 h-5 rotate-180" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 12h14m-7-7 7 7-7 7" />
                                        </svg>

                                    </button>

                                </div>
                            </div>

                        </div>
                    </form>
                </div>

                {{-- LEFT: Contact Information --}}
                <div class="lg:col-span-2 order-2 space-y-5">

                    {{-- Contact Card --}}
                    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#E4F0E7] to-[#F2F7F2] border border-[#DCEADF] p-6 lg:p-7">

                        <div class="absolute -left-10 -top-10 w-36 h-36 rounded-full bg-[#A7CBAE]/20"></div>

                        <div class="relative">

                            <div class="flex items-center gap-3 mb-6">

                                <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#286044]" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 5a2 2 0 0 1 2-2h3l2 5-2 1.5a16 16 0 0 0 6.5 6.5L16 14l5 2v3a2 2 0 0 1-2 2A18 18 0 0 1 3 5z" />
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-bold text-[#1E3F34]">
                                        {{$setting['contactUsTitle'] ?? 'با ما در ارتباط باشید'}}
                                    </h3>

                                    <p class="text-xs text-[#779282] mt-1">
                                        {{$setting['contactUsSubTitle'] ?? 'برای ارسال انتقادات خود فرم را پر کنید'}}
                                    </p>
                                </div>

                            </div>

                            <div class="space-y-3">

                                {{-- Phone --}}
                                <div class="flex items-center gap-3 bg-white/80 rounded-2xl p-4 border border-white">

                                    <div class="w-10 h-10 shrink-0 rounded-xl bg-[#EAF3EB] flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[#397453]" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M3 5a2 2 0 0 1 2-2h3l2 5-2 1.5a16 16 0 0 0 6.5 6.5L16 14l5 2v3a2 2 0 0 1-2 2A18 18 0 0 1 3 5z" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400 mb-1">شماره تماس</p>
                                        <p class="text-sm font-semibold text-[#254B38]" dir="ltr">
                                            {{$setting['contactUsPhoneNumber'] ?? '09123456789'}}
                                        </p>
                                    </div>

                                </div>

                                {{-- Email --}}
                                <div class="flex items-center gap-3 bg-white/80 rounded-2xl p-4 border border-white">

                                    <div class="w-10 h-10 shrink-0 rounded-xl bg-[#EAF3EB] flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[#397453]" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M3 7l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400 mb-1">ایمیل</p>
                                        <p class="text-sm font-semibold text-[#254B38] break-all">
                                            {{$setting['contactUsEmail'] ?? 'example@gamil.com'}}
                                        </p>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        const phoneNumber = document.getElementById('phoneNumber');
        const submitButton = document.getElementById('submitButton');
        const code = document.getElementById('code');
        const countDown = document.getElementById('countDown');

        let countdownInterval = null;
        let checkCodeTimeout = null;
        let isSendingCode = false;
        let lastSentPhone = '';

        function setSendButtonEnabled(enabled, text = 'ارسال مجدد') {
            countDown.disabled = !enabled;
            countDown.classList.toggle('cursor-no-drop', !enabled);
            countDown.classList.toggle('cursor-pointer', enabled);
            countDown.removeAttribute('dir');
            countDown.innerHTML = enabled ? text : `
                <div class="size-8 mx-auto border-2 border-[#397453] border-t-transparent rounded-full animate-spin"></div>
            `;
        }

        function sendCode(el) {
            const phone = phoneNumber.value.trim();

            if (!phone) {
                openMessage('وارد کردن شماره تلفن الزامی است');
                phoneNumber.focus();
                return;
            }

            // جلوگیری از ارسال چند درخواست هم‌زمان
            if (isSendingCode || el.disabled) return;

            isSendingCode = true;
            setSendButtonEnabled(false);
            submitButton.disabled = true;
            code.value = '';

            $.ajax({
                url: api + 'contact/sendCode',
                type: 'POST',
                dataType: 'json',
                data: { phoneNumber: phone },
                success: function(response) {
                    lastSentPhone = phone;
                    openMessage('کد تأیید ارسال شد');
                    startCounter();
                },
                error: function(xhr) {
                    openMessage(xhr.responseJSON?.message || 'خطا در ارسال کد تأیید!');
                    setSendButtonEnabled(true, 'ارسال کد تأیید');
                },
                complete: function() {
                    isSendingCode = false;
                }
            });
        }

        function startCounter() {
            if (countdownInterval !== null) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }

            let remainingSeconds = 120;
            countDown.disabled = true;
            countDown.classList.add('cursor-no-drop');
            countDown.classList.remove('cursor-pointer');
            countDown.setAttribute('dir', 'ltr');

            const updateCounter = function() {
                const minutes = Math.floor(remainingSeconds / 60);
                const seconds = remainingSeconds % 60;

                countDown.textContent = minutes.toString().padStart(2, '0') +
                    ' : ' + seconds.toString().padStart(2, '0');

                if (remainingSeconds === 0) {
                    clearInterval(countdownInterval);
                    countdownInterval = null;
                    removeActivationCode(lastSentPhone);
                    return;
                }

                remainingSeconds--;
            };

            updateCounter();
            countdownInterval = setInterval(updateCounter, 1000);
        }

        function removeActivationCode(phone) {
            // اگر متغیر link در فایل اصلی تعریف نشده باشد، دکمه باز هم آزاد می‌شود.
            if (typeof link === 'undefined' || !link) {
                setSendButtonEnabled(true, 'ارسال مجدد');
                return;
            }

            $.ajax({
                url: link + 'api/removeActivationCode',
                type: 'POST',
                dataType: 'json',
                data: { phoneNumber: phone },
                complete: function() {
                    // حتی در صورت خطای حذف کد قبلی، دکمه در حالت disabled باقی نمی‌ماند.
                    setSendButtonEnabled(true, 'ارسال مجدد');
                }
            });
        }

        code.addEventListener('input', function() {
            clearTimeout(checkCodeTimeout);
            submitButton.disabled = true;

            const enteredCode = code.value.trim();
            const currentPhone = phoneNumber.value.trim();

            // طول کد را ثابت فرض نمی‌کنیم؛ ممکن است کد 4، 5 یا 6 رقمی باشد.
            if (!enteredCode || !currentPhone) {
                return;
            }

            checkCodeTimeout = setTimeout(function() {
                $.ajax({
                    url: api + 'contact/checkCode',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        phoneNumber: currentPhone,
                        code: enteredCode
                    },
                    success: function(response) {
                        // حفظ منطق پاسخ API در نسخه اصلی پروژه
                        submitButton.disabled = true;
                        if (response) {
                            submitButton.disabled = false;
                        }
                    },
                    error: function() {
                        submitButton.disabled = true;
                        openMessage('بررسی کد تأیید با خطا مواجه شد');
                    }
                });
            }, 300);
        });

        phoneNumber.addEventListener('input', function() {
            submitButton.disabled = true;
            code.value = '';
            clearTimeout(checkCodeTimeout);
        });

        function openMessage(content) {
            const message = document.getElementById('message');
            message.innerHTML = '';

            const element = document.createElement('div');
            element.classList = 'bg-white rounded-md flex items-center justify-center shadow-md';
            element.innerHTML = `
                <div class="p-3">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="size-4 fill-gray-800 cursor-pointer"
                        onclick="closeMessage()"
                        viewBox="0 0 384 512">
                        <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-24.6 0-33.9l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 24.6 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                    </svg>
                </div>
                <span class="text-sm text-red-500 py-3 pl-3 pr-0 inline-block">${content}</span>
            `;

            message.appendChild(element);
            message.classList.remove('-top-5', 'invisible', 'opacity-0');
            message.classList.add('top-10');
            setTimeout(closeMessage, 3000);
        }

        function closeMessage() {
            const message = document.getElementById('message');
            message.classList.remove('top-10');
            message.classList.add('-top-5', 'invisible', 'opacity-0');
        }
    </script>

@endsection
