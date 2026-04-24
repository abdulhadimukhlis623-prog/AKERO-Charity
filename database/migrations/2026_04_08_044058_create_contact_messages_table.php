<?php
// File: database/migrations/xxxx_xx_xx_create_contact_messages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 50)->unique()->index();
            $table->string('name', 100);
            $table->string('email', 255);
            $table->string('subject', 255);
            $table->text('message');
            $table->enum('status', ['unread', 'read', 'replied'])->default('unread')->index();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index('email');
        });
    }

    public function down()
    {
        Schema::dropIfExists('contact_messages');
    }
};