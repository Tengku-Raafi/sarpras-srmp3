<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Aturan validasi akun yang dipakai bersama (registrasi, admin, profil, reset password). */
class UserRules
{
    public const EMAIL_DOMAIN = '@srmp3.sch.id';

    /** Rapikan input sebelum divalidasi: email huruf kecil, no. HP jadi format 628xx, NIP tanpa spasi. */
    public static function prepare(Request $request): void
    {
        $merge = [];
        if ($request->has('email')) {
            $merge['email'] = Str::lower(trim((string) $request->input('email')));
        }
        if ($request->has('no_hp')) {
            $raw = trim((string) $request->input('no_hp'));
            $merge['no_hp'] = Phone::normalize($raw) ?? $raw;
        }
        if ($request->has('nip')) {
            $merge['nip'] = preg_replace('/\s+/', '', (string) $request->input('nip'));
        }
        $request->merge($merge);
    }

    public static function password(bool $required = true): array
    {
        return [$required ? 'required' : 'nullable', 'confirmed', Password::min(8)->letters()->numbers()];
    }

    public static function nip($ignoreId = null): array
    {
        return ['required', 'regex:/^[0-9]{8,20}$/', Rule::unique('users', 'nip')->ignore($ignoreId)];
    }

    public static function noHp($ignoreId = null): array
    {
        return ['required', 'regex:/^628[0-9]{8,11}$/', Rule::unique('users', 'no_hp')->ignore($ignoreId)];
    }

    public static function messages(): array
    {
        return [
            'nip.required'      => 'NIP wajib diisi.',
            'nip.regex'         => 'NIP/NUPTK harus angka, 8–20 digit.',
            'nip.unique'        => 'NIP sudah terdaftar di sistem.',
            'no_hp.required'    => 'Nomor HP wajib diisi.',
            'no_hp.regex'       => 'Nomor HP tidak valid.',
            'no_hp.unique'      => 'Nomor HP sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.letters'  => 'Password harus mengandung huruf.',
            'password.numbers'  => 'Password harus mengandung angka.',
        ];
    }
}
