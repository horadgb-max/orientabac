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
    Schema::create('guides', function (Blueprint $table) {
        $table->id();
        $table->string('universite');
        $table->string('etablissement');
        $table->string('filiere');
        $table->string('quota_bourse')->nullable();
        $table->string('quota_aide_fpp')->nullable();
        $table->string('mode_entree')->nullable();
        $table->string('bac_recommande')->nullable();
        $table->text('matieres')->nullable();
        $table->text('debouches')->nullable();
        $table->string('type_etablissement')->nullable();
        $table->string('statut')->default('actif');
        $table->string('annee_guide')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guides');
    }
};
