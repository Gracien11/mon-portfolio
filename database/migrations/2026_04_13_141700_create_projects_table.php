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
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('titre'); // Pour le nom du projet
        $table->text('description'); // Pour le détail du projet
        $table->string('image')->nullable(); // Pour le chemin de la photo
      $table->string('lien_github')->nullable(); // Important pour ton livrable
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
