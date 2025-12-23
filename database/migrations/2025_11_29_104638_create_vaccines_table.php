<?php

use App\Models\AnimalCategory;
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
        Schema::create('vaccines', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cow::class);
            $table->string('name');
            $table->text('notes')->nullable();
            $table->boolean('status')->default(false);
            $table->date('next_due_date')->nullable();
            $table->foreignId('tenant_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vaccines');
    }
};
