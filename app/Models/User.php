<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PayrollComponent; 

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];

    // Relasi antar tabel
    public function role() { return $this->belongsTo(Role::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function leaves() { return $this->hasMany(Leave::class); }
    public function payrolls() { return $this->hasMany(PayrollHistory::class); }
    
    // Relasi Komponen Gaji
    public function jabatan() { return $this->belongsTo(PayrollComponent::class, 'jabatan_id'); }
    public function fungsional() { return $this->belongsTo(PayrollComponent::class, 'fungsional_id'); }
    public function pendidikan() { return $this->belongsTo(PayrollComponent::class, 'pendidikan_id'); }
    
    // 👇 RELASI BARU: TARIF SKS
    public function tarifSks() { return $this->belongsTo(PayrollComponent::class, 'tarif_sks_id'); }

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role_id',
        'kategori_pegawai',
        'golongan',
        'masa_kerja_tahun',
        'akses_wfo',     // <-- TAMBAHKAN INI
        'akses_lembur',  // <-- TAMBAHKAN INI
        'akses_sks',
        'jabatan_struktural',
        'tunjangan_fungsional',
        'potong_bpjs',
        'nama_bank',
        'no_rekening',
        'jabatan_id',     
        'fungsional_id',  
        'pendidikan_id',  
        'tarif_sks_id',   // <-- BARU
        'pph_persen',     // <-- BARU
    ];
}