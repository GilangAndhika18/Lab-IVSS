<section
    class="h-full rounded-xl bg-white shadow-sm"
    x-data="memberPublicationChart(@js($memberPublicationCounts))"
>
    <div class="border-b border-gray-100 px-5 py-4">
        <h2 class="text-base font-semibold text-slate-800">
            Jumlah publikasi setiap member
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            Perbandingan jumlah publikasi yang dimiliki setiap member.
        </p>
    </div>

    <div class="p-5">
        <p class="mb-5 text-sm font-medium text-slate-700">
            Total publikasi:
            <span class="font-semibold" x-text="total"></span>
        </p>

        <div
            class="overflow-x-auto"
            role="img"
            :aria-label="chartDescription"
        >
            <div class="flex min-w-full w-max items-stretch gap-4 border-b border-gray-200 pb-2">
                <template x-for="member in chartBars" :key="member.label">
                    <div class="flex h-64 w-20 shrink-0 flex-col items-center">
                        {{-- Area Batang --}}
                        <div class="flex w-full flex-1 flex-col items-center justify-end">
                            <span
                                class="mb-2 text-xs font-semibold text-slate-700"
                                x-text="member.value"
                            ></span>

                            <div
                                class="w-10 rounded-t-md bg-teal-600 transition-all duration-300"
                                :style="{ height: `${member.height}%` }"
                                aria-hidden="true"
                            ></div>
                        </div>

                        {{-- Nama Member --}}
                        <div class="mt-3 w-full text-center">
                            <span
                                class="block truncate text-xs font-medium text-slate-600"
                                :title="member.label"
                                x-text="member.label"
                            ></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <p
            x-show="members.length === 0"
            x-cloak
            class="py-8 text-center text-sm text-gray-500"
        >
            Belum ada data member.
        </p>
    </div>
</section>