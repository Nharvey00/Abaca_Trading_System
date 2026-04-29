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
        Schema::create('stock_in', function (Blueprint $table) {
        $table->id('stockin_id');
        $table->unsignedBigInteger('order_id');
        $table->unsignedBigInteger('supplier_id');
        $table->unsignedBigInteger('inventory_id');
        $table->unsignedBigInteger('employee_id')->nullable();
        $table->decimal('quantity_kg', 10, 2);
        $table->decimal('cost_per_kg', 10, 2);
        $table->date('date_received');
        $table->enum('status', ['Pending', 'Received'])->default('Pending');
        $table->timestamps();

        $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
        $table->foreign('supplier_id')->references('supplier_id')->on('suppliers')->onDelete('cascade');
        $table->foreign('inventory_id')->references('inventory_id')->on('inventory')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_ins');
    }
};
