<section class="bg-[#f9f9f6] border-b border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-gray-300">
            <div class="py-8 sm:py-10 text-center">
                <p class="text-4xl font-black text-gray-900">{{ number_format($researcherCount) }}</p>
                <p class="mt-2 text-[11px] font-bold uppercase tracking-widest text-[#4D3D00]">Peneliti Aktif</p>
                <img src="{{ asset('images/people.svg') }}" alt="" aria-hidden="true" class="mx-auto mt-3 h-6 w-6">
            </div>
            <div class="py-8 sm:py-10 text-center">
                <p class="text-4xl font-black text-gray-900">{{ number_format($publicationCount) }}</p>
                <p class="mt-2 text-[11px] font-bold uppercase tracking-widest text-[#4D3D00]">Publikasi</p>
                <img src="{{ asset('images/file-earmark-text.svg') }}" alt="" aria-hidden="true" class="mx-auto mt-3 h-6 w-6">
            </div>
        </div>
    </div>
</section>