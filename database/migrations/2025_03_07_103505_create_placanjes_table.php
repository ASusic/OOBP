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
    Schema::create('placanje', function (Blueprint $table) {
        $table->id();
        $table->foreignId('rezervacija_id')->constrained('rezervacija')->onDelete('cascade');
        $table->decimal('iznos', 8, 2);
        $table->string('nacin_placanja'); // ➜ Dodano!
        $table->string('status')->default('na čekanju');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placanjes');
    }
};
