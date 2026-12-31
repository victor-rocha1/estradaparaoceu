"""Testes do protótipo. Uso: python testes/testar.py [estrutura[:larguras]|contraste|navegacao|interacao|movimento] ...
Sem argumento, roda todos em sequência. Para ir mais rápido, rode os grupos em terminais paralelos."""
import sys, pathlib, json
sys.stdout.reconfigure(encoding='utf-8')
from playwright.sync_api import sync_playwright
R = pathlib.Path(__file__).resolve().parent.parent
URL = (R / 'prototipo.html').as_uri()
ROTAS = ['', 'biblia', 'biblia/tobias', 'biblia/tobias/14', 'jesus', 'maria', 'santos', 'oracoes', 'oracoes/santo-terco', 'oracoes/misericordia', 'oracoes/sete-dores', 'missa', 'reflexoes']
falhas, oks = [], 0
def confere(cond, nome, det=''):
    global oks
    if cond: oks += 1
    else: falhas.append(f'{nome} {det}'); print('  FALHOU', nome, det)
def nova(b, w=1440, h=900, escuro=False, calmo=True, toque=False):
    c = b.new_context(viewport={'width': w, 'height': h}, color_scheme='dark' if escuro else 'light', reduced_motion='reduce' if calmo else 'no-preference', has_touch=toque, is_mobile=toque)
    p = c.new_page(); p.erros = []
    p.on('pageerror', lambda e: p.erros.append(str(e)))
    p.goto(URL); p.wait_for_load_state('networkidle'); p.evaluate('document.fonts.ready')
    return p
def ir(p, r, t=60):
    p.evaluate("r=>{location.hash='#/'+r}", r); p.wait_for_timeout(t)

MEDIR = """()=>{
 const vis=e=>{const c=e.getBoundingClientRect(),s=getComputedStyle(e);return c.width>0&&c.height>0&&s.visibility!=='hidden'&&!e.closest('.so-leitor,[hidden],.pular')};
 const w=document.documentElement.clientWidth,out={};
 out.vaza=[...document.querySelectorAll('main *,footer *')].filter(e=>{if(!vis(e)||e.closest('.filtros,.indice,.etapas-nav,svg,.fita'))return false;const c=e.getBoundingClientRect();return c.right>w+1||c.left<-1}).slice(0,4).map(e=>e.className+'|'+e.textContent.slice(0,30));
 out.rola=document.documentElement.scrollWidth>w+1;
 out.pequenos=[...document.querySelectorAll('body *')].filter(e=>vis(e)&&[...e.childNodes].some(n=>n.nodeType===3&&n.data.trim())&&!e.closest('svg')&&parseFloat(getComputedStyle(e).fontSize)<14).length;
 out.alvos=[...document.querySelectorAll('a,button,summary,input')].filter(e=>vis(e)&&!e.closest('.trilha')).filter(e=>{const c=e.getBoundingClientRect();return c.height<40||c.width<24}).slice(0,5).map(e=>e.className+'|'+e.textContent.slice(0,24)+'|'+Math.round(e.getBoundingClientRect().height));
 out.h1=[...document.querySelectorAll('h1')].filter(vis).length;
 let ant=0;out.pula=[];document.querySelectorAll('main h1,main h2,main h3,main h4').forEach(h=>{if(!vis(h)&&!h.classList.contains('so-leitor'))return;const n=+h.tagName[1];if(ant&&n>ant+1)out.pula.push(h.textContent.slice(0,30));ant=n});
 out.semAlt=[...document.images].filter(i=>!i.alt).length;
 out.nome=[...document.querySelectorAll('a,button')].filter(e=>vis(e)&&!(e.textContent.trim()||e.getAttribute('aria-label'))).length;
 out.linha=Math.max(0,...[...document.querySelectorAll('main p')].filter(e=>vis(e)&&e.textContent.length>160).map(e=>{const limite=e.closest('.bloco')?92/125:1;const r=document.createRange();r.selectNodeContents(e);const b=e.getBoundingClientRect(),q=parseInt(getComputedStyle(e).columnCount)||1;const l=new Set([...r.getClientRects()].map(c=>Math.round(c.top)+'|'+Math.floor((c.left-b.left+2)/(b.width/q)))).size;return e.textContent.length/l*limite}));
 const a=document.querySelector('main .area').getBoundingClientRect();out.uso=Math.round(a.width/w*100);
 out.altura=document.documentElement.scrollHeight;return out}"""

def estrutura(b, larguras=None):
    for w, h in ((360, 740), (390, 844), (768, 1024), (1024, 768), (1440, 900), (1920, 1080)):
        if larguras and w not in larguras: continue
        p = nova(b, w, h); usos = []
        for r in ROTAS:
            ir(p, r); m = p.evaluate(MEDIR); n = f'[{w}] /{r}'; usos.append(m['uso'])
            confere(not m['vaza'] and not m['rola'], n + ' sem vazamento lateral', m['vaza'])
            confere(m['pequenos'] == 0, n + ' texto >= 14px', m['pequenos'])
            confere(not m['alvos'], n + ' alvos >= 40px', m['alvos'])
            confere(m['h1'] == 1 and not m['pula'], n + ' títulos em ordem', [m['h1'], m['pula']])
            confere(m['semAlt'] == 0 and m['nome'] == 0, n + ' nomes acessíveis')
            confere(m['linha'] <= 92, n + ' linha <= 92 caracteres (125 nos blocos de estudo, largura toda por escolha do Victor)', round(m['linha']))
        print(f'  {w}px: conteúdo usa {min(usos)}% da largura'); confere(not p.erros, f'[{w}] sem erro de script', p.erros); p.context.close()

CONTRASTE = """()=>{
 const cv=document.createElement('canvas');cv.width=cv.height=1;const cx=cv.getContext('2d',{willReadFrequently:true});
 const rgb=c=>{cx.clearRect(0,0,1,1);cx.fillStyle=c;cx.fillRect(0,0,1,1);const d=cx.getImageData(0,0,1,1).data;return [d[0],d[1],d[2],d[3]/255]};
 const L=c=>{const f=c.slice(0,3).map(v=>{v/=255;return v<=.03928?v/12.92:((v+.055)/1.055)**2.4});return .2126*f[0]+.7152*f[1]+.0722*f[2]};
 const fundo=e=>{let cam=[];while(e){const c=rgb(getComputedStyle(e).backgroundColor);if(c[3]>0)cam.push(c);if(c[3]>=1)break;e=e.parentElement}let r=[255,255,255];cam.reverse().forEach(c=>r=r.map((v,i)=>v*(1-c[3])+c[i]*c[3]));return r};
 const ruins={};document.querySelectorAll('body *').forEach(e=>{if(e.closest('svg,.so-leitor,.pular,script,style')||![...e.childNodes].some(n=>n.nodeType===3&&n.data.trim()))return;const c=e.getBoundingClientRect(),s=getComputedStyle(e);if(!c.width||s.visibility==='hidden')return;
  const f=fundo(e),t=rgb(s.color),mix=t.slice(0,3).map((v,i)=>v*t[3]*s.opacity+f[i]*(1-t[3]*s.opacity)),a=L(mix),b=L(f),q=(Math.max(a,b)+.05)/(Math.min(a,b)+.05),px=parseFloat(s.fontSize),min=px>=24||(px>=18.66&&s.fontWeight>=700)?3:4.5;
  if(q<min)ruins[e.tagName+'.'+e.className+' '+q.toFixed(2)]=e.textContent.trim().slice(0,24)});return ruins}"""
def contraste(b):
    for escuro in (False, True):
        for w in (390, 1440):
            p = nova(b, w, 900, escuro)
            for r in ROTAS + ['santos/pedro', 'jesus/agonia', 'oracoes/credo']:
                ir(p, r); m = p.evaluate(CONTRASTE)
                confere(not m, f"[{w} {'escuro' if escuro else 'claro'}] /{r} contraste AA", json.dumps(m, ensure_ascii=False)[:300])
            p.context.close()

def navegacao(b):
    p = nova(b)
    tops = p.locator('.menu>li>.topo').count(); confere(tops <= 6, 'navbar com até 6 itens', tops)
    confere(p.locator('.menu .topo').first.inner_text() == 'Início' and p.locator('.menu>li>a[href="#/"]').get_attribute('aria-current') == 'page', 'Início é o primeiro item e fica marcado na página inicial')
    confere('Estrada para o Céu' not in p.locator('.cabeca').inner_text(), 'navbar sem o nome do site')
    confere(p.locator('.cabeca').inner_text().count('Missa') == 1, 'aba Missa presente')
    g = p.locator('.grupo-menu').first; bt = g.locator('.topo')
    p.wait_for_timeout(200); bt.hover(); p.wait_for_timeout(120); confere(bt.get_attribute('aria-expanded') == 'true', 'menu abre ao passar o mouse')
    p.mouse.move(700, 700); p.wait_for_timeout(300); confere(bt.get_attribute('aria-expanded') == 'false', 'menu fecha ao sair')
    bt.focus(); p.keyboard.press('Enter'); confere(bt.get_attribute('aria-expanded') == 'true', 'menu abre com Enter')
    p.keyboard.press('ArrowDown'); confere(p.evaluate("document.activeElement.textContent").startswith('Jesus'), 'seta desce para o primeiro item')
    p.keyboard.press('Escape'); confere(bt.get_attribute('aria-expanded') == 'false' and p.evaluate("document.activeElement.className") .startswith('topo'), 'Esc fecha e devolve o foco')
    bt.click(); p.locator('.gaveta a', has_text='Apóstolos').click(); p.wait_for_timeout(100)
    confere(p.locator('.filtro[aria-pressed=true]').inner_text().startswith('Apóstolos') and p.locator('[data-item]:visible').count() == 13, 'Apóstolos no menu abre a página já filtrada')
    # todo link interno chega ao destino certo
    vistos, fila = set(), ['']
    while fila:
        r = fila.pop()
        if r in vistos: continue
        vistos.add(r); ir(p, r, 8)
        real = p.evaluate("[atual.pagina,atual.item||'',atual.cheio]"); pai = (real[0] + '/' + real[1]).strip('/') if real[1] else real[0]
        confere(r == '' or real[0] != '', f'link /{r} tem destino', real)
        if '/' not in r.replace('oracoes/', '') or r in ROTAS or r.startswith('santos/pedro'):
            fila += [h[2:] for h in p.evaluate("[...document.querySelectorAll('main a[href^=\"#/\"],dialog a[href^=\"#/\"],header a,footer a[href^=\"#/\"]')].map(a=>a.getAttribute('href'))") if h.startswith('#/') and h[2:] not in vistos]
    print(f'  {len(vistos)} endereços internos percorridos'); confere(not p.erros, 'navegação sem erro de script', p.erros[:2])
    p.context.close()
    p = nova(b, 390, 844, toque=True)
    p.locator('#abrir').tap(); p.wait_for_timeout(80); confere(p.locator('#menu').is_visible(), 'menu do celular abre')
    p.locator('.menu .topo', has_text='Orações').tap(); p.locator('.gaveta a', has_text='Santo Terço').tap(); p.wait_for_timeout(150)
    confere(p.locator('h1:visible').inner_text() == 'O Santo Terço' and not p.locator('#menu').is_visible(), 'celular: Santo Terço em 3 toques, e o menu fecha')
    confere(p.evaluate("document.body.style.overflow") == '', 'rolagem liberada depois do menu')
    p.context.close()

def interacao(b):
    p = nova(b)
    ir(p, 'santos'); p.evaluate('scrollTo(0,800)'); p.wait_for_timeout(60); y = p.evaluate('scrollY')
    p.locator('a[href="#/santos/tarcisio"]').click(); p.wait_for_timeout(120)
    confere(p.locator('#janela').is_visible() and 'CC BY-SA' in p.locator('#janela').inner_text(), 'janela abre com crédito da foto')
    p.keyboard.press('Escape'); p.wait_for_timeout(150)
    confere(not p.locator('#janela').is_visible() and abs(p.evaluate('scrollY') - y) < 5, 'Esc fecha e mantém a posição da página')
    confere(p.evaluate("document.activeElement.getAttribute('href')") == '#/santos/tarcisio', 'foco volta ao card')
    p.locator('a[href="#/santos/ines"]').click(); p.wait_for_timeout(100); p.go_back(); p.wait_for_timeout(150); confere(not p.locator('#janela').is_visible() and 'santos' in p.url, 'botão voltar do navegador fecha a janela')
    p.locator('a[href="#/santos/ines"]').click(); p.wait_for_timeout(100); p.mouse.click(5, 500); p.wait_for_timeout(150); confere(not p.locator('#janela').is_visible(), 'clique fora fecha a janela')
    p.locator('.filtro', has_text='Doutores').click(); p.wait_for_timeout(60); confere(p.locator('[data-item]:visible').count() == 3, 'filtro Doutores mostra 3')
    p.locator('.filtro', has_text='Todos').click(); p.fill('[data-busca]', 'ines'); p.wait_for_timeout(60); confere(p.locator('[data-item]:visible').count() == 1, 'busca ignora acentos')
    p.fill('[data-busca]', 'zzz'); p.wait_for_timeout(60); confere(p.locator('.vazio').is_visible(), 'busca vazia explica e oferece saída'); p.locator('[data-limpa]').click(); confere(p.locator('[data-item]:visible').count() == 22, 'limpar busca restaura os 22 santos')
    ir(p, 'jesus'); confere(p.locator('.parada').count() == 26 and p.locator('.parada:not(.outro)').count() == 20, 'vida de Jesus: 20 mistérios + 6 acontecimentos')
    p.locator('a[href="#/jesus/anunciacao"]').click(); p.wait_for_timeout(100); n = 1
    while p.locator('[data-passa]', has_text='Próximo').is_enabled(): p.locator('[data-passa]', has_text='Próximo').click(); p.wait_for_timeout(12); n += 1
    confere(p.locator('.etapa.vista').get_attribute('id') == 'gloria', 'a etapa acompanha a leitura na janela')
    confere(n == 26 and 'coroação' in p.locator('#janela-titulo').inner_text(), 'sequência anterior/próximo percorre os 26', n)
    p.locator('.janela [data-fechar]').first.click(); p.wait_for_timeout(150); confere(p.url.endswith('#/jesus'), 'fechar volta para Jesus', p.url)
    for f, q in (('Quem é', 1), ('Parábolas', 1), ('Tudo', 4)):
        p.locator('.filtros .filtro', has_text=f).first.click(); p.wait_for_timeout(50); confere(p.locator('[data-secao]:visible').count() == q, f'Jesus: filtro {f}')
    ir(p, 'missa'); confere(p.locator('.momento').count() == 22, 'Missa com 22 momentos'); s = p.locator('.momento').nth(1); s.locator('summary').click(); p.wait_for_timeout(100); confere('Bendito seja Deus' in s.inner_text(), 'momento abre com a resposta do povo')
    p.locator('.indice button', has_text='Eucarística').click(); p.wait_for_timeout(200); confere(p.locator('.indice button.aqui').inner_text() == 'Liturgia Eucarística', 'índice acompanha a leitura')
    ir(p, 'oracoes/santo-terco'); p.locator('.passo').nth(4).click(); confere(p.locator('.contas .acesa').count() == 10, 'passo 5 destaca as dez contas'); confere(p.locator('.grupo.hoje').count() == 1, 'mistérios do dia destacados')
    confere(p.evaluate("(()=>{const r=e=>document.querySelector(e).getBoundingClientRect().height;return r('.contas')>=r('.passos')*.9})()"), 'terço acompanha a altura dos passos')
    ir(p, 'reflexoes'); confere('min de leitura' not in p.inner_text('main') and p.locator('.nota').count() == 4, 'reflexões sem data nem tempo de leitura')
    ir(p, ''); p.get_by_role('link', name='Minhas reflexões', exact=True).click(); p.wait_for_timeout(300); confere(p.url.endswith('#/reflexoes'), 'botão do início abre as reflexões')
    ir(p, 'oracoes/sete-dores'); confere(p.locator('.passo').count() == 6 and p.locator('.contas .p').count() == 52, 'coroa com 49 + 3 contas', p.locator('.contas .p').count())
    ir(p, 'biblia/tobias'); confere(p.locator('.caps .feito:visible', has_text='Minhas anotações').count() == 14 and p.locator('.feito').count() == 14, 'Tobias: caixinha "Minhas anotações" só nos 14 capítulos')
    ir(p, 'biblia/tobias/14'); confere(p.evaluate("[...document.querySelectorAll('.bloco')].every(b=>{const r=[...b.querySelectorAll('p')].map(e=>e.getBoundingClientRect());return r.every((x,i)=>Math.abs(x.left-r[0].left)<1&&(!i||x.top>=r[i-1].bottom))})"), 'Tobias 14: textos um embaixo do outro, no mesmo alinhamento')
    ir(p, 'biblia'); confere(p.locator('.feito').count() == 0, 'Bíblia: livros sem caixinha'); p.locator('.livro', has_text='Mateus').click(); p.wait_for_timeout(80); confere('Notion' in p.locator('#janela').inner_text(), 'livro sem texto avisa'); p.keyboard.press('Escape'); p.wait_for_timeout(100)
    p.locator('#tema').click(); p.reload(); p.wait_for_timeout(200); confere(p.evaluate("document.documentElement.dataset.tema") == 'escuro', 'modo escuro é lembrado')
    confere(not p.erros, 'interação sem erro de script', p.erros); p.context.close()
    p = nova(b); ir(p, 'jesus'); p.locator('.etapas-nav button', has_text='Paixão').click(); p.wait_for_timeout(80); confere(p.locator('.parada:visible').count() == 5, 'computador: etapa Paixão mostra 5 paradas')
    p.context.close()
    ESTRADA = '''()=>{const l=[...document.querySelectorAll('.etapa.vista li,main:not(:has(.etapa)) .deitada>li')],y=q=>new Set(l.filter((_,i)=>i%2===q).map(e=>Math.round(e.querySelector('.marco').getBoundingClientRect().top+e.querySelector('.marco').offsetHeight/2))).size;
      const c=l.map(e=>{const r=document.createRange();r.selectNodeContents(e.querySelector('.dito'));return r.getBoundingClientRect()});return y(0)===1&&y(1)===1&&!c.some((a,i)=>c[i+2]&&a.right+6>c[i+2].left)}'''
    for w in (1024, 1280, 1440, 1920):
        p = nova(b, w); ir(p, 'maria'); confere(p.evaluate(ESTRADA), f'[{w}] estrada de Maria: marcos alinhados e textos sem encostar'); ir(p, 'jesus')
        for e in ('infancia', 'vida-publica', 'paixao', 'gloria'):
            p.locator(f'.etapas-nav [data-etapa={e}]').click(); p.mouse.move(5, 5); p.wait_for_timeout(60); confere(p.evaluate(ESTRADA), f'[{w}] estrada de Jesus, {e}: marcos alinhados e textos sem encostar')
        p.context.close()
    p = nova(b, 390, 844, toque=True); ir(p, 'jesus'); confere(p.locator('.etapa:visible').count() == 1, 'celular: uma etapa por vez')
    p.locator('.proxima:visible').tap(); p.wait_for_timeout(100); confere(p.locator('.etapa.vista').get_attribute('id') == 'vida-publica', 'celular: Continuar leva à próxima etapa'); p.context.close()

def movimento(b):
    p = nova(b, calmo=False)
    p.evaluate("()=>{window.cls=0;new PerformanceObserver(l=>l.getEntries().forEach(e=>{if(!e.hadRecentInput)cls+=e.value})).observe({type:'layout-shift',buffered:true})}")
    QUADROS = """async()=>{const t=[];let u=performance.now(),y=scrollY;const fim=u+2500;while(performance.now()<fim){scrollTo(0,y+=22);await new Promise(requestAnimationFrame);const n=performance.now();t.push(n-u);u=n}t.sort((a,b)=>a-b);return [t[t.length>>1],t[Math.floor(t.length*.95)]]}"""
    soma = p.evaluate('cls')  # carga inicial
    for r in ('jesus', 'santos', 'maria'):
        ir(p, r, 900); antes = p.evaluate('cls'); med, p95 = p.evaluate(QUADROS); soma += p.evaluate('cls') - antes; print(f'  /{r}: quadro mediano {med:.1f} ms, p95 {p95:.1f} ms'); confere(p95 < 34, f'/{r} rolagem fluida', round(p95, 1))
    antes = p.evaluate('cls')
    for r in ('biblia', 'missa', 'reflexoes'):  # navegação por clique, com a página rolada
        p.mouse.wheel(0, 700); p.wait_for_timeout(500); p.locator(f'.menu>li>a[href="#/{r}"]').click(); p.wait_for_timeout(700)
    c = soma + p.evaluate('cls') - antes; print(f'  deslocamento acumulado de layout: {c:.3f}'); confere(c < .1, 'layout estável (CLS < 0,1)', c)
    d = p.evaluate("""()=>[...document.styleSheets].flatMap(s=>{try{return [...s.cssRules]}catch{return []}}).filter(r=>r.style&&/infinite/.test(r.cssText)).length"""); confere(d == 0, 'nenhuma animação infinita')
    confere(not p.erros, 'transições sem erro de script', p.erros); p.context.close()
    p = nova(b, calmo=True); ir(p, 'jesus'); confere(p.evaluate("getComputedStyle(document.querySelector('.estrada')).getPropertyValue('--andado')") == '1', 'movimento reduzido: estrada já desenhada'); p.context.close()

with sync_playwright() as pw:
    nav = pw.chromium.launch()
    for nome in (sys.argv[1:] or ['estrutura', 'contraste', 'navegacao', 'interacao', 'movimento']):
        print(nome); f, _, a = nome.partition(':'); globals()[f](nav, *([[int(x) for x in a.split(',')]] if a else []))
    nav.close()
print(f'{oks} verificações passaram, {len(falhas)} falharam'); sys.exit(bool(falhas))
