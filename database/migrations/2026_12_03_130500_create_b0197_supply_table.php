<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0197_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->unsignedInteger('min_order')->default(0);
            $table->boolean('quality_ok')->default(false);
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0197_supply');
    }
};
