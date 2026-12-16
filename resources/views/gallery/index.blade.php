<x-app-layout>
    <x-slot name="title">Galeri Foto - Laboratorium Visi Cerdas dan Sistem Cerdas</x-slot>

    <div
        x-data="{
            open: false,
            loading: false,
            activeImage: null,
            currentIndex: 0,
            galleries: {{ json_encode($galleries->items()) }},

            openPreview(index) {
                this.currentIndex = index;
                this.activeImage = this.galleries[index];
                this.loading = true;
                this.open = true;
                document.body.classList.add('overflow-hidden');
            },

            closePreview() {
                this.open = false;
                document.body.classList.remove('overflow-hidden');
            },

            nextImage() {
                if (this.currentIndex < this.galleries.length - 1) {
                    this.loading = true;
                    this.currentIndex++;
                    this.activeImage = this.galleries[this.currentIndex];
                }
            },

            prevImage() {
                if (this.currentIndex > 0) {
                    this.loading = true;
                    this.currentIndex--;
                    this.activeImage = this.galleries[this.currentIndex];
                }
            }
        }"
        @keydown.escape.window="closePreview()"
        @keydown.arrow-right.window="open && nextImage()"
        @keydown.arrow-left.window="open && prevImage()"
    >

        {{-- Hero Section --}}
        @include('gallery.partials.hero')

        {{-- Gallery Content --}}
        <section id="galeri-foto" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

            {{-- Header & Search --}}
            @include('gallery.partials.header')

            {{-- Gallery Grid --}}
            <div id="gallery-list">
                @include('gallery.partials.grid')
            </div>

        </section>

        {{-- Lightbox --}}
        <x-gallery-lightbox />

    </div>
</x-app-layout>