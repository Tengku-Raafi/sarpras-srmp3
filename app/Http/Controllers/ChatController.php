<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatReaction;
use App\Models\LaporanKerusakan;
use App\Models\PeminjamanBarang;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // open=1: popup terbuka (pesan ditandai dibaca). user: room yang dibuka admin.
    public function index(Request $request)
    {
        $me    = $request->user();
        $admin = $me->isAdmin();
        $room  = $admin ? (int) $request->query('user') : $me->id;

        if ($room && $request->boolean('open')) {
            ChatMessage::where('user_id', $room)->whereNull('read_at')
                ->where('sender_id', $admin ? '=' : '!=', $room)
                ->update(['read_at' => now()]);

            // Reaksi orang lain pada pesan saya di room ini ikut ditandai dibaca
            ChatReaction::whereNull('read_at')->where('user_id', '!=', $me->id)
                ->whereHas('message', fn ($q) => $q->where('user_id', $room)->where('sender_id', $me->id))
                ->update(['read_at' => now()]);
        }

        // Pesan belum dibaca: admin = kiriman guru, guru = balasan admin
        $unread = ChatMessage::whereNull('read_at')
            ->when($admin, fn ($q) => $q->whereColumn('sender_id', 'user_id'),
                fn ($q) => $q->where('user_id', $me->id)->where('sender_id', '!=', $me->id))
            ->selectRaw('user_id, count(*) as n')->groupBy('user_id')->pluck('n', 'user_id');

        // Reaksi baru (belum dilihat) dari orang lain pada pesan saya, dikelompokkan per room
        $rxBaru = ChatReaction::with(['user:id,name', 'message:id,user_id,body'])
            ->whereNull('read_at')->where('user_id', '!=', $me->id)
            ->whereHas('message', fn ($q) => $q->where('sender_id', $me->id))
            ->get()->groupBy(fn ($r) => $r->message->user_id);
        foreach ($rxBaru as $rid => $grup) {
            $unread[$rid] = ($unread[$rid] ?? 0) + $grup->count();
        }

        $contacts = [];
        if ($admin && !$room) {
            $ids = ChatMessage::selectRaw('max(id) as id')->groupBy('user_id')->pluck('id');
            $contacts = ChatMessage::with(['room', 'sender'])->whereIn('id', $ids)->latest('id')->get()
                ->map(function ($m) use ($me, $unread, $rxBaru) {
                    $last = ($m->sender_id === $me->id ? 'Anda: ' : ($m->sender_id === $m->user_id ? '' : strtok($m->sender->name, ' ') . ': ')) . str($m->body)->limit(40);
                    $time = $this->shortTime($m->created_at);
                    $ts   = $m->created_at->timestamp;

                    // Reaksi yang lebih baru dari pesan terakhir tampil sebagai pratinjau
                    $rx = ($rxBaru[$m->user_id] ?? collect())->sortByDesc('updated_at')->first();
                    if ($rx && $rx->updated_at > $m->created_at) {
                        $last = $rx->emoji . ' ' . strtok($rx->user->name, ' ') . ' bereaksi: ' . str($rx->message->body)->limit(24);
                        $time = $this->shortTime($rx->updated_at);
                        $ts   = $rx->updated_at->timestamp;
                    }

                    return [
                        'id'      => $m->user_id,
                        'name'    => $m->room->name,
                        'avatar'  => $m->room->foto_url,
                        'initial' => $m->room->inisial,
                        'last'    => $last,
                        'time'    => $time,
                        'ts'      => $ts,
                        'unread'  => $unread[$m->user_id] ?? 0,
                    ];
                })->sortByDesc('ts')->values();
        }

        $messages = $room ? $this->roomMessages($me, $room) : [];

        // Lawan bicara untuk header room
        $peer = null;
        if ($room) {
            $u = $admin ? User::find($room) : User::firstPetugasSarpras();
            if ($u) {
                $peer = [
                    'name'    => $admin ? $u->name : 'Petugas Sarpras',
                    'sub'     => $admin ? $u->role_label : 'Admin sarana & prasarana',
                    'avatar'  => $u->foto_url,
                    'initial' => $admin ? $u->inisial : 'S',
                ];
            }
        }

        return response()->json([
            'unread'   => $unread->sum(),
            'contacts' => $contacts,
            'messages' => $messages,
            'title'    => $admin && $room ? User::find($room)?->name : null,
            'peer'     => $peer,
        ]);
    }


    // Pesan room + kartu + reaksi
    private function roomMessages(User $me, int $room): array
    {
        $msgs = ChatMessage::with('sender')->where('user_id', $room)->latest('id')->limit(100)->get()->reverse()->values();

        $ids = $msgs->pluck('id');
        $reaksi = ChatReaction::with('user:id,name')->whereIn('chat_message_id', $ids)->get()->groupBy('chat_message_id');
        $kartu  = PeminjamanBarang::with('items.barang')
            ->whereIn('id', $msgs->where('type', 'peminjaman')->pluck('ref_id')->filter())
            ->get()->keyBy('id');
        $kartuLaporan = LaporanKerusakan::with(['barang', 'ruangan'])
            ->whereIn('id', $msgs->where('type', 'laporan')->pluck('ref_id')->filter())
            ->get()->keyBy('id');

        return $msgs->map(fn ($m) => [
            'id'        => $m->id,
            'mine'      => $m->sender_id === $me->id,
            'sender'    => $m->sender_id,
            'name'      => $m->sender->name,
            'role'      => $m->sender->isAdmin() ? $m->sender->role_label : null,
            'avatar'    => $m->sender->foto_url,
            'initial'   => $m->sender->inisial,
            'body'      => $m->body,
            'time'      => $m->created_at->format('H:i'),
            'day'       => $m->created_at->toDateString(),
            'dayText'   => $this->dayLabel($m->created_at),
            'read'      => $m->read_at !== null,
            'card'      => match ($m->type) {
                'peminjaman' => $this->kartuPeminjaman($kartu->get($m->ref_id), $me),
                'laporan'    => $this->kartuLaporan($kartuLaporan->get($m->ref_id), $me),
                default      => null,
            },
            'reactions' => ($reaksi[$m->id] ?? collect())->groupBy('emoji')->map(fn ($g, $e) => [
                'emoji' => $e,
                'count' => $g->count(),
                'mine'  => $g->contains('user_id', $me->id),
                'names' => $g->pluck('user.name')->values(),
            ])->values(),
        ])->all();
    }

    private function kartuPeminjaman(?PeminjamanBarang $p, User $me): array
    {
        if (!$p) return ['kind' => 'peminjaman', 'gone' => true];

        $items = $p->items->map(fn ($i) => ($i->barang->nama_barang ?? '-') . ' ×' . $i->jumlah);

        return [
            'kind'     => 'peminjaman',
            'gone'     => false,
            'kode'     => $p->kode_peminjaman,
            'kegiatan' => $p->nama_kegiatan,
            'pinjam'   => $p->tanggal_pinjam?->translatedFormat('d M Y'),
            'kembali'  => $p->tanggal_kembali?->translatedFormat('d M Y'),
            'items'    => $items->take(4)->values(),
            'more'     => max(0, $items->count() - 4),
            'status'   => $p->status,
            'url'      => $me->isAdmin() ? route('peminjaman.show', $p->id) : route('peminjaman-barang.show', $p->id),
        ];
    }

    private function kartuLaporan(?LaporanKerusakan $l, User $me): array
    {
        if (!$l) return ['kind' => 'laporan', 'gone' => true];

        return [
            'kind'    => 'laporan',
            'gone'    => false,
            'kode'    => $l->kode_laporan,
            'barang'  => $l->barang->nama_barang ?? '-',
            'ruangan' => $l->ruangan->nama_ruangan ?? '-',
            'tanggal' => $l->tanggal_lapor?->translatedFormat('d M Y'),
            'jumlah'  => $l->jumlah_rusak,
            'deskripsi' => str($l->deskripsi_kerusakan)->limit(80)->toString(),
            'status'  => $l->rusak_total ? 'rusak_total' : $l->status,
            'url'     => $me->isAdmin() ? route('laporan-kerusakan.show', $l->id) : route('pengajuan-laporan.show', $l->id),
        ];
    }

    // Beri / ubah / cabut reaksi (satu reaksi per pengguna per pesan)
    public function react(Request $request, ChatMessage $message)
    {
        $me = $request->user();
        abort_unless($me->isAdmin() || $message->user_id === $me->id, 403);

        $emoji = $request->validate(['emoji' => ['required', 'string', \Illuminate\Validation\Rule::in(ChatReaction::EMOJIS)]])['emoji'];

        $ada = ChatReaction::where('chat_message_id', $message->id)->where('user_id', $me->id)->first();
        if ($ada && $ada->emoji === $emoji) {
            $ada->delete();
        } else {
            // Reaksi ke pesan orang lain = notifikasi baru (belum dibaca) untuk pemilik pesan
            ChatReaction::updateOrCreate(
                ['chat_message_id' => $message->id, 'user_id' => $me->id],
                ['emoji' => $emoji, 'read_at' => $message->sender_id === $me->id ? now() : null]
            );
        }

        return response()->json(['ok' => true]);
    }

    private function dayLabel(\Carbon\Carbon $d): string
    {
        if ($d->isToday())     return 'Hari ini';
        if ($d->isYesterday()) return 'Kemarin';
        return $d->format('d M Y');
    }

    private function shortTime(\Carbon\Carbon $d): string
    {
        if ($d->isToday())     return $d->format('H:i');
        if ($d->isYesterday()) return 'Kemarin';
        return $d->format('d/m/y');
    }

    public function store(Request $request)
    {
        $me   = $request->user();
        $data = $request->validate([
            'body' => 'required|string|max:1000',
            'user' => $me->isAdmin() ? 'required|exists:chat_messages,user_id' : 'nullable',
        ]);

        ChatMessage::create([
            'user_id'   => $me->isAdmin() ? $data['user'] : $me->id,
            'sender_id' => $me->id,
            'body'      => $data['body'],
        ]);

        return response()->json(['ok' => true]);
    }
}
