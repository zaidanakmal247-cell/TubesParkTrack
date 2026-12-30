<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CheckoutDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\CheckoutParkir\Models\PembayaranParkir;
use Modules\CheckoutParkir\Models\TiketParkir;
use Modules\SensorParkir\Models\SensorParkir;
use Modules\SlotParkir\Models\SlotParkir;
use Tests\TestCase;

class CheckoutParkirModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_checkout_hanya_dapat_diakses_pengendara(): void
    {
        $pengendara = $this->buatUser('pengendara');
        $petugas = $this->buatUser('petugas');

        $this->actingAs($pengendara)->get('/checkout-parkir')->assertOk();
        $this->actingAs($petugas)->get('/checkout-parkir')->assertForbidden();
    }

    public function test_pembayaran_berhasil_melunasi_tiket_dan_mengosongkan_slot(): void
    {
        $pengendara = $this->buatUser('pengendara');
        [$tiket, $slot, $sensor] = $this->buatTiketAktif($pengendara);

        $this->actingAs($pengendara)
            ->post("/checkout-parkir/{$tiket->id}/bayar", ['hasil_simulasi' => 'berhasil'])
            ->assertRedirect(route('checkout-parkir.index', ['kode_tiket' => $tiket->kode_tiket]));

        $tiket->refresh();
        $slot->refresh();
        $sensor->refresh();

        $this->assertSame(TiketParkir::STATUS_SELESAI, $tiket->status);
        $this->assertSame(TiketParkir::PEMBAYARAN_LUNAS, $tiket->status_pembayaran);
        $this->assertNotNull($tiket->waktu_keluar);
        $this->assertSame(8000, $tiket->total_biaya);
        $this->assertSame('Tersedia', $slot->status_slot);
        $this->assertFalse($sensor->status_deteksi);
        $this->assertDatabaseHas('pembayaran_parkir', [
            'tiket_parkir_id' => $tiket->id,
            'jumlah' => 8000,
            'status' => PembayaranParkir::STATUS_BERHASIL,
        ]);
    }

    public function test_pembayaran_gagal_tidak_melunasi_tiket_atau_mengosongkan_slot(): void
    {
        $pengendara = $this->buatUser('pengendara');
        [$tiket, $slot, $sensor] = $this->buatTiketAktif($pengendara);

        $this->actingAs($pengendara)
            ->post("/checkout-parkir/{$tiket->id}/bayar", ['hasil_simulasi' => 'gagal'])
            ->assertRedirect(route('checkout-parkir.index', ['kode_tiket' => $tiket->kode_tiket]));

        $tiket->refresh();
        $slot->refresh();
        $sensor->refresh();

        $this->assertSame(TiketParkir::STATUS_AKTIF, $tiket->status);
        $this->assertSame(TiketParkir::PEMBAYARAN_BELUM_LUNAS, $tiket->status_pembayaran);
        $this->assertSame('Terisi', $slot->status_slot);
        $this->assertTrue($sensor->status_deteksi);
        $this->assertDatabaseHas('pembayaran_parkir', [
            'tiket_parkir_id' => $tiket->id,
            'status' => PembayaranParkir::STATUS_GAGAL,
            'waktu_dibayar' => null,
        ]);
    }

    public function test_pengendara_tidak_dapat_memproses_tiket_milik_pengendara_lain(): void
    {
        $pemilik = $this->buatUser('pengendara');
        $penggunaLain = $this->buatUser('pengendara-lain');
        [$tiket] = $this->buatTiketAktif($pemilik);

        $this->actingAs($penggunaLain)
            ->post("/checkout-parkir/{$tiket->id}/bayar", ['hasil_simulasi' => 'berhasil'])
            ->assertNotFound();

        $this->assertDatabaseCount('pembayaran_parkir', 0);
    }

    public function test_demo_seeder_membuat_tiket_aktif_dan_mengubah_slotnya_saja(): void
    {
        $pengendara = User::create([
            'name' => 'Andi Pratama',
            'email' => 'user@gmail.com',
            'phone' => '089876543210',
            'plat_kendaraan' => 'D 1234 ABC',
            'role' => 'pengendara',
            'status_aktif' => true,
            'password' => 'password123',
        ]);
        $slot = SlotParkir::create([
            'kode_slot' => 'A-01',
            'tipe_slot' => 'Reguler',
            'lantai' => 'Lantai 1',
            'lokasi_zona' => 'Zona A',
            'tarif_per_jam' => 4000,
            'status_slot' => 'Tersedia',
        ]);
        $slotLain = SlotParkir::create([
            'kode_slot' => 'B-01',
            'tipe_slot' => 'Reguler',
            'lantai' => 'Lantai 1',
            'lokasi_zona' => 'Zona B',
            'tarif_per_jam' => 4000,
            'status_slot' => 'Direservasi',
        ]);
        SensorParkir::create([
            'slot_parkir_id' => $slot->id,
            'kode_sensor' => 'SNS-A01',
            'status_deteksi' => false,
            'status_perangkat' => 'Aktif',
            'waktu_update' => now(),
        ]);

        (new CheckoutDemoSeeder)->run();

        $this->assertDatabaseHas('tiket_parkir', [
            'kode_tiket' => 'DEMO-UC10-001',
            'user_id' => $pengendara->id,
            'status' => TiketParkir::STATUS_AKTIF,
        ]);
        $this->assertSame('Terisi', $slot->fresh()->status_slot);
        $this->assertSame('Direservasi', $slotLain->fresh()->status_slot);
    }

    private function buatUser(string $peran): User
    {
        $nomor = User::count() + 1;

        return User::create([
            'name' => $peran === 'petugas' ? 'Petugas Uji' : 'Pengendara Uji',
            'email' => "{$peran}{$nomor}@uji.test",
            'phone' => '0812345678'.str_pad((string) $nomor, 2, '0', STR_PAD_LEFT),
            'role' => $peran === 'petugas' ? 'petugas' : 'pengendara',
            'status_aktif' => true,
            'password' => 'password123',
        ]);
    }

    private function buatTiketAktif(User $pengendara): array
    {
        $slot = SlotParkir::create([
            'kode_slot' => 'A-01',
            'tipe_slot' => 'Reguler',
            'lantai' => 'Lantai 1',
            'lokasi_zona' => 'Zona A',
            'tarif_per_jam' => 4000,
            'status_slot' => 'Terisi',
        ]);
        $sensor = SensorParkir::create([
            'slot_parkir_id' => $slot->id,
            'kode_sensor' => 'SNS-A01',
            'status_deteksi' => true,
            'status_perangkat' => 'Aktif',
            'waktu_update' => now(),
        ]);
        $tiket = TiketParkir::create([
            'kode_tiket' => 'TKT-'.str_replace('@uji.test', '', $pengendara->email),
            'user_id' => $pengendara->id,
            'slot_parkir_id' => $slot->id,
            'plat_kendaraan' => 'D 1234 ABC',
            'waktu_masuk' => now()->subMinutes(61),
            'tarif_per_jam' => 4000,
            'total_biaya' => 0,
            'status' => TiketParkir::STATUS_AKTIF,
            'status_pembayaran' => TiketParkir::PEMBAYARAN_BELUM_LUNAS,
        ]);

        return [$tiket, $slot, $sensor];
    }
}
