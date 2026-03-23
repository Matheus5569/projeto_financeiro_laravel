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
        Schema::create('table_movimento', function (Blueprint $table) {
            $table->id('id_movimento');
            $table->smallInteger('tipo_movimento'); // 1=Entrada, 2=Saída
            $table->date('data_movimento');
            $table->decimal('valor_movimento', 10, 2); // decimal que tem total e places
            $table->string('obs_movimento', 45)->nullable();

            // Chaves estrangeiras
            $table->foreignId('id_usuario')->constrained('users', 'id');
            $table->foreignId('id_conta')->constrained('table_conta', 'id_conta');
            $table->foreignId('id_empresa')->constrained('table_empresa', 'id_empresa');
            $table->foreignId('id_categoria')->constrained('table_categoria', 'id_categoria');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_movimento');
    }
};
