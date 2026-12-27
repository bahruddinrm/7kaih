<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

use App\Models\Siswa\BangunPagi;
use App\Models\Siswa\Beribadah;
use App\Models\Siswa\Berolahraga;
use App\Models\Siswa\MakanSehatDanBergizi;
use App\Models\Siswa\KebiasaanBelajar;
use App\Models\Siswa\Bermasyarakat;
use App\Models\Siswa\TidurLebihAwal;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Relation::enforceMorphMap([
            'bangun_pagi' => BangunPagi::class,
            'beribadah' => Beribadah::class,
            'berolahraga' => Berolahraga::class,
            'makan_sehat_dan_bergizi' => MakanSehatDanBergizi::class,
            'kebiasaan_belajar' => KebiasaanBelajar::class,
            'bermasyarakat' => Bermasyarakat::class,
            'tidur_lebih_awal' => TidurLebihAwal::class,
        ]);
    }
}
