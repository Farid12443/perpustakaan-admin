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
        Schema::create('tb_anggota', function (Blueprint $table) {
            $table->id();
            $table->string('id_anggota', 10)->unique();
            $table->string('nama_anggota');
            $table->string('email');
            $table->string('no_hp');
            $table->string('alamat');
            $table->enum('status', ['aktif', 'nonaktif']);
            $table->unsignedInteger('total_pinjam')->default(0);
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_anggota');
    }
};
