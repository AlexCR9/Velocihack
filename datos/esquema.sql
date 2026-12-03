CREATE TABLE IF NOT EXISTS usuarios(
 id INTEGER PRIMARY KEY, nombre TEXT NOT NULL, correo TEXT UNIQUE NOT NULL, clave TEXT NOT NULL,
 rol TEXT NOT NULL CHECK(rol IN ('admin','vendedor','comprador')),
 municipio TEXT NOT NULL, telefono TEXT NOT NULL DEFAULT '', whatsapp TEXT NOT NULL DEFAULT '', activo INTEGER NOT NULL DEFAULT 1, plan TEXT NOT NULL DEFAULT 'gratis', plan_hasta TEXT, borrado INTEGER NOT NULL DEFAULT 0);
CREATE TABLE IF NOT EXISTS productos(
 id INTEGER PRIMARY KEY, vendedor_id INTEGER NOT NULL REFERENCES usuarios(id),
 nombre TEXT NOT NULL, categoria TEXT NOT NULL DEFAULT 'Otros', descripcion TEXT NOT NULL, precio REAL NOT NULL, unidad TEXT NOT NULL,
 cantidad INTEGER NOT NULL, foto TEXT NOT NULL,
 oculto INTEGER NOT NULL DEFAULT 0, eliminado INTEGER NOT NULL DEFAULT 0, pausado INTEGER NOT NULL DEFAULT 0);
CREATE TABLE IF NOT EXISTS solicitudes(
 id INTEGER PRIMARY KEY, producto_id INTEGER NOT NULL REFERENCES productos(id),
 comprador_id INTEGER NOT NULL REFERENCES usuarios(id), cantidad INTEGER NOT NULL,
 mensaje TEXT NOT NULL DEFAULT '', estado TEXT NOT NULL DEFAULT 'por pagar',
 metodo TEXT NOT NULL, referencia TEXT NOT NULL, total REAL NOT NULL, pagado_en TEXT,
 multa REAL NOT NULL DEFAULT 0, reembolso REAL NOT NULL DEFAULT 0,
 fecha TEXT NOT NULL DEFAULT (datetime('now','localtime')), envio REAL NOT NULL DEFAULT 0, comision REAL NOT NULL DEFAULT 0, recibe TEXT NOT NULL DEFAULT '', tel_entrega TEXT NOT NULL DEFAULT '', correo_entrega TEXT NOT NULL DEFAULT '', calle TEXT NOT NULL DEFAULT '', colonia TEXT NOT NULL DEFAULT '', municipio_entrega TEXT NOT NULL DEFAULT '', estado_entrega TEXT NOT NULL DEFAULT '', cp TEXT NOT NULL DEFAULT '', referencias TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS preguntas(
 id INTEGER PRIMARY KEY, producto_id INTEGER NOT NULL REFERENCES productos(id),
 comprador_id INTEGER NOT NULL REFERENCES usuarios(id), pregunta TEXT NOT NULL, respuesta TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS tickets(
 id INTEGER PRIMARY KEY, usuario_id INTEGER NOT NULL REFERENCES usuarios(id), asunto TEXT NOT NULL,
 mensaje TEXT NOT NULL, respuesta TEXT NOT NULL DEFAULT '', prioridad TEXT NOT NULL DEFAULT 'media',
 estado TEXT NOT NULL DEFAULT 'abierto', fecha TEXT NOT NULL DEFAULT (datetime('now','localtime')));
CREATE TABLE IF NOT EXISTS pagos_plan(
        id INTEGER PRIMARY KEY, usuario_id INTEGER NOT NULL REFERENCES usuarios(id), plan TEXT NOT NULL,
        monto REAL NOT NULL, metodo TEXT NOT NULL, referencia TEXT NOT NULL, fecha TEXT NOT NULL);
