# 🗺️ Modelo Entidad–Relación — POS Retail

Este documento describe el **Modelo ER completo** del sistema, cubriendo los tres
módulos (Seguridad, Ventas y Compras) y el Kardex compartido.

- El esquema ejecutable está en [`sql/pos_retail.sql`](../sql/pos_retail.sql).
- Para una vista visual lista para captura de pantalla, abre
  [`docs/modelo-er.html`](modelo-er.html) en el navegador.

---

## Diagrama (Mermaid)

> GitHub y muchos editores renderizan Mermaid automáticamente. También puedes
> pegarlo en <https://mermaid.live> para exportarlo como imagen.

```mermaid
erDiagram
    USUARIOS ||--o{ VENTAS  : registra
    USUARIOS ||--o{ COMPRAS : registra
    USUARIOS ||--o{ DEVOLUCIONES_COMPRA : registra

    CATEGORIAS ||--o{ PRODUCTOS : agrupa

    CLIENTES   ||--o{ VENTAS   : "compra en"
    PROVEEDORES||--o{ COMPRAS  : "vende a"

    VENTAS  ||--|{ VENTA_DETALLE : contiene
    VENTAS  ||--o{ PAGOS         : "se paga con"
    PRODUCTOS ||--o{ VENTA_DETALLE : "aparece en"

    COMPRAS ||--|{ COMPRA_DETALLE : contiene
    PRODUCTOS ||--o{ COMPRA_DETALLE : "aparece en"

    COMPRAS ||--o{ DEVOLUCIONES_COMPRA : "puede generar"
    DEVOLUCIONES_COMPRA ||--|{ DEVOLUCION_COMPRA_DETALLE : contiene
    PRODUCTOS ||--o{ DEVOLUCION_COMPRA_DETALLE : "aparece en"

    PRODUCTOS ||--o{ KARDEX : "se mueve en"

    USUARIOS {
        int id PK
        varchar nombre
        varchar username UK
        varchar email
        varchar password_hash
        enum rol "admin|vendedor"
        int intentos_fallidos
        tinyint bloqueado
        varchar token_recuperacion
        datetime token_expira
    }
    CATEGORIAS {
        int id PK
        varchar nombre
    }
    PRODUCTOS {
        int id PK
        varchar codigo UK
        varchar nombre
        int categoria_id FK
        decimal precio_compra
        decimal precio_venta
        int stock
        int stock_minimo
        tinyint activo
    }
    PROVEEDORES {
        int id PK
        varchar nombre
        varchar nit
        varchar telefono
        tinyint activo
    }
    CLIENTES {
        int id PK
        varchar nombre
        varchar nit
        varchar telefono
    }
    COMPRAS {
        int id PK
        int proveedor_id FK
        int usuario_id FK
        datetime fecha
        enum tipo "contado|credito"
        decimal total
        enum estado
    }
    COMPRA_DETALLE {
        int id PK
        int compra_id FK
        int producto_id FK
        int cantidad
        decimal precio_unitario
        decimal subtotal
    }
    DEVOLUCIONES_COMPRA {
        int id PK
        int compra_id FK
        int usuario_id FK
        datetime fecha
        varchar motivo
        decimal total
    }
    DEVOLUCION_COMPRA_DETALLE {
        int id PK
        int devolucion_id FK
        int producto_id FK
        int cantidad
        decimal precio_unitario
        decimal subtotal
    }
    VENTAS {
        int id PK
        int cliente_id FK
        int usuario_id FK
        datetime fecha
        enum tipo "contado|credito"
        decimal total
        enum estado
    }
    VENTA_DETALLE {
        int id PK
        int venta_id FK
        int producto_id FK
        int cantidad
        decimal precio_unitario
        decimal subtotal
    }
    PAGOS {
        int id PK
        int venta_id FK
        datetime fecha
        decimal monto
        enum metodo "efectivo|tarjeta|transferencia"
    }
    KARDEX {
        int id PK
        int producto_id FK
        datetime fecha
        enum tipo_movimiento "entrada|salida"
        enum origen "compra|venta|devolucion_compra|ajuste"
        int referencia_id
        int cantidad
        decimal costo_unitario
        int saldo
    }
```

---

## Descripción de entidades

| Entidad | Rol en el sistema |
|---|---|
| **usuarios** | Personas que usan el sistema. Incluye los campos de seguridad: `intentos_fallidos`, `bloqueado`, `token_recuperacion`, `token_expira`. La contraseña se guarda en `password_hash` (bcrypt). |
| **categorias** | Clasificación de productos. |
| **productos** | Catálogo. Guarda `stock` (existencia actual), `stock_minimo`, y precios de compra y venta. |
| **proveedores** | A quién se le compra. |
| **clientes** | A quién se le vende (incluye "Consumidor Final"). |
| **compras / compra_detalle** | Cabecera y líneas de cada compra a proveedor. |
| **devoluciones_compra / devolucion_compra_detalle** | Devoluciones al proveedor y su detalle. |
| **ventas / venta_detalle** | Cabecera y líneas de cada venta. |
| **pagos** | Comprobante de pago de una venta de contado. |
| **kardex** | Bitácora de movimientos de inventario. Cada entrada/salida deja `saldo` (existencia tras el movimiento). |

## Relaciones clave (cardinalidad)

- Un **usuario** registra muchas **ventas**, **compras** y **devoluciones** (1:N).
- Una **categoría** agrupa muchos **productos** (1:N).
- Un **cliente** tiene muchas **ventas**; un **proveedor** tiene muchas **compras** (1:N).
- Una **venta** tiene muchas líneas en **venta_detalle** y puede tener uno o varios **pagos** (1:N).
- Una **compra** tiene muchas líneas en **compra_detalle** y puede generar **devoluciones_compra** (1:N).
- Un **producto** participa en muchos detalles (venta/compra/devolución) y tiene muchos movimientos de **kardex** (1:N).

## Integridad y reglas de negocio

- Todas las tablas usan **InnoDB** con claves foráneas, garantizando integridad referencial.
- El detalle (`*_detalle`, `pagos`) usa `ON DELETE CASCADE` respecto a su cabecera.
- El **stock nunca se edita a mano** desde la lógica de negocio: siempre pasa por
  `registrar_kardex()`, que bloquea la fila del producto (`SELECT … FOR UPDATE`),
  recalcula el saldo y deja traza en `kardex`. Esto mantiene inventario y bitácora
  perfectamente sincronizados.
