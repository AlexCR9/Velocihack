<div class="detalle">
 <div class="tarjeta"><img class="grande" src="static/uploads/<?= e($p['foto']) ?>" alt="<?= e($p['nombre']) ?>"><h2>Descripción</h2><p><?= e($p['descripcion']) ?></p></div>
 <div class="tarjeta"><small><?= e($p['categoria']) ?> · <?= e($p['municipio']) ?></small><h1><?= e($p['nombre']) ?></h1>
  <p class="precio"><?= dinero($p['precio']) ?> / <?= e($p['unidad']) ?> (prueba)</p><p>Disponible (prueba): <?= (int)$p['cantidad'] ?> <?= e($p['unidad']) ?></p>
  <?php if ($usuario && $usuario['rol'] === 'comprador' && $p['cantidad']): ?><form action="index.php"><input type="hidden" name="r" value="comprar"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
   <label>Cantidad<input type="number" name="cantidad" value="1" min="1" max="<?= (int)$p['cantidad'] ?>" required></label><p>Envío: $<?= ENVIO ?> por pedido.</p><button class="btn">🛒 Comprar</button></form><?php endif ?>
  <h2>Vendedor: <?= e($p['vendedor']) ?></h2>
  <?php if ($usuario): ?><p><?= e($p['correo']) ?><br><?= e($p['telefono'] ?: 'Sin teléfono registrado') ?></p>
   <?php if ($p['whatsapp']): ?><a class="btn" target="_blank" rel="noopener" href="https://wa.me/52<?= e($p['whatsapp']) ?>?text=<?= rawurlencode('Hola, me interesa tu producto: ' . $p['nombre']) ?>">💬 WhatsApp</a><?php endif ?>
   <?php if ($p['telefono']): ?><a class="btn borde" href="tel:+52<?= e($p['telefono']) ?>">📞 Llamar</a><?php endif ?>
   <a class="btn borde" href="mailto:<?= e($p['correo']) ?>">✉️ Correo</a>
  <?php else: ?><a class="btn" href="<?= url('entrar') ?>">Inicia sesión para contactar o pedir</a><?php endif ?></div>
 <div class="tarjeta"><h2>Preguntas y respuestas</h2>
  <?php if ($usuario && $usuario['rol'] === 'comprador'): ?><form method="post" action="<?= url('preguntar', ['id' => $p['id']]) ?>"><?= token() ?><input name="pregunta" placeholder="Escribe tu pregunta (será pública)" maxlength="500" required><button class="btn">Preguntar</button></form><?php endif ?>
  <?php foreach ($preguntas as $q): ?><p><b><?= e($q['pregunta']) ?></b><br><?= e($q['respuesta'] ?: 'Sin respuesta todavía.') ?></p>
   <?php if ($usuario && $usuario['id'] === $p['vendedor_id'] && $q['respuesta'] === ''): ?><form method="post" action="<?= url('responder', ['id' => $q['id']]) ?>"><?= token() ?><input name="respuesta" maxlength="500" required><button class="btn">Responder</button></form><?php endif ?>
  <?php endforeach; if (!$preguntas): ?><p>Aún no hay preguntas.</p><?php endif ?></div></div>
