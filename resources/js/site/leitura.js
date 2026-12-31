import { $, $$, rolagem } from '../comum.js';

/* Barra de progresso do capítulo e índice preso da Missa. */
const capitulo = $('[data-progresso]');
const botoes = $$('.indice [data-ir]');
const partes = botoes.map((b) => document.getElementById(b.dataset.ir)).filter(Boolean);

if (capitulo || partes.length) {
    let atual;
    document.documentElement.classList.toggle('lendo', !!capitulo);
    const rolar = () => {
        if (capitulo) {
            const c = capitulo.getBoundingClientRect();
            const lido = Math.min(1, Math.max(0, -c.top / (c.height - innerHeight * 0.7)));
            document.documentElement.style.setProperty('--lido', lido.toFixed(4));
        }
        if (!partes.length) return;
        let parte = partes[0];
        partes.forEach((p) => {
            if (p.getBoundingClientRect().top < innerHeight * 0.38) parte = p;
        });
        if (parte === atual) return;
        atual = parte;
        botoes.forEach((b) => {
            const aqui = b.dataset.ir === parte.id;
            b.classList.toggle('aqui', aqui);
            if (aqui) b.setAttribute('aria-current', 'true');
            else b.removeAttribute('aria-current');
            if (aqui && innerWidth <= 940) b.parentElement.scrollTo({ left: b.offsetLeft - 20, behavior: 'smooth' });
        });
    };
    let pedido = 0;
    const agendar = () => {
        pedido ||= requestAnimationFrame(() => {
            pedido = 0;
            rolar();
        });
    };
    addEventListener('scroll', agendar, { passive: true });
    addEventListener('resize', agendar);
    rolar();
    document.addEventListener('click', (e) => {
        const botao = e.target.closest('[data-ir]');
        if (botao) document.getElementById(botao.dataset.ir)?.scrollIntoView({ behavior: rolagem() });
    });
}

/* Endereço de um momento da Missa: /missa#gloria abre aquele momento. */
const alvo = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
if (alvo?.matches('details')) {
    alvo.open = true;
    alvo.scrollIntoView();
}
