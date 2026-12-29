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
        if (Schema::hasTable('hospedes')) {
            $requiredColumns = [
                'clientCode',
                'nome',
                'tipoDocumento',
                'numeroDocumento',
                'telefone',
                'nacionalidade',
                'email',
                'criadoEm',
            ];

            foreach ($requiredColumns as $column) {
                if (! Schema::hasColumn('hospedes', $column)) {
                    Schema::dropIfExists('hospedes');
                    break;
                }
            }

            if (Schema::hasTable('hospedes')) {
                return;
            }
        }

        Schema::create('hospedes', function (Blueprint $table) {
            $table->id();

            $table->string('clientCode', 10)->unique();

            $table->string('nome');

            $table->enum('tipoDocumento', [
                'BI',
                'Passaporte',
                'CartaConducao',
            ]);

            $table->string('numeroDocumento')->unique();

            $table->string('telefone')->nullable();

            $table->string('nacionalidade')->nullable();

            $table->string('email')->nullable();

            $table->timestamp('criadoEm')->useCurrent();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hospedes');
    }
};
