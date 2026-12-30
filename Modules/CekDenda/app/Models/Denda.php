<?php

namespace Modules\CekDenda\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\CheckoutParkir\Models\TiketParkir;
use Modules\KelolaDenda\Models\JenisPelanggaran;
use Modules\PembayaranDenda\Models\PembayaranDenda;

class Denda extends Model
{
    public const STATUS_BELUM_LUNAS = 'belum_lunas';

    public const STATUS_LUNAS = 'lunas';

    protected $table = 'denda';

    protected $fillable = [
        'user_id',
        'tiket_parkir_id',
        'pelanggaran_parkir_id',
        'jenis_pelanggaran_id',
        'dibuat_oleh_id',
        'nama_pelanggaran',
        'keterangan',
        'nominal',
        'status_pembayaran',
        'waktu_dikeluarkan',
        'jatuh_tempo',
        'waktu_dibayar',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'waktu_dikeluarkan' => 'datetime',
            'jatuh_tempo' => 'datetime',
            'waktu_dibayar' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tiketParkir(): BelongsTo
    {
        return $this->belongsTo(TiketParkir::class);
    }

    public function pelanggaranParkir(): BelongsTo
    {
        return $this->belongsTo(PelanggaranParkir::class);
    }

    public function jenisPelanggaran(): BelongsTo
    {
        return $this->belongsTo(JenisPelanggaran::class);
    }

    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(PembayaranDenda::class);
    }

    public function scopeUntukPengendara(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeBelumLunas(Builder $query): Builder
    {
        return $query->where('status_pembayaran', self::STATUS_BELUM_LUNAS);
    }
}
