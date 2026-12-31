<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_perhitungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perhitungan_id')
                ->constrained('perhitungans')
                ->cascadeOnDelete();
            $table->foreignId('alternatif_id')
                ->nullable()
                ->constrained('alternatifs')
                ->nullOnDelete();
            $table->string('kode_alternatif', 20);
            $table->string('nama_alternatif', 150);
            $table->decimal('d_positif', 18, 8);
            $table->decimal('d_negatif', 18, 8);
            $table->decimal('nilai_preferensi', 18, 8);
            $table->unsignedInteger('ranking');
            $table->string('status_rekomendasi', 100);
            $table->timestamps();

            $table->index(['perhitungan_id', 'ranking']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_perhitungans');
    }
};