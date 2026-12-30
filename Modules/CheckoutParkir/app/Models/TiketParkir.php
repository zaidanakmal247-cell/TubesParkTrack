<?php

namespace Modules\CheckoutParkir\Models;

use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\CekDenda\Models\Denda;
use Modules\CekDenda\Models\PelanggaranParkir;
use Modules\SlotParkir\Models\SlotParkir;

class TiketParkir extends Model
{
    public const STATUS_AKTIF = 'aktif';

    public const STATUS_SELESAI = 'selesai';

    public const PEMBAYARAN_BELUM_LUNAS = 'belum_lunas';

    public const PEMBAYARAN_LUNAS = 'lunas';

    protected $table = 'tiket_parkir';

    protected $fillable = [
        'kode_tiket',
        'user_id',
        'slot_parkir_id',
        'plat_kendaraan',
        'waktu_masuk',
        'waktu_keluar',
        'tarif_per_jam',
        'total_biaya',
        'status',
        'status_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'waktu_masuk' => 'datetime',
            'waktu_keluar' => 'datetime',
            'tarif_per_jam' => 'integer',
            'total_biaya' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function slotParkir(): BelongsTo
    {
        return $this->belongsTo(SlotParkir::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(PembayaranParkir::class);
    }

    public function pelanggaran(): HasMany
    {
        return $this->hasMany(PelanggaranParkir::class);
    }

    public function denda(): HasMany
    {
        return $this->hasMany(Denda::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    public function scopeBelumLunas(Builder $query): Builder
    {
        return $query->where('status_pembayaran', self::PEMBAYARAN_BELUM_LUNAS);
    }

    public function hitungBiaya(?DateTimeInterface $waktuKeluar = null): int
    {
        $detikParkir = max(
            0,
            ($waktuKeluar ?? now())->getTimestamp() - $this->waktu_masuk->getTimestamp(),
        );
        $jamDitagihkan = max(1, (int) ceil($detikParkir / 3600));

        return $jamDitagihkan * $this->tarif_per_jam;
    }
}
