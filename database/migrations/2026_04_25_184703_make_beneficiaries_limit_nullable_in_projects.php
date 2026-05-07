<?php
// database/migrations/2026_04_25_000001_make_beneficiaries_limit_nullable_in_projects.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('projects', function (Blueprint $table) {
            // د beneficiaries_limit کالم nullable کړئ
            $table->integer('beneficiaries_limit')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('projects', function (Blueprint $table) {
            // بیرته NOT NULL کولو لپاره، خو محتاط اوسئ چې null ارزښتونه مخکې نه وي
            $table->integer('beneficiaries_limit')->nullable(false)->change();
        });
    }
};