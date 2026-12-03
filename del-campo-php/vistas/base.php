<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Del Campo al Mercado</title><link rel="stylesheet" href="static/estilo.css"></head><body>
<header><a class="marca" href="index.php"><img src="static/img/logo.jpg" alt="">Del Campo<br>al Mercado</a>
 <nav><?php foreach (['inicio' => '🏠 Inicio', 'catalogo' => '🧺 Catálogo', 'acerca' => 'ℹ️ Acerca de', 'ayuda' => '🎧 Ayuda'] as $r => $t): ?>
  <a class="<?= $ruta === $r ? 'on' : '' ?>" href="<?= url($r) ?>"><?= $t ?></a><?php endforeach ?></nav>
 <a class="btn borde" href="<?= url($usuario ? 'panel' : 'entrar') ?>">👤 <?= $usuario ? 'Mi panel' : 'Iniciar sesión' ?></a></header>
<?php vista('avisos') ?>
<?= $contenido ?>
<?php vista('confirmar') ?></body></html>
