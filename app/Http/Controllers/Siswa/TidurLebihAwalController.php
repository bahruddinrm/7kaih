<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa\TidurLebihAwal;

class TidurLebihAwalController extends Controller
{
    /**
     * Menampilkan rekap jurnal Tidur Lebih Awal
     */
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('n'));
        $tahun = $request->input('tahun', date('Y'));

        // Ambil jurnal berdasarkan user yang login
        $jurnal = TidurLebihAwal::with('verifikasi')
            ->where('user_id', Auth::id())
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        // Statistik
        $total = $jurnal->count();

        $tepat = $jurnal->where('status', 'Tepat Waktu')->count();

        $terlambat = $jurnal->where('status', 'Terlambat')->count();

        $persentase = $total > 0
            ? round(($tepat / $total) * 100, 1)
            : 0;

        return view('siswa.rekaptidurlebihawal', compact(
            'jurnal',
            'total',
            'tepat',
            'terlambat',
            'persentase',
            'bulan',
            'tahun'
        ));
    }

    /**
     * Menyimpan jurnal Tidur Lebih Awal
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam_tidur' => 'required|date_format:H:i',
            'alasan' => 'nullable|string|max:1000',
            'catatan' => 'nullable|string|max:1000',
        ]);

        // Menentukan status secara otomatis
        $status = $validated['jam_tidur'] > '21:00'
            ? 'Terlambat'
            : 'Tepat Waktu';

        // Simpan jurnal
        $jurnal = TidurLebihAwal::create([
            'user_id' => Auth::id(),
            'tanggal' => $validated['tanggal'],
            'jam_tidur' => $validated['jam_tidur'],
            'status' => $status,
            'alasan' => $validated['alasan'] ?? null,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        // Membuat status verifikasi awal
        // $jurnal->verifikasi()->create([
        //     'status' => 'pending',
        // ]);

        return redirect()
            ->back()
            ->with('success', 'Jurnal Tidur Lebih Awal berhasil ditambahkan!');
    }


    /**
     * Menghapus jurnal Tidur Lebih Awal
     */
    public function destroy($id)
    {
        $jurnal = TidurLebihAwal::where('user_id', Auth::id())
            ->findOrFail($id);

        $jurnal->delete();

        return redirect()
            ->back()
            ->with('success', 'Jurnal Tidur Lebih Awal berhasil dihapus!');
    }
}
