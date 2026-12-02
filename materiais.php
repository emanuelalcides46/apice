<?php
// materiais.php - lista e busca de materiais
require_once __DIR__ . '/conexao.php';

$busca = trim($_GET['q'] ?? '');
if (mb_strlen($busca) > 50) {
    $busca = mb_substr($busca, 0, 50);
}

$sql = "SELECT id, nome, categoria, descricao, origem, reciclavel
        FROM materias";

if ($busca !== '') {
    $sql .= " WHERE nome LIKE ? OR categoria LIKE ? OR origem LIKE ?";
}
$sql .= " ORDER BY nome";

$stmt = $conexao->prepare($sql);
if ($busca !== '') {
    $like = '%' . $busca . '%';
    $stmt->bind_param("sss", $like, $like, $like);
}
$stmt->execute();
$resultado = $stmt->get_result();
$total = $resultado->num_rows;

include __DIR__ . '/includes/cabecalho.php';
?>
<style>
 .ma-tabela { width:100%; border-collapse:collapse; margin-top:14px; }
 .ma-tabela th, .ma-tabela td { padding:10px 12px; text-align:left; border-bottom:1px solid rgba(0,255,65,.25); vertical-align:top; }
 .ma-tabela th { color:#00ff41; letter-spacing:1px; font-size:13px; text-transform:uppercase; }
 .ma-tabela tr:hover td { background:rgba(0,255,65,.08); }
 .ma-nome { font-weight:bold; color:#00ff41; }
 .ma-nome a { color:#00ff41; }
 .ma-sim { color:#00ff41; }
 .ma-nao { color:#ff9b9b; }
 .ma-busca { display:flex; gap:10px; flex-wrap:wrap; margin-top:10px; }
 .ma-busca input { padding:10px; min-width:240px; background:#04140a; color:#00ff41; border:1px solid #00ff41; }
 .ma-busca button, .ma-busca a { padding:10px 18px; background:#04140a; color:#00ff41; border:1px solid #00ff41; cursor:pointer; text-decoration:none; font-family:inherit; }
 .ma-rolar { overflow-x:auto; }
</style>
<main>
<section class="pn" style="padding:20px;margin-top:20px">
 <h3>Materiais · resíduos e fontes de terras raras</h3>
 <p class="note">Dados lidos do banco de dados do ÁPICE. Clique no nome de um material para ver os detalhes.</p>

 <form class="ma-busca" method="get" action="materiais.php">
  <input type="text" name="q" maxlength="50" placeholder="Buscar por nome, categoria ou origem" value="<?= htmlspecialchars($busca) ?>">
  <button type="submit">Buscar</button>
  <?php if ($busca !== ''): ?><a href="materiais.php">Limpar</a><?php endif; ?>
 </form>

 <p class="note"><?= (int) $total ?> material(is) encontrado(s).</p>

 <div class="ma-rolar">
 <table class="ma-tabela">
  <tr><th>Nome</th><th>Categoria</th><th>Origem</th><th>Reciclável</th><th>Descrição</th></tr>
  <?php if ($total === 0): ?>
   <tr><td colspan="5">Nenhum material encontrado.</td></tr>
  <?php endif; ?>
  <?php while ($ma = $resultado->fetch_assoc()): ?>
   <tr>
    <td class="ma-nome"><a href="material_detalhe.php?id=<?= (int) $ma['id'] ?>"><?= htmlspecialchars($ma['nome']) ?></a></td>
    <td><?= htmlspecialchars($ma['categoria']) ?></td>
    <td><?= htmlspecialchars($ma['origem']) ?></td>
    <td>
     <?php if ((int) $ma['reciclavel'] === 1): ?>
      <span class="ma-sim">Sim</span>
     <?php else: ?>
      <span class="ma-nao">Não</span>
     <?php endif; ?>
    </td>
    <td><?= htmlspecialchars(mb_strimwidth((string) $ma['descricao'], 0, 120, '...')) ?></td>
   </tr>
  <?php endwhile; ?>
 </table>
 </div>
</section>
</main>
<?php include __DIR__ . '/includes/rodape.php'; ?>