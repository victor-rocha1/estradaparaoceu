import { $ } from '../comum.js';

/* Menu do celular */
const lado = $('#lado');
$('[data-menu]').addEventListener('click', ({ currentTarget: botao }) => {
    const aberto = lado.classList.toggle('visivel');
    botao.setAttribute('aria-expanded', aberto);
    botao.setAttribute('aria-label', aberto ? 'Fechar menu' : 'Abrir menu');
});

/* Aviso curto no rodapé da tela */
const caixa = $('#recado');
let tempo;
export function recado(texto) {
    caixa.textContent = texto;
    caixa.classList.add('visivel');
    clearTimeout(tempo);
    tempo = setTimeout(() => caixa.classList.remove('visivel'), 3600);
}
const pronto = caixa.dataset.recado || $('#ficha')?.dataset.recado;
if (pronto) setTimeout(() => recado(pronto), 150);

/* Pergunta antes de algo que tira ou perde conteúdo */
export function perguntar({ titulo, texto, sim, nao }) {
    const janela = $('#pergunta');
    const criar = (tag, dados) => Object.assign(document.createElement(tag), dados);
    const acoes = criar('div', { className: 'acoes' });
    const confirma = criar('button', { className: 'botao cheio', type: 'button', textContent: sim });
    const desiste = criar('button', { className: 'botao', type: 'button', textContent: nao });
    acoes.append(confirma, desiste);
    janela.replaceChildren(criar('h2', { id: 'pergunta-t', textContent: titulo }), criar('p', { textContent: texto }), acoes);
    return new Promise((responder) => {
        let resposta = false;
        confirma.onclick = () => {
            resposta = true;
            janela.close();
        };
        desiste.onclick = () => janela.close();
        janela.onclose = () => responder(resposta);
        janela.showModal();
        desiste.focus();
    });
}
