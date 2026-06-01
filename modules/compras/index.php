<?php
/* ============================================================
   modules/compras/index.php  -  Listado de compras
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
$titulo = 'Compras';

$compras = $pdo->query(
    "SELECT c.*, pr.nombre proveedor, u.nombre usuario,
            (SELECT COUNT(*) FROM devoluciones_compra d WHERE d.compra_id=c.id) AS devoluciones
     FROM compras c
     JOIN proveedores pr ON pr.id=c.proveedor_id
     JOIN usuarios u     ON u.id=c.usuario_id
     ORDER BY c.fecha DESC"
)->fetchAll();

$totalMes = $pdo->query(
    "SELECT COALESCE(SUM(total),0) FROM compras
     WHERE MONTH(fecha)=MONTH(CURDATE()) AND YEAR(fecha)=YEAR(CURDATE())"
)->fetchColumn();

include __DIR__ . '/../../includes/header.php';
?>
<div class="toolbar">
  <div class="stats" style="grid-template-columns:repeat(2,1fr);margin-bottom:0;flex:1">
    <div class="stat"><div class="ico">📦</div><div class="lbl">Compras registradas</div><div class="val num"><?= count($compras) ?></div></div>
    <div class="stat"><div class="ico">💵</div><div class="lbl">Comprado este mes</div><div class="val num"><?= q($totalMes) ?></div></div>
  </div>
  <a class="btn btn-accent" href="nueva.php">+ Nueva compra</a>
</div>

<div class="card">
  <table class="tbl">
    <thead>
      <tr><th>No.</th><th>Fecha</th><th>Proveedor</th><th>Tipo</th>
          <th class="text-right">Total</th><th>Registró</th><th class="text-right">Acciones</th></tr>
    </thead>
    <tbody>
      <?php if (!$compras): ?>
        <tr><td colspan="7" class="text-center" style="color:var(--muted)">Aún no hay compras registradas.</td></tr>
      <?php endif; ?>
      <?php foreach ($compras as $c): ?>
        <tr>
          <td class="num"><?= e(correlativo('C', $c['id'])) ?></td>
          <td class="num"><?= e(date('d/m/Y H:i', strtotime($c['fecha']))) ?></td>
          <td><?= e($c['proveedor']) ?></td>
          <td><span class="badge <?= $c['tipo']==='credito'?'badge-warn':'badge-ok' ?>"><?= e(strtoupper($c['tipo'])) ?></span></td>
          <td class="text-right num"><?= q($c['total']) ?></td>
          <td><?= e($c['usuario']) ?></td>
          <td class="text-right">
            <a class="btn btn-ghost btn-sm" href="comprobante.php?id=<?= $c['id'] ?>">Ver</a>
            <a class="btn btn-sm" href="devolucion.php?compra_id=<?= $c['id'] ?>">Devolver</a>
            <?php if ($c['devoluciones']): ?><span class="badge badge-info">↩ <?= (int)$c['devoluciones'] ?></span><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
