<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatReaction extends Model
{
    // 10 emoji: setuju, tidak setuju, suka, lucu, kaget, sedih, terima kasih, tepuk tangan, rayakan, selesai
    public const EMOJIS = ['👍', '👎', '❤️', '😂', '😮', '😢', '🙏', '👏', '🎉', '✅'];

    protected $fillable = ['chat_message_id', 'user_id', 'emoji', 'read_at'];

    public function message() { return $this->belongsTo(ChatMessage::class, 'chat_message_id'); }
    public function user()    { return $this->belongsTo(User::class); }
}
