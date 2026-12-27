<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use App\Models\Siswa\BangunPagi;
use App\Models\Siswa\Beribadah;
use App\Models\Siswa\Berolahraga;
use App\Models\Siswa\MakanSehatDanBergizi;
use App\Models\Siswa\KebiasaanBelajar;
use App\Models\Siswa\Bermasyarakat;
use App\Models\Siswa\TidurLebihAwal;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Ambil data guru
        $guru = $user->guru;

        abort_if(!$guru, 403, 'Data guru tidak ditemukan.');

        // Ambil kelas yang menjadi tanggung jawab guru
        $kelas = $guru->kelasWali()->get();

        // Ambil ID kelas
        $kelasIds = $kelas->pluck('id');

        // Ambil seluruh user siswa dari kelas wali
        $siswaQuery = User::whereHas('siswa', function ($query) use ($kelasIds) {
            $query->whereIn('kelas_id', $kelasIds);
        });

        $siswa = (clone $siswaQuery)->count();

        $userIds = (clone $siswaQuery)->pluck('id');
        // dd([
        //     'user_login' => $user->id,
        //     'nama_guru' => $guru->user->nama ?? $user->nama,
        //     'guru_id' => $guru->id,

        //     'kelas_wali' => $kelas->toArray(),

        //     'kelas_ids' => $kelasIds->toArray(),

        //     'jumlah_siswa' => $siswa,

        //     'user_ids_siswa' => $userIds->toArray(),
        // ]);

        // Daftar tujuh jurnal
        $jurnalModels = [
            'Bangun Pagi' => BangunPagi::class,
            'Beribadah' => Beribadah::class,
            'Berolahraga' => Berolahraga::class,
            'Makan Sehat' => MakanSehatDanBergizi::class,
            'Gemar Belajar' => KebiasaanBelajar::class,
            'Bermasyarakat' => Bermasyarakat::class,
            'Tidur Lebih Awal' => TidurLebihAwal::class,
        ];

        $totalJurnal = 0;
        $menungguVerifikasi = 0;
        $sudahDiverifikasi = 0;

        $dataKebiasaan = [];

        foreach ($jurnalModels as $nama => $model) {

            $query = $model::whereIn('user_id', $userIds);

            // Total jurnal per kebiasaan
            $total = (clone $query)->count();

            // Jurnal menunggu verifikasi
            $pending = (clone $query)
                ->whereHas('verifikasi', function ($q) {
                    $q->where('status', 'pending');
                })
                ->count();

            // Jurnal yang sudah diproses
            $diverifikasi = (clone $query)
                ->whereHas('verifikasi', function ($q) {
                    $q->where('status', '!=', 'pending');
                })
                ->count();

            $totalJurnal += $total;
            $menungguVerifikasi += $pending;
            $sudahDiverifikasi += $diverifikasi;

            $dataKebiasaan[] = [
                'nama' => $nama,
                'total' => $total,
                'pending' => $pending,
                'diverifikasi' => $diverifikasi,
            ];
        }

        return view('guru.dashboard', [
            'user' => $user,
            'guru' => $guru,
            'kelas' => $kelas,
            'siswa' => $siswa,
            'totalJurnal' => $totalJurnal,
            'menungguVerifikasi' => $menungguVerifikasi,
            'sudahDiverifikasi' => $sudahDiverifikasi,
            'dataKebiasaan' => $dataKebiasaan,
        ]);
    }
}
