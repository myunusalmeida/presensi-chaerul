<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SiswaLoginController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.dashboard');
        }

        return view('auth.siswa-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['nis' => 'required|string']);

        $siswa = Siswa::where('nis', $request->nis)->first();

        if (!$siswa) {
            return back()
                ->withErrors(['nis' => 'NIS tidak ditemukan. Periksa kembali NIS Anda.'])
                ->withInput();
        }

        Auth::guard('siswa')->login($siswa, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('siswa.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('siswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('siswa.login');
    }
}
