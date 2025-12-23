<?php

use App\Models\Food;
use App\Models\Supplier;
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
        Schema::create('food_adds', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Supplier::class);
            $table->foreignIdFor(Food::class);
            $table->float('qty');
            $table->float('price')->comment('per quantaty');
            $table->float('total_bill')->comment('total_bill =  qty * price');
            $table->date('date');
            $table->text('note')->nullable();
            $table->float('available_qty');
            $table->timestamps();
            $table->foreignId('tenant_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_adds');
    }
};
