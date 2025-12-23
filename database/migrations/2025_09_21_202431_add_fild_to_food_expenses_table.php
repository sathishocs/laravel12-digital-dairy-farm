<?php

use App\Models\FeedMix;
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
        Schema::table('food_expenses', function (Blueprint $table) {
            $table->foreignIdFor(FeedMix::class)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('food_expenses', function (Blueprint $table) {
            $table->dropForeignIdFor(FeedMix::class);
        });
    }
};
