<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan_balita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('sesi_pertemuan_id')->constrained('sesi_pertemuan');
            $table->foreignId('kader_id')->constrained('users');
            $table->date('tanggal_pemeriksaan');
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('tinggi_badan', 5, 2);
            $table->decimal('lingkar_lengan', 5, 2);
            $table->decimal('lingkar_kepala', 5, 2);
            $table->enum('cara_pengukuran', ['berdiri', 'terlentang']);
            $table->decimal('z_score_tb_u', 5, 2);
            $table->string('status_stunting', 30);
            $table->text('catatan')->nullable();
            $table->enum('status_review', [
                'menunggu_review',
                'selesai_ditinjau'
            ])->default('menunggu_review');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_balita');
    }
};
