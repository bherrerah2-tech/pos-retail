<?php
/* modules/productos/index.php  -  Listado de productos */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
$titulo = 'Productos';

if (isset($_GET['del'])) {
    $pdo->prepare("UPDATE productos SET activo=0 WHERE id=?")->execute([(int)$_GET['del']]);
    flash('Producto desactivado.', 'info');
    redir('index.php');
}
$prods = $pdo->query("SELECT p.*, c.nombre cat FROM productos p
                      LEFT JOIN categorias c ON c.id=p.categoria_id
                      WHERE p.activo=1 ORDER BY p.nombre")->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="toolbar">
  <div class="section-title">🏷️ Catálogo de productos</div>
  <a class="btn" href="form.php">+ Nuevo producto</a>
</div>
<div class="table-wrap card">
  <table class="tbl">
    <thead><tr><th>Código</th><th>Producto</th><th>Categoría</th><th class="text-right">P. Compra</th>
      <th class="text-right">P. Venta</th><th class="text-center">Stock</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($prods as $p): ?>
      <tr>
        <td class="num"><?= e($p['codigo']) ?></td>
        <td><?= e($p['nombre']) ?></td>
        <td><?= e($p['cat'] ?? '—') ?></td>
        <td class="text-right num"><?= q($p['precio_compra']) ?></td>
        <td class="text-right num"><?= q($p['precio_venta']) ?></td>
        <td class="text-center">
          <span class="badge <?= $p['stock']<=$p['stock_minimo']?'badge-danger':'badge-ok' ?> num"><?= (int)$p['stock'] ?></span>
        </td>
        <td class="text-right">
          <a class="btn btn-sm btn-ghost" href="form.php?id=<?= $p['id'] ?>">Editar</a>
          <a class="btn btn-sm btn-danger" href="?del=<?= $p['id'] ?>" onclick="return confirm('¿Desactivar producto?')">×</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
