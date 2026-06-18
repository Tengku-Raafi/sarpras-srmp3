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
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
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
            // Tandai bahwa popup notifikasi boleh tampil — hanya sekali, tepat setelah login.
            // Flash session otomatis hilang di request berikutnya, jadi reload tidak memunculkannya lagi.
            return redirect()->intended('/dashboard')->with('just_logged_in', true);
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
            'password' => 'required|min:8|confirmed',
            'nip'      => 'required|string|max:50|unique:users,nip',
            'no_hp'          => 'nullable|string|max:20',
            'jenis_kelamin'  => 'nullable|in:laki-laki,perempuan',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.ends_with'    => 'Email harus menggunakan domain @srmp3.sch.id',
            'email.unique'       => 'Email sudah terdaftar di sistem.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nip.required'       => 'NIP wajib diisi.',
            'nip.unique'         => 'NIP sudah terdaftar di sistem.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'guru',
            'nip'           => $request->nip,
            'no_hp'         => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        Auth::login($user);

        $sapaan = $user->jenis_kelamin === 'perempuan' ? 'Ibu' : 'Bapak';
        return redirect()->route('dashboard')
            ->with('success', 'Selamat datang, ' . $sapaan . ' ' . $user->name . '! Akun Anda berhasil dibuat.');
    }

    // ── RESET PASSWORD ────────────────────────────────────────
    // Verifikasi 2 faktor tanpa SMTP: email + NIP harus cocok ke user yang sama.
    // NIP wajib & unik saat registrasi, jadi hanya pemilik akun (atau admin) yang tahu.

    // Step 1 — Verifikasi email + NIP
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|ends_with:@srmp3.sch.id',
            'nip'   => 'required|string|max:50',
        ], [
            'email.required'  => 'Email wajib diisi.',
            'email.email'     => 'Format email tidak valid.',
            'email.ends_with' => 'Email harus menggunakan domain @srmp3.sch.id',
            'nip.required'    => 'NIP wajib diisi untuk verifikasi.',
        ]);

        // Cari user yang email DAN nip-nya cocok sekaligus.
        $user = User::where('email', $request->email)
            ->where('nip', $request->nip)
            ->first();

        // Pesan error sengaja disamakan (tidak bilang "email salah" atau "nip salah")
        // supaya penyerang tidak bisa menebak email mana yang terdaftar.
        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'Email dan NIP tidak cocok dengan data manapun. Hubungi petugas sarpras jika lupa NIP.');
        }

        return back()
            ->with('email_verified', true)
            ->with('verified_email', $user->email)
            ->with('verified_nip', $user->nip);
    }

    // Step 2 — Reset password (hanya jika sudah lolos verifikasi step 1)
    public function resetDirect(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|ends_with:@srmp3.sch.id',
            'nip'      => 'required|string|max:50',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.ends_with'    => 'Email harus menggunakan domain @srmp3.sch.id',
            'nip.required'       => 'Verifikasi NIP gagal. Ulangi proses dari awal.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Verifikasi ulang email + NIP di server (jangan percaya hidden field saja).
        $user = User::where('email', $request->email)
            ->where('nip', $request->nip)
            ->first();

        if (!$user) {
            return redirect()->route('password.request')
                ->with('error', 'Verifikasi gagal. Silakan ulangi proses reset dari awal.');
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}