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
    Schema::create('contact_messages', function (Blueprint $table) {
        $table->id();

        $table->string('name');
        $table->string('email');
        $table->string('subject');
        $table->text('message');

        // Status system
        $table->enum('status', ['unread', 'read', 'replied'])->default('unread');

        // Security tracking
        $table->ipAddress('ip_address')->nullable();
        $table->text('user_agent')->nullable();

        // Admin actions
        $table->timestamp('read_at')->nullable();
        $table->timestamp('replied_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
