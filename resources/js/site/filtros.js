import { $, $$, comTransicao, semAcento } from '../comum.js';

/* Filtros e busca trabalham juntos. O filtro inicial pode vir no endereço: /santos?f=apostolos */
const pagina = $('#conteudo');
const botoes = $$('[data-filtro]', pagina);
const campo = $('[data-busca]', pagina);

if (botoes.length || campo) {
    const secoes = $$('[data-secao]', pagina);
    const itens = $$('[data-item]', pagina);
    const listas = $$('[data-lista]', pagina);
    const vazio = $('[data-vazio]', pagina);
    const pedido = new URLSearchParams(location.search).get('f');
    let filtro = botoes.some((b) => b.dataset.filtro === pedido) ? pedido : 'todos';

    const combinaFiltro = (item) => {
        if (filtro === 'todos') return true;
        const secao = item.closest('[data-secao]');
        return secao ? secao.dataset.secao === filtro : (item.dataset.marcas || '').split(' ').includes(filtro);
    };
    const aplicar = () => {
        const busca = semAcento((campo?.value || '').trim());
        let total = 0;
        botoes.forEach((b) => b.setAttribute('aria-pressed', b.dataset.filtro === filtro));
        itens.forEach((item) => {
            const mostra = combinaFiltro(item) && semAcento(item.dataset.item).includes(busca);
            item.hidden = !mostra;
            item.style.display = mostra ? '' : 'none';
            total += mostra;
        });
        const temVisivel = (raiz) => $$('[data-item]', raiz).some((item) => !item.hidden);
        secoes.forEach((s) => {
            s.hidden = $('[data-item]', s) ? !temVisivel(s) : (filtro !== 'todos' && s.dataset.secao !== filtro) || busca !== '';
        });
        listas.forEach((l) => {
            if (l.matches('.secao')) l.hidden = $('[data-item]', l) ? !temVisivel(l) : filtro !== 'todos' || busca !== '';
        });
        if (vazio) vazio.hidden = total > 0;
        if (itens.length) $('#aviso').textContent = `${total} ${total === 1 ? 'resultado' : 'resultados'}`;
    };

    pagina.addEventListener('click', (e) => {
        const botao = e.target.closest('[data-filtro]');
        if (botao) {
            filtro = botao.dataset.filtro;
            botao.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
            comTransicao(aplicar);
        }
        if (e.target.closest('[data-limpa]')) {
            filtro = 'todos';
            if (campo) campo.value = '';
            aplicar();
            (campo || botoes[0]).focus();
        }
    });
    campo?.addEventListener('input', aplicar);
    if (filtro !== 'todos' || campo?.value) aplicar();
}
