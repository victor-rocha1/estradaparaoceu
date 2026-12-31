import { $, comTransicao } from '../comum.js';

const botao = $('#tema');
const escuro = () => document.documentElement.dataset.tema === 'escuro';
const rotular = () => botao.setAttribute('aria-label', escuro() ? 'Usar modo claro' : 'Usar modo escuro');

botao.addEventListener('click', () => {
    const novo = escuro() ? 'claro' : 'escuro';
    try {
        localStorage.setItem('tema', novo);
    } catch {
        // navegação privada: a escolha vale só nesta página
    }
    comTransicao(() => {
        document.documentElement.dataset.tema = novo;
        $('meta[name=theme-color]').content = novo === 'escuro' ? '#0f1a2b' : '#162a47';
        rotular();
    });
});
rotular();
