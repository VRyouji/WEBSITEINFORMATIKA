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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            // Foreign Key ke tabel users (User yang melakukan aktivitas)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Link bukti (String, boleh kosong/nullable)
            $table->string('proof_link')->nullable();

            // Poin yang didapat (Integer, default 0)
            $table->integer('points_awarded')->default(0);

            // Status (Bisa pakai Enum atau String biasa. Default: 'pending')
            // Contoh nilai: 'pending', 'approved', 'rejected'
            $table->string('status')->default('pending');

            // Tanggal aktivitas dilakukan
            $table->date('activity_date');

            // Foreign Key ke tabel users (Admin/User yang memverifikasi)
            // Nullable karena saat baru dibuat, belum ada yang memverifikasi
            $table->foreignId('verified_by_id')->nullable()->constrained('users')->onDelete('set null');

            // Ini otomatis membuat 'created_at' dan 'updated_at'
            $table->timestamps();
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};