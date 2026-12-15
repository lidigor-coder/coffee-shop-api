<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_shop_product', function (Blueprint $table) {
            $table->foreignId('coffee_shop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_available')->default(true);

            $table->primary(['coffee_shop_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_shop_product');
    }
};
