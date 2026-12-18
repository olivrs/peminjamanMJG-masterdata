<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tb_user';
    protected $primaryKey = 'username';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'fullname',
        'password',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function roleLabel(): string
    {
        return match ($this->level) {
            'Admin' => 'Admin',
            'Resepsionis' => 'Receptionist',
            'Pengguna' => 'User',
            default => (string) $this->level,
        };
    }

    public function isAdmin(): bool
    {
        return $this->level === 'Admin';
    }

    public function isStaff(): bool
    {
        return in_array($this->level, ['Admin', 'Resepsionis'], true);
    }
}
