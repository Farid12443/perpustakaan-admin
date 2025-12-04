<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportBukuTable extends Migration
{
    public function up()
    {
        Schema::create('tb_reportbuku', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->unsignedBigInteger('report_id');
            $table->unsignedBigInteger('buku_id');

            // Jika mau simpan jumlah buku per item
            $table->integer('jumlah')->default(1);

            $table->timestamps();

            // Relasi
            $table->foreign('report_id')
                ->references('id')->on('tb_reports')
                ->onDelete('cascade');

            $table->foreign('buku_id')
                ->references('id')->on('tb_databuku')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tb_reportbuku');
    }
}
