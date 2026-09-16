/**
 * HNDIT LMS — Student Portal interactions
 * Scroll reveal, password toggle, modal backdrop close
 */
document.addEventListener('DOMContentLoaded', function () {
    initScrollProgress();
    initNavbarScroll();
    initScrollReveal();
    initScrollRevealFancy();
    initPasswordToggle();
    initModalBackdropClose();
    initHeroSlideshow();
});

/**
 * Top scroll progress bar (matches index page)
 */
function initScrollProgress() {
    var scrollProgress = document.getElementById('scrollProgress');
    if (!scrollProgress) {
        return;
    }

    window.addEventListener('scroll', function () {
        var docHeight = document.documentElement.scrollHeight - window.innerHeight;
        var pct = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
        scrollProgress.style.width = pct + '%';
    }, { passive: true });
}

/**
 * Navbar shadow on scroll + smart hide-on-scroll-down, show-on-scroll-up
 */
function initNavbarScroll() {
    var navbar = document.getElementById('portalNavbar');
    if (!navbar) {
        return;
    }

    var lastScrollY   = window.scrollY;
    var hideThreshold = 90;   // don't hide until scrolled past this point
    var delta         = 5;    // ignore tiny scroll jitters

    var isMenuOpen = function () {
        return document.querySelector('.nav-links.active') ||
               document.querySelector('.user-profile-menu.open');
    };

    var onScroll = function () {
        var currentY = window.scrollY;
        navbar.classList.toggle('scrolled', currentY > 20);

        if (isMenuOpen()) {
            navbar.classList.remove('nav-hide');
            lastScrollY = currentY;
            return;
        }

        var diff = currentY - lastScrollY;

        if (Math.abs(diff) <= delta) {
            return;
        }

        if (currentY <= hideThreshold) {
            navbar.classList.remove('nav-hide');
        } else if (diff > 0) {
            // scrolling down
            navbar.classList.add('nav-hide');
        } else {
            // scrolling up
            navbar.classList.remove('nav-hide');
        }

        lastScrollY = currentY;
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

/**
 * Dashboard hero slideshow (.hero-banner)
 */
function initHeroSlideshow() {
    var slides = document.querySelectorAll('.hero-slide');
    var dots = document.querySelectorAll('.hero-dot');
    if (!slides.length || !dots.length) {
        return;
    }

    var current = 0;
    var timer;

    function goTo(idx) {
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');
        current = (idx + slides.length) % slides.length;
        slides[current].classList.add('active');
        dots[current].classList.add('active');
    }

    function startTimer() {
        timer = setInterval(function () {
            goTo(current + 1);
        }, 5000);
    }

    startTimer();
    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
            clearInterval(timer);
            goTo(i);
            startTimer();
        });
    });
}

/**
 * IntersectionObserver scroll reveal for .reveal elements
 */
function initScrollReveal() {
    var revealEls = document.querySelectorAll('.reveal');

    if (!revealEls.length) {
        return;
    }

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealEls.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        revealEls.forEach(function (el) {
            el.classList.add('visible');
        });
    }
}

/**
 * IntersectionObserver scroll reveal for .scroll-reveal elements
 * (fancier blur + directional slide variant, same engine materials.php
 * introduced — now shared site-wide so any page can opt in by using
 * class="scroll-reveal" data-dir="left|right|up" style="--reveal-delay: 0.1s;")
 */
function initScrollRevealFancy() {
    var revealEls = document.querySelectorAll('.scroll-reveal');

    if (!revealEls.length) {
        return;
    }

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.2,
            rootMargin: '0px 0px -60px 0px'
        });

        revealEls.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        revealEls.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }
}

/**
 * Password visibility toggle (same behaviour as login.php)
 */
function initPasswordToggle() {
    document.querySelectorAll('.password-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            if (!targetId) {
                return;
            }

            var input = document.getElementById(targetId);
            if (!input) {
                return;
            }

            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';

            var icon = btn.querySelector('i');
            if (icon) {
                icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
            }

            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });
}

/**
 * Close modals when clicking the backdrop (not the card)
 */
function initModalBackdropClose() {
    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (e) {
            if (e.target !== backdrop) {
                return;
            }

            backdrop.classList.remove('open', 'is-open');
            backdrop.style.display = 'none';
            backdrop.setAttribute('aria-hidden', 'true');
        });
    });
}

/**
 * Helper to open a modal backdrop (optional utility for inline scripts)
 */
function openPortalModal(backdropId) {
    var backdrop = document.getElementById(backdropId);
    if (!backdrop) {
        return;
    }

    backdrop.classList.add('open');
    backdrop.style.display = 'flex';
    backdrop.setAttribute('aria-hidden', 'false');
}

/**
 * Helper to close a modal backdrop (optional utility for inline scripts)
 */
function closePortalModal(backdropId) {
    var backdrop = document.getElementById(backdropId);
    if (!backdrop) {
        return;
    }

    backdrop.classList.remove('open', 'is-open');
    backdrop.style.display = 'none';
    backdrop.setAttribute('aria-hidden', 'true');
}
