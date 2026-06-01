<?php
/* includes/sidebar.php  -  Menú lateral de navegación */
$self = $_SERVER['SCRIPT_NAME'];
function nav_active($needle) {
    return strpos($_SERVER['SCRIPT_NAME'], $needle) !== false ? 'active' : '';
}
?>
<aside class="sidebar" id="sidebar">
  <div class="brand">
    <span class="brand-logo">🛒</span>
    <span class="brand-name">POS Retail</span>
  </div>
  <nav class="menu">
    <a class="menu-item <?= nav_active('/index.php') && strpos($_SERVER['SCRIPT_NAME'],'modules')===false ? 'active':'' ?>"
       href="<?= BASE_URL ?>index.php">
       <span class="ico">📊</span> Dashboard</a>

    <div class="menu-group">Operación</div>
    <a class="menu-item <?= nav_active('/ventas/') ?>" href="<?= BASE_URL ?>modules/ventas/nueva.php">
       <span class="ico">🧾</span> Nueva Venta</a>
    <a class="menu-item <?= strpos($self,'/ventas/index')!==false?'active':'' ?>" href="<?= BASE_URL ?>modules/ventas/index.php">
       <span class="ico">📂</span> Ventas</a>
    <a class="menu-item <?= nav_active('/compras/') ?>" href="<?= BASE_URL ?>modules/compras/index.php">
       <span class="ico">📦</span> Compras</a>

    <div class="menu-group">Inventario</div>
    <a class="menu-item <?= nav_active('/productos/') ?>" href="<?= BASE_URL ?>modules/productos/index.php">
       <span class="ico">🏷️</span> Productos</a>
    <a class="menu-item <?= nav_active('/kardex/') ?>" href="<?= BASE_URL ?>modules/kardex/index.php">
       <span class="ico">📋</span> Kardex</a>

    <div class="menu-group">Catálogos</div>
    <a class="menu-item <?= nav_active('/proveedores/') ?>" href="<?= BASE_URL ?>modules/proveedores/index.php">
       <span class="ico">🚚</span> Proveedores</a>
    <a class="menu-item <?= nav_active('/clientes/') ?>" href="<?= BASE_URL ?>modules/clientes/index.php">
       <span class="ico">👥</span> Clientes</a>
  </nav>
  <div class="sidebar-foot">Análisis de Sistemas I</div>
</aside>
