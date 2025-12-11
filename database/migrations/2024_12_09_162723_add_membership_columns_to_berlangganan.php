<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMembershipColumnsToBerlangganan extends Migration
{
    public function up()
    {
        // Tambah kolom baru ke tabel berlangganan yang sudah ada
        Schema::table('berlangganan', function (Blueprint $table) {
            $table->enum('membership_type', ['Basic', 'Premium', 'VIP'])->after('nama_langganan');
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->decimal('price', 10, 2)->nullable();
            $table->string('payment_status')->default('pending');
        });

        // Buat tabel baru untuk membership_benefits
        Schema::create('membership_benefits', function (Blueprint $table) {
            $table->id();
            $table->enum('membership_type', ['Basic', 'Premium', 'VIP']);
            $table->string('benefit_name');
            $table->text('benefit_description');
            $table->timestamps();
        });

        // Buat tabel baru untuk membership_history
        Schema::create('membership_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pelanggan');
            $table->enum('membership_type', ['Basic', 'Premium', 'VIP']);
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('status');
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('membership_history');
        Schema::dropIfExists('membership_benefits');
        
        Schema::table('berlangganan', function (Blueprint $table) {
            $table->dropColumn([
                'membership_type',
                'start_date',
                'end_date',
                'is_active',
                'price',
                'payment_status'
            ]);
        });
    }
}