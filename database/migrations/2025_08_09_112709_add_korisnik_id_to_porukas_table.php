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
    Schema::table('poruka', function (Blueprint $table) {
        $table->unsignedBigInteger('korisnik_id')->after('id');

        // Ako koristiš foreign key veze
        $table->foreign('korisnik_id')->references('id')->on('korisnik')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('poruka', function (Blueprint $table) {
        $table->dropForeign(['korisnik_id']);
        $table->dropColumn('korisnik_id');
    });
}

};
