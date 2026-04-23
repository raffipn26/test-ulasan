<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ulasan_produks', function (Blueprint $table) {
            $table->id();
            $table->string('IDpesanan');
            $table->string('customerID');
            $table->string('nama');
            $table->string('namaproduk');
            $table->string('foto')->nullable();
            $table->text('isi_ulasan');
            $table->integer('rating')->default(5);
            $table->unsignedBigInteger('product_id');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('ulasan_produks');
    }
};