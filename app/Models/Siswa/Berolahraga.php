<?php

namespace App\Models\Siswa;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\VerifikasiJurnal;

class Berolahraga extends Model
{
    protected $table = 'berolahraga';

    protected $fillable = [
        'user_id',
        'tanggal',
        'status',
        'jenis_olahraga',
        'durasi',
        'intensitas',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'status' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifikasi()
    {
        return $this->morphOne(
            VerifikasiJurnal::class,
            'jurnal'
        );
    }
}
