<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voucher_diskon', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->enum('jenis', ['persen', 'nominal']);
            $table->unsignedInteger('nilai_diskon');
            $table->unsignedInteger('minimum_spend')->default(0);
            $table->date('berlaku');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            // tidak ada timestamps(), karena model memakai $timestamps = false
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_diskon');
    }
};