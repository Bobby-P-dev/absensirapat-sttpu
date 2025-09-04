<?php

namespace Database\Seeders;

use App\Models\Rapat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RapatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Hapus data lama untuk menghindari duplikasi
        Rapat::query()->delete();

        // 1. Buat 2 rapat yang AKTIF dan dijadwalkan HARI INI
        Rapat::factory()->create([
            'nama_rapat' => 'Rapat Koordinasi Pagi',
            'divisi_penyelenggara' => 'Manajemen',
            'ruang_rapat' => 'Ruang Meeting 1',
            'waktu_rapat' => now()->setHour(9)->setMinute(0), // Jam 9 pagi hari ini
            'status' => 'aktif',
        ]);

        Rapat::factory()->create([
            'nama_rapat' => 'Evaluasi Proyek Internal',
            'divisi_penyelenggara' => 'Teknologi Informasi',
            'ruang_rapat' => 'Ruang Meeting 2',
            'waktu_rapat' => now()->setHour(14)->setMinute(30), // Jam 14:30 hari ini
            'status' => 'aktif',
        ]);

        // 2. Buat 1 rapat yang dijadwalkan hari ini tapi TIDAK AKTIF
        Rapat::factory()->create([
            'nama_rapat' => 'Diskusi Tim Marketing (Dibatalkan)',
            'waktu_rapat' => now()->setHour(11)->setMinute(0),
            'status' => 'nonaktif',
        ]);

        // 3. Buat 10 rapat lainnya dengan data acak untuk masa depan
        Rapat::factory()->count(10)->create();
    }
}
