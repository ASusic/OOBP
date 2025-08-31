<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rezervacija', function (Blueprint $table) {
            $table->string('status')->default('na cekanju')->after('datum_zavrsetka');
        });
    }

    public function down(): void
    {
        Schema::table('rezervacija', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
