<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\CekDenda\Models\Denda;
use Modules\CekDenda\Models\PelanggaranParkir;
use Modules\CheckoutParkir\Models\PembayaranParkir;
use Modules\CheckoutParkir\Models\TiketParkir;
use Modules\PembayaranDenda\Models\PembayaranDenda;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'plat_kendaraan',
        'foto_profil',
        'role',
        'status_aktif',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $attributes = [
        'role' => 'pengendara',
        'status_aktif' => true,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'status_aktif' => 'boolean',
        ];
    }

    public function isPetugas(): bool
    {
        return $this->role === UserRole::Petugas;
    }

    public function isPengendara(): bool
    {
        return $this->role === UserRole::Pengendara;
    }

    public function fotoProfilUrl(): ?string
    {
        return $this->foto_profil ? '/storage/'.ltrim($this->foto_profil, '/') : null;
    }

    public function hasRole(UserRole|string ...$roles): bool
    {
        foreach ($roles as $role) {
            if ($this->role === UserRole::resolve($role)) {
                return true;
            }
        }

        return false;
    }

    public function tiketParkir(): HasMany
    {
        return $this->hasMany(TiketParkir::class);
    }

    public function pelanggaranParkir(): HasMany
    {
        return $this->hasMany(PelanggaranParkir::class);
    }

    public function denda(): HasMany
    {
        return $this->hasMany(Denda::class);
    }

    public function pembayaranParkir(): HasMany
    {
        return $this->hasMany(PembayaranParkir::class);
    }

    public function pembayaranDenda(): HasMany
    {
        return $this->hasMany(PembayaranDenda::class);
    }
}
