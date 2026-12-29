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
        Schema::table('products', function (Blueprint $table) {
            $table->index('price', 'products_price_index');
            $table->index('stock', 'products_stock_index');
            $table->index('created_at', 'products_created_at_index');
            $table->index(['user_id', 'created_at'], 'products_user_created_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index('status', 'orders_status_index');
            $table->index('created_at', 'orders_created_at_index');
            $table->index(['user_id', 'created_at'], 'orders_user_created_index');
            $table->index(['status', 'created_at'], 'orders_status_created_index');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->index(['product_id', 'order_id'], 'order_items_product_order_index');
        });

        Schema::table('category_product', function (Blueprint $table) {
            $table->index(['product_id', 'category_id'], 'category_product_product_category_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role', 'users_role_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $isMysql = in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true);

        Schema::table('products', function (Blueprint $table) use ($isMysql) {
            if ($isMysql && ! Schema::hasIndex('products', 'products_user_id_foreign')) {
                $table->index('user_id', 'products_user_id_foreign');
            }
            $table->dropIndex('products_price_index');
            $table->dropIndex('products_stock_index');
            $table->dropIndex('products_created_at_index');
            $table->dropIndex('products_user_created_index');
        });

        Schema::table('orders', function (Blueprint $table) use ($isMysql) {
            if ($isMysql && ! Schema::hasIndex('orders', 'orders_user_id_foreign')) {
                $table->index('user_id', 'orders_user_id_foreign');
            }
            $table->dropIndex('orders_status_index');
            $table->dropIndex('orders_created_at_index');
            $table->dropIndex('orders_user_created_index');
            $table->dropIndex('orders_status_created_index');
        });

        Schema::table('order_items', function (Blueprint $table) use ($isMysql) {
            if ($isMysql && ! Schema::hasIndex('order_items', 'order_items_product_id_foreign')) {
                $table->index('product_id', 'order_items_product_id_foreign');
            }
            $table->dropIndex('order_items_product_order_index');
        });

        Schema::table('category_product', function (Blueprint $table) use ($isMysql) {
            if ($isMysql && ! Schema::hasIndex('category_product', 'category_product_product_id_foreign')) {
                $table->index('product_id', 'category_product_product_id_foreign');
            }
            $table->dropIndex('category_product_product_category_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_index');
        });
    }
};
