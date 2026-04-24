<?php
// File: database/migrations/xxxx_xx_xx_create_contact_replies_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('contact_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_message_id')->constrained()->cascadeOnDelete();
            $table->text('message');
            $table->boolean('is_admin')->default(true);
            $table->string('admin_name', 100)->nullable();
            $table->timestamps();
            
            $table->index('contact_message_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('contact_replies');
    }
};