<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\SensorParkir\Models\SensorParkir;
use Modules\SlotParkir\Models\SlotParkir;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $summary = SlotParkir::ringkasan();
        $user = $request->user();

        $slotPerluCek = [];
        $totalSensorAktif = 0;

        if ($user->isPetugas()) {
            $slotPerluCek = SlotParkir::with('sensor')
                ->where('perlu_cek_sensor', true)
                ->orderBy('kode_slot')
                ->get()
                ->map(fn (SlotParkir $slot) => [
                    'id' => $slot->id,
                    'kode_slot' => $slot->kode_slot,
                    'tipe_slot' => $slot->tipe_slot,
                    'lantai' => $slot->lantai,
                    'lokasi_zona' => $slot->lokasi_zona,
                    'status_slot' => $slot->status_slot,
                    'kode_sensor' => $slot->sensor?->kode_sensor,
                    'status_perangkat' => $slot->sensor?->status_perangkat,
                    'waktu_update' => $slot->sensor?->waktu_update?->format('d M Y H:i:s'),
                ]);

            $totalSensorAktif = SensorParkir::where('status_perangkat', 'Aktif')->count();
        }

        return Inertia::render('Dashboard', [
            'summary' => $summary,
            'totalSensorAktif' => $totalSensorAktif,
            'slotPerluCek' => $slotPerluCek,
        ]);
    }
}
