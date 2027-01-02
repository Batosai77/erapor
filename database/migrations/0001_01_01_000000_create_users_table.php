sae<?php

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
    Schema::create('users', function (Blueprint $table) {
        $table->id(); // Bertindak sebagai id (Primary Key)
        $table->string('username')->unique();
        $table->string('email')->unique();
        $table->enum('role', ['Admin', 'Guru']); // Sesuai rancangan Tabel 3.4
        $table->string('password');
        $table->boolean('is_active')->default(true);
        $table->timestamps(); 
        $table->rememberToken(); // Menghasilkan created_at dan updated_at
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
