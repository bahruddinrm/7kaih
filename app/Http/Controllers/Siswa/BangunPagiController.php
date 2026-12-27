<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa\BangunPagi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BangunPagiController extends Controller
{
    /**
     * Menampilkan rekap jurnal bangun pagi
     */

    public function index()
    {
        // Mengambil jurnal Bangun Pagi beserta status verifikasi
        $jurnal = BangunPagi::with('verifikasi')
            ->where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        // Total jurnal
        $total = $jurnal->count();

        // Jumlah bangun tepat waktu (maksimal 04:30)
        $tepat = $jurnal->filter(function ($item) {
            return $item->jam_bangun <= '04:30';
        })->count();

        // Jumlah bangun terlambat
        $terlambat = $total - $tepat;

        // Persentase bangun tepat waktu
        $persentase = $total > 0
            ? round(($tepat / $total) * 100, 1)
            : 0;

        return view('siswa.rekapbangunpagi', compact(
            'jurnal',
            'total',
            'tepat',
            'terlambat',
            'persentase'
        ));
    }


    /**
     * Menyimpan jurnal bangun pagi
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam_bangun' => 'required',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($validated) {

                $jurnal = BangunPagi::create([
                    'user_id' => Auth::id(),
                    'tanggal' => $validated['tanggal'],
                    'jam_bangun' => $validated['jam_bangun'],
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                // $jurnal->verifikasi()->create([
                //     'status' => 'pending',
                // ]);
            });

            return redirect()->back()->with(
                'success',
                'Jurnal Bangun Pagi berhasil disimpan dan menunggu verifikasi.'
            );
        } catch (\Throwable $e) {

            report($e);

            return redirect()->back()->with(
                'error',
                'Gagal menyimpan jurnal: ' . $e->getMessage()
            );
        }
    }

    /**
     * Menghapus jurnal bangun pagi
     */
    public function destroy($id)
    {
        $jurnal = BangunPagi::where('user_id', Auth::id())
            ->findOrFail($id);

        $jurnal->delete();

        return redirect()->back()->with(
            'success',
            'Jurnal Bangun Pagi berhasil dihapus!'
        );
    }
}
