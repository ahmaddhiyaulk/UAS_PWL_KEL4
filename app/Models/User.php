<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = ['admin' => 'Admin', 'kasir' => 'Kasir', 'pembeli' => 'Pembeli'];

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool   { return $this->role === 'admin'; }
    public function isKasir(): bool   { return $this->role === 'kasir'; }
    public function isPembeli(): bool { return $this->role === 'pembeli'; }
    public function isStaff(): bool   { return in_array($this->role, ['admin', 'kasir']); }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }
}
