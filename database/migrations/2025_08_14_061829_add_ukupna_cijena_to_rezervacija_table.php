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
    Schema::table('rezervacija', function (Blueprint $table) {
        $table->decimal('ukupna_cijena', 10, 2)->nullable()->after('datum_zavrsetka');
    });
}

public function down(): void
{
    Schema::table('rezervacija', function (Blueprint $table) {
        $table->dropColumn('ukupna_cijena');
    });
}

};
