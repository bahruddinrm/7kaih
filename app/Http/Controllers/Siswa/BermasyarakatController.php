<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa\Bermasyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BermasyarakatController extends Controller
{
    /**
     * Menampilkan Rekap Jurnal Bermasyarakat
     */
    public function index(Request $request)
    {
        // Filter bulan dan tahun
        $bulan = $request->input('bulan', date('n'));
        $tahun = $request->input('tahun', date('Y'));

        // Validasi filter
        $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2025,2100'],
        ]);

        // Ambil jurnal siswa
        $data = Bermasyarakat::with('verifikasi')
            ->where('user_id', Auth::id())
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        // Statistik
        $total = $data->count();

        // Jumlah hari melakukan kegiatan bermasyarakat
        $hariBermasyarakat = $data->where('status', 1)->count();

        // Total durasi kegiatan dalam menit
        $totalDurasi = $data->where('status', 1)->sum('durasi');

        // Persentase kegiatan bermasyarakat
        $persentase = $total > 0
            ? round(($hariBermasyarakat / $total) * 100, 1)
            : 0;

        return view('siswa.rekapbermasyarakat', compact(
            'data',
            'bulan',
            'tahun',
            'total',
            'hariBermasyarakat',
            'totalDurasi',
            'persentase'
        ));
    }


    /**
     * Menyimpan Jurnal Bermasyarakat
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => [
                'required',
                'date',
            ],

            'status' => [
                'required',
                'boolean',
            ],

            'jenis_kegiatan' => [
                'nullable',
                'required_if:status,1',
                'string',
                'max:255',
            ],

            'lokasi' => [
                'nullable',
                'string',
                'max:255',
            ],

            'durasi' => [
                'nullable',
                'required_if:status,1',
                'integer',
                'min:1',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'catatan' => [
                'nullable',
                'string',
            ],
        ], [
            'tanggal.required' => 'Tanggal jurnal wajib diisi.',
            'status.required' => 'Silakan pilih status kegiatan bermasyarakat.',
            'jenis_kegiatan.required_if' => 'Jenis kegiatan wajib diisi jika memilih Ya.',
            'durasi.required_if' => 'Durasi kegiatan wajib diisi jika memilih Ya.',
            'durasi.min' => 'Durasi kegiatan minimal 1 menit.',
        ]);

        // Jika memilih Tidak, kosongkan detail kegiatan
        if (!$validated['status']) {
            $validated['jenis_kegiatan'] = null;
            $validated['lokasi'] = null;
            $validated['durasi'] = null;
            $validated['deskripsi'] = null;
        }

        // Tambahkan user_id siswa yang login
        $validated['user_id'] = Auth::id();

        // Simpan jurnal
        Bermasyarakat::create($validated);

        return redirect()
            ->route('siswa.rekapbermasyarakat')
            ->with('success', 'Jurnal Bermasyarakat berhasil disimpan!');
    }


    /**
     * Menghapus Jurnal Bermasyarakat
     */
    public function destroy($id)
    {
        // Cari jurnal berdasarkan ID dan pemiliknya
        $jurnal = Bermasyarakat::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Hapus jurnal
        $jurnal->delete();

        return redirect()
            ->route('siswa.rekapbermasyarakat')
            ->with('success', 'Jurnal Bermasyarakat berhasil dihapus!');
    }
}
