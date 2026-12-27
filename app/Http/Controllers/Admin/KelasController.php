<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['waliKelas.user'])
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $guruList = Guru::with('user')
            ->orderBy('id')
            ->get();

        return view('admin.kelas', compact('kelas', 'guruList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:100',
            ],

            'tingkat' => [
                'required',
                \Illuminate\Validation\Rule::in([7, 8, 9]),
            ],

            'wali_kelas_id' => [
                'nullable',
                'integer',
                'exists:guru,id',
            ],
        ]);

        Kelas::create($validated);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:100',
            ],

            'tingkat' => [
                'required',
                \Illuminate\Validation\Rule::in([7, 8, 9]),
            ],

            'wali_kelas_id' => [
                'nullable',
                'integer',
                'exists:guru,id',
            ],
        ]);

        $kelas->update($validated);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas dan wali kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $namaKelas = $kelas->nama_kelas;

        $kelas->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', "Kelas {$namaKelas} berhasil dihapus!");
    }
}
