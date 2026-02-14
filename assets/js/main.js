/* =====================================
   MAIN JAVASCRIPT – PEACE REALTY
===================================== */

document.addEventListener("DOMContentLoaded", function () {

    /* ===============================
       ANIMATED COUNTERS
    ================================ */

    const counters = document.querySelectorAll('.counter');
    let counterStarted = false;

    function startCounters() {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-count');
            let count = 0;
            const speed = target / 120;

            const updateCount = () => {
                if (count < target) {
                    count += speed;
                    counter.innerText = Math.ceil(count);
                    requestAnimationFrame(updateCount);
                } else {
                    counter.innerText = target;
                }
            };

            updateCount();
        });
    }

    window.addEventListener('scroll', () => {
        const counterSection = document.querySelector('.counter-section');
        if (!counterSection) return;

        const sectionTop = counterSection.getBoundingClientRect().top;
        const screenHeight = window.innerHeight;

        if (sectionTop < screenHeight && !counterStarted) {
            startCounters();
            counterStarted = true;
        }
    });

    /* ===============================
       LAZY LOAD IMAGES
    ================================ */

    const lazyImages = document.querySelectorAll("img[data-src]");

    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute("data-src");
                observer.unobserve(img);
            }
        });
    });

    lazyImages.forEach(img => {
        imageObserver.observe(img);
    });

    /* ===============================
       SMOOTH SCROLL FOR ANCHORS
    ================================ */

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href'))
                ?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    /* ===============================
       BASIC FORM VALIDATION
    ================================ */

    const forms = document.querySelectorAll("form");

    forms.forEach(form => {

    // ❌ Skip validation for property submit form
    if (form.classList.contains("property-submit-form")) {
        return;
    }

    form.addEventListener("submit", function (e) {
        const requiredFields = form.querySelectorAll("[required]");
        let valid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add("is-invalid");
                valid = false;
            } else {
                field.classList.remove("is-invalid");
            }
        });

        if (!valid) {
            e.preventDefault();
        }
    });
});


});

const cards = document.querySelectorAll('.animate-card');
const cardObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        }
    });
}, { threshold: 0.15 });

cards.forEach(card => cardObserver.observe(card));

/* ===============================
   HERO IMAGE AUTO SLIDER
================================ */


/* ===============================
   HERO IMAGE AUTO SLIDER (MOBILE FIXED)
================================ */

document.addEventListener("DOMContentLoaded", function () {

    const slides = document.querySelectorAll(".hero-slide");
    if (!slides.length) return;

    let currentSlide = 0;

    // Hide all slides except first
    slides.forEach((slide, index) => {
        slide.classList.remove("active");
        if (index === 0) slide.classList.add("active");
    });

    setInterval(() => {
        slides[currentSlide].classList.remove("active");

        currentSlide = (currentSlide + 1) % slides.length;

        slides[currentSlide].classList.add("active");
    }, 5000);

});


