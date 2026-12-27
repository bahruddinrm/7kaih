<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Http\Controllers\Controller;
use App\Exports\SiswaExport;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\OrangTua;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;
use App\Exports\SiswaTemplateExport;

class SiswaController extends Controller
{
    /**
     * Menampilkan data siswa
     */
    public function index()
    {
        $siswa = Siswa::with(['user', 'kelas'])
            ->get()
            ->sortBy('user.nama');

        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.siswa', compact('siswa', 'kelas'));
    }

    /**
     * Menampilkan detail siswa
     */
    public function show($id)
    {
        $siswa = User::where('role', 'siswa')
            ->findOrFail($id);

        return view('admin.siswa.show', compact('siswa'));
    }

    /**
     * Menyimpan siswa baru
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nisn' => ['required', 'string', 'max:20', 'unique:siswa,nisn'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => ['required', Rule::in([
                'Laki-laki',
                'Perempuan'
            ])],
            'agama' => ['required', Rule::in([
                'Islam',
                'Kristen',
                'Katolik',
                'Hindu',
                'Buddha',
                'Khonghucu'
            ])],
            'tanggal_lahir' => ['required', 'date'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {

            // 1. Buat akun siswa
            $userSiswa = User::create([
                'nama' => $validated['nama'],
                'username' => $validated['username'],
                'email' => $validated['email'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'role' => 'siswa',
                'password' => Hash::make($validated['password']),
            ]);

            // 2. Buat data siswa
            $siswa = Siswa::create([
                'user_id' => $userSiswa->id,
                'kelas_id' => $validated['kelas_id'],
                'nisn' => $validated['nisn'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'agama' => $validated['agama'],
            ]);

            // 3. Buat akun orang tua
            $userOrangTua = User::create([
                'nama' => 'Orang Tua ' . $validated['nama'],
                'username' => 'ortu' . $validated['nisn'],
                'email' => null,
                'no_hp' => null,
                'role' => 'orang_tua',
                'password' => Hash::make($validated['nisn']),
            ]);

            // 4. Hubungkan orang tua dengan siswa
            OrangTua::create([
                'user_id' => $userOrangTua->id,
                'siswa_id' => $siswa->id,
                'hubungan' => 'Wali',
            ]);
        });

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa dan akun orang tua berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        // Cari berdasarkan ID tabel siswa
        $siswa = Siswa::with('user')->findOrFail($id);

        $user = $siswa->user;

        if (!$user) {
            abort(404, 'Akun pengguna untuk siswa ini tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'nisn' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('siswa', 'nisn')->ignore($siswa->id),
            ],

            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],

            'kelas_id' => [
                'required',
                'integer',
                'exists:kelas,id',
            ],

            'tanggal_lahir' => [
                'nullable',
                'date',
            ],

            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],

            'agama' => [
                'required',
                Rule::in([
                    'Islam',
                    'Kristen',
                    'Katolik',
                    'Hindu',
                    'Buddha',
                    'Khonghucu',
                ]),
            ],

            'password' => [
                'nullable',
                'string',
                'min:6',
                'confirmed',
            ],
        ], [
            'nama.required' => 'Nama siswa wajib diisi.',
            'nisn.unique' => 'NISN sudah digunakan.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
            'agama.required' => 'Agama wajib dipilih.',
            'agama.in' => 'Agama tidak valid.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        DB::transaction(function () use ($validated, $siswa, $user) {

            // Update tabel users
            $user->nama = $validated['nama'];
            $user->username = $validated['username'];
            $user->email = $validated['email'] ?? null;
            $user->no_hp = $validated['no_hp'] ?? null;

            // Password hanya diubah jika diisi
            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            // Update tabel siswa
            $siswa->nisn = $validated['nisn'] ?? null;
            $siswa->kelas_id = $validated['kelas_id'];
            $siswa->tanggal_lahir = $validated['tanggal_lahir'] ?? null;
            $siswa->jenis_kelamin = $validated['jenis_kelamin'];
            $siswa->agama = $validated['agama'];

            $siswa->save();
        });

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);

        DB::transaction(function () use ($siswa) {
            $user = $siswa->user;

            // Hapus profil siswa terlebih dahulu
            $siswa->delete();

            // Hapus akun pengguna jika memang khusus untuk siswa ini
            if ($user && $user->role === 'siswa') {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }


    /**
     * Export data siswa ke Excel
     */
    public function export()
    {
        return Excel::download(
            new SiswaExport,
            'data-siswa.xlsx'
        );
    }

    /**
     * Download template Excel siswa
     */
    public function template()
    {
        return Excel::download(
            new SiswaTemplateExport,
            'template-data-siswa.xlsx'
        );
    }

    /**
     * Import data siswa dari Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls',
                'max:10240',
            ],
        ]);

        $import = new SiswaImport();

        try {

            Excel::import($import, $request->file('file'));

            $failures = $import->failures();

            if ($failures->isNotEmpty()) {

                $errors = [];

                foreach ($failures as $failure) {
                    $errors[] = 'Baris ' . $failure->row()
                        . ': ' . implode(', ', $failure->errors());
                }

                return redirect()->back()
                    ->with(
                        'warning',
                        $import->imported . ' siswa berhasil diimport. '
                            . $failures->count() . ' baris gagal diproses.'
                    )
                    ->with('import_errors', $errors);
            }

            if ($import->imported === 0) {
                return redirect()->back()
                    ->with('warning', 'Tidak ada data siswa yang diimport.');
            }

            return redirect()->back()->with(
                'success',
                $import->imported . ' data siswa berhasil diimport!'
            );
        } catch (\Throwable $e) {

            report($e);

            return redirect()->back()
                ->with('error', 'Import gagal. Periksa format dan isi file Excel Anda.');
        }
    }
}
