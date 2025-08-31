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
    Schema::create('recenzija', function (Blueprint $table) {
        $table->id();
        $table->foreignId('auto_id')->constrained('auto')->onDelete('cascade');
        $table->foreignId('korisnik_id')->constrained('korisnik')->onDelete('cascade');
        $table->text('komentar');
        $table->integer('ocjena');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recenzijas');
    }
};
