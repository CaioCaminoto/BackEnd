<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // cria a tabela de produtos ligada a categoria e fornecedor
    public function up(): void {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            // restrictOnDelete: nao deixa apagar categoria/fornecedor que tem produto
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->foreignId('fornecedor_id')->constrained('fornecedores')->restrictOnDelete();
            $table->string('sku', 20)->unique();
            $table->string('nome', 120);
            $table->text('descricao')->nullable();
            $table->decimal('preco', 10, 2);
            $table->integer('estoque')->default(0);
            $table->string('unidade_medida', 10)->default('UN');
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    // desfaz: apaga a tabela
    public function down(): void {
        Schema::dropIfExists('produtos');
    }
};
