<?php
require_once __DIR__ . '/db.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

function e($t): string { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
function url(string $r, array $p = []): string { return 'index.php?' . http_build_query(['r' => $r] + $p); }
function ir(string $r, array $p = []): never { header('Location: ' . url($r, $p)); exit; }
function abortar(int $c): never { http_response_code($c); exit("Error $c. <a href=\"index.php\">Volver al inicio</a>"); }
function aviso(string $m): void { $_SESSION['avisos'][] = $m; }
function campo(string $n): string { $v = $_POST[$n] ?? ''; return is_string($v) ? trim($v) : ''; }
function param(string $n): string { $v = $_GET[$n] ?? ''; return is_string($v) ? trim($v) : ''; }
function entero($v): ?int { $r = filter_var($v, FILTER_VALIDATE_INT); return $r === false ? null : $r; }
function dinero($n): string { return '$' . number_format((float)$n, 2); }
function token(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function sel(bool $c): string { return $c ? ' selected' : ''; }
function numero(string $t): string { $n = preg_replace('/\D/', '', $t); return strlen($n) === 10 ? $n : ''; }
function ahora(): string { return date(FORMATO); }
function id_url(): int { return entero($_GET['id'] ?? null) ?? abortar(404); }

function vista(string $nombre, array $datos = []): void {
    global $usuario, $ruta;
    extract($datos);
    require __DIR__ . "/vistas/$nombre.php";
}
/** Muestra una vista dentro de la plantilla pública o del panel. */
function pagina(string $nombre, array $datos = [], bool $panel = false, string $titulo = ''): void {
    global $usuario, $ruta;
    ob_start();
    vista($nombre, $datos);
    $contenido = ob_get_clean();
    require __DIR__ . '/vistas/' . ($panel ? 'panel.php' : 'base.php');
}

// ---------- pedidos ----------
function multa_actual(array $s): float {
    if ($s['estado'] !== 'pagado') return 0;
    $limite = strtotime($s['pagado_en']) + HORAS_CANCELACION_GRATIS * 3600;
    return time() <= $limite ? 0 : round($s['total'] * PORCENTAJE_MULTA / 100, 2);
}
function cancelar_pedido(array $s, float $multa): void {
    $pagado = $s['estado'] === 'pagado';
    db()->beginTransaction();
    $cur = ejecutar("UPDATE solicitudes SET estado='cancelado', multa=?, reembolso=? WHERE id=? AND estado=?",
        $multa, $pagado ? round($s['total'] - $multa, 2) : 0, $s['id'], $s['estado']);
    if ($cur->rowCount() && $pagado)
        ejecutar('UPDATE productos SET cantidad=cantidad+? WHERE id=?', $s['cantidad'], $s['producto_id']);
    db()->commit();
}

// ---------- planes ----------
function publicaciones(int $uid, int $excepto = 0): array {
    return consulta('SELECT * FROM productos WHERE vendedor_id=? AND eliminado=0 AND id<>? ORDER BY id', $uid, $excepto);
}
function excede(string $plan, array $productos): string {
    $p = PLANES[$plan];
    if ($p['publicaciones'] !== null && count($productos) > $p['publicaciones'])
        return "El plan {$p['nombre']} permite {$p['publicaciones']} publicaciones.";
    foreach ($p['limites'] as $unidad => $limite) {
        $suma = 0;
        foreach ($productos as $x) if ($x['unidad'] === $unidad) $suma += $x['cantidad'];
        if ($limite !== null && $suma > $limite) return "El plan {$p['nombre']} permite en total $limite ($unidad).";
    }
    return '';
}
function ajustar_publicaciones(int $uid): void {
    $plan = valor('SELECT plan FROM usuarios WHERE id=?', $uid);
    $dentro = [];
    foreach (publicaciones($uid) as $x) {
        $cabe = in_array($x['unidad'], UNIDADES, true) && !excede($plan, [...$dentro, $x]);
        if ($cabe) $dentro[] = $x;
        ejecutar('UPDATE productos SET pausado=? WHERE id=?', $cabe ? 0 : 1, $x['id']);
    }
}
function vencimientos(): void {
    ejecutar("UPDATE solicitudes SET estado='vencido' WHERE estado='por pagar' AND fecha<?",
        date(FORMATO, time() - HORAS_PARA_PAGAR * 3600));
    foreach (consulta("SELECT id FROM usuarios WHERE plan<>'gratis' AND plan_hasta<?", ahora()) as $u) {
        ejecutar("UPDATE usuarios SET plan='gratis', plan_hasta=NULL WHERE id=?", $u['id']);
        ajustar_publicaciones($u['id']);
    }
}

vencimientos();
$usuario = isset($_SESSION['uid']) ? uno('SELECT * FROM usuarios WHERE id=? AND activo=1', $_SESSION['uid']) : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], campo('csrf'))) abortar(400);
