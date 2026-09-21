<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <div class="flex items-center space-x-2 mb-2">
            <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
            <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">GALERI LABORATORIUM</span>
        </div>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 leading-tight">
            Suasana & Fasilitas Laboratorium
        </h2>
    </div>
    <!-- Outer Marquee Container -->
    <div id="gallery-marquee-container" class="relative overflow-hidden group cursor-pointer py-2">
        <div id="gallery-track" class="flex gap-4 w-max">
            <!-- Set Foto Original -->
            <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80" alt="Ruang Lab 1" class="w-full h-full object-cover">
            </div>
            <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80" alt="Ruang Lab 2" class="w-full h-full object-cover">
            </div>
            <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80" alt="Ruang Lab 3" class="w-full h-full object-cover">
            </div>
            <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=600&q=80" alt="Ruang Lab 4" class="w-full h-full object-cover">
            </div>

            <!-- Duplicate Set (Untuk looping seamless) -->
            <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80" alt="Ruang Lab 1" class="w-full h-full object-cover">
            </div>
            <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80" alt="Ruang Lab 2" class="w-full h-full object-cover">
            </div>
            <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80" alt="Ruang Lab 3" class="w-full h-full object-cover">
            </div>
            <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=600&q=80" alt="Ruang Lab 4" class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Script Infinite Loop Presisi -->
<script>
    window.addEventListener("load", function () {
        const container = document.getElementById("gallery-marquee-container");
        const track = document.getElementById("gallery-track");
        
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

        container.addEventListener("mouseenter", () => isHovered = true);
        container.addEventListener("mouseleave", () => isHovered = false);

        animate();
    });
</script>