<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'nip', 'nik', 'no_hp', 'jenis_kelamin',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // Role: petugas_sarpras, wakil_kepala, administrator, guru, wali, staff
    public const ADMIN_ROLES = ['petugas_sarpras', 'wakil_kepala', 'administrator'];
    public const PEMOHON_ROLES = ['guru', 'wali', 'staff'];

    // Cek Admin
    public function isAdmin(): bool
    {
        return in_array($this->role, self::ADMIN_ROLES, true);
    }

    // Cek Pemohon
    public function isPemohon(): bool
    {
        return in_array($this->role, self::PEMOHON_ROLES, true);
    }

    // Label Jabatan
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'petugas_sarpras' => 'Petugas Sarpras',
            'wakil_kepala'    => 'Wakil Kepala Sekolah',
            'administrator'   => 'Administrator',
            'guru'            => 'Guru',
            'wali'            => 'Wali Kelas',
            'staff'           => 'Staff',
            default           => ucfirst($this->role ?? '-'),
        };
    }

    public static function firstPetugasSarpras(): ?self
    {
        return self::where('role', 'petugas_sarpras')
            ->oldest('id')
            ->first()
            ?? self::whereIn('role', self::ADMIN_ROLES)->oldest('id')->first();
    }
}