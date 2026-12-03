<?php
// Solo desde la terminal:  php clave.php correo@ejemplo.com NuevaContraseña
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/db.php';
if ($argc !== 3 || strlen($argv[2]) < 6) exit("Uso: php clave.php correo contraseña (6 o más caracteres)\n");
$n = ejecutar('UPDATE usuarios SET clave=? WHERE correo=? AND borrado=0', password_hash($argv[2], PASSWORD_DEFAULT), strtolower($argv[1]))->rowCount();
echo $n ? "Contraseña actualizada.\n" : "No existe esa cuenta.\n";
