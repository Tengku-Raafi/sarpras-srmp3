<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── LOGIN ─────────────────────────────────────────────────
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ── REGISTER GURU (via QR) ────────────────────────────────
    public function showRegisterGuru()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register-guru');
    }

    public function registerGuru(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|ends_with:@srmp3.sch.id|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'nip'      => 'nullable|string|max:50',
            'no_hp'    => 'nullable|string|max:20',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.ends_with'    => 'Email harus menggunakan domain @srmp3.sch.id',
            'email.unique'       => 'Email sudah terdaftar di sistem.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'guru',
            'nip'      => $request->nip,
            'no_hp'    => $request->no_hp,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Selamat datang, ' . $user->name . '! Akun Anda berhasil dibuat.');
    }

    // ── RESET PASSWORD ────────────────────────────────────────

    // Step 1 — Verifikasi email
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|ends_with:@srmp3.sch.id',
        ], [
            'email.required'  => 'Email wajib diisi.',
            'email.email'     => 'Format email tidak valid.',
            'email.ends_with' => 'Email harus menggunakan domain @srmp3.sch.id',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan di sistem.');
        }

        return back()
            ->with('email_verified', true)
            ->with('verified_email', $request->email);
    }

    // Step 2 — Reset password langsung
    public function resetDirect(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|ends_with:@srmp3.sch.id|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.ends_with'    => 'Email harus menggunakan domain @srmp3.sch.id',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}