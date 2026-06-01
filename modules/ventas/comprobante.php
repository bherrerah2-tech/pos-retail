<?php
/* ============================================================
   modules/ventas/comprobante.php
   Muestra el COMPROBANTE DE VENTA y el COMPROBANTE DE PAGO
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT v.*, c.nombre cliente, c.nit, u.nombre vendedor
                     FROM ventas v JOIN clientes c ON c.id=v.cliente_id
                     JOIN usuarios u ON u.id=v.usuario_id WHERE v.id=?");
$st->execute([$id]);
$v = $st->fetch();
if (!$v) { flash('Venta no encontrada.', 'danger'); redir('index.php'); }

$det = $pdo->prepare("SELECT d.*, p.nombre FROM venta_detalle d JOIN productos p ON p.id=d.producto_id WHERE d.venta_id=?");
$det->execute([$id]); $det = $det->fetchAll();

$pago = $pdo->prepare("SELECT * FROM pagos WHERE venta_id=?"); $pago->execute([$id]); $pago = $pago->fetch();

$titulo = 'Comprobante ' . correlativo('V', $id);
include __DIR__ . '/../../includes/header.php';
?>
<div class="grid-2">
  <!-- COMPROBANTE DE VENTA -->
  <div class="card card-pad">
    <div class="receipt" id="recVenta">
      <h3>POS Retail</h3>
      <div class="r-sub">COMPROBANTE DE VENTA</div>
      <hr>
      <table>
        <tr><td>No.</td><td class="text-right num"><?= e(correlativo('V',$v['id'])) ?></td></tr>
        <tr><td>Fecha</td><td class="text-right num"><?= e(date('d/m/Y H:i', strtotime($v['fecha']))) ?></td></tr>
        <tr><td>Cliente</td><td class="text-right"><?= e($v['cliente']) ?></td></tr>
        <tr><td>NIT</td><td class="text-right num"><?= e($v['nit']) ?></td></tr>
        <tr><td>Tipo</td><td class="text-right"><?= e(strtoupper($v['tipo'])) ?></td></tr>
        <tr><td>Vendedor</td><td class="text-right"><?= e($v['vendedor']) ?></td></tr>
      </table>
      <hr>
      <table>
        <tr><td><b>Cant</b></td><td><b>Producto</b></td><td class="text-right"><b>Subtotal</b></td></tr>
        <?php foreach ($det as $d): ?>
          <tr><td class="num"><?= (int)$d['cantidad'] ?></td><td><?= e($d['nombre']) ?></td>
              <td class="text-right num"><?= q($d['subtotal']) ?></td></tr>
        <?php endforeach; ?>
      </table>
      <hr>
      <table><tr><td class="r-total">TOTAL</td><td class="text-right r-total"><?= q($v['total']) ?></td></tr></table>
      <div class="r-foot">¡Gracias por su compra!<br>Análisis de Sistemas I</div>
    </div>
  </div>

  <!-- COMPROBANTE DE PAGO -->
  <div class="card card-pad">
    <div class="receipt" id="recPago">
      <h3>POS Retail</h3>
      <div class="r-sub">COMPROBANTE DE PAGO</div>
      <hr>
      <?php if ($pago): ?>
        <table>
          <tr><td>Recibo</td><td class="text-right num"><?= e(correlativo('P',$pago['id'])) ?></td></tr>
          <tr><td>Ref. Venta</td><td class="text-right num"><?= e(correlativo('V',$v['id'])) ?></td></tr>
          <tr><td>Fecha</td><td class="text-right num"><?= e(date('d/m/Y H:i', strtotime($pago['fecha']))) ?></td></tr>
          <tr><td>Método</td><td class="text-right"><?= e(strtoupper($pago['metodo'])) ?></td></tr>
          <tr><td>Cliente</td><td class="text-right"><?= e($v['cliente']) ?></td></tr>
        </table>
        <hr>
        <table><tr><td class="r-total">PAGADO</td><td class="text-right r-total"><?= q($pago['monto']) ?></td></tr></table>
        <div class="r-foot">Pago recibido conforme.</div>
      <?php else: ?>
        <div class="alert alert-warning" style="margin-top:10px">
          Venta a <b>CRÉDITO</b>: el pago queda pendiente, por lo que aún no existe comprobante de pago.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="print-actions">
  <button class="btn" onclick="window.print()">🖨️ Imprimir</button>
  <a class="btn btn-accent" href="nueva.php">+ Nueva venta</a>
  <a class="btn btn-ghost" href="index.php">Ver ventas</a>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
