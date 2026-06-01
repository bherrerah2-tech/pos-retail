<?php
/* ============================================================
   includes/auth.php  -  Protege las páginas internas
   Incluir al inicio de cualquier página que requiera login.
   ============================================================ */
require_once __DIR__ . '/functions.php';

if (empty($_SESSION['usuario'])) {
    flash('Debes iniciar sesión para continuar.', 'warning');
    redir(BASE_URL . 'modules/login/index.php');
}

$USUARIO = $_SESSION['usuario'];   // datos del usuario logueado
