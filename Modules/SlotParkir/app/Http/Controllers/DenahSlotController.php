<?php

namespace Modules\SlotParkir\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\SlotParkir\Models\SlotParkir;

class DenahSlotController extends Controller
{
    public function index(Request $request): Response
    {
        $isPetugas = $request->user()->isPetugas();
        $slots = $this->ambilDataSlot($isPetugas);

        $daftarLantai = SlotParkir::query()
            ->select('lantai')
            ->distinct()
            ->orderBy('lantai')
            ->pluck('lantai')
            ->values();

        return Inertia::render('SlotParkir::Denah', [
            'initialSlots' => $slots,
            'initialSummary' => $this->ringkasanUntukPeran($isPetugas),
            'daftarLantai' => $daftarLantai,
            'syncedAt' => now()->format('H:i:s'),
        ]);
    }

    public function realtime(Request $request): JsonResponse
    {
        $isPetugas = $request->user()->isPetugas();
        $tipe = $request->string('tipe')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $lantai = $request->string('lantai')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        $query = SlotParkir::with('sensor')->orderBy('lantai')->orderBy('lokasi_zona')->orderBy('kode_slot');

        if (in_array($tipe, ['Reguler', 'VIP'], true)) {
            $query->where('tipe_slot', $tipe);
        }

        if (in_array($status, ['Tersedia', 'Terisi', 'Direservasi'], true)) {
            $query->where('status_slot', $status);
        } elseif ($isPetugas && $status === 'PerluCek') {
            $query->where('perlu_cek_sensor', true);
        }

        if ($lantai !== '') {
            $query->where('lantai', $lantai);
        }

        if ($search !== '') {
            $query->cari($search);
        }

        $slots = $query->get()->map(fn (SlotParkir $slot) => $slot->formatUntukPeran($isPetugas));

        return response()->json([
            'slots' => $slots,
            'summary' => $this->ringkasanUntukPeran($isPetugas),
            'synced_at' => now()->format('H:i:s'),
        ]);
    }

    public function show(Request $request, SlotParkir $slotParkir): JsonResponse
    {
        $slotParkir->load('sensor');

        return response()->json([
            'slot' => $slotParkir->formatUntukPeran($request->user()->isPetugas()),
        ]);
    }

    private function ambilDataSlot(bool $isPetugas): array
    {
        return SlotParkir::with('sensor')
            ->orderBy('lantai')
            ->orderBy('lokasi_zona')
            ->orderBy('kode_slot')
            ->get()
            ->map(fn (SlotParkir $slot) => $slot->formatUntukPeran($isPetugas))
            ->values()
            ->all();
    }

    private function ringkasanUntukPeran(bool $isPetugas): array
    {
        $summary = SlotParkir::ringkasan();

        if (! $isPetugas) {
            unset($summary['perlu_cek_sensor']);
        }

        return $summary;
    }
}
