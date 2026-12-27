<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    /**
     * Menampilkan daftar guru
     */
    public function index()
    {
        $guru = Guru::with('user')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.guru', compact('guru'));
    }

    /**
     * Menampilkan form tambah guru
     */
    public function create()
    {
        return view('admin.guru.create');
    }

    /**
     * Menyimpan guru + membuat akun user otomatis
     */
    public function store(Request $request)
    {
        // ================================
        // VALIDASI
        // ================================
        $validated = $request->validate(
            [
                'nama' => 'required|string|max:255',
                // NIP berada di tabel guru
                'nip' => 'nullable|string|max:30|unique:guru,nip',
                // Email, username, dan no_hp berada di users
                'email' => 'nullable|email|max:255|unique:users,email',
                'no_hp' => 'nullable|string|max:20',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
                'agama' => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
                'username' => 'nullable|string|max:255|unique:users,username',
                // Jika diisi, minimal 6 karakter
                'password' => 'nullable|string|min:6',
            ],
            [
                'nama.required' => 'Nama guru wajib diisi.',
                'nip.unique' => 'NIP tersebut sudah digunakan.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email tersebut sudah digunakan.',
                'username.unique' => 'Username tersebut sudah digunakan.',
                'password.min' => 'Password minimal harus 6 karakter.',
            ]
        );
        // ================================
        // SIMPAN DATA
        // ================================
        DB::transaction(function () use ($validated) {
            /*
        |--------------------------------------------------------------------------
        | USERNAME
        |--------------------------------------------------------------------------
        */
            if (!empty($validated['username'])) {
                $username = $validated['username'];
            } else {
                $username = $this->generateUsername(
                    $validated['nama']
                );
            }
            /*
        |--------------------------------------------------------------------------
        | PASSWORD
        |--------------------------------------------------------------------------
        */
            if (!empty($validated['password'])) {
                // Password dari form
                $password = $validated['password'];
            } else {
                // Password otomatis
                $password = Str::random(8);
            }
            /*
        |--------------------------------------------------------------------------
        | BUAT USER
        |--------------------------------------------------------------------------
        |
        | Hanya masukkan kolom yang memang ada di tabel users.
        |
        */
            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'username' => $username,
                'password' => Hash::make($password),
                'role' => 'guru',
            ]);
            /*
        |--------------------------------------------------------------------------
        | BUAT DATA GURU
        |--------------------------------------------------------------------------
        |
        | NIP disimpan di tabel guru, bukan users.
        |
        */
            Guru::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'agama' => $validated['agama'] ?? null,
            ]);
        });
        /*
    |--------------------------------------------------------------------------
    | REDIRECT
    |--------------------------------------------------------------------------
    */
        return redirect()
            ->route('admin.guru.index')
            ->with(
                'success',
                'Guru berhasil ditambahkan dan akun login berhasil dibuat.'
            );
    }

    /**
     * Menampilkan detail guru
     */
    public function show(Guru $guru)
    {
        $guru->load('user');

        return view('admin.guru.show', compact('guru'));
    }

    /**
     * Menampilkan form edit guru
     */
    public function edit(Guru $guru)
    {
        $guru->load('user');

        return view('admin.guru.edit', compact('guru'));
    }

    /**
     * Memperbarui guru + akun user
     */
    public function update(Request $request, Guru $guru)
    {
        $user = $guru->user;

        $request->merge([
            'nama' => trim($request->nama),

            'email' => $request->filled('email')
                ? strtolower(trim($request->email))
                : null,

            'username' => $request->filled('username')
                ? trim($request->username)
                : null,

            'nip' => $request->filled('nip')
                ? trim($request->nip)
                : null,
        ]);

        $validated = $request->validate(
            [
                'nama' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'nip' => [
                    'nullable',
                    'string',
                    'max:30',
                    Rule::unique('guru', 'nip')
                        ->ignore($guru->id),
                ],

                'email' => [
                    'nullable',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')
                        ->ignore($user->id),
                ],

                'no_hp' => [
                    'nullable',
                    'string',
                    'max:20',
                ],

                'tanggal_lahir' => [
                    'nullable',
                    'date',
                ],

                'jenis_kelamin' => [
                    'nullable',
                    'in:Laki-laki,Perempuan',
                ],

                'agama' => [
                    'nullable',
                    'in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
                ],

                'username' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('users', 'username')
                        ->ignore($user->id),
                ],

                'password' => [
                    'nullable',
                    'string',
                    'min:6',
                ],
            ],
            [
                'nama.required' => 'Nama guru wajib diisi.',

                'nip.unique' => 'NIP tersebut sudah digunakan.',

                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email tersebut sudah digunakan.',

                'username.required' => 'Username wajib diisi.',
                'username.unique' => 'Username tersebut sudah digunakan.',

                'password.min' => 'Password minimal harus 6 karakter.',
            ]
        );

        DB::transaction(function () use ($validated, $guru, $user) {

            /*
        |--------------------------------------------------------------------------
        | Update users
        |--------------------------------------------------------------------------
        */

            $user->update([
                'nama' => $validated['nama'],
                'email' => $validated['email'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'username' => $validated['username'],
            ]);

            /*
        |--------------------------------------------------------------------------
        | Update password jika diisi
        |--------------------------------------------------------------------------
        */

            if (!empty($validated['password'])) {
                $user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            /*
        |--------------------------------------------------------------------------
        | Update guru
        |--------------------------------------------------------------------------
        */

            $guru->update([
                'nip' => $validated['nip'] ?? null,

                // Pertahankan tanggal lahir lama jika tidak dikirim dari form
                'tanggal_lahir' => $validated['tanggal_lahir']
                    ?? $guru->tanggal_lahir,

                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'agama' => $validated['agama'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.guru.index')
            ->with(
                'success',
                'Data guru berhasil diperbarui.'
            );
    }

    /**
     * Menghapus guru + akun user
     */
    public function destroy(Guru $guru)
    {
        DB::transaction(function () use ($guru) {

            $user = $guru->user;

            /*
            |--------------------------------------------------------------------------
            | HAPUS DATA GURU
            |--------------------------------------------------------------------------
            */

            $guru->delete();

            /*
            |--------------------------------------------------------------------------
            | HAPUS AKUN USER
            |--------------------------------------------------------------------------
            */

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Guru dan akun login berhasil dihapus.');
    }

    /**
     * Membuat username otomatis
     */
    private function generateUsername(string $nama): string
    {
        $username = Str::slug($nama, '.');

        $originalUsername = $username;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $originalUsername . $counter;
            $counter++;
        }

        return $username;
    }
}
