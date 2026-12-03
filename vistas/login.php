<div class="tarjeta angosto">
<?php if ($modo === 'entrar'): ?><h1>Iniciar sesión</h1>
<form method="post" data-sin-confirmar><?= token() ?><label>Correo<input type="email" name="correo" required></label><label>Contraseña<input type="password" name="clave" required></label><button class="btn">Entrar</button></form>
<p>¿No tienes cuenta? <a href="<?= url('registro') ?>">Regístrate</a></p>
<?php else: ?><h1>Crear cuenta</h1><form method="post"><?= token() ?>
<label>Nombre<input name="nombre" required></label><label>Correo<input type="email" name="correo" required></label>
<label>Contraseña<input type="password" name="clave" minlength="6" required></label>
<label>Soy<select name="rol"><option value="comprador">Comprador</option><option value="vendedor">Vendedor (productor)</option></select></label>
<label>Municipio<input name="municipio" required></label>
<label>Teléfono (10 dígitos)<input name="telefono" inputmode="numeric"></label><label>WhatsApp (10 dígitos)<input name="whatsapp" inputmode="numeric"></label>
<p><small>Obligatorios para vendedores. Los usuarios registrados podrán verlos para contactarte.</small></p>
<button class="btn">Crear cuenta</button></form><p><a href="<?= url('entrar') ?>">Ya tengo cuenta</a></p><?php endif ?></div>
