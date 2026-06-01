<?php
/* ============================================================
   modules/compras/nueva.php  -  Registrar compra a proveedor
   Líneas dinámicas (producto, cantidad, costo unitario)
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
$titulo = 'Nueva compra';

$proveedores = $pdo->query("SELECT id,nombre FROM proveedores WHERE activo=1 ORDER BY nombre")->fetchAll();
$prods = $pdo->query("SELECT id,nombre,precio_compra FROM productos WHERE activo=1 ORDER BY nombre")->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="card card-pad">
  <form method="post" action="procesar.php" id="formCompra">
    <div class="form-grid">
      <div class="field"><label>Proveedor</label>
        <select name="proveedor_id" required>
          <?php foreach ($proveedores as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['nombre']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Tipo de compra</label>
        <select name="tipo" required><option value="contado">Contado</option><option value="credito">Crédito</option></select>
      </div>
    </div>

    <div class="section-title" style="margin-top:8px">📦 Productos</div>
    <div id="lineas"></div>
    <button type="button" class="btn btn-ghost btn-sm" onclick="addLinea()">+ Agregar producto</button>

    <div class="cart-total" style="margin-top:18px">
      <span class="lbl">Total compra</span>
      <span class="amt num" id="totalCompra">Q 0.00</span>
    </div>

    <input type="hidden" name="items" id="itemsInput">
    <div style="display:flex;gap:10px;margin-top:14px">
      <button class="btn btn-lg" type="submit" id="btnGuardar" disabled>Guardar compra</button>
      <a class="btn btn-ghost" href="index.php">Cancelar</a>
    </div>
  </form>
</div>

<script>
const PRODS = <?= json_encode($prods) ?>;
const lineasDiv = document.getElementById('lineas');

function optionsHtml() {
  return PRODS.map(p => `<option value="${p.id}" data-costo="${p.precio_compra}">${p.nombre}</option>`).join('');
}
function addLinea() {
  const row = document.createElement('div');
  row.className = 'line-row';
  row.innerHTML = `
    <div class="field" style="margin:0"><label>Producto</label>
      <select class="l-prod" onchange="syncCosto(this)">${optionsHtml()}</select></div>
    <div class="field" style="margin:0"><label>Cantidad</label>
      <input type="number" class="l-cant" min="1" value="1" oninput="calc()"></div>
    <div class="field" style="margin:0"><label>Costo unit.</label>
      <input type="number" class="l-costo" step="0.01" min="0" value="0" oninput="calc()"></div>
    <div class="field" style="margin:0"><label>Subtotal</label>
      <input type="text" class="l-sub" value="Q 0.00" readonly></div>
    <button type="button" class="ci-del" onclick="this.parentNode.remove();calc()">×</button>`;
  lineasDiv.appendChild(row);
  syncCosto(row.querySelector('.l-prod'));
}
function syncCosto(sel) {
  const costo = sel.options[sel.selectedIndex].dataset.costo;
  sel.closest('.line-row').querySelector('.l-costo').value = parseFloat(costo).toFixed(2);
  calc();
}
function calc() {
  let total = 0;
  document.querySelectorAll('.line-row').forEach(r => {
    const cant = parseFloat(r.querySelector('.l-cant').value) || 0;
    const costo = parseFloat(r.querySelector('.l-costo').value) || 0;
    const sub = cant * costo; total += sub;
    r.querySelector('.l-sub').value = 'Q ' + sub.toFixed(2);
  });
  document.getElementById('totalCompra').textContent = 'Q ' + total.toFixed(2);
  document.getElementById('btnGuardar').disabled = document.querySelectorAll('.line-row').length === 0;
}
document.getElementById('formCompra').addEventListener('submit', function (e) {
  const items = [];
  document.querySelectorAll('.line-row').forEach(r => {
    items.push({
      id: parseInt(r.querySelector('.l-prod').value),
      cant: parseInt(r.querySelector('.l-cant').value) || 1,
      costo: parseFloat(r.querySelector('.l-costo').value) || 0
    });
  });
  if (!items.length) { e.preventDefault(); return; }
  document.getElementById('itemsInput').value = JSON.stringify(items);
});
addLinea();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
