<?php

namespace App\Models\Siswa;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\VerifikasiJurnal;

class BangunPagi extends Model
{
    protected $table = 'bangun_pagi';

    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_bangun',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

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
