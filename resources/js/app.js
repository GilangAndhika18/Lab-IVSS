import Alpine from 'alpinejs';
import { initHeroCarousel } from './hero-carousel';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    initHeroCarousel();
});