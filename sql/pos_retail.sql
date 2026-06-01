-- ============================================================
--  POS RETAIL  -  Base de Datos
--  Análisis de Sistemas I
--  Motor: MySQL / MariaDB (compatible con InfinityFree)
-- ============================================================
--  IMPORTANTE (InfinityFree):
--  1. Crea primero la base de datos desde el panel (MySQL Databases).
--     Te dará un nombre tipo:  epiz_XXXXXXX_posretail
--  2. Entra a phpMyAdmin, selecciona esa base y pega/importa
--     SOLO desde la línea "SET FOREIGN_KEY_CHECKS" en adelante
--     (NO ejecutes CREATE DATABASE: InfinityFree no lo permite).
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

-- ------------------------------------------------------------
--  MÓDULO DE SEGURIDAD
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `nombre`           VARCHAR(100) NOT NULL,
  `username`         VARCHAR(50)  NOT NULL UNIQUE,
  `email`            VARCHAR(120) NOT NULL UNIQUE,
  `password_hash`    VARCHAR(255) NOT NULL,            -- contraseña encriptada (bcrypt)
  `rol`              ENUM('admin','vendedor') NOT NULL DEFAULT 'vendedor',
  `intentos_fallidos` TINYINT NOT NULL DEFAULT 0,      -- contador de intentos
  `bloqueado`        TINYINT(1) NOT NULL DEFAULT 0,    -- 1 = usuario bloqueado
  `token_recuperacion` VARCHAR(64) DEFAULT NULL,       -- token de recuperación
  `token_expira`     DATETIME DEFAULT NULL,
  `activo`           TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  CATÁLOGOS
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `nombre`    VARCHAR(80) NOT NULL,
  `descripcion` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `productos`;
CREATE TABLE `productos` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `codigo`        VARCHAR(40) NOT NULL UNIQUE,
  `nombre`        VARCHAR(120) NOT NULL,
  `descripcion`   VARCHAR(255) DEFAULT NULL,
  `categoria_id`  INT DEFAULT NULL,
  `precio_compra` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `precio_venta`  DECIMAL(10,2) NOT NULL DEFAULT 0,
  `stock`         INT NOT NULL DEFAULT 0,
  `stock_minimo`  INT NOT NULL DEFAULT 5,
  `activo`        TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_prod_cat` FOREIGN KEY (`categoria_id`)
      REFERENCES `categorias`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `proveedores`;
CREATE TABLE `proveedores` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `nombre`    VARCHAR(120) NOT NULL,
  `nit`       VARCHAR(20)  DEFAULT NULL,
  `telefono`  VARCHAR(20)  DEFAULT NULL,
  `email`     VARCHAR(120) DEFAULT NULL,
  `direccion` VARCHAR(255) DEFAULT NULL,
  `activo`    TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `clientes`;
CREATE TABLE `clientes` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `nombre`    VARCHAR(120) NOT NULL,
  `nit`       VARCHAR(20)  DEFAULT 'CF',
  `telefono`  VARCHAR(20)  DEFAULT NULL,
  `email`     VARCHAR(120) DEFAULT NULL,
  `direccion` VARCHAR(255) DEFAULT NULL,
  `activo`    TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  MÓDULO DE COMPRAS
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `compras`;
CREATE TABLE `compras` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `proveedor_id` INT NOT NULL,
  `usuario_id`   INT NOT NULL,
  `fecha`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tipo`         ENUM('contado','credito') NOT NULL DEFAULT 'contado',
  `total`        DECIMAL(10,2) NOT NULL DEFAULT 0,
  `estado`       ENUM('activa','anulada') NOT NULL DEFAULT 'activa',
  CONSTRAINT `fk_compra_prov` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores`(`id`),
  CONSTRAINT `fk_compra_user` FOREIGN KEY (`usuario_id`)   REFERENCES `usuarios`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `compra_detalle`;
CREATE TABLE `compra_detalle` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `compra_id`   INT NOT NULL,
  `producto_id` INT NOT NULL,
  `cantidad`    INT NOT NULL,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  `subtotal`    DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_cd_compra` FOREIGN KEY (`compra_id`)   REFERENCES `compras`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cd_prod`   FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `devoluciones_compra`;
CREATE TABLE `devoluciones_compra` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `compra_id`  INT NOT NULL,
  `usuario_id` INT NOT NULL,
  `fecha`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `motivo`     VARCHAR(255) DEFAULT NULL,
  `total`      DECIMAL(10,2) NOT NULL DEFAULT 0,
  CONSTRAINT `fk_dev_compra` FOREIGN KEY (`compra_id`)  REFERENCES `compras`(`id`),
  CONSTRAINT `fk_dev_user`   FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `devolucion_compra_detalle`;
CREATE TABLE `devolucion_compra_detalle` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `devolucion_id` INT NOT NULL,
  `producto_id`   INT NOT NULL,
  `cantidad`      INT NOT NULL,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  `subtotal`      DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_dcd_dev`  FOREIGN KEY (`devolucion_id`) REFERENCES `devoluciones_compra`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_dcd_prod` FOREIGN KEY (`producto_id`)   REFERENCES `productos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  MÓDULO DE VENTAS
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `ventas`;
CREATE TABLE `ventas` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `cliente_id` INT NOT NULL,
  `usuario_id` INT NOT NULL,
  `fecha`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tipo`       ENUM('contado','credito') NOT NULL DEFAULT 'contado',
  `total`      DECIMAL(10,2) NOT NULL DEFAULT 0,
  `estado`     ENUM('activa','anulada') NOT NULL DEFAULT 'activa',
  CONSTRAINT `fk_venta_cli`  FOREIGN KEY (`cliente_id`) REFERENCES `clientes`(`id`),
  CONSTRAINT `fk_venta_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `venta_detalle`;
CREATE TABLE `venta_detalle` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `venta_id`    INT NOT NULL,
  `producto_id` INT NOT NULL,
  `cantidad`    INT NOT NULL,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  `subtotal`    DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_vd_venta` FOREIGN KEY (`venta_id`)    REFERENCES `ventas`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vd_prod`  FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `pagos`;
CREATE TABLE `pagos` (
  `id`       INT AUTO_INCREMENT PRIMARY KEY,
  `venta_id` INT NOT NULL,
  `fecha`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `monto`    DECIMAL(10,2) NOT NULL,
  `metodo`   ENUM('efectivo','tarjeta','transferencia') NOT NULL DEFAULT 'efectivo',
  CONSTRAINT `fk_pago_venta` FOREIGN KEY (`venta_id`) REFERENCES `ventas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  KARDEX  (movimientos de inventario  -  compartido)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `kardex`;
CREATE TABLE `kardex` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `producto_id`    INT NOT NULL,
  `fecha`          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tipo_movimiento` ENUM('entrada','salida') NOT NULL,
  `origen`         ENUM('compra','venta','devolucion_compra','ajuste') NOT NULL,
  `referencia_id`  INT DEFAULT NULL,            -- id de la compra/venta/devolución
  `cantidad`       INT NOT NULL,
  `costo_unitario` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `saldo`          INT NOT NULL,                -- existencia luego del movimiento
  CONSTRAINT `fk_kardex_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
--  DATOS DE PRUEBA (seed)
-- ============================================================
-- Usuario admin de prueba.  Usuario: admin   Contraseña: Admin#2024
-- (el hash bcrypt corresponde a esa contraseña)
INSERT INTO `usuarios` (`nombre`,`username`,`email`,`password_hash`,`rol`) VALUES
('Administrador','admin','admin@posretail.com',
 '$2y$10$a95vNnUDFO18pqPvl6jwduPESKtJD7SrDe8wy9XQUftBvpyx.3J1K', 'admin');

INSERT INTO `categorias` (`nombre`,`descripcion`) VALUES
('Bebidas','Bebidas frías y calientes'),
('Abarrotes','Productos de despensa'),
('Limpieza','Artículos de limpieza');

INSERT INTO `productos` (`codigo`,`nombre`,`categoria_id`,`precio_compra`,`precio_venta`,`stock`,`stock_minimo`) VALUES
('P001','Agua Pura 600ml',1, 2.00, 4.00, 50, 10),
('P002','Gaseosa 2L',     1, 8.00,12.00, 30, 8),
('P003','Arroz 1lb',      2, 3.50, 6.00, 40, 10),
('P004','Frijol 1lb',     2, 4.00, 7.00, 35, 10),
('P005','Jabón en barra', 3, 2.50, 5.00, 25, 5);

INSERT INTO `proveedores` (`nombre`,`nit`,`telefono`,`email`) VALUES
('Distribuidora La Económica','1234567-8','2222-3333','ventas@economica.gt'),
('Mayoreo Central S.A.','7654321-0','2444-5555','compras@mayoreo.gt');

INSERT INTO `clientes` (`nombre`,`nit`,`telefono`) VALUES
('Consumidor Final','CF','-'),
('Tienda El Ahorro','9988776-5','5566-7788');
