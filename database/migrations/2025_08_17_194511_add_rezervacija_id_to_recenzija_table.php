<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::table('recenzija', function (Blueprint $table) {
        $table->unsignedBigInteger('rezervacija_id')->nullable()->after('id');
        $table->foreign('rezervacija_id')->references('id')->on('rezervacija')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('recenzija', function (Blueprint $table) {
        $table->dropForeign(['rezervacija_id']);
        $table->dropColumn('rezervacija_id');
    });
}

};
