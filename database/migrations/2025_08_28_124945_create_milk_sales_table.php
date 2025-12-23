<?php

use App\Models\Customer;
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
        Schema::create('milk_sales', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Customer::class);
            $table->date('date');
            $table->float('qty');
            $table->float('price');
            $table->float('payment');
            $table->float('due');
            $table->float('total_bill');

            $table->text('note')->nullable();
            $table->timestamps();
            $table->foreignId('tenant_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milk_sales');
    }
};
