<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik pengguna berdasarkan role
        $totalSiswa = DB::table('users')
            ->where('role', 'siswa')
            ->count();

        $totalGuru = DB::table('users')
            ->where('role', 'guru')
            ->count();

        $totalOrangTua = DB::table('users')
            ->where('role', 'orang_tua')
            ->count();

        $totalKelas = DB::table('kelas')->count();

        // Daftar tabel jurnal dan morph type
        $daftarJurnal = [
            [
                'nama' => 'Bangun Pagi',
                'tabel' => 'bangun_pagi',
                'type' => 'bangun_pagi',
            ],
            [
                'nama' => 'Beribadah',
                'tabel' => 'beribadah',
                'type' => 'beribadah',
            ],
            [
                'nama' => 'Berolahraga',
                'tabel' => 'berolahraga',
                'type' => 'berolahraga',
            ],
            [
                'nama' => 'Makan Sehat dan Bergizi',
                'tabel' => 'makan_sehat_dan_bergizi',
                'type' => 'makan_sehat_dan_bergizi',
            ],
            [
                'nama' => 'Gemar Belajar',
                'tabel' => 'kebiasaan_belajar',
                'type' => 'kebiasaan_belajar',
            ],
            [
                'nama' => 'Bermasyarakat',
                'tabel' => 'bermasyarakat',
                'type' => 'bermasyarakat',
            ],
            [
                'nama' => 'Tidur Lebih Awal',
                'tabel' => 'tidur_lebih_awal',
                'type' => 'tidur_lebih_awal',
            ],
        ];

        $totalJurnal = 0;
        $totalTerverifikasi = 0;
        $totalPending = 0;
        $totalDitolak = 0;

        $perkembangan = [];

        foreach ($daftarJurnal as $jurnal) {

            // Total jurnal pada masing-masing tabel
            $jumlahJurnal = DB::table($jurnal['tabel'])->count();

            // Total verifikasi berdasarkan morph type dan ID jurnal
            $jumlahTerverifikasi = DB::table('verifikasi_jurnal')
                ->where('jurnal_type', $jurnal['type'])
                ->whereIn('status', [
                    'terverifikasi',
                    'disetujui',
                    'diterima',
                ])
                ->count();

            $jumlahPending = DB::table('verifikasi_jurnal')
                ->where('jurnal_type', $jurnal['type'])
                ->where('status', 'pending')
                ->count();

            $jumlahDitolak = DB::table('verifikasi_jurnal')
                ->where('jurnal_type', $jurnal['type'])
                ->where('status', 'ditolak')
                ->count();

            $totalJurnal += $jumlahJurnal;
            $totalTerverifikasi += $jumlahTerverifikasi;
            $totalPending += $jumlahPending;
            $totalDitolak += $jumlahDitolak;

            $persentase = $jumlahJurnal > 0
                ? round(($jumlahTerverifikasi / $jumlahJurnal) * 100)
                : 0;

            $perkembangan[] = [
                'nama' => $jurnal['nama'],
                'total' => $jumlahJurnal,
                'terverifikasi' => $jumlahTerverifikasi,
                'pending' => $jumlahPending,
                'ditolak' => $jumlahDitolak,
                'persentase' => min($persentase, 100),
            ];
        }

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalGuru',
            'totalOrangTua',
            'totalKelas',
            'totalJurnal',
            'totalTerverifikasi',
            'totalPending',
            'totalDitolak',
            'perkembangan'
        ));
    }
}
