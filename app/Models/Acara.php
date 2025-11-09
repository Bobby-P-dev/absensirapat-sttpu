<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acara extends Model
{
    use HasFactory;

    protected $table = 'acara';
    protected $fillable = [
        'nama_acara',
        'divisi_penyelenggara',
        'ruang_acara',
        'waktu_acara',
        'status',
    ];

    protected $casts = [
        'waktu_acara' => 'datetime', // <-- TAMBAHKAN INI
    ];
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }
}
