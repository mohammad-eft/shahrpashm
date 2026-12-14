@extends('app.document')
@section('title', 'درباره ما')
@section('content')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        vazir: ['Ketabyar', 'Tahoma', 'Arial', 'sans-serif']
                    },
                    colors: {
                        brand: '#0b8f4d',
                        brandDark: '#08733e',
                        cream: '#f7f2e9',
                        softGreen: '#edf6ed'
                    },
                    boxShadow: {
                        soft: '0 12px 40px rgba(20, 60, 35, .08)'
                    }
                }
            }
        }
    </script>
    <style>
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Regular.ttf") format("truetype"); font-weight: 400; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Medium.ttf") format("truetype"); font-weight: 500; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Bold.ttf") format("truetype"); font-weight: 700; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-ExtraBold.ttf") format("truetype"); font-weight: 800; font-display: swap; }
    </style>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: Vazirmatn, Tahoma, Arial, sans-serif; }
        .container-x { width: min(1180px, calc(100% - 32px)); margin-inline: auto; }
        .glass { background: rgba(255,255,255,.76); backdrop-filter: blur(12px); }
        .line-title::after {
            content: ""; display: block; width: 46px; height: 3px;
            background: #0b8f4d; border-radius: 99px; margin: 10px auto 0;
        }
        .hero-image { min-height: 420px; }
        @media (max-width: 768px) {
            .hero-image { min-height: 280px; }
        }
    </style>


<div class="bg-white text-slate-800">


<!-- Header -->


<main>

    
<!-- Hero -->
<section id="about" class="bg-cream overflow-hidden py-12 sm:py-16 lg:py-20">
    <div class="container-x">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <!-- Right: About Text -->
            <div class="order-2 lg:order-1 text-right">

                

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.7] text-slate-900">
                    درباره ما
                </h1>

                <h2 class="mt-4 text-xl sm:text-2xl font-bold text-brand leading-relaxed">
                    {{ $aboutUs?->title ?? 'عنوان درباره ما' }}
                </h2>

                <p class="mt-6 text-sm sm:text-base leading-9 text-slate-600 text-justify whitespace-pre-line">
                    {{ $aboutUs?->description ?? 'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک است، چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است، و برای شرایط فعلی تکنولوژی مورد نیاز، و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و سه درصد گذشته حال و آینده، شناخت فراوان جامعه و متخصصان را می طلبد، تا با نرم افزارها شناخت بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی، و فرهنگ پیشرو در زبان فارسی ایجاد کرد، در این صورت می توان امید داشت که تمام و دشواری موجود در ارائه راهکارها، و شرایط سخت تایپ به پایان رسد و زمان مورد نیاز شامل حروفچینی دستاوردهای اصلی، و جوابگوی سوالات پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.' }}
                </p>

                <div class="mt-8 flex items-center gap-3">
                    <span class="w-12 h-1 rounded-full bg-brand"></span>
                    <span class="w-3 h-1 rounded-full bg-brand/30"></span>
                    <span class="w-2 h-1 rounded-full bg-brand/20"></span>
                </div>

            </div>


            <!-- Left: Image -->
            <div class="order-1 lg:order-2 relative">

                <div class="relative rounded-[30px] overflow-hidden bg-softGreen p-3 sm:p-4 shadow-soft">

                    @if($aboutUs?->image)

                        <div class="relative overflow-hidden rounded-[22px] h-[300px] sm:h-[400px] lg:h-[460px]">

                            <img
                                src="{{ $aboutUs->image ? asset('storage/' . $aboutUs->image) : asset('storage/default.png')}}"
                                alt="{{ $aboutUs->image_title }}"
                                class="w-full h-full object-cover"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                            <!-- Image Text -->
                            <div class="absolute bottom-0 right-0 left-0 p-6 sm:p-8 text-white">

                                
                                <h3 class="text-xl sm:text-2xl font-extrabold leading-relaxed">
                                    {{ $aboutUs?->image_title ?? 'عنوان تصویر ' }}
                                </h3>
                                

                                <p class="mt-2 text-sm sm:text-base text-white/90 leading-7">
                                    {{ $aboutUs?->image_subtitle ?? 'زیرعنوان تصویر' }}
                                </p>

                            </div>

                        </div>

                    @else

                        <div class="h-[300px] sm:h-[400px] lg:h-[460px] rounded-[22px] bg-[#E3EDE0] flex items-center justify-center">
                            <span class="text-slate-500 text-sm">تصویری برای نمایش ثبت نشده است.</span>
                        </div>

                    @endif

                </div>

                <!-- Decorative Element -->
                <div class="absolute -bottom-4 -left-4 w-20 h-20 rounded-3xl bg-brand/10 -z-10"></div>

            </div>

        </div>

    </div>
</section>


    <!-- Why -->
    {{-- <section class="py-16 sm:py-20">
        <div class="container-x">
            <div class="text-center mb-10">
                <h2 class="line-title text-2xl sm:text-3xl font-extrabold text-brand">چرا کتاب‌یار؟</h2>
                <p class="mt-5 text-sm sm:text-base text-slate-500">ما فقط کتاب نمی‌فروشیم؛ یک تجربه بهتر برای انتخاب و خرید می‌سازیم.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <article class="rounded-2xl bg-[#f5faf4] p-7 text-center hover:-translate-y-1 transition shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#e0f1df] grid place-items-center text-2xl">📚</div>
                    <h3 class="font-bold mt-5">تنوع بالا</h3>
                    <p class="text-sm text-slate-500 leading-7 mt-3">از پرفروش‌ترین‌ها تا کتاب‌های تخصصی و جذاب.</p>
                </article>
                <article class="rounded-2xl bg-[#f5faf4] p-7 text-center hover:-translate-y-1 transition shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#e0f1df] grid place-items-center text-2xl">🚚</div>
                    <h3 class="font-bold mt-5">ارسال سریع</h3>
                    <p class="text-sm text-slate-500 leading-7 mt-3">سفارش شما در کوتاه‌ترین زمان به دستتان می‌رسد.</p>
                </article>
                <article class="rounded-2xl bg-[#f5faf4] p-7 text-center hover:-translate-y-1 transition shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#e0f1df] grid place-items-center text-2xl">🛡️</div>
                    <h3 class="font-bold mt-5">اصالت کالا</h3>
                    <p class="text-sm text-slate-500 leading-7 mt-3">تلاش می‌کنیم خریدی مطمئن و باکیفیت داشته باشید.</p>
                </article>
                <article class="rounded-2xl bg-[#f5faf4] p-7 text-center hover:-translate-y-1 transition shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#e0f1df] grid place-items-center text-2xl">💬</div>
                    <h3 class="font-bold mt-5">پشتیبانی واقعی</h3>
                    <p class="text-sm text-slate-500 leading-7 mt-3">برای انتخاب و خرید، همیشه کنار شما هستیم.</p>
                </article>
            </div>
        </div>
    </section> --}}

    <!-- Story -->
    {{-- <section id="story" class="pb-16 sm:pb-20">
        <div class="container-x">
            <div class="rounded-[28px] overflow-hidden bg-softGreen grid lg:grid-cols-2 shadow-soft">
                <div class="p-8 sm:p-12 lg:p-16 flex flex-col justify-center">
                    <span class="text-brand font-bold">داستان ما</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold mt-3">از یک علاقه کوچک تا یک دنیای بزرگ</h2>
                    <p class="mt-5 leading-8 text-sm sm:text-base text-slate-600">
                        کتاب‌یار با یک هدف ساده شروع شد؛ اینکه پیدا کردن کتاب مورد علاقه،
                        به اندازه خواندن آن لذت‌بخش باشد. امروز با همین نگاه، سعی می‌کنیم
                        انتخاب‌های متنوع، اطلاعات کاربردی و خریدی آسان را کنار هم قرار دهیم.
                    </p>
                    <a href="#contact" class="mt-7 self-start rounded-xl bg-brand text-white px-6 py-3 font-semibold hover:bg-brandDark transition">
                        با ما آشنا شوید ←
                    </a>
                </div>
                <div class="min-h-[300px] lg:min-h-[440px]">
                    <img
                            src="{{asset('img/about-page-reference.webp')}}"
                            alt="کتاب باز"
                            class="w-full h-full object-cover"
                    />
                </div>
            </div>
        </div>
    </section> --}}

    <!-- Values -->
    {{-- <section id="values" class="py-16 sm:py-20 bg-white">
        <div class="container-x">
            <div class="text-center mb-12">
                <h2 class="line-title text-2xl sm:text-3xl font-extrabold text-brand">ارزش‌های ما</h2>
                <p class="mt-5 text-slate-500">چیزهایی که در مسیرمان به آن‌ها پایبندیم.</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-softGreen grid place-items-center text-2xl">🌱</div>
                    <h3 class="font-bold mt-4">رشد</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-7">به سوی آینده‌ای بهتر با کتاب.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-softGreen grid place-items-center text-2xl">🤝</div>
                    <h3 class="font-bold mt-4">همراهی</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-7">در تمام مراحل کنار شما هستیم.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-softGreen grid place-items-center text-2xl">💡</div>
                    <h3 class="font-bold mt-4">یادگیری</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-7">همیشه در حال یادگیری و بهتر شدنیم.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-softGreen grid place-items-center text-2xl">♡</div>
                    <h3 class="font-bold mt-4">اعتماد</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-7">اعتماد شما بزرگ‌ترین سرمایه ماست.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="pb-16 sm:pb-20">
        <div class="container-x">
            <div class="rounded-3xl bg-[#f8f3e9] p-7 sm:p-10 grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div><strong class="block text-2xl sm:text-3xl text-brand">+۵۰,۰۰۰</strong><span class="text-sm text-slate-500 mt-2 block">عنوان کتاب</span></div>
                <div><strong class="block text-2xl sm:text-3xl text-brand">+۱۰,۰۰۰</strong><span class="text-sm text-slate-500 mt-2 block">مشتری راضی</span></div>
                <div><strong class="block text-2xl sm:text-3xl text-brand">۹۸٪</strong><span class="text-sm text-slate-500 mt-2 block">ارسال موفق</span></div>
                <div><strong class="block text-2xl sm:text-3xl text-brand">۴.۸</strong><span class="text-sm text-slate-500 mt-2 block">رضایت مشتریان</span></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section id="contact" class="pb-16 sm:pb-20">
        <div class="container-x">
            <div class="rounded-[28px] bg-gradient-to-l from-[#eaf5e9] to-[#f8f2e7] p-8 sm:p-12 text-center">
                <div class="text-4xl">📖</div>
                <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold">کتاب بعدی‌تان را پیدا کنید</h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600">یک کتاب خوب شاید شروع یک مسیر تازه باشد.</p>
                <div class="mt-7 flex flex-wrap justify-center gap-3">
                    <a href="#" class="px-7 py-3 rounded-xl bg-brand text-white font-semibold hover:bg-brandDark transition">مشاهده کتاب‌ها</a>
                    <a href="mailto:info@ketabyar.ir" class="px-7 py-3 rounded-xl bg-white border border-slate-200 font-semibold hover:border-brand transition">ارتباط با ما</a>
                </div>
            </div>
        </div>
    </section> --}}
</main>

<!-- Footer -->


</div>
<script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
</script>

@endsection

