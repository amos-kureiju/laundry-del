<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'tracking_code')) {
                $table->string('tracking_code', 24)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('orders', 'room_number')) {
                $table->string('room_number', 20)->nullable()->after('dormitory');
            }
            if (!Schema::hasColumn('orders', 'clothing_items')) {
                $table->json('clothing_items')->nullable()->after('clothing_list');
            }
            if (!Schema::hasColumn('orders', 'notes')) {
                $table->text('notes')->nullable()->after('clothing_items');
            }

            $table->index('status');
            $table->index('dormitory');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['dormitory']);
            $table->dropIndex(['created_at']);

            foreach (['tracking_code', 'room_number', 'clothing_items', 'notes'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

