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
    Schema::create('poruka', function (Blueprint $table) {
        $table->id();
        $table->string('ime');
        $table->string('email');
        $table->string('predmet');
        $table->text('poruka');
        $table->text('odgovor')->nullable();
        $table->boolean('odgovoreno')->default(false);
        $table->timestamps();
    });
}

};
