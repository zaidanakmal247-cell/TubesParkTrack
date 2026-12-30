<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Modules\CekDenda\Models\Denda;
use Tests\TestCase;

class CekDendaModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengendara_hanya_melihat_riwayat_denda_miliknya(): void
    {
        $pengendara = $this->buatUser('pengendara@uji.test', 'pengendara');
        $pengendaraLain = $this->buatUser('pengendara-lain@uji.test', 'pengendara');

        $this->buatDenda($pengendara, 'Parkir di zona terlarang', 10000, Denda::STATUS_LUNAS);
        $this->buatDenda($pengendara, 'Parkir melebihi batas', 25000, Denda::STATUS_BELUM_LUNAS);
        $this->buatDenda($pengendaraLain, 'Denda milik orang lain', 50000, Denda::STATUS_BELUM_LUNAS);

        $this->actingAs($pengendara)
            ->get('/denda-pelanggaran')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('CekDenda::Index', false)
                ->where('ringkasan.total', 2)
                ->where('ringkasan.belum_lunas', 1)
                ->where('ringkasan.lunas', 1)
                ->where('ringkasan.nominal_belum_lunas', 25000)
                ->has('dendas.data', 2)
                ->where('dendas.data.0.nama_pelanggaran', 'Parkir melebihi batas')
                ->where('dendas.data.0.status_pembayaran', Denda::STATUS_BELUM_LUNAS)
                ->where('dendas.data.1.nama_pelanggaran', 'Parkir di zona terlarang')
            );
    }

    public function test_halaman_menampilkan_keadaan_kosong_jika_pengendara_belum_memiliki_denda(): void
    {
        $pengendara = $this->buatUser('pengendara@uji.test', 'pengendara');

        $this->actingAs($pengendara)
            ->get('/denda-pelanggaran')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('CekDenda::Index', false)
                ->where('ringkasan.total', 0)
                ->where('ringkasan.belum_lunas', 0)
                ->where('ringkasan.lunas', 0)
                ->where('ringkasan.nominal_belum_lunas', 0)
                ->has('dendas.data', 0)
            );
    }

    public function test_petugas_tidak_dapat_mengakses_riwayat_denda_pengendara(): void
    {
        $petugas = $this->buatUser('petugas@uji.test', 'petugas');

        $this->actingAs($petugas)->get('/denda-pelanggaran')->assertForbidden();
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

    private function buatDenda(User $user, string $nama, int $nominal, string $status): Denda
    {
        return Denda::create([
            'user_id' => $user->id,
            'nama_pelanggaran' => $nama,
            'nominal' => $nominal,
            'status_pembayaran' => $status,
            'waktu_dikeluarkan' => now(),
            'waktu_dibayar' => $status === Denda::STATUS_LUNAS ? now() : null,
        ]);
    }
}
