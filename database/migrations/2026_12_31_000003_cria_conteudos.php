<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fotos', function (Blueprint $table) {
            $table->id();
            $table->string('arquivo', 190)->unique();
            $table->string('descricao', 190); // texto alternativo
            $table->string('credito'); // autor e licença
            $table->string('posicao', 20)->default('50% 20%'); // enquadramento
            $table->timestamps();
        });
        DB::statement("ALTER TABLE fotos ADD CONSTRAINT fotos_credito CHECK (TRIM(credito) <> '')");

        Schema::create('secoes', function (Blueprint $table) {
            $table->id();
            $table->string('categoria', 12);
            $table->string('slug', 60);
            $table->string('nome', 80);
            $table->string('texto', 500)->nullable();
            $table->string('referencia', 80)->nullable();
            $table->unsignedSmallInteger('ordem');
            $table->unique(['categoria', 'slug'], 'secoes_slug');
            $table->unique(['id', 'categoria'], 'secoes_par');
        });
        DB::statement("ALTER TABLE secoes ADD CONSTRAINT secoes_categoria CHECK (categoria IN ('jesus','maria','santos','oracoes','missa','reflexoes'))");

        Schema::create('conteudos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('secao_id');
            $table->string('categoria', 12); // repete a da seção; a chave composta garante que é a mesma
            $table->string('slug', 80);
            $table->string('titulo', 160);
            $table->string('rotulo', 60)->nullable(); // "Dogma", "Sagrada Escritura"
            $table->string('referencia', 190)->nullable();
            $table->string('marcador', 40)->nullable(); // destaque do cartão: "325", "Lc 15"
            $table->string('chamada')->nullable(); // texto do cartão
            $table->string('rodape', 190)->nullable(); // linha pequena do cartão
            $table->string('citacao', 500)->nullable();
            $table->mediumText('texto')->nullable(); // parágrafos separados por linha em branco, sem HTML
            $table->text('aplicacao')->nullable(); // "Para a nossa vida" e equivalentes
            $table->string('icone', 20)->nullable();
            $table->string('link_destino', 120)->nullable();
            $table->string('link_texto', 80)->nullable();
            $table->foreignId('foto_id')->nullable()->constrained('fotos')->restrictOnDelete();
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->string('estado', 10)->default('rascunho');
            $table->string('revisor', 120)->nullable();
            $table->dateTime('publicado_em')->nullable();
            $table->foreignId('publicado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['categoria', 'slug'], 'conteudos_slug');
            $table->index(['secao_id', 'estado', 'ordem'], 'conteudos_lista');
            $table->foreign(['secao_id', 'categoria'], 'conteudos_secao')->references(['id', 'categoria'])->on('secoes')->restrictOnDelete();
        });
        DB::statement("ALTER TABLE conteudos ADD CONSTRAINT conteudos_estado CHECK (estado IN ('rascunho','revisao','publicado'))");
        DB::statement("ALTER TABLE conteudos ADD CONSTRAINT conteudos_publicacao CHECK (estado <> 'publicado' OR (TRIM(COALESCE(revisor,'')) <> '' AND publicado_em IS NOT NULL))");

        Schema::create('santos', function (Blueprint $table) {
            $table->foreignId('conteudo_id')->primary()->constrained('conteudos')->cascadeOnDelete();
            $table->string('festa', 60);
            $table->string('epoca', 80)->nullable();
        });

        // Filtros da página Santos.
        Schema::create('marcas', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('nome', 60)->unique();
            $table->unsignedSmallInteger('ordem')->default(0);
        });

        Schema::create('conteudo_marcas', function (Blueprint $table) {
            $table->foreignId('conteudo_id')->constrained('conteudos')->cascadeOnDelete();
            $table->foreignId('marca_id')->constrained('marcas')->cascadeOnDelete();
            $table->primary(['conteudo_id', 'marca_id']);
        });

        Schema::create('momentos_missa', function (Blueprint $table) {
            $table->foreignId('conteudo_id')->primary()->constrained('conteudos')->cascadeOnDelete();
            $table->string('posicao', 40)->nullable();
            $table->text('sacerdote')->nullable();
            $table->text('povo')->nullable();
        });

        // Vida de Jesus; alguns acontecimentos são mistérios do Terço.
        Schema::create('acontecimentos', function (Blueprint $table) {
            $table->foreignId('conteudo_id')->primary()->constrained('conteudos')->cascadeOnDelete();
            $table->unsignedTinyInteger('misterio')->nullable();
            $table->string('fruto', 60)->nullable();
        });
        DB::statement('ALTER TABLE acontecimentos ADD CONSTRAINT ac_misterio CHECK (misterio IS NULL OR misterio BETWEEN 1 AND 5)');

        // Etapa da vida de Jesus que também é um grupo de mistérios, com os dias em que se reza.
        Schema::create('grupos_misterios', function (Blueprint $table) {
            $table->foreignId('secao_id')->primary()->constrained('secoes')->cascadeOnDelete();
            $table->string('nome', 40);
            $table->set('dias', ['dom', 'seg', 'ter', 'qua', 'qui', 'sex', 'sab']);
        });
    }

    public function down(): void
    {
        foreach (['grupos_misterios', 'acontecimentos', 'momentos_missa', 'conteudo_marcas', 'marcas', 'santos', 'conteudos', 'secoes', 'fotos'] as $tabela) {
            Schema::dropIfExists($tabela);
        }
    }
};
