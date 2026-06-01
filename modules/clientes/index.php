<?php
/* modules/clientes/index.php  -  Clientes (lista + alta/edición) */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
$titulo = 'Clientes';

if (isset($_GET['del'])) {
    $pdo->prepare("UPDATE clientes SET activo=0 WHERE id=?")->execute([(int)$_GET['del']]);
    flash('Cliente desactivado.', 'info'); redir('index.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nit = trim($_POST['nit']) ?: 'CF';
    $d = [trim($_POST['nombre']), $nit, trim($_POST['telefono']), trim($_POST['email']), trim($_POST['direccion'])];
    if ($id) $pdo->prepare("UPDATE clientes SET nombre=?,nit=?,telefono=?,email=?,direccion=? WHERE id=?")->execute([...$d,$id]);
    else     $pdo->prepare("INSERT INTO clientes (nombre,nit,telefono,email,direccion) VALUES (?,?,?,?,?)")->execute($d);
    flash('Cliente guardado.', 'success'); redir('index.php');
}
$edit = null;
if (isset($_GET['id'])) { $st=$pdo->prepare("SELECT * FROM clientes WHERE id=?"); $st->execute([(int)$_GET['id']]); $edit=$st->fetch(); }
$rows = $pdo->query("SELECT * FROM clientes WHERE activo=1 ORDER BY nombre")->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="grid-2">
  <div class="card card-pad">
    <div class="section-title">👥 Listado</div>
    <div class="table-wrap"><table class="tbl">
      <thead><tr><th>Nombre</th><th>NIT</th><th>Teléfono</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['nombre']) ?></td><td class="num"><?= e($r['nit']) ?></td><td class="num"><?= e($r['telefono']) ?></td>
        <td class="text-right"><a class="btn btn-sm btn-ghost" href="?id=<?= $r['id'] ?>">Editar</a>
        <a class="btn btn-sm btn-danger" href="?del=<?= $r['id'] ?>" onclick="return confirm('¿Desactivar?')">×</a></td></tr>
      <?php endforeach; ?>
      </tbody></table></div>
  </div>
  <div class="card card-pad">
    <div class="section-title"><?= $edit?'✏️ Editar':'➕ Nuevo' ?> cliente</div>
    <form method="post">
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
      <div class="field"><label>Nombre</label><input name="nombre" required value="<?= e($edit['nombre'] ?? '') ?>"></div>
      <div class="field"><label>NIT</label><input name="nit" placeholder="CF" value="<?= e($edit['nit'] ?? '') ?>"></div>
      <div class="field"><label>Teléfono</label><input name="telefono" value="<?= e($edit['telefono'] ?? '') ?>"></div>
      <div class="field"><label>Email</label><input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></div>
      <div class="field"><label>Dirección</label><input name="direccion" value="<?= e($edit['direccion'] ?? '') ?>"></div>
      <button class="btn btn-block" type="submit">Guardar</button>
      <?php if ($edit): ?><a class="btn btn-ghost btn-block" style="margin-top:8px" href="index.php">Cancelar</a><?php endif; ?>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
