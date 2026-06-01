<?php
/* ============================================================
   modules/login/reset.php  -  Restablecer contraseña por token
   Valida el token, aplica reglas de contraseña, guarda
   encriptada y DESBLOQUEA al usuario (intentos = 0).
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

$token = $_GET['token'] ?? ($_POST['token'] ?? '');
$errores = []; $valido = false; $u = null;

if ($token) {
    $st = $pdo->prepare("SELECT * FROM usuarios WHERE token_recuperacion = ? AND token_expira > NOW()");
    $st->execute([$token]);
    $u = $st->fetch();
    $valido = (bool)$u;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valido) {
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';
    if ($pass !== $pass2) $errores[] = 'Las contraseñas no coinciden.';
    $errores = array_merge($errores, validar_password($pass));

    if (!$errores) {
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $pdo->prepare("UPDATE usuarios
                       SET password_hash = ?, intentos_fallidos = 0, bloqueado = 0,
                           token_recuperacion = NULL, token_expira = NULL
                       WHERE id = ?")
            ->execute([$hash, $u['id']]);
        flash('Contraseña restablecida y usuario desbloqueado. Inicia sesión.', 'success');
        redir(BASE_URL . 'modules/login/index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nueva contraseña · POS Retail</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-head"><div class="logo">🔒</div><h2>Nueva contraseña</h2></div>
    <div class="auth-body">
      <?php if (!$valido): ?>
        <div class="alert alert-danger">El enlace es inválido o expiró. Solicita uno nuevo.</div>
        <div class="auth-foot"><a href="<?= BASE_URL ?>modules/login/recuperar.php">Solicitar enlace</a></div>
      <?php else: ?>
        <?php foreach ($errores as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
        <p class="hint" style="margin-bottom:14px">Usuario: <b><?= e($u['username']) ?></b></p>
        <form method="post" autocomplete="off">
          <input type="hidden" name="token" value="<?= e($token) ?>">
          <div class="field">
            <label>Nueva contraseña</label>
            <input type="password" name="password" required data-pw data-bar="#pwbar">
            <div class="pw-meter"><span id="pwbar"></span></div>
            <ul class="pw-rules">
              <li data-rule="len">8 a 11 caracteres</li><li data-rule="may">Una mayúscula</li>
              <li data-rule="min">Una minúscula</li><li data-rule="num">Un número</li>
              <li data-rule="esp">Un caracter especial</li>
            </ul>
          </div>
          <div class="field"><label>Confirmar</label><input type="password" name="password2" required></div>
          <button class="btn btn-block btn-lg" type="submit">Guardar</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
<script src="<?= BASE_URL ?>assets/js/app.js"></script>
</body>
</html>
