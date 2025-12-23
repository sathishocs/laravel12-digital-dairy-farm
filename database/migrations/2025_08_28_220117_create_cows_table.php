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
        Schema::create('cows', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tag_number')->unique();
            $table->string('breed');
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);
            $table->float('weight')->nullable();
            $table->string('color')->nullable();
            $table->text('description')->nullable();
            $table->string('health_status')->default('healthy');
            $table->float('milk_production')->default(0);
            $table->date('last_milking_date')->nullable();
            $table->date('last_health_check')->nullable();
            $table->string('cow_image')->nullable();

            $table->timestamps();
            $table->foreignId('tenant_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cows');
    }
};
