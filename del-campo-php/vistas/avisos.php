<p class="aviso">Precios y disponibilidad de PRUEBA. Los pagos son SIMULADOS: no envíes dinero.</p>
<?php foreach ($_SESSION['avisos'] ?? [] as $m): ?><p class="msg" role="status"><?= e($m) ?></p><?php endforeach; unset($_SESSION['avisos']); ?>
