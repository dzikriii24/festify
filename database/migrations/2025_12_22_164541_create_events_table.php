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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('nama_event');
            $table->string('kategori'); // Music, Tech, Arts, etc
            $table->date('tanggal_event');
            $table->string('lokasi');
            $table->text('deskripsi');
            $table->string('image')->nullable(); // Untuk banner
            $table->decimal('harga', 10, 2)->default(0); // Opsional kalau mau jual tiket
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
