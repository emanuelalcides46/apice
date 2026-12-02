<?php
// auth/login.php - entrar no ÁPICE
session_start();

// Já está logado? Manda cada tipo de usuário para o lugar certo
if (isset($_SESSION["usuario_id"])) {
    $tipo_atual = strtolower(trim($_SESSION["usuario_tipo"] ?? ""));
    if (in_array($tipo_atual, ["adm", "administrador"], true)) {
        header("Location: ../painel.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}

require_once "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    $sql = "SELECT id, nome, email, senha, tipo_usuario, status
            FROM usuarios
            WHERE email = ? LIMIT 1";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {

        if ($usuario["status"] !== "ativo") {

            $erro = "Sua conta está pendente de aprovação ou bloqueada.";

        } elseif (password_verify($senha, $usuario["senha"])) {

            session_regenerate_id(true);

            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];
            $_SESSION["usuario_tipo"] = $usuario["tipo_usuario"];

            // Administrador vai para o painel; usuário comum vai para a página inicial
            $tipo_login = strtolower(trim($usuario["tipo_usuario"]));
            if (in_array($tipo_login, ["adm", "administrador"], true)) {
                header("Location: ../painel.php");
            } else {
                header("Location: ../index.php");
            }
            exit;

        } else {

            $erro = "E-mail ou senha incorretos.";
        }

    } else {

        $erro = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Entrar | ÁPICE</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600&family=Orbitron:wght@700;900&display=swap" rel="stylesheet">
<style>
 *{box-sizing:border-box}
 body{margin:0;min-height:100vh;background:#020a04;color:#00ff41;font-family:'Rajdhani',Arial,sans-serif;font-size:18px;display:flex;align-items:center;justify-content:center;padding:20px}
 .fundo{position:fixed;inset:0;z-index:0;background:#020a04 url('../assets/img/olho-ciclo.png') center center / auto 100vh no-repeat}
 #rain{position:fixed;inset:0;z-index:1;opacity:.22;pointer-events:none}
 .caixa{position:relative;z-index:2;width:100%;max-width:420px;background:rgba(2,20,8,.88);border:1px solid #00ff41;box-shadow:0 0 28px rgba(0,255,65,.35);padding:34px 30px}
 .marca{font-family:'Orbitron',Arial,sans-serif;font-size:34px;letter-spacing:6px;margin:0 0 4px;text-align:center;text-shadow:0 0 14px #00ff41}
 .marca span{color:#35ffd8}
 .sub{text-align:center;margin:0 0 24px;color:#00c030;letter-spacing:1px}
 label{display:block;margin:14px 0 6px;color:#00c030;text-transform:uppercase;font-size:14px;letter-spacing:1px}
 input{width:100%;padding:12px;background:#04140a;color:#fff;border:1px solid #00ff41;font-family:inherit;font-size:18px;outline:none}
 input:focus{box-shadow:0 0 12px rgba(0,255,65,.6)}
 button{width:100%;margin-top:22px;padding:13px;background:transparent;color:#00ff41;border:1px solid #00ff41;font-family:'Orbitron',Arial,sans-serif;font-size:15px;letter-spacing:3px;cursor:pointer}
 button:hover{background:rgba(0,255,65,.18);box-shadow:0 0 16px rgba(0,255,65,.5)}
 .erro{border:1px solid #ff4d4d;color:#ff8080;padding:10px 14px;margin-bottom:6px}
 .links{margin-top:22px;text-align:center;line-height:1.9}
 .links a{color:#00ff41}
 .lema{text-align:center;margin:22px 0 0;color:#00a028;font-size:15px}
 @media (min-width:901px){ body{justify-content:flex-end;padding-right:7vw} }
 @media (max-width:900px){ .fundo{background-size:cover;opacity:.35} }
</style>
</head>
<body>
<div class="fundo"></div>
<canvas id="rain"></canvas>
<main class="caixa">
    <h1 class="marca">◬ ÁPI<span>CE</span></h1>
    <p class="sub">Acesse sua conta</p>

    <?php if ($erro): ?>
        <div class="erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="email">E-mail</label>
        <input type="email" name="email" id="email" required autofocus>

        <label for="senha">Senha</label>
        <input type="password" name="senha" id="senha" required>

        <button type="submit">ENTRAR</button>
    </form>

    <div class="links">
        <a href="../cadastro.php">Criar conta</a><br>
        <a href="../index.php">← Voltar ao início</a>
    </div>

    <p class="lema">Pesquisa, tecnologia e inovação.</p>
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