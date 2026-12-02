<?php
// pesquisas.php - lista e busca de pesquisas
require_once __DIR__ . '/conexao.php';

$busca = trim($_GET['q'] ?? '');
if (mb_strlen($busca) > 50) {
    $busca = mb_substr($busca, 0, 50);
}

$sql = "SELECT p.id, p.titulo, p.resumo, p.area_pesquisa, p.data_publicacao,
               u.nome AS autor
        FROM pesquisas p
        LEFT JOIN usuarios u ON u.id = p.usuario_id";

if ($busca !== '') {
    $sql .= " WHERE p.titulo LIKE ? OR p.area_pesquisa LIKE ? OR p.resumo LIKE ?";
}
$sql .= " ORDER BY p.data_publicacao DESC";

$stmt = $conexao->prepare($sql);
if ($busca !== '') {
    $like = '%' . $busca . '%';
    $stmt->bind_param("sss", $like, $like, $like);
}
$stmt->execute();
$resultado = $stmt->get_result();
$total = $resultado->num_rows;

function data_br($valor) {
    if (empty($valor)) { return '—'; }
    $t = strtotime((string) $valor);
    return $t ? date('d/m/Y', $t) : '—';
}

include __DIR__ . '/includes/cabecalho.php';
?>
<style>
 .pe-tabela { width:100%; border-collapse:collapse; margin-top:14px; }
 .pe-tabela th, .pe-tabela td { padding:10px 12px; text-align:left; border-bottom:1px solid rgba(0,255,65,.25); vertical-align:top; }
 .pe-tabela th { color:#00ff41; letter-spacing:1px; font-size:13px; text-transform:uppercase; }
 .pe-tabela tr:hover td { background:rgba(0,255,65,.08); }
 .pe-titulo { font-weight:bold; }
 .pe-titulo a { color:#00ff41; }
 .pe-busca { display:flex; gap:10px; flex-wrap:wrap; margin-top:10px; }
 .pe-busca input { padding:10px; min-width:240px; background:#04140a; color:#00ff41; border:1px solid #00ff41; }
 .pe-busca button, .pe-busca a { padding:10px 18px; background:#04140a; color:#00ff41; border:1px solid #00ff41; cursor:pointer; text-decoration:none; font-family:inherit; }
 .pe-rolar { overflow-x:auto; }
</style>
<main>
<section class="pn" style="padding:20px;margin-top:20px">
 <h3>Pesquisas · estudos sobre terras raras e minerais críticos</h3>
 <p class="note">Dados lidos do banco de dados do ÁPICE. Clique no título de uma pesquisa para ver os detalhes e os comentários.</p>

 <form class="pe-busca" method="get" action="pesquisas.php">
  <input type="text" name="q" maxlength="50" placeholder="Buscar por título, área ou resumo" value="<?= htmlspecialchars($busca) ?>">
  <button type="submit">Buscar</button>
  <?php if ($busca !== ''): ?><a href="pesquisas.php">Limpar</a><?php endif; ?>
 </form>

 <p class="note"><?= (int) $total ?> pesquisa(s) encontrada(s).</p>

 <div class="pe-rolar">
 <table class="pe-tabela">
  <tr><th>Título</th><th>Área</th><th>Publicação</th><th>Registrada por</th><th>Resumo</th></tr>
  <?php if ($total === 0): ?>
   <tr><td colspan="5">Nenhuma pesquisa encontrada.</td></tr>
  <?php endif; ?>
  <?php while ($pe = $resultado->fetch_assoc()): ?>
   <tr>
    <td class="pe-titulo"><a href="pesquisa_detalhe.php?id=<?= (int) $pe['id'] ?>"><?= htmlspecialchars($pe['titulo']) ?></a></td>
    <td><?= htmlspecialchars((string) $pe['area_pesquisa']) ?></td>
    <td><?= data_br($pe['data_publicacao']) ?></td>
    <td><?= htmlspecialchars((string) ($pe['autor'] ?? '—')) ?></td>
    <td><?= htmlspecialchars(mb_strimwidth((string) $pe['resumo'], 0, 120, '...')) ?></td>
   </tr>
  <?php endwhile; ?>
 </table>
 </div>
</section>
</main>
<?php include __DIR__ . '/includes/rodape.php'; ?>