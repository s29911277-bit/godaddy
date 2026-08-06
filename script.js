const menuButton = document.querySelector('.menu-button');
const nav = document.querySelector('nav');
menuButton?.addEventListener('click', () => {
  const open = menuButton.getAttribute('aria-expanded') === 'true';
  menuButton.setAttribute('aria-expanded', String(!open));
  nav.classList.toggle('open', !open);
});

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => { if (entry.isIntersecting) entry.target.classList.add('visible'); });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach((element) => observer.observe(element));

const slides = document.querySelectorAll('.hero-slide');
const slideLabel = document.querySelector('.current-slide');
const totalSlideLabel = document.querySelector('.total-slides');
let currentSlide = 0;
if (slides.length) {
  if (totalSlideLabel) {
    totalSlideLabel.textContent = String(slides.length).padStart(2, '0');
  }
  setInterval(() => {
    slides[currentSlide].classList.remove('active');
    currentSlide = (currentSlide + 1) % slides.length;
    slides[currentSlide].classList.add('active');
    if (slideLabel) slideLabel.textContent = String(currentSlide + 1).padStart(2, '0');
  }, 5000);
}
