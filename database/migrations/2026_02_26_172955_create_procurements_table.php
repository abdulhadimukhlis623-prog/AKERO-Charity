<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('procurements', function (Blueprint $table) {
            $table->id();

            $table->string('reference')->unique();
            $table->string('title');
            $table->longText('description');

            $table->enum('type', ['RFP', 'RFQ', 'ITB', 'EOI', 'OTHER']);

            $table->date('publish_date');
            $table->date('closing_date');

            $table->enum('status', ['Open', 'Closed'])->default('Open');

            $table->string('pdf_file')->nullable();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurements');
    }
};