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
         Schema::create('table_conta', function (Blueprint $table) {
            $table->id('id_conta');
            $table->string('banco_conta', 20);
            $table->string('agencia_conta', 8);
            $table->string('numero_conta', 12);
            $table->decimal('saldo_conta', 10, 2)->default(0);
            $table->foreignId('id_usuario')->constrained('users', 'id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_conta');
    }
};
