<?php

namespace Modules\SensorParkir\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\SensorParkir\Http\Requests\SensorSignalRequest;
use Modules\SensorParkir\Models\SensorParkir;

class SensorApiController extends Controller
{
    public function updateStatus(SensorSignalRequest $request): JsonResponse
    {
        if (! $this->apiKeyValid($request)) {
            return $this->responsTidakDiizinkan();
        }

        $result = SensorParkir::prosesSinyal(
            (string) $request->input('kode_sensor'),
            $request->boolean('kendaraan_terdeteksi'),
        );

        return response()->json($result['payload'], $result['http_status']);
    }

    public function reportError(Request $request): JsonResponse
    {
        if (! $this->apiKeyValid($request)) {
            return $this->responsTidakDiizinkan();
        }

        $validated = $request->validate([
            'kode_sensor' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string', 'max:180'],
        ], [
            'kode_sensor.required' => 'Field kode_sensor wajib dikirim.',
        ]);

        $result = SensorParkir::laporkanGangguan(
            $validated['kode_sensor'],
            $validated['keterangan'] ?? null,
        );

        return response()->json($result['payload'], $result['http_status']);
    }

    private function apiKeyValid(Request $request): bool
    {
        $configuredKey = (string) config('sensorparkir.api_key', '');
        $providedKey = (string) $request->header('X-Sensor-Key', '');

        return $configuredKey !== '' && $providedKey !== '' && hash_equals($configuredKey, $providedKey);
    }

    private function responsTidakDiizinkan(): JsonResponse
    {
        return response()->json([
            'sukses' => false,
            'pesan' => 'Header X-Sensor-Key tidak valid atau tidak disertakan.',
        ], 401);
    }
}
