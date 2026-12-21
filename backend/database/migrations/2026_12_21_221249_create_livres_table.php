<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crée la table livres (schéma imposé par le TP).
     */
    public function up(): void
    {
        Schema::create('livres', function (Blueprint $table) {
            $table->id();                                   // clé primaire auto-incrémentée
            $table->string('titre', 255);                   // obligatoire (NOT NULL)
            $table->string('auteur', 150);                  // obligatoire (NOT NULL)
            $table->decimal('prix', 10, 2)->unsigned();     // obligatoire, positif ou nul
            $table->unsignedInteger('quantite');            // obligatoire, positif ou nul
            $table->timestamps();                           // created_at, updated_at gérés par Laravel
        });
    }

    /**
     * Annule la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
