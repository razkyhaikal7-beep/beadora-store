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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Pemilik notifikasi
            $table->string('title');                // Judul notifikasi (misal: "Pesanan Diproses")
            $table->text('message');                // Isi pesan
            $table->boolean('is_read')->default(false); // Status sudah dibaca (false = belum)
            $table->timestamps();

            // Relasi ke tabel users (opsional tapi bagus)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
