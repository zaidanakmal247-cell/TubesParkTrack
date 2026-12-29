<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slot_parkir', function (Blueprint $table) {
            $table->id();
            $table->string('kode_slot', 20)->unique();
            $table->string('tipe_slot', 20);
            $table->string('lantai', 30);
            $table->string('lokasi_zona', 60);
            $table->unsignedInteger('tarif_per_jam');
            $table->string('status_slot', 20)->default('Tersedia');
            $table->boolean('perlu_cek_sensor')->default(false);
            $table->timestamps();

            $table->index('tipe_slot');
            $table->index('status_slot');
            $table->index('perlu_cek_sensor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slot_parkir');
    }
};
