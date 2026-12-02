<?php
// index.php - página inicial do ÁPICE (modelo visual + indicadores ao vivo do MySQL)
require_once __DIR__ . '/conexao.php';

// Descobre sozinho qual variável do conexao.php guarda a conexão (mysqli ou PDO)
$db = null;
foreach (get_defined_vars() as $valor) {
    if ($valor instanceof mysqli || $valor instanceof PDO) { $db = $valor; break; }
}

// Conta os registros de uma tabela. Só aceita nomes da lista abaixo (segurança).
function contar($db, $tabela) {
    $permitidas = ['usuarios','materias','elementos','fontes','ocorrencias','paises','pesquisas'];
    if (!$db || !in_array($tabela, $permitidas, true)) { return '—'; }
    try {
        $sql = "SELECT COUNT(*) AS total FROM `$tabela`";
        if ($db instanceof PDO) {
            return (int) $db->query($sql)->fetchColumn();
        }
        $r = $db->query($sql);
        return $r ? (int) $r->fetch_assoc()['total'] : '—';
    } catch (Throwable $e) {
        return '—';
    }
}

$n_elementos   = contar($db, 'elementos');
$n_fontes      = contar($db, 'fontes');
$n_materias    = contar($db, 'materias');
$n_pesquisas   = contar($db, 'pesquisas');
$n_paises      = contar($db, 'paises');
$n_ocorrencias = contar($db, 'ocorrencias');
$n_usuarios    = contar($db, 'usuarios');

include __DIR__ . '/includes/cabecalho.php';
?>
<main>
<section id="hero">
 <div class="ht"><h1>ÁPI<span style="display:inline">CE</span></h1><h2>— Protocolo de reciclagem —</h2>
  <p>Todo resíduo tem uma <em>origem</em>.</p><p>Todo descarte deixa um <em>rastro</em>.</p><p>O próximo ciclo depende de <em>você</em>.</p>
  <div class="cnt" id="cnt">Clique nos resíduos que flutuam para reciclá-los.</div></div>
 <div class="hs"><i class="beam"></i><a class="btn" href="#processo">Acessar o sistema</a><small>Autenticação necessária</small><button class="btn" id="demo" style="margin-top:10px;border:0;cursor:pointer;font-family:inherit">▶ Modo demonstração</button></div>
 <div class="pn rp"><h3>Protocolo ambiental ativo</h3>
  <div class="row"><div>Sistema monitorando<br>cadeia de materiais críticos</div><span class="big">♻</span></div>
  <svg viewBox="0 0 180 40" preserveAspectRatio="none"><polyline id="spark" fill="none" stroke="#00ff41" stroke-width="1"/></svg>
  <h3>Etapas da metodologia</h3>
  <ul><li>Revisão bibliográfica<em>etapa 1</em></li><li>Base de dados<em>etapa 2</em></li><li>Simulador<em>etapa 3</em></li><li>Testes e validação<em>etapa 4</em></li></ul>
  <canvas id="map" width="300" height="80" style="width:100%;height:auto"></canvas><div class="lab">Cadeia global de suprimento</div><div class="lab" style="margin-top:6px">Ciclo fechado</div><div class="pb"><i id="pbar"></i></div></div>
</section>

<section id="dados" class="pn stats">
 <div class="st"><i>◈</i><div><small>Elementos de<br>terras raras</small><b><?= $n_elementos ?></b><small>cadastrados no banco</small></div></div>
 <div class="st"><i>♻</i><div><small>Fontes secundárias<br>estudadas</small><b><?= $n_fontes ?></b><small>cadastradas no banco</small></div></div>
 <div class="st"><i>⟳</i><div><small>Etapas da<br>metodologia</small><b>5</b><small>da revisão à análise</small></div></div>
 <div class="st"><i>✦</i><div><small>Objetivos<br>específicos</small><b>8</b><small>do projeto ÁPICE</small></div></div>
 <div class="st"><i>▣</i><div><small>Resíduos reciclados<br>no cenário 3D</small><b id="nrec">0</b><small>clique no topo da página</small></div></div>
</section>

<section id="banco" class="pn stats">
 <div class="st"><i>▤</i><div><small>Materiais<br>cadastrados</small><b><?= $n_materias ?></b><small>tabela materias</small></div></div>
 <div class="st"><i>⌕</i><div><small>Pesquisas<br>registradas</small><b><?= $n_pesquisas ?></b><small>tabela pesquisas</small></div></div>
 <div class="st"><i>⬡</i><div><small>Países<br>mapeados</small><b><?= $n_paises ?></b><small>tabela paises</small></div></div>
 <div class="st"><i>⛏</i><div><small>Ocorrências<br>de elementos</small><b><?= $n_ocorrencias ?></b><small>tabela ocorrencias</small></div></div>
 <div class="st"><i>☺</i><div><small>Usuários<br>do sistema</small><b><?= $n_usuarios ?></b><small>tabela usuarios</small></div></div>
</section>

<section id="processo" class="pn proc"><h3>Planta ÁPICE · simulador do processo</h3>
 <p class="note">Escolha um resíduo e clique em cada etapa para entender como ela funciona. Os rendimentos são hipotéticos e ajustáveis.</p>
 <div class="pc"><label>Resíduo<select id="pr"><option value="0">Ímãs de HD</option><option value="1">Baterias NiMH</option><option value="2">Lâmpadas fluorescentes</option><option value="3">Alto-falantes</option></select></label>
 <label>Massa de resíduo <output id="pm"></output><input id="pmass" type="range" min="10" max="1000" step="10" value="100"></label>
 <label>Teor de terras raras (hipotético) <output id="pwo"></output><input id="pw" type="range" min="0.1" max="10" step="0.1" value="2"></label>
 <button class="btn" id="run">Iniciar reciclagem</button></div>
 <div class="flow" id="flow"></div>
 <div class="det" id="det"></div>
 <div class="sum" id="sum"></div></section>

<section id="elementos" class="pn lib"><h3>Biblioteca · os 17 elementos de terras raras</h3>
 <div class="ch" id="ch"></div><div class="pt" id="pt"></div><div id="ed"></div></section>

<section id="assistente" class="pn asv"><h3>Dúvidas rápidas · escolha uma pergunta</h3>
 <div class="aw"><div class="rx"><i></i><i></i><i></i><b></b></div>
 <div class="cs"><label class="dl">Pergunta<select id="qs"></select></label><div class="ans" id="ans">Selecione uma pergunta na lista para ver a resposta.</div>
 <p class="note">Respostas pré-programadas, com finalidade didática.</p></div></div></section>

<section id="brasil" class="pn br2"><h3>Brasil · contexto de política mineral</h3>
 <p class="note">Fatos verificados em fontes oficiais e jornalísticas em outubro de 2026. Confira sempre o texto oficial antes de citar.</p>
 <div class="fx">
  <div><b>Lei nº 15.506/2026</b>Sancionada em 16/09/2026, institui a Política Nacional de Minerais Críticos e Estratégicos e o conselho CIMCE. Entre seus objetivos está a mineração urbana. <a href="https://www.camara.leg.br/noticias/1305164-nova-lei-cria-a-politica-nacional-de-minerais-criticos-e-estrategicos" target="_blank" rel="noopener">Agência Câmara</a></div>
  <div><b>PNM 2050</b>Plano Nacional de Mineração apresentado pelo Ministério de Minas e Energia em 2/7/2026, com horizonte de 25 anos e revisões a cada 5 anos. <a href="https://www.poder360.com.br/poder-infra/brasil-quer-produzir-12-dos-minerais-criticos-do-mundo-ate-2050/" target="_blank" rel="noopener">Poder360</a></div>
  <div><b>Fundo Garantidor (FGAM)</b>A lei autoriza a União a participar como cotista com até R$ 2 bilhões. A aplicação efetiva depende de regulamentação. <a href="https://www.gov.br/fazenda/pt-br/assuntos/noticias/2026/setembro/governo-sanciona-marco-legal-dos-minerais-criticos-e-estrategicos-alinhado-a-transformacao-ecologica" target="_blank" rel="noopener">Min. da Fazenda</a></div>
 </div>
 <h3 style="margin-top:16px">Proposta Brasil Circular 2050 · roteiro em 4 fases</h3>
 <p class="note">Proposta do documento do projeto, não é política oficial. Clique em uma fase.</p>
 <div class="ch" id="ph"></div><div class="det" id="phd"></div>
 <h3 style="margin-top:16px">Os sete eixos estratégicos</h3>
 <div class="ch" id="ax"></div><div class="det" id="axd"></div></section>

<section id="pitch" class="pn br2"><h3>Pitch · o problema, a cadeia e o papel da ÁPICE</h3>
 <p class="note">Números de fontes públicas consultadas em outubro de 2026. Estimativas de setor estão indicadas como tal.</p>
 <div class="fx">
  <div><b>2,4 milhões t/ano</b>de lixo eletrônico gerado no Brasil (ONU, Global E-waste Monitor).</div>
  <div><b>≈ 3%</b>é reciclado, segundo estimativas do setor citadas pela imprensa.</div>
  <div><b>≈ 90%</b>do refino e da fabricação de ímãs de terras raras estão na China, segundo reportagens.</div>
  <div><b>21 milhões t</b>de reservas brasileiras, a 2ª maior do mundo (USGS 2026; China: 44 milhões).</div>
 </div>
 <h3 style="margin-top:16px">Cadeia das terras raras · onde o Brasil está</h3>
 <div class="ch" id="vc"></div><div class="det" id="vcd"></div>
 <h3 style="margin-top:16px">Debate público · a ÁPICE não toma partido</h3>
 <div class="fx">
  <div><b>Mais controle nacional</b>Defende condicionar o aproveitamento das reservas à industrialização, à transferência de tecnologia e à soberania, e vê risco na venda de ativos estratégicos a grupos estrangeiros.</div>
  <div><b>Atração de capital estrangeiro</b>Defende que investimento e contratos de longo prazo viabilizam a produção, geram receita e empregos e ajudam a reduzir a dependência da China.</div>
 </div>
 <h3 style="margin-top:16px">Maturidade do projeto · o que existe e o que falta</h3>
 <div class="fx">
  <div><b>Implementado</b>Simulador de processo em 6 etapas · Biblioteca dos 17 elementos · Perguntas e respostas pré-programadas · Calculadora de balanço de massa · Módulo econômico · Cenário 3D interativo · Modelos SQL e NoSQL · Programa em C com arquivo CSV · API de protótipo (execução local)</div>
  <div><b class="pl">Planejado</b>Hospedagem da API · Rastreabilidade por lote no site · Dados reais de artigos no lugar dos exemplos · Testes com usuários</div>
 </div>
 <p class="note">Fontes: <a href="https://www.jb.com.br/brasil/meio-ambiente/2024/03/1049208-producao-mundial-de-lixo-eletronico-e-cinco-vezes-maior-do-que-sua-reciclagem-diz-onu.html" target="_blank" rel="noopener">ONU/JB</a> · <a href="https://www.infomoney.com.br/?p=3079038" target="_blank" rel="noopener">InfoMoney</a> · <a href="https://www.cnnbrasil.com.br/infra/terras-raras-mineradora-dos-eua-conclui-compra-da-serra-verde/" target="_blank" rel="noopener">CNN Brasil</a> · <a href="https://revistapesquisa.fapesp.br/brasil-investe-em-pesquisa-para-dominar-o-ciclo-produtivo-das-terras-raras-e-dos-superimas/" target="_blank" rel="noopener">Pesquisa FAPESP</a> · <a href="https://www.fiemg.com.br/noticias/fiemg-fiesc-e-bndes-se-unem-em-um-projeto-para-fortalecer-a-cadeia-produtiva-de-imas-no-brasil" target="_blank" rel="noopener">FIEMG</a> · <a href="https://www.sec.gov/Archives/edgar/data/0001970622/000121390026092810/ea030292401ex99-2.htm" target="_blank" rel="noopener">SEC (Serra Verde)</a> · <a href="https://www.brasildefato.com.br/2026/10/15/quem-vai-controlar-as-terras-raras-do-brasil-lula-e-flavio-apresentam-caminhos-distintos/" target="_blank" rel="noopener">Brasil de Fato</a></p></section>

<div class="grid3">
 <section id="simulador" class="pn sim"><h3>Calculadora de balanço de massa</h3>
  <label>Resíduo <select id="res"><option value="2.0">Ímãs de HD (exemplo)</option><option value="1.0">Baterias NiMH (exemplo)</option><option value="0.5">Lâmpadas fluorescentes (exemplo)</option></select></label>
  <label>Massa de resíduo <output id="oM"></output></label><input id="m" type="range" min="10" max="1000" step="10" value="100">
  <label>Teor de terras raras <output id="oW"></output></label><input id="w" type="range" min="0.1" max="10" step="0.1" value="2">
  <label>Eficiência de recuperação <output id="oE"></output></label><input id="e" type="range" min="0" max="100" step="1" value="80">
  <div class="dw"><div class="dn" id="dn"><div><span id="out">1,60 kg</span><small>recuperado</small></div></div>
  <div class="lg"><b>Recuperadas:</b> <span id="lg1"></span><br><b>Perdidas:</b> <span id="lg2"></span><br><b>Outros materiais:</b> <span id="lg3"></span></div></div>
  <p class="note">Massa recuperada = massa × teor × eficiência. Valores hipotéticos e didáticos: não representam previsão industrial nem consideram pureza, custos, energia ou impactos ambientais.</p></section>
 </div>
<section id="economico" class="pn br2" style="margin-top:14px"><h3>Módulo econômico · vale a pena reciclar?</h3>
 <p class="note">Valores hipotéticos e ajustáveis. Preço e custo reais devem vir de fontes citadas.</p>
 <div class="pc"><label>Massa de resíduo <output id="eM"></output><input id="em" type="range" min="10" max="1000" step="10" value="100"></label>
 <label>Teor de terras raras <output id="eW"></output><input id="ew" type="range" min="0.1" max="10" step="0.1" value="2"></label>
 <label>Eficiência global <output id="eE"></output><input id="ee" type="range" min="10" max="100" step="1" value="55"></label>
 <label>Preço do óxido (R$/kg) <output id="eP"></output><input id="ep" type="range" min="50" max="2000" step="10" value="400"></label>
 <label>Custo de processamento (R$/kg de resíduo) <output id="eC"></output><input id="ec" type="range" min="1" max="100" step="1" value="10"></label></div>
 <div class="fx"><div><b id="rRec">—</b>receita estimada</div><div><b id="rCus">—</b>custo de processamento</div><div><b id="rRes">—</b>resultado</div><div><b id="rBe">—</b>teor mínimo para empatar</div></div>
 <p class="note" id="eNote"></p></section>

<section id="integracao" class="pn br2"><h3>Integração das cinco disciplinas</h3>
 <p class="note">Cada disciplina entrega uma parte da mesma solução. Fluxo de dados proposto:</p>
 <div class="fl2"><span>C · cadastro de lotes</span><i>›</i><span>SQL · lotes e movimentações</span><i>›</i><span>NoSQL · resultados da simulação</span><i>›</i><span>API (planejada)</span><i>›</i><span>Site ÁPICE</span></div>
 <div class="ch" id="it"></div><div class="det" id="itd"></div></section>

<section id="equipe" class="pn br2" style="margin-top:14px"><h3>Equipe do projeto</h3>
 <div class="pf"><div class="ph" id="ph"><img src="assets/img/emanuel.jpg" alt="Foto de Emanuel Alcides"></div><div><b>Emanuel Alcides</b><span class="cg">CEO e fundador · ÁPICE</span><p>Lidera o projeto ÁPICE, plataforma interativa que ensina e simula a reciclagem de terras raras. Projeto acadêmico do PIM, UNIP.</p><small>RA </small></div></div>
 <div class="fx"><div><b>Miguel Batista Lima de Oliveira</b>RA </div><div><b>Wilian Oliveira Bispo</b>RA </div><div><b>Daniel Takeshi</b>RA</div></div></section>
</main>
<?php
// Elementos do banco para a biblioteca (se falhar, a página usa os dados antigos)
$elementos_bd = [];
if ($db instanceof mysqli) {
    $rel = $db->query("SELECT simbolo, numero_atomico, nome, aplicacoes FROM elementos ORDER BY numero_atomico");
    if ($rel) {
        while ($lin = $rel->fetch_assoc()) {
            $elementos_bd[] = [$lin['simbolo'], (int) $lin['numero_atomico'], $lin['nome'], (string) $lin['aplicacoes']];
        }
    }
}
?>
<script>window.ELEMENTOS_BD = <?= json_encode($elementos_bd, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<?php include __DIR__ . '/includes/rodape.php'; ?>