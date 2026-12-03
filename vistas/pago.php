<div class="tarjeta angosto"><p class="msg"><b>PAGO DE PRUEBA. No transfieras ni deposites dinero.</b></p>
<p><?= e($s['producto']) ?> · <?= (int)$s['cantidad'] ?> <?= e($s['unidad']) ?></p><p class="precio"><?= dinero($s['total']) ?></p>
<p>Productos: <?= dinero($s['total'] - $s['envio']) ?> + envío: <?= dinero($s['envio']) ?></p>
<p>Entregar a: <?= e($s['recibe']) ?> · <?= e("{$s['calle']}, {$s['colonia']}, {$s['municipio_entrega']}, CP {$s['cp']}") ?></p>
<p><?= e(METODOS[$s['metodo']]) ?><br>Referencia ficticia: <b><?= e($s['referencia']) ?></b><br>Estado: <?= e($s['estado']) ?></p>
<p><small>La disponibilidad se descuenta al confirmarse el pago. Cancelación gratuita <?= HORAS_CANCELACION_GRATIS ?> h después de pagar; luego, multa del <?= PORCENTAJE_MULTA ?>%.</small></p>
<?php if ($s['estado'] === 'por pagar'): ?><form method="post" data-confirmar="Vas a confirmar un pago SIMULADO de <?= dinero($s['total']) ?>."><?= token() ?><button class="btn">Simular pago confirmado</button></form><?php endif ?>
<p><a href="<?= url('mis_pedidos') ?>">Ver mis pedidos</a></p></div>
