export function initGalleryMarquee() {
    const container = document.getElementById("gallery-marquee-container");
    const track = document.getElementById("gallery-track");

    if (!container || !track) {
        return;
    }

    let position = 0;
    let isHovered = false;
    const speed = 1;

    let halfWidth = track.scrollWidth / 2;

    window.addEventListener("resize", () => {
        halfWidth = track.scrollWidth / 2;
    });

    function animate() {
        if (!isHovered) {
            position -= speed;

            if (Math.abs(position) >= halfWidth) {
                position = 0;
            }

            track.style.transform = `translate3d(${position}px, 0, 0)`;
        }

        requestAnimationFrame(animate);
    }

    container.addEventListener("mouseenter", () => {
        isHovered = true;
    });

    container.addEventListener("mouseleave", () => {
        isHovered = false;
    });

    animate();
}