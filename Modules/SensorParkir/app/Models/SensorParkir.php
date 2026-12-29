<?php

namespace Modules\SensorParkir\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Modules\SlotParkir\Models\SlotParkir;

class SensorParkir extends Model
{
    use HasFactory;

    protected $table = 'sensor_parkir';

    protected $fillable = [
        'slot_parkir_id',
        'kode_sensor',
        'status_deteksi',
        'status_perangkat',
        'waktu_update',
    ];

    protected function casts(): array
    {
        return [
            'status_deteksi' => 'boolean',
            'waktu_update' => 'datetime',
        ];
    }

    public function slotParkir(): BelongsTo
    {
        return $this->belongsTo(SlotParkir::class, 'slot_parkir_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SensorLog::class, 'sensor_parkir_id');
    }

    public static function prosesSinyal(string $kodeSensor, bool $kendaraanTerdeteksi): array
    {
        $kode = strtoupper(trim($kodeSensor));
        $sensor = static::with('slotParkir')->where('kode_sensor', $kode)->first();

        if (! $sensor || ! $sensor->slotParkir) {
            SensorLog::create([
                'sensor_parkir_id' => null,
                'kode_sensor_input' => $kode,
                'status_deteksi' => $kendaraanTerdeteksi,
                'hasil' => 'Sensor Tidak Valid',
                'pesan' => "ID sensor {$kode} tidak ditemukan di basis data.",
                'created_at' => now(),
            ]);

            return [
                'http_status' => 404,
                'payload' => [
                    'sukses' => false,
                    'pesan' => "ID sensor {$kode} tidak valid atau belum terdaftar.",
                    'kode_sensor' => $kode,
                ],
            ];
        }

        $statusBaru = $kendaraanTerdeteksi ? 'Terisi' : 'Tersedia';
        $waktu = now();

        DB::transaction(function () use ($sensor, $kendaraanTerdeteksi, $statusBaru, $waktu, $kode) {
            $sensor->update([
                'status_deteksi' => $kendaraanTerdeteksi,
                'status_perangkat' => 'Aktif',
                'waktu_update' => $waktu,
            ]);

            $sensor->slotParkir->update([
                'status_slot' => $statusBaru,
                'perlu_cek_sensor' => false,
            ]);

            SensorLog::create([
                'sensor_parkir_id' => $sensor->id,
                'kode_sensor_input' => $kode,
                'status_deteksi' => $kendaraanTerdeteksi,
                'hasil' => 'Berhasil',
                'pesan' => "Status slot {$sensor->slotParkir->kode_slot} diperbarui menjadi {$statusBaru}.",
                'created_at' => $waktu,
            ]);
        });

        return [
            'http_status' => 200,
            'payload' => [
                'sukses' => true,
                'pesan' => "Status slot {$sensor->slotParkir->kode_slot} berhasil diperbarui menjadi {$statusBaru}.",
                'data' => [
                    'kode_sensor' => $sensor->kode_sensor,
                    'kode_slot' => $sensor->slotParkir->kode_slot,
                    'status_slot' => $statusBaru,
                    'status_deteksi' => $kendaraanTerdeteksi,
                    'status_perangkat' => 'Aktif',
                    'waktu_update' => $waktu->format('d M Y H:i:s'),
                ],
            ],
        ];
    }

    public static function laporkanGangguan(string $kodeSensor, ?string $keterangan = null): array
    {
        $kode = strtoupper(trim($kodeSensor));
        $sensor = static::with('slotParkir')->where('kode_sensor', $kode)->first();

        if (! $sensor || ! $sensor->slotParkir) {
            SensorLog::create([
                'sensor_parkir_id' => null,
                'kode_sensor_input' => $kode,
                'status_deteksi' => null,
                'hasil' => 'Sensor Tidak Valid',
                'pesan' => "Laporan gangguan ditolak karena ID sensor {$kode} tidak ditemukan.",
                'created_at' => now(),
            ]);

            return [
                'http_status' => 404,
                'payload' => [
                    'sukses' => false,
                    'pesan' => "ID sensor {$kode} tidak valid atau belum terdaftar.",
                    'kode_sensor' => $kode,
                ],
            ];
        }

        $waktu = now();
        $catatan = $keterangan ? trim($keterangan) : 'Sinyal sensor tidak diterima atau perlu pengecekan lapangan.';

        DB::transaction(function () use ($sensor, $waktu, $kode, $catatan) {
            $sensor->update([
                'status_perangkat' => 'Gangguan',
                'waktu_update' => $waktu,
            ]);

            $sensor->slotParkir->update([
                'perlu_cek_sensor' => true,
            ]);

            SensorLog::create([
                'sensor_parkir_id' => $sensor->id,
                'kode_sensor_input' => $kode,
                'status_deteksi' => $sensor->status_deteksi,
                'hasil' => 'Gangguan Sensor',
                'pesan' => "Slot {$sensor->slotParkir->kode_slot} ditandai perlu cek sensor. {$catatan}",
                'created_at' => $waktu,
            ]);
        });

        return [
            'http_status' => 200,
            'payload' => [
                'sukses' => true,
                'pesan' => "Slot {$sensor->slotParkir->kode_slot} ditandai perlu cek sensor. Status terakhir dipertahankan ({$sensor->slotParkir->status_slot}).",
                'data' => [
                    'kode_sensor' => $sensor->kode_sensor,
                    'kode_slot' => $sensor->slotParkir->kode_slot,
                    'status_slot_terakhir' => $sensor->slotParkir->status_slot,
                    'perlu_cek_sensor' => true,
                    'status_perangkat' => 'Gangguan',
                    'waktu_update' => $waktu->format('d M Y H:i:s'),
                ],
            ],
        ];
    }
}
