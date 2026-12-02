<?php
// includes/cabecalho.php - topo, menu superior e menu lateral do ÁPICE
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$logado = isset($_SESSION["usuario_id"]);
$tipo_menu = strtolower(trim($_SESSION["usuario_tipo"] ?? ""));
$eh_admin_menu = $logado && in_array($tipo_menu, ["adm", "administrador"], true);
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>ÁPICE · Sistema de Pesquisa de Terras Raras e Minerais Críticos</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Rajdhani:wght@500;600&family=Orbitron:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/apice.css">
</head>
<body>
<div id="boot"><p>› INICIALIZANDO ÁPICE v1.0</p><p style="animation-delay:.6s">› CARREGANDO BASE DE TERRAS RARAS ... OK</p><p style="animation-delay:1.2s">› CALIBRANDO SIMULADOR DE PROCESSO ... OK</p><p style="animation-delay:1.8s">› ATIVANDO MÓDULO DE DÚVIDAS ... OK</p><p style="animation-delay:2.4s">› SISTEMA ONLINE</p></div>
<canvas id="rain"></canvas>
<canvas id="city"></canvas>
<canvas id="gl"></canvas>
<header class="top"><a class="brand" href="index.php#hero">◬ ÁPI<b>CE</b></a>
<nav><?php if ($eh_admin_menu): ?><a href="painel.php">Painel</a><a href="usuarios.php">Usuários</a><?php endif; ?></nav>
<select id="mnav" class="mn" aria-label="Ir para a seção"><option value="hero">Início</option><option value="dados">Dados</option><option value="processo">Processo</option><option value="elementos">Biblioteca</option><option value="assistente">Dúvidas</option><option value="brasil">Brasil</option><option value="pitch">Pitch</option><option value="simulador">Calculadora</option><option value="economico">Economia</option><option value="integracao">Integração</option><option value="equipe">Equipe</option></select><div class="op"><?php if ($logado): ?><a href="auth/logout.php" style="color:#00ff41;border:1px solid #00ff41;padding:6px 14px;font-size:14px;letter-spacing:1px;text-decoration:none">Sair</a><?php else: ?><a href="auth/login.php" style="color:#00ff41;border:1px solid #00ff41;padding:6px 14px;font-size:14px;letter-spacing:1px;text-decoration:none">Entrar</a><?php endif; ?></div></header>
<aside class="side">
<a href="index.php#hero" class="on"><i>⌂</i><span>Início<small>Visão geral</small></span></a>
<a href="index.php#dados"><i>▦</i><span>Dados<small>Indicadores do projeto</small></span></a>
<a href="index.php#processo"><i>↻</i><span>Processo<small>Planta de reciclagem</small></span></a>
<a href="index.php#elementos"><i>◈</i><span>Biblioteca<small>Terras raras e aplicações</small></span></a>
<a href="pesquisas.php"><i>⌕</i><span>Pesquisas<small>Estudos e comentários</small></span></a>
<a href="index.php#assistente"><i>◉</i><span>Dúvidas<small>Perguntas e respostas</small></span></a>
<a href="index.php#brasil"><i>⬡</i><span>Brasil<small>Contexto e plano</small></span></a>
<a href="index.php#pitch"><i>◆</i><span>Pitch<small>Cadeia e impacto</small></span></a>
<a href="index.php#integracao"><i>⛓</i><span>Integração<small>As 5 disciplinas</small></span></a>
<a href="index.php#simulador"><i>≋</i><span>Calculadora<small>Balanço de massa</small></span></a>
<div class="net">Status da rede<br><span>Conectado ●</span><i class="gl"></i>Rastreabilidade ativa<br>Projeto acadêmico · v1.0</div>
</aside>