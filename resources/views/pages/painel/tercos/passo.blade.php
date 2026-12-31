<x-painel.campo :nome="$base.'.quando'" rotulo="Onde você está no terço" :valor="$parte['quando'] ?? null" ajuda="Exemplo: Na cruz" maxlength="120" />
<x-painel.campo :nome="$base.'.faz'" rotulo="O que rezar" tipo="curto" :valor="$parte['faz'] ?? null" ajuda="Para mostrar a oração em destaque, deixe uma linha em branco antes dela." />
<x-painel.campo :nome="$base.'.conta'" rotulo="Conta que acende no desenho" :valor="$parte['conta'] ?? null" :opcoes="['' => 'Nenhuma'] + App\Models\Terco::CONTAS" />
