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
       Schema::create('bookings', function (Blueprint $table) {
    $table->id();
    $table->string('kode_booking')->unique();
    $table->string('nama_customer');
    $table->string('email')->nullable();
    $table->foreignId('lapangan_id')->constrained('lapangans')->onDelete('cascade');
    $table->date('tanggal');
    $table->time('jam_mulai');
    $table->time('jam_selesai');
    $table->integer('total_harga');
    $table->enum('status', ['Pending', 'Terkonfirmasi', 'Dibatalkan'])->default('Pending');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
