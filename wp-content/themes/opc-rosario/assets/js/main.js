(function () {
    'use strict';

    var menuToggle = document.querySelector('.menu-toggle');
    var nav = document.getElementById('site-navigation');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function () {
            nav.classList.toggle('toggled');
            var expanded = nav.classList.contains('toggled');
            menuToggle.setAttribute('aria-expanded', expanded);
        });
    }

    var slider = document.querySelector('.hero-slider');
    if (!slider) return;

    var slides = slider.querySelectorAll('.slide');
    var prevBtn = slider.querySelector('.prev');
    var nextBtn = slider.querySelector('.next');
    var current = 0;
    var total = slides.length;
    var interval;

    function showSlide(index) {
        slides.forEach(function (s, i) {
            s.classList.toggle('active', i === index);
        });
        current = index;
    }

    function nextSlide() {
        showSlide((current + 1) % total);
    }

    function prevSlide() {
        showSlide((current - 1 + total) % total);
    }

    function startAuto() {
        interval = setInterval(nextSlide, 5000);
    }

    function stopAuto() {
        clearInterval(interval);
    }

    if (total > 1) {
        if (nextBtn) nextBtn.addEventListener('click', function () { stopAuto(); nextSlide(); startAuto(); });
        if (prevBtn) prevBtn.addEventListener('click', function () { stopAuto(); prevSlide(); startAuto(); });
        slider.addEventListener('mouseenter', stopAuto);
        slider.addEventListener('mouseleave', startAuto);
        startAuto();
    }
})();
