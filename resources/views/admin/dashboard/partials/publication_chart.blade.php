<section
    class="h-full rounded-xl bg-white shadow-sm"
    x-data="publicationChart(@js($publicationTypeCounts))"
>
    <div class="border-b border-gray-100 px-5 py-4">
        <h2 class="text-base font-semibold text-slate-800">
            Publikasi berdasarkan jenis
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            Proporsi setiap jenis publikasi yang tersimpan di database.
        </p>
    </div>

    <div class="flex flex-col items-center gap-6 p-5 sm:flex-row sm:items-center sm:gap-10">
        <div
            class="relative h-56 w-56 shrink-0 rounded-full shadow-inner"
            :style="chartStyle"
            role="img"
            :aria-label="chartDescription"
        >
            <template x-for="label in chartLabels" :key="label.label">
                <span
                    class="absolute -translate-x-1/2 -translate-y-1/2 whitespace-nowrap text-xs font-bold text-white drop-shadow-[0_1px_2px_rgba(0,0,0,0.9)]"
                    :style="label.style"
                    x-text="`${label.percentage}%`"
                    aria-hidden="true"
                ></span>
            </template>
        </div>

        <div class="w-full min-w-0 max-w-md">
            <p class="mb-3 text-sm font-medium text-slate-700">
                Total publikasi:
                <span class="font-semibold" x-text="total"></span>
            </p>

            <ul class="space-y-2">
                <template x-for="publication in publications" :key="publication.label">
                    <li class="flex items-center gap-3 text-sm">
                        <span
                            class="h-3 w-3 shrink-0 rounded-full"
                            :style="{ backgroundColor: publication.color }"
                            aria-hidden="true"
                        ></span>
                        <span class="min-w-0 flex-1 truncate text-slate-700" x-text="publication.label"></span>
                        <span class="shrink-0 font-medium text-slate-800" x-text="publication.value"></span>
                    </li>
                </template>
            </ul>

            <p
                x-show="total === 0"
                x-cloak
                class="text-sm text-gray-500"
            >
                Belum ada data publikasi.
            </p>
        </div>
    </div>
</section>