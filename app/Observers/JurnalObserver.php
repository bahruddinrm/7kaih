<?php

namespace App\Observers;

use App\Models\VerifikasiJurnal;
use Illuminate\Database\Eloquent\Model;

class JurnalObserver
{
    /**
     * Otomatis membuat verifikasi ketika jurnal dibuat.
     */
    public function created(Model $jurnal): void
    {
        VerifikasiJurnal::firstOrCreate(
            [
                'jurnal_type' => $jurnal->getMorphClass(),
                'jurnal_id' => $jurnal->getKey(),
            ],
            [
                'status' => 'pending',
            ]
        );
    }
}
