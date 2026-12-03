<div class="tarjeta angosto"><h1>🎧 Atención al cliente</h1>
<details><summary><b>¿Cómo hago un pedido?</b></summary><p>Entra como comprador, abre un producto, elige la cantidad y completa tus datos.</p></details>
<details><summary><b>¿Se paga en la plataforma?</b></summary><p>Los pagos son simulados para la demostración: no envíes dinero.</p></details>
<details><summary><b>¿Cómo contacto al vendedor?</b></summary><p>En la página del producto encontrarás WhatsApp, teléfono y correo.</p></details>
<h2>Enviar una solicitud de ayuda</h2>
<?php if ($usuario): ?><form method="post"><?= token() ?><label>Asunto<select name="asunto"><?php foreach (ASUNTOS as $a): ?><option><?= e($a) ?></option><?php endforeach ?></select></label>
<label>Mensaje<textarea name="mensaje" maxlength="1000" required></textarea></label><button class="btn">Enviar</button></form>
<h2>Mis solicitudes de ayuda</h2><?php foreach ($tickets as $t): ?><p><b><?= e($t['asunto']) ?></b> · <span class="estado"><?= e($t['estado']) ?></span><br><?= e($t['mensaje']) ?><br><em><?= e($t['respuesta'] ?: 'En espera de respuesta.') ?></em></p><?php endforeach; if (!$tickets): ?><p>No tienes solicitudes.</p><?php endif ?>
<?php else: ?><a class="btn" href="<?= url('entrar') ?>">Inicia sesión para pedir ayuda</a><?php endif ?></div>
