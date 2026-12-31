<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Foto extends Model
{
    protected $fillable = ['arquivo', 'descricao', 'credito', 'posicao'];

    protected $attributes = ['posicao' => '50% 20%'];

    /** @var array<string, string> fotos que só existem na prévia: arquivo => imagem embutida na página */
    private static array $soNaPrevia = [];

    /** O nome do arquivo é sempre gerado aqui: o nome que veio do aparelho nunca é usado. */
    public static function guardar(string $webp, string $credito, string $descricao, bool $previa = false): self
    {
        $arquivo = 'fotos/'.Str::lower((string) Str::ulid()).'.webp';
        if ($previa) {
            self::$soNaPrevia[$arquivo] = 'data:image/webp;base64,'.base64_encode($webp);
        } else {
            Storage::disk('public')->put($arquivo, $webp);
        }

        return self::create(compact('arquivo', 'credito', 'descricao'));
    }

    /** Apaga a foto e o arquivo. Foto em uso fica: devolve false. */
    public function apagar(): bool
    {
        if ($this->conteudos()->exists()) {
            return false;
        }
        $this->delete();

        return Storage::disk('public')->delete($this->arquivo);
    }

    public function url(): string
    {
        return self::$soNaPrevia[$this->arquivo] ?? asset('storage/'.$this->arquivo);
    }

    public function conteudos(): HasMany
    {
        return $this->hasMany(Conteudo::class);
    }
}
