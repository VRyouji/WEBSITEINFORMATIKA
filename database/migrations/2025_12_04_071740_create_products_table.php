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
            // Kolom ID unik sebagai Primary Key
            $table->id();
            // Kolom nama produk (string, tidak boleh kosong)
            $table->string('name', 150);
            // Kolom deskripsi produk (text, boleh kosong)
            $table->text('description')->nullable();
            // Kolom harga produk (decimal dengan 8 digit total dan 2 digit desimal)
            $table->decimal('price', 8, 2);
            // Kolom ini otomatis membuat 'created_at' dan 'updated_at'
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