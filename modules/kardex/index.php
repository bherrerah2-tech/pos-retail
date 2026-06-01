<?php
/* ============================================================
   modules/kardex/index.php  -  Kardex de productos
   Muestra los movimientos de inventario (entradas/salidas)
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
$titulo = 'Kardex de productos';

$productos = $pdo->query("SELECT id,codigo,nombre,stock FROM productos WHERE activo=1 ORDER BY nombre")->fetchAll();
$prod_id   = (int)($_GET['producto_id'] ?? 0);

// Si no se eligió producto, toma el primero disponible
if (!$prod_id && $productos) $prod_id = (int)$productos[0]['id'];

$movs = [];
$prodSel = null;
if ($prod_id) {
    foreach ($productos as $p) if ((int)$p['id'] === $prod_id) $prodSel = $p;
    $st = $pdo->prepare(
        "SELECT k.*, 
                CASE k.origen
                    WHEN 'compra' THEN 'Compra'
                    WHEN 'venta' THEN 'Venta'
                    WHEN 'devolucion_compra' THEN 'Devolución a proveedor'
                    ELSE 'Ajuste' END AS origen_txt
         FROM kardex k WHERE k.producto_id=? ORDER BY k.fecha ASC, k.id ASC");
    $st->execute([$prod_id]);
    $movs = $st->fetchAll();
}

$entradas = array_sum(array_map(fn($m) => $m['tipo_movimiento']==='entrada' ? $m['cantidad'] : 0, $movs));
$salidas  = array_sum(array_map(fn($m) => $m['tipo_movimiento']==='salida'  ? $m['cantidad'] : 0, $movs));

include __DIR__ . '/../../includes/header.php';
?>
<div class="card card-pad">
  <form method="get" class="form-grid" style="align-items:end">
    <div class="field" style="margin:0">
      <label>Producto</label>
      <select name="producto_id" onchange="this.form.submit()">
        <?php foreach ($productos as $p): ?>
          <option value="<?= $p['id'] ?>" <?= $p['id']==$prod_id?'selected':'' ?>>
            <?= e($p['codigo']) ?> — <?= e($p['nombre']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>
</div>

<?php if ($prodSel): ?>
<div class="stats" style="grid-template-columns:repeat(3,1fr);margin-top:16px;margin-bottom:0">
  <div class="stat"><div class="ico">⬇️</div><div class="lbl">Entradas</div><div class="val num">+<?= (int)$entradas ?></div></div>
  <div class="stat"><div class="ico">⬆️</div><div class="lbl">Salidas</div><div class="val num">−<?= (int)$salidas ?></div></div>
  <div class="stat"><div class="ico">📦</div><div class="lbl">Existencia actual</div><div class="val num"><?= (int)$prodSel['stock'] ?></div></div>
</div>

<div class="card" style="margin-top:16px">
  <table class="tbl">
    <thead>
      <tr><th>Fecha</th><th>Movimiento</th><th>Origen</th><th>Ref.</th>
          <th class="text-right">Entrada</th><th class="text-right">Salida</th>
          <th class="text-right">Costo unit.</th><th class="text-right">Saldo</th></tr>
    </thead>
    <tbody>
      <?php if (!$movs): ?>
        <tr><td colspan="8" class="text-center" style="color:var(--muted)">Este producto aún no tiene movimientos.</td></tr>
      <?php endif; ?>
      <?php foreach ($movs as $m): ?>
        <tr>
          <td class="num"><?= e(date('d/m/Y H:i', strtotime($m['fecha']))) ?></td>
          <td>
            <span class="badge <?= $m['tipo_movimiento']==='entrada'?'badge-ok':'badge-warn' ?>">
              <?= $m['tipo_movimiento']==='entrada'?'ENTRADA':'SALIDA' ?>
            </span>
          </td>
          <td><?= e($m['origen_txt']) ?></td>
          <td class="num"><?= $m['referencia_id'] ? '#'.(int)$m['referencia_id'] : '—' ?></td>
          <td class="text-right num"><?= $m['tipo_movimiento']==='entrada' ? '+'.(int)$m['cantidad'] : '' ?></td>
          <td class="text-right num"><?= $m['tipo_movimiento']==='salida'  ? '−'.(int)$m['cantidad'] : '' ?></td>
          <td class="text-right num"><?= q($m['costo_unitario']) ?></td>
          <td class="text-right num"><b><?= (int)$m['saldo'] ?></b></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
  <div class="card card-pad"><p style="color:var(--muted)">No hay productos registrados todavía.</p></div>
<?php endif; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
