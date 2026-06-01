<?php
/* modules/ventas/index.php  -  Listado de ventas + reporte */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
$titulo = 'Ventas';

$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');

$st = $pdo->prepare("SELECT v.*, c.nombre cliente FROM ventas v
                     JOIN clientes c ON c.id=v.cliente_id
                     WHERE DATE(v.fecha) BETWEEN ? AND ?
                     ORDER BY v.id DESC");
$st->execute([$desde, $hasta]);
$rows = $st->fetchAll();
$total = array_sum(array_map(fn($r) => $r['estado']==='activa' ? $r['total'] : 0, $rows));
include __DIR__ . '/../../includes/header.php';
?>
<div class="toolbar">
  <form method="get" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap">
    <div class="field" style="margin:0"><label>Desde</label><input type="date" name="desde" value="<?= e($desde) ?>"></div>
    <div class="field" style="margin:0"><label>Hasta</label><input type="date" name="hasta" value="<?= e($hasta) ?>"></div>
    <button class="btn" type="submit">Filtrar</button>
  </form>
  <a class="btn btn-accent" href="nueva.php">+ Nueva venta</a>
</div>

<div class="stats" style="grid-template-columns:repeat(3,1fr)">
  <div class="stat"><div class="ico">🧾</div><div class="lbl">Ventas en rango</div><div class="val num"><?= count($rows) ?></div></div>
  <div class="stat"><div class="ico">💵</div><div class="lbl">Total facturado</div><div class="val num"><?= q($total) ?></div></div>
  <div class="stat"><div class="ico">📅</div><div class="lbl">Periodo</div><div class="val num" style="font-size:16px"><?= e($desde) ?><br><?= e($hasta) ?></div></div>
</div>

<div class="table-wrap card">
  <table class="tbl">
    <thead><tr><th>N°</th><th>Cliente</th><th>Tipo</th><th>Fecha</th><th class="text-center">Estado</th><th class="text-right">Total</th><th></th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="7" class="text-center" style="color:var(--muted)">Sin ventas en el periodo.</td></tr>
    <?php else: foreach ($rows as $r): ?>
      <tr>
        <td class="num"><?= e(correlativo('V',$r['id'])) ?></td>
        <td><?= e($r['cliente']) ?></td>
        <td><span class="badge badge-info"><?= e($r['tipo']) ?></span></td>
        <td class="num"><?= e(date('d/m/Y H:i', strtotime($r['fecha']))) ?></td>
        <td class="text-center"><span class="badge <?= $r['estado']==='activa'?'badge-ok':'badge-danger' ?>"><?= e($r['estado']) ?></span></td>
        <td class="text-right num"><?= q($r['total']) ?></td>
        <td class="text-right"><a class="btn btn-sm btn-ghost" href="comprobante.php?id=<?= $r['id'] ?>">Comprobante</a></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
