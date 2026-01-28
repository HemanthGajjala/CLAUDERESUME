<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_settings', function (Blueprint $table) {
            $table->id();
            $table->string('session_code')->unique();
            $table->json('custom_questions')->nullable();
            $table->json('focus_areas')->nullable();
            $table->json('criteria_weights')->nullable();
            $table->text('resume_text')->nullable();
            $table->string('resume_file_path')->nullable();
            $table->text('job_description')->nullable();
            $table->string('job_title')->nullable();
            $table->string('company_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_settings');
    }
};
