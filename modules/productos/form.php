<?php
/* modules/productos/form.php  -  Crear / editar producto */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$cats = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
$p = ['codigo'=>'','nombre'=>'','descripcion'=>'','categoria_id'=>'','precio_compra'=>'0','precio_venta'=>'0','stock'=>'0','stock_minimo'=>'5'];

if ($id) {
    $st = $pdo->prepare("SELECT * FROM productos WHERE id=?");
    $st->execute([$id]);
    $p = $st->fetch() ?: $p;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        trim($_POST['codigo']), trim($_POST['nombre']), trim($_POST['descripcion']),
        $_POST['categoria_id'] ?: null,
        (float)$_POST['precio_compra'], (float)$_POST['precio_venta'],
        (int)$_POST['stock'], (int)$_POST['stock_minimo'],
    ];
    try {
        if ($id) {
            $pdo->prepare("UPDATE productos SET codigo=?,nombre=?,descripcion=?,categoria_id=?,precio_compra=?,precio_venta=?,stock=?,stock_minimo=? WHERE id=?")
                ->execute([...$d, $id]);
        } else {
            $pdo->prepare("INSERT INTO productos (codigo,nombre,descripcion,categoria_id,precio_compra,precio_venta,stock,stock_minimo) VALUES (?,?,?,?,?,?,?,?)")
                ->execute($d);
        }
        flash('Producto guardado.', 'success');
        redir('index.php');
    } catch (PDOException $ex) {
        flash('El código ya existe.', 'danger');
    }
}
$titulo = $id ? 'Editar producto' : 'Nuevo producto';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card card-pad" style="max-width:760px">
  <form method="post">
    <div class="form-grid">
      <div class="field"><label>Código</label><input name="codigo" required value="<?= e($p['codigo']) ?>"></div>
      <div class="field"><label>Categoría</label>
        <select name="categoria_id">
          <option value="">— Sin categoría —</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $p['categoria_id']==$c['id']?'selected':'' ?>><?= e($c['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field full"><label>Nombre</label><input name="nombre" required value="<?= e($p['nombre']) ?>"></div>
      <div class="field full"><label>Descripción</label><input name="descripcion" value="<?= e($p['descripcion']) ?>"></div>
      <div class="field"><label>Precio de compra (Q)</label><input type="number" step="0.01" name="precio_compra" value="<?= e($p['precio_compra']) ?>"></div>
      <div class="field"><label>Precio de venta (Q)</label><input type="number" step="0.01" name="precio_venta" value="<?= e($p['precio_venta']) ?>"></div>
      <div class="field"><label>Stock inicial</label><input type="number" name="stock" value="<?= e($p['stock']) ?>"></div>
      <div class="field"><label>Stock mínimo</label><input type="number" name="stock_minimo" value="<?= e($p['stock_minimo']) ?>"></div>
    </div>
    <div style="display:flex;gap:10px;margin-top:8px">
      <button class="btn" type="submit">Guardar</button>
      <a class="btn btn-ghost" href="index.php">Cancelar</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
