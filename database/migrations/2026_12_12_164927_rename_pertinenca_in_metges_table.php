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
        Schema::table('metges', function (Blueprint $table) {
            $table->renameColumn('pertinenca', 'comite_experts');
        });
        Schema::table('metges', function (Blueprint $table) {
            $table->boolean('comite_experts')->default(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('metges', function (Blueprint $table) {
            $table->boolean('comite_experts')->change();
        });
        Schema::table('metges', function (Blueprint $table) {
            $table->renameColumn('comite_experts', 'pertinenca');
        });
    }
};
