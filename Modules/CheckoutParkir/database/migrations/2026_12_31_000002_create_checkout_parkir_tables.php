<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiket_parkir', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 50)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('slot_parkir_id')->nullable()->constrained('slot_parkir')->nullOnDelete();
            $table->string('plat_kendaraan', 20);
            $table->timestamp('waktu_masuk');
            $table->timestamp('waktu_keluar')->nullable();
            $table->unsignedBigInteger('tarif_per_jam');
            $table->unsignedBigInteger('total_biaya')->default(0);
            $table->string('status', 20)->default('aktif');
            $table->string('status_pembayaran', 20)->default('belum_lunas');
            $table->timestamps();

            $table->index(['user_id', 'status_pembayaran']);
            $table->index(['slot_parkir_id', 'status']);
        });

        Schema::create('pembayaran_parkir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tiket_parkir_id')->constrained('tiket_parkir')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kode_transaksi', 80)->unique();
            $table->unsignedBigInteger('jumlah');
            $table->string('metode_pembayaran', 40)->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->timestamp('waktu_dibayar')->nullable();
            $table->string('referensi_gateway', 100)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_parkir');
        Schema::dropIfExists('tiket_parkir');
    }
};
