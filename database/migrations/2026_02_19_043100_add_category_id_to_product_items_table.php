<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_items', function (Blueprint $table) {
            $table->foreignId('product_category_id')->nullable()->after('id')->constrained('product_categories')->nullOnDelete();
        });
        Schema::table('product_items', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('product_items', function (Blueprint $table) {
            $table->dropForeign(['product_category_id']);
        });
        Schema::table('product_items', function (Blueprint $table) {
            $table->string('category')->nullable()->after('items_per_box');
        });
    }
};
