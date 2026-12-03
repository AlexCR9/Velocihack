<?php
const VISIBLES = 'FROM productos p JOIN usuarios u ON u.id=p.vendedor_id
 WHERE p.eliminado=0 AND p.oculto=0 AND p.pausado=0 AND u.activo=1';
const SOLICITUDES = 'SELECT s.*, p.nombre AS producto, p.foto, p.unidad, p.precio,
 c.nombre AS comprador, c.correo AS comprador_correo, c.telefono AS comprador_tel,
 v.nombre AS vendedor, v.correo AS vendedor_correo, v.telefono AS vendedor_tel, v.whatsapp AS vendedor_wa
 FROM solicitudes s JOIN productos p ON p.id=s.producto_id
 JOIN usuarios c ON c.id=s.comprador_id JOIN usuarios v ON v.id=p.vendedor_id ';

// ruta => [métodos, rol (null = pública, * = cualquier sesión), función]
$RUTAS = [
    'inicio' => ['GET', null, fn() => catalogo(true)],
    'catalogo' => ['GET', null, fn() => catalogo(false)],
    'acerca' => ['GET', null, fn() => pagina('acerca')],
    'detalle' => ['GET', null, 'detalle'],
    'ayuda' => ['GET|POST', null, 'ayuda'],
    'registro' => ['GET|POST', null, 'registro'],
    'entrar' => ['GET|POST', null, 'entrar'],
    'salir' => ['POST', '*', 'salir'],
    'panel' => ['GET', '*', 'panel'],
    'perfil' => ['GET|POST', '*', 'perfil'],
    'tienda' => ['GET', 'vendedor', 'tienda'],
    'mis_productos' => ['GET', 'vendedor', 'mis_productos'],
    'producto' => ['GET|POST', 'vendedor', 'producto'],
    'baja' => ['POST', 'vendedor', 'baja'],
    'recibidas' => ['GET', 'vendedor', 'recibidas'],
    'gestionar' => ['POST', 'vendedor', 'gestionar'],
    'planes' => ['GET', 'vendedor', 'planes'],
    'contratar' => ['POST', 'vendedor', 'contratar'],
    'responder' => ['POST', 'vendedor', 'responder'],
    'preguntar' => ['POST', 'comprador', 'preguntar'],
    'comprar' => ['GET', 'comprador', 'comprar'],
    'solicitar' => ['POST', 'comprador', 'solicitar'],
    'pago' => ['GET|POST', 'comprador', 'pago'],
    'mis_pedidos' => ['GET', 'comprador', 'mis_pedidos'],
    'cancelar' => ['POST', 'comprador', 'cancelar'],
    'recibido' => ['POST', 'comprador', 'recibido'],
    'admin' => ['GET', 'admin', 'admin_resumen'],
    'admin_usuarios' => ['GET', 'admin', 'admin_usuarios'],
    'admin_productos' => ['GET', 'admin', 'admin_productos'],
    'admin_solicitudes' => ['GET', 'admin', 'admin_solicitudes'],
    'admin_usuario' => ['POST', 'admin', 'admin_usuario'],
    'eliminar_usuario' => ['POST', 'admin', 'eliminar_usuario'],
    'admin_producto' => ['POST', 'admin', 'admin_producto'],
    'atencion' => ['GET', 'admin', 'atencion'],
    'atender' => ['POST', 'admin', 'atender'],
];

function es_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function visible(int $id): array {
    return uno('SELECT p.*, u.nombre AS vendedor, u.municipio, u.correo, u.telefono, u.whatsapp ' . VISIBLES . ' AND p.id=?', $id) ?? abortar(404);
}

// ---------- público ----------
function catalogo(bool $portada): void {
    [$q, $producto, $municipio, $categoria, $orden] = array_map('param', ['q', 'producto', 'municipio', 'categoria', 'orden']);
    $sql = 'SELECT p.*, u.nombre AS vendedor, u.municipio ' . VISIBLES . ' AND p.nombre LIKE ?';
    $args = ["%$q%"];
    foreach (['p.nombre' => $producto, 'u.municipio' => $municipio, 'p.categoria' => $categoria] as $col => $v)
        if ($v !== '') { $sql .= " AND $col=?"; $args[] = $v; }
    $sql .= ' ORDER BY ' . (['menor' => 'p.precio', 'mayor' => 'p.precio DESC'][$orden] ?? 'p.id DESC');
    pagina('catalogo', compact('portada', 'q', 'producto', 'municipio', 'categoria', 'orden') + [
        'productos' => consulta($sql, ...$args),
        'nombres' => consulta('SELECT DISTINCT p.nombre ' . VISIBLES . ' ORDER BY p.nombre'),
        'municipios' => consulta('SELECT DISTINCT u.municipio ' . VISIBLES . ' ORDER BY u.municipio')]);
}
function detalle(): void {
    $p = visible(id_url());
    pagina('detalle', ['p' => $p, 'preguntas' => consulta('SELECT * FROM preguntas WHERE producto_id=? ORDER BY id DESC', $p['id'])]);
}
function preguntar(): void {
    $p = visible(id_url());
    if (campo('pregunta') !== '') {
        ejecutar('INSERT INTO preguntas(producto_id,comprador_id,pregunta) VALUES(?,?,?)', $p['id'], $GLOBALS['usuario']['id'], mb_substr(campo('pregunta'), 0, 500));
        aviso('Pregunta enviada.');
    }
    ir('detalle', ['id' => $p['id']]);
}
function responder(): void {
    $q = uno('SELECT q.* FROM preguntas q JOIN productos p ON p.id=q.producto_id WHERE q.id=? AND p.vendedor_id=?', id_url(), $GLOBALS['usuario']['id']) ?? abortar(404);
    if (campo('respuesta') !== '') {
        ejecutar('UPDATE preguntas SET respuesta=? WHERE id=?', mb_substr(campo('respuesta'), 0, 500), $q['id']);
        aviso('Respuesta publicada.');
    }
    ir('detalle', ['id' => $q['producto_id']]);
}
function ayuda(): void {
    global $usuario;
    if (es_post()) {
        if (!$usuario) ir('entrar');
        if (in_array(campo('asunto'), ASUNTOS, true) && campo('mensaje') !== '') {
            ejecutar('INSERT INTO tickets(usuario_id,asunto,mensaje) VALUES(?,?,?)', $usuario['id'], campo('asunto'), mb_substr(campo('mensaje'), 0, 1000));
            aviso('Recibimos tu solicitud de ayuda (prioridad media).');
            ir('ayuda');
        }
        aviso('Elige un asunto y escribe tu mensaje.');
    }
    pagina('ayuda', ['tickets' => $usuario ? consulta('SELECT * FROM tickets WHERE usuario_id=? ORDER BY id DESC', $usuario['id']) : []]);
}

// ---------- cuentas ----------
function contacto_valido(string $rol, string $tel, string $wa): bool {
    if (($tel !== '' && !numero($tel)) || ($wa !== '' && !numero($wa))) return false;
    return $rol !== 'vendedor' || ($tel !== '' && $wa !== '');
}
function registro(): void {
    if (es_post()) {
        [$nombre, $correo, $municipio, $tel, $wa, $rol] = array_map('campo', ['nombre', 'correo', 'municipio', 'telefono', 'whatsapp', 'rol']);
        $clave = (string)($_POST['clave'] ?? '');
        if ($nombre === '' || $municipio === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($clave) < 6 || !in_array($rol, ['vendedor', 'comprador'], true)) {
            aviso('Completa los datos. La contraseña requiere 6 caracteres o más.');
        } elseif (!contacto_valido($rol, $tel, $wa)) {
            aviso('Usa números de 10 dígitos. Los vendedores necesitan teléfono y WhatsApp.');
        } elseif (uno('SELECT 1 FROM usuarios WHERE correo=?', strtolower($correo))) {
            aviso('Ese correo ya está registrado.');
        } else {
            ejecutar('INSERT INTO usuarios(nombre,correo,clave,rol,municipio,telefono,whatsapp) VALUES(?,?,?,?,?,?,?)',
                $nombre, strtolower($correo), password_hash($clave, PASSWORD_DEFAULT), $rol, $municipio, numero($tel), numero($wa));
            aviso('Cuenta creada. Ya puedes iniciar sesión.');
            ir('entrar');
        }
    }
    pagina('login', ['modo' => 'registro']);
}
function entrar(): void {
    if (es_post()) {
        $u = uno('SELECT * FROM usuarios WHERE correo=?', strtolower(campo('correo')));
        if ($u && $u['activo'] && password_verify((string)($_POST['clave'] ?? ''), $u['clave'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = $u['id'];
            ir('panel');
        }
        aviso('Datos incorrectos o cuenta desactivada.');
    }
    pagina('login', ['modo' => 'entrar']);
}
function salir(): void { $_SESSION = []; session_destroy(); ir('inicio'); }
function panel(): void { ir(['admin' => 'admin', 'vendedor' => 'tienda', 'comprador' => 'mis_pedidos'][$GLOBALS['usuario']['rol']]); }
function perfil(): void {
    global $usuario;
    if (es_post()) {
        [$nombre, $municipio, $tel, $wa] = array_map('campo', ['nombre', 'municipio', 'telefono', 'whatsapp']);
        $clave = (string)($_POST['clave'] ?? '');
        if ($nombre === '' || $municipio === '' || ($clave !== '' && strlen($clave) < 6)) {
            aviso('Revisa los datos. La contraseña nueva requiere 6 caracteres o más.');
        } elseif (!contacto_valido($usuario['rol'], $tel, $wa)) {
            aviso('Usa números de 10 dígitos. Los vendedores necesitan teléfono y WhatsApp.');
        } else {
            ejecutar('UPDATE usuarios SET nombre=?,municipio=?,telefono=?,whatsapp=? WHERE id=?', $nombre, $municipio, numero($tel), numero($wa), $usuario['id']);
            if ($clave !== '') ejecutar('UPDATE usuarios SET clave=? WHERE id=?', password_hash($clave, PASSWORD_DEFAULT), $usuario['id']);
            aviso('Perfil actualizado.');
            ir('perfil');
        }
    }
    pagina('perfil', [], true, 'Mi perfil');
}

// ---------- vendedor ----------
function pedidos_vendedor(): array { return consulta(SOLICITUDES . 'WHERE p.vendedor_id=? ORDER BY s.id DESC', $GLOBALS['usuario']['id']); }
function tienda(): void {
    $uid = $GLOBALS['usuario']['id'];
    $s = pedidos_vendedor();
    $cuenta = fn($e) => count(array_filter($s, fn($x) => $x['estado'] === $e));
    $productos = publicaciones($uid);
    pagina('vendedor', ['vista' => 'tienda', 'productos' => $productos, 'solicitudes' => array_slice($s, 0, 5), 'cifras' => [
        'Productos publicados' => count(array_filter($productos, fn($p) => !$p['oculto'] && !$p['pausado'])),
        'Pagados por enviar' => $cuenta('pagado'), 'Pedidos entregados' => $cuenta('entregado')]], true, 'Panel del vendedor');
}
function mis_productos(): void { pagina('vendedor', ['vista' => 'productos', 'productos' => publicaciones($GLOBALS['usuario']['id'])], true, 'Mis productos'); }
function recibidas(): void { pagina('vendedor', ['vista' => 'solicitudes', 'solicitudes' => pedidos_vendedor()], true, 'Pedidos recibidos'); }
function propio(int $id): array {
    return uno('SELECT * FROM productos WHERE id=? AND vendedor_id=? AND eliminado=0', $id, $GLOBALS['usuario']['id']) ?? abortar(404);
}
/** Valida y guarda la foto. Devuelve el nombre, '' si no se envió o null si no es válida. */
function subir_foto(): ?string {
    $f = $_FILES['foto'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return '';
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 3 * 1024 * 1024) return null;
    $info = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
    if (!$ext) return null;
    $nombre = bin2hex(random_bytes(16)) . ".$ext";
    return move_uploaded_file($f['tmp_name'], __DIR__ . "/static/uploads/$nombre") ? $nombre : null;
}
function producto(): void {
    global $usuario;
    $id = entero($_GET['id'] ?? null) ?? 0;
    $p = $id ? propio($id) : null;
    if (es_post()) {
        [$nombre, $descripcion, $unidad, $categoria] = array_map('campo', ['nombre', 'descripcion', 'unidad', 'categoria']);
        $precio = filter_var(campo('precio'), FILTER_VALIDATE_FLOAT);
        $cantidad = entero(campo('cantidad'));
        $activos = array_filter(publicaciones($usuario['id'], $id), fn($x) => !$x['pausado']);
        if ($nombre === '' || $descripcion === '' || !in_array($unidad, UNIDADES, true) || !in_array($categoria, CATEGORIAS, true)
            || $precio === false || $precio <= 0 || $precio >= 1e7 || $cantidad === null || $cantidad < 0 || $cantidad >= 1e7) {
            aviso('Completa todos los campos con valores válidos.');
        } elseif ($motivo = excede($usuario['plan'], [...$activos, ['unidad' => $unidad, 'cantidad' => $cantidad]])) {
            aviso("$motivo Reduce la cantidad o cambia de plan.");
        } else {
            $foto = subir_foto();
            if ($foto === null) aviso('La foto debe ser JPG, PNG o WEBP de máximo 3 MB.');
            elseif ($foto === '' && !$p) aviso('Agrega una foto del producto.');
            else {
                $datos = [$nombre, $descripcion, $precio, $unidad, $cantidad, $foto ?: $p['foto'], $categoria];
                if ($p) ejecutar('UPDATE productos SET nombre=?,descripcion=?,precio=?,unidad=?,cantidad=?,foto=?,categoria=? WHERE id=?', ...[...$datos, $id]);
                else ejecutar('INSERT INTO productos(nombre,descripcion,precio,unidad,cantidad,foto,categoria,vendedor_id) VALUES(?,?,?,?,?,?,?,?)', ...[...$datos, $usuario['id']]);
                ajustar_publicaciones($usuario['id']);
                aviso('Producto guardado.');
                ir('mis_productos');
            }
        }
    }
    pagina('vendedor', ['vista' => 'formulario', 'p' => $p], true, 'Producto');
}
function baja(): void {
    $p = propio(id_url());
    ejecutar('UPDATE productos SET eliminado=1 WHERE id=?', $p['id']);
    ajustar_publicaciones($GLOBALS['usuario']['id']);
    aviso('Producto dado de baja.');
    ir('mis_productos');
}
function pedido_de(string $columna): array { // columna fija del código
    return uno(SOLICITUDES . "WHERE s.id=? AND $columna=?", id_url(), $GLOBALS['usuario']['id']) ?? abortar(404);
}
function gestionar(): void {
    $s = pedido_de('p.vendedor_id');
    $accion = param('accion');
    if ($accion === 'enviar' && $s['estado'] === 'pagado') {
        ejecutar("UPDATE solicitudes SET estado='enviado' WHERE id=? AND estado='pagado'", $s['id']);
        aviso('Pedido marcado como enviado.');
    } elseif ($accion === 'cancelar' && in_array($s['estado'], ['por pagar', 'pagado'], true)) {
        cancelar_pedido($s, 0);
        aviso('Pedido cancelado sin multa para el comprador.');
    } else abortar(400);
    ir('recibidas');
}
function planes(): void {
    pagina('planes', ['pagos' => consulta('SELECT * FROM pagos_plan WHERE usuario_id=? ORDER BY id DESC', $GLOBALS['usuario']['id'])], true, 'Mi plan');
}
function contratar(): void {
    global $usuario;
    $plan = param('plan');
    if (!isset(PLANES[$plan]) || ($plan === 'gratis' && $usuario['plan'] === 'gratis')) abortar(400);
    $hasta = null;
    if ($plan !== 'gratis') {
        $metodo = campo('metodo');
        if (!isset(METODOS[$metodo])) abortar(400);
        // PAGO SIMULADO de la suscripción
        ejecutar('INSERT INTO pagos_plan(usuario_id,plan,monto,metodo,referencia,fecha) VALUES(?,?,?,?,?,?)',
            $usuario['id'], $plan, PLANES[$plan]['precio'], $metodo, 'PRUEBA-' . strtoupper(bin2hex(random_bytes(4))), ahora());
        $desde = ($plan === $usuario['plan'] && $usuario['plan_hasta']) ? strtotime($usuario['plan_hasta']) : time();
        $hasta = date(FORMATO, $desde + 30 * 86400);
    }
    ejecutar('UPDATE usuarios SET plan=?, plan_hasta=? WHERE id=?', $plan, $hasta, $usuario['id']);
    ajustar_publicaciones($usuario['id']);
    aviso($hasta ? 'Plan ' . PLANES[$plan]['nombre'] . ' activado (pago simulado).' : 'Cambiaste al plan Gratuito.');
    ir('planes');
}

// ---------- comprador ----------
function comprar(): void {
    global $usuario;
    $p = visible(id_url());
    $ultimo = uno("SELECT * FROM solicitudes WHERE comprador_id=? AND calle<>'' ORDER BY id DESC", $usuario['id']);
    $datos = $ultimo ? array_intersect_key($ultimo, array_flip(DATOS_ENTREGA)) : [
        'recibe' => $usuario['nombre'], 'tel_entrega' => $usuario['telefono'], 'correo_entrega' => $usuario['correo'], 'municipio_entrega' => $usuario['municipio']];
    $datos['cantidad'] = param('cantidad') ?: '1';
    pagina('comprar', compact('p', 'datos'));
}
function solicitar(): void {
    global $usuario;
    $p = visible(id_url());
    $cantidad = entero(campo('cantidad'));
    $metodo = campo('metodo');
    $d = [];
    foreach (DATOS_ENTREGA as $c) $d[$c] = mb_substr(campo($c), 0, 200);
    $error = '';
    if (!isset(METODOS[$metodo]) || $cantidad === null || $cantidad < 1 || $cantidad > $p['cantidad']) $error = 'Indica una cantidad disponible y la forma de pago.';
    elseif (in_array('', array_diff_key($d, ['referencias' => 1]), true)) $error = 'Completa los datos de contacto y la dirección.';
    elseif (!numero($d['tel_entrega'])) $error = 'El teléfono debe tener 10 dígitos.';
    elseif (!preg_match('/^\d{5}$/', $d['cp'])) $error = 'El código postal debe tener 5 dígitos.';
    elseif (!filter_var($d['correo_entrega'], FILTER_VALIDATE_EMAIL)) $error = 'Escribe un correo válido.';
    if ($error) {
        aviso($error);
        pagina('comprar', ['p' => $p, 'datos' => $d + ['cantidad' => campo('cantidad'), 'metodo' => $metodo, 'mensaje' => campo('mensaje')]]);
        return;
    }
    $d['tel_entrega'] = numero($d['tel_entrega']);
    $comision = PLANES[valor('SELECT plan FROM usuarios WHERE id=?', $p['vendedor_id'])]['comision'];
    $subtotal = $cantidad * $p['precio'];
    $cols = implode(',', DATOS_ENTREGA);
    $marcas = implode(',', array_fill(0, 10 + count(DATOS_ENTREGA), '?'));
    ejecutar("INSERT INTO solicitudes(producto_id,comprador_id,cantidad,mensaje,metodo,referencia,total,fecha,envio,comision,$cols) VALUES($marcas)",
        $p['id'], $usuario['id'], $cantidad, mb_substr(campo('mensaje'), 0, 500), $metodo, 'PRUEBA-' . strtoupper(bin2hex(random_bytes(4))),
        round($subtotal + ENVIO, 2), ahora(), ENVIO, round($subtotal * $comision / 100, 2), ...array_values($d));
    ir('pago', ['id' => db()->lastInsertId()]);
}
function pago(): void {
    $s = pedido_de('s.comprador_id');
    if (!es_post()) { pagina('pago', ['s' => $s], true, "Pago del pedido #{$s['id']}"); return; }
    // SIMULACIÓN: con un proveedor real lo confirmaría su webhook
    db()->beginTransaction();
    if (!ejecutar("UPDATE solicitudes SET estado='pagado', pagado_en=? WHERE id=? AND estado='por pagar'", ahora(), $s['id'])->rowCount()) {
        db()->rollBack();
        aviso('Este pedido ya no está pendiente de pago.');
    } elseif (ejecutar('UPDATE productos SET cantidad=cantidad-? WHERE id=? AND cantidad>=? AND eliminado=0 AND oculto=0 AND pausado=0', $s['cantidad'], $s['producto_id'], $s['cantidad'])->rowCount()) {
        db()->commit();
        aviso('Pago de prueba confirmado. Se actualizó la disponibilidad.');
    } else {
        db()->rollBack();
        aviso('Ya no hay existencias suficientes. No se registró el pago.');
    }
    ir('mis_pedidos');
}
function mis_pedidos(): void {
    pagina('comprador', ['solicitudes' => consulta(SOLICITUDES . 'WHERE s.comprador_id=? ORDER BY s.id DESC', $GLOBALS['usuario']['id'])], true, 'Mis pedidos');
}
function cancelar(): void {
    $s = pedido_de('s.comprador_id');
    if (!in_array($s['estado'], ['por pagar', 'pagado'], true)) abortar(400);
    $multa = multa_actual($s);
    if (abs((float)campo('multa') - $multa) > 0.001) aviso('Cambió el costo de cancelación. Revisa y confirma otra vez.');
    else { cancelar_pedido($s, $multa); aviso('Pedido cancelado.'); }
    ir('mis_pedidos');
}
function recibido(): void {
    if (!ejecutar("UPDATE solicitudes SET estado='entregado' WHERE id=? AND comprador_id=? AND estado='enviado'", id_url(), $GLOBALS['usuario']['id'])->rowCount()) abortar(404);
    aviso('Entrega confirmada.');
    ir('mis_pedidos');
}

// ---------- administrador ----------
function admin_resumen(): void {
    pagina('admin', ['vista' => 'resumen', 'solicitudes' => consulta(SOLICITUDES . 'ORDER BY s.id DESC LIMIT 5'), 'cifras' => [
        'Vendedores' => valor("SELECT COUNT(*) FROM usuarios WHERE rol='vendedor' AND borrado=0"),
        'Compradores' => valor("SELECT COUNT(*) FROM usuarios WHERE rol='comprador' AND borrado=0"),
        'Productos' => valor('SELECT COUNT(*) FROM productos WHERE eliminado=0'),
        'Pedidos' => valor('SELECT COUNT(*) FROM solicitudes'),
        'Comisiones (prueba)' => dinero(valor("SELECT COALESCE(SUM(comision),0) FROM solicitudes WHERE estado IN ('pagado','enviado','entregado')")),
        'Suscripciones (prueba)' => dinero(valor('SELECT COALESCE(SUM(monto),0) FROM pagos_plan'))]], true, 'Panel de administración');
}
function admin_usuarios(): void { pagina('admin', ['vista' => 'usuarios', 'usuarios' => consulta('SELECT * FROM usuarios WHERE borrado=0 ORDER BY rol, nombre')], true, 'Usuarios'); }
function admin_productos(): void { pagina('admin', ['vista' => 'productos', 'productos' => consulta('SELECT p.*, u.nombre AS vendedor FROM productos p JOIN usuarios u ON u.id=p.vendedor_id WHERE p.eliminado=0 ORDER BY p.id')], true, 'Productos'); }
function admin_solicitudes(): void { pagina('admin', ['vista' => 'solicitudes', 'solicitudes' => consulta(SOLICITUDES . 'ORDER BY s.id DESC')], true, 'Todos los pedidos'); }
function admin_usuario(): void {
    if (!ejecutar("UPDATE usuarios SET activo=1-activo WHERE id=? AND rol<>'admin' AND borrado=0", id_url())->rowCount()) abortar(404);
    aviso('Cuenta actualizada.');
    ir('admin_usuarios');
}
function eliminar_usuario(): void {
    $uid = id_url();
    uno("SELECT id FROM usuarios WHERE id=? AND rol<>'admin' AND borrado=0", $uid) ?? abortar(404);
    if (uno(SOLICITUDES . "WHERE (s.comprador_id=? OR p.vendedor_id=?) AND s.estado IN ('pagado','enviado')", $uid, $uid)) {
        aviso('No se puede eliminar: tiene pedidos pagados o enviados. Complétalos o cancélalos primero.');
        ir('admin_usuarios');
    }
    db()->beginTransaction();
    ejecutar("UPDATE solicitudes SET estado='cancelado' WHERE estado='por pagar' AND (comprador_id=? OR producto_id IN (SELECT id FROM productos WHERE vendedor_id=?))", $uid, $uid);
    ejecutar('UPDATE productos SET eliminado=1 WHERE vendedor_id=?', $uid);
    ejecutar('DELETE FROM preguntas WHERE comprador_id=?', $uid);
    ejecutar('DELETE FROM tickets WHERE usuario_id=?', $uid);
    $vaciar = implode(', ', array_map(fn($c) => "$c=''", DATOS_ENTREGA));
    ejecutar("UPDATE solicitudes SET mensaje='', $vaciar WHERE comprador_id=?", $uid);
    ejecutar("UPDATE usuarios SET nombre='Cuenta eliminada', correo=?, clave='!', municipio='-', telefono='', whatsapp='', activo=0, borrado=1, plan='gratis', plan_hasta=NULL WHERE id=?", "eliminada-$uid@invalido", $uid);
    db()->commit();
    aviso('Cuenta eliminada.');
    ir('admin_usuarios');
}
function admin_producto(): void {
    if (!ejecutar('UPDATE productos SET oculto=1-oculto WHERE id=? AND eliminado=0', id_url())->rowCount()) abortar(404);
    aviso('Publicación actualizada.');
    ir('admin_productos');
}
function atencion(): void {
    pagina('atencion', ['tickets' => consulta("SELECT t.*, u.nombre, u.correo, u.rol FROM tickets t JOIN usuarios u ON u.id=t.usuario_id ORDER BY t.estado='resuelto', t.id DESC")], true, 'Atención al cliente');
}
function atender(): void {
    if (!in_array(campo('estado'), ['abierto', 'en proceso', 'resuelto'], true)) abortar(400);
    if (!ejecutar('UPDATE tickets SET estado=?, respuesta=? WHERE id=?', campo('estado'), mb_substr(campo('respuesta'), 0, 1000), id_url())->rowCount()) abortar(404);
    aviso('Solicitud de ayuda actualizada.');
    ir('atencion');
}
