<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    // Buka gembok keamanan agar sistem bisa menyimpan data cuti
    protected $guarded = [];

    // Relasi balik ke tabel User (Pegawai)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}