<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapat extends Model
{
    use HasFactory;

    protected $table = 'rapat';
    protected $fillable = [
        'nama_rapat',
        'divisi_penyelenggara',
        'ruang_rapat',
        'waktu_rapat',
        'status',
    ];

    protected $casts = [
        'waktu_rapat' => 'datetime', // <-- TAMBAHKAN INI
    ];
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }
}
