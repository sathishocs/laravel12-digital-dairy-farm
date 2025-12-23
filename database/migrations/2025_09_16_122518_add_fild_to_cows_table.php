<?php

use App\Models\AnimalCategory;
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
        Schema::table('cows', function (Blueprint $table) {
            $table->float('previous_weight')->default(0)->nullable();
            $table->float('current_weight')->default(0)->nullable();
            $table->float('feed_percentage')->nullable();
            $table->float('feed_percentage_to_kg')->nullable();
            $table->foreignIdFor(AnimalCategory::class)->nullable();
            $table->integer('status')->default(1)->comment('0=Inactive, 1=Active');
            $table->date('start_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cows', function (Blueprint $table) {
            $table->dropColumn('previous_weight');
            $table->dropColumn('current_weight');
            $table->dropColumn('feed_percentage');
            $table->dropColumn('feed_percentage_to_kg');
            $table->dropForeignIdFor(AnimalCategory::class);
            $table->dropColumn('status');
            $table->dropColumn('start_date');
        });
    }
};
