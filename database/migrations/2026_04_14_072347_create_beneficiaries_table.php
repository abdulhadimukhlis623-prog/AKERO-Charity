<?php
// database/migrations/2026_01_15_000001_create_beneficiaries_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            
            // Personal Information
            $table->string('full_name');
            $table->string('father_name');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('tazkira_number')->unique();
            
            // Location Information
            $table->foreignId('province_id')->constrained()->cascadeOnDelete();
            $table->foreignId('district_id')->constrained()->cascadeOnDelete();
            $table->foreignId('village_id')->nullable()->constrained()->nullOnDelete();
            
            // Contact Information
            $table->string('phone_number')->nullable();
            $table->string('photo')->nullable();
            
            // Who registered this beneficiary
            $table->foreignId('registered_by')->constrained('staff')->cascadeOnDelete();
            
            // Status
            $table->boolean('status')->default(1);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('beneficiaries');
    }
};