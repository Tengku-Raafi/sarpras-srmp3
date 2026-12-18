<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    // Jeda minimal antar pengingat untuk satu peminjaman
    public const JEDA_PENGINGAT_JAM = 6;

    protected $fillable = ['user_id', 'sender_id', 'body', 'type', 'ref_id', 'read_at'];

    public function room()      { return $this->belongsTo(User::class, 'user_id'); }
    public function sender()    { return $this->belongsTo(User::class, 'sender_id'); }
    public function reactions() { return $this->hasMany(ChatReaction::class); }

    // Kapan guru boleh mengingatkan lagi (null = boleh sekarang). Kartu pengajuan otomatis ikut dihitung.
    // $type: 'peminjaman' atau 'laporan' (laporan kerusakan)
    public static function pengingatBoleh(int $refId, int $userId, string $type = 'peminjaman'): ?Carbon
    {
        $last = self::where('user_id', $userId)->where('sender_id', $userId)
            ->where('type', $type)->where('ref_id', $refId)
            ->latest('id')->first();

        $sampai = $last?->created_at->copy()->addHours(self::JEDA_PENGINGAT_JAM);

        return $sampai && $sampai->isFuture() ? $sampai : null;
    }
}
