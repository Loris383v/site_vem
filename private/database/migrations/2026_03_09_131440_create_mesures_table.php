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
        Schema::create('mesures', function (Blueprint $table) {
            $table->string('capteur_id', 150);
            $table->timestamp('horodatage');
            $table->decimal('valeur', 20, 5);
            $table->foreignId('releve_id')->constrained('releves');

            $table->foreign('capteur_id')->references('id')->on('capteurs');

            $table->primary(['capteur_id', 'horodatage']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mesures');
    }
};
