<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan field profil lengkap untuk mahasiswa
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Data Pribadi Mahasiswa
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('room_number', 20)->nullable()->after('phone'); // No. Kamar asrama
            $table->string('dormitory')->nullable()->after('room_number'); // Nama Asrama
            $table->string('program_studi')->nullable()->after('dormitory'); // Program Studi
            $table->year('angkatan')->nullable()->after('program_studi'); // Tahun masuk
            $table->string('profile_photo')->nullable()->after('angkatan'); // Path foto profil
            
            // Statistik
            $table->integer('total_orders')->default(0)->after('profile_photo');
            $table->decimal('total_weight', 10, 2)->default(0)->after('total_orders');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'room_number', 
                'dormitory',
                'program_studi',
                'angkatan',
                'profile_photo',
                'total_orders',
                'total_weight'
            ]);
        });
    }
};
