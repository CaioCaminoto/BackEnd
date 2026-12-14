<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // categorias dos insumos industriais
    public function up(): void {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 60)->unique();
            $table->string('slug', 80)->unique();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('categorias');
    }
};
