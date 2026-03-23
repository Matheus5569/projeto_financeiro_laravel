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
        Schema::table('users', function (Blueprint $table) {
            // ADICIONA seus campos na tabela users que JÁ EXISTE
            $table->string('nome_usuario', 45)->nullable()->after('id'); // ← ADICIONAR nullable()
            $table->date('date_cadastro')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nome_usuario', 'date_cadastro']);
        });
    }
};
