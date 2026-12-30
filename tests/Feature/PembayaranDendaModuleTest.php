<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Modules\CekDenda\Models\Denda;
use Modules\PembayaranDenda\Models\PembayaranDenda;
use Tests\TestCase;

class PembayaranDendaModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengendara_dapat_membuka_hanya_tagihan_miliknya(): void
    {
        $pemilik = $this->buatUser('pemilik@uji.test', 'pengendara');
        $orangLain = $this->buatUser('lain@uji.test', 'pengendara');
        $dendaPemilik = $this->buatDenda($pemilik);
        $dendaOrangLain = $this->buatDenda($orangLain);

        $this->actingAs($pemilik)
            ->get("/pembayaran-denda/{$dendaPemilik->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('PembayaranDenda::Show', false)
                ->where('denda.id', $dendaPemilik->id)
                ->where('denda.status_pembayaran', Denda::STATUS_BELUM_LUNAS)
                ->where('simulasiAktif', true)
            );

        $this->actingAs($pemilik)
            ->get("/pembayaran-denda/{$dendaOrangLain->id}")
            ->assertNotFound();
    }

    public function test_pembayaran_berhasil_melunasi_denda_dan_menghasilkan_bukti(): void
    {
        $pengendara = $this->buatUser('pengendara@uji.test', 'pengendara');
        $denda = $this->buatDenda($pengendara);

        $this->actingAs($pengendara)
            ->post("/pembayaran-denda/{$denda->id}/bayar", ['hasil_simulasi' => 'berhasil'])
            ->assertRedirect(route('pembayaran-denda.show', $denda->id))
            ->assertSessionHas('success');

        $denda->refresh();
        $transaksi = $denda->pembayaran()->firstOrFail();

        $this->assertSame(Denda::STATUS_LUNAS, $denda->status_pembayaran);
        $this->assertNotNull($denda->waktu_dibayar);
        $this->assertSame(25000, $transaksi->jumlah);
        $this->assertSame(PembayaranDenda::STATUS_BERHASIL, $transaksi->status);

        $this->actingAs($pengendara)
            ->get("/pembayaran-denda/{$denda->id}")
            ->assertInertia(fn (Assert $page) => $page
                ->component('PembayaranDenda::Show', false)
                ->where('denda.status_pembayaran', Denda::STATUS_LUNAS)
                ->where('buktiLunas.kode_transaksi', $transaksi->kode_transaksi)
                ->where('buktiLunas.jumlah', 25000)
            );
    }

    public function test_pembayaran_gagal_mencatat_percobaan_tanpa_mengubah_status_denda(): void
    {
        $pengendara = $this->buatUser('pengendara@uji.test', 'pengendara');
        $denda = $this->buatDenda($pengendara);

        $this->actingAs($pengendara)
            ->post("/pembayaran-denda/{$denda->id}/bayar", ['hasil_simulasi' => 'gagal'])
            ->assertRedirect(route('pembayaran-denda.show', $denda->id))
            ->assertSessionHas('error');

        $this->assertSame(Denda::STATUS_BELUM_LUNAS, $denda->fresh()->status_pembayaran);
        $this->assertNull($denda->fresh()->waktu_dibayar);
        $this->assertDatabaseHas('pembayaran_denda', [
            'denda_id' => $denda->id,
            'status' => PembayaranDenda::STATUS_GAGAL,
            'waktu_dibayar' => null,
        ]);
    }

    public function test_tagihan_lunas_tidak_dapat_dibayar_ulang(): void
    {
        $pengendara = $this->buatUser('pengendara@uji.test', 'pengendara');
        $denda = $this->buatDenda($pengendara, Denda::STATUS_LUNAS);

        $this->actingAs($pengendara)
            ->from("/pembayaran-denda/{$denda->id}")
            ->post("/pembayaran-denda/{$denda->id}/bayar", ['hasil_simulasi' => 'berhasil'])
            ->assertRedirect("/pembayaran-denda/{$denda->id}")
            ->assertSessionHasErrors('denda');

        $this->assertDatabaseCount('pembayaran_denda', 0);
    }

    public function test_petugas_tidak_dapat_membayar_denda_pengendara(): void
    {
        $petugas = $this->buatUser('petugas@uji.test', 'petugas');
        $pemilik = $this->buatUser('pemilik@uji.test', 'pengendara');
        $denda = $this->buatDenda($pemilik);

        $this->actingAs($petugas)
            ->get("/pembayaran-denda/{$denda->id}")
            ->assertForbidden();
    }

    private function buatUser(string $email, string $role): User
    {
        return User::create([
            'name' => ucfirst($role).' Uji',
            'email' => $email,
            'phone' => '08123456789'.User::count(),
            'role' => $role,
            'status_aktif' => true,
            'password' => 'password123',
        ]);
    }

    private function buatDenda(User $user, string $status = Denda::STATUS_BELUM_LUNAS): Denda
    {
        return Denda::create([
            'user_id' => $user->id,
            'nama_pelanggaran' => 'Parkir melebihi batas',
            'nominal' => 25000,
            'status_pembayaran' => $status,
            'waktu_dikeluarkan' => now(),
            'waktu_dibayar' => $status === Denda::STATUS_LUNAS ? now() : null,
        ]);
    }
}
