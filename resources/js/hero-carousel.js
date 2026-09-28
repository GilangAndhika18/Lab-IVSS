export function initHeroCarousel() {
    const carousel = document.getElementById("hero-carousel");
    if (!carousel) return; // Guard clause jika elemen tidak ada di halaman

    const slides = carousel.querySelectorAll(".hero-slide");
    const dots = carousel.querySelectorAll(".hero-dot");
    let currentIndex = 0;
    let timer = null;

    function goToSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.remove("opacity-0", "pointer-events-none");
                slide.classList.add("opacity-100");
            } else {
                slide.classList.remove("opacity-100");
                slide.classList.add("opacity-0", "pointer-events-none");
            }
        });

        dots.forEach((dot, i) => {
            if (i === index) {
                dot.className = "hero-dot w-5 h-1.5 bg-[#E5B800] rounded-full transition-all duration-300";
            } else {
                dot.className = "hero-dot w-2 h-1.5 bg-white/50 rounded-full transition-all duration-300 hover:bg-white";
            }
        });
        
        currentIndex = index;
    }

    function nextSlide() {
        const next = (currentIndex + 1) % slides.length;
        goToSlide(next);
    }

    function startAutoplay() {
        if (!timer) {
            timer = setInterval(nextSlide, 4000);
        }
    }

    function stopAutoplay() {
        clearInterval(timer);
        timer = null;
    }

    dots.forEach((dot, index) => {
        dot.addEventListener("click", () => goToSlide(index));
    });

    carousel.addEventListener("mouseenter", stopAutoplay);
    carousel.addEventListener("mouseleave", startAutoplay);

    startAutoplay();
}