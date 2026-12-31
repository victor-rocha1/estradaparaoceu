import { $, $$, calmo, rolagem } from '../comum.js';

/* A estrada: uma linha que passa pelo centro de cada parada. Deitada no computador, em pé no celular. */
const deitada = (el) => el.matches('.deitada') && innerWidth > 940;

function centro(marco, el) {
    let x = marco.offsetWidth / 2;
    let y = marco.offsetHeight / 2;
    for (let no = marco; no && no !== el; no = no.offsetParent) {
        x += no.offsetLeft;
        y += no.offsetTop;
    }
    return [x, y];
}

function caminhoDeitado(p, inicio, fim) {
    const a = p[0];
    const z = p.at(-1);
    const e = (a[0] - inicio) / 2;
    let d = `M${-inicio} ${a[1] + 34}C${e} ${a[1] + 34} ${e} ${a[1]} ${a[0]} ${a[1]}`;
    for (let i = 1; i < p.length; i++) {
        const m = (p[i - 1][0] + p[i][0]) / 2;
        d += `C${m} ${p[i - 1][1]} ${m} ${p[i][1]} ${p[i][0]} ${p[i][1]}`;
    }
    const sai = p.length % 2 ? 34 : -34;
    const g = (z[0] + fim) / 2;
    return `${d}C${g} ${z[1]} ${g} ${z[1] + sai} ${fim} ${z[1] + sai}`;
}

function caminhoEmPe(p) {
    const a = p[0];
    const z = p.at(-1);
    let d = `M${a[0]} ${Math.max(0, a[1] - 46)}L${a[0]} ${a[1]}`;
    for (let i = 1; i < p.length; i++) {
        const m = (p[i - 1][1] + p[i][1]) / 2;
        d += `C${p[i - 1][0]} ${m} ${p[i][0]} ${m} ${p[i][0]} ${p[i][1]}`;
    }
    return `${d}L${z[0]} ${z[1] + 44}`;
}

const estradas = $$('.estrada');
estradas.forEach((el) => {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('aria-hidden', 'true');
    svg.innerHTML = '<path class="via"/><path class="faixa"/><path class="luz" pathLength="1"/>';
    el.append(svg);
    const tracar = () => {
        const caixa = el.getBoundingClientRect();
        if (!caixa.width) return;
        const pontos = $$('.marco', el).filter((m) => m.offsetParent).map((m) => centro(m, el));
        if (!pontos.length) return;
        const d = deitada(el)
            ? caminhoDeitado(pontos, Math.max(0, caixa.left), document.documentElement.clientWidth - caixa.left)
            : caminhoEmPe(pontos);
        $$('path', svg).forEach((linha) => linha.setAttribute('d', d));
    };
    new ResizeObserver(tracar).observe(el);
    document.fonts?.ready.then(tracar);
});

/* A luz dourada anda com a rolagem. */
if (estradas.length) {
    const andar = () => estradas.forEach((el) => {
        const c = el.getBoundingClientRect();
        const v = deitada(el) ? (innerHeight * 0.95 - c.top) / (innerHeight * 0.6) : (innerHeight * 0.62 - c.top) / c.height;
        el.style.setProperty('--andado', calmo.matches ? 1 : Math.min(1, Math.max(0, v)).toFixed(4));
    });
    let pedido = 0;
    const agendar = () => {
        pedido ||= requestAnimationFrame(() => {
            pedido = 0;
            andar();
        });
    };
    addEventListener('scroll', agendar, { passive: true });
    addEventListener('resize', agendar);
    andar();
}

/* Vida de Jesus: uma etapa por vez. */
const etapas = $$('.etapa');
export function verEtapa(id) {
    etapas.forEach((e) => e.classList.toggle('vista', e.id === id));
    $$('.etapas-nav [data-etapa]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.etapa === id));
}
if (etapas.length) {
    document.addEventListener('click', (e) => {
        const botao = e.target.closest('[data-etapa]');
        if (!botao) return;
        verEtapa(botao.dataset.etapa);
        if (botao.closest('.etapas-nav')) return;
        const abas = $('.etapas-nav');
        abas.scrollIntoView({ behavior: rolagem() });
        $(`[data-etapa="${botao.dataset.etapa}"]`, abas).focus({ preventScroll: true });
    });
}
