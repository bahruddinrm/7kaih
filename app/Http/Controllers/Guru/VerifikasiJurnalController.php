<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\VerifikasiJurnal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class VerifikasiJurnalController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $guru = $user->guru;

        if (!$guru) {
            abort(403, 'Akun bukan akun guru.');
        }

        // Ambil seluruh kelas yang diampu guru
        $kelasIds = $guru->kelasWali()
            ->pluck('kelas.id');

        if ($kelasIds->isEmpty()) {
            abort(403, 'Anda belum memiliki kelas yang diampu.');
        }

        // Ambil data verifikasi beserta relasinya
        $semuaVerifikasi = VerifikasiJurnal::with([
            'jurnal',
            'jurnal.user',
            'jurnal.user.siswa',
            'jurnal.user.siswa.kelas',
            'verifikator'
        ])->latest()->get();

        // Batasi jurnal hanya milik siswa kelas yang diampu
        $data = $semuaVerifikasi->filter(function ($verifikasi) use ($kelasIds) {

            $jurnal = $verifikasi->jurnal;

            if (!$jurnal || !$jurnal->user) {
                return false;
            }

            $siswa = $jurnal->user->siswa;

            return $siswa && $kelasIds->contains($siswa->kelas_id);
        })->values();

        // Statistik seluruh jurnal, bukan hanya halaman aktif
        $total = $data->count();

        $menunggu = $data->where('status', 'pending')->count();

        $diterima = $data->where('status', 'diterima')->count();

        $ditolak = $data->where('status', 'ditolak')->count();

        // Data kelas guru
        $kelas = $guru->kelasWali()->get();

        // ===================================
        // PAGINATION
        // ===================================

        $perPage = 10;

        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $data
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();

        $data = new LengthAwarePaginator(
            $currentItems,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        return view('guru.verifikasijurnal', compact(
            'guru',
            'kelas',
            'data',
            'total',
            'menunggu',
            'diterima',
            'ditolak'
        ));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'catatan' => 'nullable|string|max:2000',
        ]);
        $guru = Auth::user()->guru;
        if (!$guru) {
            abort(403);
        }
        $kelasIds = $guru->kelasWali()->pluck('kelas.id');
        if ($kelasIds->isEmpty()) {
            abort(403);
        }
        DB::transaction(function () use ($request, $id, $guru, $kelasIds) {
            $verifikasi = VerifikasiJurnal::with('jurnal.user.siswa')
                ->lockForUpdate()
                ->findOrFail($id);
            $jurnal = $verifikasi->jurnal;
            if (!$jurnal || !$jurnal->user) {
                abort(404, 'Jurnal tidak ditemukan.');
            }
            $siswa = $jurnal->user->siswa;
            // PENGAMANAN: pastikan siswa berasal dari kelas guru
            if (!$siswa || !$kelasIds->contains($siswa->kelas_id)) {
                abort(403, 'Anda tidak berhak memverifikasi jurnal ini.');
            }
            // Hanya jurnal yang masih menunggu yang dapat diverifikasi
            if ($verifikasi->status !== 'pending') {
                abort(403, 'Jurnal ini sudah diverifikasi.');
            }
            $verifikasi->update([
                'status' => $request->status,
                'diverifikasi_oleh' => Auth::id(),
                'diverifikasi_pada' => now(),
                'catatan' => $request->status === 'ditolak'
                    ? $request->catatan
                    : null,
            ]);
        });
        return redirect()
            ->back()
            ->with('success', 'Jurnal berhasil diverifikasi.');
    }
}
