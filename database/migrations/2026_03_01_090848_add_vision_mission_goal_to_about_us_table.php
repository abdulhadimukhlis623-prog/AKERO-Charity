<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('about_us', function (Blueprint $table) {

            // Vision
            $table->string('vision_title')->nullable();
            $table->text('vision_description')->nullable();
            $table->string('vision_image')->nullable();

            // Mission
            $table->string('mission_title')->nullable();
            $table->text('mission_description')->nullable();
            $table->string('mission_image')->nullable();

            // Goal
            $table->string('goal_title')->nullable();
            $table->text('goal_description')->nullable();
            $table->string('goal_image')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('about_us', function (Blueprint $table) {
            $table->dropColumn([
                'vision_title',
                'vision_description',
                'vision_image',
                'mission_title',
                'mission_description',
                'mission_image',
                'goal_title',
                'goal_description',
                'goal_image',
            ]);
        });
    }
};