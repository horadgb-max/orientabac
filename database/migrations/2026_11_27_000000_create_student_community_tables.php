<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_forum_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guide_id')->nullable()->constrained('guides')->nullOnDelete();
            $table->string('title', 150);
            $table->text('body');
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('student_forum_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('student_forum_posts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
            $table->index(['post_id', 'created_at']);
        });

        Schema::create('student_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title', 180);
            $table->text('description');
            $table->date('deadline')->nullable();
            $table->string('url', 2048)->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->index(['is_published', 'deadline']);
        });

        Schema::create('student_opportunity_filieres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained('student_opportunities')->cascadeOnDelete();
            $table->foreignId('guide_id')->constrained('guides')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['opportunity_id', 'guide_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_opportunity_filieres');
        Schema::dropIfExists('student_opportunities');
        Schema::dropIfExists('student_forum_replies');
        Schema::dropIfExists('student_forum_posts');
    }
};
