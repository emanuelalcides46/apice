<?php
// painel.php - painel administrativo do ÁPICE
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: auth/login.php");
    exit;
}

$tipo = strtolower(trim($_SESSION["usuario_tipo"] ?? ""));

if (!in_array($tipo, ["adm", "administrador"], true)) {
    http_response_code(403);
    exit("Acesso negado.");
}

$nome = htmlspecialchars(
    $_SESSION["usuario_nome"] ?? "Administrador",
    ENT_QUOTES,
    "UTF-8"
);

require_once __DIR__ . "/conexao.php";

// Conta registros de uma tabela da lista permitida
function contar($conexao, $sql)
{
    try {
        $r = $conexao->query($sql);
        return $r ? (int) $r->fetch_assoc()["total"] : 0;
    } catch (Throwable $e) {
        return 0;
    }
}

$totalElementos  = contar($conexao, "SELECT COUNT(*) AS total FROM elementos");
$totalMaterias   = contar($conexao, "SELECT COUNT(*) AS total FROM materias");
$totalPesquisas  = contar($conexao, "SELECT COUNT(*) AS total FROM pesquisas");
$totalUsuarios   = contar($conexao, "SELECT COUNT(*) AS total FROM usuarios");
$totalPendentes  = contar($conexao, "SELECT COUNT(*) AS total FROM usuarios WHERE status = 'pendente'");
$totalSimulacoes = contar($conexao, "SELECT COUNT(*) AS total FROM simulacoes");

include __DIR__ . "/includes/cabecalho.php";
?>
<style>
.pa-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;margin:18px 0 28px}
.pa-card{background:rgba(4,20,10,.85);border:1px solid rgba(0,255,65,.35);padding:18px}
.pa-card small{display:block;color:#9fd9ae;font-size:14px}
.pa-card b{display:block;color:#00ff41;font-size:30px;margin-top:6px}
.pa-card.alerta{border-color:#ffcc00}
.pa-card.alerta b{color:#ffcc00}
.pa-acoes{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:16px}
.pa-acao{display:block;background:rgba(4,20,10,.85);border:1px solid #00ff41;padding:18px;color:#fff;text-decoration:none}
.pa-acao:hover{background:rgba(0,255,65,.12)}
.pa-acao strong{display:block;color:#00ff41;font-size:18px;margin-bottom:6px}
.pa-acao span{color:#9fd9ae;font-size:14px}
.pa-acao.breve{border:1px dashed rgba(0,255,65,.35);opacity:.6;cursor:default}
.pa-acao.breve:hover{background:rgba(4,20,10,.85)}
.pa-sair{display:inline-block;margin-top:26px;color:#ff9b9b;border:1px solid #713c4b;padding:10px 18px;text-decoration:none}
</style>

<main>
<section class="pn">
    <h2>Painel administrativo</h2>
    <p>Bem-vindo, <?= $nome ?>. Aqui você gerencia o sistema ÁPICE.</p>

    <div class="pa-cards">
        <div class="pa-card"><small>Elementos químicos</small><b><?= $totalElementos ?></b></div>
        <div class="pa-card"><small>Materiais cadastrados</small><b><?= $totalMaterias ?></b></div>
        <div class="pa-card"><small>Pesquisas registradas</small><b><?= $totalPesquisas ?></b></div>
        <div class="pa-card"><small>Usuários do sistema</small><b><?= $totalUsuarios ?></b></div>
        <div class="pa-card<?= $totalPendentes > 0 ? ' alerta' : '' ?>"><small>Usuários pendentes</small><b><?= $totalPendentes ?></b></div>
        <div class="pa-card"><small>Simulações feitas</small><b><?= $totalSimulacoes ?></b></div>
    </div>

    <h3>Áreas do sistema</h3>
    <div class="pa-acoes">
        <a class="pa-acao" href="usuarios.php">
            <strong>Usuários</strong>
            <span>Aprovar, bloquear e reativar contas.</span>
        </a>
        <a class="pa-acao" href="simulacoes.php">
            <strong>Simulações</strong>
            <span>Simular a recuperação de elementos e ver o histórico.</span>
        </a>
        <a class="pa-acao" href="pesquisas.php">
            <strong>Pesquisas</strong>
            <span>Consultar pesquisas e comentários.</span>
        </a>
        <a class="pa-acao" href="materiais.php">
            <strong>Materiais</strong>
            <span>Consultar materiais e suas composições.</span>
        </a>
        <a class="pa-acao" href="elementos.php">
            <strong>Elementos químicos</strong>
            <span>Consultar a tabela de elementos do banco.</span>
        </a>
        <div class="pa-acao breve">
            <strong>Países e ocorrências</strong>
            <span>Em breve.</span>
        </div>
        <div class="pa-acao breve">
            <strong>Contribuições</strong>
            <span>Em breve.</span>
        </div>
    </div>

    <a class="pa-sair" href="auth/logout.php">Sair da conta</a>
</section>
</main>
<?php include __DIR__ . "/includes/rodape.php"; ?>