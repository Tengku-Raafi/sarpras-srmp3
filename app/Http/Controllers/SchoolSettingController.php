<?php

namespace App\Http\Controllers;

use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SchoolSettingController extends Controller
{
    public function edit()
    {
        $setting = SchoolSetting::get();
        return view('school-setting.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = SchoolSetting::get();

        $data = $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'singkatan'    => 'nullable|string|max:100',
            'deskripsi'    => 'nullable|string',
            'alamat'       => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:100',
            'telepon'      => 'nullable|string|max:30',
            'nama_kepsek'  => 'nullable|string|max:150',
            'nip_kepsek'   => 'nullable|string|max:30|regex:/^[0-9 ]+$/',
            'logo'         => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'nip_kepsek.regex' => 'NIP kepala sekolah hanya boleh berisi angka.',
        ]);

        if ($request->hasFile('logo')) {
            if ($setting->logo && !str_starts_with($setting->logo, 'img/')) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('school', 'public');
        } else {
            unset($data['logo']);
        }

        $setting->update($data);

        return redirect()->back()->with('success', 'Pengaturan sekolah berhasil diperbarui.');
    }
}