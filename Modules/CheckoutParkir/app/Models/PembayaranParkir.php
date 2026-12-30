<?php

namespace Modules\CheckoutParkir\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranParkir extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_BERHASIL = 'berhasil';

    public const STATUS_GAGAL = 'gagal';

    protected $table = 'pembayaran_parkir';

    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'jumlah',
        'metode_pembayaran',
        'status',
        'waktu_dibayar',
        'referensi_gateway',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'waktu_dibayar' => 'datetime',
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
}
