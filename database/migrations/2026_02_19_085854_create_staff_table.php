<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_staff_table.php

public function up()
{
    Schema::create('staff', function (Blueprint $table) {
        $table->id();

        $table->foreignId('province_id')->constrained()->cascadeOnDelete();
        $table->foreignId('district_id')->constrained()->cascadeOnDelete();
        $table->foreignId('village_id')->nullable()->constrained()->nullOnDelete();

        $table->string('first_name');
        $table->string('last_name');
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->string('position');
        $table->date('hire_date')->nullable();
        $table->decimal('salary', 12, 2)->nullable();

        $table->string('photo')->nullable();

        $table->boolean('status')->default(1);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
