<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livros', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('nome', 60)->unique();
            $table->char('testamento', 2);
            $table->unsignedSmallInteger('ordem');
            $table->text('resumo')->nullable();
            $this->publicacao($table);
            $table->timestamps();
        });
        DB::statement("ALTER TABLE livros ADD CONSTRAINT livros_testamento CHECK (testamento IN ('AT','NT'))");
        $this->regrasDePublicacao('livros');

        Schema::create('capitulos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livro_id')->constrained('livros')->restrictOnDelete();
            $table->unsignedSmallInteger('numero');
            $table->string('titulo', 160);
            $table->text('resumo')->nullable();
            $this->publicacao($table);
            $table->timestamps();
            $table->unique(['livro_id', 'numero'], 'capitulos_numero');
            $table->index(['estado', 'publicado_em'], 'capitulos_recentes');
        });
        DB::statement('ALTER TABLE capitulos ADD CONSTRAINT capitulos_positivo CHECK (numero > 0)');
        $this->regrasDePublicacao('capitulos');

        Schema::create('passagens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capitulo_id')->constrained('capitulos')->cascadeOnDelete();
            $table->unsignedSmallInteger('ordem');
            $table->string('versiculos', 20)->nullable();
            $table->string('titulo', 160);
            $table->text('resumo')->nullable();
            $table->text('explicacao')->nullable();
            $table->text('catecismo')->nullable();
            $table->text('complemento')->nullable(); // o que vem depois do trecho do Catecismo
            $table->index(['capitulo_id', 'ordem'], 'passagens_ordem');
        });
    }

    private function publicacao(Blueprint $table): void
    {
        $table->string('estado', 10)->default('rascunho');
        $table->string('revisor', 120)->nullable();
        $table->dateTime('publicado_em')->nullable();
        $table->foreignId('publicado_por')->nullable()->constrained('users')->nullOnDelete();
    }

    /** O banco recusa publicado sem revisor, mesmo se o código falhar. */
    private function regrasDePublicacao(string $tabela): void
    {
        DB::statement("ALTER TABLE $tabela ADD CONSTRAINT {$tabela}_estado CHECK (estado IN ('rascunho','revisao','publicado'))");
        DB::statement("ALTER TABLE $tabela ADD CONSTRAINT {$tabela}_publicacao CHECK (estado <> 'publicado' OR (TRIM(COALESCE(revisor,'')) <> '' AND publicado_em IS NOT NULL))");
    }

    public function down(): void
    {
        Schema::dropIfExists('passagens');
        Schema::dropIfExists('capitulos');
        Schema::dropIfExists('livros');
    }
};
