<?php
// material_detalhe.php - detalhes de um material e seus elementos
require_once __DIR__ . '/conexao.php';

$id = (int) ($_GET['id'] ?? 0);
$material = null;
$composicao = null;

if ($id > 0) {
    $stmt = $conexao->prepare(
        "SELECT id, nome, categoria, descricao, origem, reciclavel
         FROM materias WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $material = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($material) {
        $stmt = $conexao->prepare(
            "SELECT e.nome, e.simbolo, e.numero_atomico,
                    c.concentracao, c.unidade, c.observacao
             FROM composicoes c
             JOIN elementos e ON e.id = c.elemento_id
             WHERE c.material_id = ?
             ORDER BY c.concentracao DESC"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $composicao = $stmt->get_result();
    }
}

if (!$material) {
    http_response_code(404);
}

include __DIR__ . '/includes/cabecalho.php';
?>
<style>
 .md-tabela { width:100%; border-collapse:collapse; margin-top:14px; }
 .md-tabela th, .md-tabela td { padding:10px 12px; text-align:left; border-bottom:1px solid rgba(0,255,65,.25); vertical-align:top; }
 .md-tabela th { color:#00ff41; letter-spacing:1px; font-size:13px; text-transform:uppercase; }
 .md-simbolo { font-weight:bold; font-size:20px; color:#00ff41; }
 .md-dados { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:14px; margin-top:14px; }
 .md-dados div { border:1px solid rgba(0,255,65,.35); padding:12px; }
 .md-dados small { display:block; color:#00c030; margin-bottom:4px; text-transform:uppercase; letter-spacing:1px; }
 .md-voltar { display:inline-block; margin-top:16px; padding:10px 18px; background:#04140a; color:#00ff41; border:1px solid #00ff41; text-decoration:none; }
 .md-rolar { overflow-x:auto; }
</style>
<main>
<section class="pn" style="padding:20px;margin-top:20px">
<?php if (!$material): ?>
 <h3>Material não encontrado</h3>
 <p class="note">Esse material não existe ou o endereço está incorreto.</p>
<?php else: ?>
 <h3><?= htmlspecialchars($material['nome']) ?></h3>
 <p class="note">Detalhes lidos do banco de dados do ÁPICE.</p>

 <div class="md-dados">
  <div><small>Categoria</small><?= htmlspecialchars($material['categoria']) ?></div>
  <div><small>Origem</small><?= htmlspecialchars($material['origem']) ?></div>
  <div><small>Reciclável</small><?= ((int) $material['reciclavel'] === 1) ? 'Sim' : 'Não' ?></div>
 </div>

 <h3 style="margin-top:20px">Descrição</h3>
 <p><?= nl2br(htmlspecialchars((string) $material['descricao'])) ?></p>

 <h3 style="margin-top:20px">Elementos que compõem este material</h3>
 <div class="md-rolar">
 <table class="md-tabela">
  <tr><th>Símbolo</th><th>Elemento</th><th>Nº atômico</th><th>Concentração</th><th>Observação</th></tr>
  <?php if ($composicao->num_rows === 0): ?>
   <tr><td colspan="5">Nenhuma composição cadastrada para este material.</td></tr>
  <?php endif; ?>
  <?php while ($c = $composicao->fetch_assoc()): ?>
   <tr>
    <td class="md-simbolo"><?= htmlspecialchars($c['simbolo']) ?></td>
    <td><?= htmlspecialchars($c['nome']) ?></td>
    <td><?= (int) $c['numero_atomico'] ?></td>
    <td><?= number_format((float) $c['concentracao'], 3, ',', '.') ?> <?= htmlspecialchars((string) $c['unidade']) ?></td>
    <td><?= htmlspecialchars((string) $c['observacao']) ?></td>
   </tr>
  <?php endwhile; ?>
 </table>
 </div>
<?php endif; ?>
 <a class="md-voltar" href="materiais.php">← Voltar para Materiais</a>
</section>
</main>
<?php include __DIR__ . '/includes/rodape.php'; ?>