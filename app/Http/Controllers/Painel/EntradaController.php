<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Contracts\User as ContaGoogle;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class EntradaController extends Controller
{
    public function mostrar(Request $request): View|RedirectResponse
    {
        return $request->user()?->podeUsarPainel() ? to_route('painel.geral') : view('pages.painel.entrar');
    }

    public function irAoGoogle(): Response
    {
        if (blank(config('services.google.client_id')) || blank(config('services.google.client_secret'))) {
            return $this->recusar('A entrada com o Google ainda não foi configurada neste servidor.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function voltarDoGoogle(Request $request): RedirectResponse
    {
        if ($request->has('error')) {
            return $this->recusar('Não foi possível entrar. Tente de novo.');
        }

        try {
            $conta = Socialite::driver('google')->user();
        } catch (Throwable $erro) {
            // Volta vencida, link repetido ou o Google fora do ar.
            report($erro);

            return $this->recusar('Não foi possível entrar. Tente de novo.');
        }

        $user = $this->donoDa($conta);
        if (! $user?->podeUsarPainel()) {
            return $this->recusar('Esta conta não tem acesso ao painel.');
        }

        $user->forceFill(['google_id' => $conta->getId(), 'ultimo_acesso_em' => now()])->save();
        Auth::login($user);

        return redirect()->intended(route('painel.geral'));
    }

    public function sair(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('painel.entrar');
    }

    /** A primeira entrada é pelo e-mail cadastrado; depois vale só a conta Google, que não muda de dono. */
    private function donoDa(ContaGoogle $conta): ?User
    {
        if (blank($conta->getId()) || ($conta->getRaw()['email_verified'] ?? false) !== true) {
            return null;
        }

        return User::firstWhere('google_id', $conta->getId())
            ?? User::whereNull('google_id')->firstWhere('email', Str::lower((string) $conta->getEmail()));
    }

    private function recusar(string $aviso): RedirectResponse
    {
        return to_route('painel.entrar')->with('aviso', $aviso);
    }
}
