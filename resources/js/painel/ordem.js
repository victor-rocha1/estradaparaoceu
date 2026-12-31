import { $, $$ } from '../comum.js';
import { recado } from './geral.js';
import { filtrar } from './lista.js';

const FALHOU = 'Não foi possível salvar. Recarregue a página e tente de novo.';

async function enviar(url, dados) {
    const resposta = await fetch(url, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content },
        body: JSON.stringify(dados),
    });
    // Sessão encerrada: o servidor manda para a tela de entrada.
    if (!resposta.ok || resposta.redirected) throw new Error(FALHOU);
    recado((await resposta.json()).recado);
}

/* Uma gravação de cada vez, para a última mudança ser a que fica. */
let fila = Promise.resolve();
const salvar = (url, dados) => {
    fila = fila.then(() => enviar(url, dados)).catch(() => recado(FALHOU));
};

/* Ordem das listas: arrastando ou pelos botões, que também servem ao teclado e ao celular */
const linhas = (lista) => $$(':scope > .lin', lista);
const travar = (lista) => linhas(lista).forEach((linha, i, todas) => {
    $('[data-sobe]', linha).disabled = i === 0;
    $('[data-desce]', linha).disabled = i === todas.length - 1;
});
const gravar = (lista) => {
    travar(lista);
    salvar(lista.dataset.ordem, { ids: linhas(lista).map((l) => l.dataset.id) });
};

$$('[data-ordem]').forEach((lista) => {
    let pego = null;
    let antes = '';
    const ids = () => linhas(lista).map((l) => l.dataset.id).join();
    travar(lista);
    lista.addEventListener('click', (e) => {
        const botao = e.target.closest('[data-sobe],[data-desce]');
        if (!botao) return;
        const sobe = 'sobe' in botao.dataset;
        const linha = botao.closest('.lin');
        const vizinha = sobe ? linha.previousElementSibling : linha.nextElementSibling;
        if (!vizinha) return;
        vizinha[sobe ? 'before' : 'after'](linha);
        gravar(lista);
        (botao.disabled ? $(sobe ? '[data-desce]' : '[data-sobe]', linha) : botao).focus();
    });
    lista.addEventListener('pointerdown', (e) => {
        const linha = e.target.closest('.ordenando .lin');
        if (linha) linha.draggable = !e.target.closest('button');
    });
    lista.addEventListener('dragstart', (e) => {
        pego = e.target.closest('.ordenando .lin');
        if (!pego) return;
        antes = ids();
        pego.classList.add('indo');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', '');
    });
    lista.addEventListener('dragover', (e) => {
        const linha = e.target.closest('.lin');
        if (!pego || !linha) return;
        e.preventDefault();
        if (linha === pego) return;
        const caixa = linha.getBoundingClientRect();
        linha[e.clientY < caixa.top + caixa.height / 2 ? 'before' : 'after'](pego);
    });
    lista.addEventListener('drop', (e) => pego && e.preventDefault());
    lista.addEventListener('dragend', () => {
        if (!pego) return;
        pego.classList.remove('indo');
        pego.draggable = false;
        pego = null;
        if (ids() !== antes) gravar(lista);
    });
});

/* Botão "Mudar a ordem" das listas: mostra tudo, sem filtro, enquanto ordena */
$('[data-ordenar]')?.addEventListener('click', ({ currentTarget: botao }) => {
    const ordenando = $('#mesa').classList.toggle('ordenando');
    botao.setAttribute('aria-pressed', ordenando);
    botao.textContent = ordenando ? 'Concluir' : 'Mudar a ordem';
    $('[data-buscar]').value = '';
    $$('[data-filtro]').forEach((b, i) => b.setAttribute('aria-pressed', !i));
    filtrar();
    $('.ferramentas').style.display = ordenando ? 'none' : '';
});

/* Capítulo em destaque: salva ao escolher */
$('[data-destaque]')?.addEventListener('change', ({ currentTarget: form, target }) => {
    salvar(form.action, { capitulo_id: target.value || null });
});
