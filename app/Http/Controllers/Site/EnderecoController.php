<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Capitulo;
use App\Models\Conteudo;
use App\Models\Terco;
use App\Support\ImagemDeCompartilhar;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** O que os buscadores e os aplicativos de mensagem pedem. */
class EnderecoController extends Controller
{
    public function sitemap(): Response
    {
        $capitulos = Capitulo::publicados()->with('livro')->get();
        $conteudos = Conteudo::publicados()->with('secao')->get();
        $tercos = Terco::publicados()->get();

        $paginas = collect([url('/') => null]);
        $por = fn ($itens, callable $endereco) => $itens->groupBy($endereco)->map->max('updated_at')->each(fn ($data, $url) => $paginas->put($url, $data));

        $por($capitulos, fn () => route('biblia'));
        $por($capitulos, fn (Capitulo $c) => $c->livro->url());
        $por($capitulos, fn (Capitulo $c) => $c->url());
        $por($tercos, fn () => route('oracoes'));
        $por($tercos, fn (Terco $t) => $t->url());
        $por($conteudos, fn (Conteudo $c) => route($c->categoria->value));
        // Os momentos da Missa são lidos na própria página dela.
        $por($conteudos->reject(fn (Conteudo $c) => str_contains($c->url(), '#')), fn (Conteudo $c) => $c->url());

        return response()->view('sitemap', ['paginas' => $paginas])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow:\n\nSitemap: ".url('sitemap.xml')."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function compartilhar(Request $request): Response
    {
        return response(ImagemDeCompartilhar::desenhar((string) $request->query('titulo'), $request->query('secao')))
            ->withHeaders(['Content-Type' => 'image/jpeg', 'Cache-Control' => 'public, max-age=2592000']);
    }
}
