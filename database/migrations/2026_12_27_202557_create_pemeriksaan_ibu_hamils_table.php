
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan_ibu_hamil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ibu_id')->constrained('ibu');
            $table->foreignId('sesi_pertemuan_id')->constrained('sesi_pertemuan');
            $table->foreignId('kader_id')->constrained('users');
            $table->date('tanggal_pemeriksaan');
            $table->unsignedTinyInteger('usia_kehamilan');
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('lila', 5, 2);
            $table->string('tekanan_darah', 20);
            $table->decimal('hb', 4, 2);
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
        Schema::dropIfExists('pemeriksaan_ibu_hamil');
    }
};
