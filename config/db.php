<?php

// config/db.php  -  Conexión a la base de datos (PDO)

// CONFIGURA ESTOS 4 VALORES CON LOS DATOS DE INFINITYFREE <<<
//   Los encuentras en el panel:  Control Panel > MySQL Databases


$DB_HOST = 'sqlXXX.infinityfree.com';// p.ej. sql105.infinityfree.com
$DB_NAME = 'ifX_XXXXXXX_posretail';   // nombre que te asignó InfinityFree
$DB_USER = 'ifX_XXXXXXX';            // usuario que te asignó InfinityFree
$DB_PASS = 'TU_CONTRASEÑA';      // contraseña de la base de datos

//Para pruebas locales (XAMPP / Laragon en VS Code) descomenta: ---
//$DB_HOST = 'localhost';
//$DB_NAME = 'pos_retail';
//$DB_USER = 'root';
//$DB_PASS = '';


try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Error de conexión a la base de datos. Verifica config/db.php');
}
