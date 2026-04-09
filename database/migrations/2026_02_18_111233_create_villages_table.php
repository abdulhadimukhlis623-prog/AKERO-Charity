<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('villages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('district_id')
                  ->constrained()
                  ->onDelete('cascade');
            // If district deleted → villages delete

            $table->string('name');
            $table->string('image')->nullable();
            $table->boolean('status')->default(1);

            $table->timestamps();

            $table->unique(['district_id','name']); 
            // Prevent duplicate village in same district
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('villages');
    }
};
