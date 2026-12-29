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
    Schema::create('nilai_iqra', function (Blueprint $table) {
        $table->id('id_iqra'); // Primary Key sesuai Bab III Anda
        // Foreign Keys relasi ke Santri, Guru (Users), dan Semester
        $table->foreignId('santri_id')->constrained('santris', 'id_santri')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('semester_id')->constrained('semesters')->onDelete('cascade');
        $table->string('jilid'); // Jilid Iqra (1-6) atau Al-Qur'an
        $table->string('halaman');
        $table->text('catatan_keterangan')->nullable();
        $table->date('tanggal_input');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_iqras');
    }
};
