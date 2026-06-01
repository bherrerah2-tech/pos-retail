<?php
/* ============================================================
   modules/compras/procesar.php  -  Registrar la compra
   - Transacción atómica
   - Inserta compra + detalle
   - Aumenta inventario y registra KARDEX (entrada)
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redir('nueva.php');

$proveedor_id = (int)$_POST['proveedor_id'];
$tipo         = $_POST['tipo'] === 'credito' ? 'credito' : 'contado';
$items        = json_decode($_POST['items'] ?? '[]', true);

if (!$items) { flash('No agregaste productos a la compra.', 'warning'); redir('nueva.php'); }

try {
    $pdo->beginTransaction();

    // Cabecera (total se actualiza al final)
    $pdo->prepare("INSERT INTO compras (proveedor_id, usuario_id, tipo, total) VALUES (?,?,?,0)")
        ->execute([$proveedor_id, $USUARIO['id'], $tipo]);
    $compra_id = (int)$pdo->lastInsertId();

    $total  = 0;
    $stDet  = $pdo->prepare("INSERT INTO compra_detalle (compra_id,producto_id,cantidad,precio_unitario,subtotal) VALUES (?,?,?,?,?)");

    foreach ($items as $it) {
        $pid   = (int)$it['id'];
        $cant  = max(1, (int)$it['cant']);
        $costo = max(0, (float)$it['costo']);
        $sub   = $costo * $cant;
        $total += $sub;

        $stDet->execute([$compra_id, $pid, $cant, $costo, $sub]);

        // Actualiza el precio de compra de referencia del producto
        $pdo->prepare("UPDATE productos SET precio_compra=? WHERE id=?")->execute([$costo, $pid]);

        // KARDEX entrada + aumento de stock
        registrar_kardex($pdo, $pid, 'entrada', 'compra', $compra_id, $cant, $costo);
    }

    $pdo->prepare("UPDATE compras SET total=? WHERE id=?")->execute([$total, $compra_id]);

    $pdo->commit();
    flash('Compra registrada y stock actualizado.', 'success');
    redir('comprobante.php?id=' . $compra_id);

} catch (Exception $ex) {
    $pdo->rollBack();
    flash('Error al procesar la compra: ' . $ex->getMessage(), 'danger');
    redir('nueva.php');
}
