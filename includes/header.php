<?php
/* includes/header.php  -  Encabezado común de páginas internas */
if (!defined('BASE_URL')) require_once __DIR__ . '/functions.php';
$U = $_SESSION['usuario'] ?? ['nombre' => 'Invitado', 'rol' => ''];
$titulo = $titulo ?? 'POS Retail';
$f = flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($titulo) ?> · POS Retail</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="layout">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <main class="content">
    <header class="topbar">
      <button id="btnMenu" class="btn-menu" aria-label="menú">&#9776;</button>
      <h1 class="page-title"><?= e($titulo) ?></h1>
      <div class="user-box">
        <span class="user-name"><?= e($U['nombre']) ?></span>
        <span class="badge badge-rol"><?= e($U['rol']) ?></span>
        <a class="btn btn-sm btn-ghost" href="<?= BASE_URL ?>modules/login/logout.php">Salir</a>
      </div>
    </header>

    <?php if ($f): ?>
      <div class="alert alert-<?= e($f['tipo']) ?>" id="flash"><?= e($f['msg']) ?></div>
    <?php endif; ?>

    <section class="page-body">
