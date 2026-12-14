<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder {
    /**
     * Executa a orquestracao da carga de dados da aplicacao.
     */
    public function run(): void {
        // 1. cria as categorias da loja primeiro
        $this->call(CategoriaSeeder::class);

        // 2. cria os fornecedores e distribuidores
        $this->call(FornecedorSeeder::class);

        // 3. cria 100 produtos de informatica associados
        Produto::factory()->count(100)->create();
    }
}
