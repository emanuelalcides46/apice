<?php
// pesquisa_detalhe.php - detalhes de uma pesquisa e seus comentários
require_once __DIR__ . '/conexao.php';

$id = (int) ($_GET['id'] ?? 0);
$pesquisa = null;
$comentarios = null;

if ($id > 0) {
    $stmt = $conexao->prepare(
        "SELECT p.id, p.titulo, p.resumo, p.area_pesquisa, p.data_publicacao,
                p.fonte, u.nome AS autor
         FROM pesquisas p
         LEFT JOIN usuarios u ON u.id = p.usuario_id
         WHERE p.id = ? LIMIT 1"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $pesquisa = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($pesquisa) {
        $stmt = $conexao->prepare(
            "SELECT c.conteudo, c.data_comentario, u.nome AS autor
             FROM comentarios c
             LEFT JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.pesquisa_id = ?
             ORDER BY c.data_comentario DESC"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $comentarios = $stmt->get_result();
    }
}

if (!$pesquisa) {
    http_response_code(404);
}

function data_br($valor) {
    if (empty($valor)) { return '—'; }
    $t = strtotime((string) $valor);
    return $t ? date('d/m/Y', $t) : '—';
}

include __DIR__ . '/includes/cabecalho.php';
?>
<style>
 .pd-dados { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:14px; margin-top:14px; }
 .pd-dados div { border:1px solid rgba(0,255,65,.35); padding:12px; }
 .pd-dados small { display:block; color:#00c030; margin-bottom:4px; text-transform:uppercase; letter-spacing:1px; }
 .pd-coment { border:1px solid rgba(0,255,65,.25); padding:12px; margin-top:10px; }
 .pd-coment small { display:block; color:#00c030; margin-bottom:6px; }
 .pd-voltar { display:inline-block; margin-top:16px; padding:10px 18px; background:#04140a; color:#00ff41; border:1px solid #00ff41; text-decoration:none; }
</style>
<main>
<section class="pn" style="padding:20px;margin-top:20px">
<?php if (!$pesquisa): ?>
 <h3>Pesquisa não encontrada</h3>
 <p class="note">Essa pesquisa não existe ou o endereço está incorreto.</p>
<?php else: ?>
 <h3><?= htmlspecialchars($pesquisa['titulo']) ?></h3>
 <p class="note">Detalhes lidos do banco de dados do ÁPICE.</p>

 <div class="pd-dados">
  <div><small>Área</small><?= htmlspecialchars((string) $pesquisa['area_pesquisa']) ?></div>
  <div><small>Publicação</small><?= data_br($pesquisa['data_publicacao']) ?></div>
  <div><small>Registrada por</small><?= htmlspecialchars((string) ($pesquisa['autor'] ?? '—')) ?></div>
 </div>

 <h3 style="margin-top:20px">Resumo</h3>
 <p><?= nl2br(htmlspecialchars((string) $pesquisa['resumo'])) ?></p>

 <h3 style="margin-top:20px">Fonte</h3>
 <p><?= htmlspecialchars((string) $pesquisa['fonte']) ?></p>

 <h3 style="margin-top:20px">Comentários</h3>
 <?php if ($comentarios->num_rows === 0): ?>
  <p class="note">Nenhum comentário para esta pesquisa.</p>
 <?php endif; ?>
 <?php while ($c = $comentarios->fetch_assoc()): ?>
  <div class="pd-coment">
   <small><?= htmlspecialchars((string) ($c['autor'] ?? 'Usuário')) ?> · <?= data_br($c['data_comentario']) ?></small>
   <?= nl2br(htmlspecialchars((string) $c['conteudo'])) ?>
  </div>
 <?php endwhile; ?>
<?php endif; ?>
 <a class="pd-voltar" href="pesquisas.php">← Voltar para Pesquisas</a>
</section>
</main>
<?php include __DIR__ . '/includes/rodape.php'; ?>