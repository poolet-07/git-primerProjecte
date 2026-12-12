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
    Schema::table('families', function (Blueprint $table) {
        $table->boolean('foto_csns')->default(false)->change();
        $table->boolean('what_csns')->default(false)->change();
        $table->boolean('dades_csns')->default(false)->change();
    });
}

public function down(): void
{
    Schema::table('families', function (Blueprint $table) {
        $table->string('foto_csns', 255)->change();
        $table->string('what_csns', 50)->change();
        $table->string('dades_csns', 255)->change();
    });
}
};
