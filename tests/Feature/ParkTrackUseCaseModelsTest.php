<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\CekDenda\Models\Denda;
use Modules\CekDenda\Models\PelanggaranParkir;
use Modules\CheckoutParkir\Models\PembayaranParkir;
use Modules\CheckoutParkir\Models\TiketParkir;
use Modules\KelolaDenda\Models\JenisPelanggaran;
use Modules\PembayaranDenda\Models\PembayaranDenda;
use Modules\SlotParkir\Models\SlotParkir;
use Tests\TestCase;

class ParkTrackUseCaseModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_uc10_tiket_parkir_menyimpan_transaksi_checkout(): void
    {
        $pengendara = $this->buatPengendara();
        $slot = SlotParkir::create([
            'kode_slot' => 'A-01',
            'tipe_slot' => 'Reguler',
            'lantai' => 'Lantai 1',
            'lokasi_zona' => 'Zona A',
            'tarif_per_jam' => 4000,
            'status_slot' => 'Terisi',
        ]);
        $tiket = TiketParkir::create([
            'kode_tiket' => 'TKT-001',
            'user_id' => $pengendara->id,
            'slot_parkir_id' => $slot->id,
            'plat_kendaraan' => 'D 1234 ABC',
            'waktu_masuk' => now()->subHour(),
            'tarif_per_jam' => 4000,
            'total_biaya' => 4000,
        ]);
        $pembayaran = $tiket->pembayaran()->create([
            'kode_transaksi' => 'TRX-PARKIR-001',
            'user_id' => $pengendara->id,
            'jumlah' => 4000,
            'status' => PembayaranParkir::STATUS_BERHASIL,
            'waktu_dibayar' => now(),
        ]);

        $this->assertSame($slot->id, $tiket->slotParkir->id);
        $this->assertSame($tiket->id, $pembayaran->tiketParkir->id);
        $this->assertSame(4000, $pembayaran->jumlah);
        $this->assertSame(PembayaranParkir::STATUS_BERHASIL, $tiket->pembayaran->first()->status);
    }

    public function test_uc11_menampilkan_riwayat_denda_milik_pengendara(): void
    {
        $pengendara = $this->buatPengendara();
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas@uji.test',
            'phone' => '081234567891',
            'role' => 'petugas',
            'status_aktif' => true,
            'password' => 'password123',
        ]);
        $jenis = $this->buatJenisPelanggaran($petugas);
        $pelanggaran = PelanggaranParkir::create([
            'user_id' => $pengendara->id,
            'jenis_pelanggaran_id' => $jenis->id,
            'nama_pelanggaran' => $jenis->nama,
            'waktu_terjadi' => now(),
        ]);
        $denda = Denda::create([
            'user_id' => $pengendara->id,
            'pelanggaran_parkir_id' => $pelanggaran->id,
            'jenis_pelanggaran_id' => $jenis->id,
            'dibuat_oleh_id' => $petugas->id,
            'nama_pelanggaran' => $jenis->nama,
            'nominal' => $jenis->nominal_denda,
            'status_pembayaran' => Denda::STATUS_BELUM_LUNAS,
            'waktu_dikeluarkan' => now(),
        ]);

        $daftarDenda = Denda::untukPengendara($pengendara->id)->get();

        $this->assertCount(1, $daftarDenda);
        $this->assertSame($denda->id, $daftarDenda->first()->id);
        $this->assertSame($pelanggaran->id, $denda->pelanggaranParkir->id);
        $this->assertSame(25000, $denda->nominal);
        $this->assertCount(1, Denda::untukPengendara($pengendara->id)->belumLunas()->get());
    }

    public function test_uc12_mencatat_hasil_simulasi_pembayaran_denda(): void
    {
        $pengendara = $this->buatPengendara();
        $denda = Denda::create([
            'user_id' => $pengendara->id,
            'nama_pelanggaran' => 'Parkir melebihi batas',
            'nominal' => 25000,
            'status_pembayaran' => Denda::STATUS_BELUM_LUNAS,
            'waktu_dikeluarkan' => now(),
        ]);

        $gagal = $denda->pembayaran()->create([
            'user_id' => $pengendara->id,
            'kode_transaksi' => 'TRX-DENDA-FAIL',
            'jumlah' => 25000,
            'status' => PembayaranDenda::STATUS_GAGAL,
        ]);
        $berhasil = $denda->pembayaran()->create([
            'user_id' => $pengendara->id,
            'kode_transaksi' => 'TRX-DENDA-OK',
            'jumlah' => 25000,
            'status' => PembayaranDenda::STATUS_BERHASIL,
            'waktu_dibayar' => now(),
        ]);

        $this->assertSame($denda->id, $gagal->denda->id);
        $this->assertSame(PembayaranDenda::STATUS_GAGAL, $gagal->status);
        $this->assertSame(PembayaranDenda::STATUS_BERHASIL, $berhasil->status);
        $this->assertCount(2, $denda->pembayaran);
    }

    public function test_uc14_perubahan_nominal_jenis_pelanggaran_tidak_mengubah_denda_lama(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'admin@uji.test',
            'phone' => '081234567892',
            'role' => 'petugas',
            'status_aktif' => true,
            'password' => 'password123',
        ]);
        $jenis = $this->buatJenisPelanggaran($petugas);
        $denda = Denda::create([
            'jenis_pelanggaran_id' => $jenis->id,
            'nama_pelanggaran' => $jenis->nama,
            'nominal' => $jenis->nominal_denda,
            'waktu_dikeluarkan' => now(),
        ]);

        $jenis->update(['nominal_denda' => 30000]);

        $this->assertSame(30000, $jenis->fresh()->nominal_denda);
        $this->assertSame(25000, $denda->fresh()->nominal);
        $this->assertSame($jenis->id, $denda->fresh()->jenisPelanggaran->id);
    }

    private function buatPengendara(): User
    {
        return User::create([
            'name' => 'Pengendara Uji',
            'email' => 'pengendara@uji.test',
            'phone' => '081234567890',
            'role' => 'pengendara',
            'status_aktif' => true,
            'password' => 'password123',
        ]);
    }

    private function buatJenisPelanggaran(User $petugas): JenisPelanggaran
    {
        return JenisPelanggaran::create([
            'nama' => 'Parkir melebihi batas',
            'deskripsi' => 'Pengendara melewati batas waktu parkir.',
            'nominal_denda' => 25000,
            'status_aktif' => true,
            'dibuat_oleh_id' => $petugas->id,
        ]);
    }
}
