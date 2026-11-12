<section class="bg-white py-10 border-b border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-2 gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-gray-100 items-center">

            {{-- Total Anggota --}}
            <div class="p-4 flex flex-col justify-center items-center h-full">
                <p class="text-3xl font-black text-gray-900 leading-none">
                    {{ $members->total() }}
                </p>

                <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold mt-2">
                    Total Anggota Lab
                </p>

                <img src="{{ asset('images/people.svg') }}"
                    alt="Icon Total Anggota"
                    class="w-8 h-8 mb-3">
            </div>

            {{-- Logo Polinema --}}
            <div class="p-4 flex flex-col justify-center items-center h-full">
                <div class="h-9 flex items-center justify-center">
                    <img src="{{ asset('images/Jti_polinema.webp') }}"
                        alt="Logo JTI Polinema"
                        class="h-8 w-auto">
                </div>
                <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold mt-2">
                    JTI POLINEMA
                </p>
            </div>

        </div>
    </div>
</section>