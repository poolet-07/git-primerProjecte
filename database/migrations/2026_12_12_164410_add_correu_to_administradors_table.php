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
        Schema::table('administradors', function (Blueprint $table) {
            $table->string('correu', 255)->unique()->after('user');
        });
    }

    public function down(): void
    {
        Schema::table('administradors', function (Blueprint $table) {
            $table->dropUnique(['correu']);
            $table->dropColumn('correu');
        });
    }
};
