<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Modules\SensorParkir\Models\SensorParkir;
use Modules\SlotParkir\Models\SlotParkir;
use Tests\TestCase;

class SlotParkirModuleTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(UserRole $role): User
    {
        return User::create([
            'name' => $role === UserRole::Petugas ? 'Petugas Uji' : 'Pengendara Uji',
            'email' => $role->value.'@uji.com',
            'phone' => $role === UserRole::Petugas ? '081200000001' : '081200000002',
            'role' => $role,
            'status_aktif' => true,
            'password' => Hash::make('password123'),
        ]);
    }

    private function buatSlotDenganSensor(array $override = []): SlotParkir
    {
        $slot = SlotParkir::create(array_merge([
            'kode_slot' => 'A-01',
            'tipe_slot' => 'Reguler',
            'lantai' => 'Lantai 1',
            'lokasi_zona' => 'Zona A - Reguler',
            'tarif_per_jam' => 4000,
            'status_slot' => 'Tersedia',
            'perlu_cek_sensor' => false,
        ], $override));

        SensorParkir::create([
            'slot_parkir_id' => $slot->id,
            'kode_sensor' => 'SNS-'.str_replace('-', '', $slot->kode_slot),
            'status_deteksi' => $slot->status_slot === 'Terisi',
            'status_perangkat' => $slot->perlu_cek_sensor ? 'Gangguan' : 'Aktif',
            'waktu_update' => now(),
        ]);

        return $slot;
    }

    public function test_endpoint_realtime_membedakan_data_pengendara_dan_petugas(): void
    {
        $this->buatSlotDenganSensor([
            'kode_slot' => 'A-01',
            'tipe_slot' => 'Reguler',
            'perlu_cek_sensor' => true,
        ]);
        $this->buatSlotDenganSensor([
            'kode_slot' => 'C-01',
            'tipe_slot' => 'VIP',
            'lokasi_zona' => 'Zona C - VIP',
            'tarif_per_jam' => 6000,
        ]);

        $pengendara = $this->buatUser(UserRole::Pengendara);
        $petugas = $this->buatUser(UserRole::Petugas);

        $resPengendara = $this->actingAs($pengendara)->getJson('/slot-parkir/realtime?tipe=VIP');
        $resPengendara->assertOk()
            ->assertJsonCount(1, 'slots')
            ->assertJsonPath('slots.0.kode_slot', 'C-01')
            ->assertJsonMissingPath('slots.0.sensor')
            ->assertJsonMissingPath('slots.0.perlu_cek_sensor')
            ->assertJsonMissingPath('summary.perlu_cek_sensor');

        $resPetugas = $this->actingAs($petugas)->getJson('/slot-parkir/realtime?status=PerluCek');
        $resPetugas->assertOk()
            ->assertJsonCount(1, 'slots')
            ->assertJsonPath('slots.0.kode_slot', 'A-01')
            ->assertJsonPath('slots.0.perlu_cek_sensor', true)
            ->assertJsonPath('slots.0.sensor.kode_sensor', 'SNS-A01')
            ->assertJsonPath('summary.perlu_cek_sensor', 1);
    }

    public function test_pengendara_ditolak_403_saat_mengakses_crud_slot_dan_cek_sensor(): void
    {
        $slot = $this->buatSlotDenganSensor();
        $pengendara = $this->buatUser(UserRole::Pengendara);

        $this->actingAs($pengendara)->get('/slot-parkir')->assertForbidden();
        $this->actingAs($pengendara)->get('/slot-parkir/create')->assertForbidden();
        $this->actingAs($pengendara)->post('/slot-parkir', [
            'kode_slot' => 'Z-99',
            'tipe_slot' => 'VIP',
            'lantai' => 'Lantai 2',
            'lokasi_zona' => 'Zona Z',
            'tarif_per_jam' => 6000,
            'status_slot' => 'Tersedia',
        ])->assertForbidden();
        $this->actingAs($pengendara)->delete("/slot-parkir/{$slot->id}")->assertForbidden();
        $this->actingAs($pengendara)->patch("/slot-parkir/{$slot->id}/cek-sensor")->assertForbidden();
    }

    public function test_petugas_bisa_crud_slot_dan_selesaikan_cek_sensor(): void
    {
        $petugas = $this->buatUser(UserRole::Petugas);

        $this->actingAs($petugas)->post('/slot-parkir', [
            'kode_slot' => 'e-01',
            'tipe_slot' => 'VIP',
            'lantai' => 'Lantai 2',
            'lokasi_zona' => 'Zona E - VIP',
            'tarif_per_jam' => 6000,
            'status_slot' => 'Tersedia',
            'perlu_cek_sensor' => true,
        ])->assertRedirect('/slot-parkir');

        $slot = SlotParkir::with('sensor')->where('kode_slot', 'E-01')->first();
        $this->assertNotNull($slot);
        $this->assertNotNull($slot->sensor);
        $this->assertSame('SNS-E01', $slot->sensor->kode_sensor);
        $this->assertTrue($slot->perlu_cek_sensor);
        $this->assertSame('Gangguan', $slot->sensor->status_perangkat);

        $this->actingAs($petugas)
            ->patch("/slot-parkir/{$slot->id}/cek-sensor")
            ->assertRedirect();

        $slot->refresh();
        $this->assertFalse($slot->perlu_cek_sensor);
        $this->assertSame('Aktif', $slot->sensor->status_perangkat);

        $this->actingAs($petugas)->put("/slot-parkir/{$slot->id}", [
            'kode_slot' => 'E-01',
            'kode_sensor' => 'SNS-E01',
            'tipe_slot' => 'Reguler',
            'lantai' => 'Lantai 1',
            'lokasi_zona' => 'Zona E - Reguler',
            'tarif_per_jam' => 4500,
            'status_slot' => 'Terisi',
            'perlu_cek_sensor' => false,
        ])->assertRedirect('/slot-parkir');

        $slot->refresh();
        $this->assertSame('Reguler', $slot->tipe_slot);
        $this->assertSame('Terisi', $slot->status_slot);
        $this->assertTrue($slot->sensor->status_deteksi);

        $this->actingAs($petugas)->delete("/slot-parkir/{$slot->id}")->assertRedirect('/slot-parkir');
        $this->assertDatabaseMissing('slot_parkir', ['id' => $slot->id]);
        $this->assertDatabaseMissing('sensor_parkir', ['kode_sensor' => 'SNS-E01']);
    }
}
