<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa\KebiasaanBelajar;

class KebiasaanBelajarController extends Controller
{
    /**
     * Menampilkan Rekap Jurnal Gemar Belajar
     */
    public function index(Request $request)
    {
        // Filter bulan dan tahun
        $bulan = $request->input('bulan', date('n'));
        $tahun = $request->input('tahun', date('Y'));

        // Ambil jurnal siswa yang sedang login
        $data = KebiasaanBelajar::with('verifikasi')
            ->where('user_id', Auth::id())
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        // Total jurnal
        $total = $data->count();

        // Jumlah hari belajar
        $hariBelajar = $data->where('status', 1)->count();

        // Total durasi belajar
        $totalDurasi = $data->where('status', 1)->sum('durasi');

        // Persentase hari belajar
        $persentase = $total > 0
            ? round(($hariBelajar / $total) * 100, 1)
            : 0;

        return view('siswa.rekapkebiasaanbelajar', compact(
            'data',
            'total',
            'hariBelajar',
            'totalDurasi',
            'persentase',
            'bulan',
            'tahun'
        ));
    }


    /**
     * Menyimpan Jurnal Gemar Belajar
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

            'durasi' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'tempat' => [
                'nullable',
                'string',
                'max:255',
            ],

            'materi' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sumber' => [
                'nullable',
                'string',
                'max:255',
            ],

            'catatan' => [
                'nullable',
                'string',
            ],
        ]);

        // Tambahkan user_id siswa yang login
        $validated['user_id'] = Auth::id();

        // Simpan jurnal
        KebiasaanBelajar::create($validated);

        return back()->with(
            'success',
            'Jurnal Gemar Belajar berhasil ditambahkan!'
        );
    }


    /**
     * Menghapus Jurnal Gemar Belajar
     */
    public function destroy($id)
    {
        // Pastikan jurnal milik siswa yang sedang login
        $jurnal = KebiasaanBelajar::where('user_id', Auth::id())
            ->findOrFail($id);

        $jurnal->delete();

        return back()->with(
            'success',
            'Jurnal Gemar Belajar berhasil dihapus!'
        );
    }
}
