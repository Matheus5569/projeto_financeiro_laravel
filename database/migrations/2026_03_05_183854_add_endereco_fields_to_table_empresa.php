<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_empresa', function (Blueprint $table) {
            $table->string('cep', 9)->nullable()->after('endereco_empresa');
            $table->string('rua', 100)->nullable()->after('cep');
            $table->string('numero', 10)->nullable()->after('rua');
            $table->string('complemento', 50)->nullable()->after('numero');
            $table->string('bairro', 50)->nullable()->after('complemento');
            $table->string('cidade', 50)->nullable()->after('bairro');
            $table->string('estado', 2)->nullable()->after('cidade');
        });
    }

    public function down(): void
    {
        Schema::table('table_empresa', function (Blueprint $table) {
            $table->dropColumn(['cep', 'rua', 'numero', 'complemento', 'bairro', 'cidade', 'estado']);
        });
    }
};