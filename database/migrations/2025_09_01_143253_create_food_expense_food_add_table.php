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
        Schema::create('food_expense_food_add', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\FoodExpense::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(\App\Models\FoodAdd::class)->constrained()->onDelete('cascade');
            $table->float('qty_consumed')->comment('Quantity consumed from this specific FoodAdd record');
            $table->float('total_bill_consumed')->comment('Total bill consumed from this specific FoodAdd record')->default(0)->nullable();
            $table->date('date')->nullable();
            $table->timestamps();

            $table->unique(['food_expense_id', 'food_add_id']);
            $table->foreignId('tenant_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_expense_food_add');
    }
};
