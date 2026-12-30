<?php

namespace Modules\CekDenda\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\CheckoutParkir\Models\TiketParkir;
use Modules\KelolaDenda\Models\JenisPelanggaran;

class PelanggaranParkir extends Model
{
    protected $table = 'pelanggaran_parkir';

    protected $fillable = [
        'tiket_parkir_id',
        'user_id',
        'jenis_pelanggaran_id',
        'nama_pelanggaran',
        'keterangan',
        'waktu_terjadi',
    ];

    protected function casts(): array
    {
        return [
            'waktu_terjadi' => 'datetime',
        ];
    }

    public function tiketParkir(): BelongsTo
    {
        return $this->belongsTo(TiketParkir::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenisPelanggaran(): BelongsTo
    {
        return $this->belongsTo(JenisPelanggaran::class);
    }

    public function denda(): HasOne
    {
        return $this->hasOne(Denda::class);
    }
}
