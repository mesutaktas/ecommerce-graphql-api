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
        
        Schema::table('products', function (Blueprint $table) {
            // Add unique constraint for name-brand combination to prevent duplicates
            $table->unique(['name', 'brand'], 'unique_product_name_brand');
            
            // Add additional indexes for better performance
            $table->index(['in_stock', 'stock'], 'idx_products_availability');
            $table->index(['brand', 'price'], 'idx_products_brand_price');
        });
        
        // Create partial indexes using raw SQL (SQLite compatible)
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('CREATE INDEX idx_products_in_stock_available ON products (id, name, price) WHERE in_stock = 1 AND stock > 0');
            DB::statement('CREATE INDEX idx_products_low_stock ON products (id, name, stock) WHERE stock <= 10 AND stock > 0');
            DB::statement('CREATE INDEX idx_products_out_of_stock ON products (id, name) WHERE stock = 0 OR in_stock = 0');
        } else {
            // PostgreSQL/MySQL syntax
            DB::statement('CREATE INDEX idx_products_in_stock_available ON products (id, name, price) WHERE in_stock = true AND stock > 0');
            DB::statement('CREATE INDEX idx_products_low_stock ON products (id, name, stock) WHERE stock <= 10 AND stock > 0');
            DB::statement('CREATE INDEX idx_products_out_of_stock ON products (id, name) WHERE stock = 0 OR in_stock = false');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes
        DB::statement('DROP INDEX IF EXISTS idx_products_in_stock_available');
        DB::statement('DROP INDEX IF EXISTS idx_products_low_stock');
        DB::statement('DROP INDEX IF EXISTS idx_products_out_of_stock');
        
        // Drop constraints and indexes added via Schema::table
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('unique_product_name_brand');
            $table->dropIndex('idx_products_availability');
            $table->dropIndex('idx_products_brand_price');
        });
    }
};
