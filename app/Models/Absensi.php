<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';
    protected $fillable = [
        'rapat_id',
        'nama_peserta',
        'divisi',
        'tanda_tangan',
    ];

    protected $casts = [
        'waktu_rapat' => 'datetime', // <-- TAMBAHKAN INI
    ];
    public function rapat()
    {
        return $this->belongsTo(Rapat::class);
    }
}
