<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // semana 18: coluna opcional para a foto do produto
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table): void {
            $table->string('imagem')->nullable()->after('estoque');
        });
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table): void {
            $table->dropColumn('imagem');
        });
    }
};
