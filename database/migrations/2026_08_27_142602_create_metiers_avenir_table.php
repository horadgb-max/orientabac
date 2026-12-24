<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    function up(): void
    {
        Schema::create('metiers_avenir', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->string('secteur');
            $table->string('ecoles');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    function down(): void
    {
        Schema::dropIfExists('metiers_avenir');
    }
};