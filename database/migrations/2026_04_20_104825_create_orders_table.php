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
        Schema::create('orders', function (Blueprint $table) {
        $table->id('order_id');
        $table->unsignedBigInteger('customer_id');
        $table->unsignedBigInteger('employee_id');
        $table->date('order_date');
        $table->string('abaca_type', 100);
        $table->decimal('quantity_kg', 10, 2);
        $table->decimal('price_per_kg', 10, 2);
        $table->decimal('total_amount', 15, 2);
        $table->enum('status', ['Pending', 'Stocked', 'Delivered', 'Paid'])->default('Pending');
        $table->timestamps();

        $table->foreign('customer_id')->references('customer_id')->on('customers')->onDelete('cascade');
        $table->foreign('employee_id')->references('employee_id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
