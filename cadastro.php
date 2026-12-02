<?php
// cadastro.php - cadastro de usuário do ÁPICE
session_start();
require_once "conexao.php";

// Código secreto (token CSRF)
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$erro = "";
$sucesso = false;
$nome = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token_enviado = $_POST["csrf_token"] ?? "";
    $nome = trim($_POST["nome"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $senha = $_POST["senha"] ?? "";
    $confirmar = $_POST["confirmar"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token_enviado)) {
        $erro = "Requisição inválida. Recarregue a página e tente de novo.";
    } elseif ($nome === "" || mb_strlen($nome) > 100) {
        $erro = "Informe um nome com até 100 caracteres.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $erro = "Informe um e-mail válido.";
    } elseif (strlen($senha) < 8) {
        $erro = "A senha precisa ter pelo menos 8 caracteres.";
    } elseif ($senha !== $confirmar) {
        $erro = "As senhas não são iguais.";
    } else {
        try {
            // Confere se o e-mail já existe
            $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            $existe = $stmt->num_rows > 0;
            $stmt->close();

            if ($existe) {
                $erro = "Este e-mail já está cadastrado.";
            } else {
                // Tipo e status são definidos AQUI, nunca pelo formulário
                $tipo_novo = "usuario";
                $status_novo = "pendente";
                $hash = password_hash($senha, PASSWORD_DEFAULT);

                $stmt = $conexao->prepare(
                    "INSERT INTO usuarios (nome, email, senha, tipo_usuario, data_cadastro, status)
                     VALUES (?, ?, ?, ?, NOW(), ?)"
                );
                $stmt->bind_param("sssss", $nome, $email, $hash, $tipo_novo, $status_novo);
                $stmt->execute();
                $stmt->close();

                $sucesso = true;
                $nome = "";
                $email = "";
            }
        } catch (Throwable $e) {
            $erro = "Não foi possível concluir o cadastro agora. Tente novamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cadastro | ÁPICE</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600&family=Orbitron:wght@700;900&display=swap" rel="stylesheet">
<style>
 *{box-sizing:border-box}
 body{margin:0;min-height:100vh;background:#020a04;color:#00ff41;font-family:'Rajdhani',Arial,sans-serif;font-size:18px;display:flex;align-items:center;justify-content:center;padding:20px}
 .fundo{position:fixed;inset:0;z-index:0;background:#020a04 url('assets/img/olho-ciclo.png') center center / auto 100vh no-repeat}
 #rain{position:fixed;inset:0;z-index:1;opacity:.22;pointer-events:none}
 .caixa{position:relative;z-index:2;width:100%;max-width:440px;background:rgba(2,20,8,.88);border:1px solid #00ff41;box-shadow:0 0 28px rgba(0,255,65,.35);padding:30px}
 .marca{font-family:'Orbitron',Arial,sans-serif;font-size:32px;letter-spacing:6px;margin:0 0 4px;text-align:center;text-shadow:0 0 14px #00ff41}
 .marca span{color:#35ffd8}
 .sub{text-align:center;margin:0 0 18px;color:#00c030;letter-spacing:1px}
 label{display:block;margin:12px 0 6px;color:#00c030;text-transform:uppercase;font-size:14px;letter-spacing:1px}
 input{width:100%;padding:11px;background:#04140a;color:#fff;border:1px solid #00ff41;font-family:inherit;font-size:18px;outline:none}
 input:focus{box-shadow:0 0 12px rgba(0,255,65,.6)}
 button{width:100%;margin-top:20px;padding:13px;background:transparent;color:#00ff41;border:1px solid #00ff41;font-family:'Orbitron',Arial,sans-serif;font-size:15px;letter-spacing:3px;cursor:pointer}
 button:hover{background:rgba(0,255,65,.18);box-shadow:0 0 16px rgba(0,255,65,.5)}
 .erro{border:1px solid #ff4d4d;color:#ff8080;padding:10px 14px;margin-bottom:6px}
 .ok{border:1px solid #00ff41;color:#00ff41;padding:12px 14px;margin-bottom:6px}
 .dica{color:#00a028;font-size:14px;margin-top:4px}
 .links{margin-top:20px;text-align:center;line-height:1.9}
 .links a{color:#00ff41}
 @media (min-width:901px){ body{justify-content:flex-end;padding-right:7vw} }
 @media (max-width:900px){ .fundo{background-size:cover;opacity:.35} }
</style>
</head>
<body>
<div class="fundo"></div>
<canvas id="rain"></canvas>
<main class="caixa">
    <h1 class="marca">◬ ÁPI<span>CE</span></h1>
    <p class="sub">Criar conta</p>

    <?php if ($sucesso): ?>
        <div class="ok"><strong>Cadastro recebido!</strong> Aguarde a aprovação do administrador para entrar.</div>
        <div class="links">
            <a href="auth/login.php">Ir para o login</a><br>
            <a href="index.php">← Voltar ao início</a>
        </div>
    <?php else: ?>

        <?php if ($erro !== ""): ?>
            <div class="erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="post" action="cadastro.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" maxlength="100" required value="<?= htmlspecialchars($nome) ?>">

            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" maxlength="150" required value="<?= htmlspecialchars($email) ?>">

            <label for="senha">Senha</label>
            <input type="password" name="senha" id="senha" minlength="8" required>
            <div class="dica">Mínimo de 8 caracteres.</div>

            <label for="confirmar">Confirmar senha</label>
            <input type="password" name="confirmar" id="confirmar" minlength="8" required>

            <button type="submit">CADASTRAR</button>
        </form>

        <div class="links">
            <a href="auth/login.php">Já tenho conta</a><br>
            <a href="index.php">← Voltar ao início</a>
        </div>

    <?php endif; ?>
</main>
<script>
(function(){
  var c=document.getElementById('rain'),x=c.getContext('2d'),fs=16,cols,drops;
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
</script>
</body>
</html>