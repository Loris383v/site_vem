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
        Schema::create('mouvements', function (Blueprint $table) {
            $table->id();
            $table->date('date_mouvement');
            $table->string('type_entree_sortie', 50)->nullable();
            $table->string('quantite_minerai_concernee', 50)->nullable();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('site_id')->constrained('sites');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvements');
    }
};
