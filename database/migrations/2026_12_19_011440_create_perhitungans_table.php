<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perhitungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('judul', 200);
            $table->text('catatan')->nullable();
            $table->unsignedInteger('jumlah_alternatif')->default(0);
            $table->unsignedInteger('jumlah_kriteria')->default(0);
            $table->longText('snapshot_json');
            $table->timestamp('dihitung_pada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perhitungans');
    }
};