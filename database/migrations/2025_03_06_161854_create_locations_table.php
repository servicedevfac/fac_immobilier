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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('typebien'); // Type de bien
            $table->string('lienmaps'); // lien maps
            $table->string('slug')->unique();
            $table->string('imglocation'); // Image principale
            $table->integer('prixlocation'); // Prix
            $table->string('superficie'); // Superficie
            $table->string('nbrepieces')->nullable(); // Nombre de pièces
            $table->string('localisation'); // Localisation
            $table->json('plusieursimgs')->nullable(); // Images supplémentaires (stockées en JSON)
            $table->string('lienvideo')->nullable(); // Lien vidéo
            $table->json('documents')->nullable(); 
            $table->text('content'); // Description
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
