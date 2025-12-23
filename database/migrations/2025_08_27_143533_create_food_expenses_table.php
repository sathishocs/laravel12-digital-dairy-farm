<?php

use App\Models\Food;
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
        Schema::create('food_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Food::class);
            $table->float('qty');
            $table->date('date');
            $table->text('note')->nullable();
            $table->float('total_bill')->default(0)->nullable();
            $table->timestamps();
            $table->foreignId('tenant_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_expenses');
    }
};
