<?php

use App\Models\Absensi;
use App\Models\Rapat;
use App\Models\User;
use Database\Factories\AbsenFactory;

test('create form absen', function () {
    $rapat = Rapat::factory()->create([
        'nama_rapat' => 'Rapat Tahunan',
        'divisi_penyelenggara' => 'Divisi Keuangan',
        'ruang_rapat' => 'Ruang B',
        'waktu_rapat' => now()->addDays(7),
        'status' => 'aktif',
    ]);

    $absensiData = [
        'rapat_id' => $rapat->id,
        'nama_peserta' => 'John Doe',
        'divisi' => 'Divisi Keuangan',
        'tanda_tangan' => 'Tanda Tangan John Doe',
    ];

    $response = $this->post(route('absen.store'), $absensiData);

    $response->assertRedirect(route('home'));
    $response->assertSessionHas('success', 'Absensi berhasil dicatat.');

    $this->assertDatabaseHas('absensi', [
        'rapat_id' => $rapat->id,
        'nama_peserta' => 'John Doe',
        'divisi' => 'Divisi Keuangan',
        'tanda_tangan' => 'Tanda Tangan John Doe',
    ]);
});

test('export rekap rapat', function () {
    $admin = User::factory()->create();
    $rapat = Rapat::factory()->create();

    Absensi::factory()->count(3)->create([
        'rapat_id' => $rapat->id,
    ]);

    $expectedFilename = 'absensi-' . Str::slug($rapat->nama_rapat) . '-' . $rapat->waktu_rapat->format('d-m-Y') . '.xlsx';

    $response = $this->actingAs($admin)->get(route('rapat.export', $rapat));

    $response->assertSuccessful();
    $response->assertDownload($expectedFilename);
});
