<?php

use App\Models\Cow;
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
        Schema::create('cow_food', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cow::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Food::class)->constrained()->onDelete('cascade');
            $table->float('qty');
            $table->foreignId('tenant_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cow_food');
    }
};
