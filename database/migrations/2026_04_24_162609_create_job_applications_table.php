<?php
// database/migrations/2024_01_01_000002_create_job_applications_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('current_location')->nullable();
            $table->integer('experience_years')->default(0);
            $table->string('current_company')->nullable();
            $table->string('current_position')->nullable();
            $table->text('cover_letter');
            $table->string('resume_path');
            $table->string('portfolio_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->enum('status', ['pending', 'reviewed', 'shortlisted', 'accepted', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index(['job_id', 'status']);
            $table->unique(['job_id', 'email']); // Prevent duplicate applications for same job
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_applications');
    }
};