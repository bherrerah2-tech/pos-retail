<?php
/* ============================================================
   modules/login/index.php  -  Inicio de sesión
   Regla: 3 intentos fallidos => bloquea el usuario
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

// Si ya hay sesión, va al dashboard
if (!empty($_SESSION['usuario'])) redir(BASE_URL . 'index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare("SELECT * FROM usuarios WHERE username = ? AND activo = 1");
    $st->execute([$username]);
    $u = $st->fetch();

    if (!$u) {
        $error = 'Usuario o contraseña incorrectos.';
    } elseif ((int)$u['bloqueado'] === 1) {
        $error = 'Tu usuario está BLOQUEADO por 3 intentos fallidos. Usa "¿Olvidaste tu contraseña?" para reactivarlo.';
    } elseif (password_verify($password, $u['password_hash'])) {
        // Acceso correcto: reinicia contador y crea sesión
        $pdo->prepare("UPDATE usuarios SET intentos_fallidos = 0 WHERE id = ?")->execute([$u['id']]);
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id' => $u['id'], 'nombre' => $u['nombre'],
            'username' => $u['username'], 'rol' => $u['rol'],
        ];
        flash('¡Bienvenido(a), ' . $u['nombre'] . '!', 'success');
        redir(BASE_URL . 'index.php');
    } else {
        // Contraseña incorrecta: suma intento
        $intentos = (int)$u['intentos_fallidos'] + 1;
        if ($intentos >= 3) {
            $pdo->prepare("UPDATE usuarios SET intentos_fallidos = ?, bloqueado = 1 WHERE id = ?")
                ->execute([$intentos, $u['id']]);
            $error = 'Has fallado 3 veces. Tu usuario fue BLOQUEADO por seguridad.';
        } else {
            $pdo->prepare("UPDATE usuarios SET intentos_fallidos = ? WHERE id = ?")
                ->execute([$intentos, $u['id']]);
            $error = 'Contraseña incorrecta. Te quedan ' . (3 - $intentos) . ' intento(s).';
        }
    }
}
$f = flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ingreso · POS Retail</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-head">
      <div class="logo">🛒</div>
      <h2>POS Retail</h2>
      <p>Punto de venta · Acceso al sistema</p>
    </div>
    <div class="auth-body">
      <?php if ($f): ?><div class="alert alert-<?= e($f['tipo']) ?>"><?= e($f['msg']) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

      <form method="post" autocomplete="off">
        <div class="field">
          <label>Usuario</label>
          <input type="text" name="username" required autofocus placeholder="admin">
        </div>
        <div class="field">
          <label>Contraseña</label>
          <input type="password" name="password" required placeholder="••••••••">
        </div>
        <button class="btn btn-block btn-lg" type="submit">Ingresar</button>
      </form>

      <div class="auth-foot">
        <a href="<?= BASE_URL ?>modules/login/recuperar.php">¿Olvidaste tu contraseña?</a>
        &nbsp;·&nbsp;
        <a href="<?= BASE_URL ?>modules/login/registro.php">Crear usuario</a>
      </div>
      <div class="auth-foot" style="margin-top:18px;font-size:12px">
        Demo &rarr; usuario: <b>admin</b> · contraseña: <b>Admin#2024</b>
      </div>
    </div>
  </div>
</div>
</body>
</html>
