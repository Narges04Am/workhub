
document.addEventListener('DOMContentLoaded', function() {
    const menuBtn = document.getElementById('menuBtn');
    const navLinks = document.querySelector('.nav-links');

    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', function() {
            navLinks.classList.toggle('open');
            menuBtn.textContent = navLinks.classList.contains('open') ? '✕' : '☰';
        });
    }

    const navItems = document.querySelectorAll('.nav-links a');
    navItems.forEach(function(item) {
        item.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                navLinks.classList.remove('open');
                menuBtn.textContent = '☰';
            }
        });
    });
});



document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.search-tabs .tab');

    tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            tabs.forEach(function(t) {
                t.classList.remove('active');
            });

            tab.classList.add('active');

            const tabText = tab.textContent.trim();
            const searchBtn = document.querySelector('.search-btn');

            if (tabText === 'فضای کاری') {
                searchBtn.textContent = '🔍 جستجوی فضا';
            } else if (tabText === 'اتاق جلسه') {
                searchBtn.textContent = '🔍 جستجوی اتاق جلسه';
            } else if (tabText === 'دفتر خصوصی') {
                searchBtn.textContent = '🔍 جستجوی دفتر خصوصی';
            }
        });
    });
});




function toggleTheme() {
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);

    const themeBtn = document.getElementById('themeBtn');
    if (themeBtn) {
        themeBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);

    const themeBtn = document.getElementById('themeBtn');
    if (themeBtn) {
        themeBtn.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
    }
});




document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.counter');

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000; 
                const startTime = performance.now();

                function updateCounter(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);

                    const easeOut = 1 - Math.pow(1 - progress, 3);
                    const current = Math.floor(easeOut * target);

                    counter.textContent = current;

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target + (target > 100 ? '+' : '');
                    }
                }

                requestAnimationFrame(updateCounter);
                observer.unobserve(counter);
            }
        });
    }, {
        threshold: 0.5
    });

    counters.forEach(function(counter) {
        observer.observe(counter);
    });
});




document.addEventListener('DOMContentLoaded', function() {
    const scrollLinks = document.querySelectorAll('a[href^="#"]');

    scrollLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                const navbarHeight = document.querySelector('.navbar').offsetHeight;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - navbarHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
});




document.addEventListener('DOMContentLoaded', function() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-links a');

    if (sections.length > 0 && navLinks.length > 0) {
        window.addEventListener('scroll', function() {
            let current = '';

            sections.forEach(function(section) {
                const sectionTop = section.offsetTop - 120;
                if (window.pageYOffset >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(function(link) {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    }
});




document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.search-form');

    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const inputs = this.querySelectorAll('input, select');
            let isValid = true;

            inputs.forEach(function(input) {
                if (!input.value.trim()) {
                    input.style.borderColor = '#ef4444';
                    isValid = false;
                } else {
                    input.style.borderColor = '';
                }
            });

            if (isValid) {
                // Collect form data
                const formData = {};
                inputs.forEach(function(input) {
                    const label = input.closest('.form-group')?.querySelector('label');
                    const key = label ? label.textContent : input.name;
                    formData[key] = input.value;
                });

                console.log('Search Data:', formData);
                alert('جستجو با موفقیت انجام شد!');
            } else {
                alert('لطفاً همه فیلدها را پر کنید.');
            }
        });
    }
});


document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.querySelector('.navbar');

    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 10) {
                navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.08)';
            } else {
                navbar.style.boxShadow = '0 1px 3px rgba(0, 0, 0, 0.06)';
            }
        });
    }
});




document.addEventListener('DOMContentLoaded', function() {
    // Close mobile menu with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const navLinks = document.querySelector('.nav-links');
            const menuBtn = document.getElementById('menuBtn');
            if (navLinks && navLinks.classList.contains('open')) {
                navLinks.classList.remove('open');
                menuBtn.textContent = '☰';
            }
        }
    });

    document.querySelectorAll('.tab').forEach(function(tab) {
        tab.setAttribute('role', 'button');
        tab.setAttribute('tabindex', '0');

        tab.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });
});



console.log('%c 🚀 ورک‌هاب - فضای کار اشتراکی ',
    'background: #2563eb; color: white; font-size: 16px; padding: 10px 20px; border-radius: 8px;');
console.log('%c ساخته شده با ❤️ برای فریلنسرها و استارتاپ‌ها',
    'color: #475569; font-size: 13px;');