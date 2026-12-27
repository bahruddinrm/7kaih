<?php

namespace App\Models\Siswa;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\VerifikasiJurnal;

class Beribadah extends Model
{
    use HasFactory;

    protected $table = 'beribadah';

    protected $fillable = [
        'user_id',
        'tanggal',
        'subuh',
        'dzuhur',
        'ashar',
        'maghrib',
        'isya',
        'sholat_sunnah',
        'waktu_ibadah',
        'nama_ibadah',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifikasi()
    {
        return $this->morphOne(
            VerifikasiJurnal::class,
            'jurnal'
        );
    }
}
