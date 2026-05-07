<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            // Add status column if it doesn't exist
            if (!Schema::hasColumn('jobs', 'status')) {
                $table->enum('status', ['draft', 'published', 'closed'])->default('draft')->after('is_featured');
            }
            
            // Add salary_range column if it doesn't exist
            if (!Schema::hasColumn('jobs', 'salary_range')) {
                $table->string('salary_range')->nullable()->after('currency');
            }
            
            // Add views_count column if it doesn't exist
            if (!Schema::hasColumn('jobs', 'views_count')) {
                $table->integer('views_count')->default(0)->after('salary_range');
            }
            
            // Add applications_count column if it doesn't exist
            if (!Schema::hasColumn('jobs', 'applications_count')) {
                $table->integer('applications_count')->default(0)->after('views_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn(['status', 'salary_range', 'views_count', 'applications_count']);
        });
    }
};