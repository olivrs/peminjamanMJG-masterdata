<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    protected $table = 'tb_peminjaman';
    protected $primaryKey = 'id_peminjaman';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_peminjaman',
        'peminjam',
        'ruangan_dipinjam',
        'keterangan',
        'waktu_pengajuan',
        'waktu_penyetujuan',
        'waktu_pembatalan',
        'waktu_pengembalian',
        'verifikasi_bp',
        'verifikasi_kabag',
        'status_pinjam',
        'tanggal_meeting',
        'jam_meeting',
        'nama_peminjam',
        'departemen_peminjam',
        'telepon_peminjam',
        'waktu_checkin',
    ];

    public function statusLabel(): string
    {
        return match ($this->status_pinjam) {
            'Menunggu' => 'Pending',
            'Disetujui' => 'Approved',
            'Selesai' => 'Completed',
            'Dibatalkan' => 'Cancelled',
            default => (string) $this->status_pinjam,
        };
    }

    public static function autoCancelNoShow(): void
    {
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();
        $nowStr = $now->format('Y-m-d H:i:s');

        static::query()
            ->where('status_pinjam', 'Disetujui')
            ->where('tanggal_meeting', $today)
            ->whereNull('waktu_checkin')
            ->whereNotNull('jam_meeting')
            ->whereRaw("ADDTIME(CONCAT(tanggal_meeting, ' ', jam_meeting), '00:10:00') <= ?", [$nowStr])
            ->update([
                'status_pinjam' => 'Dibatalkan',
                'waktu_pembatalan' => $nowStr,
                'keterangan' => DB::raw("CONCAT(keterangan, ' [Auto-Cancel: No Check-In >10 mins]')"),
            ]);
    }

    public static function usedSlots(string $roomName, string $date): array
    {
        static::autoCancelNoShow();

        return static::query()
            ->where('ruangan_dipinjam', $roomName)
            ->where('tanggal_meeting', $date)
            ->where('status_pinjam', '!=', 'Dibatalkan')
            ->whereNotNull('jam_meeting')
            ->pluck('jam_meeting')
            ->map(fn ($time) => substr((string) $time, 0, 5))
            ->values()
            ->all();
    }

    public static function isSlotTaken(string $roomName, string $date, string $slotTime): bool
    {
        static::autoCancelNoShow();

        return static::query()
            ->where('ruangan_dipinjam', $roomName)
            ->where('tanggal_meeting', $date)
            ->where('jam_meeting', $slotTime)
            ->where('status_pinjam', '!=', 'Dibatalkan')
            ->exists();
    }

    public static function nextBookingId(): string
    {
        $maxId = static::query()->max('id_peminjaman');
        if (! $maxId) {
            return 'DPK-00001';
        }
        $num = (int) substr($maxId, 4, 5);
        return 'DPK-' . str_pad((string) ($num + 1), 5, '0', STR_PAD_LEFT);
    }
}
