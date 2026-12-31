"""Testes do painel. Uso: python testes/testar_painel.py [telas|uso] (sem argumento, os dois)"""
import sys, pathlib
sys.stdout.reconfigure(encoding='utf-8')
from playwright.sync_api import sync_playwright
R=pathlib.Path(__file__).resolve().parent.parent; U=(R/'painel.html').as_uri(); S=(R/'prototipo.html').as_uri()
ROTAS=['','biblia','biblia/tobias','biblia/tobias/14','biblia/tobias/13','biblia/tobias/livro','jesus','jesus/cana','maria','santos','santos/carlo','santos/novo','oracoes','oracoes/credo','tercos','tercos/santo-terco','missa','reflexoes','reflexoes/novo','inicio','fotos']
falhas,oks=[],0
def ok(c,n,d=''):
    global oks
    if c: oks+=1
    else: falhas.append(n); print('  FALHOU',n,d)
MEDIR="""()=>{const v=e=>{const r=e.getBoundingClientRect();return r.width>1&&r.height>1&&getComputedStyle(e).visibility!=='hidden'&&!e.closest('.so-leitor')};
 const L=c=>{const f=c/255;return f<=.03928?f/12.92:((f+.055)/1.055)**2.4},cor=s=>s.match(/[\\d.]+/g).map(Number),lum=c=>.2126*L(c[0])+.7152*L(c[1])+.0722*L(c[2]);
 const fundo=e=>{for(;e;e=e.parentElement){const c=cor(getComputedStyle(e).backgroundColor);if(c.length<4||c[3]>.99)return c}return [255,255,255]};
 const ruim=[];for(const e of document.querySelectorAll('body *')){if(!v(e)||e.closest(':disabled')||![...e.childNodes].some(n=>n.nodeType===3&&n.textContent.trim()))continue;const c=cor(getComputedStyle(e).color);if(c.length>3&&c[3]<1)continue;const a=lum(c),b=lum(fundo(e)),r=(Math.max(a,b)+.05)/(Math.min(a,b)+.05);if(r<4.5&&!e.closest('.recado'))ruim.push(e.className+':'+e.textContent.trim().slice(0,20)+' '+r.toFixed(2))}
 return {vaza:document.documentElement.scrollWidth-innerWidth,h1:document.querySelectorAll('h1').length,ruim:ruim.slice(0,4),
 pequeno:[...document.querySelectorAll('button,.lado a,.ver,input:not([type=checkbox]):not([type=file]),select')].filter(e=>v(e)&&!e.closest('.busca')&&e.getBoundingClientRect().height<43.5).map(e=>e.outerHTML.slice(0,70)).slice(0,3),
 rotulo:[...document.querySelectorAll('input,select,textarea')].filter(e=>!e.labels.length).map(e=>e.name).slice(0,3),
 ids:(i=>i.length-new Set(i).size)([...document.querySelectorAll('[id]')].map(e=>e.id)),cru:/undefined|\\[object|NaN/.test(document.body.innerText)}}"""
def abre(b,w=1440,h=900,escuro=False,entra=True):
    c=b.new_context(viewport={'width':w,'height':h},reduced_motion='reduce',color_scheme='dark' if escuro else 'light');p=c.new_page();p.erros=[];p.on('pageerror',lambda e:p.erros.append(str(e)))
    p.goto(U);p.wait_for_load_state('networkidle')
    if entra:p.click('[data-entrar]')
    return p
def ir(p,r):p.evaluate("r=>location.hash='#/'+r",r);p.wait_for_timeout(50)
def telas(b):
    for w,e in[(1440,0),(1440,1),(1024,0),(768,0),(390,0),(390,1),(320,0)]:
        p=abre(b,w,900,bool(e))
        for r in ROTAS:
            ir(p,r);m=p.evaluate(MEDIR);n=f'{w}{" escuro" if e else ""} /{r}'
            ok(m['vaza']<=0,n+' sem rolagem lateral',m['vaza']);ok(m['h1']==1,n+' um h1',m['h1']);ok(not m['ruim'],n+' contraste',m['ruim']);ok(not m['pequeno'],n+' alvos de toque',m['pequeno']);ok(not m['rotulo'],n+' campos com rótulo',m['rotulo']);ok(not m['ids'],n+' ids únicos');ok(not m['cru'],n+' sem valor cru')
        ok(not p.erros,f'{w} sem erro de script',p.erros);p.context.close()
def uso(b):
    p=abre(b,entra=False);ok(p.locator('.lado').count()==0,'sem entrar, o painel não aparece')
    p.click('[data-entrar]');ok('Olá' in p.inner_text('h1'),'entra na visão geral')
    ir(p,'biblia/tobias');ok(p.locator('.lin').count()==14,'14 capítulos')
    p.click('.filtro[data-filtro=publicado]');ok(p.locator('.lin:visible').count()==1,'filtro de publicados')
    p.click('.filtro[data-filtro=""]');p.fill('[data-buscar]','cantico');ok(p.locator('.lin:visible').count()==1,'busca sem acento');p.fill('[data-buscar]','zzz');ok(p.locator('.nada').is_visible(),'busca vazia orienta')
    ir(p,'biblia/tobias/13');p.click('button[type=submit]');n=p.locator('.falta').count();ok(n==5,'publicar incompleto aponta os campos',n);ok(p.evaluate("document.activeElement.name")=='txt','foco no primeiro erro')
    p.fill('[name=txt]','Teste <b>x</b>\n\nSegundo');p.fill('[name="partes.0.titulo"]','P1');p.fill('[name="partes.0.resumo"]','r');p.fill('[name="partes.0.explica"]','e')
    p.click('[data-acao=ver]');ok(p.locator('#previa .leitura p').count()>=2 and p.locator('#previa b').count()==0,'prévia separa parágrafos e não executa HTML');ok('<b>x</b>' in p.inner_text('#previa'),'texto literal na prévia');p.keyboard.press('Escape')
    p.click('button[type=submit]');ok(p.locator('.falta').count()==1,'sem revisor não publica')
    p.fill('[name=revisor]','Teste');p.click('button[type=submit]');ok('Publicado' in p.inner_text('.faixa'),'publica com revisor');ir(p,'biblia/tobias');ok(p.locator('.lin[data-estado=publicado]').count()==2,'lista reflete a publicação')
    ir(p,'biblia/tobias/13');ok(p.input_value('[name=txt]').startswith('Teste <b>'),'texto guardado')
    p.click('[data-acao=tirar]');p.click('#pergunta button[value=s]');ok('Rascunho' in p.inner_text('.faixa') and p.input_value('[name=txt]')!='','despublicar guarda o texto')
    p.check('[name=emrevisao]');p.click('[data-acao=rascunho]');ok('Em revisão' in p.inner_text('.faixa'),'estado em revisão')
    ir(p,'biblia/tobias/novo');p.fill('[name=numero]','14');p.fill('[name=titulo]','x');p.click('[data-acao=rascunho]');ok('já existe' in p.inner_text('.falta'),'não duplica capítulo')
    ir(p,'santos');ok(p.locator('#pergunta').is_visible(),'avisa antes de perder texto');p.click('#pergunta button[value=n]');ok(p.input_value('[name=titulo]')=='x','continuar mantém o texto')
    ir(p,'santos');p.click('#pergunta button[value=s]');p.wait_for_timeout(60);ok(p.inner_text('h1')=='Santos','sair sem salvar')
    p.click('[data-ordenar]');ids="[...document.querySelectorAll('[data-grupo=Santos] .lin')].map(l=>l.dataset.id)";a=p.evaluate(ids)
    p.locator('[data-grupo=Santos] .lin').nth(0).locator('[data-desce]').click();d=p.evaluate(ids);ok(d[0]==a[1] and d[1]==a[0],'ordem pelos botões');ok(p.evaluate("document.activeElement.hasAttribute('data-desce')"),'foco continua no botão')
    l=p.locator('[data-grupo=Santos] .lin');l.nth(3).drag_to(l.nth(0),target_position={'x':300,'y':4});g=p.evaluate(ids);ok(g[0]==d[3],'ordem arrastando',g);ir(p,'maria');ir(p,'santos');ok(p.evaluate(ids)==g,'ordem fica salva')
    ir(p,'santos/carlo');p.set_input_files('#c-arquivo',str(R/'src/img/teresinha.webp'));p.wait_for_selector('.foto-campo img');p.fill('[name=revisor]','T');p.click('button[type=submit]');ok('crédito' in p.inner_text('.falta'),'foto sem crédito não publica')
    p.fill('[name=credito]','Teste');p.click('button[type=submit]');ok(p.locator('.falta').count()==0,'foto com crédito publica')
    ir(p,'biblia/tobias/14');n=p.locator('.parte').count();p.click('[data-mais]');ok(p.locator('.parte').count()==n+1,'adiciona passagem');p.locator('.parte').nth(n).locator('[data-tira]').click();ok(p.locator('.parte').count()==n,'remove passagem vazia')
    p.locator('.parte').nth(0).locator('[data-desce]').click();ok(p.input_value('[name="partes.0.versos"]')=='12-15','reordena passagens');p.click('[data-sair]');p.click('#pergunta button[value=s]');ok(p.locator('.entrada').is_visible(),'sair volta à entrada')
    ok(not p.erros,'sem erro de script',p.erros)
    m=abre(b,390,812);m.click('[data-menu]');ok(m.locator('#lado').is_visible(),'menu no celular');m.click('#lado a[href="#/santos"]');m.wait_for_timeout(60);ok(m.inner_text('h1')=='Santos' and not m.locator('#lado').is_visible(),'menu navega e fecha')
    # todo "Ver" abre a página certa do site, e todo "Editar" do site abre a ficha certa
    q=abre(b);links=set()
    for r in ROTAS:
        ir(q,r);links|=set(q.evaluate("[...document.querySelectorAll('.ver')].map(a=>a.getAttribute('href').split('#/')[1])"))
    s=b.new_page(reduced_motion='reduce');s.goto(S+'?dono');s.wait_for_load_state('load');mortos=[];editar=set()
    for l in sorted(links):
        s.evaluate("l=>location.hash='#/'+l",l);s.wait_for_timeout(15);a=s.evaluate("({p:atual.pagina,i:atual.item,e:[...document.querySelectorAll('.editar')].pop()?.getAttribute('href')})")
        if (a['p']=='' ) or not a['e']:mortos.append(l)
        else:editar.add((l,a['e'].split('#/')[1]))
    ok(not mortos and len(links)>60,f'os {len(links)} links Ver abrem no site',mortos);ruins=[]
    for l,e in editar:
        ir(q,e)
        if '/' in e and e!='biblia/tobias' and q.locator('#ficha').count()==0:ruins.append((l,e))
    ok(not ruins,'Editar abre a ficha certa',ruins)
    v=b.new_page(reduced_motion='reduce');v.goto(S+'#/santos');at="document.querySelector('.teste [aria-current]').textContent";ok(v.evaluate(at)=='Visitante','seletor começa em Visitante')
    v.click('.teste a:has-text("Admin")');v.wait_for_selector('.mesa');ok(v.inner_text('h1')=='Santos' and v.evaluate(at)=='Admin' and v.locator('.lado').count()==1,'Admin abre o painel na mesma seção')
    v.click('.lin a[href="#/santos/teresinha"]',position={'x':5,'y':5});v.wait_for_selector('#ficha');v.click('.teste a:has-text("Visitante")');v.wait_for_selector('#janela[open]');ok('Teresinha' in v.inner_text('#janela-titulo') and v.evaluate(at)=='Visitante' and v.locator('.editar').count()==0,'Visitante volta ao mesmo santo, sem Editar')
    v=b.new_page();v.goto(S);ok(v.locator('.editar').count()==0,'visitante não vê Editar');v.goto(S+'#/santos/teresinha');ok(v.locator('.editar').count()==0,'visitante não vê Editar na janela')
with sync_playwright() as pw:
    b=pw.chromium.launch();quais=sys.argv[1:] or ['telas','uso']
    for q in quais:{'telas':telas,'uso':uso}[q](b)
    b.close()
print(oks,'ok,',len(falhas),'falhas');sys.exit(bool(falhas))
