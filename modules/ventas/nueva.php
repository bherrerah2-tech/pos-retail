<?php
/* ============================================================
   modules/ventas/nueva.php  -  Punto de venta (POS)
   Pantalla interactiva: búsqueda, carrito dinámico y total vivo
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
$titulo = 'Nueva venta';

$prods = $pdo->query("SELECT id,codigo,nombre,precio_venta,stock FROM productos WHERE activo=1 ORDER BY nombre")->fetchAll();
$clientes = $pdo->query("SELECT id,nombre,nit FROM clientes WHERE activo=1 ORDER BY nombre")->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="pos">
  <!-- COLUMNA IZQUIERDA: productos -->
  <div class="card card-pad">
    <div class="pos-search field" style="margin-bottom:0">
      <label>Buscar producto (nombre o código)</label>
      <input type="text" id="buscar" placeholder="Escribe para filtrar..." autocomplete="off">
    </div>
    <div class="prod-grid" id="prodGrid"></div>
  </div>

  <!-- COLUMNA DERECHA: carrito -->
  <div class="card card-pad cart">
    <div class="section-title">🛒 Carrito</div>
    <form method="post" action="procesar.php" id="formVenta">
      <div class="field">
        <label>Cliente</label>
        <select name="cliente_id" required>
          <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['id'] ?>"><?= e($c['nombre']) ?> (<?= e($c['nit']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label>Tipo de venta</label>
        <select name="tipo" required>
          <option value="contado">Contado</option>
          <option value="credito">Crédito</option>
        </select>
      </div>

      <div class="cart-items" id="cartItems">
        <div class="cart-empty" id="cartEmpty">Toca un producto para agregarlo.</div>
      </div>

      <div class="cart-total">
        <span class="lbl">Total</span>
        <span class="amt num" id="cartTotal">Q 0.00</span>
      </div>

      <input type="hidden" name="items" id="itemsInput">
      <button class="btn btn-block btn-lg" type="submit" id="btnPagar" style="margin-top:14px" disabled>
        Cobrar y generar comprobante
      </button>
    </form>
  </div>
</div>

<script>
/* Productos disponibles (inyectados desde PHP) */
const PRODUCTOS = <?= json_encode($prods) ?>;
const cart = {};   // id -> {id,nombre,precio,cant,stock}

const grid   = document.getElementById('prodGrid');
const buscar = document.getElementById('buscar');

function renderGrid(filtro = '') {
  const f = filtro.toLowerCase();
  grid.innerHTML = '';
  PRODUCTOS.filter(p =>
      p.nombre.toLowerCase().includes(f) || p.codigo.toLowerCase().includes(f)
  ).forEach(p => {
    const out = parseInt(p.stock) <= 0;
    const div = document.createElement('div');
    div.className = 'prod-card' + (out ? ' out' : '');
    div.innerHTML = `<div class="pc-name">${p.nombre}</div>
                     <div class="pc-price">Q ${parseFloat(p.precio_venta).toFixed(2)}</div>
                     <div class="pc-stock">Stock: ${p.stock} · ${p.codigo}</div>`;
    if (!out) div.onclick = () => addItem(p);
    grid.appendChild(div);
  });
}

function addItem(p) {
  const id = p.id;
  if (!cart[id]) cart[id] = { id, nombre: p.nombre, precio: parseFloat(p.precio_venta), cant: 0, stock: parseInt(p.stock) };
  if (cart[id].cant < cart[id].stock) cart[id].cant++;
  renderCart();
}
function setCant(id, val) {
  const it = cart[id];
  it.cant = Math.max(0, Math.min(it.stock, parseInt(val) || 0));
  if (it.cant === 0) delete cart[id];
  renderCart();
}
function renderCart() {
  const cont = document.getElementById('cartItems');
  const ids = Object.keys(cart);
  let total = 0;
  if (!ids.length) {
    cont.innerHTML = '<div class="cart-empty">Toca un producto para agregarlo.</div>';
  } else {
    cont.innerHTML = '';
    ids.forEach(id => {
      const it = cart[id]; const sub = it.precio * it.cant; total += sub;
      const row = document.createElement('div');
      row.className = 'cart-row';
      row.innerHTML = `
        <div class="ci-name">${it.nombre}<br><span class="hint">Q ${it.precio.toFixed(2)} c/u</span></div>
        <div class="qty">
          <button type="button" onclick="setCant(${id}, ${it.cant - 1})">−</button>
          <input type="text" value="${it.cant}" onchange="setCant(${id}, this.value)">
          <button type="button" onclick="setCant(${id}, ${it.cant + 1})">+</button>
        </div>
        <span class="ci-sub num">Q ${sub.toFixed(2)}</span>
        <button type="button" class="ci-del" onclick="setCant(${id},0)">×</button>`;
      cont.appendChild(row);
    });
  }
  document.getElementById('cartTotal').textContent = 'Q ' + total.toFixed(2);
  document.getElementById('btnPagar').disabled = ids.length === 0;
}

buscar.addEventListener('input', e => renderGrid(e.target.value));

document.getElementById('formVenta').addEventListener('submit', function (e) {
  const items = Object.values(cart).map(it => ({ id: it.id, cant: it.cant }));
  if (!items.length) { e.preventDefault(); return; }
  document.getElementById('itemsInput').value = JSON.stringify(items);
});

renderGrid();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
