<?php

namespace Database\Seeders;

use App\Models\Positions;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            [
                'name' => 'Kepala Lab',
                'type' => 'dosen',
                'description' => 'Dosen penanggung jawab dan pengelola utama operasional laboratorium.',
            ],
            [
                'name' => 'Peneliti',
                'type' => 'dosen',
                'description' => 'Dosen anggota laboratorium yang aktif melakukan kegiatan riset dan publikasi.',
            ],
            [
                'name' => 'Mahasiswa Skripsi / Tingkat Akhir',
                'type' => 'mahasiswa',
                'description' => 'Mahasiswa semester akhir yang sedang melakukan riset atau tugas akhir di laboratorium.',
            ],
            [
                'name' => 'Mahasiswa Aktif',
                'type' => 'mahasiswa',
                'description' => 'Mahasiswa semester 1 sampai 6 yang terdaftar aktif dalam kegiatan riset atau asisten laboratorium.',
            ],
        ];

        foreach ($positions as $position) {
            Positions::firstOrCreate(
                ['name' => $position['name']],
                $position
            );
        }
    }
}