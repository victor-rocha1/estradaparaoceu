/* Painel do dono (protótipo): os dados vivem na memória e voltam ao original ao recarregar. */
const $=(s,e=document)=>e.querySelector(s),$$=(s,e=document)=>[...e.querySelectorAll(s)];
const ic=n=>`<svg class="ic" aria-hidden="true"><use href="#i-${n}"/></svg>`;
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
const texto=v=>Array.isArray(v)?v.map(x=>x.replace(/<[^>]+>/g,'')).join('\n\n'):v||'';
const paras=v=>texto(v).split(/\n\s*\n/).filter(x=>x.trim()).map(x=>`<p>${esc(x)}</p>`).join('');
const slug=s=>s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')||'item';

/* ---------- Dados: os mesmos do site ---------- */
const no=(g,id,o)=>({id,grupo:g,estado:'publicado',...o,txt:texto(o.txt)});
const t14=BASE.tobias14;
const D={
  biblia:[{id:'tobias',titulo:'Tobias',grupo:'Antigo Testamento',estado:'publicado',txt:texto(BASE.tobias.resumo)},...NT.map(n=>({id:slug(n),titulo:n,grupo:'Novo Testamento',estado:'rascunho',txt:''}))],
  capitulos:BASE.tobias.caps.map((c,i)=>i===13?{id:'14',livro:'tobias',numero:14,titulo:'O Fim da Jornada, a Fé que Persevera e a Herança do Bem',estado:'publicado',txt:t14[0],partes:[
      {versos:'1-11',titulo:'As Últimas Palavras de Tobit e o Testamento de Fé',resumo:t14[1],explica:t14[2],cic:t14[3],fecho:t14[4]},
      {versos:'12-15',titulo:'A Obediência de Tobias e o Cumprimento das Promessas',resumo:t14[5],explica:t14[6],cic:t14[7],fecho:t14[8]}]}
    :{id:String(i+1),livro:'tobias',numero:i+1,titulo:c,estado:'rascunho',txt:'',partes:[{}]}),
  jesus:[...QUEM.map(q=>no('Quem é Jesus',q[0],J[q[0]])),...ETAPAS.flatMap(e=>e.paradas.map(p=>no('Vida de Jesus: '+e.nome,p,{...VIDA[p],sub:VIDA[p].ref}))),...EUSOU.map(q=>no('“Eu sou”',q[0],J[q[0]])),...PARABOLAS.map(q=>no('Parábolas',q[0],J[q[0]]))],
  maria:[...DOGMAS.map(q=>no('Dogmas',q[0],M[q[0]])),...TITULOS.map(q=>no('Títulos',q[0],M[q[0]])),...MARIA_ESC.map(q=>no('Maria na Escritura',q[0],M[q[0]]))],
  santos:[...SANTOS.map(s=>no('Santos',s.id,s)),...APOSTOLOS.map(s=>no('Apóstolos',s.id,s))],
  oracoes:ORACOES.flatMap(g=>g.itens.map(i=>no(g.nome,i,BASE.oracoes[i]))),
  tercos:Object.entries(TERCOS).map(([id,t])=>({id,grupo:'Terços',estado:'publicado',titulo:t.titulo,linha:t.linha,txt:t.intro,partes:(BASE.tercos[id]||[]).map(p=>({quando:p[0],faz:p[1]}))})),
  missa:[...MISSA.flatMap(m=>m.passos.map(p=>({id:slug(p[0]),grupo:m.nome,estado:'publicado',titulo:p[0],posicao:p[1],txt:p[2],vida:p[3],padre:p[4],povo:p[5]}))),...LITURGIA.map(l=>no('Cores, símbolos e tradições',l[0],BASE.liturgia[l[0]]))],
  reflexoes:REFLEXOES.map(([id,l])=>no('Reflexões',id,{...BASE.reflexoes[id],linha:l})),
};
const INICIO={cartoes:[['jesus','Jesus'],['maria','Maria'],['santos','Santos'],['oracoes','Orações'],['missa','Missa'],['reflexoes','Reflexões']].map(([id,titulo])=>({id,titulo})),destaque:'auto'};
const TAGS=['Mártires','Doutores da Igreja','Eucaristia','Jovens','Fundadores','Arcanjos'];

/* ---------- Categorias e campos ----------
   campo: [chave, rótulo, tipo, ajuda, obrigatório]. Um array de campos dentro de outro divide a linha. */
const T=['titulo','Título','linha','',1],X=(r='Texto',a='Deixe uma linha em branco entre os parágrafos.')=>['txt',r,'longo',a,1],CIT=['cit','Citação de abertura','linha','Com a referência. Exemplo: (Jo 6,35)'],VIDA_C=['vida','Para a nossa vida','curto'],G=['grupo','Seção da página','grupo'];
const CAT={
  biblia:{nome:'Bíblia',icone:'livro',um:'livro',novo:'Novo livro',site:i=>i.id==='tobias'?'biblia/tobias':'biblia',campos:[[['titulo','Nome do livro','linha','',1],['grupo','Testamento','grupo']],X('Resumo do livro')]},
  jesus:{nome:'Jesus',icone:'jhs',um:'conteúdo',novo:'Novo conteúdo',campos:[G,T,['sub','Referência','linha','Passagem, concílio ou número do Catecismo'],['linha','Chamada','curto','Uma frase. Aparece no cartão ou na estrada da vida de Jesus.'],CIT,X(),VIDA_C,['fruto','Fruto do mistério','linha','Só nos acontecimentos rezados no Terço.']]},
  maria:{nome:'Maria',icone:'maria',um:'conteúdo',novo:'Novo conteúdo',campos:[G,T,['sub','Referência','linha','Passagem, concílio, festa ou número do Catecismo'],CIT,X(),VIDA_C]},
  santos:{nome:'Santos',icone:'santo',um:'santo',novo:'Novo santo',campos:[[['titulo','Nome','linha','',1],G],[['festa','Dia da festa','linha','Exemplo: 1º de outubro'],['epoca','Quando viveu ou quem era','linha']],['foto','Foto','foto'],['tags','Aparece nos filtros','tags'],CIT,X('História'),VIDA_C]},
  oracoes:{nome:'Orações',icone:'vela',um:'oração',novo:'Nova oração',campos:[[['titulo','Nome da oração','linha','',1],['grupo','Grupo','grupo']],['sub','Quando rezar','linha'],X('Oração','Deixe uma linha em branco entre as estrofes.'),['vida','Entenda a oração','curto']]},
  tercos:{nome:'Terços',icone:'terco',um:'terço',novo:'Novo terço',site:i=>'oracoes/'+i.id,campos:[T,['linha','Chamada','curto','Aparece no cartão, na página de Orações.'],X('Apresentação'),['partes','Como rezar','passos']]},
  missa:{nome:'Missa',icone:'calice',um:'momento',novo:'Novo momento',site:i=>MISSA.some(m=>m.nome===i.grupo)?'missa':'missa/'+i.id,campos:[[T,['grupo','Parte da Missa','grupo']],['posicao','Posição do corpo','linha','Exemplo: De pé'],X('O que acontece'),['vida','O que significa','curto'],['padre','O sacerdote diz','curto'],['povo','Respondemos','curto']]},
  reflexoes:{nome:'Reflexões',icone:'pena',um:'reflexão',novo:'Nova reflexão',campos:[T,[['tag','Categoria','linha','Exemplo: Sagrada Escritura'],['','','']],['linha','Chamada','curto','Uma ou duas frases. Aparece na lista de reflexões.'],X()]},
  capitulos:{nome:'Tobias',um:'capítulo',novo:'Novo capítulo',site:i=>i.partes?.[0]?.titulo?'biblia/tobias/'+i.id:'biblia/tobias',campos:[['livro','Livro','livro'],[['numero','Número','numero','',1],T],X('Resumo do capítulo'),['partes','Passagens','passagens']]},
};
CAT.reflexoes.campos[1]=CAT.reflexoes.campos[1][0];
const url=(c,i='')=>c==='capitulos'?`#/biblia/tobias${i&&'/'+i}`:`#/${c}${i&&'/'+i}`;
const noSite=r=>`prototipo.html?dono#/${r}`;
const caminhoSite=(c,i)=>CAT[c].site?CAT[c].site(i):c+'/'+i.id;
const nomeDe=(c,i)=>c==='capitulos'?`Tobias ${i.numero}`:i.titulo;
const ESTADO={publicado:'Publicado',revisao:'Em revisão',rascunho:'Rascunho'};
const estado=e=>`<span class="estado ${e}"><i aria-hidden="true"></i>${ESTADO[e]}</span>`;

/* ---------- Peças ---------- */
const linha=(c,i,extra)=>{
  const sub=extra??(c==='capitulos'?i.titulo:c==='biblia'?(i.id==='tobias'?'14 capítulos, 1 publicado':'Aparece no site como “em breve”'):i.festa?`${i.festa}. ${i.epoca}`:i.sub||i.ref||i.tag||i.linha||i.posicao||'');
  const foto=c==='santos'?(IMG[i.id]?`<img src="${IMG[i.id]}" alt="" style="object-position:${FOTO_POS[i.id]||'50% 20%'}">`:`<span class="sem-foto">${ic('santo')}</span>`):'';
  const h=c==='biblia'&&i.id==='tobias'?'#/biblia/tobias':url(c,i.id);
  return `<li class="lin" data-id="${i.id}" data-busca="${esc(nomeDe(c,i)+' '+sub)}" data-estado="${i.estado||''}">${foto}<div class="oq"><a href="${h}">${esc(nomeDe(c,i))}</a>${sub?`<span>${esc(sub)}</span>`:''}</div>${i.estado?estado(i.estado):''}<span class="ed" aria-hidden="true">${h==='#/biblia/tobias'?'Abrir':'Editar'}</span>${i.estado==='publicado'?`<a class="ver" href="${noSite(caminhoSite(c,i))}" aria-label="Ver ${esc(nomeDe(c,i))} no site">Ver</a>`:''}${mover(nomeDe(c,i))}</li>`};
const mover=n=>`<span class="mover"><button type="button" data-sobe aria-label="Subir ${esc(n)}">${ic('voltar')}</button><button type="button" data-desce aria-label="Descer ${esc(n)}">${ic('voltar')}</button></span>`;
const folha=l=>`<ul class="folha-lista">${l.join('')}</ul>`;
const grupos=l=>[...new Set(l.map(i=>i.grupo))];

/* ---------- Telas ---------- */
function telaEntrada(){return `<main class="entrada"><div><svg class="logo" viewBox="0 0 160 180" aria-hidden="true"><use href="#i-logo"/></svg><h1 tabindex="-1">Painel</h1><p>Só a conta autorizada entra aqui.</p>
  <button class="google" type="button" data-entrar><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.5 0 6.700 1.200 9.200 3.600l6.900-6.900C35.900 2.400 30.500 0 24 0 14.600 0 6.500 5.400 2.600 13.200l8 6.200C12.400 13.700 17.700 9.500 24 9.500z"/><path fill="#4285F4" d="M47 24.500c0-1.600-.2-3.100-.4-4.500H24v9h12.900c-.6 3-2.300 5.500-4.800 7.200l7.700 6C44.400 38 47 31.800 47 24.500z"/><path fill="#FBBC05" d="M10.500 28.600a14.500 14.500 0 0 1 0-9.200l-8-6.200a24 24 0 0 0 0 21.600z"/><path fill="#34A853" d="M24 48c6.500 0 11.900-2.100 15.900-5.800l-7.700-6c-2.200 1.500-4.900 2.300-8.200 2.300-6.300 0-11.600-4.200-13.500-9.900l-8 6.200C6.500 42.600 14.600 48 24 48z"/></svg>Entrar com o Google</button>
  <a class="volta" href="prototipo.html">Voltar ao site</a></div></main>`}
function telaGeral(){
  const faltam=D.capitulos.filter(c=>c.estado!=='publicado').reverse(), outros=Object.keys(CAT).filter(c=>!['biblia','capitulos'].includes(c)).flatMap(c=>D[c].filter(i=>i.estado!=='publicado').map(i=>linha(c,i)));
  return `<div class="cima"><div><h1 tabindex="-1">Olá, Victor</h1></div><div class="acoes"><a class="botao cheio" href="#/biblia/tobias/novo">Novo capítulo</a><a class="botao" href="#/reflexoes/novo">Nova reflexão</a></div></div>
  <section class="conjunto"><h2>Para terminar</h2>${folha([...outros,...faltam.slice(0,3).map(c=>linha('capitulos',c)),...(IMG.carlo?[]:[linha('santos',{...D.santos.find(s=>s.id==='carlo'),estado:''},'Falta uma foto autorizada')])])}<p style="margin-top:12px"><a class="volta" href="#/biblia/tobias">Ver os ${faltam.length} capítulos em rascunho</a></p></section>
  <section class="conjunto"><h2>No ar</h2>${folha([...D.capitulos.filter(c=>c.estado==='publicado').map(c=>linha('capitulos',c)),...D.reflexoes.filter(c=>c.estado==='publicado').map(c=>linha('reflexoes',c))])}</section>`}
function telaLista(c){
  const k=CAT[c],l=c==='capitulos'?[...D[c]].sort((a,b)=>a.numero-b.numero):D[c],n=l.filter(i=>i.estado==='publicado').length,gs=c==='capitulos'?[null]:grupos(l);
  return `${c==='capitulos'?`<a class="volta" href="#/biblia">${ic('voltar')}Bíblia</a>`:''}<div class="cima"><h1 tabindex="-1">${k.nome}</h1><div class="acoes">${c==='capitulos'?'<a class="botao" href="#/biblia/tobias/livro">Editar o livro</a>':`<button class="botao" type="button" data-ordenar aria-pressed="false">Mudar a ordem</button>`}<a class="botao cheio" href="${url(c,'novo')}">${k.novo}</a></div></div>
  <div class="ferramentas"><div class="filtros" role="group" aria-label="Filtrar por estado">${[['','Todos',l.length],['publicado','Publicados',n],['rascunho','Não publicados',l.length-n]].map(([v,t,q],i)=>`<button class="filtro" type="button" data-filtro="${v}" aria-pressed="${!i}">${t} <small>${q}</small></button>`).join('')}</div><label class="busca">${ic('busca')}<span class="so-leitor">Buscar em ${k.nome}</span><input type="search" placeholder="Buscar" data-buscar></label></div>
  ${gs.map(g=>{const li=g?l.filter(i=>i.grupo===g):l;return `<section class="conjunto" data-grupo="${esc(g||'')}">${g&&gs.length>1?`<h2>${esc(g)}<small>${li.length}</small></h2>`:''}${folha(li.map(i=>linha(c,i)))}</section>`}).join('')}<p class="nada" hidden>Nada encontrado. Tente outra palavra ou volte para “Todos”.</p>`}
function telaInicio(){return `<div class="cima"><div><h1 tabindex="-1">Início</h1><p>O que aparece na primeira página do site.</p></div></div>
  <section class="conjunto" style="margin-top:0"><h2 id="dest">Último estudo adicionado</h2><div class="campo"><label for="destaque">Capítulo em destaque</label><select id="destaque"><option value="auto">Automático: o capítulo publicado mais recente</option>${D.capitulos.filter(c=>c.estado==='publicado').map(c=>`<option value="${c.id}"${INICIO.destaque===c.id?' selected':''}>Tobias ${c.numero}: ${esc(c.titulo)}</option>`).join('')}</select></div></section>
  <section class="grupo ordenando" data-grupo="inicio"><h2>Ordem dos cartões</h2>${folha(INICIO.cartoes.map(i=>`<li class="lin" data-id="${i.id}"><div class="oq"><strong>${i.titulo}</strong></div>${mover(i.titulo)}</li>`))}</section>`}
function telaFotos(){return `<div class="cima"><div><h1 tabindex="-1">Fotos</h1><p>Toda foto leva o crédito de quem fez. Para trocar uma, abra o santo.</p></div></div><div class="galeria">${D.santos.filter(s=>IMG[s.id]||s.id==='carlo').map(s=>`<figure>${IMG[s.id]?`<img src="${IMG[s.id]}" alt="${esc(s.titulo)}" style="object-position:${FOTO_POS[s.id]||'50% 20%'}">`:`<span class="sem-foto">${ic('santo')}</span>`}<figcaption><a href="#/santos/${s.id}">${esc(s.titulo)}</a>${esc(s.credito||CREDITO[s.id]||'Falta uma foto autorizada.')}</figcaption></figure>`).join('')}</div>`}

/* ---------- Formulário ---------- */
let ficha=null,mudou=false;
const campo=(f,o,p='')=>{
  if(Array.isArray(f[0]))return `<div class="dupla"${f[0][2]==='numero'?' style="--dupla:120px 1fr"':''}>${f.map(x=>campo(x,o,p)).join('')}</div>`;
  const [k,r,t,a,ob]=f,id=`c-${p}${k}`,v=o[k],d=a?` aria-describedby="${id}-a"`:'',base=`id="${id}" name="${p}${k}"${d}`;
  if(t==='passagens'||t==='passos')return `<h2>${r}</h2>${(v?.length?v:[{}]).map((x,i,l)=>parte(t,x,i,l.length)).join('')}<div><button class="botao" type="button" data-mais>${t==='passos'?'Adicionar passo':'Adicionar passagem'}</button></div>`;
  let e;
  if(t==='grupo')e=`<select ${base}>${(c=>[...new Set([...grupos(D[c]),...(c==='biblia'?['Antigo Testamento']:[])])])(ficha.cat).map(g=>`<option${g===v?' selected':''}>${esc(g)}</option>`).join('')}</select>`;
  else if(t==='livro')e=`<select ${base}>${D.biblia.map(b=>`<option value="${b.id}"${b.id===(v||'tobias')?' selected':''}>${b.titulo}</option>`).join('')}</select>`;
  else if(t==='tags')return `<div class="campo" role="group" aria-label="${r}"><span class="rot">${r}</span><div class="marcas">${TAGS.map(x=>`<label><input type="checkbox" name="tags" value="${x}"${v?.includes(x)?' checked':''}>${x}</label>`).join('')}</div></div>`;
  else if(t==='foto'){const src=o.novaFoto||IMG[o.id];return `<div class="campo"><span class="rot">Foto</span><div class="foto-campo">${src?`<img src="${src}" alt="Foto atual" style="object-position:${o.novaFoto?'50% 20%':FOTO_POS[o.id]||'50% 20%'}">`:`<span class="sem-foto">${ic('santo')}</span>`}<div><div><label class="botao" for="c-arquivo">${src?'Trocar a foto':'Escolher uma foto'}</label><input class="so-leitor" type="file" id="c-arquivo" accept="image/*"></div><div class="campo" data-campo="credito"><label for="c-credito">Crédito e licença</label><input id="c-credito" name="credito" value="${esc(o.credito??CREDITO[o.id]??'')}" aria-describedby="c-credito-a"><small id="c-credito-a">Quem fez e em que condições pode ser usada. Obrigatório quando há foto.</small></div></div></div></div>`}
  else if(t==='curto'||t==='longo')e=`<textarea ${base}${t==='longo'?' class="alta"':''}>${esc(texto(v))}</textarea>`;
  else e=`<input ${base} value="${esc(v)}"${t==='numero'?' inputmode="numeric"':''}>`;
  return `<div class="campo" data-campo="${p}${k}"${ob?' data-ob':''}><label for="${id}">${r}</label>${e}${a?`<small id="${id}-a">${a}</small>`:''}</div>`};
const PASSAGEM=[[['versos','Versículos','numero','Exemplo: 1-11'],['titulo','Título','linha','',1]],['resumo','Resumo','curto','',1],['explica','Explicação','longo','',1],['cic','Trecho do Catecismo','curto','Sempre com o número do parágrafo.'],['fecho','Final da explicação','curto','O que vem depois do trecho do Catecismo.']];
const PASSO=[['quando','Onde você está no terço','linha','Exemplo: Na cruz',1],['faz','O que rezar','curto','',1]];
const parte=(t,x,i,n)=>`<section class="parte" data-parte="${i}"><header><h3>${t==='passos'?'Passo':'Passagem'} ${i+1}</h3>${n>1?`<span class="acoes" style="width:auto;align-items:center"><button class="tira" type="button" data-tira aria-label="Remover ${t==='passos'?'passo':'passagem'} ${i+1}">Remover</button>${mover((t==='passos'?'passo ':'passagem ')+(i+1))}</span>`:''}</header>${(t==='passos'?PASSO:PASSAGEM).map(f=>campo(f,x,`partes.${i}.`)).join('')}</section>`;
function telaFicha(c,id){
  const k=CAT[c],novo=id==='novo',item=novo?null:D[c].find(i=>i.id===id);
  ficha={cat:c,item,o:item?structuredClone(item):{estado:'rascunho',grupo:grupos(D[c])[0],numero:c==='capitulos'?'':undefined}};mudou=false;
  return desenhaFicha()}
function desenhaFicha(){
  const {cat:c,item,o}=ficha,k=CAT[c],pub=o.estado==='publicado',volta=c==='capitulos'?['Tobias','#/biblia/tobias']:[k.nome,item?.id==='tobias'?'#/biblia/tobias':'#/'+c];
  return `<a class="volta" href="${volta[1]}">${ic('voltar')}${volta[0]}</a><h1 tabindex="-1">${item?esc(nomeDe(c,item)):k.novo}</h1>
  <form id="ficha" novalidate><div class="faixa">${estado(o.estado)}<div class="acoes">${pub?'<button class="botao" type="button" data-acao="tirar">Despublicar</button>':`<button class="botao" type="button" data-acao="rascunho">Salvar rascunho</button>`}<button class="botao" type="button" data-acao="ver">Ver como fica</button><button class="botao cheio" type="submit">${pub?'Salvar no site':'Publicar'}</button></div></div>
  <div class="ficha">${k.campos.map(f=>campo(f,o)).join('')}
  <h2>Revisão</h2><div class="campo" data-campo="revisor"><label for="c-revisor">Revisado por</label><input id="c-revisor" name="revisor" value="${esc(o.revisor)}" aria-describedby="c-revisor-a"><small id="c-revisor-a">Quem conferiu o texto à luz da fé da Igreja. Obrigatório para publicar. Não aparece no site.</small></div>
  ${pub?'':`<div class="marcas"><label><input type="checkbox" name="emrevisao"${o.estado==='revisao'?' checked':''}>Está com o revisor</label></div>`}</div></form>`}
function lerFicha(){
  const o=ficha.o,f=new FormData($('#ficha'));
  for(const [n,v] of f){if(n==='tags'||n==='emrevisao')continue;const p=n.split('.');if(p.length===3){(o.partes??=[]);(o.partes[p[1]]??={})[p[2]]=v}else o[n]=v}
  if(CAT[ficha.cat].campos.some(x=>x[0]==='tags'))o.tags=f.getAll('tags');
  o.quer=f.has('emrevisao')?'revisao':'rascunho';return o}
function redesenha(foco){$('#mesa').innerHTML=desenhaFicha();if(foco)$(foco)?.focus()}
function validar(publica){
  $$('.falta').forEach(e=>e.remove());$$('.campo.erro').forEach(e=>{e.classList.remove('erro');$('[aria-invalid]',e)?.removeAttribute('aria-invalid')});
  const o=lerFicha(),erros=[],mal=(n,m)=>erros.push([n,m]);
  const vazio=n=>!($(`[name="${n}"]`)?.value.trim());
  if(!publica){if(vazio('titulo'))mal('titulo','Dê um título para salvar o rascunho.')}
  else{
    $$('[data-ob]').forEach(e=>vazio(e.dataset.campo)&&mal(e.dataset.campo,'Preencha para publicar.'));
    if($('#c-credito')&&(o.novaFoto||IMG[o.id])&&vazio('credito'))mal('credito','Informe o crédito e a licença da foto.');
    if(vazio('revisor'))mal('revisor','Informe quem revisou o texto para publicar.')}
  if(ficha.cat==='capitulos'&&!vazio('numero')){const n=+o.numero;
    if(!Number.isInteger(n)||n<1)mal('numero','Use um número inteiro.');
    else if(D.capitulos.some(c=>c!==ficha.item&&c.numero===n&&c.livro===(o.livro||'tobias')))mal('numero',`O capítulo ${n} já existe. Abra-o para editar.`)}
  else if(ficha.cat==='capitulos'&&!publica)mal('numero','Informe o número do capítulo.');
  erros.forEach(([n,m])=>{const e=$(`[data-campo="${n}"]`),i=$('input,textarea',e);e.classList.add('erro');i.setAttribute('aria-invalid','true');e.insertAdjacentHTML('beforeend',`<span class="falta" id="f-${n}">${m}</span>`);i.setAttribute('aria-describedby',[i.getAttribute('aria-describedby'),'f-'+n].filter(Boolean).join(' '))});
  if(erros.length){const p=$('.campo.erro :is(input,textarea)');p.focus();p.scrollIntoView({block:'center'});recado(erros.length===1?'Falta um campo.':`Faltam ${erros.length} campos.`)}
  return !erros.length}
function guardar(est,msg){
  const o=ficha.o,c=ficha.cat;o.estado=est;delete o.quer;if(o.numero!==undefined)o.numero=+o.numero;
  if(ficha.item)Object.assign(ficha.item,o);
  else{let id=c==='capitulos'?String(o.numero):slug(o.titulo),n=2,b=id;while(D[c].some(i=>i.id===id))id=b+'-'+n++;o.id=id;D[c].push(ficha.item=o);ficha.o=structuredClone(o)}
  if(o.novaFoto){IMG[ficha.item.id]=o.novaFoto;FOTO_POS[ficha.item.id]='50% 20%';delete ficha.item.novaFoto;delete ficha.o.novaFoto}
  mudou=false;history.replaceState(null,'',url(c,ficha.item.id));atual=location.hash;redesenha();recado(msg)}
function previa(){
  const o=lerFicha(),c=ficha.cat;let h;
  if(c==='capitulos')h=`<article class="area pagina"><header class="cap-topo"><span class="cap-num" aria-hidden="true">${esc(o.numero)}</span><h1 tabindex="-1">${esc(o.titulo)||'Sem título'}</h1><div class="leitura"><h2>Resumo do capítulo</h2>${paras(o.txt)}</div></header>${(o.partes||[]).map(p=>`<section class="passagem"><header>${p.versos?`<span class="versos">${esc(p.versos)}</span>`:''}<h2>${esc(p.titulo)}</h2></header><div class="bloco"><div class="apoio"><h3>Resumo</h3>${paras(p.resumo)}</div><div class="explica leitura"><h3>Explicação</h3>${paras(p.explica)}${p.cic?`<p class="cic">${esc(p.cic)}</p>`:''}${paras(p.fecho)}</div></div></section>`).join('')}</article>`;
  else{const f=c==='santos'&&(o.novaFoto||IMG[o.id]);h=`<article class="solta">${f?`<img src="${f}" alt="">`:''}<p class="ouro">${esc(o.tag||o.festa||o.grupo)}</p><h2 tabindex="-1">${esc(o.titulo)||'Sem título'}</h2>${o.sub||o.ref||o.epoca||o.posicao?`<p class="meta">${esc(o.sub||o.ref||o.epoca||o.posicao)}</p>`:''}${o.cit?`<p class="epigrafe">${esc(o.cit)}</p>`:''}<div class="txt">${paras(o.txt)}</div>${o.vida?`<div class="vida"><h3>${c==='oracoes'?'Entenda a oração':c==='missa'?'O que significa':'Para a nossa vida'}</h3>${paras(o.vida)}</div>`:''}${o.padre?`<div class="vida"><h3>O sacerdote diz</h3>${paras(o.padre)}</div>`:''}${o.povo?`<div class="vida"><h3>Respondemos</h3>${paras(o.povo)}</div>`:''}${(o.partes||[]).map((p,i)=>`<div class="vida"><h3>${i+1}. ${esc(p.quando)}</h3>${paras(p.faz)}</div>`).join('')}</article>`}
  const d=$('#previa');d.innerHTML=`<header><span>Prévia. O visitante ainda não vê estas mudanças.</span><button class="botao" type="button" data-fecha>Voltar a editar</button></header>${h}`;d.showModal();d.scrollTop=0}
let tempo;function recado(m){const r=$('#recado');r.textContent=m;r.classList.add('visivel');clearTimeout(tempo);tempo=setTimeout(()=>r.classList.remove('visivel'),3600)}
function perguntar(t,p,sim,nao,f){const d=$('#pergunta');d.innerHTML=`<h2 id="pergunta-t">${t}</h2><p>${p}</p><div class="acoes"><button class="botao cheio" type="button" value="s">${sim}</button><button class="botao" type="button" value="n">${nao}</button></div>`;d.onclick=e=>{const b=e.target.closest('button');if(!b)return;d.close();if(b.value==='s')f()};d.showModal()}

/* ---------- Casca e rotas ---------- */
let dentro=false,atual='';
try{dentro=sessionStorage.getItem('painel')==='1'}catch{}
if(new URLSearchParams(location.search).has('admin')){dentro=true;history.replaceState(null,'',location.pathname+location.hash)}
function visaoDoSite(a,b){if(a==='biblia'&&b==='tobias')return ficha?.item?.estado==='publicado'&&ficha.cat==='capitulos'?caminhoSite('capitulos',ficha.item):'biblia/tobias';
  if(ficha?.item?.estado==='publicado')return caminhoSite(ficha.cat,ficha.item);return {tercos:'oracoes',fotos:'santos',inicio:''}[a]??a}
const LADO=[['','Visão geral','painel'],...Object.keys(CAT).filter(c=>c!=='capitulos').map(c=>[c,CAT[c].nome,CAT[c].icone]),['inicio','Início','casa'],['fotos','Fotos','foto']];
const item=([h,n,i],p)=>`<li><a href="#/${h}"${h===p?' aria-current="page"':''}>${ic(i)}${n}</a></li>`;
const marca='<span class="marca"><svg viewBox="0 0 160 180" aria-hidden="true"><use href="#i-logo"/></svg></span>';
function casca(p,h,faixa){return `<div class="barra-cel"><span>${marca}Painel</span><button class="redondo" type="button" data-menu aria-label="Abrir menu" aria-expanded="false" aria-controls="lado"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M4 8h16M4 16h16"/></svg></button></div>
  <div class="painel"><nav class="lado" id="lado" aria-label="Painel"><div class="topo-lado">${marca}<b>Painel</b></div><ul>${item(LADO[0],p)}</ul><h2>Conteúdo</h2><ul>${LADO.slice(1,-2).map(l=>item(l,p)).join('')}</ul><h2>Site</h2><ul>${LADO.slice(-2).map(l=>item(l,p)).join('')}<li><a href="${noSite('')}">${ic('voltar')}Ver o site</a></li></ul><button class="sair" type="button" data-sair>${ic('fechar')}Sair</button></nav>
  <main class="mesa${faixa?' com-faixa':''}" id="mesa">${h}</main></div>`}
function rotear(){
  const [a='',b,c]=decodeURIComponent(location.hash.replace(/^#\/?/,'')).split('/');let h,nome='Visão geral',fx=false;ficha=null;mudou=false;
  if(!dentro){$('#tudo').innerHTML=telaEntrada();document.title='Entrar no painel · @estradaparao.ceu';seletorTeste(true,'prototipo.html','painel.html?admin');atual=location.hash;return}
  const f=(k,id)=>{if(id!=='novo'&&!D[k].some(i=>i.id===id))return false;fx=true;h=telaFicha(k,id);nome=id==='novo'?CAT[k].novo:nomeDe(k,ficha.item);return true};
  if(a==='biblia'&&b==='tobias'){if(c==='livro')f('biblia','tobias');else if(!c||!f('capitulos',c)){h=telaLista('capitulos');nome='Tobias'}}
  else if(CAT[a]&&a!=='capitulos'){if(!b||!f(a,b)){h=telaLista(a);nome=CAT[a].nome}}
  else if(a==='inicio'){h=telaInicio();nome='Início'} else if(a==='fotos'){h=telaFotos();nome='Fotos'} else h=telaGeral();
  $('#tudo').innerHTML=casca(CAT[a]||['inicio','fotos'].includes(a)?a:'',h,fx);document.title=nome+' · Painel';
  if(atual&&atual!==location.hash)$('#mesa h1')?.focus({preventScroll:true});atual=location.hash;scrollTo(0,0);travar();seletorTeste(true,'prototipo.html#/'+visaoDoSite(a,b),'#/')}
addEventListener('hashchange',()=>{if(mudou&&location.hash!==atual){const vai=location.hash;history.replaceState(null,'',atual);perguntar('Sair sem salvar?','O que você mudou nesta página será perdido.','Sair sem salvar','Continuar editando',()=>{mudou=false;location.hash=vai})}else rotear()});
addEventListener('beforeunload',e=>{if(mudou)e.preventDefault()});

/* ---------- Ordenar ---------- */
const travar=()=>$$('.folha-lista').forEach(u=>{const v=$$('.lin',u);v.forEach((l,i)=>{const s=$('[data-sobe]',l),d=$('[data-desce]',l);if(s)s.disabled=!i;if(d)d.disabled=i===v.length-1})});
function gravaOrdem(ul){const g=ul.closest('[data-grupo]')?.dataset.grupo,ids=$$('.lin',ul).map(l=>l.dataset.id),k=location.hash.split('/')[1],arr=g==='inicio'?INICIO.cartoes:D[k];
  const vs=ids.map(i=>arr.find(x=>x.id===i&&(g==='inicio'||x.grupo===g))),pos=vs.map(x=>arr.indexOf(x)).sort((a,b)=>a-b);pos.forEach((p,i)=>arr[p]=vs[i]);travar();recado('Ordem salva.')}
let pego=null;
const podeArrastar=e=>e.target.closest?.('.ordenando .lin');
document.addEventListener('pointerdown',e=>{const l=podeArrastar(e);if(l&&!e.target.closest('button'))l.draggable=true});
document.addEventListener('dragstart',e=>{const l=podeArrastar(e);if(!l)return;pego=l;l.classList.add('indo');e.dataTransfer.effectAllowed='move';e.dataTransfer.setData('text/plain','')});
document.addEventListener('dragover',e=>{const l=podeArrastar(e);if(!pego||!l||l.parentNode!==pego.parentNode)return;e.preventDefault();if(l===pego)return;const m=l.getBoundingClientRect();l[e.clientY<m.top+m.height/2?'before':'after'](pego)});
document.addEventListener('drop',e=>pego&&e.preventDefault());
document.addEventListener('dragend',()=>{if(!pego)return;pego.classList.remove('indo');pego.draggable=false;gravaOrdem(pego.parentNode);pego=null});

/* ---------- Eventos ---------- */
function filtrar(){
  const q=slug($('[data-buscar]').value).replace(/^item$/,''),v=$('.filtro[aria-pressed=true]').dataset.filtro;let n=0;
  $$('.lin').forEach(l=>{const e=l.dataset.estado,ok=(!v||(v==='publicado'?e===v:e!=='publicado'))&&slug(l.dataset.busca).includes(q);l.hidden=!ok;n+=ok});
  $$('.conjunto').forEach(g=>g.hidden=!$('.lin:not([hidden])',g));$('.nada').hidden=n>0}
document.addEventListener('input',e=>{if(e.target.matches('[data-buscar]'))filtrar();if(e.target.closest('#ficha'))mudou=true});
document.addEventListener('change',e=>{
  if(e.target.id==='destaque'){INICIO.destaque=e.target.value;recado('Destaque salvo.')}
  if(e.target.id==='c-arquivo'&&e.target.files[0]){const a=e.target.files[0];if(!a.type.startsWith('image/'))return recado('Escolha um arquivo de imagem.');
    const r=new FileReader();r.onload=()=>{lerFicha();ficha.o.novaFoto=r.result;ficha.o.credito='';redesenha('#c-credito');mudou=true;recado('Agora informe o crédito da foto.')};r.readAsDataURL(a)}});
document.addEventListener('submit',e=>{if(e.target.id!=='ficha')return;e.preventDefault();const era=ficha.o.estado==='publicado';if(validar(true))guardar('publicado',era?'Salvo no site.':'Publicado.')});
document.addEventListener('click',e=>{
  const b=e.target.closest('button');if(!b)return;const d=b.dataset;
  if('entrar' in d){dentro=true;try{sessionStorage.setItem('painel','1')}catch{}rotear();$('#mesa h1').focus()}
  else if('sair' in d){const f=()=>{mudou=false;dentro=false;try{sessionStorage.removeItem('painel')}catch{}history.replaceState(null,'','#/');rotear()};mudou?perguntar('Sair sem salvar?','O que você mudou nesta página será perdido.','Sair sem salvar','Continuar editando',f):f()}
  else if('menu' in d){const v=$('#lado').classList.toggle('visivel');b.setAttribute('aria-expanded',v);b.setAttribute('aria-label',v?'Fechar menu':'Abrir menu')}
  else if('filtro' in d){$$('.filtro').forEach(x=>x.setAttribute('aria-pressed',x===b));filtrar()}
  else if('ordenar' in d){const v=$('#mesa').classList.toggle('ordenando');b.setAttribute('aria-pressed',v);b.textContent=v?'Concluir':'Mudar a ordem';$('[data-buscar]').value='';$$('.filtro').forEach((x,i)=>x.setAttribute('aria-pressed',!i));filtrar();$('.ferramentas').hidden=v;$('.ferramentas').style.display=v?'none':''}
  else if('fecha' in d)$('#previa').close();
  else if('mais' in d){lerFicha();(ficha.o.partes??=[{}]).push({});redesenha(`[data-parte="${ficha.o.partes.length-1}"] input`);mudou=true}
  else if('tira' in d){lerFicha();const i=+b.closest('.parte').dataset.parte;const f=()=>{ficha.o.partes.splice(i,1);redesenha('[data-mais]');mudou=true};Object.values(ficha.o.partes[i]).some(Boolean)?perguntar('Remover esta parte?','O texto dela sai do formulário. O site só muda quando você salvar.','Remover','Manter',f):f()}
  else if('sobe' in d||'desce' in d){const s='sobe' in d,p=b.closest('.parte');
    if(p){lerFicha();const i=+p.dataset.parte,j=i+(s?-1:1),l=ficha.o.partes;if(!l[j])return;[l[i],l[j]]=[l[j],l[i]];redesenha(`[data-parte="${j}"] [data-${s?'sobe':'desce'}]`);mudou=true}
    else{const l=b.closest('.lin'),o=s?l.previousElementSibling:l.nextElementSibling;if(!o)return;s?o.before(l):o.after(l);gravaOrdem(l.parentNode);(b.disabled?$(s?'[data-desce]':'[data-sobe]',l):b).focus()}}
  else if(d.acao==='ver')previa();
  else if(d.acao==='rascunho'){if(validar(false)){const q=ficha.o.quer;guardar(q,q==='revisao'?'Salvo. Está em revisão.':'Rascunho salvo.')}}
  else if(d.acao==='tirar')perguntar('Despublicar?','A página sai do site e o texto continua guardado aqui como rascunho.','Despublicar','Manter no site',()=>{lerFicha();guardar('rascunho','Despublicado. O texto continua aqui.')});
});
rotear();
