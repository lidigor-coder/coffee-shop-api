// 16. create_order_item_modifier_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_modifier', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('modifier_id')->nullable()->constrained()->nullOnDelete();
            $table->string('modifier_name');
            $table->decimal('price_adjustment', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_modifier');
    }
};
