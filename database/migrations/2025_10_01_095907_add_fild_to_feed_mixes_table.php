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
        Schema::table('feed_mixes', function (Blueprint $table) {
            $table->float('total_feed_nedd_per_day')->nullable();
            $table->string('gender')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feed_mixes', function (Blueprint $table) {
            $table->dropColumn('total_feed_nedd_per_day');
            $table->dropColumn('gender');
        });
    }
};
