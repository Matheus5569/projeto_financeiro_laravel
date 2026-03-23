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
        Schema::table('table_conta', function (Blueprint $table) {
            $table->enum('tipo_conta', ['corrente', 'poupanca'])
                  ->default('corrente')
                  ->after('numero_conta'); // Coloca depois do número da conta
        });
    }
    /**
     * Reverse the migrations.
     */
      public function down(): void
    {
        Schema::table('table_conta', function (Blueprint $table) {
            $table->dropColumn('tipo_conta');
        });
    }
};
