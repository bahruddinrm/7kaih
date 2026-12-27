<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Profil orang tua
        $profilOrangTua = $user->orangTua;

        if (!$profilOrangTua) {
            abort(404, 'Profil orang tua tidak ditemukan.');
        }

        // Siswa yang terhubung dengan orang tua
        $siswa = $profilOrangTua->siswa;

        if (!$siswa) {
            abort(404, 'Data siswa yang terhubung tidak ditemukan.');
        }

        // User siswa
        $userSiswa = $siswa->user;

        if (!$userSiswa) {
            abort(404, 'Akun siswa belum terhubung.');
        }

        $userIdSiswa = $userSiswa->id;

        $bulan = now()->month;
        $tahun = now()->year;

        // Daftar tujuh kebiasaan
        $kebiasaan = [
            [
                'key' => 'bangun_pagi',
                'nama' => 'Bangun Pagi',
                'tabel' => 'bangun_pagi',
                'icon' => 'sunrise',
            ],
            [
                'key' => 'beribadah',
                'nama' => 'Beribadah',
                'tabel' => 'beribadah',
                'icon' => 'heart',
            ],
            [
                'key' => 'berolahraga',
                'nama' => 'Berolahraga',
                'tabel' => 'berolahraga',
                'icon' => 'activity',
            ],
            [
                'key' => 'makan_sehat_dan_bergizi',
                'nama' => 'Makan Sehat dan Bergizi',
                'tabel' => 'makan_sehat_dan_bergizi',
                'icon' => 'apple',
            ],
            [
                'key' => 'kebiasaan_belajar',
                'nama' => 'Gemar Belajar',
                'tabel' => 'kebiasaan_belajar',
                'icon' => 'book-open',
            ],
            [
                'key' => 'bermasyarakat',
                'nama' => 'Bermasyarakat',
                'tabel' => 'bermasyarakat',
                'icon' => 'users',
            ],
            [
                'key' => 'tidur_lebih_awal',
                'nama' => 'Tidur Lebih Awal',
                'tabel' => 'tidur_lebih_awal',
                'icon' => 'moon',
            ],
        ];

        // Statistik keseluruhan
        $totalJurnal = 0;
        $totalTerverifikasi = 0;
        $totalPending = 0;

        $perkembangan = collect();
        $aktivitasTerbaru = collect();

        foreach ($kebiasaan as $item) {

            $table = $item['tabel'];
            $type = $item['key'];

            $queryJurnal = DB::table($table)
                ->where('user_id', $userIdSiswa)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun);

            // Total jurnal
            $jumlah = (clone $queryJurnal)->count();

            $terverifikasi = (clone $queryJurnal)
                ->whereExists(function ($query) use ($table, $type) {
                    $query->select(DB::raw(1))
                        ->from('verifikasi_jurnal')
                        ->whereColumn(
                            'verifikasi_jurnal.jurnal_id',
                            $table . '.id'
                        )
                        ->where(
                            'verifikasi_jurnal.jurnal_type',
                            $type
                        )
                        ->whereIn(
                            'verifikasi_jurnal.status',
                            ['diterima', 'terverifikasi', 'disetujui']
                        );
                })
                ->count();

            $pending = (clone $queryJurnal)
                ->where(function ($query) use ($table, $type) {

                    // Ada status pending
                    $query->whereExists(function ($subQuery) use ($table, $type) {
                        $subQuery->select(DB::raw(1))
                            ->from('verifikasi_jurnal')
                            ->whereColumn(
                                'verifikasi_jurnal.jurnal_id',
                                $table . '.id'
                            )
                            ->where(
                                'verifikasi_jurnal.jurnal_type',
                                $type
                            )
                            ->where(
                                'verifikasi_jurnal.status',
                                'pending'
                            );
                    })

                        // Atau belum ada record verifikasi
                        ->orWhereNotExists(function ($subQuery) use ($table, $type) {
                            $subQuery->select(DB::raw(1))
                                ->from('verifikasi_jurnal')
                                ->whereColumn(
                                    'verifikasi_jurnal.jurnal_id',
                                    $table . '.id'
                                )
                                ->where(
                                    'verifikasi_jurnal.jurnal_type',
                                    $type
                                );
                        });
                })
                ->count();

            // Persentase verifikasi untuk kebiasaan ini
            $persentase = $jumlah > 0
                ? round(($terverifikasi / $jumlah) * 100)
                : 0;

            $totalJurnal += $jumlah;
            $totalTerverifikasi += $terverifikasi;
            $totalPending += $pending;

            $perkembangan->push([
                'nama' => $item['nama'],
                'icon' => $item['icon'],
                'total' => $jumlah,
                'terverifikasi' => $terverifikasi,
                'pending' => $pending,
                'persentase' => $persentase,
            ]);

            $terbaru = DB::table($table)
                ->where('user_id', $userIdSiswa)
                ->select('id', 'tanggal')
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            foreach ($terbaru as $jurnal) {

                $verifikasi = DB::table('verifikasi_jurnal')
                    ->where('jurnal_type', $type)
                    ->where('jurnal_id', $jurnal->id)
                    ->orderByDesc('id')
                    ->first();

                $aktivitasTerbaru->push([
                    'nama' => $item['nama'],
                    'tanggal' => $jurnal->tanggal,
                    'status' => $verifikasi->status
                        ?? 'belum diverifikasi',
                ]);
            }
        }

        $aktivitasTerbaru = $aktivitasTerbaru
            ->sortByDesc('tanggal')
            ->take(10)
            ->values();
        
            // Persentase capaian verifikasi keseluruhan
        $persentaseKeseluruhan = $totalJurnal > 0
            ? round(($totalTerverifikasi / $totalJurnal) * 100)
            : 0;

        return view('orangtua.dashboard', compact(
            'user',
            'profilOrangTua',
            'siswa',
            'totalJurnal',
            'totalTerverifikasi',
            'totalPending',
            'persentaseKeseluruhan',
            'perkembangan',
            'aktivitasTerbaru',
        ));
    }
}
