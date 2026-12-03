<?php if ($portada): ?><section class="portada" style="--foto:url('img/portada.jpg')">
<h1>Del Campo<br>al Mercado</h1><p>Conectando productores locales<br>con compradores</p><a class="btn" href="#productos">Explorar productos →</a></section><?php endif ?>
<div class="catalogo" id="productos">
 <form class="tarjeta filtros" action="index.php"><input type="hidden" name="r" value="catalogo"><h2>Filtros</h2>
  <label>Buscar<input name="q" value="<?= e($q) ?>" placeholder="Buscar productos..."></label>
  <label>Categoría<select name="categoria"><option value="">Todas</option><?php foreach (CATEGORIAS as $c): ?><option<?= sel($c === $categoria) ?>><?= e($c) ?></option><?php endforeach ?></select></label>
  <label>Ordenar<select name="orden"><option value="">Más recientes</option><option value="menor"<?= sel($orden === 'menor') ?>>Menor precio</option><option value="mayor"<?= sel($orden === 'mayor') ?>>Mayor precio</option></select></label>
  <label>Producto<select name="producto"><option value="">Todos los productos</option><?php foreach ($nombres as $n): ?><option<?= sel($n['nombre'] === $producto) ?>><?= e($n['nombre']) ?></option><?php endforeach ?></select></label>
  <label>Municipio<select name="municipio"><option value="">Todos los municipios</option><?php foreach ($municipios as $m): ?><option<?= sel($m['municipio'] === $municipio) ?>><?= e($m['municipio']) ?></option><?php endforeach ?></select></label>
  <button class="btn">Aplicar filtros</button> <a href="<?= url('catalogo') ?>">Limpiar</a></form>
 <div class="rejilla"><?php foreach ($productos as $p): ?>
  <article class="tarjeta"><div class="foto"><img src="static/uploads/<?= e($p['foto']) ?>" alt="<?= e($p['nombre']) ?>"><span>Prueba</span></div>
   <h3><a href="<?= url('detalle', ['id' => $p['id']]) ?>"><?= e($p['nombre']) ?></a></h3><small><?= e($p['municipio']) ?> · <?= e($p['vendedor']) ?></small>
   <p class="precio"><?= dinero($p['precio']) ?> / <?= e($p['unidad']) ?></p><small><?= e($p['descripcion']) ?><br>Disponible (prueba): <?= (int)$p['cantidad'] ?> <?= e($p['unidad']) ?></small>
   <a class="btn" href="<?= url('detalle', ['id' => $p['id']]) ?>">Ver producto y contactar</a></article>
 <?php endforeach; if (!$productos): ?><p>No se encontraron productos.</p><?php endif ?></div></div>
