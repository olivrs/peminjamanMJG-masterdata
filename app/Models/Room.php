<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'tb_ruangan';
    protected $primaryKey = 'id_ruangan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_ruangan',
        'nama_ruangan',
        'status',
        'kapasitas',
        'room_qr_key',
    ];

    public function statusLabel(): string
    {
        return match ($this->status) {
            'Tersedia' => 'Available',
            'Sedang digunakan' => 'In Use',
            default => (string) $this->status,
        };
    }
}
