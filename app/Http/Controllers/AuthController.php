<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('id_petugas')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => trim((string) $request->input('username')),
        ]);

        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $petugas = Petugas::where('username', $credentials['username'])->first();
        $storedPassword = (string) ($petugas?->getAttribute('password') ?? '');
        $isHashedPassword = password_get_info($storedPassword)['algoName'] !== 'unknown';
        $passwordMatches = $petugas !== null && (
            $isHashedPassword
                ? password_verify($credentials['password'], $storedPassword)
                : $storedPassword !== '' && hash_equals($storedPassword, $credentials['password'])
        );

        if (!$passwordMatches) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        if (!$isHashedPassword) {
            $petugas->update(['password' => Hash::make($credentials['password'])]);
        }

        $request->session()->regenerate();
        $request->session()->put('id_petugas', (int) $petugas->getAttribute('id_petugas'));
        $request->session()->put([
            'nama_petugas' => $petugas->getAttribute('nama_petugas') ?: 'Petugas',
            'username' => $petugas->getAttribute('username'),
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda berhasil keluar. Sampai jumpa!');
    }
}
