<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Pastikan hanya siswa yang dapat mengakses dashboard ini
        abort_unless($user && $user->role === 'siswa', 403);

        $hariIni = Carbon::today();
        $awalBulan = Carbon::now()->startOfMonth();
        $awalTahun = Carbon::now()->startOfYear();
        $hariBerjalan = Carbon::now()->day;

        // Ketujuh tabel jurnal siswa
        $tabelKebiasaan = [
            'bangun_pagi' => 'Bangun Pagi',
            'beribadah' => 'Beribadah',
            'berolahraga' => 'Berolahraga',
            'makan_sehat_dan_bergizi' => 'Makan Sehat',
            'kebiasaan_belajar' => 'Gemar Belajar',
            'bermasyarakat' => 'Bermasyarakat',
            'tidur_lebih_awal' => 'Tidur Cepat',
        ];

        $statusKebiasaan = [];
        $progresMingguan = [];

        $totalJurnalHariIni = 0;
        $totalJurnalBulanIni = 0;
        $totalJurnalTahunIni = 0;

        $tanggalAktif = collect();

        foreach ($tabelKebiasaan as $namaTabel => $namaKebiasaan) {

            $query = DB::table($namaTabel)
                ->where('user_id', $user->id);

            // 1. Periksa jurnal hari ini
            $sudahMengisi = (clone $query)
                ->whereDate('tanggal', $hariIni)
                ->exists();

            $statusKebiasaan[$namaTabel] = $sudahMengisi
                ? 'selesai'
                : 'belum';

            if ($sudahMengisi) {
                $totalJurnalHariIni++;
            }

            // 2. Hitung jumlah hari pengisian bulan ini
            $tanggalBulanIni = (clone $query)
                ->whereBetween('tanggal', [
                    $awalBulan->toDateString(),
                    $hariIni->toDateString()
                ])
                ->distinct()
                ->count('tanggal');

            $totalJurnalBulanIni += $tanggalBulanIni;

            // 3. Hitung jumlah jurnal tahun ini
            $totalJurnalTahunIni += (clone $query)
                ->whereBetween('tanggal', [
                    $awalTahun->toDateString(),
                    $hariIni->toDateString()
                ])
                ->count();

            // 4. Ambil tanggal aktif untuk konsistensi
            $tanggalTahunIni = (clone $query)
                ->whereBetween('tanggal', [
                    $awalTahun->toDateString(),
                    $hariIni->toDateString()
                ])
                ->distinct()
                ->pluck('tanggal');

            $tanggalAktif = $tanggalAktif->merge(
                $tanggalTahunIni->map(function ($tanggal) {
                    return Carbon::parse($tanggal)->toDateString();
                })
            );

            // 5. Hitung persentase progres setiap kebiasaan
            $persentase = ($hariBerjalan > 0)
                ? ($tanggalBulanIni / $hariBerjalan) * 100
                : 0;

            $progresMingguan[] = round(
                min($persentase, 100),
                1
            );
        }

        // Jumlah kebiasaan yang sudah diisi hari ini
        $total = count($tabelKebiasaan);

        // Persentase pencapaian hari ini
        $persentaseKebiasaan = round(
            ($totalJurnalHariIni / $total) * 100,
            1
        );

        // Jumlah hari unik yang memiliki minimal satu jurnal
        $totalHariAktif = $tanggalAktif
            ->unique()
            ->count();

        return view('siswa.dashboard', compact(
            'totalJurnalHariIni',
            'totalJurnalBulanIni',
            'totalJurnalTahunIni',
            'totalHariAktif',
            'persentaseKebiasaan',
            'statusKebiasaan',
            'progresMingguan'
        ));
    }
}
