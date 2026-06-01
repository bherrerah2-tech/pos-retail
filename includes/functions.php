<?php

// Funciones de uso general

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ------------------------------------------------------------
   BASE_URL: ruta raíz del proyecto en el servidor.
   - Si subes el contenido directo a htdocs/  => '/'
   - Si lo subes a una subcarpeta htdocs/pos/ => '/pos/'
   ------------------------------------------------------------ */
if (!defined('BASE_URL')) {
    define('BASE_URL', '/pos/');
}


/* Escapa salida HTML para prevenir XSS */
function e($txt) {
    return htmlspecialchars($txt ?? '', ENT_QUOTES, 'UTF-8');
}

/* Redirige a una URL */
function redir($url) {
    header("Location: $url");
    exit;
}

/* Mensajes flash (se muestran una sola vez) */
function flash($msg = null, $tipo = 'info') {
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'tipo' => $tipo];
        return;
    }
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/* ------------------------------------------------------------
   VALIDACIÓN DE CONTRASEÑA  (regla del módulo de seguridad)
   - Más de 7 y menos de 12 caracteres  => entre 8 y 11
   - Debe contener: mayúscula, minúscula, número y especial
   Devuelve array de errores (vacío = válida)
   ------------------------------------------------------------ */
function validar_password($p) {
    $errores = [];
    $len = strlen($p);
    if ($len <= 7 || $len >= 12) {
        $errores[] = 'Debe tener entre 8 y 11 caracteres.';
    }
    if (!preg_match('/[A-Z]/', $p))            $errores[] = 'Falta al menos una MAYÚSCULA.';
    if (!preg_match('/[a-z]/', $p))            $errores[] = 'Falta al menos una minúscula.';
    if (!preg_match('/[0-9]/', $p))            $errores[] = 'Falta al menos un número.';
    if (!preg_match('/[^A-Za-z0-9]/', $p))     $errores[] = 'Falta al menos un caracter especial.';
    return $errores;
}

/* Genera código correlativo simple */
function correlativo($prefijo, $id) {
    return $prefijo . '-' . str_pad($id, 6, '0', STR_PAD_LEFT);
}

/* Formatea moneda en Quetzales */
function q($n) {
    return 'Q ' . number_format((float)$n, 2);
}

/* ------------------------------------------------------------
   KARDEX: registra un movimiento de inventario y actualiza
   el stock del producto de forma atómica.
   $tipo = 'entrada' | 'salida'
   ------------------------------------------------------------ */
function registrar_kardex($pdo, $producto_id, $tipo, $origen, $referencia_id, $cantidad, $costo = 0) {
    // Bloquea la fila del producto y obtiene stock actual
    $st = $pdo->prepare("SELECT stock FROM productos WHERE id = ? FOR UPDATE");
    $st->execute([$producto_id]);
    $stock = (int)$st->fetchColumn();

    $nuevo = ($tipo === 'entrada') ? $stock + $cantidad : $stock - $cantidad;

    // Actualiza stock del producto
    $pdo->prepare("UPDATE productos SET stock = ? WHERE id = ?")
        ->execute([$nuevo, $producto_id]);

    // Inserta el movimiento en el kardex
    $pdo->prepare(
        "INSERT INTO kardex (producto_id, tipo_movimiento, origen, referencia_id, cantidad, costo_unitario, saldo)
         VALUES (?,?,?,?,?,?,?)"
    )->execute([$producto_id, $tipo, $origen, $referencia_id, $cantidad, $costo, $nuevo]);

    return $nuevo;
}
