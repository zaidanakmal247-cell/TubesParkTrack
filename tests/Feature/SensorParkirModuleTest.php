<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Modules\SensorParkir\Models\SensorLog;
use Modules\SensorParkir\Models\SensorParkir;
use Modules\SlotParkir\Models\SlotParkir;
use Tests\TestCase;

class SensorParkirModuleTest extends TestCase
{
    use RefreshDatabase;

    private string $apiKey = 'test-sensor-key';

    protected function setUp(): void
    {
        parent::setUp();
        config(['sensorparkir.api_key' => $this->apiKey]);
    }

    private function buatSensorSlot(string $kodeSlot = 'A-01', string $statusAwal = 'Tersedia'): SensorParkir
    {
        $slot = SlotParkir::create([
            'kode_slot' => $kodeSlot,
            'tipe_slot' => 'Reguler',
            'lantai' => 'Lantai 1',
            'lokasi_zona' => 'Zona A - Reguler',
            'tarif_per_jam' => 4000,
            'status_slot' => $statusAwal,
            'perlu_cek_sensor' => false,
        ]);

        return SensorParkir::create([
            'slot_parkir_id' => $slot->id,
            'kode_sensor' => 'SNS-'.str_replace('-', '', $kodeSlot),
            'status_deteksi' => $statusAwal === 'Terisi',
            'status_perangkat' => 'Aktif',
            'waktu_update' => now(),
        ]);
    }

    private function buatUser(UserRole $role): User
    {
        return User::create([
            'name' => $role->label(),
            'email' => $role->value.'@sensor.test',
            'phone' => $role === UserRole::Petugas ? '081111111111' : '082222222222',
            'role' => $role,
            'status_aktif' => true,
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_api_sensor_menolak_request_tanpa_api_key_valid(): void
    {
        $this->buatSensorSlot();

        $this->postJson('/api/sensor/update', [
            'kode_sensor' => 'SNS-A01',
            'kendaraan_terdeteksi' => true,
        ])->assertUnauthorized();

        $this->postJson('/api/sensor/update', [
            'kode_sensor' => 'SNS-A01',
            'kendaraan_terdeteksi' => true,
        ], ['X-Sensor-Key' => 'salah'])->assertUnauthorized();

        $this->postJson('/api/sensor/report-error', [
            'kode_sensor' => 'SNS-A01',
        ], ['X-Sensor-Key' => 'salah'])->assertUnauthorized();
    }

    public function test_api_sensor_memperbarui_status_slot_menjadi_terisi_dan_tersedia(): void
    {
        $sensor = $this->buatSensorSlot('A-01', 'Tersedia');

        $this->postJson('/api/sensor/update', [
            'kode_sensor' => 'SNS-A01',
            'kendaraan_terdeteksi' => true,
        ], ['X-Sensor-Key' => $this->apiKey])
            ->assertOk()
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.status_slot', 'Terisi');

        $sensor->refresh();
        $this->assertTrue($sensor->status_deteksi);
        $this->assertSame('Terisi', $sensor->slotParkir->status_slot);

        $this->postJson('/api/sensor/update', [
            'kode_sensor' => 'SNS-A01',
            'kendaraan_terdeteksi' => false,
        ], ['X-Sensor-Key' => $this->apiKey])
            ->assertOk()
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.status_slot', 'Tersedia');

        $sensor->refresh();
        $this->assertFalse($sensor->status_deteksi);
        $this->assertSame('Tersedia', $sensor->slotParkir->status_slot);
        $this->assertSame(2, SensorLog::where('hasil', 'Berhasil')->count());
    }

    public function test_api_sensor_menolak_kode_sensor_tidak_valid_dan_mencatat_log(): void
    {
        $this->postJson('/api/sensor/update', [
            'kode_sensor' => 'SNS-PALSU',
            'kendaraan_terdeteksi' => true,
        ], ['X-Sensor-Key' => $this->apiKey])
            ->assertNotFound()
            ->assertJsonPath('sukses', false);

        $this->assertDatabaseHas('sensor_logs', [
            'kode_sensor_input' => 'SNS-PALSU',
            'hasil' => 'Sensor Tidak Valid',
        ]);
    }

    public function test_api_report_error_mempertahankan_status_terakhir_dan_menandai_perlu_cek(): void
    {
        $sensor = $this->buatSensorSlot('B-02', 'Terisi');

        $this->postJson('/api/sensor/report-error', [
            'kode_sensor' => 'SNS-B02',
            'keterangan' => 'Sensor timeout',
        ], ['X-Sensor-Key' => $this->apiKey])
            ->assertOk()
            ->assertJsonPath('data.status_slot_terakhir', 'Terisi')
            ->assertJsonPath('data.perlu_cek_sensor', true);

        $sensor->refresh();
        $this->assertSame('Terisi', $sensor->slotParkir->status_slot);
        $this->assertTrue($sensor->slotParkir->perlu_cek_sensor);
        $this->assertSame('Gangguan', $sensor->status_perangkat);
        $this->assertDatabaseHas('sensor_logs', [
            'kode_sensor_input' => 'SNS-B02',
            'hasil' => 'Gangguan Sensor',
        ]);
    }

    public function test_simulator_sensor_hanya_bisa_diakses_petugas(): void
    {
        $sensor = $this->buatSensorSlot('C-01', 'Tersedia');
        $pengendara = $this->buatUser(UserRole::Pengendara);
        $petugas = $this->buatUser(UserRole::Petugas);

        $this->actingAs($pengendara)->get('/sensor-parkir')->assertForbidden();
        $this->actingAs($pengendara)->postJson('/sensor-parkir/simulasi', [
            'kode_sensor' => 'SNS-C01',
            'aksi' => 'terisi',
        ])->assertForbidden();

        $this->actingAs($petugas)->get('/sensor-parkir')->assertOk();
        $this->actingAs($petugas)->postJson('/sensor-parkir/simulasi', [
            'kode_sensor' => 'SNS-C01',
            'aksi' => 'terisi',
        ])
            ->assertOk()
            ->assertJsonPath('http_status', 200)
            ->assertJsonPath('response_payload.data.status_slot', 'Terisi');

        $sensor->refresh();
        $this->assertSame('Terisi', $sensor->slotParkir->status_slot);
    }
}
