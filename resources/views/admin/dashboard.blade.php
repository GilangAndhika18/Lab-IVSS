<x-admin-layout>
    <!-- Slot untuk Header -->
    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    <!-- Slot Utama (Isi Konten) -->
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Selamat Datang di Halaman Admin!
        </h3>
        <p class="mt-2 text-gray-600 dark:text-gray-400">
            Halaman ini menggunakan layout khusus admin yang terpisah dari halaman aplikasi biasa.
        </p>
    </div>
</x-admin-layout>