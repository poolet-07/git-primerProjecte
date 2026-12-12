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
        if (Schema::hasColumn('usuaris', 'rol')) {
            return;
        }

        Schema::table('usuaris', function (Blueprint $table) {
            $table->enum('rol', ['metge', 'familia'])->after('telefon');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('usuaris', 'rol')) {
            return;
        }

        Schema::table('usuaris', function (Blueprint $table) {
            $table->dropColumn('rol');
        });
    }
};
