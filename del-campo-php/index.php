<?php
// Punto de entrada: todas las páginas pasan por aquí (index.php?r=ruta)
require __DIR__ . '/funciones.php';
require __DIR__ . '/rutas.php';

$ruta = $_GET['r'] ?? 'inicio';
if (!is_string($ruta) || !isset($RUTAS[$ruta])) abortar(404);
[$metodos, $roles, $funcion] = $RUTAS[$ruta];
if (!in_array($_SERVER['REQUEST_METHOD'], explode('|', $metodos), true)) abortar(405);
if ($roles !== null) {
    if (!$usuario) { aviso('Inicia sesión para continuar.'); ir('entrar'); }
    if ($roles !== '*' && $usuario['rol'] !== $roles) abortar(403);
}
$funcion();
