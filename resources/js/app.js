import Alpine from 'alpinejs';
import { initHeroCarousel } from './hero-carousel';
import { initGalleryMarquee } from './gallery';
import { initPageLoader } from "./page-loader";
import { initLogout } from './logout';
import { initMemberForm } from './member-form';
import { initMemberDelete } from './member-delete';
import { initPublication } from './publication';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    initHeroCarousel();
    initGalleryMarquee();
    initPageLoader();
    initLogout();
    initMemberForm();
    initMemberDelete();
    initPublication();
});