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
        Schema::table('families', function (Blueprint $table) {
            $table->renameColumn('foto_csns', 'consent_fotos');
            $table->renameColumn('what_csns', 'consent_whatsapp');
            $table->renameColumn('dades_csns', 'consent_dades');
        });
        Schema::table('families', function (Blueprint $table) {
            $table->timestamp('consent_fotos_at')->nullable()->after('consent_fotos');
            $table->timestamp('consent_whatsapp_at')->nullable()->after('consent_whatsapp');
            $table->timestamp('consent_dades_at')->nullable()->after('consent_dades');
        });
    }

    public function down(): void
    {
        Schema::table('families', function (Blueprint $table) {
            $table->dropColumn(['consent_fotos_at', 'consent_whatsapp_at', 'consent_dades_at']);
        });
        Schema::table('families', function (Blueprint $table) {
            $table->renameColumn('consent_fotos', 'foto_csns');
            $table->renameColumn('consent_whatsapp', 'what_csns');
            $table->renameColumn('consent_dades', 'dades_csns');
        });
    }
};
