<?php
// database/migrations/xxxx_create_director_messages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('director_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('leader_id')
                  ->constrained('leaders')
                  ->cascadeOnDelete();

            $table->string('title');
            $table->longText('message');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('director_messages');
    }
};