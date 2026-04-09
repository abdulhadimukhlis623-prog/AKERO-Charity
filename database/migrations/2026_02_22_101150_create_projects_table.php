<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();

        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->foreignId('donor_id')->constrained()->cascadeOnDelete();

        $table->string('title');
        $table->string('slug')->unique();

        $table->text('short_description')->nullable();
        $table->longText('full_description');
        $table->longText('details_text')->nullable();

        $table->date('start_date');
        $table->date('end_date')->nullable();

        $table->integer('beneficiaries')->default(0);

        $table->enum('status', ['ongoing','completed','planned'])->default('ongoing');

        $table->string('image')->nullable();

        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
