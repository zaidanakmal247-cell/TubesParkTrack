<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggaran_parkir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tiket_parkir_id')->nullable()->constrained('tiket_parkir')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('jenis_pelanggaran_id')
                ->nullable()
                ->constrained('jenis_pelanggaran')
                ->nullOnDelete();
            $table->string('nama_pelanggaran', 100);
            $table->text('keterangan')->nullable();
            $table->timestamp('waktu_terjadi');
            $table->timestamps();

            $table->index(['user_id', 'waktu_terjadi']);
        });

        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tiket_parkir_id')->nullable()->constrained('tiket_parkir')->nullOnDelete();
            $table->foreignId('pelanggaran_parkir_id')
                ->nullable()
                ->unique()
                ->constrained('pelanggaran_parkir')
                ->nullOnDelete();
            $table->foreignId('jenis_pelanggaran_id')
                ->nullable()
                ->constrained('jenis_pelanggaran')
                ->nullOnDelete();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pelanggaran', 100);
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('nominal');
            $table->string('status_pembayaran', 20)->default('belum_lunas');
            $table->timestamp('waktu_dikeluarkan');
            $table->timestamp('jatuh_tempo')->nullable();
            $table->timestamp('waktu_dibayar')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status_pembayaran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('denda');
        Schema::dropIfExists('pelanggaran_parkir');
    }
};
