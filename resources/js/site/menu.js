import { $, $$, rolagem } from '../comum.js';

/* Gavetas: mouse, toque e teclado (Enter, setas e Esc). */
const grupos = $$('.grupo-menu');
const comMouse = matchMedia('(hover:hover) and (min-width:941px)');
const abre = (grupo, sim) => {
    grupo.classList.toggle('aberta', sim);
    $('.topo', grupo).setAttribute('aria-expanded', sim);
};
const fechaOutros = (grupo) => grupos.forEach((outro) => outro !== grupo && abre(outro, false));

grupos.forEach((grupo) => {
    const botao = $('.topo', grupo);
    const itens = $$('.gaveta a', grupo);
    let espera;

    botao.addEventListener('click', () => {
        const sim = comMouse.matches && grupo.dataset.passou ? true : !grupo.classList.contains('aberta');
        if (comMouse.matches) fechaOutros(grupo);
        abre(grupo, sim);
    });
    grupo.addEventListener('pointerenter', (e) => {
        if (!comMouse.matches || e.pointerType !== 'mouse') return;
        clearTimeout(espera);
        fechaOutros(grupo);
        grupo.dataset.passou = 1;
        abre(grupo, true);
    });
    grupo.addEventListener('pointerleave', (e) => {
        if (!comMouse.matches || e.pointerType !== 'mouse') return;
        espera = setTimeout(() => {
            delete grupo.dataset.passou;
            abre(grupo, false);
        }, 160);
    });
    grupo.addEventListener('focusout', (e) => {
        if (comMouse.matches && e.relatedTarget && !grupo.contains(e.relatedTarget)) abre(grupo, false);
    });
    grupo.addEventListener('keydown', (e) => {
        const i = itens.indexOf(document.activeElement);
        if (e.key === 'Escape' && grupo.classList.contains('aberta')) {
            e.stopPropagation();
            delete grupo.dataset.passou;
            abre(grupo, false);
            botao.focus();
        }
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            abre(grupo, true);
            itens[(i + 1) % itens.length].focus();
        }
        if (e.key === 'ArrowUp' && i > -1) {
            e.preventDefault();
            (itens[i - 1] || botao).focus();
        }
    });
});
document.addEventListener('pointerdown', (e) => {
    if (comMouse.matches) grupos.forEach((grupo) => !grupo.contains(e.target) && abre(grupo, false));
});

/* Menu do celular, em tela cheia. */
const menu = $('#menu');
const botaoMenu = $('#abrir');
function menuMovel(sim) {
    menu.classList.toggle('visivel', sim);
    botaoMenu.setAttribute('aria-expanded', sim);
    botaoMenu.setAttribute('aria-label', sim ? 'Fechar menu' : 'Abrir menu');
    $('path', botaoMenu).setAttribute('d', sim ? 'M6 6l12 12M18 6 6 18' : 'M4 8h16M4 16h16');
    document.body.style.overflow = sim ? 'hidden' : '';
    $('#conteudo').inert = sim;
    $('#rodape').inert = sim;
    if (sim) grupos.forEach((grupo) => abre(grupo, !!$('.gaveta [aria-current]', grupo)));
}
botaoMenu.addEventListener('click', () => menuMovel(!menu.classList.contains('visivel')));
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu.classList.contains('visivel')) {
        menuMovel(false);
        botaoMenu.focus();
    }
});
matchMedia('(min-width:941px)').addEventListener('change', () => menuMovel(false));
/* voltar do navegador pode trazer a página com o menu aberto */
addEventListener('pageshow', (e) => {
    if (e.persisted) {
        menuMovel(false);
        fechaOutros(null);
    }
});

$('[data-topo]').addEventListener('click', (e) => {
    e.preventDefault();
    scrollTo({ top: 0, behavior: rolagem() });
});
