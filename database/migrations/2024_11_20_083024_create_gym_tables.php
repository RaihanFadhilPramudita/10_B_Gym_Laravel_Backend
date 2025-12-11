<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGymTables extends Migration
{
    public function up()
    {
        // Pelanggan table
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan'); // Primary key dengan nama id_pelanggan
            $table->string('nama_pelanggan');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('profile_picture')->nullable();
            $table->string('no_telepon');
            $table->text('alamat');
            $table->timestamps();
        });

        // Personal Trainer table
        Schema::create('personal_trainer', function (Blueprint $table) {
            $table->id('id_trainer'); // Primary key dengan nama id_trainer
            $table->string('nama_trainer');
            $table->text('pengalaman');
            $table->decimal('rating', 2, 1)->default(0.0);
            $table->timestamps();
        });

        // Layanan table
        Schema::create('layanan', function (Blueprint $table) {
            $table->id('id_layanan'); // Primary key dengan nama id_layanan
            $table->string('nama_layanan');
            $table->text('deskripsi');
            $table->decimal('harga', 10, 2);
            $table->enum('tipe_layanan', ['Personal Trainer', 'Alat', 'Kelas']);
            $table->timestamps();
        });

        // Kelas Olahraga table
        Schema::create('kelas_olahraga', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->unsignedBigInteger('id_pelanggan'); // Match dengan tipe data primary key
            $table->unsignedBigInteger('id_trainer'); // Match dengan tipe data primary key
            $table->string('nama_kelas');
            $table->dateTime('jadwal_kelas');
            $table->timestamps();

            // Definisi foreign key yang benar
            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
            
            $table->foreign('id_trainer')
                  ->references('id_trainer')
                  ->on('personal_trainer')
                  ->onDelete('cascade');
        });

        // Review table
        Schema::create('review', function (Blueprint $table) {
            $table->id('id_review');
            $table->unsignedBigInteger('id_layanan');
            $table->unsignedBigInteger('id_pelanggan');
            $table->decimal('rating', 2, 1);
            $table->text('komentar');
            $table->timestamps();

            $table->foreign('id_layanan')
                  ->references('id_layanan')
                  ->on('layanan')
                  ->onDelete('cascade');
            
            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
        });

        // Riwayat Pemesanan table
        Schema::create('riwayat_pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->unsignedBigInteger('id_layanan');
            $table->unsignedBigInteger('id_pelanggan');
            $table->dateTime('tanggal_pemesanan');
            $table->enum('status_pemesanan', ['lunas', 'pending', 'batal']);
            $table->timestamps();

            $table->foreign('id_layanan')
                  ->references('id_layanan')
                  ->on('layanan')
                  ->onDelete('cascade');
            
            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
        });

        // Berlangganan table
        Schema::create('berlangganan', function (Blueprint $table) {
            $table->id('id_langganan');
            $table->unsignedBigInteger('id_pelanggan');
            $table->string('nama_pelanggan');
            $table->string('email');
            $table->string('no_telepon');
            $table->string('nama_langganan');
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
        });

        // Pembayaran table
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('id_pemesanan');
            $table->string('metode_pembayaran');
            $table->dateTime('tanggal_pembayaran');
            $table->decimal('jumlah', 10, 2);
            $table->string('status_pembayaran');
            $table->timestamps();

            $table->foreign('id_pemesanan')
                  ->references('id_pemesanan')
                  ->on('riwayat_pemesanan')
                  ->onDelete('cascade');
        });

        // Alat Gym table
        Schema::create('alat_gym', function (Blueprint $table) {
            $table->id('id_alat');
            $table->string('nama_alat');
            $table->text('keterangan');
            $table->timestamps();
        });

        // Pivot table untuk relasi many-to-many Pelanggan-Layanan
        Schema::create('layanan_pelanggan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_layanan');
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
            
            $table->foreign('id_layanan')
                  ->references('id_layanan')
                  ->on('layanan')
                  ->onDelete('cascade');

            $table->primary(['id_pelanggan', 'id_layanan']);
        });

        // Pivot table untuk relasi many-to-many Pelanggan-Alat Gym
        Schema::create('alat_gym_pelanggan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_alat');
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
            
            $table->foreign('id_alat')
                  ->references('id_alat')
                  ->on('alat_gym')
                  ->onDelete('cascade');

            $table->primary(['id_pelanggan', 'id_alat']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('alat_gym_pelanggan');
        Schema::dropIfExists('layanan_pelanggan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('berlangganan');
        Schema::dropIfExists('riwayat_pemesanan');
        Schema::dropIfExists('review');
        Schema::dropIfExists('kelas_olahraga');
        Schema::dropIfExists('alat_gym');
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('personal_trainer');
        Schema::dropIfExists('pelanggan');
    }
}