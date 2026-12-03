<div class="tarjeta angosto"><h1>Completa tu pedido</h1>
<p><b><?= e($p['nombre']) ?></b> · <?= dinero($p['precio']) ?> / <?= e($p['unidad']) ?> (prueba) · envío $<?= ENVIO ?></p>
<form method="post" action="<?= url('solicitar', ['id' => $p['id']]) ?>" data-confirmar="¿Confirmas tu pedido con estos datos? Al total se suman $<?= ENVIO ?> de envío."><?= token() ?>
<label>Cantidad (<?= e($p['unidad']) ?>)<input type="number" name="cantidad" min="1" max="<?= (int)$p['cantidad'] ?>" value="<?= e($datos['cantidad'] ?? 1) ?>" required></label>
<h2>Datos de contacto</h2>
<?php foreach (['recibe' => ['Nombre de quien recibe', 'text'], 'tel_entrega' => ['Teléfono (10 dígitos)', 'tel'], 'correo_entrega' => ['Correo', 'email']] as $n => [$t, $tipo]): ?>
<label><?= $t ?><input type="<?= $tipo ?>" name="<?= $n ?>" value="<?= e($datos[$n] ?? '') ?>" maxlength="200" required></label><?php endforeach ?>
<h2>Dirección de entrega</h2>
<?php foreach (['calle' => 'Calle y número', 'colonia' => 'Colonia o localidad', 'municipio_entrega' => 'Municipio', 'estado_entrega' => 'Estado', 'cp' => 'Código postal'] as $n => $t): ?>
<label><?= $t ?><input name="<?= $n ?>" value="<?= e($datos[$n] ?? '') ?>" maxlength="200" required></label><?php endforeach ?>
<label>Referencias (opcional)<textarea name="referencias" maxlength="200"><?= e($datos['referencias'] ?? '') ?></textarea></label>
<h2>Pago (simulado)</h2>
<label>Forma de pago<select name="metodo"><?php foreach (METODOS as $k => $v): ?><option value="<?= $k ?>"<?= sel(($datos['metodo'] ?? '') === $k) ?>><?= $v ?></option><?php endforeach ?></select></label>
<label>Mensaje para el vendedor (opcional)<textarea name="mensaje"><?= e($datos['mensaje'] ?? '') ?></textarea></label>
<button class="btn">Continuar al pago</button></form></div>
