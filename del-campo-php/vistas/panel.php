<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($titulo) ?> · Del Campo al Mercado</title><link rel="stylesheet" href="static/estilo.css"></head><body>
<?php $menus = [
 'admin' => ['admin' => '📊 Resumen', 'admin_usuarios' => '👥 Usuarios', 'admin_productos' => '📦 Productos', 'admin_solicitudes' => '📋 Pedidos', 'atencion' => '🎧 Atención', 'perfil' => '👤 Mi perfil'],
 'vendedor' => ['tienda' => '🏪 Mi tienda', 'mis_productos' => '📦 Mis productos', 'recibidas' => '📋 Pedidos', 'planes' => '⭐ Mi plan', 'ayuda' => '🎧 Ayuda', 'perfil' => '👤 Mi perfil'],
 'comprador' => ['mis_pedidos' => '🛒 Mis pedidos', 'catalogo' => '🧺 Catálogo', 'ayuda' => '🎧 Ayuda', 'perfil' => '👤 Mi perfil']]; ?>
<div class="panel"><aside><a class="marca" href="index.php"><img src="static/img/logo.jpg" alt="">Del Campo<br>al Mercado</a>
 <?php foreach ($menus[$usuario['rol']] as $r => $t): ?><a class="<?= $ruta === $r ? 'on' : '' ?>" href="<?= url($r) ?>"><?= $t ?></a><?php endforeach ?>
 <form method="post" action="<?= url('salir') ?>"><?= token() ?><button>↩ Cerrar sesión</button></form></aside>
<main><div class="titulo"><h1><?= e($titulo) ?></h1><span>👤 <?= e($usuario['nombre']) ?></span></div>
<?php vista('avisos') ?><?= $contenido ?></main></div>
<?php vista('confirmar') ?></body></html>
