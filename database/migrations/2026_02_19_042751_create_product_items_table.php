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
        Schema::create('product_items', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('품목코드');
            $table->string('name')->comment('품목명');
            $table->unsignedSmallInteger('items_per_box')->default(20)->comment('박스당 수량(권/개)');
            $table->string('category')->nullable()->comment('분류 예: Student Set, SB 등');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_items');
    }
};
