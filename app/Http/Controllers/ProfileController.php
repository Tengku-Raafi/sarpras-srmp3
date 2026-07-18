<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Halaman edit profil milik sendiri — bisa diakses semua role,
    // beda dengan UserController@edit yang khusus admin untuk kelola user lain.
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'nip'           => ['nullable', 'required_without:nik', 'string', 'max:50', Rule::unique('users', 'nip')->ignore($user->id)],
            'nik'           => ['nullable', 'required_without:nip', 'string', 'max:20', Rule::unique('users', 'nik')->ignore($user->id)],
            'no_hp'         => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
        ], [
            'email.unique'          => 'Email sudah digunakan.',
            'nip.required_without'  => 'Isi salah satu: NIP atau NIK.',
            'nip.unique'            => 'NIP sudah digunakan.',
            'nik.required_without'  => 'Isi salah satu: NIP atau NIK.',
            'nik.unique'            => 'NIK sudah digunakan.',
        ]);

        // Role sengaja tidak termasuk field yang divalidasi/diupdate di sini —
        // profil sendiri tidak boleh mengubah role (proteksi sama seperti di UserController).

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed',
            ], ['password.confirmed' => 'Konfirmasi password tidak cocok.']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}