<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Orangtua;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrangtuaController extends Controller
{
    public function index()
    {
        $orangtua = Orangtua::with([
            'user',
            'siswa.user',
            'siswa.kelas',
        ])->get();

        $siswaList = Siswa::with(['user', 'kelas'])
            ->orderBy('id')
            ->get();

        return view('admin.orangtua', compact(
            'orangtua',
            'siswaList'
        ));
    }

    public function update(Request $request, $id)
    {
        $orangtua = Orangtua::with('user')->findOrFail($id);

        if (!$orangtua->user) {
            return redirect()
                ->route('admin.orangtua.index')
                ->with('error', 'Akun orang tua tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')
                    ->ignore($orangtua->user_id),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($orangtua->user_id),
            ],

            'no_hp' => ['nullable', 'string', 'max:20'],

            'siswa_id' => [
                'required',
                'integer',
                'exists:siswa,id',
            ],

            'hubungan' => [
                'required',
                Rule::in(['Ayah', 'Ibu', 'Wali']),
            ],
        ]);

        DB::transaction(function () use ($orangtua, $validated) {
            $orangtua->user->update([
                'nama' => $validated['nama'],
                'username' => $validated['username'],
                'email' => $validated['email'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
            ]);

            $orangtua->update([
                'siswa_id' => $validated['siswa_id'],
                'hubungan' => $validated['hubungan'],
            ]);
        });

        return redirect()
            ->route('admin.orangtua.index')
            ->with('success', 'Data orang tua berhasil diperbarui.');
    }
}
