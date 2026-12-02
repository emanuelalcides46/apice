var EL=[['La',57,'Lantânio','baterias de níquel-hidreto metálico'],['Nd',60,'Neodímio','ímãs de HDs e motores'],['Pr',59,'Praseodímio','ímãs de neodímio-ferro-boro'],['Dy',66,'Disprósio','ímãs que resistem ao calor'],['Tb',65,'Térbio','materiais fluorescentes e iluminação']];
(function(){
  var sv=document.getElementById('spark'),a=[];for(var i=0;i<60;i++)a.push(20+Math.random()*16);
  function d(){sv.setAttribute('points',a.map(function(v,i){return i*3+','+v.toFixed(1)}).join(' '))}
  d();setInterval(function(){a.shift();a.push(8+Math.random()*28);d()},350);
})();

(function(){
  var R=["......XXXX.....XX....XXXXXXXXX......","...XXXXXXXXX..XXXX..XXXXXXXXXXXXX...","..XXXXXXXXXXX..XXXX.XXXXXXXXXXXXXXX.","...XXXXXXXXX...XXXXXXXXXXXXXXXXXXX..","....XXXXXXX.....XXXXXXXXXXXXXXXX....",".....XXXXX......XXXXXXXXXXXX.XX.....","......XXX.......XXXXXXXXX..XX..X....",".......XXX.......XXXXXX...XXXX.XX...","........XXXX.....XXXXX....XXX..XX...","........XXXXX.....XXX......X...XXX..",".........XXXX......XX..........XXX..","..........XXX............XX..XXXX..."],c=document.getElementById('map').getContext('2d');
  c.fillStyle='#12b43c';R.forEach(function(r,y){for(var x=0;x<36;x++)if(r.charAt(x)==='X'){c.beginPath();c.arc(x*8.3+4,y*6.6+4,2,0,6.3);c.fill()}});
})();
/* Silhueta da cidade */
(function(){
  var c=document.getElementById('city'),x=c.getContext('2d');
  function draw(){
    c.width=innerWidth;c.height=innerHeight;
    var base=56+Math.max(innerHeight*.62,430),w=innerWidth>860?200:0,seed=7;
    function rnd(){seed=(seed*16807)%2147483647;return seed/2147483647}
    while(w<innerWidth){
      var bw=18+rnd()*46,bh=40+rnd()*innerHeight*.2*(.4+rnd()),g=x.createLinearGradient(0,base-bh,0,base);
      g.addColorStop(0,'rgba(2,30,11,.9)');g.addColorStop(1,'rgba(1,10,4,.95)');
      x.fillStyle=g;x.fillRect(w,base-bh,bw,bh);x.fillStyle='rgba(0,255,65,.35)';
      for(var wy=base-bh+6;wy<base-4;wy+=9)for(var wx=w+4;wx<w+bw-4;wx+=7)if(rnd()>.8)x.fillRect(wx,wy,2,3);
      w+=bw+rnd()*4;
    }
  }
  draw();addEventListener('resize',draw);
  addEventListener('scroll',function(){c.style.opacity=Math.max(0,1-scrollY/(innerHeight*.5))});
})();

/* Planta ÁPICE */
(function(){
  var $=function(i){return document.getElementById(i)};
  function f(n,d){return n.toFixed(d).replace('.',',')}
  var S=[
   ['Coleta','🚛',90,'Recebimento e triagem dos equipamentos descartados, com identificação do tipo de produto e registro de origem e massa.','Mistura de materiais e falta de coleta seletiva reduzem o que chega à planta.','Origem, tipo de produto, massa, data'],
   ['Desmontagem','🔧',85,'Separação manual ou semiautomática dos componentes que contêm ímãs, baterias e placas.','Ímãs pequenos e colados são difíceis de extrair; baterias exigem cuidado com risco de incêndio.','Componente, peso, presença de ímã'],
   ['Pré-tratamento','⚙️',95,'Moagem, separação magnética e, no caso dos ímãs, desmagnetização por aquecimento.','O pó fino de alguns ímãs oxida com facilidade e exige manuseio adequado.','Granulometria e perdas de pó'],
   ['Extração','⚗️',85,'Lixiviação: o material é dissolvido em solução para levar os metais ao líquido (hidrometalurgia). Alternativas: pirometalurgia e biolixiviação.','Reagentes corrosivos e efluentes exigem tratamento e licenciamento.','Reagente, temperatura, tempo e rendimento'],
   ['Separação','🧪',90,'Os elementos têm química muito parecida; usa-se extração por solventes ou precipitação para separá-los e purificá-los.','Muitas etapas repetidas, consumo de solventes e custo elevado.','Pureza por elemento e consumo de reagentes'],
   ['Reinserção','♻️',98,'Produção de óxidos ou metais que voltam à cadeia produtiva, como novos ímãs, fósforos e baterias.','Exige certificação de pureza e rastreabilidade para ser aceito pela indústria.','Lote, pureza e destino']
  ],W=[2,1,.5,.8],y=S.map(function(a){return a[2]}),sel=0,go=0,fl=$('flow'),nds;
  S.forEach(function(a,i){var d=document.createElement('button');d.className='nd';d.innerHTML='<span class="c">'+a[1]+'</span><b>'+a[0]+'</b><small id="nm'+i+'"></small>';d.onclick=function(){sel=i;det();show()};fl.appendChild(d);if(i<S.length-1){var ar=document.createElement('span');ar.className='ar';ar.textContent='›';fl.appendChild(ar)}});
  var pk=document.createElement('i');pk.className='pk';fl.appendChild(pk);nds=fl.querySelectorAll('.nd');
  function rem(){var r=+$('pmass').value*+$('pw').value/100,a=[r];S.forEach(function(s,i){a.push(a[i]*y[i]/100)});return a}
  function det(){var a=S[sel];$('det').innerHTML='<h4>'+(sel+1)+'. '+a[0]+'</h4><p>'+a[3]+'</p><p><em>Risco:</em> '+a[4]+'</p><p><em>Dados registrados:</em> '+a[5]+'</p><label>Rendimento desta etapa (hipotético) <output id="yo">'+y[sel]+'%</output></label><input type="range" min="40" max="100" value="'+y[sel]+'" id="ys">';$('ys').oninput=function(){y[sel]=+this.value;$('yo').textContent=this.value+'%';show()}}
  function show(upto){
    var r=rem(),n=S.length,w=0,i;
    $('pm').textContent=$('pmass').value+' kg';$('pwo').textContent=f(+$('pw').value,1)+'%';
    for(i=0;i<n;i++){
      $('nm'+i).textContent=(upto===undefined||i<=upto)?f(r[i+1],2)+' kg':'—';
      nds[i].classList.toggle('on',i===sel);
      if(r[i]-r[i+1]>r[w]-r[w+1])w=i;
    }
    for(i=0;i<n;i++)nds[i].classList.toggle('bad',upto===undefined&&i===w);
    $('sum').textContent=upto===undefined?'Recuperado: '+f(r[n],2)+' kg de '+f(r[0],2)+' kg de terras raras ('+f(r[0]?r[n]/r[0]*100:0,1)+'%). Maior perda: '+S[w][0]+' ('+f(r[w]-r[w+1],2)+' kg).':'Processando: '+S[upto][0]+'…';
  }
  function salvarSimulacao(){
  fetch('salvar_simulacao.php',{credentials:'same-origin'}).then(function(r){return r.json()}).then(function(s){
    if(!s.logado){$('sum').textContent+=' · Entre na sua conta para registrar esta simulação no banco.';return}
    var d=new URLSearchParams();
    d.append('csrf_token',s.token);d.append('residuo',$('pr').value);d.append('massa',$('pmass').value);d.append('teor',$('pw').value);d.append('rendimentos',y.join(','));
    return fetch('salvar_simulacao.php',{method:'POST',credentials:'same-origin',body:d}).then(function(r){return r.json()}).then(function(j){
      $('sum').textContent+=j.ok?' · Simulação nº '+j.id+' registrada no banco (dados simulados).':' · Não foi possível registrar no banco agora.';
    });
  }).catch(function(){});
}$('pr').onchange=function(){$('pw').value=W[this.value];show()};
  $('pmass').oninput=$('pw').oninput=function(){show()};
  $('run').onclick=function(){
    if(go)return;go=1;var i=-1;pk.style.opacity=1;
    (function step(){i++;if(i>=S.length){pk.style.opacity=0;go=0;sel=S.length-1;det();show();salvarSimulacao();return}
      sel=i;det();pk.style.left=(nds[i].offsetLeft+nds[i].offsetWidth/2-5)+'px';show(i);setTimeout(step,900)})();
  };
  det();show();
})();

/* Biblioteca de elementos */
(function(){
  var $=function(i){return document.getElementById(i)};
  var E=[['Sc',21,'Escândio','ligas leves de alumínio e células a combustível de óxido sólido','x'],['Y',39,'Ítrio','fósforos de lâmpadas e LEDs, lasers YAG e cerâmicas','fo'],['La',57,'Lantânio','baterias de níquel-hidreto metálico, lentes óticas e catalisadores','bo'],['Ce',58,'Cério','catalisadores, polimento de vidro e baterias NiMH','bx'],['Pr',59,'Praseodímio','ímãs de neodímio-ferro-boro e ligas','m'],['Nd',60,'Neodímio','ímãs de neodímio-ferro-boro (HDs, motores, turbinas eólicas) e lasers','mo'],['Pm',61,'Promécio','radioativo e sem isótopos estáveis, com uso muito restrito','x'],['Sm',62,'Samário','ímãs de samário-cobalto, resistentes ao calor','m'],['Eu',63,'Európio','fósforo vermelho de lâmpadas e telas','f'],['Gd',64,'Gadolínio','contraste para ressonância magnética e ímãs','mx'],['Tb',65,'Térbio','fósforo verde de lâmpadas e ímãs','fm'],['Dy',66,'Disprósio','ímãs que precisam resistir a altas temperaturas','m'],['Ho',67,'Hólmio','lasers e ímãs','om'],['Er',68,'Érbio','amplificadores de fibra ótica','o'],['Tm',69,'Túlio','lasers e fontes portáteis de raios X','o'],['Yb',70,'Itérbio','lasers e relógios atômicos','o'],['Lu',71,'Lutécio','detectores de tomografia PET e catalisadores','x']];
  if(window.ELEMENTOS_BD&&window.ELEMENTOS_BD.length>=6){var tg={},ap={};E.forEach(function(e){tg[e[0]]=e[4];ap[e[0]]=e[3]});E=window.ELEMENTOS_BD.map(function(d){var t=String(d[3]||'').replace(/\.\s*$/,'')||ap[d[0]]||'sem aplicação cadastrada';return [d[0],d[1],d[2],t,tg[d[0]]||'x']})}var T=[['all','Todos'],['m','Ímãs'],['b','Baterias'],['f','Fósforos e iluminação'],['o','Ótica e laser']];
  function sel(i){var e=E[i];$('ed').innerHTML='<b>'+e[0]+' · '+e[2]+'</b> (nº '+e[1]+'): '+e[3]+'.';[].forEach.call($('pt').children,function(b,j){b.classList.toggle('on',j===i)})}
  E.forEach(function(e,i){var b=document.createElement('button');b.innerHTML='<small>'+e[1]+'</small><b>'+e[0]+'</b>';b.onclick=function(){sel(i)};$('pt').appendChild(b)});
  T.forEach(function(t){var b=document.createElement('button');b.textContent=t[1];if(t[0]==='all')b.className='on';
    b.onclick=function(){[].forEach.call($('ch').children,function(c){c.classList.toggle('on',c===b)});[].forEach.call($('pt').children,function(c,j){c.classList.toggle('off',t[0]!=='all'&&E[j][4].indexOf(t[0])<0)})};$('ch').appendChild(b)});
  sel(5);
})();

/* Dúvidas rápidas (drop-down) */
(function(){
  var $=function(i){return document.getElementById(i)};
  var Q=[['O que são terras raras?','Terras raras são 17 elementos: os 15 lantanídeos, mais escândio e ítrio. Suas propriedades magnéticas, óticas e químicas são usadas em ímãs, telas, lâmpadas, baterias e lasers.'],
   ['Por que reciclar?','Reciclar reduz a dependência de novas extrações e recupera materiais de equipamentos descartados. Mas não é automaticamente vantajoso: depende da composição, da concentração, do custo e do impacto ambiental do processo.'],
   ['O que é a ÁPICE?','A ÁPICE é uma plataforma educativa que explica a recuperação de terras raras e simula cada etapa: coleta, desmontagem, pré-tratamento, extração, separação e reinserção.'],
   ['Como reciclar ímãs de HD?','Ímãs de neodímio-ferro-boro aparecem em HDs e motores. Para reciclá-los é preciso desmontar o equipamento, desmagnetizar e processar o material; dá para recuperar neodímio, praseodímio e disprósio.'],
   ['E as baterias NiMH?','As baterias de níquel-hidreto metálico (NiMH) usam ligas com terras raras, como o lantânio, no eletrodo negativo. A recuperação costuma passar por processos hidrometalúrgicos.'],
   ['E as lâmpadas fluorescentes?','Os pós fluorescentes de lâmpadas contêm terras raras como európio, térbio e ítrio. É uma fonte estudada, mas a concentração varia por modelo.'],
   ['O que é hidrometalurgia?','Na hidrometalurgia o material é dissolvido em solução (lixiviação) e os elementos são separados por solventes ou precipitação. A pirometalurgia usa altas temperaturas e a biolixiviação usa microrganismos.'],
   ['Quais são os desafios?','Pouca quantidade por produto, componentes colados, química parecida entre os elementos, custo, consumo de reagentes e falta de coleta seletiva. A simulação do site é didática e não substitui um estudo real.'],
   ['Como usar o simulador?','Escolha o resíduo, ajuste massa, teor e o rendimento de cada etapa e clique em Iniciar reciclagem. O site mostra quanto sobra em cada etapa e onde está a maior perda. Os valores são hipotéticos.']];
  var sl=$('qs'),o=document.createElement('option');o.textContent='Selecione uma pergunta…';o.value='-1';sl.appendChild(o);
  Q.forEach(function(q,i){var op=document.createElement('option');op.value=i;op.textContent=q[0];sl.appendChild(op)});
  sl.onchange=function(){$('ans').textContent=this.value==='-1'?'Selecione uma pergunta na lista para ver a resposta.':Q[+this.value][1]};
})();

/* Brasil: roteiro e eixos */
(function(){
  var $=function(i){return document.getElementById(i)};
  var P=[['0–6 meses','Diagnóstico nacional','Levantar a dependência de importações; mapear refinarias, recicladores, universidades e reservas; identificar minerais prioritários; escolher regiões-piloto.','Diagnóstico e lista fundamentada de prioridades.','A biblioteca de elementos e a base de dados organizam o conhecimento inicial.'],
   ['6–24 meses','Projetos-piloto','Implantar centros regionais de coleta e triagem; testar a recuperação de cobre, alumínio, metais de baterias e materiais magnéticos; firmar parcerias entre universidades e indústrias.','Processos testados, custos medidos e primeiros contratos.','A planta ÁPICE simula coleta, desmontagem e pré-tratamento para comparar cenários.'],
   ['2–5 anos','Industrialização','Expandir as unidades de refino e reciclagem que demonstrem viabilidade; desenvolver fornecedores; capacitar trabalhadores; implementar rastreabilidade da origem à transformação.','Maior capacidade produtiva nacional e menor vulnerabilidade.','Futuro: banco de dados e API de rastreabilidade por lote.'],
   ['5–10 anos','Consolidação','Expandir cadeias comprovadamente competitivas; reduzir dependências críticas; avaliar resultados e publicar metas para o horizonte de 2050.','Maior resiliência, sem exigir autossuficiência absoluta.','Painel de indicadores para acompanhar as metas.']];
  var X=[['1 · Conhecer','Inventário público de recursos, produção, importações e capacidade de processamento, com um mapa nacional de dependências.'],
   ['2 · Refinar','Instalações para beneficiar e purificar minerais e fabricar materiais intermediários, ligas e componentes no Brasil.'],
   ['3 · Terras raras','Processos de separação, refino e fabricação de ímãs permanentes e materiais para motores elétricos e energia renovável.'],
   ['4 · Mineração urbana','Rede de coleta e recuperação de celulares, computadores, baterias e veículos em fim de vida. É o foco da ÁPICE.'],
   ['5 · Rejeitos','Avaliar rejeitos de mineração e resíduos industriais; recuperar somente quando tecnicamente viável e seguro.'],
   ['6 · Pesquisa','Pesquisa aplicada, laboratórios, formação técnica e projetos demonstrativos, com transferência de conhecimento.'],
   ['7 · Retorno social','Licenciamento, fiscalização, transparência, participação comunitária e acompanhamento das contrapartidas.']];
  function tabs(box,out,D,fn,hl){D.forEach(function(d,i){var b=document.createElement('button');b.textContent=d[0];if(i===hl)b.className='hl';
    b.onclick=function(){[].forEach.call(box.children,function(c){c.classList.toggle('on',c===b)});out.innerHTML=fn(d)};box.appendChild(b);if(i===0)b.onclick()})}
  tabs($('ph'),$('phd'),P,function(d){return '<h4>'+d[1]+' ('+d[0]+')</h4><p>'+d[2]+'</p><p><em>Resultado:</em> '+d[3]+'</p><p><em>Papel da ÁPICE:</em> '+d[4]+'</p>'});
  tabs($('ax'),$('axd'),X,function(d){return '<h4>'+d[0]+'</h4><p>'+d[1]+'</p>'},3);
})();

/* Pitch: cadeia e modo demonstração */
(function(){
  var $=function(i){return document.getElementById(i)};
  var V=[['Mineração','operando','O Brasil tem reservas estimadas em 21 milhões de toneladas e uma produtora em escala comercial, a Serra Verde (GO), controlada desde 3/9/2026 pela americana USA Rare Earth. A meta é cerca de 4 mil t/ano de óxidos até o fim de 2026.'],
   ['Separação e refino','incipiente','É o gargalo da cadeia: a China concentra cerca de 90% do refino. Segundo reportagem de 2025, o Brasil ainda não tinha operação comercial de separação das terras raras.'],
   ['Metais, ligas e ímãs','piloto','O CIT SENAI ITR (Lagoa Santa, MG) tem planta-piloto com capacidade de 100 t/ano de ímãs NdFeB e domina o ciclo de produção em escala piloto.'],
   ['Uso e descarte','oportunidade','O país gera 2,4 milhões de t/ano de lixo eletrônico e recicla pouco, cerca de 3% segundo estimativas do setor.'],
   ['Mineração urbana','foco ÁPICE','Recuperar terras raras de ímãs de HDs, motores e outros resíduos cobre volumes pequenos frente à demanda, mas gera tecnologia, dados, rastreabilidade e formação de pessoas. A ÁPICE ensina e simula esse processo.']];
  V.forEach(function(v,i){var b=document.createElement('button');b.textContent=v[0];if(i===4)b.className='hl';
    b.onclick=function(){[].forEach.call($('vc').children,function(c){c.classList.toggle('on',c===b)});$('vcd').innerHTML='<h4>'+v[0]+' · '+v[1]+'</h4><p>'+v[2]+'</p>'};$('vc').appendChild(b);if(i===4)b.onclick()});
  var ids=['hero','dados','processo','elementos','assistente','brasil','pitch'],
  cp=['ÁPICE: plataforma que ensina e simula a reciclagem de terras raras.','Indicadores do projeto e cenário 3D: clique nos resíduos para reciclá-los.','Planta de reciclagem: seis etapas, rendimento ajustável e perda por etapa.','Biblioteca dos 17 elementos de terras raras e onde cada um aparece.','Dúvidas rápidas: escolha uma pergunta na lista e veja a resposta.','Contexto brasileiro: lei, plano nacional e roteiro em quatro fases.','Onde o Brasil está na cadeia das terras raras e onde a ÁPICE atua.'],
  t=null,i=0,b=$('demo'),c=$('cap');
  function stop(){clearInterval(t);t=null;c.style.display='none';b.textContent='▶ Modo demonstração'}
  function step(){if(i>=ids.length){stop();return}$(ids[i]).scrollIntoView({behavior:'smooth',block:'start'});c.textContent=cp[i];c.style.display='block';i++}
  b.onclick=function(){if(t){stop();return}i=0;b.textContent='■ Parar';step();t=setInterval(step,8000)};
  addEventListener('keydown',function(e){if(e.key==='Escape'&&t)stop()});
})();

/* Integração das disciplinas */
(function(){
  var $=function(i){return document.getElementById(i)};
  var T=[
   ['Pesquisa',`<p><span class="sts">documentada</span><span class="sts pl">falta revisão bibliográfica</span></p>
    <p><em>Problema:</em> a recuperação de terras raras de resíduos eletroeletrônicos depende de composição, concentração, tecnologia, custos e impactos, e os resultados científicos são difíceis de interpretar.</p>
    <p><em>Pergunta:</em> como uma plataforma interativa, baseada em dados científicos, pode facilitar a compreensão e a simulação dessa recuperação?</p>
    <p><em>Método:</em> revisão bibliográfica estruturada, base de dados com referências, simulador de balanço de massa, validação e avaliação com usuários.</p>
    <p><em>Na integração:</em> define quais dados coletar e como validar os resultados dos demais módulos.</p>`],
   ['Banco de dados e NoSQL',`<p><span class="sts">SQL: script pronto</span><span class="sts pl">NoSQL: modelo em JSON</span></p>
    <p><em>Relacional (MySQL):</em> quatro tabelas ligadas por chaves estrangeiras, para manter o estoque consistente.</p>
    <pre class="cd">fornecedores 1──N lotes N──1 materiais
lotes 1──N movimentacoes</pre>
    <details><summary>Ver script SQL</summary><pre class="cd">CREATE TABLE materiais (
  id_material INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL,
  categoria VARCHAR(30) NOT NULL,
  descricao VARCHAR(255),
  unidade_medida VARCHAR(10) DEFAULT 'kg');

CREATE TABLE fornecedores (
  id_fornecedor INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  pais_origem VARCHAR(60));

CREATE TABLE lotes (
  id_lote INT AUTO_INCREMENT PRIMARY KEY,
  codigo_lote VARCHAR(30) NOT NULL UNIQUE,
  id_material INT NOT NULL,
  id_fornecedor INT NOT NULL,
  data_recebimento DATE NOT NULL,
  quantidade_inicial DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_material) REFERENCES materiais(id_material),
  FOREIGN KEY (id_fornecedor) REFERENCES fornecedores(id_fornecedor));

CREATE TABLE movimentacoes (
  id_movimentacao INT AUTO_INCREMENT PRIMARY KEY,
  id_lote INT NOT NULL,
  tipo VARCHAR(10) NOT NULL,
  quantidade DECIMAL(12,2) NOT NULL,
  data_movimentacao DATETIME DEFAULT CURRENT_TIMESTAMP,
  observacao VARCHAR(255),
  FOREIGN KEY (id_lote) REFERENCES lotes(id_lote));</pre></details>
    <p><em>NoSQL (modelo):</em> um documento por lote, com as etapas da simulação dentro dele. Serve para dados de estrutura variável e leitura rápida pelo site.</p>
    <pre class="cd">{ "codigo_lote": "L-001", "material": "Neodímio",
  "quantidade_inicial_kg": 100.0,
  "etapas": [ {"etapa": "Coleta", "massa_kg": 90.0},
              {"etapa": "Desmontagem", "massa_kg": 76.5} ] }</pre>`],
   ['Programação em C',`<p><span class="sts">código do grupo</span><span class="sts pl">integra com o banco via CSV</span></p>
    <p>Programa de console para controle de estoque e rastreabilidade de lotes de minerais. O menu tem cadastrar material, listar estoque, rastrear lote pelo número e sair. O catálogo reúne três terras raras (neodímio, lantânio e cério) e três outros materiais (lítio, cobre e nióbio).</p>
    <pre class="cd">struct Material {
    int codigo;
    char nome[50];
    char descricao[200];
    char origem[100];
    char lote[30];
    int quantidade;
};

for (i = 0; i &lt; total; i++) {
    if (strcmp(estoque[i].lote, loteBusca) == 0) {
        /* mostra material, origem e quantidade */
        encontrado = 1;
    }
}</pre>
    <p><em>Conceitos usados:</em> struct, vetor, funções, strings (fgets, strcmp, strcpy), switch e laço do-while.</p>
    <p><em>Versão melhorada (no ZIP do projeto):</em> salva e carrega os lotes em arquivo CSV, usa número decimal na quantidade, impede lote repetido e valida a leitura.</p>`],
   ['Redes',`<p><span class="sts pl">arquitetura proposta</span></p>
    <div class="fl2"><span>Terminais da planta</span><i>›</i><span>Switch</span><i>›</i><span>Servidor de aplicação e banco</span><i>›</i><span>Roteador e firewall</span><i>›</i><span>Internet · DNS</span><i>›</i><span>Site ÁPICE</span></div>
    <table class="nt"><tr><th>Conceito</th><th>Aplicação no projeto</th></tr>
    <tr><td>LAN</td><td>Conecta os computadores dentro da mineradora ou da recicladora.</td></tr>
    <tr><td>Cliente-servidor</td><td>Os computadores solicitam informações e o servidor responde.</td></tr>
    <tr><td>Endereço IP</td><td>Identifica os dispositivos na rede.</td></tr>
    <tr><td>TCP/IP</td><td>Permite a comunicação entre os dispositivos.</td></tr>
    <tr><td>Switch</td><td>Interliga computadores e servidores na rede local.</td></tr>
    <tr><td>Roteador</td><td>Permite a comunicação entre redes diferentes, como a LAN e a Internet.</td></tr>
    <tr><td>DNS</td><td>Permite acessar um servidor por um nome, em vez de digitar seu IP.</td></tr>
    <tr><td>Segurança de rede</td><td>Controla acessos e protege os dados transmitidos.</td></tr></table>`],
   ['Ágil',`<p><span class="sts pl">sprints e retrospectiva a documentar</span></p>
    <div class="kb"><div><b>A fazer</b><p>Dados reais de artigos</p><p>Testes com usuários</p><p>Sprints e retrospectiva</p></div>
    <div><b>Fazendo</b><p>Hospedagem da API e conexão do site com o banco</p></div>
    <div><b>Feito</b><p>Simulador do processo</p><p>Biblioteca de elementos</p><p>Dúvidas rápidas</p><p>Contexto Brasil e pitch</p><p>Programa em C</p><p>Esquema SQL</p><p>Conceitos de rede</p><p>Modelo NoSQL (JSON)</p><p>API de protótipo (Python)</p><p>C salva lotes em CSV</p><p>Módulo econômico</p></div></div>
    <p class="note">Papéis e sprints ainda precisam ser definidos pelo grupo.</p>`]];
  T.forEach(function(t,i){var b=document.createElement('button');b.textContent=t[0];
    b.onclick=function(){[].forEach.call($('it').children,function(c){c.classList.toggle('on',c===b)});$('itd').innerHTML=t[1]};$('it').appendChild(b);if(i===0)b.onclick()});
})();

document.getElementById('mnav').onchange=function(){document.getElementById(this.value).scrollIntoView({behavior:'smooth',block:'start'})};
/* Módulo econômico */
(function(){
  var $=function(i){return document.getElementById(i)};
  function n(v,d){return v.toLocaleString('pt-BR',{minimumFractionDigits:d,maximumFractionDigits:d})}
  function calc(){
    var m=+$('em').value,w=+$('ew').value,e=+$('ee').value,p=+$('ep').value,c=+$('ec').value;
    var kg=m*(w/100)*(e/100),rec=kg*p,cus=m*c,res=rec-cus,be=c/((e/100)*p)*100;
    $('eM').textContent=m+' kg';$('eW').textContent=n(w,1)+'%';$('eE').textContent=e+'%';$('eP').textContent='R$ '+n(p,0);$('eC').textContent='R$ '+n(c,0);
    $('rRec').textContent='R$ '+n(rec,2);$('rCus').textContent='R$ '+n(cus,2);$('rRes').textContent='R$ '+n(res,2);$('rBe').textContent=n(be,2)+'%';
    $('rRes').style.color=res>=0?'var(--g)':'#ffb000';
    $('eNote').textContent=res>=0?'Com esses valores, o processo cobre o custo. Reveja preço, custo e teor com dados reais.':'Com esses valores, o processo não cobre o custo. Só compensaria com teor, eficiência ou preço maiores, ou com custo menor.';
  }
  ['em','ew','ee','ep','ec'].forEach(function(i){$(i).oninput=calc});calc();
})();

/* Chuva Matrix */
(function(){
  var c=document.getElementById('rain'),x=c.getContext('2d'),cols,drops,fs=16;
  var chars='ｱｲｳｴｵｶｷｸｹｺ0123456789NdPrDyLaTbCe'.split('');
  function size(){c.width=innerWidth;c.height=innerHeight;cols=Math.ceil(c.width/fs);drops=[];for(var i=0;i<cols;i++)drops[i]=Math.random()*-50}
  size();addEventListener('resize',size);
  setInterval(function(){
    x.fillStyle='rgba(1,10,3,.12)';x.fillRect(0,0,c.width,c.height);
    x.fillStyle='#00ff41';x.font=fs+'px monospace';
    for(var i=0;i<cols;i++){
      x.fillText(chars[Math.floor(Math.random()*chars.length)],i*fs,drops[i]*fs);
      if(drops[i]*fs>c.height&&Math.random()>.975)drops[i]=0;
      drops[i]++;
    }
  },50);
})();

/* Cena 3D */
(function(){
  var cv=document.getElementById('gl'),G=0x00ff41,CY=0x35ffd8,i;
  var r=new THREE.WebGLRenderer({canvas:cv,alpha:true,antialias:true,stencil:true});
  r.setPixelRatio(Math.min(devicePixelRatio,2));
  var sc=new THREE.Scene(),cam=new THREE.PerspectiveCamera(45,1,.1,100);
  sc.add(new THREE.AmbientLight(0x2aff6a,.6));
  var pl=new THREE.PointLight(0x66ffaa,2.4,40);pl.position.set(3,3,6);sc.add(pl);
  var world=new THREE.Group(),sym=new THREE.Group();sc.add(world);world.add(sym);

  /* textura de placa de circuito */
  var tc=document.createElement('canvas');tc.width=tc.height=256;
  var c2=tc.getContext('2d');c2.fillStyle='#03150a';c2.fillRect(0,0,256,256);
  c2.strokeStyle='#14b844';c2.fillStyle='#35ff7a';c2.lineWidth=2;
  for(var n=0;n<200;n++){
    var x0=Math.floor(Math.random()*16)*16,y0=Math.floor(Math.random()*16)*16,la=16+Math.floor(Math.random()*4)*16,lb=16+Math.floor(Math.random()*3)*16;
    c2.beginPath();c2.moveTo(x0,y0);c2.lineTo(x0+la,y0);c2.lineTo(x0+la,y0+lb);c2.stroke();c2.fillRect(x0+la-3,y0+lb-3,6,6);
    if(n%9===0)c2.strokeRect(x0,y0,32,16);
  }
  var tex=new THREE.CanvasTexture(tc);tex.wrapS=tex.wrapT=THREE.RepeatWrapping;tex.repeat.set(.5,.5);
  var mat=new THREE.MeshStandardMaterial({map:tex,emissiveMap:tex,emissive:0xffffff,emissiveIntensity:.5,color:0x9dffb8,metalness:.5,roughness:.5});
  var edge=new THREE.LineBasicMaterial({color:G});
  var dc=document.createElement('canvas');dc.width=dc.height=64;var d2=dc.getContext('2d'),gr=d2.createRadialGradient(32,32,0,32,32,32);gr.addColorStop(0,'rgba(140,255,170,1)');gr.addColorStop(1,'rgba(0,255,65,0)');d2.fillStyle=gr;d2.fillRect(0,0,64,64);
  var dot=new THREE.CanvasTexture(dc),glowMat=new THREE.PointsMaterial({map:dot,size:.4,transparent:true,opacity:.5,blending:THREE.AdditiveBlending,depthWrite:false});

  /* três setas de reciclagem em triângulo */
  var T=2.9,V=[0,1,2].map(function(j){var a=(90+120*j)*Math.PI/180;return new THREE.Vector3(Math.cos(a)*T,Math.sin(a)*T,0)});
  function lp(a,b,t){return a.clone().lerp(b,t)}
  for(i=0;i<3;i++){
    var A=V[i],C=V[(i+1)%3],B=V[(i+2)%3],ca=lp(C,A,.24),cb=lp(C,B,.24),e=lp(C,B,.26);
    var path=new THREE.CurvePath();
    path.add(new THREE.LineCurve3(lp(A,C,.5),ca));
    path.add(new THREE.QuadraticBezierCurve3(ca,C,cb));
    path.add(new THREE.LineCurve3(cb,e));
    var P=path.getSpacedPoints(70),Lf=[],Rt=[];
    for(var k=0;k<P.length;k++){
      var d=P[Math.min(k+1,P.length-1)].clone().sub(P[Math.max(k-1,0)]).normalize();
      Lf.push(new THREE.Vector2(P[k].x-d.y*.36,P[k].y+d.x*.36));Rt.push(new THREE.Vector2(P[k].x+d.y*.36,P[k].y-d.x*.36));
    }
    var dr=B.clone().sub(C).normalize(),pe=P[P.length-1];
    var pts=Lf.concat([new THREE.Vector2(pe.x-dr.y*.62,pe.y+dr.x*.62),new THREE.Vector2(pe.x+dr.x*.9,pe.y+dr.y*.9),new THREE.Vector2(pe.x+dr.y*.62,pe.y-dr.x*.62)],Rt.reverse());
    var ge=new THREE.ExtrudeGeometry(new THREE.Shape(pts),{depth:.28,bevelEnabled:false});
    ge.translate(0,0,-.14);
    var am=new THREE.Mesh(ge,mat);am.add(new THREE.LineSegments(new THREE.EdgesGeometry(ge),edge));sym.add(am);
    am.add(new THREE.Points(new THREE.BufferGeometry().setFromPoints(Lf.concat(Rt).map(function(p){return new THREE.Vector3(p.x,p.y,.16)})),glowMat));
  }

  /* triângulos ciano */
  function tri(R,y0,col,op,fill){
    var pts=[0,1,2].map(function(j){var a=(90+120*j)*Math.PI/180;return new THREE.Vector3(Math.cos(a)*R,Math.sin(a)*R+y0,0)});
    sym.add(new THREE.LineLoop(new THREE.BufferGeometry().setFromPoints(pts),new THREE.LineBasicMaterial({color:col,transparent:true,opacity:op})));
    if(fill){var f=new THREE.Mesh(new THREE.ShapeGeometry(new THREE.Shape(pts.map(function(p){return new THREE.Vector2(p.x,p.y)}))),new THREE.MeshBasicMaterial({color:0x01180a,transparent:true,opacity:.85}));f.position.z=-.02;sym.add(f)}
  }
  tri(2.05,-.05,CY,1,true);tri(2.14,-.05,CY,.35);

  /* olho fino com pálpebras (a íris é cortada pelo contorno) */
  function makeEye(s,x,y){
    var g=new THREE.Group();g.position.set(x,y,.05);g.scale.setScalar(s);sym.add(g);
    var sh=new THREE.Shape();sh.moveTo(-1.15,0);sh.quadraticCurveTo(-.2,.78,1.15,0);sh.quadraticCurveTo(.1,-.56,-1.15,0);
    var fl=new THREE.Mesh(new THREE.ShapeGeometry(sh,24),new THREE.MeshBasicMaterial({color:0x021f0a,stencilWrite:true,stencilRef:1,stencilFunc:THREE.AlwaysStencilFunc,stencilZPass:THREE.ReplaceStencilOp}));
    fl.renderOrder=1;g.add(fl);
    var lg=new THREE.BufferGeometry().setFromPoints(sh.getPoints(48));
    [1,1.03,1.15,1.3,1.5,1.75,2].forEach(function(k){var ln=new THREE.Line(lg,new THREE.LineBasicMaterial({color:k<1.1?G:0x12b43c,transparent:true,opacity:k<1.1?1:.75/k}));ln.scale.set(1+(k-1)*.2,k*1.1,1);ln.position.z=.05;g.add(ln)});
    var cg=new THREE.BufferGeometry().setFromPoints(new THREE.QuadraticBezierCurve(new THREE.Vector2(-1,.07),new THREE.Vector2(-.2,1),new THREE.Vector2(1,.1)).getPoints(30));
    var cl=new THREE.Line(cg,new THREE.LineBasicMaterial({color:0x12b43c,transparent:true,opacity:.6}));cl.position.z=.05;g.add(cl);
    function sm(c){return new THREE.MeshBasicMaterial({color:c,stencilWrite:true,stencilRef:1,stencilFunc:THREE.EqualStencilFunc})}
    var iris=new THREE.Mesh(new THREE.CircleGeometry(.34,40),sm(G));iris.renderOrder=2;iris.position.z=.02;iris.scale.setScalar(1.2);g.add(iris);
    [[new THREE.RingGeometry(.29,.34,40),0x00701c,0,0],[new THREE.RingGeometry(.15,.24,40),0x00b82f,0,0],[new THREE.CircleGeometry(.12,28),0,0,0],[new THREE.CircleGeometry(.045,16),0xdfffe8,.09,.1]].forEach(function(q,n){var m=new THREE.Mesh(q[0],sm(q[1]));m.renderOrder=2;m.position.set(q[2],q[3],.005*(n+1));iris.add(m)});
    var fp=[];for(var q=0;q<120;q++){var an=Math.random()*6.283,r1=.14+Math.random()*.05,r2=.22+Math.random()*.11;fp.push(Math.cos(an)*r1,Math.sin(an)*r1,0,Math.cos(an)*r2,Math.sin(an)*r2,0)}
    var fgm=new THREE.BufferGeometry();fgm.setAttribute('position',new THREE.Float32BufferAttribute(fp,3));
    var fb=new THREE.LineSegments(fgm,new THREE.LineBasicMaterial({color:0x9dffb8,transparent:true,opacity:.6,stencilWrite:true,stencilRef:1,stencilFunc:THREE.EqualStencilFunc}));fb.renderOrder=2;fb.position.z=.03;iris.add(fb);
    var vp=[];[-1,1].forEach(function(sd){for(var q=0;q<7;q++){var px=sd*1.12,py=(Math.random()-.5)*.12;for(var s2=0;s2<5;s2++){var nx=px-sd*(.08+Math.random()*.12),ny=py+(Math.random()-.5)*.14;vp.push(px,py,0,nx,ny,0);px=nx;py=ny}}});
    var vg=new THREE.BufferGeometry();vg.setAttribute('position',new THREE.Float32BufferAttribute(vp,3));
    var vn=new THREE.LineSegments(vg,new THREE.LineBasicMaterial({color:0x0c8a2e,transparent:true,opacity:.8,stencilWrite:true,stencilRef:1,stencilFunc:THREE.EqualStencilFunc}));vn.renderOrder=2;vn.position.z=.01;g.add(vn);
    return {g:g,iris:iris,s:s};
  }
  var eyes=[makeEye(.85,0,-.15)];

  /* resíduos e cristais flutuantes (clicáveis) */
  var items=[],dm=new THREE.MeshStandardMaterial({color:0x0b1c12,metalness:.8,roughness:.35,emissive:0x03200c}),
  cm=new THREE.MeshStandardMaterial({color:0x4dffc0,emissive:0x0a9a60,transparent:true,opacity:.8,roughness:.1,flatShading:true}),
  gs=[new THREE.BoxGeometry(1.1,.65,.18),new THREE.BoxGeometry(.8,.45,.45),new THREE.BoxGeometry(.7,.7,.07),new THREE.OctahedronGeometry(.32)],
  em=new THREE.LineBasicMaterial({color:G,transparent:true,opacity:.7});
  for(i=0;i<30;i++){
    var gi=i<20?i%3:3,m=new THREE.Mesh(gs[gi],gi===3?cm:dm);
    if(gi<3)m.add(new THREE.LineSegments(new THREE.EdgesGeometry(gs[gi]),em));
    m.rotation.set(Math.random()*6,Math.random()*6,0);
    items.push({m:m,a:i/30*6.283+Math.random()*.3,rx:5+Math.random()*1.5,ry:3.5+Math.random()*.7,z:(Math.random()-.5)*3,sp:(.05+Math.random()*.08)*(i%2?1:-1),ph:Math.random()*6,st:0,k:1,cr:gi===3,d0:1});
    world.add(m);
  }

  /* fluxo de partículas e campo de fundo */
  var N=380,sa=new Float32Array(N*3),sv=[],sx=[];
  for(i=0;i<N;i++){sx.push((Math.random()-.5)*1.6);sa[i*3+1]=-4.8+Math.random()*3.2;sa[i*3+2]=(Math.random()-.5)*.8;sv.push(.4+Math.random()*1.1)}
  var sg=new THREE.BufferGeometry();sg.setAttribute('position',new THREE.BufferAttribute(sa,3));
  var stream=new THREE.Points(sg,new THREE.PointsMaterial({color:CY,map:dot,size:.14,transparent:true,opacity:.9,depthWrite:false,blending:THREE.AdditiveBlending}));world.add(stream);
  var pa=[];for(i=0;i<400;i++)pa.push((Math.random()-.5)*24,(Math.random()-.5)*14,(Math.random()-.5)*10-3);
  var fg=new THREE.BufferGeometry();fg.setAttribute('position',new THREE.Float32BufferAttribute(pa,3));
  var field=new THREE.Points(fg,new THREE.PointsMaterial({color:G,map:dot,size:.12,transparent:true,opacity:.7,depthWrite:false,blending:THREE.AdditiveBlending}));sc.add(field);
  var hp=[];for(i=0;i<=128;i++)hp.push(new THREE.Vector3(Math.cos(i/128*6.283)*4,Math.sin(i/128*6.283)*4,-.3));
  var halo=new THREE.Line(new THREE.BufferGeometry().setFromPoints(hp),new THREE.LineDashedMaterial({color:G,dashSize:.18,gapSize:.12,transparent:true,opacity:.45}));halo.computeLineDistances();world.add(halo);
  var rg=[];[[3.5,.35,1],[4.4,.25,-1]].forEach(function(q){var pl2=[],tk=[],k,a,l;for(k=0;k<=96;k++){a=k/96*6.283;pl2.push(new THREE.Vector3(Math.cos(a)*q[0],Math.sin(a)*q[0],-.4));if(k%2===0&&k<96){l=k%8===0?.25:.1;tk.push(new THREE.Vector3(Math.cos(a)*q[0],Math.sin(a)*q[0],-.4),new THREE.Vector3(Math.cos(a)*(q[0]+l),Math.sin(a)*(q[0]+l),-.4))}}
    var g=new THREE.Group();g.add(new THREE.Line(new THREE.BufferGeometry().setFromPoints(pl2),new THREE.LineBasicMaterial({color:CY,transparent:true,opacity:q[1]})),new THREE.LineSegments(new THREE.BufferGeometry().setFromPoints(tk),new THREE.LineBasicMaterial({color:G,transparent:true,opacity:q[1]})));g.userData.s=q[2];world.add(g);rg.push(g)});

  /* entrada do usuário */
  var mx=0,my=0,last=-9,t0=performance.now(),count=0,burst=0,ray=new THREE.Raycaster(),cnt=document.getElementById('cnt');
  function pt(e){var p=e.touches?e.touches[0]:e;mx=p.clientX/innerWidth*2-1;my=p.clientY/innerHeight*2-1;last=(performance.now()-t0)/1000}
  function hit(){
    ray.setFromCamera(new THREE.Vector2(mx,-my),cam);
    var hs=ray.intersectObjects(items.map(function(o){return o.m}),false);
    for(var q=0;q<hs.length;q++){var it=items.filter(function(o){return o.m===hs[q].object})[0];if(it&&it.st===0&&it.k>.9)return it}
  }
  addEventListener('mousemove',function(e){pt(e);document.body.style.cursor=(scrollY<innerHeight*.6&&hit())?'crosshair':''});
  addEventListener('touchmove',pt,{passive:true});
  addEventListener('click',function(e){
    if(scrollY>innerHeight*.6||(e.target.closest&&e.target.closest('a,button,input,select,label,.hud')))return;
    pt(e);var it=hit();if(it){it.st=1;it.d0=it.m.position.length()}
  });
  function rs(){var a=innerWidth/innerHeight;r.setSize(innerWidth,innerHeight,false);cam.aspect=a;cam.position.z=a<.8?17:a<1.3?14:13;cam.updateProjectionMatrix()}
  rs();addEventListener('resize',rs);

  var tx=0,ty=0,prev=t0,aim=new THREE.Vector3();
  function loop(){
    var now=performance.now(),dt=Math.min((now-prev)/1000,.05),t=(now-t0)/1000;prev=now;
    var p=Math.min(scrollY/innerHeight,1),wide=innerWidth>800,idle=t-last>2.5;
    var ex=idle?Math.sin(t*1.3):mx,ey=idle?0:my;
    tx+=(ex-tx)*.12;ty+=(ey-ty)*.12;
    var blink=(t%5<.15)?Math.abs(Math.sin((t%5)/.15*Math.PI)):0;
    eyes.forEach(function(o){o.iris.position.x=tx*.55;o.iris.position.y=-ty*.12;o.g.scale.y=o.s*(1-blink*.92);o.iris.children[2].scale.setScalar(1+burst*.5+Math.sin(t*1.5)*.06)});
    sym.rotation.y+=((tx*.4)+p*Math.PI*2-sym.rotation.y)*.06;
    sym.rotation.x+=((ty*.28)-sym.rotation.x)*.06;
    sym.rotation.z=Math.sin(t*.4)*.04;
    var oy=((innerHeight*.5-(56+Math.max(innerHeight*.31,215)))*.828*cam.position.z/innerHeight)-.7,ox=100*.828*cam.position.z/innerHeight;cv.style.opacity=Math.max(0,1-p*1.4);
    world.position.x+=((wide?ox:0)-world.position.x)*.08;
    world.position.y+=((wide?oy-p*2:-.7-p)-world.position.y)*.08;
    world.scale.setScalar(1-p*.45);
    var sx2=Math.min(1,cam.aspect/1.7);
    items.forEach(function(it){
      var m=it.m,s;
      if(it.st===0){
        it.a+=it.sp*dt;it.k=Math.min(1,it.k+dt*.7);s=it.k;
        m.position.set(Math.cos(it.a)*it.rx*sx2,Math.sin(it.a)*it.ry*(1+(1-sx2)*.9)+Math.sin(t+it.ph)*.15,it.z);
      }else{
        m.position.lerp(aim,1-Math.exp(-dt*4));
        s=Math.max(.04,m.position.length()/it.d0);it.k=s;
        if(m.position.length()<.3){it.st=0;it.k=0;s=0;count++;burst=1;document.getElementById('nrec').textContent=count;document.getElementById('pbar').style.width=Math.min(100,8+count*6)+'%';cnt.textContent='+1 '+EL[Math.floor(Math.random()*EL.length)][0]+' recuperado · total '+count}
      }
      m.scale.set(s,s*(it.cr?1.6:1),s);
      m.rotation.x+=dt*.5;m.rotation.y+=dt*.7;
    });
    burst*=1-dt*2.5;
    for(var j=0;j<N;j++){
      var y=sa[j*3+1]+sv[j]*dt*(1+burst*3);if(y>-1.6)y=-4.8;
      sa[j*3+1]=y;sa[j*3]=sx[j]*(1.2-(y+4.8)/3.2*.9)+Math.sin(t*2+j)*.05;
    }
    sg.attributes.position.needsUpdate=true;
    stream.material.size=.14+burst*.1;
    field.rotation.y=t*.03+p;halo.rotation.z=t*.12;rg.forEach(function(g){g.rotation.z=t*.08*g.userData.s});
    pl.position.x=mx*5;pl.position.y=-my*4;pl.intensity=2.4+burst*5;
    r.render(sc,cam);requestAnimationFrame(loop);
  }
  loop();
})();

/* Cartões com inclinação 3D */
document.querySelectorAll('.card').forEach(function(c){
  c.addEventListener('mousemove',function(e){
    var b=c.getBoundingClientRect(),x=(e.clientX-b.left)/b.width-.5,y=(e.clientY-b.top)/b.height-.5;
    c.style.transform='rotateY('+x*24+'deg) rotateX('+(-y*24)+'deg) scale(1.05)';
  });
  c.addEventListener('mouseleave',function(){c.style.transform=''});
});

/* Simulador */
(function(){
  var $=function(i){return document.getElementById(i)};
  function f(n,d){return n.toFixed(d).replace('.',',')}
  function calc(){
    var m=+$('m').value,w=+$('w').value,e=+$('e').value;
    var rec=m*(w/100)*(e/100),ini=m*(w/100);
    $('oM').textContent=m+' kg';$('oW').textContent=f(w,1)+'%';$('oE').textContent=e+'%';
    $('out').textContent=f(rec,2)+' kg';
    $('dn').style.background='conic-gradient(var(--g) 0 '+e+'%,#0b3d17 '+e+'% 100%)';$('lg1').textContent=f(rec,2)+' kg';$('lg2').textContent=f(ini-rec,2)+' kg';$('lg3').textContent=f(m-ini,1)+' kg';
  }
  $('res').addEventListener('change',function(){$('w').value=this.value;calc()});
  ['m','w','e'].forEach(function(i){$(i).addEventListener('input',calc)});
  calc();
})();


/* Biblioteca: materiais (vindos do banco) e "aparece em" nos elementos */
(function(){
  var $=function(i){return document.getElementById(i)};
  var sec=$('elementos'),ed=$('ed'),pt=$('pt');
  if(!sec||!ed||!pt||!window.fetch)return;
  var M=[],porEl={},pronto=false;
  function esc(s){return String(s==null?'':s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;')}
  function pct(v){return String(v).replace('.',',')}

  var bloco=document.createElement('div');
  bloco.innerHTML='<h3 style="margin-top:16px">Materiais · onde as terras raras aparecem</h3><p class="note">Equipamentos que contêm terras raras. Dados lidos do banco de dados do ÁPICE. Clique em um material.</p><div class="ch" id="mch"></div><div class="det" id="mdet"></div>';
  sec.appendChild(bloco);
  var mch=$('mch'),mdet=$('mdet');

  var eap=document.createElement('div');eap.id='eap';eap.style.marginTop='8px';
  ed.parentNode.insertBefore(eap,ed.nextSibling);

  function mostrarAp(){
    if(!pronto)return;
    var b=pt.querySelector('button.on b');if(!b)return;
    var l=porEl[b.textContent]||[];
    eap.innerHTML=l.length?'<p><em>Aparece em:</em> '+l.map(function(x){return esc(x.nome)+' ('+pct(x.conc)+' '+esc(x.un)+')'}).join('; ')+'.</p>':'<p><em>Aparece em:</em> nenhum material cadastrado ainda para este elemento.</p>';
  }
  pt.addEventListener('click',mostrarAp);

  function mostrarMat(i){
    var m=M[i],h='<h4>'+esc(m.nome)+' · '+esc(m.categoria)+'</h4>';
    h+='<p>'+esc(m.descricao||'Sem descrição cadastrada.')+'</p>';
    h+='<p><em>Origem:</em> '+esc(m.origem||'—')+' · <em>Reciclável:</em> '+(m.reciclavel?'sim':'não')+'</p>';
    if(m.elementos.length){h+='<p><em>Terras raras neste material:</em> '+m.elementos.map(function(e){return esc(e.nome)+' ('+esc(e.simbolo)+') '+pct(e.concentracao)+' '+esc(e.unidade)}).join('; ')+'.</p>'}
    else{h+='<p><em>Composição:</em> ainda não cadastrada no banco.</p>'}
    mdet.innerHTML=h;
    [].forEach.call(mch.children,function(c,j){c.classList.toggle('on',j===i)});
  }

  fetch('materiais_json.php',{credentials:'same-origin'}).then(function(r){return r.json()}).then(function(d){
    M=d||[];
    if(!M.length){mdet.textContent='Nenhum material encontrado no banco.';return}
    var primeiro=0;
    M.forEach(function(m,i){
      var b=document.createElement('button');b.textContent=m.nome;b.onclick=function(){mostrarMat(i)};mch.appendChild(b);
      if(!primeiro&&m.elementos.length)primeiro=i;
      m.elementos.forEach(function(e){(porEl[e.simbolo]=porEl[e.simbolo]||[]).push({nome:m.nome,conc:e.concentracao,un:e.unidade})});
    });
    pronto=true;
    mostrarMat(primeiro);
    mostrarAp();
  }).catch(function(){mdet.textContent='Não foi possível carregar os materiais agora.'});
})();