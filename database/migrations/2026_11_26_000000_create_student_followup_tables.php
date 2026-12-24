<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('has_made_official_choices')->default(false);
            $table->timestamps();
        });

        Schema::create('student_followup_filieres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_followup_id')->constrained('student_followups')->cascadeOnDelete();
            $table->foreignId('guide_id')->constrained('guides')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['student_followup_id', 'guide_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_followup_filieres');
        Schema::dropIfExists('student_followups');
    }
};
