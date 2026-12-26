<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'expected_delivery_at')) {
                $table->date('expected_delivery_at')->nullable()->after('status');
                $table->index('expected_delivery_at');
            }
            if (!Schema::hasColumn('orders', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('expected_delivery_at');
            }
            if (!Schema::hasColumn('orders', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable()->after('delivered_at');
            }
        });

        if (!Schema::hasTable('order_issues')) {
            Schema::create('order_issues', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('issue_type', 40);
                $table->json('affected_items')->nullable();
                $table->text('description');
                $table->string('photo_path')->nullable();
                $table->string('status', 30)->default('Terbuka');
                $table->text('admin_resolution')->nullable();
                $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();

                $table->index(['status', 'created_at']);
                $table->index('issue_type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_issues');

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'expected_delivery_at')) {
                $table->dropIndex(['expected_delivery_at']);
                $table->dropColumn('expected_delivery_at');
            }
            foreach (['delivered_at', 'confirmed_at'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
