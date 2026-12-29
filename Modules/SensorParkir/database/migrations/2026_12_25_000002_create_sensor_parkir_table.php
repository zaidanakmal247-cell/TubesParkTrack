<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_parkir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slot_parkir_id')
                ->unique()
                ->constrained('slot_parkir')
                ->cascadeOnDelete();
            $table->string('kode_sensor', 30)->unique();
            $table->boolean('status_deteksi')->default(false);
            $table->string('status_perangkat', 20)->default('Aktif');
            $table->timestamp('waktu_update')->nullable();
            $table->timestamps();

            $table->index('status_perangkat');
        });

        Schema::create('sensor_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sensor_parkir_id')
                ->nullable()
                ->constrained('sensor_parkir')
                ->nullOnDelete();
            $table->string('kode_sensor_input', 50);
            $table->boolean('status_deteksi')->nullable();
            $table->string('hasil', 30);
            $table->string('pesan', 255);
            $table->timestamp('created_at')->useCurrent();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
        Schema::dropIfExists('sensor_parkir');
    }
};
