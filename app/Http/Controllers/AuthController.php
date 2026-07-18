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
            // Popup notifikasi hanya tampil sekali, tepat setelah login (flash hilang di request berikutnya).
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
            // NIP hanya dimiliki ASN/PNS, sedangkan staff non-PNS (mis. staff dapur)
            // biasanya tidak punya. Jadi minimal salah satu (NIP atau NIK) wajib diisi.
            'nip'      => 'nullable|required_without:nik|string|max:50|unique:users,nip',
            'nik'      => 'nullable|required_without:nip|string|max:20|unique:users,nik',
            'no_hp'          => 'nullable|string|max:20',
            'jenis_kelamin'  => 'nullable|in:laki-laki,perempuan',
        ], [
            'name.required'          => 'Nama lengkap wajib diisi.',
            'email.required'         => 'Email wajib diisi.',
            'email.ends_with'        => 'Email harus menggunakan domain @srmp3.sch.id',
            'email.unique'           => 'Email sudah terdaftar di sistem.',
            'password.required'      => 'Password wajib diisi.',
            'password.min'           => 'Password minimal 8 karakter.',
            'password.confirmed'     => 'Konfirmasi password tidak cocok.',
            'nip.required_without'   => 'Isi salah satu: NIP atau NIK.',
            'nip.unique'             => 'NIP sudah terdaftar di sistem.',
            'nik.required_without'   => 'Isi salah satu: NIP atau NIK.',
            'nik.unique'             => 'NIK sudah terdaftar di sistem.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'guru',
            'nip'           => $request->nip,
            'nik'           => $request->nik,
            'no_hp'         => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        Auth::login($user);

        $sapaan = $user->jenis_kelamin === 'perempuan' ? 'Ibu' : 'Bapak';
        return redirect()->route('dashboard')
            ->with('success', 'Selamat datang, ' . $sapaan . ' ' . $user->name . '! Akun Anda berhasil dibuat.');
    }

    // ── RESET PASSWORD ────────────────────────────────────────
    // Verifikasi 2 faktor tanpa SMTP: email + (NIP atau NIK) harus cocok ke user yang sama.
    // Salah satu dari NIP/NIK wajib & unik saat registrasi, jadi hanya pemilik akun
    // (atau admin) yang tahu kombinasi email + identitasnya.

    // Step 1 — Verifikasi email + NIP/NIK
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email'          => 'required|email|ends_with:@srmp3.sch.id',
            'identitas'      => 'required|string|max:50',
        ], [
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.ends_with'    => 'Email harus menggunakan domain @srmp3.sch.id',
            'identitas.required' => 'NIP atau NIK wajib diisi untuk verifikasi.',
        ]);

        // Cari user yang email-nya cocok DAN (nip ATAU nik)-nya cocok sekaligus.
        $user = User::where('email', $request->email)
            ->where(function ($q) use ($request) {
                $q->where('nip', $request->identitas)
                  ->orWhere('nik', $request->identitas);
            })
            ->first();

        // Pesan error sengaja disamakan (tidak bilang "email salah" atau "identitas salah")
        // supaya penyerang tidak bisa menebak email mana yang terdaftar.
        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'Email dan NIP/NIK tidak cocok dengan data manapun. Hubungi petugas sarpras jika lupa.');
        }

        return back()
            ->with('email_verified', true)
            ->with('verified_email', $user->email)
            ->with('verified_identitas', $request->identitas);
    }

    // Step 2 — Reset password (hanya jika sudah lolos verifikasi step 1)
    public function resetDirect(Request $request)
    {
        $request->validate([
            'email'      => 'required|email|ends_with:@srmp3.sch.id',
            'identitas'  => 'required|string|max:50',
            'password'   => 'required|min:8|confirmed',
        ], [
            'email.ends_with'     => 'Email harus menggunakan domain @srmp3.sch.id',
            'identitas.required'  => 'Verifikasi NIP/NIK gagal. Ulangi proses dari awal.',
            'password.min'        => 'Password minimal 8 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
        ]);

        // Verifikasi ulang email + NIP/NIK di server (jangan percaya hidden field saja).
        $user = User::where('email', $request->email)
            ->where(function ($q) use ($request) {
                $q->where('nip', $request->identitas)
                  ->orWhere('nik', $request->identitas);
            })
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