<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CetakJurnalController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil profil orang tua
        $profilOrangTua = $user->orangTua;

        if (!$profilOrangTua) {
            abort(404, 'Profil orang tua tidak ditemukan.');
        }

        // Ambil siswa yang terhubung
        $siswa = $profilOrangTua->siswa;

        if (!$siswa || !$siswa->user) {
            abort(404, 'Data siswa tidak ditemukan.');
        }

        $userIdSiswa = $siswa->user->id;

        // Filter periode
        $request->validate([
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2020|max:2100',
        ]);

        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        // Daftar 7 kebiasaan
        $kebiasaan = [
            [
                'key' => 'bangun_pagi',
                'nama' => 'Bangun Pagi',
                'tabel' => 'bangun_pagi',
            ],
            [
                'key' => 'beribadah',
                'nama' => 'Beribadah',
                'tabel' => 'beribadah',
            ],
            [
                'key' => 'berolahraga',
                'nama' => 'Berolahraga',
                'tabel' => 'berolahraga',
            ],
            [
                'key' => 'makan_sehat_dan_bergizi',
                'nama' => 'Makan Sehat dan Bergizi',
                'tabel' => 'makan_sehat_dan_bergizi',
            ],
            [
                'key' => 'kebiasaan_belajar',
                'nama' => 'Gemar Belajar',
                'tabel' => 'kebiasaan_belajar',
            ],
            [
                'key' => 'bermasyarakat',
                'nama' => 'Bermasyarakat',
                'tabel' => 'bermasyarakat',
            ],
            [
                'key' => 'tidur_lebih_awal',
                'nama' => 'Tidur Lebih Awal',
                'tabel' => 'tidur_lebih_awal',
            ],
        ];

        $rekap = collect();
        $detailJurnal = collect();

        $totalJurnal = 0;
        $totalTerverifikasi = 0;
        $totalPending = 0;

        foreach ($kebiasaan as $item) {

            $table = $item['tabel'];
            $type = $item['key'];

            // Ambil jurnal siswa berdasarkan periode
            $jurnal = DB::table($table)
                ->where('user_id', $userIdSiswa)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->orderBy('tanggal')
                ->get();

            // Ambil semua verifikasi untuk jenis jurnal ini
            $verifikasiData = DB::table('verifikasi_jurnal')
                ->where('jurnal_type', $type)
                ->whereIn('jurnal_id', $jurnal->pluck('id'))
                ->get()
                ->keyBy('jurnal_id');

            $jumlah = $jurnal->count();

            $terverifikasi = 0;
            $pending = 0;

            foreach ($jurnal as $data) {

                $verifikasi = $verifikasiData->get($data->id);

                $status = $verifikasi->status ?? 'belum diverifikasi';

                // Status diterima dihitung sebagai terverifikasi
                if ($status === 'diterima') {
                    $terverifikasi++;
                }

                // Status pending dihitung sebagai menunggu
                elseif ($status === 'pending') {
                    $pending++;
                }

                // Ambil isi jurnal
                $isi = [];

                $kolomIsi = [
                    'jam_bangun',
                    'jam_tidur',
                    'aktivitas',
                    'kegiatan',
                    'jenis_olahraga',
                    'durasi',
                    'menu_makanan',
                    'makanan',
                    'keterangan',
                    'catatan',
                    'kegiatan_belajar',
                    'materi',
                    'kegiatan_sosial',
                ];

                foreach ($kolomIsi as $kolom) {

                    if (
                        isset($data->$kolom) &&
                        $data->$kolom !== null &&
                        $data->$kolom !== ''
                    ) {
                        $isi[] = ucfirst(str_replace('_', ' ', $kolom))
                            . ': ' . $data->$kolom;
                    }
                }

                $detailJurnal->push([
                    'tanggal' => $data->tanggal,
                    'kebiasaan' => $item['nama'],
                    'isi' => $isi,
                    'status' => $status,
                    'catatan_guru' => $verifikasi->catatan ?? null,
                ]);
            }

            // Persentase jurnal diterima
            $persentase = $jumlah > 0
                ? round(($terverifikasi / $jumlah) * 100)
                : 0;

            $rekap->push([
                'nama' => $item['nama'],
                'total' => $jumlah,
                'terverifikasi' => $terverifikasi,
                'pending' => $pending,
                'persentase' => $persentase,
            ]);

            $totalJurnal += $jumlah;
            $totalTerverifikasi += $terverifikasi;
            $totalPending += $pending;
        }

        // Persentase keseluruhan
        $persentaseKeseluruhan = $totalJurnal > 0
            ? round(($totalTerverifikasi / $totalJurnal) * 100)
            : 0;

        // Urutkan detail berdasarkan tanggal
        $detailJurnal = $detailJurnal
            ->sortBy('tanggal')
            ->values();

        return view('orangtua.cetakjurnal', compact(
            'user',
            'siswa',
            'bulan',
            'tahun',
            'rekap',
            'detailJurnal',
            'totalJurnal',
            'totalTerverifikasi',
            'totalPending',
            'persentaseKeseluruhan'
        ));
    }
}
