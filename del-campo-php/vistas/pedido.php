<?php // Tarjeta de un pedido. Variables: $s, $como (admin, vendedor o comprador)
$entrega = $s['calle'] !== '' && ($como !== 'vendedor' || in_array($s['estado'], ['pagado', 'enviado', 'entregado'], true));
$anulado = in_array($s['estado'], ['cancelado', 'vencido'], true); ?>
<div class="tarjeta pedido"><img src="static/uploads/<?= e($s['foto']) ?>" alt="">
 <div class="crece"><b><?= e($s['producto']) ?></b> · Pedido #<?= (int)$s['id'] ?><br>
  <?= (int)$s['cantidad'] ?> <?= e($s['unidad']) ?> · Total <?= dinero($s['total']) ?> (envío $<?= (int)$s['envio'] ?>, prueba) · <?= e(substr($s['fecha'], 0, 16)) ?><br>
  <?= $s['metodo'] === 'transferencia' ? 'Transferencia' : 'Depósito en tienda' ?> · <?= e($s['referencia']) ?><br>
  <?php if ($como !== 'vendedor'): ?>Vendedor: <?= e($s['vendedor']) ?> · <?= e($s['vendedor_correo']) ?> <?= e($s['vendedor_tel']) ?><?php if ($s['vendedor_wa']): ?> · <a href="https://wa.me/52<?= e($s['vendedor_wa']) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif ?><br><?php endif ?>
  <?php if ($como !== 'comprador'): ?>Comprador: <?= e($s['comprador']) ?> · <?= e($s['comprador_correo']) ?> <?= e($s['comprador_tel']) ?><br><?php endif ?>
  <?php if ($entrega): ?>Entregar a: <?= e($s['recibe']) ?> · <?= e($s['tel_entrega']) ?> · <?= e($s['correo_entrega']) ?><br><?= e("{$s['calle']}, {$s['colonia']}, {$s['municipio_entrega']}, {$s['estado_entrega']}, CP {$s['cp']}") ?><?= $s['referencias'] !== '' ? ' (' . e($s['referencias']) . ')' : '' ?><br><?php endif ?>
  <?php if ($como !== 'comprador'): ?>Comisión (<?= $anulado ? 'no se cobra' : dinero($s['comision']) ?>) · Vendedor recibe <?= dinero($anulado ? 0 : $s['total'] - $s['envio'] - $s['comision']) ?><br><?php endif ?>
  <?php if ($s['mensaje'] !== ''): ?><em>“<?= e($s['mensaje']) ?>”</em><br><?php endif ?>
  <?php if ($s['estado'] === 'cancelado' && ($s['reembolso'] || $s['multa'])): ?>Multa: <?= dinero($s['multa']) ?> · Reembolso simulado: <?= dinero($s['reembolso']) ?><?php endif ?></div>
 <span class="estado <?= e(str_replace(' ', '-', $s['estado'])) ?>"><?= e(ucfirst($s['estado'])) ?></span>
 <?php $abierto = in_array($s['estado'], ['por pagar', 'pagado'], true);
 if ($como === 'vendedor'):
   if ($s['estado'] === 'pagado'): ?><form method="post" action="<?= url('gestionar', ['id' => $s['id'], 'accion' => 'enviar']) ?>"><?= token() ?><button class="btn">Marcar enviado</button></form><?php endif;
   if ($abierto): ?><form method="post" action="<?= url('gestionar', ['id' => $s['id'], 'accion' => 'cancelar']) ?>" data-confirmar="¿Cancelar este pedido?"><?= token() ?><button class="btn rojo">Cancelar</button></form><?php endif;
 elseif ($como === 'comprador'):
   if ($s['estado'] === 'por pagar'): ?><a class="btn" href="<?= url('pago', ['id' => $s['id']]) ?>">Ir a pagar</a><?php endif;
   if ($s['estado'] === 'enviado'): ?><form method="post" action="<?= url('recibido', ['id' => $s['id']]) ?>"><?= token() ?><button class="btn">Ya lo recibí</button></form><?php endif;
   if ($abierto): $m = multa_actual($s); ?><form method="post" action="<?= url('cancelar', ['id' => $s['id']]) ?>" data-confirmar="<?= $m ? 'Se aplicará una multa de ' . dinero($m) : 'Cancelación gratuita' ?>. ¿Cancelar el pedido?"><?= token() ?><input type="hidden" name="multa" value="<?= $m ?>"><button class="btn rojo"><?= $m ? 'Cancelar (multa ' . dinero($m) . ')' : 'Cancelar gratis' ?></button></form><?php endif;
 endif ?></div>
