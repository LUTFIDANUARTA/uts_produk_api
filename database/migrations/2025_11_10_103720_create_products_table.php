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
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // id INT(11), PK, AI 
            $table->string('nama_produk', 150); // nama_produk VARCHAR(150) 
            $table->text('deskripsi'); // deskripsi TEXT 
            $table->integer('stok'); // stok INT(11) 
            $table->decimal('harga_beli', 12, 2); // harga_beli DECIMAL(12,2) 
            $table->decimal('harga_jual', 12, 2); // harga_jual DECIMAL(12,2) 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
