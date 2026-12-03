<?php
date_default_timezone_set('America/Mexico_City');
const BASE_DATOS = __DIR__ . '/datos/mercado.db';
const ENVIO = 45;
const HORAS_PARA_PAGAR = 48;
const HORAS_CANCELACION_GRATIS = 24;
const PORCENTAJE_MULTA = 10;
const FORMATO = 'Y-m-d H:i:s';
const METODOS = ['transferencia' => 'Transferencia bancaria', 'tienda' => 'Depósito en tienda de conveniencia'];
const CATEGORIAS = ['Verduras', 'Frutas', 'Granos', 'Lácteos y miel', 'Otros'];
const ASUNTOS = ['Problema con un pedido', 'Problema con mi cuenta', 'Reportar una publicación', 'Otro'];
const UNIDADES = ['kg', 'caja', 'arpilla', 'cubeta 20 L'];
const DATOS_ENTREGA = ['recibe', 'tel_entrega', 'correo_entrega', 'calle', 'colonia', 'municipio_entrega', 'estado_entrega', 'cp', 'referencias'];
// null = ilimitado
const PLANES = [
    'gratis'    => ['nombre' => 'Gratuito', 'precio' => 0, 'comision' => 8, 'publicaciones' => 5,
                    'limites' => ['kg' => 40, 'caja' => 5, 'arpilla' => 5, 'cubeta 20 L' => 5]],
    'productor' => ['nombre' => 'Productor', 'precio' => 199, 'comision' => 5, 'publicaciones' => 15,
                    'limites' => ['kg' => 120, 'caja' => 15, 'arpilla' => 15, 'cubeta 20 L' => 15]],
    'negocio'   => ['nombre' => 'Negocio', 'precio' => 399, 'comision' => 3, 'publicaciones' => null,
                    'limites' => ['kg' => null, 'caja' => null, 'arpilla' => null, 'cubeta 20 L' => null]],
];
