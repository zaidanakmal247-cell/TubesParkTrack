<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_denda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('denda_id')->constrained('denda')->restrictOnDelete();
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
        Schema::dropIfExists('pembayaran_denda');
    }
};
