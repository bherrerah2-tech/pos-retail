<?php
/* modules/login/logout.php  -  Cierra la sesión */
require_once __DIR__ . '/../../includes/functions.php';
$_SESSION = [];
session_destroy();
session_start();
flash('Sesión cerrada correctamente.', 'info');
redir(BASE_URL . 'modules/login/index.php');
