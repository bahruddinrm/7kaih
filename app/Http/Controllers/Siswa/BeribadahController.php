<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa\Beribadah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeribadahController extends Controller
{
    /**
     * Tampilkan halaman rekap jurnal beribadah
     */

    public function index(Request $request)
    {
        $bulan = (int) ($request->bulan ?? date('m'));
        $tahun = (int) ($request->tahun ?? date('Y'));

        $user = Auth::user();

        $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $agama = trim($user->siswa?->agama ?? '');

        $data = Beribadah::with('verifikasi')
            ->where('user_id', $user->id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        // Total seluruh jurnal sesuai filter
        $total = $data->total();

        $beribadah = $total;

        $jumlahHari = cal_days_in_month(
            CAL_GREGORIAN,
            $bulan,
            $tahun
        );

        $persentase = $jumlahHari > 0
            ? round(($total / $jumlahHari) * 100)
            : 0;

        return view('siswa.rekapberibadah', compact(
            'data',
            'total',
            'beribadah',
            'persentase',
            'bulan',
            'tahun',
            'agama'
        ));
    }

    /**
     * Simpan jurnal
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Ambil agama dari tabel siswa
        $agama = trim($user->siswa?->agama ?? '');

        $request->validate([
            'tanggal' => ['required', 'date'],
        ]);

        $jurnal = Beribadah::firstOrNew([
            'user_id' => $user->id,
            'tanggal' => $request->tanggal,
        ]);

        if (strtolower($agama) === 'islam') {

            // Validasi khusus pengguna Muslim
            $request->validate([
                'subuh' => ['nullable'],
                'dzuhur' => ['nullable'],
                'ashar' => ['nullable'],
                'maghrib' => ['nullable'],
                'isya' => ['nullable'],
                'sholat_sunnah' => ['nullable'],
            ]);

            $jurnal->subuh = $request->input('subuh');
            $jurnal->dzuhur = $request->input('dzuhur');
            $jurnal->ashar = $request->input('ashar');
            $jurnal->maghrib = $request->input('maghrib');
            $jurnal->isya = $request->input('isya');
            $jurnal->sholat_sunnah = $request->input('sholat_sunnah');
        } else {

            // Validasi khusus pengguna non-Muslim
            $request->validate([
                'waktu_ibadah' => ['required'],
                'nama_ibadah' => ['required', 'string'],
            ]);

            $jurnal->waktu_ibadah = $request->waktu_ibadah;
            $jurnal->nama_ibadah = $request->nama_ibadah;
        }

        $jurnal->catatan = $request->catatan;
        $jurnal->save();

        return redirect()
            ->route('siswa.rekapberibadah')
            ->with('success', 'Jurnal berhasil disimpan.');
    }

    /**
     * Hapus jurnal
     */
    public function destroy($id)
    {
        $jurnal = Beribadah::where('user_id', Auth::id())
            ->findOrFail($id);

        $jurnal->delete();

        return back()->with('success', 'Jurnal berhasil dihapus.');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();

        // Pastikan hanya pemilik jurnal yang dapat mengubah datanya
        $jurnal = Beribadah::where('user_id', $user->id)
            ->findOrFail($id);

        // Ambil agama dari tabel siswa
        $agama = trim($user->siswa?->agama ?? '');

        // Validasi tanggal
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
        ]);

        if (strtolower($agama) === 'islam') {

            // Validasi data ibadah Muslim
            $validated = array_merge($validated, $request->validate([
                'subuh' => ['nullable', 'date_format:H:i'],
                'dzuhur' => ['nullable', 'date_format:H:i'],
                'ashar' => ['nullable', 'date_format:H:i'],
                'maghrib' => ['nullable', 'date_format:H:i'],
                'isya' => ['nullable', 'date_format:H:i'],
                'sholat_sunnah' => ['nullable', 'string', 'max:255'],
            ]));

            $jurnal->subuh = $validated['subuh'] ?? null;
            $jurnal->dzuhur = $validated['dzuhur'] ?? null;
            $jurnal->ashar = $validated['ashar'] ?? null;
            $jurnal->maghrib = $validated['maghrib'] ?? null;
            $jurnal->isya = $validated['isya'] ?? null;
            $jurnal->sholat_sunnah = $validated['sholat_sunnah'] ?? null;
        } else {

            // Validasi data ibadah Non-Muslim
            $validated = array_merge($validated, $request->validate([
                'waktu_ibadah' => ['required', 'date_format:H:i'],
                'nama_ibadah' => ['required', 'string', 'max:255'],
            ]));

            $jurnal->waktu_ibadah = $validated['waktu_ibadah'];
            $jurnal->nama_ibadah = $validated['nama_ibadah'];
        }

        $jurnal->tanggal = $validated['tanggal'];

        $jurnal->save();

        return redirect()
            ->route('siswa.rekapberibadah')
            ->with('success', 'Jurnal ibadah berhasil diperbarui.');
    }
}
