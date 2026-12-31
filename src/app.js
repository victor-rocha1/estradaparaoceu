const $ = (s,r=document)=>r.querySelector(s), $$ = (s,r=document)=>[...r.querySelectorAll(s)];
const ic = (n,c='')=>`<svg class="ic ${c}" aria-hidden="true"><use href="#i-${n}"/></svg>`;
const semAcento = s=>s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
const calmo = matchMedia('(prefers-reduced-motion:reduce)');
const hojeDow = new Date().getDay();
const paras = a=>a.map(p=>`<p>${p}</p>`).join('');

/* ================= Navegação ================= */
const NAV = [
  {nome:'Início',rota:''},
  {nome:'Bíblia',rota:'biblia'},
  {nome:'Cristo e os santos',filhos:[
    ['jesus','Jesus','jhs','Sua vida, de Nazaré à glória'],
    ['maria','Maria','maria','Dogmas, passagens bíblicas e títulos'],
    ['santos','Santos','santo','Quem trilhou essa estrada antes de nós'],
    ['santos?f=apostolos','Apóstolos','chaves','Os Doze e São Paulo']]},
  {nome:'Orações',filhos:[
    ['oracoes','Todas as orações','pena','Do Sinal da Cruz à bênção da mesa'],
    ['oracoes/santo-terco','Santo Terço','terco','Conta por conta, com os vinte mistérios'],
    ['oracoes/misericordia','Divina Misericórdia','maria','O terço de Santa Faustina'],
    ['oracoes/sete-dores','Sete Dores','gota','A coroa de Nossa Senhora das Dores']]},
  {nome:'Missa',rota:'missa'},
  {nome:'Reflexões',rota:'reflexoes'},
];
const SETA='<svg class="seta" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m1.5 3.2 3.5 3.6 3.5-3.6"/></svg>';
function montarMenu(){
  $('#menu').innerHTML = NAV.map((n,i)=>n.filhos
    ?`<li class="grupo-menu"><button class="topo" type="button" aria-expanded="false" aria-controls="g${i}">${n.nome}${SETA}</button><div class="gaveta" id="g${i}">${n.filhos.map(f=>`<a href="#/${f[0]}">${f[2]==='chaves'?`<svg class="ic" viewBox="3 3 42 42" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true">${SIMB.chaves}</svg>`:ic(f[2])}<b>${f[1]}</b><span>${f[3]}</span></a>`).join('')}</div></li>`
    :`<li><a class="topo" href="#/${n.rota}">${n.nome}</a></li>`).join('');
  const grupos=$$('.grupo-menu'), fino=matchMedia('(hover:hover) and (min-width:941px)');
  const abre=(g,v)=>{g.classList.toggle('aberta',v);$('.topo',g).setAttribute('aria-expanded',v)};
  grupos.forEach(g=>{
    const b=$('.topo',g), itens=$$('.gaveta a',g); let t;
    b.addEventListener('click',()=>{const v=fino.matches&&g.dataset.passou?true:!g.classList.contains('aberta');if(fino.matches)grupos.forEach(o=>o!==g&&abre(o,false));abre(g,v)});
    g.addEventListener('pointerenter',e=>{if(!fino.matches||e.pointerType!=='mouse')return;clearTimeout(t);grupos.forEach(o=>o!==g&&abre(o,false));g.dataset.passou=1;abre(g,true)});
    g.addEventListener('pointerleave',e=>{if(!fino.matches||e.pointerType!=='mouse')return;t=setTimeout(()=>{delete g.dataset.passou;abre(g,false)},160)});
    g.addEventListener('focusout',e=>{if(fino.matches&&e.relatedTarget&&!g.contains(e.relatedTarget))abre(g,false)});
    g.addEventListener('keydown',e=>{
      const i=itens.indexOf(document.activeElement);
      if(e.key==='Escape'&&g.classList.contains('aberta')){e.stopPropagation();delete g.dataset.passou;abre(g,false);b.focus()}
      if(e.key==='ArrowDown'){e.preventDefault();abre(g,true);itens[(i+1)%itens.length].focus()}
      if(e.key==='ArrowUp'&&i>-1){e.preventDefault();(itens[i-1]||b).focus()}
    });
  });
  document.addEventListener('pointerdown',e=>{if(fino.matches)grupos.forEach(g=>!g.contains(e.target)&&abre(g,false))});
  $('#abrir').addEventListener('click',()=>menuMovel(!$('#menu').classList.contains('visivel')));
  document.addEventListener('keydown',e=>{if(e.key==='Escape'&&$('#menu').classList.contains('visivel')){menuMovel(false);$('#abrir').focus()}});
  matchMedia('(min-width:941px)').addEventListener('change',()=>menuMovel(false));
}
function menuMovel(v){
  $('#menu').classList.toggle('visivel',v);
  const b=$('#abrir');b.setAttribute('aria-expanded',v);b.setAttribute('aria-label',v?'Fechar menu':'Abrir menu');
  $('path',b).setAttribute('d',v?'M6 6l12 12M18 6 6 18':'M4 8h16M4 16h16');
  document.body.style.overflow=v?'hidden':'';$('#conteudo').inert=v;$('#rodape').inert=v;
  if(v)$$('.grupo-menu').forEach(g=>{const a=!!$('.gaveta [aria-current]',g);g.classList.toggle('aberta',a);$('.topo',g).setAttribute('aria-expanded',a)});
}
function marcarMenu(r){
  const cheio=r.cheio, base=r.partes[0]||'';
  $$('#menu a').forEach(a=>{
    const h=a.getAttribute('href').slice(2); const ex=h===cheio||h===r.pagina;
    const sub=a.closest('.gaveta');
    const aqui=sub?ex&&!(h==='santos'&&cheio.includes('f=apostolos')):h===base;
    aqui?a.setAttribute('aria-current','page'):a.removeAttribute('aria-current');
    if(!sub)a.classList.toggle('aqui',aqui);
  });
  $$('.grupo-menu').forEach(g=>{$('.topo',g).classList.toggle('aqui',!!$('[aria-current]',g));g.classList.remove('aberta');delete g.dataset.passou;$('.topo',g).setAttribute('aria-expanded',false)});
}

/* ================= Peças ================= */
const abertura=(t,i)=>`<div class="abertura"><h1 tabindex="-1">${t}</h1><p class="intro">${i}</p></div>`;
const tituloSecao=(t,p='')=>`<div class="titulo-secao${p?'':' so'}"><h2>${t}</h2>${p?`<p>${p}</p>`:''}</div>`;
const filtros=(lista,rotulo,ativo)=>`<div class="filtros" role="group" aria-label="${rotulo}">${lista.map(([v,n,q])=>`<button class="filtro" type="button" data-filtro="${v}" aria-pressed="${v===ativo}">${n}${q!=null?` <small>${q}</small>`:''}</button>`).join('')}</div>`;
const trilha=l=>`<nav aria-label="Você está em"><ol class="trilha">${l.map(([n,h])=>`<li>${h?`<a href="#/${h}">${n}</a>`:`<span aria-current="page">${n}</span>`}</li>`).join('')}</ol></nav>`;
const feito=`<span class="feito"><i>${ic('check')}</i>Minhas anotações</span>`;
const voltar=(n,h)=>`<a class="volta" href="#/${h}">${ic('voltar')}${n}</a>`;
const carta=(h,num,t,p,m)=>`<a class="carta" href="#/${h}"><span class="num">${num}</span><h3>${t}</h3><p>${p}</p>${m?`<p class="meta">${m}</p>`:''}</a>`;
const parada=(h,ref,t,p,outro)=>`<li><a class="parada${outro?' outro':''}" href="#/${h}"><span class="marco" aria-hidden="true"></span><span class="dito"><span class="ouro">${ref}</span><h3>${t}</h3><p>${p}</p></span></a></li>`;
const raios=(n,r1,r2,r3)=>Array.from({length:n},(_,i)=>{const a=i*2*Math.PI/n,b=i%2?r3:r2,c=Math.cos(a),s=Math.sin(a);return `<path d="M${200+c*r1} ${200+s*r1}L${200+c*b} ${200+s*b}" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>`}).join('');
const estrela=(x,y,r)=>`<path fill="currentColor" d="M${Array.from({length:10},(_,i)=>{const a=-Math.PI/2+i*Math.PI/5,q=i%2?r*.42:r;return (x+Math.cos(a)*q).toFixed(1)+' '+(y+Math.sin(a)*q).toFixed(1)}).join('L')}Z"/>`;
const ARTE_JESUS=`<svg class="arte" viewBox="0 0 400 400" aria-hidden="true">${raios(24,146,192,170)}<g fill="none" stroke-width="17"><path d="M142 140 258 268M258 140 142 268" style="stroke:var(--logo-cruz)"/><path d="M200 300V98h22a37 37 0 0 1 0 74h-22" style="stroke:var(--estrada)"/></g><g font-family="Lora,Georgia,serif" font-size="42" text-anchor="middle" style="fill:var(--dourado-texto)"><text x="96" y="214">Α</text><text x="304" y="214">Ω</text></g></svg>`;
const ARTE_MARIA=`<svg class="arte" viewBox="0 0 400 400" aria-hidden="true">${Array.from({length:12},(_,i)=>{const a=-Math.PI/2+i*Math.PI/6;return estrela(200+Math.cos(a)*170,200+Math.sin(a)*170,13)}).join('')}<g font-family="Lora,Georgia,serif" font-weight="600" text-anchor="middle"><text x="200" y="262" font-size="176" style="fill:var(--estrada)">M</text><text x="200" y="240" font-size="176" style="fill:var(--logo-cruz)">A</text></g></svg>`;
function simbolo(){
  let i=0,r='',c='',e='';
  [...$('#i-logo').children].forEach(p=>{const s=p.getAttribute('style')||'',h=p.outerHTML;
    if(s.includes('raio'))r+=h.replace('<path','<path class="raio"').replace('style="',`style="--i:${i++};`);
    else if(s.includes('estrada'))e+=h; else c+=h});
  return `<svg class="simbolo" viewBox="0 0 160 180" role="img" aria-label="Cruz com raios dourados e a hóstia ao centro. Dela desce uma estrada que chega a uma Bíblia aberta.">${r}<g class="cruz">${c}</g><g class="caminho">${e}</g></svg>`;
}
/* Atributos tradicionais dos apóstolos */
const SIMB={
  chaves:'<circle cx="17" cy="14" r="6"/><path d="m21 18 18 20m-5-5 4-4m-9-1 4-4"/><circle cx="31" cy="14" r="6"/><path d="M27 18 9 38m5-5-4-4m9-1-4-4"/>',
  cruzx:'<path d="M9 9l30 30M39 9 9 39M13 7 7 13M35 7l6 6M7 35l6 6M41 35l-6 6"/>',
  concha:'<path d="M24 40c-4 0-6-2-6-4C10 32 6 25 7 18c4-7 10-10 17-10s13 3 17 10c1 7-3 14-11 18 0 2-2 4-6 4Zm0-32v28M15 10l5 26M33 10l-5 26M8 17l11 18M40 17 29 35"/>',
  aguia:'<path d="M24 15c-3-5-10-8-18-6 1 9 5 15 12 18l-3 7h18l-3-7c7-3 11-9 12-18-8-2-15 1-18 6Zm0 0c-2-3 0-7 3-7 2 0 3 1 5 3l-4 1M20 34v6m8-6v6"/>',
  paes:'<path d="M8 30c0-6 5-9 10-9s10 3 10 9v4H8Zm14-9c1-6 5-9 9-9 6 0 10 4 10 10v6H28M14 26l3 3m2-4 3 3m10-11 3 3m2-4 2 3M24 6v6m-3-3h6"/>',
  faca:'<path d="M12 40l6-9 4 4-6 8c-2 1-5-1-4-3Zm6-9L33 8c4 7 1 17-11 27"/>',
  lanca:'<path d="M12 42 31 15m0 0-4-3 9-7-2 11-3-1ZM32 32h10v10H32m0-10v10m0-10-6 10h6"/>',
  livro:'<path d="M24 13c-4-4-10-5-17-4v27c7-1 13 0 17 4 4-4 10-5 17-4V9c-7-1-13 0-17 4Zm0 0v27M13 17c2 0 4 1 6 2m-6 5c2 0 4 1 6 2m16-9c-2 0-4 1-6 2m6 5c-2 0-4 1-6 2"/>',
  bastao:'<path d="M30 6c5 0 8 4 5 9L19 42l-5-3 15-26M10 18h9m-4.500-5v14"/>',
  medalha:'<path d="M15 5l9 11 9-11"/><circle cx="24" cy="29" r="13"/><circle cx="24" cy="26" r="4"/><path d="M17 37c1-4 4-6 7-6s6 2 7 6"/>',
  serra:'<path d="M7 31 34 8l6 7-23 25-3-3-1-3-3-1ZM34 8l5-3 4 5-3 5M13 33l3-2m1-2 3-2m1-2 3-2"/>',
  sorte:'<path d="M9 16l15-8 15 8v17l-15 8-15-8Zm0 0 15 8 15-8M24 24v17"/><circle cx="24" cy="16" r="1.500"/><circle cx="16" cy="28" r="1.500"/><circle cx="32" cy="26" r="1.500"/><circle cx="32" cy="32" r="1.500"/>',
  espada:'<path d="M24 4l4 6v22h-8V10Zm-10 28h20M24 32v10m-3 1h6M24 12v16"/>',
};
const simb=n=>`<svg viewBox="0 0 48 48" aria-hidden="true">${SIMB[n]}</svg>`;

/* ================= Páginas ================= */
const PAG={
''(){return ['Início',`<div class="area">
  <section class="heroi"><div><h1 tabindex="-1">“A Eucaristia é a minha estrada para o céu”</h1><p class="ouro" style="font-size:1.125rem">São Carlo Acutis</p><p class="intro">Um espaço de estudo, silêncio e aprofundamento na fé católica, em meio à correria do dia a dia.</p><div class="acoes"><a class="botao cheio" href="#/reflexoes">Minhas reflexões</a><a class="botao" href="#/santos">Conhecer os santos</a></div></div>${simbolo()}</section>
  <section class="secao" style="margin-top:clamp(40px,4vw,64px)">${tituloSecao('O que você vai encontrar por aqui')}<div class="pilares">
    <a class="carta larga" href="#/biblia"><div><h3>Bíblia</h3><p>Meus estudos pessoais dos livros da Bíblia.</p></div><svg viewBox="0 0 54 24" aria-hidden="true"><use href="#i-estrada"/></svg></a>
    ${[['jesus','jhs','Jesus','Quem Ele é, sua vida nos Evangelhos e o que ele representa.'],['maria','maria','Maria','Dogmas, passagens bíblicas, títulos.'],['santos','santo','Santos','A história de quem trilhou essa estrada antes de nós.'],['oracoes','terco','Orações','Diversas orações do dia a dia e terço explicados.'],['missa','calice','Missa','Missa passo a passo, ritos, cores litúrgicas, símbolos e tradições da Igreja.',1],['reflexoes','pena','Reflexões','Notas sobre a Escritura, o Catecismo, a oração e o dia a dia.',1]].map(c=>`<a class="carta${c[4]?' meia':''}" href="#/${c[0]}">${ic(c[1],'g')}<h3>${c[2]}</h3><p>${c[3]}</p></a>`).join('')}</div></section>
  <section class="secao">${tituloSecao('Último estudo adicionado')}<div class="estudo"><span class="num" aria-hidden="true">14</span><div><h3>Tobias 14: O Fim da Jornada, a Fé que Persevera e a Herança do Bem</h3><p>A última conversa de Tobit com o filho e os netos, e a herança espiritual que ele deixa.</p></div><a class="botao cheio" href="#/biblia/tobias/14">Ler o capítulo</a></div></section></div>`]},

biblia(){return ['Bíblia',`<div class="area pagina">${abertura('Bíblia','Livros e capítulos organizados como um caderno de leitura.')}
  <div class="barra">${filtros([['todos','Todos',28],['at','Antigo Testamento',1],['nt','Novo Testamento',27]],'Filtrar livros','todos')}<label class="busca">${ic('busca')}<span class="so-leitor">Buscar livro</span><input type="search" placeholder="Buscar livro" data-busca></label></div>
  <section class="secao" data-secao="at" style="margin-top:44px">${tituloSecao('Antigo Testamento','1 livro concluído')}<div class="livros"><a class="livro lido" data-item="Tobias" href="#/biblia/tobias"><span><h3>Tobias</h3><span class="meta" style="font-family:var(--sans)">14 capítulos. Leitura completa disponível: capítulo 14</span></span></a></div></section>
  <section class="secao" data-secao="nt" style="margin-top:56px">${tituloSecao('Novo Testamento','27 livros concluídos no caderno. Os textos ainda serão trazidos para cá.')}<div class="livros">${NT.map(n=>`<a class="livro" data-item="${n}" href="#/biblia/estudo">${n}</a>`).join('')}</div></section><div class="vazio secao" hidden></div></div>`]},

'biblia/tobias'(){return ['Tobias',`<div class="area pagina">${trilha([['Bíblia','biblia'],['Antigo Testamento','biblia?f=at'],['Tobias']])}
  <h1 class="livro-nome" tabindex="-1">Tobias</h1>
  <section class="bloco"><div class="apoio"><h2>Resumo do livro</h2>${paras(BASE.tobias.resumo)}</div></section>
  <section class="secao">${tituloSecao('Capítulos')}<ol class="caps">${BASE.tobias.caps.map((c,i)=>`<li><a class="carta${i===13?' pronto':''}" href="#/biblia/${i===13?'tobias/14':'tobias-estudo'}"><h3><b>${i+1}</b> <span>${c}</span></h3><p class="cap-pe">${feito}${i===13?'<span class="ouro">Ler o capítulo</span>':''}</p></a></li>`).join('')}</ol></section></div>`]},

'biblia/tobias/14'(){const t=BASE.tobias14;
  const sec=(id,v,h,r,e,q,f)=>`<section class="passagem" id="${id}"><header><span class="versos">${v}</span><h2>${h}</h2></header><div class="bloco"><div class="apoio"><h3>Resumo</h3><p>${r}</p></div><div class="explica leitura"><h3>Explicação</h3><p>${e}</p><p class="cic">${q}</p><p>${f}</p></div></div></section>`;
  return ['Tobias 14',`<article class="area pagina" data-leitura>${trilha([['Bíblia','biblia'],['Antigo Testamento','biblia?f=at'],['Tobias','biblia/tobias'],['Cap. 14']])}
  <header class="cap-topo"><span class="cap-num" aria-hidden="true">14</span><h1 tabindex="-1"><span class="so-leitor">Capítulo 14: </span>O Fim da Jornada, a Fé que Persevera e a Herança do Bem</h1><div class="leitura"><h2>Resumo do capítulo</h2><p>${t[0]}</p></div></header>
  ${sec('p1','1-11','As Últimas Palavras de Tobit e o Testamento de Fé',t[1],t[2],t[3],t[4])}
  ${sec('p2','12-15','A Obediência de Tobias e o Cumprimento das Promessas',t[5],t[6],t[7],t[8])}
  <div class="rodapage"><a class="botao" href="#/biblia/tobias-estudo">Capítulo 13</a><a class="botao cheio" href="#/biblia/tobias">Voltar para Tobias</a></div></article>`]},

jesus(){return ['Jesus',`<div class="area pagina"><div class="com-arte"><div><h1 tabindex="-1">Jesus</h1><p class="epigrafe">“Eu sou o caminho, a verdade e a vida.”</p><p class="ouro">João 14,6</p><p class="intro">O Filho de Deus feito homem, morto e ressuscitado por nós. Toda a fé da Igreja começa n’Ele, e toda estrada para o céu passa por Ele.</p></div>${ARTE_JESUS}</div>
  ${filtros([['todos','Tudo'],['quem','Quem é'],['evangelhos','A vida de Jesus'],['eusou','Eu sou'],['parabolas','Parábolas']],'Filtrar assuntos','todos')}
  <section class="secao" data-secao="quem" style="margin-top:56px">${tituloSecao('Quem é Jesus','O que os primeiros concílios professaram sobre Cristo. O ano indica quando cada verdade foi definida.')}<div class="grade" style="--col:4">${QUEM.map(q=>carta('jesus/'+q[0],q[1],BASE.jesus[q[0]].titulo,q[2],q[3])).join('')}</div></section>
  <section class="secao" data-secao="evangelhos">${tituloSecao('A vida de Jesus','Da casa de Nazaré à glória do céu, na ordem dos acontecimentos. Escolha uma etapa e toque em uma parada para meditar.')}
    <div class="etapas-nav" role="group" aria-label="Etapas da vida de Jesus">${ETAPAS.map(e=>`<button type="button" data-etapa="${e.id}" aria-pressed="false"><b>${e.nome}</b><span>${e.misterios}</span></button>`).join('')}</div>
    <div class="vida-jesus">${ETAPAS.map((e,i)=>`<div class="etapa" id="${e.id}"><h3 class="so-leitor">${e.nome}</h3><div class="placa"><p>${e.texto}</p><p class="legenda"><span><i class="marco"></i>Mistério do Terço (${e.dias.toLowerCase()})</span>${e.paradas.some(k=>!VIDA[k].m)?'<span class="outro"><i class="marco"></i>Outro acontecimento</span>':''}</p></div><ol class="estrada deitada" style="--n:${e.paradas.length}">${e.paradas.map(k=>{const v=VIDA[k];return parada('jesus/'+k,v.m?`${v.m}º mistério`:v.ref,v.titulo,v.linha,!v.m)}).join('')}</ol><div class="etapa-fim">${i?`<button class="botao" type="button" data-etapa="${ETAPAS[i-1].id}">Voltar: ${ETAPAS[i-1].nome}</button>`:''}${ETAPAS[i+1]?`<button class="botao proxima" type="button" data-etapa="${ETAPAS[i+1].id}">Continuar: ${ETAPAS[i+1].nome}</button>`:''}</div></div>`).join('')}</div></section>
  <section class="secao" data-secao="eusou">${tituloSecao('“Eu sou”','No Evangelho de João, Jesus se apresenta com sete imagens. Seis estão aqui, e a sétima abre esta página: o caminho, a verdade e a vida.')}<div class="grade">${EUSOU.map(q=>carta('jesus/'+q[0],q[1],BASE.jesus[q[0]].titulo,q[2])).join('')}</div></section>
  <section class="secao" data-secao="parabolas">${tituloSecao('Parábolas','Histórias simples com que Jesus abre o coração do Pai.')}<div class="grade">${PARABOLAS.map(q=>carta('jesus/'+q[0],q[1],BASE.jesus[q[0]].titulo,q[2],q[3])).join('')}</div></section>
  <figure class="citacao-fim"><blockquote class="epigrafe">Senhor Jesus Cristo, Filho de Deus, tende piedade de mim, pecador.</blockquote><figcaption class="meta">Oração de Jesus, antiga tradição dos monges do deserto</figcaption></figure></div>`]},

maria(){return ['Maria',`<div class="area pagina"><div class="com-arte"><div><h1 tabindex="-1">Maria</h1><p class="epigrafe">“Fazei tudo o que ele vos disser.”</p><p class="ouro">João 2,5</p><p class="intro">Mãe de Deus e nossa Mãe. Tudo o que a Igreja ensina sobre Maria nasce de Cristo e conduz de volta a Ele.</p></div>${ARTE_MARIA}</div>
  ${filtros([['todos','Tudo'],['dogmas','Dogmas'],['escritura','Na Escritura'],['titulos','Títulos'],['terco','Santo Terço']],'Filtrar assuntos','todos')}
  <section class="secao" data-secao="dogmas" style="margin-top:56px">${tituloSecao('Os quatro dogmas marianos','Verdades de fé que a Igreja reconheceu ao longo dos séculos. O ano indica a definição.')}<div class="grade" style="--col:4">${DOGMAS.map(q=>carta('maria/'+q[0],q[1],BASE.maria[q[0]].titulo,q[2],q[3])).join('')}</div></section>
  <section class="secao" data-secao="escritura">${tituloSecao('Maria na Sagrada Escritura','A estrada de Maria, do anúncio do anjo ao Cenáculo. Toque em cada parada para ler a explicação.')}<ol class="estrada deitada">${MARIA_ESC.map(q=>parada('maria/'+q[0],q[1],BASE.maria[q[0]].titulo,q[2])).join('')}</ol></section>
  <section class="secao" data-secao="titulos">${tituloSecao('Títulos e devoções','Uma só Mãe, muitos nomes. A data é a da festa ou memória litúrgica.')}<div class="grade">${TITULOS.map(q=>carta('maria/'+q[0],q[1],BASE.maria[q[0]].titulo,q[2],q[3])).join('')}</div></section>
  <section class="secao" data-secao="terco">${tituloSecao('O Santo Terço','Contemplar a vida de Cristo com os olhos de Maria.')}<div class="estudo"><svg class="ic" style="width:clamp(56px,6vw,84px);height:auto;color:var(--dourado)" aria-hidden="true"><use href="#i-terco"/></svg><div><h3>${frasehoje()}</h3><p>O guia completo mostra como rezar, conta por conta, e os vinte mistérios com a passagem e o fruto de cada um.</p></div><a class="botao cheio" href="#/oracoes/santo-terco">Rezar o Terço</a></div></section>
  <figure class="citacao-fim"><blockquote class="epigrafe">À vossa proteção recorremos, Santa Mãe de Deus. Não desprezeis as nossas súplicas em nossas necessidades, mas livrai-nos sempre de todos os perigos, ó Virgem gloriosa e bendita.</blockquote><figcaption class="meta">Sub tuum praesidium, uma das mais antigas orações marianas</figcaption></figure></div>`]},

santos(){const tot=[...SANTOS,...APOSTOLOS],q=v=>v==='todos'?tot.length:tot.filter(s=>temTag(s,v)).length;
  return ['Santos',`<div class="area pagina">${abertura('Santos','Quem trilhou essa estrada antes de nós, e por que seu testemunho ainda serve de exemplo.')}
  <h2 class="so-leitor">Todos os santos</h2><div class="barra">${filtros(FILTROS_SANTOS.map(([v,n])=>[v,n,q(v)]),'Filtrar santos','todos')}<label class="busca">${ic('busca')}<span class="so-leitor">Buscar santo</span><input type="search" placeholder="Buscar santo" data-busca></label></div>
  <section class="secao" data-lista style="margin-top:44px"><div class="testemunhas">${SANTOS.map(s=>`<a class="carta santo" data-item="${s.titulo} ${s.tags.join(' ')}" data-tags="${s.tags.map(chave).join(' ')}" href="#/santos/${s.id}"><figure>${FOTO_POS[s.id]?`<img src="${IMG[s.id]}" alt="${s.titulo}" style="object-position:${FOTO_POS[s.id]}" loading="lazy">`:ic('ostensorio')}</figure><div><p class="ouro">${s.festa}</p><h3>${s.titulo}</h3><p class="meta" style="margin:0;padding:0">${s.epoca}</p><q>${s.cit}</q><p class="meta">${s.tags.join(', ')}</p></div></a>`).join('')}</div></section>
  <section class="secao" data-lista>${tituloSecao('Apóstolos','Os Doze, enviados por Jesus, e São Paulo, apóstolo dos gentios. O desenho mostra o símbolo com que a tradição representa cada um.')}<div class="apostolos">${APOSTOLOS.map(s=>`<a class="carta apostolo" data-item="${s.titulo} ${s.tags.join(' ')}" data-tags="${s.tags.map(chave).join(' ')}" href="#/santos/${s.id}">${simb(s.simbolo)}<div><h3>${s.titulo}</h3><p>${s.epoca}</p><p class="ouro">${s.festa}</p></div></a>`).join('')}</div></section>
  <div class="vazio secao" hidden></div>
  <p class="meta creditos">Imagens: Teresinha, foto de Céline Martin. Agostinho, Philippe de Champaigne. Tomás de Aquino, Diego Velázquez. Inês, Domenichino. Inácio, Menológio de Basílio II. Francisco, Cimabue. Rafael, oficina de Andrea del Verrocchio. Todas em domínio público, via Wikimedia Commons. Tarcísio: escultura de Alexandre Falguière, foto de Rama, Wikimedia Commons, CC BY-SA 2.0 FR, recortada.</p></div>`]},

oracoes(){return ['Orações',`<div class="area pagina">${abertura('Orações','Palavras da Igreja para cada momento do dia, com o sentido de cada uma e um guia passo a passo para rezar os terços.')}
  ${filtros([['todos','Todas'],['essenciais','Essenciais'],['tercos','Terços'],['marianas','Marianas'],['dia','Para o dia']],'Filtrar orações','todos')}
  ${[ORACOES[0],null,ORACOES[1],ORACOES[2]].map((g,i)=>g?`<section class="secao" data-secao="${g.id}" ${i?'':'style="margin-top:56px"'}>${tituloSecao(g.nome,g.texto)}<div class="grade">${g.itens.map(k=>{const o=BASE.oracoes[k];return `<a class="carta oracao" href="#/oracoes/${k}"><h3>${o.titulo}</h3><q>${corta(o.txt[0])}</q><p class="meta">${o.sub}</p></a>`}).join('')}</div></section>`
  :`<section class="secao" data-secao="tercos">${tituloSecao('Terços explicados','Como rezar cada um, conta por conta, com os textos completos.')}<div class="grade">${Object.entries(TERCOS).map(([k,t])=>`<a class="carta terco-carta" href="#/oracoes/${k}">${ic('terco','g')}<h3>${t.titulo}</h3><p>${t.linha}</p><p class="meta">${t.meta}</p></a>`).join('')}</div></section>`).join('')}</div>`]},

missa(){return ['Missa',`<div class="area pagina">${abertura('Missa','A Santa Missa passo a passo: o que acontece em cada momento, o que significa e o que respondemos.')}
  <div class="missa"><nav class="indice preso" aria-label="Partes da Missa"><b>Partes da Missa</b>${MISSA.map(p=>`<button data-ir="${p.id}">${p.nome}</button>`).join('')}<button data-ir="simbolos">Cores e símbolos</button></nav><div>
  ${(()=>{let n=0;return MISSA.map((p,pi)=>`<section class="parte" id="${p.id}"><header><h2>${p.nome}</h2><p>${p.texto}</p><p class="meta">${p.ref}</p></header>${p.passos.map((s,si)=>{n++;return `<details class="momento" ${pi+si===0?'open':''}><summary><b>${n}</b><span class="nome"><h3>${s[0]}</h3><span class="previa">${s[2]}</span></span><span class="postura">${s[1]}</span><span class="mais" aria-hidden="true"></span></summary><div class="corpo"><div><h4>O que acontece</h4><p>${s[2]}</p></div><div><h4>O que significa</h4><p>${s[3]}</p></div>${s[5]?`<div class="dialogo"><p><small>Quem preside ou lê</small>${s[4]}</p><p><small>Nós respondemos</small><b>${s[5]}</b></p></div>`:''}</div></details>`}).join('')}</section>`).join('')})()}
  </div></div>
  <section class="secao" id="simbolos" style="margin-top:32px">${tituloSecao('Cores, símbolos e gestos','O que significam as cores, os objetos e os gestos que vemos na Santa Missa.')}${filtros([['todos','Todos'],['cores','Cores litúrgicas'],['simbolos','Símbolos'],['ritos','Ritos'],['tradicoes','Tradições']],'Filtrar símbolos','todos')}
  ${[['cores',4],['resto',5]].map(([q,c])=>`<div class="grade" style="--col:${c};margin-top:20px" data-lista>${LITURGIA.filter(l=>(l[1]==='cores')===(q==='cores')).map(([k,g,l])=>`<a class="carta" data-item="${BASE.liturgia[k].titulo}" data-tags="${g}" href="#/missa/${k}">${g==='cores'?`<span class="cor ${k}"></span>`:ic(LIT_ICONE[k],'g')}<h3>${BASE.liturgia[k].titulo}</h3><p>${l}</p></a>`).join('')}</div>`).join('')}</section></div>`]},

reflexoes(){return ['Reflexões',`<div class="area pagina">${abertura('Reflexões','Notas sobre a Sagrada Escritura, o Catecismo, a oração e o dia a dia.')}
  ${filtros([['todos','Todas'],...['Sagrada Escritura','Catecismo','Oração','Dia a Dia'].map(t=>[chave(t),t])],'Filtrar reflexões','todos')}
  <h2 class="so-leitor">Todas as reflexões</h2><div class="notas" style="margin-top:36px" data-lista>${REFLEXOES.map(([k,l])=>{const o=BASE.reflexoes[k];return `<a class="carta nota" data-item="${o.titulo}" data-tags="${chave(o.tag)}" href="#/reflexoes/${k}"><p class="ouro">${o.tag}</p><h3>${o.titulo}</h3><p>${l}</p></a>`}).join('')}</div></div>`]},
};
const chave=t=>({'Doutores da Igreja':'doutores'}[t]||semAcento(t).replace(/\s+/g,'-'));
const temTag=(s,v)=>s.tags.some(t=>chave(t)===v);
const corta=t=>t.length>86?t.slice(0,86).replace(/\s+\S*$/,'').replace(/[,;:.]$/,'')+'…':t;
const DIAS=['domingo','segunda-feira','terça-feira','quarta-feira','quinta-feira','sexta-feira','sábado'];
const etapaHoje=()=>ETAPAS.find(e=>e.dow.includes(hojeDow));
const frasehoje=()=>`Hoje, ${DIAS[hojeDow]}, rezamos os ${etapaHoje().misterios.toLowerCase()}`;

function paginaTerco(k){const t=TERCOS[k],dores=k==='sete-dores';
  const extra=k==='santo-terco'?`<section class="secao">${tituloSecao('Os vinte mistérios','A cada dia da semana corresponde um grupo de cinco mistérios. O fruto é a graça que pedimos ao meditar cada um.')}<div class="misterios">${[0,2,3,1].map(i=>{const e=ETAPAS[i],h=e===etapaHoje();return `<details class="grupo${h?' hoje':''}" data-hoje="${h}" open><summary>${h?'<span class="selo">Hoje</span>':''}<h3>${e.misterios}</h3><p class="ouro">${e.dias}</p></summary>${e.paradas.filter(p=>VIDA[p].m).map(p=>{const v=VIDA[p];return `<a href="#/oracoes/santo-terco/${p}"><b>${v.m}º</b><span><strong>${v.titulo}</strong><span class="meta">${v.ref}</span><p>${v.linha}</p><span class="ouro">Fruto: ${v.fruto}</span></span></a>`}).join('')}</details>`}).join('')}</div></section>`
  :dores?`<section class="secao">${tituloSecao('As sete dores de Maria','Uma para cada grupo de sete Ave-Marias.')}<ol class="grade" style="--col:4">${DORES.map((d,i)=>`<li class="carta"><span class="num">${i+1}ª</span><h3>${d[0]}</h3><p>${d[2]}</p><p class="meta">${d[1]}</p></li>`).join('')}</ol></section>`
  :`<section class="secao">${tituloSecao('O que estamos pedindo')}<div class="grade">${PEDIDOS.map(p=>`<div class="carta"><h3>${p[0]}</h3><p>${p[1]}</p></div>`).join('')}</div></section>`;
  return [t.titulo,`<div class="area pagina">${trilha([['Orações','oracoes'],['Terços','oracoes?f=tercos'],[t.titulo]])}<div style="height:14px"></div>${abertura(t.titulo,t.intro)}
  <section>${tituloSecao('Como rezar, conta por conta','Toque em um passo para ver no terço onde ele acontece.')}<div class="rezar"><div class="preso">${desenhoTerco(dores)}</div><ol class="passos">${BASE.tercos[k].map((p,i)=>{const reza=p.slice(2).join(' ');return `<li><button class="passo" type="button" data-conta="${t.contas[i]}" aria-pressed="false"><b>${i+1}</b><strong>${p[0]}</strong><span>${p[1]}</span>${reza?`<em>${reza}</em>`:''}</button></li>`}).join('')}</ol></div></section>
  <aside class="dica secao">${ic('lampada')}<h3>${t.dica[0]}</h3><p>${t.dica[1]}</p></aside>${extra}
  <section class="secao">${tituloSecao('Orações usadas neste terço')}<div class="atalhos">${t.usa.map(o=>`<a class="botao" href="#/oracoes/${k}/${o}">${BASE.oracoes[o].titulo}</a>`).join('')}</div></section></div>`]}
function desenhoTerco(dores){
  // oval alongado, como o terço pendurado; as contas ficam à mesma distância ao longo do fio
  const g=dores?7:5,n=dores?7:10,rx=160,ry=208,cx=200,cy=224,tot=g*(n+1),fim=cy+ry,N=2880,pts=[[cx,fim,0]]; let s=`<ellipse class="fio" cx="${cx}" cy="${cy}" rx="${rx}" ry="${ry}"/><path class="fio" d="M200 ${fim}V612"/>`;
  for(let k=1;k<=N;k++){const a=Math.PI/2-k*2*Math.PI/N,x=cx+Math.cos(a)*rx,y=cy+Math.sin(a)*ry,u=pts[k-1];pts.push([x,y,u[2]+Math.hypot(x-u[0],y-u[1])])}
  for(let i=1;i<tot;i++){const [x,y]=pts.find(p=>p[2]>=pts[N][2]*i/tot),grande=i%(n+1)===0;
    s+=`<circle class="${grande?'g':'p'}" cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="${grande?10:7}" data-c="${grande?'demais':i<=n?'dezena':'resto'}"/>`}
  const pend=dores?[['p','p3',506],['p','p3',534],['p','p3',562],['g','g2',474]]:[['g','g2',472],['p','p3',501],['p','p3',527],['p','p3',553],['g','g1',582]];
  s+=pend.map(([c,d,y])=>`<circle class="${c}" cx="200" cy="${y}" r="${c==='g'?10:7}" data-c="${d}"/>`).join('');
  s+=`<circle class="c" cx="200" cy="${fim}" r="16" data-c="medalha"/><path class="c" data-c="cruz" d="M194 606h12v22h22v12h-22v42h-12v-42h-22v-12h22z"/>`;
  return `<svg class="contas" viewBox="0 0 400 690" role="img" aria-label="Desenho do terço">${s}</svg>`}

/* ================= Janela de leitura ================= */
function detalhe(pag,id){
  const b=BASE, seq=(l,p)=>({lista:l,base:p});
  if(pag==='biblia')return {tag:'Bíblia',titulo:'Este estudo ainda está no Notion',txt:['Você já concluiu este conteúdo no seu caderno, mas o texto ainda não foi trazido para o portal. Por enquanto, a leitura completa disponível aqui é Tobias 14.'],link:['biblia/tobias/14','Ler Tobias 14']};
  if(pag==='jesus'||(pag==='oracoes/santo-terco'&&VIDA[id])){
    if(VIDA[id]){const v=VIDA[id],e=ETAPAS.find(e=>e.paradas.includes(id)),terco=pag!=='jesus';
      return {tag:v.m?`${v.m}º ${e.misterios.replace('Mistérios','mistério').replace(/s$/,'')}`:e.nome,titulo:v.titulo,sub:v.ref+(v.fruto?`. Fruto: ${v.fruto}`:''),...v,seq:seq(terco?e.paradas.filter(p=>VIDA[p].m):ETAPAS.flatMap(e=>e.paradas),pag)}}
    if(b.jesus[id])return {...b.jesus[id]}}
  if(pag==='maria'&&b.maria[id])return {...b.maria[id],seq:MARIA_ESC.some(m=>m[0]===id)?seq(MARIA_ESC.map(m=>m[0]),pag):null};
  if(pag==='santos'){const s=[...SANTOS,...APOSTOLOS].find(s=>s.id===id);if(s)return {...s,tag:s.festa,sub:s.epoca+'. '+s.tags.join(', '),foto:FOTO_POS[id]&&IMG[id],seq:s.apostolo?seq(APOSTOLOS.map(a=>a.id),pag):null}}
  if(pag==='missa'&&b.liturgia[id])return {...b.liturgia[id]};
  if(pag==='reflexoes'&&b.reflexoes[id])return {...b.reflexoes[id]};
  if(pag.startsWith('oracoes')&&b.oracoes[id]){const o=b.oracoes[id];return {tag:'Oração',...o,vidaTitulo:'Entenda a oração',reza:true,txt:id==='angelus'?o.txt.map(x=>x.replace(/(E ela concebeu do Espírito Santo\.|Faça-se em mim segundo a vossa palavra\.|E habitou entre nós\.|para que sejamos dignos das promessas de Cristo\.)/,'<b>$1</b>')):o.txt}}
  return null}
/* Dono do site: só aparece quando a página é aberta pelo painel (?dono). No site real, quem decide é o login. */
const DONO=new URLSearchParams(location.search).has('dono');
const rotaPainel=r=>{const [a,b]=r.partes;if(!a)return 'inicio';if(r.pagina.startsWith('biblia/tobias'))return r.pagina;if(a==='biblia')return a;
  if(a==='oracoes'&&TERCOS[b])return r.item&&VIDA[r.item]?'jesus/'+r.item:'tercos/'+b;return r.item?a+'/'+r.item:a};
const botaoEditar=r=>`<a class="botao cheio editar" href="painel.html#/${rotaPainel(r)}">${ic('pena')}Editar</a>`;
function mostrarEditar(r){seletorTeste(DONO,'prototipo.html#/'+r.cheio,'painel.html?admin#/'+rotaPainel(r));if(!DONO)return;$('body>.editar')?.remove();document.body.insertAdjacentHTML('beforeend',botaoEditar(r));document.body.classList.add('dono')}
const janela=$('#janela'); let voltarFoco=null, porClique=false;
function abrirJanela(r){
  const d=r.detalhe,i=d.seq?d.seq.lista.indexOf(r.item):-1,ant=i>0&&d.seq.lista[i-1],prox=i>-1&&d.seq.lista[i+1];
  const nome=(PAG[r.pagina]||PAG[r.partes[0]])? r.nomePagina:'';
  janela.className='janela'+(d.foto?' retrato':'');
  janela.innerHTML=`<header><button class="volta" type="button" data-fechar>${ic('voltar')}Voltar para ${nome}</button>${DONO?botaoEditar(r):''}<button class="redondo" type="button" data-fechar aria-label="Fechar">${ic('fechar')}</button></header>
  <div class="rola" tabindex="0">${d.foto?`<figure><img src="${d.foto}" alt="${d.titulo}" style="object-position:${FOTO_POS[r.item]}"><figcaption>${CREDITO[r.item]}</figcaption></figure>`:''}<div><p class="ouro">${d.tag}</p><h2 id="janela-titulo" tabindex="-1">${d.titulo}</h2>${d.sub?`<p class="meta">${d.sub}</p>`:''}${d.cit?`<p class="epigrafe">${d.cit}</p>`:'<div style="height:20px"></div>'}<div class="corpo-leitura">${paras(d.txt)}</div>${d.vida?`<div class="vida"><h3>${d.vidaTitulo||'Para a nossa vida'}</h3><p>${d.vida}</p></div>`:''}${d.link?`<p style="margin-top:22px"><a class="botao cheio" href="#/${d.link[0]}">${d.link[1]}</a></p>`:''}</div></div>
  ${i>-1?`<footer><span class="meta">${i+1} de ${d.seq.lista.length}</span><div class="passar"><button class="botao" type="button" data-passa="${ant||''}" ${ant?'':'disabled style="visibility:hidden"'}>Anterior</button><button class="botao" type="button" data-passa="${prox||''}" ${prox?'':'disabled style="visibility:hidden"'}>Próximo</button></div></footer>`:''}`;
  if(!janela.open){janela.showModal();document.body.style.overflow='hidden'}
  seguirEtapa(r.item);
  $('.rola',janela).scrollTop=0;$('#janela-titulo').focus({preventScroll:true});
}
function fecharJanela(){if(!janela.open)return;janela.close();document.body.style.overflow='';voltarFoco?.isConnected&&voltarFoco.focus({preventScroll:true});voltarFoco=null}
const sairDaJanela=()=>{const pai='#/'+atual.pagina;if(porClique){porClique=false;history.back()}else{history.replaceState(null,'',pai);rotear()}};
janela.addEventListener('cancel',e=>{e.preventDefault();sairDaJanela()});
janela.addEventListener('click',e=>{
  if(e.target===janela||e.target.closest('[data-fechar]'))return sairDaJanela();
  const p=e.target.closest('[data-passa]');if(p){history.replaceState(null,'',`#/${atual.detalhe.seq.base}/${p.dataset.passa}`);rotear()}
});

/* ================= Rotas ================= */
let atual={}; const alturas=new Map(); let clicou=false;
history.scrollRestoration='manual';
function lerRota(){
  let cheio=decodeURIComponent(location.hash.replace(/^#\/?/,'')); const [cam,q='']=cheio.split('?'),partes=cam.split('/').filter(Boolean);
  const r={cheio,partes,filtro:new URLSearchParams(q).get('f')};
  let p=partes.join('/');
  if(PAG[p]||(partes[0]==='oracoes'&&TERCOS[partes[1]]&&partes.length===2))r.pagina=p;
  else{const item=partes.at(-1);let pai=partes.slice(0,-1).join('/');if(p==='biblia/tobias-estudo')pai='biblia/tobias';
    const d=(PAG[pai]&&pai!==''||TERCOS[partes[1]])&&detalhe(p==='biblia/tobias-estudo'||p==='biblia/estudo'?'biblia':pai,item);
    if(d&&(pai.split('/')[0]!=='biblia'||/estudo$/.test(p))){r.pagina=pai;r.item=item;r.detalhe=d}else r.pagina=''}
  return r}
function rotear(){
  const r=lerRota(),mesma=r.pagina===atual.pagina&&r.filtro===atual.filtro;
  if(atual.pagina!==undefined&&!mesma&&!atual.detalhe)alturas.set(atual.chave,scrollY);
  r.chave=r.pagina+'|'+(r.filtro||''); const volta=!clicou; const veioDeClique=clicou; clicou=false;
  const aplicar=()=>{
    if(!r.detalhe)fecharJanela();
    if(!mesma||!atual.pronto){desenhar(r,volta)} else r.nomePagina=atual.nomePagina;
    r.pronto=true;atual=r;marcarMenu(r);mostrarEditar({...r,item:null});
    if(r.detalhe){if(veioDeClique)porClique=true;abrirJanela(r);document.title=r.detalhe.titulo+' · @estradaparao.ceu'}else document.title=r.nomePagina==='Início'?'@estradaparao.ceu':r.nomePagina+' · @estradaparao.ceu';
  };
  if(!mesma&&atual.pronto&&document.startViewTransition&&!calmo.matches&&!janela.open)document.startViewTransition(aplicar);else aplicar();
}
let limpar=[], seguirEtapa=()=>{};
function desenhar(r,volta){
  limpar.forEach(f=>f());limpar=[];menuMovel(false);
  const [nome,html]=(PAG[r.pagina]||(()=>paginaTerco(r.partes[1])))();
  r.nomePagina=nome;$('#conteudo').innerHTML=html;
  ligar(r);
  const y=volta?alturas.get(r.chave)||0:0;scrollTo({top:y,behavior:'instant'});
  if(atual.pronto&&!r.detalhe)$('#conteudo h1')?.focus({preventScroll:true});
}
document.addEventListener('click',e=>{const a=e.target.closest('a[href^="#/"]');if(!a||e.ctrlKey||e.metaKey||e.shiftKey)return;
  if(janela.contains(a)){porClique=false}
  if(a.getAttribute('href')===location.hash||(a.getAttribute('href')==='#/'&&!location.hash)){e.preventDefault();menuMovel(false);scrollTo({top:0,behavior:calmo.matches?'instant':'smooth'});return}
  clicou=true;if(!janela.open)voltarFoco=a});
$('[data-pular]').addEventListener('click',e=>{e.preventDefault();$('#conteudo').focus()});
addEventListener('hashchange',rotear);

/* ================= Comportamentos da página ================= */
function ligar(r){
  const m=$('#conteudo'); let f=r.filtro||'todos',busca='';
  const secoes=$$('[data-secao]',m),itens=$$('[data-item]',m),listas=$$('[data-lista]',m),vazio=$('.vazio',m);
  const aplicar=()=>{
    let n=0;
    $$('[data-filtro]',m).forEach(b=>b.setAttribute('aria-pressed',b.dataset.filtro===f));
    itens.forEach(i=>{const s=i.closest('[data-secao]');const ok=(f==='todos'||(s?s.dataset.secao===f:(i.dataset.tags||'').split(' ').includes(f)))&&semAcento(i.dataset.item).includes(semAcento(busca.trim()));i.hidden=!ok;i.style.display=ok?'':'none';n+=ok});
    secoes.forEach(s=>s.hidden=$('[data-item]',s)?!$$('[data-item]',s).some(i=>!i.hidden):f!=='todos'&&s.dataset.secao!==f);
    listas.forEach(l=>{if(l.matches('.secao'))l.hidden=!$$('[data-item]',l).some(i=>!i.hidden)});
    if(vazio){vazio.hidden=n>0;vazio.innerHTML=n?'':'<p>Nada encontrado com esse nome.</p><button type="button" data-limpa>Limpar busca e filtros</button>'}
    if(itens.length)$('#aviso').textContent=`${n} ${n===1?'resultado':'resultados'}`;
    estradas.forEach(e=>e());
  };
  const muda=()=>{if(document.startViewTransition&&!calmo.matches)document.startViewTransition(aplicar);else aplicar()};
  m.onclick=e=>{
    const b=e.target.closest('[data-filtro]');if(b){f=b.dataset.filtro;b.scrollIntoView({block:'nearest',inline:'center',behavior:'smooth'});muda()}
    if(e.target.closest('[data-limpa]')){f='todos';busca='';$('[data-busca]',m).value='';aplicar();$('[data-busca]',m).focus()}
    const i=e.target.closest('[data-ir]');if(i){const alvo=document.getElementById(i.dataset.ir);alvo&&(i.dataset.ir==='conteudo'?scrollTo({top:0,behavior:calmo.matches?'instant':'smooth'}):alvo.scrollIntoView({behavior:calmo.matches?'instant':'smooth'}))}
    const et=e.target.closest('[data-etapa]');if(et){etapa=et.dataset.etapa;verEtapa();if(!et.closest('.etapas-nav')){const n=$('.etapas-nav',m);n.scrollIntoView({behavior:calmo.matches?'instant':'smooth'});$(`[data-etapa=${etapa}]`,n).focus({preventScroll:true})}}
    const p=e.target.closest('.passo');if(p){const on=p.getAttribute('aria-pressed')!=='true';$$('.passo',m).forEach(x=>x.setAttribute('aria-pressed',x===p&&on));acender(on?p.dataset.conta:null)}
  };
  const acender=c=>{const t=$('.contas',m);t.classList.toggle('foco',!!c);$$('[data-c]',t).forEach(x=>x.classList.toggle('acesa',x.dataset.c===c))};
  $$('.passo',m).forEach(p=>{p.addEventListener('pointerenter',e=>e.pointerType==='mouse'&&acender(p.dataset.conta));p.addEventListener('pointerleave',e=>e.pointerType==='mouse'&&acender($('.passo[aria-pressed=true]',m)?.dataset.conta))});
  $('[data-busca]',m)?.addEventListener('input',e=>{busca=e.target.value;aplicar()});
  if(innerWidth<=620)$$('.grupo',m).forEach(g=>g.open=g.dataset.hoje==='true');
  let etapa=ETAPAS.find(x=>x.paradas.includes(r.item))?.id||'infancia',estradas;
  const verEtapa=()=>{$$('.etapa',m).forEach(x=>x.classList.toggle('vista',x.id===etapa));$$('.etapas-nav [data-etapa]',m).forEach(b=>b.setAttribute('aria-pressed',b.dataset.etapa===etapa));estradas?.forEach(f=>f())};
  verEtapa();
  seguirEtapa=$('.etapa',m)?id=>{const e=ETAPAS.find(x=>x.paradas.includes(id));if(!e)return;etapa=e.id;verEtapa();const a=$(`a[href="#/jesus/${id}"]`,m);if(a)voltarFoco=a}:()=>{};
  estradas=$$('.estrada',m).map(ligarEstrada);
  if(f!=='todos')aplicar();
  /* índice ativo + progresso de leitura */
  const alvos=[...new Set($$('.indice [data-ir]',m).map(b=>b.dataset.ir))].map(i=>document.getElementById(i)).filter(Boolean),leitura=$('[data-leitura]',m);
  document.documentElement.classList.toggle('lendo',!!leitura);
  const rolar=()=>{
    if(alvos.length){let a=alvos[0];alvos.forEach(x=>{if(x.id!=='conteudo'&&x.getBoundingClientRect().top<innerHeight*.38)a=x});
      if(rolar.a!==a){rolar.a=a;$$('.indice [data-ir]',m).forEach(b=>{const on=b.dataset.ir===a.id;b.classList.toggle('aqui',on);on?b.setAttribute('aria-current','true'):b.removeAttribute('aria-current');if(on&&innerWidth<=940){const pai=b.parentElement;pai.scrollTo({left:b.offsetLeft-20,behavior:'smooth'})}})}}
    if(leitura){const c=leitura.getBoundingClientRect();document.documentElement.style.setProperty('--lido',Math.min(1,Math.max(0,-c.top/(c.height-innerHeight*.7))).toFixed(4))}
    $$('.estrada',m).forEach(e=>{const c=e.getBoundingClientRect(),deitada=e.matches('.deitada')&&innerWidth>940;
      const v=deitada?(innerHeight*.95-c.top)/(innerHeight*.6):(innerHeight*.62-c.top)/c.height;e.style.setProperty('--andado',calmo.matches?1:Math.min(1,Math.max(0,v)).toFixed(4))});
  };
  let pend=0;const h=()=>{if(!pend)pend=requestAnimationFrame(()=>{pend=0;rolar()})};
  addEventListener('scroll',h,{passive:true});addEventListener('resize',h);rolar();
  limpar.push(()=>{removeEventListener('scroll',h);removeEventListener('resize',h)});
}
/* Desenha a estrada passando pelo centro de cada parada */
function ligarEstrada(el){
  const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');svg.setAttribute('aria-hidden','true');
  svg.innerHTML='<path class="via"/><path class="faixa"/><path class="luz" pathLength="1"/>';el.append(svg);
  const tracar=()=>{
    const c=el.getBoundingClientRect();if(!c.width)return;
    const deitada=el.matches('.deitada')&&innerWidth>940;
    const m0=deitada?Math.max(0,c.left):0,fim=deitada?document.documentElement.clientWidth-c.left:0;
    const p=$$('.marco',el).filter(m=>m.offsetParent).map(m=>{let x=m.offsetWidth/2,y=m.offsetHeight/2,n=m;while(n&&n!==el){x+=n.offsetLeft;y+=n.offsetTop;n=n.offsetParent}return [x,y]});
    if(!p.length)return;
    const a=p[0],z=p.at(-1);let d;
    if(deitada){const e=(a[0]-m0)/2;d=`M${-m0} ${a[1]+34}C${e} ${a[1]+34} ${e} ${a[1]} ${a[0]} ${a[1]}`;for(let i=1;i<p.length;i++){const m=(p[i-1][0]+p[i][0])/2;d+=`C${m} ${p[i-1][1]} ${m} ${p[i][1]} ${p[i][0]} ${p[i][1]}`}const s=p.length%2?34:-34,g=(z[0]+fim)/2;d+=`C${g} ${z[1]} ${g} ${z[1]+s} ${fim} ${z[1]+s}`}
    else{d=`M${a[0]} ${Math.max(0,a[1]-46)}L${a[0]} ${a[1]}`;for(let i=1;i<p.length;i++){const m=(p[i-1][1]+p[i][1])/2;d+=`C${p[i-1][0]} ${m} ${p[i][0]} ${m} ${p[i][0]} ${p[i][1]}`}d+=`L${z[0]} ${z[1]+44}`}
    $$('path',svg).forEach(x=>x.setAttribute('d',d));
  };
  const o=new ResizeObserver(tracar);o.observe(el);limpar.push(()=>o.disconnect());document.fonts?.ready.then(tracar);tracar();return tracar;
}

/* ================= Rodapé e tema ================= */
function montarRodape(){
  $('#rodape').innerHTML=`<svg class="folhas" viewBox="0 0 1440 96" preserveAspectRatio="none" aria-hidden="true"><path class="folha" d="M0 40C260-6 560-2 720 62 880-2 1180-6 1440 40"/><path class="folha" d="M0 51C260 5 560 9 720 73 880 9 1180 5 1440 51"/><path class="capa" d="M0 62C260 16 560 20 720 84 880 20 1180 16 1440 62V97H0Z"/></svg>
  <button class="fita" type="button" aria-label="Voltar ao topo da página" data-topo>${ic('voltar')}</button>
  <div class="area pe"><div class="pe-marca"><svg viewBox="0 0 160 180" aria-hidden="true"><use href="#i-logo"/></svg><p><span class="epigrafe">“A Eucaristia é a minha estrada para o céu.”</span><span>São Carlo Acutis</span></p></div>
  <nav aria-label="Mapa do site"><ul>${[['biblia','Bíblia'],['jesus','Jesus'],['maria','Maria'],['santos','Santos'],['oracoes','Orações'],['missa','Missa'],['reflexoes','Reflexões']].map(([h,n])=>`<li><a href="#/${h}">${n}</a></li>`).join('')}</ul></nav>
  <a class="pe-insta" href="https://www.instagram.com/estradaparao.ceu" target="_blank" rel="noopener">${ic('instagram')}@estradaparao.ceu<span class="so-leitor"> no Instagram, abre em nova aba</span></a></div>`;
  $('[data-topo]').addEventListener('click',()=>scrollTo({top:0,behavior:calmo.matches?'instant':'smooth'}));
}
const rotuloTema=()=>$('#tema').setAttribute('aria-label',document.documentElement.dataset.tema==='escuro'?'Usar modo claro':'Usar modo escuro');
$('#tema').addEventListener('click',()=>{const n=document.documentElement.dataset.tema==='escuro'?'claro':'escuro';const f=()=>{document.documentElement.dataset.tema=n;$('meta[name=theme-color]').content=n==='escuro'?'#0f1a2b':'#162a47';rotuloTema()};
  try{localStorage.setItem('tema',n)}catch{} document.startViewTransition&&!calmo.matches?document.startViewTransition(f):f()});
montarMenu();montarRodape();rotuloTema();rotear();
