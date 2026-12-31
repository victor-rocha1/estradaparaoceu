<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tercos', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('titulo', 120);
            $table->string('duracao', 60)->nullable();
            $table->string('chamada')->nullable();
            $table->text('introducao')->nullable();
            $table->string('dica_titulo', 80)->nullable();
            $table->text('dica_texto')->nullable();
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->string('estado', 10)->default('rascunho');
            $table->string('revisor', 120)->nullable();
            $table->dateTime('publicado_em')->nullable();
            $table->foreignId('publicado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        DB::statement("ALTER TABLE tercos ADD CONSTRAINT tercos_estado CHECK (estado IN ('rascunho','revisao','publicado'))");
        DB::statement("ALTER TABLE tercos ADD CONSTRAINT tercos_publicacao CHECK (estado <> 'publicado' OR (TRIM(COALESCE(revisor,'')) <> '' AND publicado_em IS NOT NULL))");

        Schema::create('terco_passos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('terco_id')->constrained('tercos')->cascadeOnDelete();
            $table->unsignedSmallInteger('ordem');
            $table->string('quando', 120);
            $table->text('faz');
            $table->string('conta', 10)->nullable(); // a conta que acende no desenho; não estava no plano do banco
            $table->index(['terco_id', 'ordem'], 'passos_ordem');
        });

        // As sete dores, os pedidos da Misericórdia.
        Schema::create('terco_meditacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('terco_id')->constrained('tercos')->cascadeOnDelete();
            $table->unsignedSmallInteger('ordem');
            $table->string('titulo', 120);
            $table->string('referencia', 80)->nullable();
            $table->text('texto');
            $table->index(['terco_id', 'ordem'], 'meditacoes_ordem');
        });

        Schema::create('terco_oracoes', function (Blueprint $table) {
            $table->foreignId('terco_id')->constrained('tercos')->cascadeOnDelete();
            $table->foreignId('conteudo_id')->constrained('conteudos')->restrictOnDelete();
            $table->unsignedSmallInteger('ordem');
            $table->primary(['terco_id', 'conteudo_id']);
        });

        Schema::create('inicio_cartoes', function (Blueprint $table) {
            $table->id();
            $table->string('destino', 40)->unique();
            $table->string('titulo', 60);
            $table->string('texto');
            $table->string('icone', 20);
            $table->unsignedSmallInteger('ordem');
        });

        // Uma linha só. Sem capítulo: vale o capítulo publicado mais recente.
        Schema::create('inicio_destaque', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->default(1)->primary();
            $table->foreignId('capitulo_id')->nullable()->constrained('capitulos')->nullOnDelete();
        });
        DB::statement('ALTER TABLE inicio_destaque ADD CONSTRAINT destaque_unico CHECK (id = 1)');
    }

    public function down(): void
    {
        foreach (['inicio_destaque', 'inicio_cartoes', 'terco_oracoes', 'terco_meditacoes', 'terco_passos', 'tercos'] as $tabela) {
            Schema::dropIfExists($tabela);
        }
    }
};
