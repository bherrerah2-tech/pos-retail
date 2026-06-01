<?php
/* ============================================================
   modules/ventas/procesar.php  -  Registrar la venta
   - Transacción atómica
   - Inserta venta + detalle
   - Genera comprobante de pago (tabla pagos) si es contado
   - Descuenta inventario y registra KARDEX (salida)
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redir('nueva.php');

$cliente_id = (int)$_POST['cliente_id'];
$tipo       = $_POST['tipo'] === 'credito' ? 'credito' : 'contado';
$items      = json_decode($_POST['items'] ?? '[]', true);

if (!$items) { flash('No hay productos en el carrito.', 'warning'); redir('nueva.php'); }

try {
    $pdo->beginTransaction();

    // Cabecera (total se actualiza al final)
    $pdo->prepare("INSERT INTO ventas (cliente_id, usuario_id, tipo, total) VALUES (?,?,?,0)")
        ->execute([$cliente_id, $USUARIO['id'], $tipo]);
    $venta_id = (int)$pdo->lastInsertId();

    $total = 0;
    $stItem = $pdo->prepare("SELECT precio_venta, stock, nombre FROM productos WHERE id=? FOR UPDATE");
    $stDet  = $pdo->prepare("INSERT INTO venta_detalle (venta_id,producto_id,cantidad,precio_unitario,subtotal) VALUES (?,?,?,?,?)");

    foreach ($items as $it) {
        $pid  = (int)$it['id'];
        $cant = max(1, (int)$it['cant']);
        $stItem->execute([$pid]);
        $prod = $stItem->fetch();
        if (!$prod || $prod['stock'] < $cant) {
            throw new Exception('Stock insuficiente para: ' . ($prod['nombre'] ?? "#$pid"));
        }
        $precio = (float)$prod['precio_venta'];
        $sub = $precio * $cant; $total += $sub;
        $stDet->execute([$venta_id, $pid, $cant, $precio, $sub]);
        // KARDEX salida + descuento de stock
        registrar_kardex($pdo, $pid, 'salida', 'venta', $venta_id, $cant, $precio);
    }

    // Actualiza total
    $pdo->prepare("UPDATE ventas SET total=? WHERE id=?")->execute([$total, $venta_id]);

    // Comprobante de pago (solo si es al contado)
    if ($tipo === 'contado') {
        $pdo->prepare("INSERT INTO pagos (venta_id, monto, metodo) VALUES (?,?, 'efectivo')")
            ->execute([$venta_id, $total]);
    }

    $pdo->commit();
    flash('Venta registrada correctamente.', 'success');
    redir('comprobante.php?id=' . $venta_id);

} catch (Exception $ex) {
    $pdo->rollBack();
    flash('Error al procesar la venta: ' . $ex->getMessage(), 'danger');
    redir('nueva.php');
}
