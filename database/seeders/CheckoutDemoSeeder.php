<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;
use Modules\CheckoutParkir\Models\TiketParkir;
use Modules\SlotParkir\Models\SlotParkir;

class CheckoutDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new LogicException('Tiket demo check-out hanya boleh dibuat di lingkungan lokal atau testing.');
        }

        $pengendara = User::where('email', 'user@gmail.com')->firstOrFail();
        $slot = SlotParkir::where('kode_slot', 'A-01')->firstOrFail();

        $tiket = TiketParkir::updateOrCreate(
            ['kode_tiket' => 'DEMO-UC10-001'],
            [
                'user_id' => $pengendara->id,
                'slot_parkir_id' => $slot->id,
                'plat_kendaraan' => $pengendara->plat_kendaraan,
                'waktu_masuk' => now()->subHours(2),
                'tarif_per_jam' => $slot->tarif_per_jam,
                'total_biaya' => 0,
                'status' => TiketParkir::STATUS_AKTIF,
                'status_pembayaran' => TiketParkir::PEMBAYARAN_BELUM_LUNAS,
            ],
        );

        if ($tiket->status === TiketParkir::STATUS_AKTIF) {
            $slot->update(['status_slot' => 'Terisi']);
            $slot->sensor?->update([
                'status_deteksi' => true,
                'waktu_update' => now(),
            ]);
        }
    }
}
