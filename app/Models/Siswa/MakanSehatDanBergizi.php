<?php

namespace App\Models\Siswa;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use App\Models\User;
use App\Models\VerifikasiJurnal;

class MakanSehatDanBergizi extends Model
{
    protected $table = 'makan_sehat_dan_bergizi';

    protected $fillable = [
        'user_id',
        'tanggal',
        'menu_makanan',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'menu_makanan' => 'array',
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
