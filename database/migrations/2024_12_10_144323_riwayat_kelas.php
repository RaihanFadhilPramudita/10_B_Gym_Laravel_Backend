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
        Schema::create('riwayat_kelas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_kelas');
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_trainer');
            $table->string('nama_kelas');
            $table->dateTime('tanggal_selesai');
            $table->timestamps();
       
            $table->foreign('id_kelas')
                  ->references('id_kelas')
                  ->on('kelas_olahraga')
                  ->onDelete('cascade');
                  
            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
                  
            $table->foreign('id_trainer')
                  ->references('id_trainer')
                  ->on('personal_trainer')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_kelas');
    }
};