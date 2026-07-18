<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        if ($request->filled('role'))   $query->where('role', $request->role);
        if ($request->filled('search')) $query->where('name', 'like', '%'.$request->search.'%')
                                               ->orWhere('email', 'like', '%'.$request->search.'%');
        $users = $query->latest()->paginate(15)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:petugas_sarpras,wakil_kepala,administrator,guru,wali,staff',
            'nip'           => 'nullable|required_without:nik|string|max:50|unique:users,nip',
            'nik'           => 'nullable|required_without:nip|string|max:20|unique:users,nik',
            'no_hp'         => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
        ], [
            'email.unique'          => 'Email sudah digunakan.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'password.min'          => 'Password minimal 6 karakter.',
            'nip.required_without'  => 'Isi salah satu: NIP atau NIK.',
            'nip.unique'            => 'NIP sudah digunakan.',
            'nik.required_without'  => 'Isi salah satu: NIP atau NIK.',
            'nik.unique'            => 'NIK sudah digunakan.',
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Proteksi: petugas tidak bisa mengubah role dirinya sendiri.
        // Kalau dibiarkan dan salah pilih role, akses admin langsung hilang
        // dan tidak ada cara kembali tanpa akses database langsung.
        $editingSelf = ($user->id === auth()->id());

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'role'  => $editingSelf
                        ? 'sometimes' // field role diabaikan saat edit diri sendiri
                        : 'required|in:petugas_sarpras,wakil_kepala,administrator,guru,wali,staff',
            'nip'           => ['nullable', 'required_without:nik', 'string', 'max:50', Rule::unique('users', 'nip')->ignore($id)],
            'nik'           => ['nullable', 'required_without:nip', 'string', 'max:20', Rule::unique('users', 'nik')->ignore($id)],
            'no_hp'         => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
        ], [
            'nip.required_without' => 'Isi salah satu: NIP atau NIK.',
            'nip.unique'           => 'NIP sudah digunakan.',
            'nik.required_without' => 'Isi salah satu: NIP atau NIK.',
            'nik.unique'           => 'NIK sudah digunakan.',
        ]);

        // Paksa role tetap sama — tidak bisa diubah meski request dimanipulasi
        if ($editingSelf) {
            $data['role'] = $user->role;
        }

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed',
            ], ['password.confirmed' => 'Konfirmasi password tidak cocok.']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}