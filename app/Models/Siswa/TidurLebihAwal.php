<?php

namespace App\Models\Siswa;

use Illuminate\Database\Eloquent\Model;
use App\Models\VerifikasiJurnal;

class TidurLebihAwal extends Model
{
    protected $table = 'tidur_lebih_awal';

    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_tidur',
        'status',
        'alasan',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi dengan tabel users
     */
    public function user()
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'user_id'
        );
    }

    /**
     * Relasi verifikasi jurnal (Polymorphic)
     */
    public function verifikasi()
    {
        return $this->morphOne(
            VerifikasiJurnal::class,
            'jurnal'
        );
    }
}
