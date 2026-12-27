<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa\Berolahraga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class BerolahragaController extends Controller
{
    /**
     * Menampilkan halaman jurnal berolahraga.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $bulan = (int) ($request->bulan ?? date('m'));
        $tahun = (int) ($request->tahun ?? date('Y'));

        // Validasi filter bulan dan tahun
        $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        // Query dasar jurnal
        $query = Berolahraga::where('user_id', $user->id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        // Total seluruh jurnal
        $total = (clone $query)->count();

        // Jumlah hari berolahraga
        $jumlahBerolahraga = (clone $query)
            ->where('status', 1)
            ->count();

        // Jumlah hari dalam bulan
        $jumlahHari = cal_days_in_month(
            CAL_GREGORIAN,
            $bulan,
            $tahun
        );

        // Persentase aktivitas olahraga
        $persentase = $jumlahHari > 0
            ? round(($jumlahBerolahraga / $jumlahHari) * 100)
            : 0;

        // Mengambil data jurnal beserta verifikasi
        $data = (clone $query)
            ->with('verifikasi')
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.rekapberolahraga', compact(
            'data',
            'total',
            'jumlahBerolahraga',
            'persentase',
            'bulan',
            'tahun'
        ));
    }

    /**
     * Menyimpan jurnal berolahraga.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'jenis_olahraga' => ['required', 'string', 'max:255'],
            'durasi' => ['required', 'integer', 'min:1'],
            'intensitas' => ['required', 'in:Ringan,Sedang,Berat'],
            'catatan' => ['nullable', 'string'],
        ], [
            'tanggal.required' => 'Tanggal jurnal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal jurnal tidak boleh melebihi hari ini.',
            'jenis_olahraga.required' => 'Jenis olahraga wajib diisi.',
            'durasi.required' => 'Durasi olahraga wajib diisi.',
            'durasi.integer' => 'Durasi olahraga harus berupa angka.',
            'durasi.min' => 'Durasi olahraga minimal 1 menit.',
            'intensitas.required' => 'Intensitas olahraga wajib dipilih.',
            'intensitas.in' => 'Pilihan intensitas tidak valid.',
        ]);

        // Periksa apakah tanggal sudah pernah diisi oleh siswa
        $sudahDiisi = Berolahraga::where('user_id', Auth::id())
            ->whereDate('tanggal', $validated['tanggal'])
            ->exists();

        if ($sudahDiisi) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Tanggal sudah diisi.');
        }

        try {
            Berolahraga::create([
                'user_id' => Auth::id(),
                'tanggal' => $validated['tanggal'],
                'status' => true,
                'jenis_olahraga' => $validated['jenis_olahraga'],
                'durasi' => $validated['durasi'],
                'intensitas' => $validated['intensitas'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            return redirect()
                ->route('siswa.rekapberolahraga', [
                    'bulan' => date('n', strtotime($validated['tanggal'])),
                    'tahun' => date('Y', strtotime($validated['tanggal'])),
                ])
                ->with('success', 'Jurnal berolahraga berhasil disimpan.');
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Jurnal berolahraga gagal disimpan.');
        }
    }

    /**
     * Menghapus jurnal berolahraga.
     */
    public function destroy($id)
    {
        $data = Berolahraga::where('user_id', Auth::id())
            ->findOrFail($id);

        $bulan = (int) date('n', strtotime($data->tanggal));
        $tahun = (int) date('Y', strtotime($data->tanggal));

        $data->delete();

        return redirect()
            ->route('siswa.rekapberolahraga', [
                'bulan' => $bulan,
                'tahun' => $tahun,
            ])
            ->with('success', 'Jurnal berolahraga berhasil dihapus.');
    }
}
