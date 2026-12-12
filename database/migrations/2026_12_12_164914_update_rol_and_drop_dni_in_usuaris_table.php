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
        Schema::table('usuaris', function (Blueprint $table) {
            $table->enum('rol', ['metge', 'familia'])->change();
            $table->dropUnique(['dni']);
            $table->dropColumn('dni');
        });
    }

    public function down(): void
    {
        Schema::table('usuaris', function (Blueprint $table) {
            $table->string('rol', 255)->default('soci')->change();
            $table->string('dni', 15)->unique()->after('telefon');
        });
    }
};
