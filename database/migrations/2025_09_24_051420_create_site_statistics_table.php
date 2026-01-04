<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('site_statistics', function (Blueprint $table) {
            $table->id();
            $table->integer('total_laporan')->default(0);
            $table->integer('laporan_selesai')->default(0);
            $table->integer('total_pengguna')->default(0);
            $table->integer('total_instansi')->default(0);
            $table->decimal('average_response_time', 5, 2)->default(0);
            $table->decimal('user_satisfaction', 5, 2)->default(0);
            $table->decimal('efficiency_rate', 5, 2)->default(0);
            $table->date('stat_date')->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('site_statistics');
    }
};