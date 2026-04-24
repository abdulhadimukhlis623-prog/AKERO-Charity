<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('beneficiary_project', function (Blueprint $table) {
            // Drop foreign keys first
            $table->dropForeign(['project_id']);
            $table->dropForeign(['beneficiary_id']);
            $table->dropForeign(['assigned_staff_id']);
            
            // Now drop the unique index
            $table->dropUnique('beneficiary_project_project_id_beneficiary_id_unique');
            
            // Add new unique index on (project_id, beneficiary_id, assigned_staff_id)
            $table->unique(['project_id', 'beneficiary_id', 'assigned_staff_id'], 'bp_project_beneficiary_staff_unique');
            
            // Re-add foreign keys
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->foreign('beneficiary_id')->references('id')->on('beneficiaries')->onDelete('cascade');
            $table->foreign('assigned_staff_id')->references('id')->on('staff')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('beneficiary_project', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropForeign(['beneficiary_id']);
            $table->dropForeign(['assigned_staff_id']);
            
            $table->dropUnique('bp_project_beneficiary_staff_unique');
            
            $table->unique(['project_id', 'beneficiary_id'], 'beneficiary_project_project_id_beneficiary_id_unique');
            
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->foreign('beneficiary_id')->references('id')->on('beneficiaries')->onDelete('cascade');
            $table->foreign('assigned_staff_id')->references('id')->on('staff')->onDelete('set null');
        });
    }
};