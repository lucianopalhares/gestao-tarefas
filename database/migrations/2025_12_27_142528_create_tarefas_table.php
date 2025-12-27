<?php

declare(strict_types=1);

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
        Schema::create('tarefas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('titulo', 200);
            $table->text('descricao')->nullable();
            $table->uuid('categoria_id');
            $table->enum('prioridade', ['urgente', 'alta', 'media', 'baixa']);
            $table->enum('status', ['pendente', 'em_andamento', 'concluida', 'cancelada'])
                  ->default('pendente');
            $table->dateTime('data_vencimento');
            $table->dateTime('data_conclusao')->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('categoria_id')
                  ->references('id')
                  ->on('categorias')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarefas');
    }
};
