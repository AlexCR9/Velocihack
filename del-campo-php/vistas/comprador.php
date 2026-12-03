<a class="btn" href="<?= url('catalogo') ?>">+ Hacer un pedido</a>
<?php foreach ($solicitudes as $s) vista('pedido', ['s' => $s, 'como' => 'comprador']); if (!$solicitudes): ?><p>Aún no tienes pedidos.</p><?php endif ?>
<div class="tarjeta nota"><b>Reglas (pagos simulados)</b><br>Tienes <?= HORAS_PARA_PAGAR ?> horas para pagar. Cancelar es gratis antes de pagar y hasta <?= HORAS_CANCELACION_GRATIS ?> horas después del pago; luego hay una multa del <?= PORCENTAJE_MULTA ?>%. Un pedido enviado ya no se puede cancelar.</div>
