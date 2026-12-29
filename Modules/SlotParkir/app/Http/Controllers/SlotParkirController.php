<?php

namespace Modules\SlotParkir\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Modules\SensorParkir\Models\SensorLog;
use Modules\SensorParkir\Models\SensorParkir;
use Modules\SlotParkir\Http\Requests\SlotParkirRequest;
use Modules\SlotParkir\Models\SlotParkir;

class SlotParkirController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();
        $tipe = $request->string('tipe')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $slots = SlotParkir::with('sensor')
            ->when($search !== '', fn ($query) => $query->cari($search))
            ->when(in_array($tipe, ['Reguler', 'VIP'], true), fn ($query) => $query->where('tipe_slot', $tipe))
            ->when(in_array($status, ['Tersedia', 'Terisi', 'Direservasi'], true), fn ($query) => $query->where('status_slot', $status))
            ->when($status === 'PerluCek', fn ($query) => $query->where('perlu_cek_sensor', true))
            ->orderBy('kode_slot')
            ->paginate(12)
            ->withQueryString()
            ->through(fn (SlotParkir $slot) => $slot->formatUntukPeran(true));

        return Inertia::render('SlotParkir::Index', [
            'slots' => $slots,
            'filters' => [
                'search' => $search,
                'tipe' => $tipe,
                'status' => $status,
            ],
            'summary' => SlotParkir::ringkasan(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('SlotParkir::Create');
    }

    public function store(SlotParkirRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $slot = SlotParkir::create([
                'kode_slot' => $data['kode_slot'],
                'tipe_slot' => $data['tipe_slot'],
                'lantai' => $data['lantai'],
                'lokasi_zona' => $data['lokasi_zona'],
                'tarif_per_jam' => $data['tarif_per_jam'],
                'status_slot' => $data['status_slot'],
                'perlu_cek_sensor' => $data['perlu_cek_sensor'] ?? false,
            ]);

            $kodeSensor = $data['kode_sensor'] ?: 'SNS-'.str_replace('-', '', $data['kode_slot']);

            SensorParkir::create([
                'slot_parkir_id' => $slot->id,
                'kode_sensor' => $kodeSensor,
                'status_deteksi' => $data['status_slot'] === 'Terisi',
                'status_perangkat' => ($data['perlu_cek_sensor'] ?? false) ? 'Gangguan' : 'Aktif',
                'waktu_update' => now(),
            ]);
        });

        return redirect()
            ->route('slot-parkir.index')
            ->with('success', 'Slot parkir dan sensor berhasil ditambahkan.');
    }

    public function edit(SlotParkir $slotParkir): Response
    {
        $slotParkir->load('sensor');

        return Inertia::render('SlotParkir::Edit', [
            'slotParkir' => $slotParkir->formatUntukPeran(true),
        ]);
    }

    public function update(SlotParkirRequest $request, SlotParkir $slotParkir): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $slotParkir) {
            $slotParkir->update([
                'kode_slot' => $data['kode_slot'],
                'tipe_slot' => $data['tipe_slot'],
                'lantai' => $data['lantai'],
                'lokasi_zona' => $data['lokasi_zona'],
                'tarif_per_jam' => $data['tarif_per_jam'],
                'status_slot' => $data['status_slot'],
                'perlu_cek_sensor' => $data['perlu_cek_sensor'] ?? false,
            ]);

            if ($slotParkir->sensor) {
                $slotParkir->sensor->update([
                    'kode_sensor' => $data['kode_sensor'] ?: $slotParkir->sensor->kode_sensor,
                    'status_deteksi' => $data['status_slot'] === 'Terisi',
                    'status_perangkat' => ($data['perlu_cek_sensor'] ?? false) ? 'Gangguan' : 'Aktif',
                    'waktu_update' => now(),
                ]);
            }
        });

        return redirect()
            ->route('slot-parkir.index')
            ->with('success', "Data slot {$data['kode_slot']} berhasil diperbarui.");
    }

    public function destroy(SlotParkir $slotParkir): RedirectResponse
    {
        $kode = $slotParkir->kode_slot;
        $slotParkir->delete();

        return redirect()
            ->route('slot-parkir.index')
            ->with('success', "Slot parkir {$kode} berhasil dihapus.");
    }

    public function selesaiCekSensor(SlotParkir $slotParkir): RedirectResponse
    {
        DB::transaction(function () use ($slotParkir) {
            $slotParkir->update([
                'perlu_cek_sensor' => false,
            ]);

            if ($slotParkir->sensor) {
                $slotParkir->sensor->update([
                    'status_perangkat' => 'Aktif',
                    'waktu_update' => now(),
                ]);

                SensorLog::create([
                    'sensor_parkir_id' => $slotParkir->sensor->id,
                    'kode_sensor_input' => $slotParkir->sensor->kode_sensor,
                    'status_deteksi' => $slotParkir->sensor->status_deteksi,
                    'hasil' => 'Berhasil',
                    'pesan' => "Petugas menandai sensor {$slotParkir->sensor->kode_sensor} pada slot {$slotParkir->kode_slot} normal kembali.",
                    'created_at' => now(),
                ]);
            }
        });

        return back()->with('success', "Penanda cek sensor pada slot {$slotParkir->kode_slot} telah diselesaikan.");
    }
}
