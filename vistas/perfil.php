<div class="tarjeta angosto"><form method="post"><?= token() ?><p><?= e($usuario['correo']) ?></p>
<label>Nombre<input name="nombre" value="<?= e($usuario['nombre']) ?>" required></label>
<label>Municipio<input name="municipio" value="<?= e($usuario['municipio']) ?>" required></label>
<label>Teléfono (10 dígitos)<input name="telefono" inputmode="numeric" value="<?= e($usuario['telefono']) ?>"></label>
<label>WhatsApp (10 dígitos)<input name="whatsapp" inputmode="numeric" value="<?= e($usuario['whatsapp']) ?>"></label>
<label>Contraseña nueva (opcional)<input type="password" name="clave" minlength="6"></label>
<button class="btn">Guardar cambios</button></form></div>
