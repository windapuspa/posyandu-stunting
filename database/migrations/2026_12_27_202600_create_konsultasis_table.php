
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemeriksaan_ibu_id')
                ->nullable()
                ->constrained('pemeriksaan_ibu_hamil');

            $table->foreignId('pemeriksaan_balita_id')
                ->nullable()
                ->constrained('pemeriksaan_balita');

            $table->foreignId('bidan_id')->constrained('users');
            $table->date('tanggal_konsultasi');
            $table->text('keluhan')->nullable();
            $table->text('hasil_konsultasi');
            $table->text('arahan');
            $table->text('tindak_lanjut')->nullable();
            $table->timestamps();
        });

        DB::statement("
            ALTER TABLE konsultasi
            ADD CONSTRAINT chk_konsultasi_pemeriksaan
            CHECK (
                (pemeriksaan_ibu_id IS NOT NULL AND pemeriksaan_balita_id IS NULL)
                OR
                (pemeriksaan_ibu_id IS NULL AND pemeriksaan_balita_id IS NOT NULL)
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
