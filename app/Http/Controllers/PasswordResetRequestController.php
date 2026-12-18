<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordResetRequestController extends Controller
{
    // Guest: ajukan permintaan reset. Jawaban selalu sama agar email terdaftar/tidak tidak bisa ditebak.
    public function store(Request $request)
    {
        $request->validate(['akun' => 'required|string|max:100'], [
            'akun.required' => 'Email atau NIP wajib diisi.',
        ]);

        // Boleh isi email ATAU NIP (NIP unik, jadi hasilnya pasti satu akun)
        $akun = Str::lower(trim((string) $request->input('akun')));
        $user = str_contains($akun, '@')
            ? User::where('email', $akun)->first()
            : User::where('nip', preg_replace('/\s+/', '', $akun))->first();

        if ($user && !PasswordResetRequest::where('user_id', $user->id)->where('status', 'menunggu')->exists()) {
            PasswordResetRequest::create(['user_id' => $user->id]);
        }

        return back()->with('reset_sent', true);
    }

    // Admin: buat password sementara, tampil sekali di halaman Kelola Pengguna
    public function proses($id)
    {
        $req  = PasswordResetRequest::with('user')->where('status', 'menunggu')->findOrFail($id);
        $user = $req->user;
        $pw   = $this->passwordSementara();

        $user->forceFill([
            'password'       => Hash::make($pw),
            'remember_token' => Str::random(60),
        ])->save();

        $req->update(['status' => 'selesai', 'handled_by' => auth()->id(), 'handled_at' => now()]);
        ActivityLog::catat('updated', 'Pengguna', "Mengatur ulang password akun '{$user->name}' (permintaan lupa password)");

        return redirect()->route('users.index')->with('temp_password', [
            'name' => $user->name, 'email' => $user->email, 'no_hp' => $user->no_hp, 'password' => $pw,
        ]);
    }

    public function abaikan($id)
    {
        $req = PasswordResetRequest::with('user')->where('status', 'menunggu')->findOrFail($id);
        $req->update(['status' => 'diabaikan', 'handled_by' => auth()->id(), 'handled_at' => now()]);

        return redirect()->route('users.index')->with('success', 'Permintaan dari ' . $req->user->name . ' diabaikan.');
    }

    // 10 karakter tanpa huruf/angka yang mirip (0/O, 1/l/I)
    private function passwordSementara(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $pw = '';
        for ($i = 0; $i < 10; $i++) {
            $pw .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $pw;
    }
}
