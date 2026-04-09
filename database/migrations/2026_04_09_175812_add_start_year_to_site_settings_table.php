<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('site_settings', function (Blueprint $table) {
        $table->year('start_year')->nullable()->after('site_name');
    });
}

public function down()
{
    Schema::table('site_settings', function (Blueprint $table) {
        $table->dropColumn('start_year');
    });
}
};
