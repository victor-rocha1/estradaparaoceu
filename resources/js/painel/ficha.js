import { $, $$ } from '../comum.js';
import { perguntar, recado } from './geral.js';

const ficha = $('#ficha');

if (ficha) {
    let mudou = 'mudou' in ficha.dataset;
    ficha.addEventListener('input', () => {
        mudou = true;
    });

    /* Sair sem salvar */
    addEventListener('beforeunload', (e) => {
        if (mudou) e.preventDefault();
    });
    document.addEventListener('click', async (e) => {
        const link = e.target.closest('a[href]');
        if (!mudou || !link || e.ctrlKey || e.metaKey || e.shiftKey || link.getAttribute('href').startsWith('#')) return;
        e.preventDefault();
        if (await perguntar({ titulo: 'Sair sem salvar?', texto: 'O que você mudou nesta página será perdido.', sim: 'Sair sem salvar', nao: 'Continuar editando' })) {
            mudou = false;
            location.assign(link.href);
        }
    });

    /* Enviar: a prévia abre por cima e não sai da página; despublicar pergunta antes */
    let confirmado = false;
    ficha.addEventListener('submit', async (e) => {
        const botao = e.submitter;
        if (botao?.value === 'ver') {
            abrirPrevia();
            return;
        }
        if (botao?.dataset.pergunta && !confirmado) {
            e.preventDefault();
            const { pergunta: titulo, texto, sim, nao } = botao.dataset;
            confirmado = await perguntar({ titulo, texto, sim, nao });
            if (confirmado) ficha.requestSubmit(botao);
            return;
        }
        mudou = false;
        setTimeout(() => $$('button[type=submit]', ficha).forEach((b) => {
            b.disabled = true;
        }));
    });
    addEventListener('pageshow', (e) => {
        if (e.persisted) location.reload();
    });

    /* Primeiro campo com erro */
    const erro = $('[aria-invalid]', ficha);
    if (erro) {
        erro.focus();
        erro.scrollIntoView({ block: 'center' });
    }

    /* Campos que só valem em algumas seções */
    const secao = $('[data-secao]', ficha);
    if (secao) {
        const ajustar = () => $$('[data-so]', ficha).forEach((bloco) => {
            bloco.hidden = !bloco.dataset.so.split(' ').includes(secao.value);
        });
        secao.addEventListener('change', ajustar);
        ajustar();
    }

    /* Foto: aparece na hora, e a nova pede o crédito e a descrição dela */
    const arquivo = $('#c-foto', ficha);
    arquivo?.addEventListener('change', () => {
        const foto = arquivo.files[0];
        if (!foto) return;
        let recusa = '';
        if (!arquivo.accept.split(',').includes(foto.type)) recusa = 'Escolha uma foto JPG, PNG ou WebP.';
        else if (foto.size > arquivo.dataset.limite) recusa = 'A foto passa de 8 MB. Escolha uma menor.';
        if (recusa) {
            arquivo.value = '';
            recado(recusa);
            return;
        }
        const imagem = Object.assign(new Image(), { src: URL.createObjectURL(foto), alt: 'Foto escolhida' });
        $('[data-foto] > :first-child', ficha).replaceWith(imagem);
        $$('#c-foto_credito,#c-foto_descricao', ficha).forEach((campo) => {
            campo.value = '';
        });
        const tirar = $('[name=tirar_foto]', ficha);
        if (tirar) tirar.checked = false;
        $('#c-foto_credito', ficha).focus();
        recado('Agora informe o crédito da foto.');
    });

    /* Partes: incluir, remover e mudar a ordem. O servidor grava na ordem em que elas estão na tela. */
    $$('[data-partes]', ficha).forEach((lista) => {
        const um = lista.dataset.partes;
        const modelo = $('template', lista);
        const mais = lista.nextElementSibling.querySelector('[data-mais]');
        const partes = () => $$(':scope > [data-parte]', lista);
        let proximo = Date.now();

        const numerar = () => partes().forEach((parte, i, todas) => {
            const nome = `${um} ${i + 1}`;
            $('h3', parte).textContent = nome;
            $('header .acoes', parte).hidden = todas.length === 1;
            $('header .acoes', parte).style.display = todas.length === 1 ? 'none' : '';
            $('[data-tira]', parte).setAttribute('aria-label', `Remover ${nome.toLowerCase()}`);
            const sobe = $('[data-sobe]', parte);
            const desce = $('[data-desce]', parte);
            sobe.setAttribute('aria-label', `Subir ${nome.toLowerCase()}`);
            desce.setAttribute('aria-label', `Descer ${nome.toLowerCase()}`);
            sobe.disabled = i === 0;
            desce.disabled = i === todas.length - 1;
        });

        mais.addEventListener('click', () => {
            const caixa = document.createElement('div');
            caixa.innerHTML = modelo.innerHTML.replaceAll('__i__', proximo++);
            const nova = caixa.firstElementChild;
            modelo.before(nova);
            numerar();
            mudou = true;
            $('input,textarea', nova).focus();
        });
        lista.addEventListener('click', async (e) => {
            const botao = e.target.closest('button');
            const parte = botao?.closest('[data-parte]');
            if (!parte) return;
            if ('tira' in botao.dataset) {
                const cheia = $$('input,textarea', parte).some((campo) => campo.value.trim());
                if (cheia && !(await perguntar({ titulo: 'Remover esta parte?', texto: 'O texto dela sai do formulário. O site só muda quando você salvar.', sim: 'Remover', nao: 'Manter' }))) return;
                parte.remove();
                mais.focus();
            } else {
                const sobe = 'sobe' in botao.dataset;
                const vizinha = sobe ? parte.previousElementSibling : parte.nextElementSibling;
                if (!vizinha?.matches('[data-parte]')) return;
                vizinha[sobe ? 'before' : 'after'](parte);
            }
            numerar();
            mudou = true;
            if (botao.isConnected) (botao.disabled ? $(botao.matches('[data-sobe]') ? '[data-desce]' : '[data-sobe]', parte) : botao).focus();
        });
        numerar();
    });
}

function abrirPrevia() {
    const janela = $('#previa');
    if (!$('iframe', janela)) {
        janela.innerHTML = '<header><span>Prévia. O visitante ainda não vê estas mudanças.</span><button class="botao" type="button">Voltar a editar</button></header><iframe name="previa-quadro" title="Prévia da página"></iframe>';
        $('button', janela).addEventListener('click', () => janela.close());
        $('iframe', janela).addEventListener('error', () => recado('Não foi possível abrir a prévia.'));
    }
    janela.showModal();
}
