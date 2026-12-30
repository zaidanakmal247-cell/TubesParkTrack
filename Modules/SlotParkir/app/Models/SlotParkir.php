<?php

namespace Modules\SlotParkir\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\CheckoutParkir\Models\TiketParkir;
use Modules\SensorParkir\Models\SensorParkir;

class SlotParkir extends Model
{
    use HasFactory;

    protected $table = 'slot_parkir';

    protected $fillable = [
        'kode_slot',
        'tipe_slot',
        'lantai',
        'lokasi_zona',
        'tarif_per_jam',
        'status_slot',
        'perlu_cek_sensor',
    ];

    protected function casts(): array
    {
        return [
            'tarif_per_jam' => 'integer',
            'perlu_cek_sensor' => 'boolean',
        ];
    }

    public function sensor(): HasOne
    {
        return $this->hasOne(SensorParkir::class, 'slot_parkir_id');
    }

    public function tiketParkir(): HasMany
    {
        return $this->hasMany(TiketParkir::class);
    }

    public function scopeCari(Builder $query, string $kataKunci): Builder
    {
        $term = '%'.mb_strtolower(trim($kataKunci)).'%';

        return $query->where(function (Builder $sub) use ($term) {
            $sub->whereRaw('LOWER(kode_slot) LIKE ?', [$term])
                ->orWhereRaw('LOWER(lokasi_zona) LIKE ?', [$term])
                ->orWhereRaw('LOWER(lantai) LIKE ?', [$term])
                ->orWhereRaw('LOWER(tipe_slot) LIKE ?', [$term]);
        });
    }

    public static function ringkasan(): array
    {
        return [
            'total' => static::count(),
            'tersedia' => static::where('status_slot', 'Tersedia')->count(),
            'terisi' => static::where('status_slot', 'Terisi')->count(),
            'direservasi' => static::where('status_slot', 'Direservasi')->count(),
            'reguler_tersedia' => static::where('tipe_slot', 'Reguler')->where('status_slot', 'Tersedia')->count(),
            'vip_tersedia' => static::where('tipe_slot', 'VIP')->where('status_slot', 'Tersedia')->count(),
            'perlu_cek_sensor' => static::where('perlu_cek_sensor', true)->count(),
        ];
    }

    public function formatUntukPeran(bool $isPetugas): array
    {
        $data = [
            'id' => $this->id,
            'kode_slot' => $this->kode_slot,
            'tipe_slot' => $this->tipe_slot,
            'lantai' => $this->lantai,
            'lokasi_zona' => $this->lokasi_zona,
            'tarif_per_jam' => $this->tarif_per_jam,
            'status_slot' => $this->status_slot,
        ];

        if ($isPetugas) {
            $data['perlu_cek_sensor'] = $this->perlu_cek_sensor;
            $data['sensor'] = $this->sensor ? [
                'id' => $this->sensor->id,
                'kode_sensor' => $this->sensor->kode_sensor,
                'status_deteksi' => $this->sensor->status_deteksi,
                'status_perangkat' => $this->sensor->status_perangkat,
                'waktu_update' => $this->sensor->waktu_update?->format('d M Y H:i:s'),
            ] : null;
        }

        return $data;
    }
}
