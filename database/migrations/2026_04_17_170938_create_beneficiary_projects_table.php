<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('beneficiary_project', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('beneficiary_id')->constrained()->onDelete('cascade');
            $table->foreignId('assigned_staff_id')->nullable()->constrained('staff')->onDelete('set null');
            $table->string('assistance_type')->nullable();
            $table->text('notes')->nullable();
            $table->date('assigned_date')->nullable();
            $table->timestamps();
            
            // Prevent duplicate entries
            $table->unique(['project_id', 'beneficiary_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('beneficiary_project');
    }
};