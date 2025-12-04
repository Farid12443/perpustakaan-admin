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
        Schema::create('tb_reports', function (Blueprint $table) {
            $table->id();
            // foreign key ke tabel anggota
            $table->foreignId('anggota_id')->constrained('tb_anggota')->onDelete('cascade');
            $table->string('nama_anggota');
            $table->timestamp('tanggal_pinjam');
            $table->timestamp('tanggal_kembali')->nullable();
            $table->integer('total_pinjam');
            $table->bigInteger('denda')->nullable()->default(0);
            $table->string('status');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_reports');
    }
};
