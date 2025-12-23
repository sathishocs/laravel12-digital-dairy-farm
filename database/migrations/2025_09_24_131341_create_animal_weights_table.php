<?php

use App\Models\Cow;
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
        Schema::create('animal_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cow::class)->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->text('description')->nullable();
            $table->float('weight');
            $table->boolean('is_default')->default(false);

            $table->foreignId('tenant_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animal_weights');
    }
};
