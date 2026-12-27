<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function index()
    {
        // Jika sudah login, langsung arahkan ke dashboard sesuai role
        if (Auth::check()) {
            return match (Auth::user()->role) {
                'admin'     => redirect()->route('admin.dashboard'),
                'guru'      => redirect()->route('guru.dashboard'),
                'siswa'     => redirect()->route('siswa.dashboard'),
                'orang_tua' => redirect()->route('orangtua.dashboard'),
                default      => redirect()->route('login'),
            };
        }
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role' => 'required|in:admin,guru,siswa,orang_tua',
        ]);


        if (Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'role' => $credentials['role'],
        ])) {

            $request->session()->regenerate();

            return match (Auth::user()->role) {

                'admin' => redirect()->route('admin.dashboard'),

                'guru' => redirect()->route('guru.dashboard'),

                'siswa' => redirect()->route('siswa.dashboard'),

                'orang_tua' => redirect()->route('orangtua.dashboard'),

                default => redirect('/'),
            };
        }


        return back()
            ->withErrors([
                'username' => 'Username, password, atau role tidak sesuai.',
            ])
            ->withInput($request->except('password'));
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Jika role tidak dikenali
     */
    private function logoutInvalidUser(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'login' => 'Role tidak dikenali.'
            ]);
    }
}
