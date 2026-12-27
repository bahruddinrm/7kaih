<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiJurnal extends Model
{
    protected $table = 'verifikasi_jurnal';

    protected $fillable = [
        'jurnal_type',
        'jurnal_id',
        'status',
        'diverifikasi_oleh',
        'diverifikasi_pada',
        'catatan',
    ];

    protected $casts = [
        'diverifikasi_pada' => 'datetime',
    ];

    /**
     * Relasi ke tabel kegiatan 7KAIH
     */
    public function jurnal(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Relasi ke user yang melakukan verifikasi
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'diverifikasi_oleh'
        );
    }
}
