<?php
/* ============================================================
   index.php  -  Dashboard / panel principal
   ============================================================ */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
$titulo = 'Dashboard';

$hoy = date('Y-m-d');
$ventasHoy   = $pdo->query("SELECT COALESCE(SUM(total),0) FROM ventas WHERE DATE(fecha)='$hoy' AND estado='activa'")->fetchColumn();
$numVentas   = $pdo->query("SELECT COUNT(*) FROM ventas WHERE DATE(fecha)='$hoy' AND estado='activa'")->fetchColumn();
$numProd     = $pdo->query("SELECT COUNT(*) FROM productos WHERE activo=1")->fetchColumn();
$comprasMes  = $pdo->query("SELECT COALESCE(SUM(total),0) FROM compras WHERE MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW()) AND estado='activa'")->fetchColumn();

$bajoStock = $pdo->query("SELECT codigo,nombre,stock,stock_minimo FROM productos WHERE activo=1 AND stock<=stock_minimo ORDER BY stock ASC LIMIT 6")->fetchAll();
$ultimas   = $pdo->query("SELECT v.id,v.fecha,v.total,v.tipo,c.nombre cliente
                          FROM ventas v JOIN clientes c ON c.id=v.cliente_id
                          WHERE v.estado='activa' ORDER BY v.id DESC LIMIT 6")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="stats">
  <div class="stat"><div class="ico">💵</div><div class="lbl">Ventas de hoy</div><div class="val num"><?= q($ventasHoy) ?></div></div>
  <div class="stat"><div class="ico">🧾</div><div class="lbl">N° de ventas hoy</div><div class="val num"><?= (int)$numVentas ?></div></div>
  <div class="stat"><div class="ico">🏷️</div><div class="lbl">Productos activos</div><div class="val num"><?= (int)$numProd ?></div></div>
  <div class="stat"><div class="ico">📦</div><div class="lbl">Compras del mes</div><div class="val num"><?= q($comprasMes) ?></div></div>
</div>

<div class="grid-2">
  <div class="card card-pad">
    <div class="section-title">🧾 Últimas ventas</div>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>N°</th><th>Cliente</th><th>Tipo</th><th>Fecha</th><th class="text-right">Total</th><th></th></tr></thead>
        <tbody>
        <?php if (!$ultimas): ?>
          <tr><td colspan="6" class="text-center" style="color:var(--muted)">Aún no hay ventas registradas.</td></tr>
        <?php else: foreach ($ultimas as $v): ?>
          <tr>
            <td class="num"><?= e(correlativo('V', $v['id'])) ?></td>
            <td><?= e($v['cliente']) ?></td>
            <td><span class="badge badge-info"><?= e($v['tipo']) ?></span></td>
            <td class="num"><?= e(date('d/m/Y H:i', strtotime($v['fecha']))) ?></td>
            <td class="text-right num"><?= q($v['total']) ?></td>
            <td><a class="btn btn-sm btn-ghost" href="<?= BASE_URL ?>modules/ventas/comprobante.php?id=<?= $v['id'] ?>">Ver</a></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card card-pad">
    <div class="section-title">⚠️ Stock bajo</div>
    <?php if (!$bajoStock): ?>
      <p class="hint">Todo el inventario está por encima del mínimo. 👍</p>
    <?php else: foreach ($bajoStock as $p): ?>
      <div class="cart-row">
        <div class="ci-name"><?= e($p['nombre']) ?><br><span class="hint"><?= e($p['codigo']) ?></span></div>
        <span class="badge badge-danger num"><?= (int)$p['stock'] ?> / min <?= (int)$p['stock_minimo'] ?></span>
      </div>
    <?php endforeach; endif; ?>
    <a class="btn btn-block" style="margin-top:16px" href="<?= BASE_URL ?>modules/compras/nueva.php">+ Registrar compra</a>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
