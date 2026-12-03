<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pelanggan_dan_alamat', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 50);
            $table->string('no_hp', 20);
            $table->string('jenis_kelamin', 20);
            $table->text('alamat_pengiriman');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pelanggan_dan_alamat');
    }
};  