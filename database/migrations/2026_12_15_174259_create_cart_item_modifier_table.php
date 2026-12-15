// 13. create_cart_item_modifier_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_item_modifier', function (Blueprint $table) {
            $table->foreignId('cart_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('modifier_id')->constrained()->cascadeOnDelete();

            $table->primary(['cart_item_id', 'modifier_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_item_modifier');
    }
};
