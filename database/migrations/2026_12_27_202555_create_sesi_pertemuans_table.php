<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_pertemuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dibuat_oleh')->constrained('users');
            $table->string('nama_sesi', 100);
            $table->date('tanggal_pertemuan');
            $table->enum('jenis_pemeriksaan', [
                'ibu_hamil',
                'balita',
                'keduanya'
            ]);
            $table->text('keterangan')->nullable();
            $table->enum('status_sesi', [
                'direncanakan',
                'berlangsung',
                'selesai'
            ])->default('direncanakan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_pertemuan');
    }
};
