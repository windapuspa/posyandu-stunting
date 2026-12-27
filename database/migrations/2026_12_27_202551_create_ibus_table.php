<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ibu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users');
            $table->string('nama', 100);
            $table->string('nik', 16)->unique();
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('no_hp', 15);
            $table->date('tanggal_hpht')->nullable();
            $table->boolean('status_kehamilan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ibu');
    }
};
