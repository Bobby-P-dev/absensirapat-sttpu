<?php

use App\Models\Rapat;
use App\Models\User;

test('halaman manajemen rapat admin', function () {

    $admin = User::factory()->create();
    $response =  $this->actingAs($admin)->get(route('admin.rapat.index'));

    $response->assertStatus(200);
    $response->assertViewIs('admin.rapat.index');
});

test('admin dapat melihat data rapat di halaman manajemen', function () {

    $admin = User::factory()->create();

    $rapat = Rapat::factory()->create([
        'nama_rapat' => 'Rapat Bulanan',
        'divisi_penyelenggara' => 'Divisi Teknologi',
        'ruang_rapat' => 'Ruang A',
        'waktu_rapat' => now(),
        'status' => 'aktif',
    ]);
    $response =  $this->actingAs($admin)->get(route('admin.rapat.index'));

    $response->assertStatus(200);
    $response->AssertSee('Rapat Bulanan');
});

test('admin dapat membuat rapat baru', function () {

    $admin = User::factory()->create();

    $response =  $this->actingAs($admin)->get(route('admin.rapat.create'));

    $response->assertStatus(200);
    $response->assertViewIs('admin.rapat.rapat-create');
});

test('admin dapat menyimpan rapat baru', function () {

    $admin = User::factory()->create();

    $data = [
        'nama_rapat' => 'Rapat Tahunan',
        'divisi_penyelenggara' => 'Divisi Keuangan',
        'ruang_rapat' => 'Ruang B',
        'waktu_rapat' => now()->addDays(7),
        'status' => 'aktif',
    ];

    $response =  $this->actingAs($admin)->post(route('admin.rapat.store'), $data);

    $response->assertRedirect(route('admin.rapat.index'));
    $this->assertDatabaseHas('rapat', $data);
});

test('admin dapat mengedit rapat', function () {

    $admin = User::factory()->create();
    $rapat = Rapat::factory()->create();

    $response =  $this->actingAs($admin)->get(route('admin.rapat.edit', $rapat->id));

    $response->assertStatus(200);
    $response->assertViewIs('admin.rapat.rapat-edit');
});

test('admin dapat memperbarui rapat', function () {

    $admin = User::factory()->create();
    $rapat = Rapat::factory()->create();

    $data = [
        'nama_rapat' => 'Rapat Perubahan',
        'divisi_penyelenggara' => 'Divisi Pemasaran',
        'ruang_rapat' => 'Ruang C',
        'waktu_rapat' => now()->addDays(3),
        'status' => 'aktif',
    ];

    $response =  $this->actingAs($admin)->put(route('admin.rapat.update', $rapat->id), $data);

    $response->assertRedirect(route('admin.rapat.index'));
    $this->assertDatabaseHas('rapat', $data);
});
