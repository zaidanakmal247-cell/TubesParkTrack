<?php

namespace Modules\SensorParkir\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SensorLog extends Model
{
    public $timestamps = false;

    protected $table = 'sensor_logs';

    protected $fillable = [
        'sensor_parkir_id',
        'kode_sensor_input',
        'status_deteksi',
        'hasil',
        'pesan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'status_deteksi' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function sensor(): BelongsTo
    {
        return $this->belongsTo(SensorParkir::class, 'sensor_parkir_id');
    }
}
