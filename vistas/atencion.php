<?php foreach ($tickets as $t): ?><div class="tarjeta pedido"><div class="crece"><b><?= e($t['asunto']) ?></b> · prioridad <?= e($t['prioridad']) ?><br><?= e($t['nombre']) ?> (<?= e($t['rol']) ?>) · <?= e($t['correo']) ?><br><?= e($t['mensaje']) ?></div>
<form class="crece" method="post" action="<?= url('atender', ['id' => $t['id']]) ?>"><?= token() ?><textarea name="respuesta" placeholder="Respuesta" maxlength="1000"><?= e($t['respuesta']) ?></textarea>
<select name="estado"><?php foreach (['abierto', 'en proceso', 'resuelto'] as $x): ?><option<?= sel($x === $t['estado']) ?>><?= $x ?></option><?php endforeach ?></select><button class="btn">Guardar</button></form></div>
<?php endforeach; if (!$tickets): ?><p>No hay solicitudes de ayuda.</p><?php endif ?>
