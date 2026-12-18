<?php

namespace App\Http\Controllers;

use App\Rules\NamaOrangRule;
use App\Support\NamaOrang;
use App\Support\UserRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Edit Profil Sendiri
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        UserRules::prepare($request);

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255', new NamaOrangRule],
            'email'         => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'nip'           => UserRules::nip($user->id),
            'no_hp'         => UserRules::noHp($user->id),
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
        ], UserRules::messages() + ['email.unique' => 'Email sudah digunakan.']);

        $data['name'] = NamaOrang::normalize($data['name']);

        // Ganti password sendiri wajib menyebut password sementara/lama (cegah pembajakan sesi yang tertinggal terbuka)
        if ($request->filled('password')) {
            $request->validate([
                'current_password' => 'required|current_password',
                'password'         => UserRules::password(),
            ], UserRules::messages() + [
                'current_password.required'         => 'Isi password sementara (atau password lama) dulu.',
                'current_password.current_password' => 'Password sementara/lama salah.',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        if ($request->filled('password')) {
            // Sesi di perangkat lain ikut keluar
            auth()->logoutOtherDevices($request->password);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // Upload / ganti foto profil (dikecilkan & dipotong persegi di browser sebelum dikirim)
    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'foto.required' => 'Pilih foto dulu.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Foto harus JPG, PNG, atau WEBP.',
            'foto.max'      => 'Ukuran foto maksimal 3 MB.',
        ]);

        $user = auth()->user();
        $path = $request->file('foto')->store('avatars', 'public');

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }
        $user->update(['foto' => $path]);

        return redirect()->route('profile.edit')->with('success', 'Foto profil diperbarui.');
    }

    public function destroyFoto()
    {
        $user = auth()->user();
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
            $user->update(['foto' => null]);
        }

        return redirect()->route('profile.edit')->with('success', 'Foto profil dihapus.');
    }
}
