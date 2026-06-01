<?php
/* ============================================================
   modules/login/recuperar.php  -  Solicitar recuperación
   Método de recuperación: correo electrónico (token).
   NOTA: InfinityFree gratuito bloquea mail(); por eso el
   enlace de recuperación se muestra en pantalla. En un
   servidor con SMTP, ese enlace se enviaría al correo.
   ============================================================ */
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

$msg = ''; $link = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $st = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1");
    $st->execute([$email]);
    $u = $st->fetch();

    if ($u) {
        $token  = bin2hex(random_bytes(24));
        $expira = date('Y-m-d H:i:s', time() + 3600); // 1 hora
        $pdo->prepare("UPDATE usuarios SET token_recuperacion = ?, token_expira = ? WHERE id = ?")
            ->execute([$token, $expira, $u['id']]);

        // En producción: enviar este enlace por correo electrónico.
        $base = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
        $link = $base . BASE_URL . 'modules/login/reset.php?token=' . $token;

        // mail($email, 'Recuperación de contraseña', "Enlace: $link");  // no disponible en InfinityFree free
        $msg = 'Se generó tu enlace de recuperación. (En producción llegaría a tu correo.)';
    } else {
        $msg = 'Si el correo existe, se generará un enlace de recuperación.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recuperar contraseña · POS Retail</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-head"><div class="logo">🔑</div><h2>Recuperar acceso</h2><p>Te enviaremos un enlace a tu correo</p></div>
    <div class="auth-body">
      <?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($link): ?>
        <div class="alert alert-success" style="word-break:break-all">
          <b>Enlace de recuperación:</b><br>
          <a href="<?= e($link) ?>"><?= e($link) ?></a>
        </div>
      <?php endif; ?>
      <form method="post">
        <div class="field"><label>Correo electrónico registrado</label>
          <input type="email" name="email" required placeholder="admin@posretail.com"></div>
        <button class="btn btn-block btn-lg" type="submit">Generar enlace</button>
      </form>
      <div class="auth-foot"><a href="<?= BASE_URL ?>modules/login/index.php">&larr; Volver al login</a></div>
    </div>
  </div>
</div>
</body>
</html>
