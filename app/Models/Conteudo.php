<?php

namespace App\Models;

use App\Enums\Categoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/** Jesus, Maria, santos, orações, Missa e reflexões. O que é próprio de cada um fica em tabela 1 para 1. */
class Conteudo extends Model
{
    use Publicavel;

    protected $fillable = ['secao_id', 'categoria', 'slug', 'titulo', 'rotulo', 'referencia', 'marcador', 'chamada', 'rodape', 'citacao', 'texto', 'aplicacao', 'icone', 'link_destino', 'link_texto', 'foto_id', 'ordem'];

    protected $casts = ['categoria' => Categoria::class];

    /** O endereço nasce do título e não muda mais, para os links compartilhados continuarem valendo. */
    public static function slugLivre(Categoria $categoria, string $titulo): string
    {
        $base = Str::limit(Str::slug($titulo), 70, '') ?: 'item';
        $ocupado = fn (string $slug) => self::where('categoria', $categoria)->where('slug', $slug)->exists()
            || ($categoria === Categoria::Oracoes && Terco::where('slug', $slug)->exists());
        for ($slug = $base, $n = 2; $ocupado($slug); $n++) {
            $slug = "$base-$n";
        }

        return $slug;
    }

    public function secao(): BelongsTo
    {
        return $this->belongsTo(Secao::class);
    }

    public function foto(): BelongsTo
    {
        return $this->belongsTo(Foto::class);
    }

    public function santo(): HasOne
    {
        return $this->hasOne(Santo::class);
    }

    public function momento(): HasOne
    {
        return $this->hasOne(MomentoMissa::class);
    }

    public function acontecimento(): HasOne
    {
        return $this->hasOne(Acontecimento::class);
    }

    public function marcas(): BelongsToMany
    {
        return $this->belongsToMany(Marca::class, 'conteudo_marcas')->orderBy('ordem');
    }

    /** A linha dourada acima do título, na leitura. */
    public function chapeu(): ?string
    {
        return match (true) {
            (bool) $this->acontecimento?->misterio => $this->acontecimento->misterio.'º '.$this->secao->misterios?->noSingular(),
            $this->categoria === Categoria::Jesus && $this->secao->etapa() => $this->secao->nome,
            $this->categoria === Categoria::Santos => $this->santo?->festa,
            $this->categoria === Categoria::Oracoes => 'Oração',
            default => $this->rotulo,
        };
    }

    /** A linha logo abaixo do título, na leitura. */
    public function linhaFina(): string
    {
        $partes = $this->categoria === Categoria::Santos
            ? [$this->santo?->epoca, $this->marcas->pluck('nome')->join(', ')]
            : [$this->referencia, $this->acontecimento?->fruto ? 'Fruto: '.$this->acontecimento->fruto : null];

        return collect($partes)->filter()->join('. ');
    }

    public function url(): string
    {
        return $this->categoria === Categoria::Missa && $this->secao->parteDaMissa()
            ? route('missa').'#'.$this->slug
            : route($this->categoria->value.'.ler', $this->slug);
    }

    public function nomeNoPainel(): string
    {
        return $this->titulo;
    }

    public function detalheNoPainel(): string
    {
        return match ($this->categoria) {
            Categoria::Reflexoes => (string) $this->rotulo,
            Categoria::Santos => collect([$this->santo?->festa, $this->santo?->epoca])->filter()->join('. ') ?: $this->secao->nome,
            default => $this->referencia ?? $this->secao->nome,
        };
    }

    public function urlNoPainel(): string
    {
        return route('painel.conteudos.editar', [$this->categoria, $this->id]);
    }
}
