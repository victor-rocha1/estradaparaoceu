import { $ } from '../comum.js';
import { verEtapa } from './estrada.js';

/*
 * Cada leitura tem página e endereço próprios. Vindo de uma lista, ela abre em uma janela por cima,
 * com o mesmo endereço. Se algo falhar, o link segue normal para a página.
 */
const janela = $('#janela');
const paginaDeBaixo = location.pathname;
const tituloDeBaixo = document.title;
let origem = null;

async function mostrar(url) {
    const resposta = await fetch(url);
    const pagina = new DOMParser().parseFromString(await resposta.text(), 'text/html');
    const leitura = $('[data-leitura]', pagina);
    if (!resposta.ok || !leitura) throw new Error('Sem leitura neste endereço.');

    janela.className = leitura.className;
    janela.replaceChildren(...leitura.childNodes);
    document.title = pagina.title;
    if (!janela.open) {
        janela.showModal();
        document.body.style.overflow = 'hidden';
    }
    const link = $(`main a[href="${url}"]`);
    const etapa = link?.closest('.etapa');
    if (etapa) verEtapa(etapa.id);
    if (link) origem = link;
    $('.rola', janela).scrollTop = 0;
    $('#janela-titulo', janela).focus({ preventScroll: true });
}

function fechar() {
    if (!janela.open) return;
    janela.close();
    document.body.style.overflow = '';
    document.title = tituloDeBaixo;
    if (origem?.isConnected) origem.focus({ preventScroll: true });
    origem = null;
}

document.addEventListener('click', (e) => {
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.button) return;
    const link = e.target.closest('a[data-janela]');
    // Na página da própria leitura não há lista por baixo: Anterior e Próximo só mudam de página.
    if (link && $('main [data-leitura]')) return;
    if (link) {
        e.preventDefault();
        const dentro = janela.contains(link);
        mostrar(link.href)
            .then(() => history[dentro ? 'replaceState' : 'pushState']({ janela: true }, '', link.href))
            .catch(() => location.assign(link.href));
    } else if (janela.open && (e.target === janela || (janela.contains(e.target) && e.target.closest('[data-fechar]')))) {
        e.preventDefault();
        history.back();
    }
});
janela.addEventListener('cancel', (e) => {
    e.preventDefault();
    history.back();
});
addEventListener('popstate', (e) => {
    if (e.state?.janela) mostrar(location.href).catch(() => location.reload());
    else if (location.pathname !== paginaDeBaixo) location.reload();
    else fechar();
});
