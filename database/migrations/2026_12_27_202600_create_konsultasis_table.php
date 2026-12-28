
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemeriksaan_ibu_id')->nullable()
                ->constrained('pemeriksaan_ibu_hamil')
                ->cascadeOnDelete();

            $table->foreignId('pemeriksaan_balita_id')->nullable()
                ->constrained('pemeriksaan_balita')
                ->cascadeOnDelete();

            $table->foreignId('bidan_id')->constrained('users');
            $table->date('tanggal_konsultasi');
            $table->text('keluhan');
            $table->text('hasil_konsultasi')->nullable();
            $table->text('arahan')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
