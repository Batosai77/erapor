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
    Schema::create('santris', function (Blueprint $table) {
        $table->id('id_santri'); // Primary Key sesuai rancangan Bab III Anda
        $table->string('nik', 20)->unique()->nullable();
        $table->string('nis', 20)->unique()->nullable();
        $table->string('nama_santri');
        $table->string('tempat_lahir', 255);
        $table->date('tanggal_lahir');
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->string('nama_orang_tua');
        $table->date('tanggal_masuk');
        // Foreign Key relasi ke tabel Kelas
        $table->foreignId('kelas_id')->constrained('kelases')->onDelete('cascade');
        $table->text('alamat');
        $table->enum('status_aktif', ['Aktif', 'Lulus', 'Keluar'])->default('Aktif');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santris');
    }
};
