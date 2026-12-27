<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa\MakanSehatDanBergizi;

class MakanSehatDanBergiziController extends Controller
{
    /**
     * Menampilkan rekap jurnal Makan Sehat dan Bergizi
     */
    public function index(Request $request)
    {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));

        $query = MakanSehatDanBergizi::where(
            'user_id',
            Auth::id()
        )
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        /*
         * Mengambil seluruh data untuk menghitung statistik.
         * menu_makanan otomatis menjadi array melalui $casts Model.
         */
        $semuaJurnal = (clone $query)->get();

        $total = $semuaJurnal->count();

        // Empat komponen utama harus terisi
        $bergizi = $semuaJurnal->filter(function ($item) {

            $komponen = $item->menu_makanan ?? [];

            return !empty($komponen['makanan_pokok'])
                && !empty($komponen['lauk_pauk'])
                && !empty($komponen['sayuran'])
                && !empty($komponen['buah']);
        })->count();

        $belumBergizi = $total - $bergizi;

        $persentase = $total > 0
            ? round(($bergizi / $total) * 100, 1)
            : 0;

        /*
         * Pagination jurnal
         */
        $jurnal = (clone $query)
            ->with('verifikasi')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        /*
         * Alias komponen untuk kompatibilitas dengan Blade.
         */
        $jurnal->getCollection()->transform(function ($item) {
            $item->komponen = $item->menu_makanan ?? [];

            return $item;
        });

        return view(
            'siswa.rekapmakansehatdanbergizi',
            compact(
                'jurnal',
                'total',
                'bergizi',
                'belumBergizi',
                'persentase',
                'bulan',
                'tahun'
            )
        );
    }

    /**
     * Menyimpan jurnal
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',

            'makanan_pokok' => 'required|string|max:200',
            'lauk_pauk' => 'required|string|max:200',
            'sayuran' => 'required|string|max:200',
            'buah' => 'required|string|max:200',
            'susu' => 'nullable|string|max:200',

            'catatan' => 'nullable|string|max:1000',
        ]);

        $komponen = [
            'makanan_pokok' => $validated['makanan_pokok'],
            'lauk_pauk' => $validated['lauk_pauk'],
            'sayuran' => $validated['sayuran'],
            'buah' => $validated['buah'],
            'susu' => $validated['susu'] ?? null,
        ];

        MakanSehatDanBergizi::create([
            'user_id' => Auth::id(),
            'tanggal' => $validated['tanggal'],
            'menu_makanan' => $komponen,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->back()->with(
            'success',
            'Jurnal Makan Sehat dan Bergizi berhasil ditambahkan!'
        );
    }

    /**
     * Menghapus jurnal
     */
    public function destroy($id)
    {
        $jurnal = MakanSehatDanBergizi::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $jurnal->delete();

        return redirect()->back()->with(
            'success',
            'Jurnal Makan Sehat dan Bergizi berhasil dihapus!'
        );
    }
}
