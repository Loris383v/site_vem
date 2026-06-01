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
        Schema::create('capteurs', function (Blueprint $table) {
            $table->string('id', 150)->primary(); // Tu avais un VARCHAR ici, je le respecte
            $table->string('modele', 100)->nullable();
            $table->string('localisation', 50)->nullable();
            $table->string('unite_mesure', 50)->nullable();
            $table->date('date_mise_service')->nullable();
            $table->decimal('seuil_min', 20, 5)->nullable();
            $table->decimal('seuil_max', 20, 5)->nullable();
            $table->foreignId('fabricant_id')->constrained('fabricants');
            $table->foreignId('type_capteur_id')->constrained('type_capteurs');
            $table->foreignId('foreuse_id')->constrained('foreuses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capteurs');
    }
};
