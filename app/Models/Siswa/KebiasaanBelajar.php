<?php

namespace App\Models\Siswa;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use App\Models\User;
use App\Models\VerifikasiJurnal;

class KebiasaanBelajar extends Model
{
    protected $table = 'kebiasaan_belajar';

    protected $fillable = [
        'user_id',
        'tanggal',
        'status',
        'durasi',
        'tempat',
        'materi',
        'sumber',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'status' => 'boolean',
        'durasi' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifikasi(): MorphOne
    {
        return $this->morphOne(
            VerifikasiJurnal::class,
            'jurnal'
        );
    }
}
