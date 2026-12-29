<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengendara_bisa_registrasi_dan_diarahkan_ke_login(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@parktrack.com',
            'phone' => '081234567891',
            'plat_kendaraan' => 'd 4321 xyz',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success', 'Registrasi berhasil. Silakan masuk menggunakan akun Anda.');
        $this->assertGuest();

        $user = User::where('email', 'budi@parktrack.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(UserRole::Pengendara, $user->role);
        $this->assertTrue($user->status_aktif);
        $this->assertSame('D 4321 XYZ', $user->plat_kendaraan);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertNotSame('rahasia123', $user->password);
    }

    public function test_registrasi_menolak_email_duplikat_dan_konfirmasi_sandi_tidak_cocok(): void
    {
        User::create([
            'name' => 'User Lama',
            'email' => 'lama@parktrack.com',
            'phone' => '081299998888',
            'role' => UserRole::Pengendara,
            'status_aktif' => true,
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/register', [
            'name' => 'User Baru',
            'email' => 'lama@parktrack.com',
            'phone' => '081211112222',
            'password' => 'rahasia123',
            'password_confirmation' => 'berbeda123',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertSame(1, User::count());
    }

    public function test_pengendara_dan_petugas_bisa_login_dengan_email_atau_nomor_hp(): void
    {
        User::create([
            'name' => 'Pengendara Satu',
            'email' => 'user@parktrack.com',
            'phone' => '089876543210',
            'role' => UserRole::Pengendara,
            'status_aktif' => true,
            'password' => Hash::make('sandikuat1'),
        ]);

        User::create([
            'name' => 'Petugas Satu',
            'email' => 'petugas@parktrack.com',
            'phone' => '081234567890',
            'role' => UserRole::Petugas,
            'status_aktif' => true,
            'password' => Hash::make('sandipetugas1'),
        ]);

        $resPengendara = $this->post('/login', [
            'identifier' => '089876543210',
            'password' => 'sandikuat1',
        ]);
        $resPengendara->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isPengendara());

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $resPetugas = $this->post('/login', [
            'identifier' => 'petugas@parktrack.com',
            'password' => 'sandipetugas1',
        ]);
        $resPetugas->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isPetugas());
    }

    public function test_login_menolak_password_salah_dan_tidak_ada_backdoor(): void
    {
        User::create([
            'name' => 'Pengendara Aman',
            'email' => 'aman@parktrack.com',
            'phone' => '081255556666',
            'role' => UserRole::Pengendara,
            'status_aktif' => true,
            'password' => Hash::make('sandiasli999'),
        ]);

        foreach (['password', 'password123', 'admin123'] as $passwordPalsu) {
            $response = $this->post('/login', [
                'identifier' => 'aman@parktrack.com',
                'password' => $passwordPalsu,
            ]);

            $response->assertSessionHasErrors('identifier');
            $this->assertGuest();
        }
    }

    public function test_login_menolak_akun_nonaktif(): void
    {
        User::create([
            'name' => 'Akun Nonaktif',
            'email' => 'nonaktif@parktrack.com',
            'phone' => '081200000099',
            'role' => UserRole::Pengendara,
            'status_aktif' => false,
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'identifier' => 'nonaktif@parktrack.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('identifier');
        $this->assertGuest();
    }

    public function test_pengguna_bisa_memperbarui_profil_dan_upload_serta_hapus_foto(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Rina Wijaya',
            'email' => 'rina@parktrack.com',
            'phone' => '081234500001',
            'plat_kendaraan' => 'D 1111 RIN',
            'role' => UserRole::Pengendara,
            'status_aktif' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user)->get('/profil')->assertOk();

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $foto = UploadedFile::fake()->createWithContent('profil.png', $pngBytes);

        $this->actingAs($user)->post('/profil', [
            'name' => 'Rina Wijaya Baru',
            'phone' => '081234500099',
            'plat_kendaraan' => 'd 2222 abc',
            'foto_profil' => $foto,
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('Rina Wijaya Baru', $user->name);
        $this->assertSame('081234500099', $user->phone);
        $this->assertSame('D 2222 ABC', $user->plat_kendaraan);
        $this->assertNotNull($user->foto_profil);
        Storage::disk('public')->assertExists($user->foto_profil);

        $pathFoto = $user->foto_profil;

        $this->actingAs($user)->delete('/profil/foto')->assertRedirect();

        $user->refresh();
        $this->assertNull($user->foto_profil);
        Storage::disk('public')->assertMissing($pathFoto);
    }
}
