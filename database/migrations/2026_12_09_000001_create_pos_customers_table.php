<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pos_customers')) {
            Schema::create('pos_customers', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('phone', 30)->unique();
                $table->unsignedInteger('total_orders')->default(0);
                $table->decimal('total_spent', 12, 2)->default(0.00);
                $table->timestamp('last_visit_at')->nullable()->index();
                $table->string('notes', 500)->nullable();
                $table->timestamps();

                $table->index('name');
            });
        }

        if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', 'pos_customer_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('pos_customer_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('pos_customers')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'pos_customer_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('pos_customer_id');
            });
        }

        Schema::dropIfExists('pos_customers');
    }
};
