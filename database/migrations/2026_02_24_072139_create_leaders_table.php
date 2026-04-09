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
    Schema::create('leaders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('leadership_group_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('name');
        $table->string('position');
        $table->string('image')->nullable();
        $table->text('biography');
        $table->string('email')->nullable();
        $table->string('phone')->nullable();
        $table->boolean('status')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaders');
    }
};
