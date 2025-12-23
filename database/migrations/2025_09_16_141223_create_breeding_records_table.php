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
        Schema::create('breeding_records', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cow::class)->constrained()->onDelete('cascade');
            $table->date('breeding_date');
            $table->string('breeding_method');
            $table->string('semen_source')->nullable();
            $table->date('expected_calving_date');
            $table->date('actual_calving_date')->nullable();
            $table->string('breeding_status');

            $table->foreignId('tenant_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('breeding_records');
    }
};
