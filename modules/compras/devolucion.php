<?php
/* ============================================================
   modules/compras/devolucion.php  -  Devolución al proveedor
   - Selecciona productos/cantidades de una compra a devolver
   - Inserta devoluciones_compra + detalle
   - Descuenta inventario y registra KARDEX (salida)
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

$compra_id = (int)($_GET['compra_id'] ?? $_POST['compra_id'] ?? 0);

$st = $pdo->prepare("SELECT c.*, pr.nombre proveedor FROM compras c
                     JOIN proveedores pr ON pr.id=c.proveedor_id WHERE c.id=?");
$st->execute([$compra_id]);
$compra = $st->fetch();
if (!$compra) { flash('Compra no encontrada.', 'danger'); redir('index.php'); }

/* Líneas de la compra con la cantidad ya devuelta de cada producto */
$lineas = $pdo->prepare(
    "SELECT cd.producto_id, p.nombre, cd.cantidad, cd.precio_unitario,
            COALESCE((SELECT SUM(dcd.cantidad)
                      FROM devolucion_compra_detalle dcd
                      JOIN devoluciones_compra dc ON dc.id=dcd.devolucion_id
                      WHERE dc.compra_id=cd.compra_id AND dcd.producto_id=cd.producto_id),0) AS devuelto
     FROM compra_detalle cd
     JOIN productos p ON p.id=cd.producto_id
     WHERE cd.compra_id=?");
$lineas->execute([$compra_id]);
$lineas = $lineas->fetchAll();

/* ---------- PROCESAR DEVOLUCIÓN ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $motivo = trim($_POST['motivo'] ?? '');
    $cantidades = $_POST['cant'] ?? [];   // [producto_id => cantidad]
    $disponible = [];
    $precios = [];
    foreach ($lineas as $l) {
        $disponible[$l['producto_id']] = (int)$l['cantidad'] - (int)$l['devuelto'];
        $precios[$l['producto_id']]    = (float)$l['precio_unitario'];
    }

    try {
        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO devoluciones_compra (compra_id, usuario_id, motivo, total) VALUES (?,?,?,0)")
            ->execute([$compra_id, $USUARIO['id'], $motivo]);
        $dev_id = (int)$pdo->lastInsertId();

        $total = 0; $cuenta = 0;
        $stDet = $pdo->prepare("INSERT INTO devolucion_compra_detalle (devolucion_id,producto_id,cantidad,precio_unitario,subtotal) VALUES (?,?,?,?,?)");

        foreach ($cantidades as $pid => $cant) {
            $pid = (int)$pid; $cant = (int)$cant;
            if ($cant <= 0) continue;
            $max = $disponible[$pid] ?? 0;
            if ($cant > $max) throw new Exception("No puedes devolver más de lo comprado/disponible.");
            $precio = $precios[$pid] ?? 0;
            $sub = $precio * $cant; $total += $sub; $cuenta++;
            $stDet->execute([$dev_id, $pid, $cant, $precio, $sub]);
            // KARDEX salida + descuento de stock
            registrar_kardex($pdo, $pid, 'salida', 'devolucion_compra', $dev_id, $cant, $precio);
        }

        if ($cuenta === 0) throw new Exception("No seleccionaste cantidades a devolver.");

        $pdo->prepare("UPDATE devoluciones_compra SET total=? WHERE id=?")->execute([$total, $dev_id]);
        $pdo->commit();
        flash('Devolución registrada y stock actualizado.', 'success');
        redir('comprobante.php?id=' . $compra_id);

    } catch (Exception $ex) {
        $pdo->rollBack();
        flash('Error en la devolución: ' . $ex->getMessage(), 'danger');
        redir('devolucion.php?compra_id=' . $compra_id);
    }
}

$titulo = 'Devolución de ' . correlativo('C', $compra_id);
include __DIR__ . '/../../includes/header.php';
?>
<div class="card card-pad">
  <div class="section-title">Devolución al proveedor: <?= e($compra['proveedor']) ?></div>
  <p style="color:var(--muted)">Indica cuántas unidades de cada producto vas a devolver. El sistema descontará el inventario y lo registrará en el Kardex.</p>

  <form method="post" action="devolucion.php">
    <input type="hidden" name="compra_id" value="<?= $compra_id ?>">

    <table class="tbl">
      <thead>
        <tr><th>Producto</th><th class="text-right">Comprado</th><th class="text-right">Ya devuelto</th>
            <th class="text-right">Disponible</th><th class="text-right">Costo</th><th style="width:130px">Devolver</th></tr>
      </thead>
      <tbody>
        <?php foreach ($lineas as $l): $disp = (int)$l['cantidad'] - (int)$l['devuelto']; ?>
          <tr>
            <td><?= e($l['nombre']) ?></td>
            <td class="text-right num"><?= (int)$l['cantidad'] ?></td>
            <td class="text-right num"><?= (int)$l['devuelto'] ?></td>
            <td class="text-right num"><b><?= $disp ?></b></td>
            <td class="text-right num"><?= q($l['precio_unitario']) ?></td>
            <td>
              <input type="number" name="cant[<?= $l['producto_id'] ?>]" min="0" max="<?= $disp ?>"
                     value="0" <?= $disp <= 0 ? 'disabled' : '' ?> style="width:100%">
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="field" style="margin-top:14px">
      <label>Motivo (opcional)</label>
      <input type="text" name="motivo" placeholder="Producto dañado, error en pedido, etc.">
    </div>

    <div style="display:flex;gap:10px;margin-top:14px">
      <button class="btn btn-lg" type="submit">Registrar devolución</button>
      <a class="btn btn-ghost" href="comprobante.php?id=<?= $compra_id ?>">Cancelar</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
