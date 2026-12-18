<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Rules\NamaOrangRule;
use App\Support\NamaOrang;
use App\Support\UserRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        if ($request->filled('role'))   $query->where('role', $request->role);
        if ($request->filled('search')) {
            // Dikelompokkan agar filter role tidak ikut terabaikan oleh orWhere
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }
        // Permintaan reset password yang menunggu, per user (dipakai badge di tabel + popup)
        $resetRequests = \App\Models\PasswordResetRequest::where('status', 'menunggu')->oldest()->get()->keyBy('user_id');
        if ($request->boolean('reset')) {
            $query->whereIn('id', $resetRequests->keys());
        }
        // Yang meminta reset tampil paling atas
        $query->orderByRaw("(select count(*) from password_reset_requests r where r.user_id = users.id and r.status = 'menunggu') desc");
        $users = $query->latest()->paginate(5)->withQueryString();
        return view('users.index', compact('users', 'resetRequests'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        UserRules::prepare($request);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255', new NamaOrangRule],
            'email'    => 'required|email|unique:users,email',
            'password' => UserRules::password(),
            'role'     => 'required|in:petugas_sarpras,wakil_kepala,administrator,guru,wali,staff',
            'nip'           => UserRules::nip(),
            'no_hp'         => UserRules::noHp(),
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
        ], UserRules::messages() + [
            'email.unique' => 'Email sudah digunakan.',
        ]);

        $data['name']     = NamaOrang::normalize($data['name']);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);

        ActivityLog::catat('created', 'Pengguna', "Menambahkan akun '{$user->name}' ({$user->role})");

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
        UserRules::prepare($request);

        // Proteksi Role Sendiri
        $editingSelf = ($user->id === auth()->id());

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255', new NamaOrangRule],
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'role'  => $editingSelf
                        ? 'sometimes' // field role diabaikan saat edit diri sendiri
                        : 'required|in:petugas_sarpras,wakil_kepala,administrator,guru,wali,staff',
            'nip'           => UserRules::nip($id),
            'no_hp'         => UserRules::noHp($id),
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
        ], UserRules::messages());

        $data['name'] = NamaOrang::normalize($data['name']);

        // Paksa Role Tetap
        if ($editingSelf) {
            $data['role'] = $user->role;
        }

        if ($request->filled('password')) {
            $request->validate(['password' => UserRules::password()], UserRules::messages());
            $data['password'] = Hash::make($request->password);
        }

        $user->fill($data);
        if ($request->filled('password')) {
            $user->remember_token = \Illuminate\Support\Str::random(60);
        }
        $user->save();

        // Admin mengganti password akunnya sendiri: sesi ini tetap login, sesi lain keluar
        if ($editingSelf && $request->filled('password')) {
            auth()->logoutOtherDevices($request->password);
        }

        ActivityLog::catat('updated', 'Pengguna', "Mengubah data akun '{$user->name}'");

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $namaUser = $user->name;
        $user->delete();

        ActivityLog::catat('deleted', 'Pengguna', "Menghapus akun '{$namaUser}'");

        return redirect()->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}