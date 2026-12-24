<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_followup_filieres', function (Blueprint $table) {
            $table->string('tracking_status')->default('choices_saved');
            $table->text('student_note')->nullable();
            $table->timestamp('status_updated_at')->nullable();
        });

        Schema::create('student_followup_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_followup_id')->constrained('student_followups')->cascadeOnDelete();
            $table->string('label');
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['student_followup_id', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_followup_tasks');

        Schema::table('student_followup_filieres', function (Blueprint $table) {
            $table->dropColumn(['tracking_status', 'student_note', 'status_updated_at']);
        });
    }
};
