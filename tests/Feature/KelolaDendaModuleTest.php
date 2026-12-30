<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Modules\CekDenda\Models\Denda;
use Modules\KelolaDenda\Models\JenisPelanggaran;
use Tests\TestCase;

class KelolaDendaModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_dapat_menambah_mengubah_dan_mencari_jenis_pelanggaran(): void
    {
        $petugas = $this->buatUser('petugas@uji.test', 'petugas');

        $this->actingAs($petugas)
            ->get('/kelola-denda')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('KelolaDenda::Index', false)
                ->where('summary.total', 0)
                ->has('jenisPelanggaran.data', 0)
            );

        $this->actingAs($petugas)
            ->post('/kelola-denda', [
                'nama' => ' Parkir melanggar marka ',
                'deskripsi' => 'Kendaraan parkir melewati garis.',
                'nominal_denda' => 25000,
                'status_aktif' => true,
            ])
            ->assertRedirect(route('kelola-denda.index'));

        $jenis = JenisPelanggaran::firstOrFail();
        $this->assertSame('Parkir melanggar marka', $jenis->nama);
        $this->assertSame($petugas->id, $jenis->dibuat_oleh_id);

        $dendaLama = Denda::create([
            'user_id' => $this->buatUser('pengendara@uji.test', 'pengendara')->id,
            'jenis_pelanggaran_id' => $jenis->id,
            'nama_pelanggaran' => $jenis->nama,
            'nominal' => $jenis->nominal_denda,
            'waktu_dikeluarkan' => now(),
        ]);

        $this->actingAs($petugas)
            ->put("/kelola-denda/{$jenis->id}", [
                'nama' => 'Parkir melanggar marka',
                'deskripsi' => 'Deskripsi diperbarui.',
                'nominal_denda' => 30000,
                'status_aktif' => true,
            ])
            ->assertRedirect(route('kelola-denda.index'));

        $this->assertSame(30000, $jenis->fresh()->nominal_denda);
        $this->assertSame(25000, $dendaLama->fresh()->nominal);

        $this->actingAs($petugas)
            ->get('/kelola-denda?search=marka&status=aktif')
            ->assertInertia(fn (Assert $page) => $page
                ->where('filters.search', 'marka')
                ->where('filters.status', 'aktif')
                ->where('jenisPelanggaran.data.0.nama', 'Parkir melanggar marka')
            );
    }

    public function test_nama_jenis_harus_unik_dan_nominal_positif(): void
    {
        $petugas = $this->buatUser('petugas@uji.test', 'petugas');
        JenisPelanggaran::create([
            'nama' => 'Parkir melanggar marka',
            'nominal_denda' => 25000,
            'status_aktif' => true,
            'dibuat_oleh_id' => $petugas->id,
        ]);

        $this->actingAs($petugas)
            ->from('/kelola-denda/create')
            ->post('/kelola-denda', [
                'nama' => 'Parkir melanggar marka',
                'deskripsi' => '',
                'nominal_denda' => 0,
                'status_aktif' => true,
            ])
            ->assertRedirect('/kelola-denda/create')
            ->assertSessionHasErrors(['nama', 'nominal_denda']);

        $this->assertDatabaseCount('jenis_pelanggaran', 1);
    }

    public function test_jenis_dapat_dinonaktifkan_dan_diaktifkan_tanpa_dihapus(): void
    {
        $petugas = $this->buatUser('petugas@uji.test', 'petugas');
        $jenis = JenisPelanggaran::create([
            'nama' => 'Parkir melanggar marka',
            'nominal_denda' => 25000,
            'status_aktif' => true,
            'dibuat_oleh_id' => $petugas->id,
        ]);

        $this->actingAs($petugas)
            ->patch("/kelola-denda/{$jenis->id}/status", ['status_aktif' => false])
            ->assertRedirect();

        $this->assertFalse($jenis->fresh()->status_aktif);

        $this->actingAs($petugas)
            ->get('/kelola-denda?status=aktif')
            ->assertInertia(fn (Assert $page) => $page
                ->where('summary.nonaktif', 1)
                ->has('jenisPelanggaran.data', 0)
            );

        $this->actingAs($petugas)
            ->patch("/kelola-denda/{$jenis->id}/status", ['status_aktif' => true])
            ->assertRedirect();

        $this->assertDatabaseHas('jenis_pelanggaran', [
            'id' => $jenis->id,
            'status_aktif' => true,
        ]);
    }

    public function test_pengendara_tidak_dapat_mengelola_jenis_pelanggaran(): void
    {
        $pengendara = $this->buatUser('pengendara@uji.test', 'pengendara');

        $this->actingAs($pengendara)
            ->get('/kelola-denda')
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
}
