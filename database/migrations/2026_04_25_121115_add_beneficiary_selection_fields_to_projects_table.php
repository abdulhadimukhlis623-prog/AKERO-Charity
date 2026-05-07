<?php
// database/migrations/2026_01_15_000001_add_beneficiary_selection_type_to_projects_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->enum('beneficiary_selection_type', ['list', 'number'])->default('list')->after('beneficiaries_limit');
            $table->integer('expected_beneficiary_count')->nullable()->after('beneficiary_selection_type');
        });
    }

    public function down()
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['beneficiary_selection_type', 'expected_beneficiary_count']);
        });
    }
};