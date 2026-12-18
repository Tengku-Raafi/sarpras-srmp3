<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\NamaOrangRule;
use App\Support\NamaOrang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Support\UserRules;

class AuthController extends Controller
{
    // Login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Batasi tebak password: 5x gagal per (email + IP) -> tunggu 15 menit
        $key = 'login:' . $request->email . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $menit = (int) ceil(RateLimiter::availableIn($key) / 60);
            return back()->withErrors(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$menit} menit."])
                ->onlyInput('email');
        }

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::clear($key);
            $request->session()->regenerate();
            // Popup Sekali
            return redirect()->intended('/dashboard')->with('just_logged_in', true);
        }

        RateLimiter::hit($key, 900);
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Register Guru
    public function showRegisterGuru()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register-guru');
    }

    public function registerGuru(Request $request)
    {
        UserRules::prepare($request);

        $request->validate([
            'name'          => ['required', 'string', 'max:255', new NamaOrangRule],
            'email'         => 'required|email|ends_with:' . UserRules::EMAIL_DOMAIN . '|unique:users,email',
            'password'      => UserRules::password(),
            'nip'           => UserRules::nip(),
            'no_hp'         => UserRules::noHp(),
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
        ], UserRules::messages() + [
            'name.required'          => 'Nama lengkap wajib diisi.',
            'email.required'         => 'Email wajib diisi.',
            'email.ends_with'        => 'Email harus menggunakan domain ' . UserRules::EMAIL_DOMAIN,
            'email.unique'           => 'Email sudah terdaftar di sistem.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
        ]);

        // role SELALU guru dari sini; tidak pernah dibaca dari input
        $user = User::create([
            'name'          => NamaOrang::normalize($request->name),
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => 'guru',
            'nip'           => $request->nip,
            'no_hp'         => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $sapaan = $user->jenis_kelamin === 'perempuan' ? 'Ibu' : 'Bapak';
        return redirect()->route('dashboard')
            ->with('success', 'Selamat datang, ' . $sapaan . ' ' . $user->name . '! Akun Anda berhasil dibuat.');
    }
}
