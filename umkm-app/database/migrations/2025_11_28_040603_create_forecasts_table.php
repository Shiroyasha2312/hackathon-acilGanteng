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
    Schema::create('forecasts', function (Blueprint $table) {
        $table->id();
        $table->string('metric')->default('income');
        $table->date('period_start');
        $table->date('period_end');
        $table->decimal('prediction', 14, 2);
        $table->string('method')->nullable();
        $table->json('meta')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecasts');
    }
};
