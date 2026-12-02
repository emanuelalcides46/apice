<?php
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

require_once "conexao.php";

// Código secreto (token CSRF): criado uma vez por sessão
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Quando o administrador clica em um botão de ação
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token_enviado = $_POST["csrf_token"] ?? "";
    $acao = $_POST["acao"] ?? "";
    $id_alvo = (int) ($_POST["id"] ?? 0);

    // 1) Confere o token. Se estiver errado, nada é alterado.
    if (!hash_equals($_SESSION["csrf_token"], $token_enviado)) {
        http_response_code(403);
        exit("Requisição inválida.");
    }

    // 2) Aprovar: só muda quem está pendente
    if ($acao === "aprovar" && $id_alvo > 0) {
        $stmt = $conexao->prepare(
            "UPDATE usuarios SET status = 'ativo' WHERE id = ? AND status = 'pendente'"
        );
        $stmt->bind_param("i", $id_alvo);
        $stmt->execute();
        $stmt->close();

        header("Location: usuarios.php?msg=aprovado");
        exit;
    }

    // 3) Bloquear: só muda quem está ativo, e nunca a própria conta do administrador
    if ($acao === "bloquear" && $id_alvo > 0 && $id_alvo !== (int) $_SESSION["usuario_id"]) {
        $stmt = $conexao->prepare(
            "UPDATE usuarios SET status = 'bloqueado' WHERE id = ? AND status = 'ativo'"
        );
        $stmt->bind_param("i", $id_alvo);
        $stmt->execute();
        $stmt->close();

        header("Location: usuarios.php?msg=bloqueado");
        exit;
    }

    // 4) Reativar: só muda quem está bloqueado
    if ($acao === "reativar" && $id_alvo > 0) {
        $stmt = $conexao->prepare(
            "UPDATE usuarios SET status = 'ativo' WHERE id = ? AND status = 'bloqueado'"
        );
        $stmt->bind_param("i", $id_alvo);
        $stmt->execute();
        $stmt->close();

        header("Location: usuarios.php?msg=reativado");
        exit;
    }

    header("Location: usuarios.php");
    exit;
}

// Mensagem de sucesso (só aceita valores conhecidos)
$mensagem = "";
if (($_GET["msg"] ?? "") === "aprovado") {
    $mensagem = "Usuário aprovado com sucesso.";
}
if (($_GET["msg"] ?? "") === "bloqueado") {
    $mensagem = "Usuário bloqueado com sucesso.";
}
if (($_GET["msg"] ?? "") === "reativado") {
    $mensagem = "Usuário reativado com sucesso.";
}

$sql = "SELECT id, nome, email, tipo_usuario, status FROM usuarios ORDER BY id DESC";
$resultado = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários | ÁPICE</title>
    <link rel="stylesheet" href="assets/css/apice.css">
</head>
<body>

    <h1>Gerenciamento de usuários</h1>

    <p>Usuários cadastrados no sistema ÁPICE.</p>

    <?php if ($mensagem !== ""): ?>
        <p><strong><?= htmlspecialchars($mensagem) ?></strong></p>
    <?php endif; ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Tipo de usuário</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>

        <?php while ($usuario = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($usuario["id"]) ?></td>
                <td><?= htmlspecialchars($usuario["nome"]) ?></td>
                <td><?= htmlspecialchars($usuario["email"]) ?></td>
                <td><?= htmlspecialchars($usuario["tipo_usuario"]) ?></td>
                <td><?= htmlspecialchars($usuario["status"]) ?></td>
                <td>
                    <?php if (strtolower($usuario["status"]) === "pendente"): ?>
                        <form method="post" action="usuarios.php">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                            <input type="hidden" name="acao" value="aprovar">
                            <input type="hidden" name="id" value="<?= (int) $usuario["id"] ?>">
                            <button type="submit">Aprovar</button>
                        </form>
                    <?php elseif (strtolower($usuario["status"]) === "ativo" && (int) $usuario["id"] !== (int) $_SESSION["usuario_id"]): ?>
                        <form method="post" action="usuarios.php">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                            <input type="hidden" name="acao" value="bloquear">
                            <input type="hidden" name="id" value="<?= (int) $usuario["id"] ?>">
                            <button type="submit">Bloquear</button>
                        </form>
                    <?php elseif (strtolower($usuario["status"]) === "bloqueado"): ?>
                        <form method="post" action="usuarios.php">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                            <input type="hidden" name="acao" value="reativar">
                            <input type="hidden" name="id" value="<?= (int) $usuario["id"] ?>">
                            <button type="submit">Reativar</button>
                        </form>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>

    </table>

    <p><a href="painel.php">Voltar ao painel</a></p>

</body>
</html>