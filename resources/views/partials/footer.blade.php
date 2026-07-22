<footer class="site-footer">
    <div class="container footer-grid">

        <div>
            <a href="{{ url('/') }}" class="footer-logo">
                ورک‌هاب
            </a>

            <p>
                محیطی حرفه‌ای برای رزرو فضای کاری و تقویت تیم شما.
                از میز اشتراکی تا دفتر خصوصی، هر چیزی که برای کار بهتر نیاز دارید.
            </p>
        </div>

        <div class="footer-links">
            <h4>لینک‌های سریع</h4>

            <a href="{{ url('/') }}">خانه</a>
            <a href="{{ url('/spaces') }}">فضاهای کاری</a>
            <a href="{{ url('/about') }}">درباره ما</a>
            <a href="{{ url('/contact') }}">تماس با ما</a>
        </div>

        <div class="footer-contact">
            <h4>ارتباط با ما</h4>

            <p>تهران، خیابان مثال، پلاک ۱۲۳</p>
            <p>۰۲۱-۱۲۳۴۵۶۷۸</p>
            <p>info@workhub.com</p>
        </div>

    </div>

    <div class="footer-copy">
        <p>
            © {{ date('Y') }} ورک‌هاب. تمامی حقوق محفوظ است.
        </p>
    </div>
</footer>