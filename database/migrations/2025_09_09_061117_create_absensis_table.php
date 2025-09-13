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
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid'); // UID RFID
            $table->string('nama'); // Nama siswa
            $table->date('date'); // Tanggal absensi
            $table->time('jam_masuk')->nullable(); // jam check-in
            $table->time('jam_pulang')->nullable(); // jam check-out
            $table->enum('status_masuk', ['hadir', 'telat', 'alpha'])->default('alpha');
            $table->enum('status_pulang', ['hadir', 'telat', 'alpha'])->default('alpha');
            $table->string('keterangan')->nullable(); // Sakit/Izin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
