<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('presentacions', function (Blueprint $table) {
            $table->string('titol', 255)->after('pre_id');
            $table->dropColumn(['ciutat', 'acta', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::table('presentacions', function (Blueprint $table) {
            $table->string('ciutat', 100);
            $table->string('acta', 255);
            $table->string('ordre', 255);
            $table->dropColumn('titol');
        });
    }
};
