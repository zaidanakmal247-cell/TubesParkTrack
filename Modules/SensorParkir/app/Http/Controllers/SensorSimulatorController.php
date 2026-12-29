<?php

namespace Modules\SensorParkir\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Modules\SensorParkir\Models\SensorLog;
use Modules\SensorParkir\Models\SensorParkir;

class SensorSimulatorController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('SensorParkir::Simulator', [
            'sensors' => $this->ambilDaftarSensor(),
            'logs' => $this->ambilLogTerbaru(),
        ]);
    }

    public function kirimSinyal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_sensor' => ['required', 'string', 'max:50'],
            'aksi' => ['required', Rule::in(['terisi', 'tersedia', 'gangguan'])],
            'keterangan' => ['nullable', 'string', 'max:180'],
        ], [
            'kode_sensor.required' => 'Kode sensor wajib diisi atau dipilih.',
            'aksi.required' => 'Aksi sensor wajib dipilih.',
            'aksi.in' => 'Aksi sensor tidak valid.',
        ]);

        $mulai = microtime(true);

        if ($validated['aksi'] === 'gangguan') {
            $requestPayload = [
                'endpoint' => 'POST /api/sensor/report-error',
                'body' => [
                    'kode_sensor' => strtoupper(trim($validated['kode_sensor'])),
                    'keterangan' => $validated['keterangan'] ?? 'Laporan gangguan sensor dari panel petugas',
                ],
            ];
            $result = SensorParkir::laporkanGangguan(
                $validated['kode_sensor'],
                $validated['keterangan'] ?? 'Laporan gangguan sensor dari panel petugas',
            );
        } else {
            $terdeteksi = $validated['aksi'] === 'terisi';
            $requestPayload = [
                'endpoint' => 'POST /api/sensor/update',
                'body' => [
                    'kode_sensor' => strtoupper(trim($validated['kode_sensor'])),
                    'kendaraan_terdeteksi' => $terdeteksi,
                ],
            ];
            $result = SensorParkir::prosesSinyal(
                $validated['kode_sensor'],
                $terdeteksi,
            );
        }

        $durasiMs = round((microtime(true) - $mulai) * 1000, 1);

        return response()->json([
            'http_status' => $result['http_status'],
            'durasi_ms' => $durasiMs,
            'request_payload' => $requestPayload,
            'response_payload' => $result['payload'],
            'sensors' => $this->ambilDaftarSensor(),
            'logs' => $this->ambilLogTerbaru(),
        ]);
    }

    private function ambilDaftarSensor(): array
    {
        return SensorParkir::with('slotParkir')
            ->orderBy('kode_sensor')
            ->get()
            ->map(fn (SensorParkir $sensor) => [
                'id' => $sensor->id,
                'kode_sensor' => $sensor->kode_sensor,
                'status_deteksi' => $sensor->status_deteksi,
                'status_perangkat' => $sensor->status_perangkat,
                'waktu_update' => $sensor->waktu_update?->format('d M Y H:i:s'),
                'slot' => $sensor->slotParkir ? [
                    'id' => $sensor->slotParkir->id,
                    'kode_slot' => $sensor->slotParkir->kode_slot,
                    'tipe_slot' => $sensor->slotParkir->tipe_slot,
                    'lantai' => $sensor->slotParkir->lantai,
                    'lokasi_zona' => $sensor->slotParkir->lokasi_zona,
                    'status_slot' => $sensor->slotParkir->status_slot,
                    'perlu_cek_sensor' => $sensor->slotParkir->perlu_cek_sensor,
                ] : null,
            ])
            ->values()
            ->all();
    }

    private function ambilLogTerbaru(): array
    {
        return SensorLog::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(fn (SensorLog $log) => [
                'id' => $log->id,
                'kode_sensor_input' => $log->kode_sensor_input,
                'status_deteksi' => $log->status_deteksi,
                'hasil' => $log->hasil,
                'pesan' => $log->pesan,
                'created_at' => $log->created_at?->format('d M Y H:i:s'),
            ])
            ->values()
            ->all();
    }
}
