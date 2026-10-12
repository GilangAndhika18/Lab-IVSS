import Alpine from 'alpinejs';
import { initHeroCarousel } from './hero-carousel';
import { initGalleryMarquee } from './gallery';
import { initPageLoader } from "./page-loader";

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    initHeroCarousel();
    initGalleryMarquee();
    initPageLoader();
});