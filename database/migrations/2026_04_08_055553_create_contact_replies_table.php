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
    Schema::create('contact_replies', function (Blueprint $table) {
        $table->id();

        $table->foreignId('contact_message_id')->constrained()->cascadeOnDelete();

        $table->text('message');

        $table->boolean('is_admin')->default(true); // admin or user

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_replies');
    }
};
