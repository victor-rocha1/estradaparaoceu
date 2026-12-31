import { $, $$, semAcento } from '../comum.js';

/* Filtro por estado e busca */
const campo = $('[data-buscar]');
const botoes = $$('[data-filtro]');

export function filtrar() {
    const busca = semAcento(campo.value.trim());
    const estado = botoes.find((b) => b.getAttribute('aria-pressed') === 'true').dataset.filtro;
    let total = 0;
    $$('.lin').forEach((linha) => {
        const noAr = linha.dataset.estado === 'publicado';
        const mostra = (!estado || noAr === (estado === 'publicado')) && semAcento(linha.dataset.busca).includes(busca);
        linha.hidden = !mostra;
        total += mostra;
    });
    $$('.conjunto').forEach((grupo) => {
        grupo.hidden = !$('.lin:not([hidden])', grupo);
    });
    $('[data-nada]').hidden = total > 0;
}

if (campo) {
    campo.addEventListener('input', filtrar);
    botoes.forEach((botao) => botao.addEventListener('click', () => {
        botoes.forEach((b) => b.setAttribute('aria-pressed', b === botao));
        filtrar();
    }));
    if (campo.value) filtrar();
}
