<?php wp_footer(); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    var menuBtn = document.querySelector('.menu-button');
    var nav = document.querySelector('nav');
    if (menuBtn) {
        menuBtn.addEventListener('click', function() {
            var open = menuBtn.getAttribute('aria-expanded') === 'true';
            menuBtn.setAttribute('aria-expanded', String(!open));
            if (nav) nav.classList.toggle('open', !open);
        });
    }
    // Scroll reveal observer
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) entry.target.classList.add('visible');
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(function(el) { observer.observe(el); });
    // Hero slider
    var slides = document.querySelectorAll('.hero-slide');
    var slideLabel = document.querySelector('.current-slide');
    var currentSlide = 0;
    if (slides.length) {
        setInterval(function() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
            if (slideLabel) slideLabel.textContent = String(currentSlide + 1).padStart(2, '0');
        }, 5000);
    }
});
</script>
</body>
</html>
