# ParkTrack — Base Proyek HMVC (Laravel 12 + Vue 3 + PostgreSQL-Ready)

Proyek ini adalah base aplikasi web **ParkTrack** (Sistem Pengarahan dan Reservasi Lahan Parkir Cerdas secara Real-Time) dengan arsitektur **HMVC** menggunakan `nwidart/laravel-modules`, **Inertia.js**, **Vue 3** (`<script setup>` JavaScript biasa), dan **Tailwind CSS v4**.

## Pembagian Tugas Kelompok 6

| Anggota | NIM | Modul / Use Case | Status |
| :--- | :--- | :--- | :--- |
| **Mohamad Rifki Aunur Rahman** | 707012530008 | `Modules/Auth` (UC-01, UC-02), `Modules/SlotParkir` (UC-03), `Modules/SensorParkir` (UC-09) | **Selesai** |
| **Vanny Dwi Akhilla Putri** | 707012500045 | Reservasi, Tiket QR, Check-in QR, Detail Akun (UC-04, UC-05, UC-06, UC-16) | Siap ditambah |
| **Danny Iqbal Putra Ramadan** | 707012500051 | Check-in Non-Reservasi, Layar Gerbang, Pengaduan (UC-07, UC-08, UC-13, UC-15) | Siap ditambah |
| **Akmal Zaidan** | 707012500043 | Check-out & Bayar, Denda Pelanggaran (UC-10, UC-11, UC-12, UC-14) | Siap ditambah |

## Akun Awal (Seeder)

Semua akun awal memakai kata sandi `password123`:

- **Petugas**: `admin@parktrack.com` (HP: `081234567890`)
- **Pengendara**: `user@gmail.com` (HP: `089876543210`)
- **Pengendara (Rifki)**: `rifki@parktrack.com` (HP: `081270701253`)

## Cara Menjalankan Proyek (Lokal SQLite)

```bash
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

## Cara Pindah ke Database PostgreSQL

1. Pastikan PostgreSQL sudah terpasang dan database `db_parktrack` sudah dibuat.
2. Aktifkan ekstensi di `php.ini` (hapus tanda `;`):
   - `extension=pdo_pgsql`
   - `extension=pgsql`
3. Salin konfigurasi PostgreSQL dari `.env.example` ke `.env`, lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD`.
4. Jalankan migrasi dan seeder:

```bash
php artisan migrate:fresh --seed
```

Semua migrasi sudah dibuat kompatibel dengan PostgreSQL (tanpa tipe `ENUM` MySQL atau `->after()`), dan pencarian teks memakai `LOWER(...) LIKE ?`.

## Panduan Untuk 3 Rekan Tim (Menambah Modul HMVC Baru)

1. Buat modul baru, misalnya `Reservasi`:

```bash
php artisan module:make Reservasi
```

2. Tambahkan autoload modul otomatis sudah aktif lewat `merge-plugin` di `composer.json`. Jalankan `composer dump-autoload` setelah membuat modul baru.
3. Simpan halaman Vue modul di `Modules/NamaModul/resources/js/pages/NamaHalaman.vue`.
4. Panggil dari controller dengan format `Inertia::render('NamaModul::NamaHalaman', $data)`.
5. Daftarkan tautan menu baru di array `menuItems` pada `resources/js/layouts/AppLayout.vue`.
6. Gunakan middleware `role:petugas` atau `role:pengendara` untuk membatasi akses route sesuai peran.

## Dokumentasi API Sensor Parkir (UC-09)

Semua endpoint API sensor wajib menyertakan header `X-Sensor-Key` (sesuai nilai `SENSOR_API_KEY` di `.env`).

### 1. Kirim Sinyal Deteksi Kendaraan

- Method & URL: `POST /api/sensor/update`
- Header: `Content-Type: application/json`, `X-Sensor-Key: parktrack-sensor-2026`
- Contoh body:

```json
{
    "kode_sensor": "SNS-A01",
    "kendaraan_terdeteksi": true
}
```

### 2. Laporkan Gangguan Sensor

- Method & URL: `POST /api/sensor/report-error`
- Header: `Content-Type: application/json`, `X-Sensor-Key: parktrack-sensor-2026`
- Contoh body:

```json
{
    "kode_sensor": "SNS-A01",
    "keterangan": "Sinyal sensor timeout"
}
```
