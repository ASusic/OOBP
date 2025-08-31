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
        Schema::create('auto', function (Blueprint $table) {
            $table->id();
            $table->string('model');
            $table->string('marka');
            $table->integer('godiste');
            $table->decimal('cijena_po_danu', 8, 2);
            $table->foreignId('kategorija_id')->constrained('kategorija')->onDelete('cascade');
            $table->timestamps();
        });
    }
    


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autos');
    }
};
