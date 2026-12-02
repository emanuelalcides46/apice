<?php
// salvar_simulacao.php - recebe o resultado da Planta ÁPICE e grava em simulacoes
session_start();
require_once __DIR__ . '/conexao.php';

header('Content-Type: application/json; charset=utf-8');

function responder($codigo, $dados) {
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$logado = isset($_SESSION['usuario_id']);

// GET: informa se há usuário logado e entrega o código de segurança
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    responder(200, ['logado' => $logado, 'token' => $logado ? $_SESSION['csrf_token'] : '']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, ['ok' => false, 'erro' => 'Método não permitido.']);
}
if (!$logado) {
    responder(401, ['ok' => false, 'erro' => 'Entre na sua conta para registrar.']);
}
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    responder(403, ['ok' => false, 'erro' => 'Requisição inválida.']);
}

// Resíduo da Planta => id do material na tabela materias
$mapa = [0 => 3, 1 => 5, 2 => 6, 3 => 9];
$etapas = ['Coleta', 'Desmontagem', 'Pré-tratamento', 'Extração', 'Separação', 'Reinserção'];

$residuo = filter_var($_POST['residuo'] ?? '', FILTER_VALIDATE_INT);
$massa = filter_var($_POST['massa'] ?? '', FILTER_VALIDATE_FLOAT);
$teor = filter_var($_POST['teor'] ?? '', FILTER_VALIDATE_FLOAT);
$partes = explode(',', (string) ($_POST['rendimentos'] ?? ''));

if ($residuo === false || !isset($mapa[$residuo])) {
    responder(400, ['ok' => false, 'erro' => 'Resíduo inválido.']);
}
if ($massa === false || $massa < 10 || $massa > 1000) {
    responder(400, ['ok' => false, 'erro' => 'Massa inválida.']);
}
if ($teor === false || $teor < 0.1 || $teor > 10) {
    responder(400, ['ok' => false, 'erro' => 'Teor inválido.']);
}
if (count($partes) !== count($etapas)) {
    responder(400, ['ok' => false, 'erro' => 'Rendimentos inválidos.']);
}
$rends = [];
foreach ($partes as $p) {
    $v = filter_var($p, FILTER_VALIDATE_FLOAT);
    if ($v === false || $v < 40 || $v > 100) {
        responder(400, ['ok' => false, 'erro' => 'Rendimento inválido.']);
    }
    $rends[] = $v;
}

// Cálculos feitos aqui no servidor
$entrada = $massa * $teor / 100;
$atual = $entrada;
$maior_perda = 0;
$etapa_perda = $etapas[0];
foreach ($rends as $i => $r) {
    $depois = $atual * $r / 100;
    if ($atual - $depois > $maior_perda) {
        $maior_perda = $atual - $depois;
        $etapa_perda = $etapas[$i];
    }
    $atual = $depois;
}
$recuperado = $atual;
$eficiencia = $entrada > 0 ? round($recuperado / $entrada * 100, 2) : 0;

$lista = [];
foreach ($rends as $i => $r) {
    $lista[] = $etapas[$i] . ' ' . number_format($r, 0, ',', '.') . '%';
}
$obs = 'Planta ÁPICE (dados simulados, não são resultados científicos reais). '
     . 'Teor hipotético: ' . number_format($teor, 1, ',', '.') . '%. '
     . 'Terras raras na entrada: ' . number_format($entrada, 2, ',', '.') . ' kg. '
     . 'Recuperado: ' . number_format($recuperado, 2, ',', '.') . ' kg. '
     . 'Maior perda: ' . $etapa_perda . ' (' . number_format($maior_perda, 2, ',', '.') . ' kg). '
     . 'Rendimentos: ' . implode(', ', $lista) . '.';

try {
    $material_id = $mapa[$residuo];
    $stmt = $conexao->prepare('SELECT id FROM materias WHERE id = ?');
    $stmt->bind_param('i', $material_id);
    $stmt->execute();
    $existe = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$existe) {
        responder(400, ['ok' => false, 'erro' => 'Material não encontrado.']);
    }

    $usuario_id = (int) $_SESSION['usuario_id'];
    $stmt = $conexao->prepare(
        'INSERT INTO simulacoes (usuario_id, material_id, quantidade, eficiencia, data_simulacao, observacao)
         VALUES (?, ?, ?, ?, NOW(), ?)'
    );
    $stmt->bind_param('iidds', $usuario_id, $material_id, $massa, $eficiencia, $obs);
    $stmt->execute();
    $novo_id = (int) $conexao->insert_id;
    $stmt->close();

    responder(200, ['ok' => true, 'id' => $novo_id]);
} catch (Throwable $e) {
    responder(500, ['ok' => false, 'erro' => 'Não foi possível registrar agora.']);
}