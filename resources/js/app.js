import Alpine from 'alpinejs';
import { initHeroCarousel } from './hero-carousel';
import { initGalleryMarquee } from './gallery';
import { initPageLoader } from "./page-loader";
import { initLogout } from './logout';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    initHeroCarousel();
    initGalleryMarquee();
    initPageLoader();
    initLogout();
});