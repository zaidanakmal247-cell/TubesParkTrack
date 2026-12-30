<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\SensorParkir\Models\SensorParkir;
use Modules\SlotParkir\Models\SlotParkir;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $passwordDefault = Hash::make('password123');

        User::updateOrCreate(
            ['email' => 'admin@parktrack.com'],
            [
                'name' => 'Petugas Parkir Utama',
                'phone' => '081234567890',
                'plat_kendaraan' => null,
                'role' => UserRole::Petugas,
                'status_aktif' => true,
                'password' => $passwordDefault,
            ],
        );

        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Andi Pratama',
                'phone' => '089876543210',
                'plat_kendaraan' => 'D 1234 ABC',
                'role' => UserRole::Pengendara,
                'status_aktif' => true,
                'password' => $passwordDefault,
            ],
        );

        User::updateOrCreate(
            ['email' => 'rifki@parktrack.com'],
            [
                'name' => 'Mohamad Rifki Aunur Rahman',
                'phone' => '081270701253',
                'plat_kendaraan' => 'D 7008 RFK',
                'role' => UserRole::Pengendara,
                'status_aktif' => true,
                'password' => $passwordDefault,
            ],
        );

        $daftarZona = [
            ['prefiks' => 'A', 'tipe' => 'Reguler', 'lantai' => 'Lantai 1', 'zona' => 'Zona A - Reguler', 'tarif' => 4000],
            ['prefiks' => 'B', 'tipe' => 'Reguler', 'lantai' => 'Lantai 1', 'zona' => 'Zona B - Reguler', 'tarif' => 4000],
            ['prefiks' => 'C', 'tipe' => 'Reguler', 'lantai' => 'Lantai 2', 'zona' => 'Zona C - Reguler', 'tarif' => 4000],
            ['prefiks' => 'D', 'tipe' => 'VIP', 'lantai' => 'Lantai 2', 'zona' => 'Zona D - VIP', 'tarif' => 6000],
            ['prefiks' => 'E', 'tipe' => 'Reguler', 'lantai' => 'Lantai 3', 'zona' => 'Zona E - Reguler', 'tarif' => 4000],
            ['prefiks' => 'F', 'tipe' => 'VIP', 'lantai' => 'Lantai 3', 'zona' => 'Zona F - VIP', 'tarif' => 6000],
        ];

        foreach ($daftarZona as $zona) {
            for ($nomor = 1; $nomor <= 5; $nomor++) {
                $kodeSlot = sprintf('%s-%02d', $zona['prefiks'], $nomor);
                $kodeSensor = sprintf('SNS-%s%02d', $zona['prefiks'], $nomor);

                $slot = SlotParkir::updateOrCreate(
                    ['kode_slot' => $kodeSlot],
                    [
                        'tipe_slot' => $zona['tipe'],
                        'lantai' => $zona['lantai'],
                        'lokasi_zona' => $zona['zona'],
                        'tarif_per_jam' => $zona['tarif'],
                        'status_slot' => 'Tersedia',
                        'perlu_cek_sensor' => false,
                    ],
                );

                SensorParkir::updateOrCreate(
                    ['slot_parkir_id' => $slot->id],
                    [
                        'kode_sensor' => $kodeSensor,
                        'status_deteksi' => false,
                        'status_perangkat' => 'Aktif',
                        'waktu_update' => now(),
                    ],
                );
            }
        }

        if (app()->environment('local')) {
            $this->call(CheckoutDemoSeeder::class);
        }
    }
}
