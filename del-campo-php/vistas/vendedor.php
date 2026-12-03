<?php if ($vista === 'tienda'): ?><div class="cifras"><?php foreach ($cifras as $t => $n): ?><div class="tarjeta"><b><?= e($n) ?></b><?= e($t) ?></div><?php endforeach ?></div>
<p>Plan <?= PLANES[$usuario['plan']]['nombre'] ?> · comisión <?= PLANES[$usuario['plan']]['comision'] ?>% · <a href="<?= url('planes') ?>">ver límites y planes</a></p><?php endif ?>
<?php if ($vista === 'tienda' || $vista === 'productos'): ?><a class="btn" href="<?= url('producto') ?>">+ Agregar producto</a>
<div class="tabla"><table><tr><th>Imagen</th><th>Producto</th><th>Precio (prueba)</th><th>Disponibilidad</th><th>Acciones</th></tr>
<?php foreach ($productos as $p): ?><tr><td><img src="static/uploads/<?= e($p['foto']) ?>" alt=""></td><td><?= e($p['nombre']) ?></td><td><?= dinero($p['precio']) ?> / <?= e($p['unidad']) ?></td>
<td><?php if ($p['pausado']): ?><span class="estado pendiente">Pausado por límite del plan</span><?php elseif ($p['oculto']): ?><span class="estado rechazada">Oculto por admin</span><?php else: ?><span class="estado aceptada"><?= (int)$p['cantidad'] ?> <?= e($p['unidad']) ?></span><?php endif ?></td>
<td><div class="acciones"><a class="btn amarillo" href="<?= url('producto', ['id' => $p['id']]) ?>">✏️ Editar</a>
<form method="post" action="<?= url('baja', ['id' => $p['id']]) ?>" data-confirmar="¿Dar de baja este producto?"><?= token() ?><button class="btn rojo">🗑 Baja</button></form></div></td></tr>
<?php endforeach; if (!$productos): ?><tr><td colspan="5">Aún no tienes productos.</td></tr><?php endif ?></table></div><?php endif ?>
<?php if ($vista === 'tienda' || $vista === 'solicitudes'):
  if ($vista === 'tienda'): ?><h2>🔔 Pedidos recientes</h2><?php endif;
  foreach ($solicitudes as $s) vista('pedido', ['s' => $s, 'como' => 'vendedor']);
  if (!$solicitudes): ?><p>Aún no hay pedidos.</p><?php endif; endif ?>
<?php if ($vista === 'formulario'): ?><div class="tarjeta angosto"><form method="post" enctype="multipart/form-data"><?= token() ?>
<label>Nombre<input name="nombre" value="<?= e($p['nombre'] ?? $_POST['nombre'] ?? '') ?>" required></label>
<label>Categoría<select name="categoria"><?php foreach (CATEGORIAS as $c): ?><option<?= sel(($p['categoria'] ?? '') === $c) ?>><?= $c ?></option><?php endforeach ?></select></label>
<label>Descripción<textarea name="descripcion" required><?= e($p['descripcion'] ?? $_POST['descripcion'] ?? '') ?></textarea></label>
<label>Precio de prueba<input type="number" name="precio" step="0.01" min="0.01" value="<?= e($p['precio'] ?? '') ?>" required></label>
<label>Unidad<select name="unidad"><?php foreach (UNIDADES as $u): ?><option<?= sel(($p['unidad'] ?? '') === $u) ?>><?= $u ?></option><?php endforeach ?></select></label>
<label>Cantidad disponible de prueba<input type="number" name="cantidad" min="0" value="<?= e($p['cantidad'] ?? '') ?>" required></label>
<label>Foto<input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"<?= $p ? '' : ' required' ?>></label>
<button class="btn">Guardar producto</button></form></div><?php endif ?>
