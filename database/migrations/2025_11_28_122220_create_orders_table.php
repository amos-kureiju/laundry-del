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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke User (Mahasiswa)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Kolom Data Laundry Asrama
            $table->string('customer_name'); // Nama Mahasiswa
            $table->string('dormitory');     // Nama Asrama (Pilihan Dropdown)
            $table->text('clothing_list');   // Rincian Pakaian (Text Area)
            $table->decimal('weight', 8, 2); // Berat (Kg)
            $table->string('status')->default('Pending'); // Status
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};