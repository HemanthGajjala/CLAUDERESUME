<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_setting_id')->constrained('interview_settings')->onDelete('cascade');
            $table->string('candidate_name')->nullable();
            $table->string('candidate_email')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->integer('duration_seconds')->default(0);
            $table->json('analysis_result')->nullable();
            $table->integer('overall_score')->nullable();
            $table->text('ai_pitch')->nullable();
            $table->json('key_strengths')->nullable();
            $table->json('potential_gaps')->nullable();
            $table->json('missing_keywords')->nullable();
            $table->json('quantifiable_metrics')->nullable();
            $table->json('notes')->nullable();
            $table->json('screening_answers')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
