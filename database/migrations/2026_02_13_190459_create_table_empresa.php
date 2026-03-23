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
           Schema::create('table_empresa', function (Blueprint $table) {
            $table->id('id_empresa');
            $table->string('nome_empresa', 45);
            $table->string('telefone_empresa', 14)->nullable();
            $table->string('endereco_empresa', 200)->nullable();
            $table->foreignId('id_usuario')->constrained('users', 'id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_empresa');
    }
};
