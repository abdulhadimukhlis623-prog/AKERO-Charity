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
    Schema::table('contact_messages', function (Blueprint $table) {
        if (!Schema::hasColumn('contact_messages', 'reference_number')) {
            $table->string('reference_number', 50)->unique()->nullable()->after('id');
        }
    });
    
    // Generate reference numbers for existing records
    $messages = \App\Models\ContactMessage::whereNull('reference_number')->get();
    foreach($messages as $msg) {
        $msg->reference_number = 'REF-' . strtoupper(uniqid());
        $msg->save();
    }
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            //
        });
    }
};
