<?php
/* ============================================================
   modules/login/registro.php  -  Crear usuario
   Aplica las reglas de contraseña del módulo de seguridad
   y guarda la contraseña ENCRIPTADA (bcrypt).
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $pass2    = $_POST['password2'] ?? '';

    if ($nombre === '' || $username === '' || $email === '') $errores[] = 'Todos los campos son obligatorios.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no es válido.';
    if ($pass !== $pass2) $errores[] = 'Las contraseñas no coinciden.';
    $errores = array_merge($errores, validar_password($pass));

    if (!$errores) {
        try {
            $hash = password_hash($pass, PASSWORD_BCRYPT);   // ENCRIPTADA
            $pdo->prepare("INSERT INTO usuarios (nombre, username, email, password_hash, rol) VALUES (?,?,?,?, 'vendedor')")
                ->execute([$nombre, $username, $email, $hash]);
            flash('Usuario creado. Ya puedes iniciar sesión.', 'success');
            redir(BASE_URL . 'modules/login/index.php');
        } catch (PDOException $ex) {
            $errores[] = 'El usuario o correo ya existen.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear usuario · POS Retail</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-head"><div class="logo">🛒</div><h2>Crear usuario</h2><p>Registro de nuevo acceso</p></div>
    <div class="auth-body">
      <?php foreach ($errores as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post" autocomplete="off">
        <div class="field"><label>Nombre completo</label><input name="nombre" required value="<?= e($_POST['nombre'] ?? '') ?>"></div>
        <div class="field"><label>Usuario</label><input name="username" required value="<?= e($_POST['username'] ?? '') ?>"></div>
        <div class="field"><label>Correo (recuperación)</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="field">
          <label>Contraseña</label>
          <input type="password" name="password" required data-pw data-bar="#pwbar">
          <div class="pw-meter"><span id="pwbar"></span></div>
          <ul class="pw-rules">
            <li data-rule="len">8 a 11 caracteres</li>
            <li data-rule="may">Una mayúscula</li>
            <li data-rule="min">Una minúscula</li>
            <li data-rule="num">Un número</li>
            <li data-rule="esp">Un caracter especial</li>
          </ul>
        </div>
        <div class="field"><label>Confirmar contraseña</label><input type="password" name="password2" required></div>
        <button class="btn btn-block btn-lg" type="submit">Registrar</button>
      </form>
      <div class="auth-foot"><a href="<?= BASE_URL ?>modules/login/index.php">&larr; Volver al login</a></div>
    </div>
  </div>
</div>
<script src="<?= BASE_URL ?>assets/js/app.js"></script>
</body>
</html>
