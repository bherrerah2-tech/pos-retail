<?php
/* ============================================================
   modules/compras/comprobante.php  -  Detalle / voucher de compra
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT c.*, pr.nombre proveedor, pr.nit, u.nombre usuario
                     FROM compras c JOIN proveedores pr ON pr.id=c.proveedor_id
                     JOIN usuarios u ON u.id=c.usuario_id WHERE c.id=?");
$st->execute([$id]);
$c = $st->fetch();
if (!$c) { flash('Compra no encontrada.', 'danger'); redir('index.php'); }

$det = $pdo->prepare("SELECT d.*, p.nombre FROM compra_detalle d JOIN productos p ON p.id=d.producto_id WHERE d.compra_id=?");
$det->execute([$id]); $det = $det->fetchAll();

// Devoluciones asociadas
$devs = $pdo->prepare("SELECT * FROM devoluciones_compra WHERE compra_id=? ORDER BY fecha");
$devs->execute([$id]); $devs = $devs->fetchAll();

$titulo = 'Compra ' . correlativo('C', $id);
include __DIR__ . '/../../includes/header.php';
?>
<div class="grid-2">
  <div class="card card-pad">
    <div class="receipt" id="recCompra">
      <h3>POS Retail</h3>
      <div class="r-sub">COMPROBANTE DE COMPRA</div>
      <hr>
      <table>
        <tr><td>No.</td><td class="text-right num"><?= e(correlativo('C',$c['id'])) ?></td></tr>
        <tr><td>Fecha</td><td class="text-right num"><?= e(date('d/m/Y H:i', strtotime($c['fecha']))) ?></td></tr>
        <tr><td>Proveedor</td><td class="text-right"><?= e($c['proveedor']) ?></td></tr>
        <tr><td>NIT</td><td class="text-right num"><?= e($c['nit']) ?></td></tr>
        <tr><td>Tipo</td><td class="text-right"><?= e(strtoupper($c['tipo'])) ?></td></tr>
        <tr><td>Registró</td><td class="text-right"><?= e($c['usuario']) ?></td></tr>
      </table>
      <hr>
      <table>
        <tr><td><b>Cant</b></td><td><b>Producto</b></td><td class="text-right"><b>Costo</b></td><td class="text-right"><b>Subtotal</b></td></tr>
        <?php foreach ($det as $d): ?>
          <tr><td class="num"><?= (int)$d['cantidad'] ?></td><td><?= e($d['nombre']) ?></td>
              <td class="text-right num"><?= q($d['precio_unitario']) ?></td>
              <td class="text-right num"><?= q($d['subtotal']) ?></td></tr>
        <?php endforeach; ?>
      </table>
      <hr>
      <table><tr><td class="r-total">TOTAL</td><td class="text-right r-total"><?= q($c['total']) ?></td></tr></table>
      <div class="r-foot">Documento interno de compra<br>Análisis de Sistemas I</div>
    </div>
  </div>

  <div class="card card-pad">
    <div class="section-title">Acciones</div>
    <p style="color:var(--muted)">Registra una devolución al proveedor si algún producto llegó dañado o de más.</p>
    <a class="btn btn-accent" href="devolucion.php?compra_id=<?= $c['id'] ?>">↩ Registrar devolución</a>

    <div class="section-title" style="margin-top:22px">Devoluciones de esta compra</div>
    <?php if (!$devs): ?>
      <p style="color:var(--muted)">No hay devoluciones registradas.</p>
    <?php else: ?>
      <table class="tbl">
        <thead><tr><th>No.</th><th>Fecha</th><th>Motivo</th><th class="text-right">Total</th></tr></thead>
        <tbody>
        <?php foreach ($devs as $dv): ?>
          <tr><td class="num"><?= e(correlativo('D',$dv['id'])) ?></td>
              <td class="num"><?= e(date('d/m/Y', strtotime($dv['fecha']))) ?></td>
              <td><?= e($dv['motivo'] ?: '—') ?></td>
              <td class="text-right num"><?= q($dv['total']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<div class="print-actions">
  <button class="btn" onclick="window.print()">🖨️ Imprimir</button>
  <a class="btn btn-ghost" href="index.php">Ver compras</a>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
