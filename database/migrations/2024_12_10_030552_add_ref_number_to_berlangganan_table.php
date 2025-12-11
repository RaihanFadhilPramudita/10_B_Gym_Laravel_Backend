<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRefNumberToBerlanggananTable extends Migration
{
    public function up()
    {
        Schema::table('berlangganan', function (Blueprint $table) {
            $table->string('ref_number')->nullable()->after('payment_status');
            $table->string('payment_method')->nullable()->after('ref_number');
        });
    }

    public function down()
    {
        Schema::table('berlangganan', function (Blueprint $table) {
            $table->dropColumn('ref_number');
            $table->dropColumn('payment_method');
        });
    }
}