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
    Schema::table('placanje', function (Blueprint $table) {
        $table->string('nacin_placanja')->default('Gotovina')->change();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('placanje', function (Blueprint $table) {
            $table->string('nacin_placanja')->change();
        });
    }
    
};
