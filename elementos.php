<?php
// elementos.php - lista e busca de elementos químicos
require_once __DIR__ . '/conexao.php';

$busca = trim($_GET['q'] ?? '');
if (mb_strlen($busca) > 50) {
    $busca = mb_substr($busca, 0, 50);
}

$sql = "SELECT id, nome, simbolo, numero_atomico, massa_atomica, grupo
        FROM elementos";

if ($busca !== '') {
    $sql .= " WHERE nome LIKE ? OR simbolo LIKE ? OR grupo LIKE ?";
}
$sql .= " ORDER BY numero_atomico";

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
 .el-tabela { width:100%; border-collapse:collapse; margin-top:14px; }
 .el-tabela th, .el-tabela td { padding:10px 12px; text-align:left; border-bottom:1px solid rgba(0,255,65,.25); }
 .el-tabela th { color:#00ff41; letter-spacing:1px; font-size:13px; text-transform:uppercase; }
 .el-tabela tr:hover td { background:rgba(0,255,65,.08); }
 .el-simbolo { font-weight:bold; font-size:20px; color:#00ff41; }
 .el-busca { display:flex; gap:10px; flex-wrap:wrap; margin-top:10px; }
 .el-busca input { padding:10px; min-width:240px; background:#04140a; color:#00ff41; border:1px solid #00ff41; }
 .el-busca button, .el-busca a { padding:10px 18px; background:#04140a; color:#00ff41; border:1px solid #00ff41; cursor:pointer; text-decoration:none; font-family:inherit; }
 .el-rolar { overflow-x:auto; }
</style>
<main>
<section class="pn" style="padding:20px;margin-top:20px">
 <h3>Elementos químicos · terras raras cadastradas</h3>
 <p class="note">Dados lidos do banco de dados do ÁPICE.</p>

 <form class="el-busca" method="get" action="elementos.php">
  <input type="text" name="q" maxlength="50" placeholder="Buscar por nome, símbolo ou grupo" value="<?= htmlspecialchars($busca) ?>">
  <button type="submit">Buscar</button>
  <?php if ($busca !== ''): ?><a href="elementos.php">Limpar</a><?php endif; ?>
 </form>

 <p class="note"><?= (int) $total ?> elemento(s) encontrado(s).</p>

 <div class="el-rolar">
 <table class="el-tabela">
  <tr><th>Símbolo</th><th>Nome</th><th>Nº atômico</th><th>Massa atômica</th><th>Grupo</th></tr>
  <?php if ($total === 0): ?>
   <tr><td colspan="5">Nenhum elemento encontrado.</td></tr>
  <?php endif; ?>
  <?php while ($el = $resultado->fetch_assoc()): ?>
   <tr>
    <td class="el-simbolo"><?= htmlspecialchars($el['simbolo']) ?></td>
    <td><?= htmlspecialchars($el['nome']) ?></td>
    <td><?= (int) $el['numero_atomico'] ?></td>
    <td><?= number_format((float) $el['massa_atomica'], 3, ',', '.') ?></td>
    <td><?= htmlspecialchars($el['grupo']) ?></td>
   </tr>
  <?php endwhile; ?>
 </table>
 </div>
</section>
</main>
<?php include __DIR__ . '/includes/rodape.php'; ?>