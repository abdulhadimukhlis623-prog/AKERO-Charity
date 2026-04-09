<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
       Schema::create('galleries', function (Blueprint $table) {
    $table->id();

    $table->foreignId('category_id')->constrained()->cascadeOnDelete();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();

    $table->string('title')->nullable();
    $table->text('description')->nullable();

    $table->string('cover_image'); // first image
    $table->json('images'); // multiple images

    $table->boolean('status')->default(1);

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};