<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomTap extends Model
{
    protected $table = 'tb_tap';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id_kartu',
        'nama_ruangan',
        'waktu_akses',
        'waktu_tutup',
        'status_akses',
    ];

    public function statusLabel(): string
    {
        return match ($this->status_akses) {
            'Dibuka' => 'Opened',
            'Ditutup' => 'Closed',
            default => (string) $this->status_akses,
        };
    }
}
