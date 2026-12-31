export const $ = (seletor, raiz = document) => raiz.querySelector(seletor);
export const $$ = (seletor, raiz = document) => [...raiz.querySelectorAll(seletor)];
export const semAcento = (texto) => texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

/** Quem pede menos movimento no sistema vê tudo parado. */
export const calmo = matchMedia('(prefers-reduced-motion:reduce)');
export const rolagem = () => (calmo.matches ? 'instant' : 'smooth');

/** Faz a mudança com uma transição curta, quando o navegador e a pessoa aceitam. */
export function comTransicao(mudar) {
    if (document.startViewTransition && !calmo.matches) document.startViewTransition(mudar);
    else mudar();
}
