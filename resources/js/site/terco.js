import { $, $$ } from '../comum.js';

/* Terço: o passo tocado, ou sob o mouse, acende a conta dele no desenho. */
const contas = $('.contas');
if (contas) {
    const passos = $$('.passo');
    const acender = (conta) => {
        contas.classList.toggle('foco', !!conta);
        $$('[data-c]', contas).forEach((c) => c.classList.toggle('acesa', c.dataset.c === conta));
    };
    const escolhido = () => passos.find((p) => p.getAttribute('aria-pressed') === 'true')?.dataset.conta;
    passos.forEach((passo) => {
        passo.addEventListener('click', () => {
            const ligar = passo.getAttribute('aria-pressed') !== 'true';
            passos.forEach((p) => p.setAttribute('aria-pressed', p === passo && ligar));
            acender(escolhido());
        });
        passo.addEventListener('pointerenter', (e) => e.pointerType === 'mouse' && acender(passo.dataset.conta));
        passo.addEventListener('pointerleave', (e) => e.pointerType === 'mouse' && acender(escolhido()));
    });
    /* No celular, só os mistérios de hoje começam abertos. */
    if (innerWidth <= 620) {
        $$('.grupo').forEach((grupo) => {
            grupo.open = grupo.dataset.hoje === 'true';
        });
    }
}
