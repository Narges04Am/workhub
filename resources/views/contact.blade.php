<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تماس با ما - ورک‌هاب</title>
    <meta name="description" content="راه‌های ارتباطی با ورک‌هاب. آدرس، تلفن، ایمیل و فرم تماس برای مشاوره و پشتیبانی.">
    <meta property="og:title" content="تماس با ورک‌هاب">
    <meta property="og:description" content="هر سوالی دارید، با ما در ارتباط باشید">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @include('partials.navbar')

    <section class="page-hero page-hero-small">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="section-badge">ارتباط با ما</span>
                <h1>هر سوالی دارید، با ما در ارتباط باشید</h1>
                <p>تیم ورک‌هاب برای مشاوره رزرو، بازدید حضوری و پشتیبانی اعضا همیشه در دسترس است. معمولاً در کمتر از ۲۴ ساعت پاسخ می‌دهیم.</p>
                <div class="hero-actions">
                    <a href="tel:{{ config('contact.phone') }}" class="book-btn">تماس مستقیم</a>
                    <a href="#contact-form" class="secondary-btn">ارسال پیام</a>
                </div>
                <div class="page-quick-stats">
                    <div class="page-stat">
                        <strong>۲۴ ساعت</strong>
                        <span>زمان پاسخ‌گویی</span>
                    </div>
                    <div class="page-stat">
                        <strong>شنبه تا پنج‌شنبه</strong>
                        <span>۸ صبح تا10  شب</span>
                    </div>
                    <div class="page-stat">
                        <strong>تهران</strong>
                        <span>بازدید با هماهنگی</span>
                    </div>
                </div>
            </div>
            <div class="hero-media">
                <img src="{{ asset('images/contact_us.png') }}" alt="تماس با ورک‌هاب" width="560" height="400">
            </div>
        </div>
    </section>

    {{-- ===== راه‌های ارتباطی ===== --}}
    <section class="featured-spaces contact-channels">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">راه‌های ارتباطی</span>
                <h2>سریع‌ترین راه برای رسیدن به ما</h2>
                <p>هر روشی که برایتان راحت‌تر است انتخاب کنید؛ ما در کنار شما هستیم.</p>
            </div>

            <div class="contact-channels-grid">
                <a href="{{ config('contact.map_location') }}" target="_blank" rel="noopener" class="contact-channel-card">
                    <span class="contact-channel-icon contact-channel-icon--blue" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <div>
                        <h3>آدرس دفتر</h3>
                        <p>{{ config('contact.address') }}</p>
                        <span class="contact-channel-link">مشاهده روی نقشه</span>
                    </div>
                </a>

                <a href="tel:{{ config('contact.phone') }}" class="contact-channel-card">
                    <span class="contact-channel-icon contact-channel-icon--green" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>
                    </span>
                    <div>
                        <h3>تلفن تماس</h3>
                        <p>{{ config('contact.phone') }}</p>
                        <span class="contact-channel-link">تماس بگیرید</span>
                    </div>
                </a>

                <a href="mailto:{{ config('contact.email') }}" class="contact-channel-card">
                    <span class="contact-channel-icon contact-channel-icon--purple" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    </span>
                    <div>
                        <h3>ایمیل</h3>
                        <p>{{ config('contact.email') }}</p>
                        <span class="contact-channel-link">ارسال ایمیل</span>
                    </div>
                </a>

                <div class="contact-channel-card contact-channel-card--static">
                    <span class="contact-channel-icon contact-channel-icon--orange" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                    <div>
                        <h3>ساعات کاری</h3>
                        <p>{{ config('contact.working_hours') }}</p>
                        <span class="contact-channel-meta">هرروز هفته 8 تا 22</span>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== فرم تماس ===== --}}
    <section class="contact-main" id="contact-form">
        <div class="container">
            <div class="contact-main-grid">
                <div class="contact-form-panel">
                    <div class="section-header contact-section-header">
                        <span class="section-badge">فرم تماس</span>
                        <h2>پیام خود را برای ما بفرستید</h2>
                        <p>فرم زیر را پر کنید تا همکاران ما در اسرع وقت با شما تماس بگیرند.</p>
                    </div>

                    @if(session('status'))
                        <div class="alert success-alert" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}" class="contact-form" novalidate>
                        @csrf
                        <div class="form-grid">
                            <div class="form-group @error('name') has-error @enderror">
                                <p for="name">نام و نام خانوادگی</p>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    autocomplete="name"
                                    required
                                >
                                @error('name')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group @error('email') has-error @enderror">
                                <p for="email">ایمیل</p>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                >
                                @error('email')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group @error('phone') has-error @enderror">
                                <p for="phone">شماره موبایل</p>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone') }}"
                                    autocomplete="tel-national"
                                    inputmode="numeric"
                                    pattern="09[0-9]{9}"
                                    title="لطفاً یک شماره موبایل معتبر وارد کنید"
                                    required
                                >
                                @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group @error('subject') has-error @enderror">
                                <p for="subject">موضوع پیام</p>
                                <select id="subject" name="subject" required>
                                    <option value="" disabled {{ old('subject') ? '' : 'selected' }}>انتخاب کنید</option>
                                    <option value="reservation" @selected(old('subject') === 'reservation')>رزرو فضا</option>
                                    <option value="consultation" @selected(old('subject') === 'consultation')>مشاوره و بازدید</option>
                                    <option value="support" @selected(old('subject') === 'support')>پشتیبانی اعضا</option>
                                    <option value="partnership" @selected(old('subject') === 'partnership')>همکاری و مشارکت</option>
                                    <option value="other" @selected(old('subject') === 'other')>سایر موارد</option>
                                </select>
                                @error('subject')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group full-width @error('message') has-error @enderror">
                                <p for="message">پیام شما</p>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="5"
                                    required
                                >{{ old('message') }}</textarea>
                                @error('message')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <button type="submit" class="contact-submit-btn">
                            <span>ارسال پیام</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <section class="contact-faq">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">سوالات متداول</span>
                <h2>پرسش‌های پرتکرار</h2>
                <p>شاید پاسخ سوال شما همین‌جا باشد.</p>
            </div>

            <div class="faq-list">
                <details class="faq-item" open>
                    <summary>چقدر طول می‌کشد تا پاسخ بگیرم؟</summary>
                    <p>پیام‌های ارسالی از طریق فرم معمولاً در کمتر از ۲۴ ساعت کاری بررسی می‌شوند. برای درخواست‌های فوری می‌توانید مستقیماً تماس بگیرید.</p>
                </details>
                <details class="faq-item">
                    <summary>آیا بازدید حضوری امکان‌پذیر است؟</summary>
                    <p>بله. پس از ثبت درخواست، همکاران ما برای هماهنگی زمان بازدید با شما تماس می‌گیرند.</p>
                </details>
                <details class="faq-item">
                    <summary>برای رزرو گروهی چه اطلاعاتی لازم است؟</summary>
                    <p>تعداد نفرات، نوع فضای مورد نیاز، بازه زمانی و بودجه تقریبی را در پیام خود ذکر کنید تا پیشنهاد دقیق‌تری ارائه دهیم.</p>
                </details>
                <details class="faq-item">
                    <summary>آیا امکان رزرو آنلاین هم وجود دارد؟</summary>
                    <p>بله. می‌توانید از بخش <a href="{{ route('spaces.index') }}">فضاهای کاری</a> فضای مورد نظر را انتخاب و رزرو کنید.</p>
                </details>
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