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
        Schema::create('bon_transports', function (Blueprint $table) {
            $table->string('id', 50)->primary();
            $table->timestamp('date_depart');
            $table->string('destination', 255);
            $table->foreignId('mouvement_id')->unique()->constrained('mouvements');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bon_transports');
    }
};
