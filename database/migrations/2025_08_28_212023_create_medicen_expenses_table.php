<?php

use App\Models\Medicen;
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
        Schema::create('medicen_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Medicen::class);
            $table->float('qty');
            $table->date('date');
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
        Schema::dropIfExists('medicen_expenses');
    }
};
