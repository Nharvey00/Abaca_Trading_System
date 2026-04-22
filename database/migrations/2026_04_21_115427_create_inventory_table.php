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
        Schema::create('inventory', function (Blueprint $table) {
        $table->id('inventory_id');
        $table->string('abaca_type', 100);
        $table->decimal('current_stock_kg', 10, 2)->default(0.00);
        $table->timestamp('last_updated')->useCurrent()->useCurrentOnUpdate();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};
