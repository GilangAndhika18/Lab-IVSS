import Alpine from 'alpinejs';
import { initHeroCarousel } from './hero-carousel';
import { initGalleryMarquee } from './gallery-marquee';
import { initPageLoader } from "./page-loader";
import { initLogout } from './logout';
import { initPublication } from './publication';
import { initMember } from './member';
import { initActivity } from './activity';
import { initGallery } from './gallery';
import { initPublicPublication } from './public_publication';
import { initPublicGallery } from './public_gallery';
import { initPublicationChart } from './publication-chart';

window.Alpine = Alpine;
initPublicationChart(Alpine);
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    initHeroCarousel();
    initGalleryMarquee();
    initPageLoader();
    initLogout();
    initPublication();
    initMember();
    initActivity();
    initGallery();
    initPublicPublication();
    initPublicGallery();
});