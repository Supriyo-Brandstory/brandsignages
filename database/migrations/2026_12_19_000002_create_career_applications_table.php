<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_job_id')->nullable()->constrained('career_jobs')->nullOnDelete();
            $table->string('job_title')->nullable();
            $table->string('full_name');
            $table->string('phone_country_code', 10)->default('+91');
            $table->string('phone_country_iso', 5)->default('IN');
            $table->string('phone', 30);
            $table->string('email');
            $table->string('gender', 50);
            $table->string('nationality', 100)->nullable();
            $table->string('nationality_code', 5)->nullable();
            $table->string('resume_path');
            $table->string('additional_documents_path')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->unsignedInteger('experience_years')->nullable();
            $table->unsignedInteger('experience_months')->nullable();
            $table->unsignedBigInteger('current_salary')->nullable();
            $table->unsignedBigInteger('expected_salary')->nullable();
            $table->unsignedInteger('available_to_join_days')->nullable();
            $table->string('current_location')->nullable();
            $table->text('experience_details')->nullable();
            $table->text('education_details')->nullable();
            $table->text('skills')->nullable();
            $table->string('monday_item_id')->nullable();
            $table->string('monday_sync_status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_applications');
    }
};
