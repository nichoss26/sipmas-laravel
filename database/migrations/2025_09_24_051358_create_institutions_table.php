<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis', ['kementerian', 'lembaga', 'pemkab', 'pemprov']);
            $table->string('logo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('response_count')->default(0); // Jumlah respon
            $table->integer('active_monthly')->default(0); // Aktif bulan ini
            $table->integer('total_instances')->default(0); // Total instansi
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('institutions');
    }
};