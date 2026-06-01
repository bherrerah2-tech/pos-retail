# DERCAS — POS Retail
### Documento de Especificaciones, Requerimientos y Criterios de Aceptación de Software

---

## 1. Datos generales

| Campo | Detalle |
|---|---|
| **Proyecto** | POS Retail — Sistema de Punto de Venta |
| **Curso** | Análisis de Sistemas I |
| **Tipo de documento** | DERCAS (Especificaciones, Requerimientos y Criterios de Aceptación) |
| **Plataforma** | Aplicación web (PHP + MySQL) |
| **Hosting destino** | InfinityFree (gratuito) |
| **Repositorio** | _(pega aquí el enlace público de GitHub/GitLab)_ |

## 2. Control de versiones

| Versión | Fecha | Descripción | Autor |
|---|---|---|---|
| 1.0 | _(fecha)_ | Versión inicial del DERCAS y entrega del proyecto. | _(tu nombre)_ |

---

## 3. Introducción

El presente documento especifica los requerimientos funcionales y no funcionales del
sistema **POS Retail**, un punto de venta orientado a una entidad que comercializa
productos al **contado y al crédito**, gestiona **compras a proveedores** con sus
**devoluciones**, y mantiene un **Kardex** de inventario.

El documento sirve como base de análisis y diseño aplicando principios de Ingeniería de
Software: parte de la identificación de procesos críticos, define el alcance por módulos
y establece criterios de aceptación verificables para cada requerimiento.

## 4. Objetivos

**General.** Aplicar principios, técnicas y herramientas de análisis de sistemas para
diseñar e implementar una propuesta tecnológica que automatice los procesos operativos de
venta, compra e inventario de una entidad comercializadora.

**Específicos.**
- Identificar los procesos críticos y requerimientos funcionales de la organización.
- Proponer una arquitectura general por subsistemas y módulos.
- Aplicar herramientas de análisis y diseño (Modelo ER, casos de uso, diagramas).
- Aplicar una metodología ágil para gestionar el desarrollo (Trello).

## 5. Alcance

El sistema contempla los módulos: **Seguridad**, **Ventas**, **Compras** y un **Kardex**
de inventario compartido, además de catálogos de apoyo (productos, proveedores, clientes).

**Fuera de alcance** (versión actual): facturación electrónica certificada (FEL), manejo
de múltiples bodegas, contabilidad, y envío de correos en producción (limitado por el
hosting gratuito; ver RNF-05).

## 6. Arquitectura general

- **Patrón:** aplicación web por capas — presentación (PHP/HTML/CSS/JS), lógica
  (funciones PHP y transacciones) y datos (MySQL/InnoDB con claves foráneas).
- **Subsistemas:** Seguridad, Ventas, Compras, Inventario/Kardex, Catálogos.
- **Acceso a datos:** PDO con sentencias preparadas (previene inyección SQL).
- **Integridad de inventario:** centralizada en la función `registrar_kardex()`, que
  actualiza stock y bitácora dentro de una transacción con bloqueo de fila.

---

## 7. Requerimientos funcionales

### Módulo de Seguridad

| ID | Requerimiento | Criterio de aceptación |
|---|---|---|
| RF-01 | Inicio de sesión con usuario y contraseña. | Con credenciales válidas se crea sesión y se accede al dashboard. |
| RF-02 | Bloqueo por intentos fallidos. | Al superar **3** intentos fallidos, el usuario queda **bloqueado** y no puede ingresar aunque la contraseña sea correcta. |
| RF-03 | Recuperación de acceso. | El usuario puede solicitar un enlace de restablecimiento; al usarlo define una nueva contraseña y la cuenta se **desbloquea**. |
| RF-04 | Política de contraseña. | Se aceptan solo contraseñas de **8 a 11** caracteres que incluyan mayúscula, minúscula, número y caracter especial. |
| RF-05 | Almacenamiento seguro. | La contraseña se guarda **encriptada** (bcrypt); nunca en texto plano. |
| RF-06 | Registro de usuarios. | Un usuario nuevo solo se crea si la contraseña cumple RF-04. |

### Módulo de Ventas

| ID | Requerimiento | Criterio de aceptación |
|---|---|---|
| RF-07 | Registrar venta (contado/crédito) seleccionando cliente y productos. | La venta se guarda con su detalle y total correcto. |
| RF-08 | Validar existencias. | No se permite vender más unidades de las que hay en stock. |
| RF-09 | Comprobante de venta. | Tras registrar, se muestra un comprobante imprimible con productos, totales y datos. |
| RF-10 | Comprobante de pago. | En ventas de **contado** se genera comprobante de pago; en **crédito** se indica pago pendiente. |
| RF-11 | Actualizar inventario y Kardex. | Cada venta descuenta stock y registra un movimiento de **salida** en el Kardex. |
| RF-12 | Reporte de ventas. | Se listan las ventas filtrables por rango de fechas, con totales del periodo. |

### Módulo de Compras

| ID | Requerimiento | Criterio de aceptación |
|---|---|---|
| RF-13 | Registrar compra a proveedor con varias líneas (producto, cantidad, costo). | La compra se guarda con su detalle y total. |
| RF-14 | Actualizar inventario y Kardex. | Cada compra aumenta stock y registra un movimiento de **entrada** en el Kardex. |
| RF-15 | Devolución al proveedor. | Se pueden devolver unidades de una compra; no se permite devolver más de lo comprado/disponible. |
| RF-16 | Efecto de la devolución. | La devolución descuenta stock y registra un movimiento de **salida** (origen *devolución a proveedor*) en el Kardex. |

### Inventario / Kardex

| ID | Requerimiento | Criterio de aceptación |
|---|---|---|
| RF-17 | Consultar Kardex por producto. | Se muestran los movimientos (fecha, tipo, origen, cantidad, costo, **saldo**) y la existencia actual. |
| RF-18 | Alerta de stock bajo. | El dashboard resalta productos cuyo stock está en o bajo el mínimo. |

---

## 8. Requerimientos no funcionales

| ID | Requerimiento | Criterio de aceptación |
|---|---|---|
| RNF-01 | **Seguridad de datos.** Todo acceso a BD usa sentencias preparadas (PDO). | No existe concatenación directa de entradas del usuario en consultas SQL. |
| RNF-02 | **Seguridad de sesión.** Las páginas internas exigen sesión iniciada. | Acceder a una página interna sin sesión redirige al login. |
| RNF-03 | **Integridad transaccional.** Ventas, compras y devoluciones son atómicas. | Si falla un paso, se revierte todo (rollback) y no queda inventario inconsistente. |
| RNF-04 | **Portabilidad.** Compatible con hosting gratuito sin Composer/SSH. | El sistema funciona en InfinityFree subiendo archivos y configurando `config/db.php`. |
| RNF-05 | **Limitación de correo.** En el plan gratuito `mail()` está deshabilitado. | La recuperación muestra el enlace en pantalla; el código documenta dónde iría el envío por correo en producción. |
| RNF-06 | **Usabilidad.** Interfaz responsiva y comprobantes imprimibles. | La app se usa en escritorio y móvil; los comprobantes se imprimen ocultando el menú. |
| RNF-07 | **Rendimiento.** Respuesta percibida menor a ~2 s en operaciones típicas. | Las pantallas de venta/compra responden de inmediato en condiciones normales. |
| RNF-08 | **Compatibilidad.** Funciona en navegadores modernos (Chrome, Edge, Firefox). | La interfaz se ve y opera correctamente en versiones actuales. |

---

## 9. Casos de uso

### CU-01 · Iniciar sesión
- **Actor:** Usuario del sistema.
- **Precondición:** El usuario existe y no está bloqueado.
- **Flujo principal:**
  1. El usuario ingresa username y contraseña.
  2. El sistema verifica las credenciales contra el hash almacenado.
  3. El sistema crea la sesión y muestra el dashboard.
- **Flujo alterno (credenciales inválidas):** el sistema incrementa el contador de
  intentos y muestra cuántos quedan.
- **Excepción (3 intentos fallidos):** el sistema bloquea el usuario; futuros intentos se
  rechazan hasta restablecer la contraseña.

### CU-02 · Recuperar contraseña
- **Actor:** Usuario.
- **Flujo principal:**
  1. El usuario solicita recuperación indicando su correo/usuario.
  2. El sistema genera un token temporal (válido 1 hora) y un enlace.
  3. El usuario abre el enlace, define una contraseña que cumple la política y la guarda.
  4. El sistema encripta la nueva contraseña, **desbloquea** la cuenta y reinicia intentos.
- **Excepción (token vencido/ inválido):** el sistema rechaza el restablecimiento y pide
  generar uno nuevo.

### CU-03 · Registrar venta
- **Actor:** Vendedor.
- **Precondición:** Hay sesión activa y productos con stock.
- **Flujo principal:**
  1. El vendedor selecciona cliente y tipo (contado/crédito).
  2. Agrega productos al carrito y define cantidades.
  3. El sistema valida stock de cada producto.
  4. El sistema guarda la venta, su detalle y el total (transacción).
  5. El sistema descuenta stock y registra salidas en el Kardex.
  6. Si es contado, genera el comprobante de pago.
  7. El sistema muestra el comprobante imprimible.
- **Excepción (stock insuficiente):** se cancela la operación completa (rollback) y se
  informa el producto sin existencias.

### CU-04 · Registrar compra
- **Actor:** Encargado de compras.
- **Flujo principal:**
  1. Selecciona proveedor y tipo de compra.
  2. Agrega líneas (producto, cantidad, costo unitario).
  3. El sistema guarda la compra y su detalle (transacción).
  4. El sistema aumenta stock y registra entradas en el Kardex.
- **Excepción (error de datos):** rollback y mensaje de error.

### CU-05 · Devolver a proveedor
- **Actor:** Encargado de compras.
- **Precondición:** Existe una compra con unidades disponibles para devolver.
- **Flujo principal:**
  1. Selecciona la compra y las cantidades a devolver por producto.
  2. El sistema valida que no exceda lo comprado menos lo ya devuelto.
  3. Guarda la devolución y su detalle, descuenta stock y registra salidas en el Kardex.
- **Excepción (cantidad inválida):** rechaza la operación y conserva el inventario.

### CU-06 · Consultar Kardex
- **Actor:** Usuario.
- **Flujo principal:** selecciona un producto y el sistema muestra entradas, salidas,
  costos y el saldo resultante de cada movimiento, junto con la existencia actual.

## 10. Diagrama de actividades (flujo de una venta)

```mermaid
flowchart TD
    A([Inicio]) --> B[Seleccionar cliente y tipo]
    B --> C[Agregar productos al carrito]
    C --> D{¿Hay stock<br/>suficiente?}
    D -- No --> E[Mostrar error y cancelar]
    E --> Z([Fin])
    D -- Sí --> F[Guardar venta + detalle]
    F --> G[Descontar stock y registrar Kardex salida]
    G --> H{¿Contado?}
    H -- Sí --> I[Generar comprobante de pago]
    H -- No --> J[Marcar pago pendiente]
    I --> K[Mostrar comprobantes]
    J --> K
    K --> Z
```

## 11. Diagrama de clases (modelo lógico simplificado)

```mermaid
classDiagram
    class Usuario {
      +id
      +username
      +password_hash
      +rol
      +intentos_fallidos
      +bloqueado
      +login()
      +recuperar()
    }
    class Producto {
      +id
      +codigo
      +stock
      +precio_venta
      +precio_compra
    }
    class Venta {
      +id
      +tipo
      +total
      +registrar()
    }
    class Compra {
      +id
      +tipo
      +total
      +registrar()
    }
    class DevolucionCompra {
      +id
      +motivo
      +total
    }
    class Kardex {
      +tipo_movimiento
      +origen
      +cantidad
      +saldo
      +registrar()
    }
    Usuario --> Venta : registra
    Usuario --> Compra : registra
    Venta "1" --> "*" Producto : detalle
    Compra "1" --> "*" Producto : detalle
    Compra --> DevolucionCompra : genera
    Producto --> Kardex : mueve
```

## 12. Prototipos de pantalla

El sistema implementado incluye estas pantallas (capturas para el video/PDF):
- **Login** con medidor de fortaleza de contraseña.
- **Dashboard** con indicadores y alerta de stock bajo.
- **Nueva venta (POS)** con búsqueda de productos y carrito en vivo.
- **Comprobante de venta y de pago** imprimibles.
- **Nueva compra** y **devolución al proveedor**.
- **Kardex** por producto con saldo acumulado.
- **Reporte de ventas** con filtro por fechas.

## 13. Anexos — Acrónimos y términos

| Término | Significado |
|---|---|
| **DERCAS** | Documento de Especificaciones, Requerimientos y Criterios de Aceptación de Software. |
| **POS** | Point of Sale (Punto de Venta). |
| **Kardex** | Registro cronológico de entradas y salidas de inventario con saldo. |
| **RF / RNF** | Requerimiento Funcional / Requerimiento No Funcional. |
| **PDO** | PHP Data Objects, capa de acceso a datos con sentencias preparadas. |
| **bcrypt** | Algoritmo de hashing usado para almacenar contraseñas de forma segura. |
| **FK / PK / UK** | Foreign Key / Primary Key / Unique Key. |
| **CF** | Consumidor Final. |
