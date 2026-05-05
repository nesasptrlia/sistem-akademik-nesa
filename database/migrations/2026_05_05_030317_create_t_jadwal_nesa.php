<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('t_jadwal_nesa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('t_kelas_nesa')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('t_guru_nesa')->cascadeOnDelete();
            $table->foreignId('pelajaran_id')->constrained('t_pelajaran_nesa')->cascadeOnDelete();
            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_jadwal_nesa');
    }
};
