<?php

namespace Modules\KelolaDenda\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\CekDenda\Models\Denda;
use Modules\CekDenda\Models\PelanggaranParkir;

class JenisPelanggaran extends Model
{
    protected $table = 'jenis_pelanggaran';

    protected $fillable = [
        'nama',
        'deskripsi',
        'nominal_denda',
        'status_aktif',
        'dibuat_oleh_id',
    ];

    protected function casts(): array
    {
        return [
            'nominal_denda' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    public function pelanggaranParkir(): HasMany
    {
        return $this->hasMany(PelanggaranParkir::class);
    }

    public function denda(): HasMany
    {
        return $this->hasMany(Denda::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_aktif', true);
    }
}
