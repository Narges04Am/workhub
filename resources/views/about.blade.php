<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>درباره ما - ورک‌هاب</title>
    <meta name="description" content="درباره ورک‌هاب، فضای کار اشتراکی در تهران. داستان ما، ماموریت و ارزش‌هایمان.">
    <meta property="og:title" content="درباره ورک‌هاب">
    <meta property="og:description" content="اینجا جایی است که ایده‌ها شکل می‌گیرند - داستان ورک‌هاب">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @include('partials.navbar')

    <section class="page-hero page-hero-small">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="section-badge">درباره ورک‌هاب</span>
                <h1>اینجا جایی است که ایده‌ها شکل می‌گیرند</h1>
                <p>ورک‌هاب فضای کاری اشتراکی را برای کسانی طراحی کرده که می‌خواهند سریع‌تر رشد کنند، همکاری معنادار داشته باشند و در محیطی آرام و حرفه‌ای کار کنند.</p>
                <div class="hero-actions">
                    <a href="{{ route('spaces.index') }}" class="book-btn">دیدن فضاها</a>
                    <a href="{{ route('contact') }}" class="secondary-btn">تماس با ما</a>
                </div>
                <div class="page-quick-stats">
                    <div class="page-stat">
                        <strong>+۴۲۰</strong>
                        <span>عضو فعال</span>
                    </div>
                    <div class="page-stat">
                        <strong>۶۵ فضا</strong>
                        <span>آماده رزرو</span>
                    </div>
                    <div class="page-stat">
                        <strong>۹۸٪</strong>
                        <span>رضایت کاربران</span>
                    </div>
                </div>
            </div>
            <div class="hero-media">
                <img src="{{ asset('images/about_us.jpg') }}" alt="درباره ورک‌هاب" width="560" height="400">
            </div>
        </div>
    </section>

    <section class="about-mission">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">ماموریت ما</span>
                <h2>خلق فضایی الهام‌بخش برای کار گروهی و فردی</h2>
                <p>ما معتقدیم محیط کار مناسب می‌تواند قدرت خلاقیت، تمرکز و بهره‌وری را چند برابر کند.</p>
            </div>

            <div class="feature-cards-grid">
                <div class="feature-card">
                    <span class="feature-card-icon feature-card-icon--blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                    </span>
                    <div>
                        <h3>محیط حرفه‌ای</h3>
                        <p>فضاهای کاری با طراحی مدرن، نور طبیعی و امکانات کامل برای هر نوع کسب‌وکار و تیم.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <span class="feature-card-icon feature-card-icon--green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg>
                    </span>
                    <div>
                        <h3>پشتیبانی ویژه</h3>
                        <p>تیم پشتیبانی ما برای آماده‌سازی فضا، اینترنت پرسرعت و نیازهای روزانه شما همیشه حاضر است.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <span class="feature-card-icon feature-card-icon--purple">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    <div>
                        <h3>جامعه پویا</h3>
                        <p>ارتباط با کارآفرینان، فریلنسرها و تیم‌های خلاق برای رشد سریع‌تر و فرصت‌های همکاری جدید.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-values">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">ارزش‌های ما</span>
                <h2>شفافیت، کیفیت و تجربه مشتری‌محور</h2>
                <p>هر تصمیم ما بر اساس سه اصل ساده اما قدرتمند گرفته می‌شود.</p>
            </div>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🔒</div>
                    <h3>امنیت و راحتی</h3>
                    <p>حریم خصوصی، امنیت داده‌ها و قوانین شفاف برای حفظ آرامش و تمرکز شما.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🕐</div>
                    <h3>دسترسی ۲۴ ساعته</h3>
                    <p>برای پروژه‌های شبانه یا جلسات دیرهنگام، فضاهای ما همیشه در دسترس است.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">⚡</div>
                    <h3>انعطاف‌پذیری</h3>
                    <p>رزرو کوتاه‌مدت یا بلندمدت با بسته‌های متنوع متناسب با نیاز هر تیم.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-cta">
        <div class="container about-cta-inner">
            <div>
                <span class="section-badge">همین حالا شروع کنید</span>
                <h2>آماده‌اید فضای ایده‌آل تیم خود را پیدا کنید؟</h2>
                <p>فضاهای ما را ببینید یا با تیم ما تماس بگیرید تا بهترین گزینه را برایتان پیشنهاد دهیم.</p>
            </div>
            <div class="about-cta-actions">
                <a href="{{ route('spaces.index') }}" class="book-btn">مشاهده فضاها</a>
                <a href="{{ route('contact') }}" class="secondary-btn">درخواست مشاوره</a>
            </div>
        </div>
    </section>

    @include('partials.footer')

    <script>
        document.getElementById('menuBtn')?.addEventListener('click', function() {
            document.querySelector('.nav-links')?.classList.toggle('open');
        });
    </script>
</body>
</html>