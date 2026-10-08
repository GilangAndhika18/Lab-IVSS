import Alpine from 'alpinejs';
import { initHeroCarousel } from './hero-carousel';
import { initGalleryMarquee } from './gallery';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    initHeroCarousel();
});

document.addEventListener('DOMContentLoaded', () => {
    initGalleryMarquee();
});