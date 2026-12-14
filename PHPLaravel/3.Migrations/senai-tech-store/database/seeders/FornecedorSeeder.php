<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Fornecedor;
use Illuminate\Database\Seeder;

final class FornecedorSeeder extends Seeder {
    // cria 10 distribuidores usando a factory
    public function run(): void {
        Fornecedor::factory()->count(10)->create();
    }
}
