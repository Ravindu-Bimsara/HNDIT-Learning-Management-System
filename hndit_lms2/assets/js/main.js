document.addEventListener('DOMContentLoaded', () => {
    /* Public site mobile navigation */
    const navToggle = document.getElementById('publicNavToggle');
    const navLinks  = document.getElementById('publicNavLinks');
    const navbar    = document.getElementById('publicNavbar');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = navLinks.classList.toggle('active');
            navToggle.setAttribute('aria-expanded', open);
            navToggle.querySelector('i').className = open ? 'fas fa-times' : 'fas fa-bars';
        });

        document.addEventListener('click', (e) => {
            if (navLinks.classList.contains('active') &&
                !navLinks.contains(e.target) &&
                !navToggle.contains(e.target)) {
                navLinks.classList.remove('active');
                navToggle.setAttribute('aria-expanded', 'false');
                navToggle.querySelector('i').className = 'fas fa-bars';
            }
        });

        navLinks.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                navToggle.setAttribute('aria-expanded', 'false');
                navToggle.querySelector('i').className = 'fas fa-bars';
            });
        });
    }

    /* Navbar scroll shadow */
    if (navbar) {
        const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 20);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* Scroll progress bar */
    const scrollProgress = document.getElementById('scrollProgress');
    if (scrollProgress) {
        window.addEventListener('scroll', () => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
            scrollProgress.style.width = pct + '%';
        }, { passive: true });
    }

    /* Smooth scroll for anchor links */
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            const offset = navbar ? navbar.offsetHeight + 10 : 0;
            const top = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top, behavior: 'smooth' });
        });
    });

    /* Scroll reveal animations */
    const revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('visible'));
    }

    /* Active nav link on scroll */
    if (navLinks) {
        const sections = [];
        navLinks.querySelectorAll('a[href^="#"]').forEach((link) => {
            const id = link.getAttribute('href');
            const section = document.querySelector(id);
            if (section) sections.push({ id, link, section });
        });

        if (sections.length) {
            const highlightNav = () => {
                const scrollPos = window.scrollY + (navbar ? navbar.offsetHeight + 40 : 80);
                let current = sections[0];
                sections.forEach(({ section, ...rest }) => {
                    if (section.offsetTop <= scrollPos) current = { section, ...rest };
                });
                sections.forEach(({ link }) => link.classList.remove('nav-active'));
                if (current) current.link.classList.add('nav-active');
            };
            window.addEventListener('scroll', highlightNav, { passive: true });
            highlightNav();
        }
    }
});
