<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Fasilitas laboratorium">
    @php
        $facilities = [
            ['icon' => 'camera.svg', 'name' => 'OpenMVCamH7', 'description' => 'Perangkat kamera mikrokontroler (Microcontroller Vision) atau modul yang berfokus pada Computer Vision dan Machine Learning untuk sistem embedded.'],
            ['icon' => 'box-fill.svg', 'name' => 'Box Pengambilan Data', 'description' => 'Kotak atau wadah khusus yang digunakan untuk mengisolasi atau mengontrol lingkungan saat pengumpulan data riset.'],
            ['icon' => 'lamp.svg', 'name' => 'Peralatan Lampu', 'description' => 'Perangkat pencahayaan untuk memastikan kondisi pengambilan data visual yang optimal dan konsisten.'],
            ['icon' => 'camera.svg', 'name' => 'Camera 260fps', 'description' => 'Kamera berkecepatan tinggi yang mampu menangkap gerakan cepat (260 frames per second), digunakan untuk analisis gerak mendetail.'],
            ['icon' => 'camera.svg', 'name' => 'Intel RealSense™ D415 Camera', 'description' => 'Kamera khusus yang mampu menangkap data kedalaman (3D) dan visual, penting untuk riset di bidang Computer Vision/Sistem Cerdas.'],
            ['icon' => 'camera.svg', 'name' => 'Camera DSLR', 'description' => 'Kamera berkualitas tinggi untuk kebutuhan pengambilan data visual beresolusi tinggi dalam penelitian.'],
            ['icon' => 'pc-display.svg', 'name' => 'Komputer Desktop', 'description' => 'Perangkat komputer standar yang digunakan sebagai stasiun kerja untuk pemrosesan data, pengujian, dan riset.'],
            ['icon' => 'droplet.svg', 'name' => 'Air Mineral', 'description' => 'Air minum untuk menjaga hidrasi dan kenyamanan pengguna fasilitas.'],
            ['icon' => 'prayer-rug.png', 'name' => 'Area Mushola', 'description' => 'Fasilitas khusus untuk kegiatan ibadah/solat.'],
            ['icon' => 'snowflake.png', 'name' => 'AC', 'description' => 'Pendingin ruangan untuk menjaga suhu ruang agar tetap nyaman selama proses belajar dan menjaga keandalan peralatan.'],
            ['icon' => 'furniture.png', 'name' => 'Meja & Kursi', 'description' => 'Perabot dasar untuk menunjang kenyamanan belajar, praktikum, dan riset.'],
        ];
    @endphp

    <div class="mb-8">
        <div class="flex items-center space-x-2 mb-4">
            <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
            <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">FASILITAS LABORATORIUM</span>
        </div>
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight">Sarana pendukung riset dan pembelajaran.</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($facilities as $facility)
            <article class="min-h-[170px] rounded-2xl border border-stone-200 bg-white p-5 shadow-sm transition-shadow duration-200 hover:shadow-md">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl border border-amber-200/80 bg-amber-50/70">
                    <img class="h-5 w-5 object-contain" src="{{ asset('images/' . $facility['icon']) }}" alt="" aria-hidden="true" style="filter: brightness(0) saturate(100%) invert(61%) sepia(97%) saturate(1500%) hue-rotate(4deg) brightness(101%) contrast(103%);">
                </div>
                <h3 class="mb-1 text-sm font-bold leading-snug text-gray-950">{{ $facility['name'] }}</h3>
                <p class="text-xs leading-[1.45] text-gray-600">{{ $facility['description'] }}</p>
            </article>
        @endforeach
    </div>
</section>