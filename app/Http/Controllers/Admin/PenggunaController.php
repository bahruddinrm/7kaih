<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    // public function index()
    // {
    //     $guru = User::where('role', 'guru')->get();
    //     $siswa = User::where('role', 'siswa')->get();
    //     $orangTua = User::where('role', 'orang_tua')->get();
    //     // Ambil semua data kelas
    //     $kelas = Kelas::orderBy('tingkat')
    //         ->orderBy('nama_kelas')
    //         ->get();
    //     return view('admin.pengguna', compact(
    //         'guru',
    //         'siswa',
    //         'orangTua',
    //         'kelas'
    //     ));
    // }


    // public function index()
    // {
    //     $guru = User::where('role', 'guru')->get();

    //     dd([
    //         'jumlah_guru' => $guru->count(),
    //         'data_guru' => $guru->toArray(),
    //     ]);
    // }

    public function index()
    {
        $guru = Guru::with('user')->get();

        // $siswa = User::with(['siswa', 'kelas'])
        //     ->where('role', 'siswa')
        //     ->orderBy('nama', 'asc')
        //     ->get();

        $siswa = User::with(['siswa.kelas'])
            ->where('role', 'siswa')
            ->orderBy('nama', 'asc')
            ->get();

        $orangTua = User::with([
            'orangTua.siswa.user'
        ])
            ->where('role', 'orang_tua')
            ->orderBy('nama', 'asc')
            ->get();

        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.pengguna', compact(
            'guru',
            'siswa',
            'orangTua',
            'kelas'
        ));
    }
    /**
     * Simpan pengguna baru
     */
    public function store(Request $request)
    {
        // ==============================
        // VALIDASI DASAR
        // ==============================
        $request->validate([
            'role' => 'required|in:guru,siswa',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],
            'agama' => [
                'required',
                'in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            ],
        ]);
        // ==============================
        // JIKA GURU
        // ==============================
        if ($request->role === 'guru') {
            $request->validate([
                'nip' => [
                    'required',
                    'string',
                    'max:50',
                    'unique:users,nip',
                ],
                'username' => [
                    'required',
                    'string',
                    'max:100',
                    'unique:users,username',
                ],
                'email' => [
                    'nullable',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
                'no_hp' => [
                    'nullable',
                    'string',
                    'max:20',
                ],
                'password' => [
                    'required',
                    'string',
                    'min:6',
                    'confirmed',
                ],
            ]);
            User::create([
                'nama' => $request->nama,
                'nip' => $request->nip,
                'email' => $request->email,
                'no_hp' => $request->no_hp,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'guru',
            ]);
            return redirect()
                ->route('admin.pengguna')
                ->with('success', 'Data guru berhasil ditambahkan.');
        }
        // ==============================
        // JIKA SISWA
        // ==============================
        if ($request->role === 'siswa') {
            $request->validate([
                'nisn' => [
                    'required',
                    'string',
                    'max:50',
                    'unique:users,nisn',
                ],
                'tanggal_lahir' => [
                    'required',
                    'date',
                ],
                'kelas_id' => [
                    'required',
                    'exists:kelas,id',
                ],
            ]);
            // ==================================
            // PASSWORD = TANGGAL LAHIR
            // ==================================
            $tanggalLahir = \Carbon\Carbon::parse(
                $request->tanggal_lahir
            );
            // 20 Agustus 2014
            // menjadi 20082014
            $password = $tanggalLahir->format('dmY');
            // ==================================
            // USERNAME = NISN
            // ==================================
            $username = $request->nisn;
            // ==================================
            // CEK USERNAME SISWA
            // ==================================
            if (
                User::where('username', $username)
                ->where('role', 'siswa')
                ->exists()
            ) {
                return back()
                    ->withErrors([
                        'nisn' => 'NISN tersebut sudah memiliki akun siswa.'
                    ])
                    ->withInput();
            }
            // ==================================
            // BUAT AKUN SISWA
            // ==================================
            $siswa = User::create([
                'nama' => $request->nama,
                'nisn' => $request->nisn,
                'tanggal_lahir' => $request->tanggal_lahir,
                'kelas_id' => $request->kelas_id,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'username' => $username,
                'password' => Hash::make($password),
                'role' => 'siswa',
            ]);
            // ==================================
            // BUAT AKUN ORANG TUA
            // ==================================
            User::create([
                'nama' => 'Orang Tua ' . $request->nama,
                'tanggal_lahir' => $request->tanggal_lahir,
                // Sama dengan username siswa
                'username' => $username,
                // Sama dengan password siswa
                'password' => Hash::make($password),
                'role' => 'orang_tua',
            ]);
            return redirect()
                ->route('admin.pengguna')
                ->with(
                    'success',
                    'Data siswa dan akun orang tua berhasil dibuat.'
                );
        }
    }
    /**
     * Form edit guru
     */
    public function editGuru($id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);
        return view('admin.pengguna.edit-guru', compact('guru'));
    }
    /**
     * Update guru
     */
    public function updateGuru(Request $request, $id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'nip')->ignore($guru->id),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($guru->id),
            ],
            'no_hp' => 'nullable|string|max:20',
            'jenis_kelamin' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],
            'agama' => [
                'required',
                'in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            ],
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users', 'username')->ignore($guru->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:6',
                'confirmed',
            ],
        ]);
        // Update data guru
        $guru->nama = $request->nama;
        $guru->nip = $request->nip;
        $guru->email = $request->email;
        $guru->tanggal_lahir = $request->tanggal_lahir;
        $guru->no_hp = $request->no_hp;
        $guru->jenis_kelamin = $request->jenis_kelamin;
        $guru->agama = $request->agama;
        $guru->username = $request->username;
        // Password hanya diubah jika diisi
        if ($request->filled('password')) {
            $guru->password = Hash::make($request->password);
        }
        // Pastikan role tetap guru
        $guru->role = 'guru';
        $guru->save();
        return redirect()
            ->route('admin.pengguna')
            ->with('success', 'Data guru berhasil diperbarui.');
    }
    /**
     * Hapus guru
     */
    public function destroyGuru($id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);
        $guru->delete();
        return redirect()
            ->route('admin.pengguna')
            ->with('success', 'Data guru berhasil dihapus.');
    }
    public function updateSiswa(Request $request, $id)
    {
        $siswa = User::where('role', 'siswa')
            ->findOrFail($id);
        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
            ],
            'nisn' => [
                'required',
                'string',
                'max:20',
                'unique:users,nisn,' . $siswa->id,
            ],
            'tanggal_lahir' => [
                'required',
                'date',
            ],
            'kelas_id' => [
                'required',
                'exists:kelas,id',
            ],
            'jenis_kelamin' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],
            'agama' => [
                'required',
                'in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            ],
        ]);
        // ==========================================
        // PASSWORD BARU DARI TANGGAL LAHIR
        // ==========================================
        $tanggalLahir = \Carbon\Carbon::parse(
            $request->tanggal_lahir
        );
        $password = $tanggalLahir->format('dmY');
        // ==========================================
        // UPDATE SISWA
        // ==========================================
        $siswa->update([
            'nama' => $request->nama,
            'nisn' => $request->nisn,
            'tanggal_lahir' => $request->tanggal_lahir,
            'kelas_id' => $request->kelas_id,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            // Username tetap mengikuti NISN
            'username' => $request->nisn,
            // Password tetap mengikuti tanggal lahir
            'password' => \Illuminate\Support\Facades\Hash::make($password),
        ]);
        // ==========================================
        // UPDATE AKUN ORANG TUA
        // ==========================================
        $orangTua = User::where('role', 'orang_tua')
            ->where('siswa_id', $siswa->id)
            ->first();
        if ($orangTua) {
            $orangTua->update([
                'username' => $request->nisn,
                'password' => \Illuminate\Support\Facades\Hash::make(
                    $password
                ),
            ]);
        }
        return redirect()
            ->route('admin.pengguna')
            ->with(
                'success',
                'Data siswa dan akun orang tua berhasil diperbarui.'
            );
    }
    public function destroySiswa($id)
    {
        // Cari siswa berdasarkan ID
        $siswa = User::where('role', 'siswa')
            ->findOrFail($id);
        // Simpan NISN siswa
        $nisn = $siswa->nisn;
        // Hapus akun orang tua
        User::where('username', $nisn)
            ->where('role', 'orang_tua')
            ->delete();
        // Hapus siswa
        $siswa->delete();
        return redirect()
            ->route('admin.pengguna')
            ->with(
                'success',
                'Data siswa dan akun orang tua berhasil dihapus.'
            );
    }
}
