<?php

namespace App\Models\Siswa;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\VerifikasiJurnal;

class Bermasyarakat extends Model
{
    protected $table = 'bermasyarakat';

    protected $fillable = [
        'user_id',
        'tanggal',
        'status',
        'jenis_kegiatan',
        'lokasi',
        'durasi',
        'deskripsi',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'status' => 'boolean',
        'durasi' => 'integer',
    ];

    /**
     * Relasi dengan pengguna (siswa).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi verifikasi jurnal.
     */
    public function verifikasi()
    {
        return $this->morphOne(
            VerifikasiJurnal::class,
            'jurnal',
            'jurnal_type',
            'jurnal_id'
        );
    }
}
