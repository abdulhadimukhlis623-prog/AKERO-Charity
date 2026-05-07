<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('beneficiary_project', function (Blueprint $table) {
            // Make beneficiary_id nullable to support number-only selection
            $table->unsignedBigInteger('beneficiary_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beneficiary_project', function (Blueprint $table) {
            $table->unsignedBigInteger('beneficiary_id')->nullable(false)->change();
        });
    }
};