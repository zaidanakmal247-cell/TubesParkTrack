<?php

namespace Modules\PembayaranDenda\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\CekDenda\Models\Denda;

class PembayaranDenda extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_BERHASIL = 'berhasil';

    public const STATUS_GAGAL = 'gagal';

    protected $table = 'pembayaran_denda';

    protected $fillable = [
        'denda_id',
        'user_id',
        'kode_transaksi',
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

    public function denda(): BelongsTo
    {
        return $this->belongsTo(Denda::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
