<p class="msg"><b>PAGOS DE PRUEBA. No transfieras ni deposites dinero.</b></p>
<p>Plan actual: <b><?= PLANES[$usuario['plan']]['nombre'] ?></b><?= $usuario['plan_hasta'] ? ' · vence el ' . e(substr($usuario['plan_hasta'], 0, 10)) : '' ?></p>
<div class="cifras"><?php foreach (PLANES as $clave => $p): ?><div class="tarjeta"><h2><?= $p['nombre'] ?></h2>
<p class="precio"><?= $p['precio'] ? '$' . $p['precio'] . ' al mes' : 'Gratis' ?></p>
<p>Comisión por venta: <?= $p['comision'] ?>%<br>Publicaciones: <?= $p['publicaciones'] ?? 'ilimitadas' ?><br><?php foreach ($p['limites'] as $u => $l): ?><?= $u ?>: <?= $l ?? 'ilimitado' ?><br><?php endforeach ?></p>
<?php if ($clave !== 'gratis'): ?><form method="post" action="<?= url('contratar', ['plan' => $clave]) ?>" data-confirmar="Vas a simular el pago de $<?= $p['precio'] ?> por 30 días del plan <?= $p['nombre'] ?>.<?= !in_array($usuario['plan'], ['gratis', $clave], true) ? ' Reemplaza tu plan actual y se pierden los días restantes.' : '' ?>"><?= token() ?>
<label>Forma de pago<select name="metodo"><?php foreach (METODOS as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach ?></select></label>
<button class="btn"><?= $usuario['plan'] === $clave ? 'Renovar' : 'Contratar' ?> (simulado)</button></form>
<?php elseif ($usuario['plan'] !== 'gratis'): ?><form method="post" action="<?= url('contratar', ['plan' => 'gratis']) ?>" data-confirmar="Cambiarás al plan Gratuito. Se perderán los días restantes y se pausarán las publicaciones que excedan los límites."><?= token() ?><button class="btn borde">Cambiar a Gratuito</button></form><?php endif ?></div><?php endforeach ?></div>
<h2>Pagos de suscripción (prueba)</h2><?php foreach ($pagos as $x): ?><p><?= e(substr($x['fecha'], 0, 10)) ?> · <?= PLANES[$x['plan']]['nombre'] ?> · <?= dinero($x['monto']) ?> · <?= e($x['referencia']) ?></p><?php endforeach; if (!$pagos): ?><p>Sin pagos.</p><?php endif ?>
