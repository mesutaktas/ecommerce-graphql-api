<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // SQLite doesn't support ALTER TABLE ADD CONSTRAINT for check constraints
        // We'll use Schema::table to add constraints and indexes
        
        // Add unique constraint to prevent duplicate order items
        Schema::table('order_items', function (Blueprint $table) {
            $table->unique(['order_id', 'product_id'], 'unique_order_product');
        });
        
        // Add indexes for better performance
        Schema::table('orders', function (Blueprint $table) {
            $table->index(['user_id', 'status', 'created_at'], 'idx_orders_user_status_date');
            $table->index(['total_amount', 'status'], 'idx_orders_amount_status');
            $table->index(['payment_status', 'created_at'], 'idx_orders_payment_status');
        });
        
        Schema::table('order_items', function (Blueprint $table) {
            $table->index(['product_id', 'quantity'], 'idx_order_items_product_quantity');
            $table->index(['order_id', 'unit_price'], 'idx_order_items_order_price');
        });
        
        // Create partial indexes using raw SQL (SQLite compatible)
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('CREATE INDEX idx_orders_pending ON orders (id, user_id, created_at) WHERE status = \'pending\'');
            DB::statement('CREATE INDEX idx_orders_processing ON orders (id, user_id, created_at) WHERE status = \'processing\'');
            DB::statement('CREATE INDEX idx_orders_completed ON orders (id, user_id, total_amount) WHERE status = \'completed\'');
        } else {
            // PostgreSQL/MySQL syntax
            DB::statement('CREATE INDEX idx_orders_pending ON orders (id, user_id, created_at) WHERE status = \'pending\'');
            DB::statement('CREATE INDEX idx_orders_processing ON orders (id, user_id, created_at) WHERE status = \'processing\'');
            DB::statement('CREATE INDEX idx_orders_completed ON orders (id, user_id, total_amount) WHERE status = \'completed\'');
        }
        
        // Add idempotency table for request tracking
        Schema::create('idempotency_records', function (Blueprint $table) {
            $table->id();
            $table->string('key', 255)->unique();
            $table->json('result');
            $table->timestamp('expires_at');
            $table->timestamps();
            
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop partial indexes
        DB::statement('DROP INDEX IF EXISTS idx_orders_pending');
        DB::statement('DROP INDEX IF EXISTS idx_orders_processing');
        DB::statement('DROP INDEX IF EXISTS idx_orders_completed');
        
        // Drop indexes and constraints added via Schema::table
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropUnique('unique_order_product');
            $table->dropIndex('idx_order_items_product_quantity');
            $table->dropIndex('idx_order_items_order_price');
        });
        
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_user_status_date');
            $table->dropIndex('idx_orders_amount_status');
            $table->dropIndex('idx_orders_payment_status');
        });
        
        // Drop idempotency table
        Schema::dropIfExists('idempotency_records');
    }
};
