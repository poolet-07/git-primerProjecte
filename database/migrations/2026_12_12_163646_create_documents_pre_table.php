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
        Schema::create('documents_pre', function (Blueprint $table) {
            $table->id('doc_id');
            $table->foreignId('pre_id')
                ->constrained('presentacions', 'pre_id')
                ->cascadeOnDelete();
            $table->enum('tipus', ['presentacio', 'acta', 'ordre_del_dia']);
            $table->string('ruta', 255);
            $table->string('nom_original', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents_pre');
    }
};
