document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.slide');
    const wrapper = document.querySelector('.parallax-wrapper');
    const dotsContainer = document.getElementById('landingSliderDots');

    if (slides.length === 0 || !wrapper) return;

    let currentSlide = 0;
    const slideInterval = 6000;
    let slideshowTimer;

    /* Build slider dots */
    const dots = [];
    if (dotsContainer) {
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.className = 'landing-dot' + (i === 0 ? ' active' : '');
            dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
            dots.push(dot);
        });
    }

    function goToSlide(index) {
        slides.forEach((slide) => slide.classList.remove('prev'));
        slides[currentSlide].classList.remove('active');
        slides[currentSlide].classList.add('prev');
        currentSlide = (index + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
        dots.forEach((dot, i) => dot.classList.toggle('active', i === currentSlide));
        resetTimer();
    }

    function nextSlide() {
        goToSlide(currentSlide + 1);
    }

    function resetTimer() {
        clearInterval(slideshowTimer);
        slideshowTimer = setInterval(nextSlide, slideInterval);
    }

    slideshowTimer = setInterval(nextSlide, slideInterval);

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            clearInterval(slideshowTimer);
        } else {
            resetTimer();
        }
    });

    /* Smooth mouse parallax */
    let targetX = 0;
    let targetY = 0;
    let currentX = 0;
    let currentY = 0;
    const easing = 0.05;

    document.addEventListener('mousemove', (e) => {
        const xOffset = (e.clientX - window.innerWidth / 2) / (window.innerWidth / 2);
        const yOffset = (e.clientY - window.innerHeight / 2) / (window.innerHeight / 2);
        targetX = xOffset * -30;
        targetY = yOffset * -30;
    });

    function updateParallax() {
        currentX += (targetX - currentX) * easing;
        currentY += (targetY - currentY) * easing;
        wrapper.style.transform = `translate3d(${currentX}px, ${currentY}px, 0)`;
        requestAnimationFrame(updateParallax);
    }

    updateParallax();
});
