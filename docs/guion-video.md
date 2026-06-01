# 🎬 Guion del video explicativo — POS Retail (5–7 min)

El enunciado pide un video de **máx. 5–7 min** que muestre: **login, venta, comprobante,
reporte de ventas y actualización de stock**, y que **explique brevemente el código y la
BD**. Súbelo a **OneDrive**, compártelo como **público** y pega el enlace en el PDF.

> **Tip de grabación:** usa OBS Studio o la grabación de pantalla de tu sistema. Graba a
> 1080p, habla pausado y ten el sitio ya abierto en el navegador. Ensaya una vez siguiendo
> los tiempos de abajo.

---

## ⏱️ Estructura por minutos

### 0:00 – 0:30 · Introducción
> "Hola, soy _(tu nombre)_. Les presento **POS Retail**, mi proyecto de Análisis de
> Sistemas I: un punto de venta con módulos de seguridad, ventas y compras, hecho en PHP y
> MySQL, desplegado en InfinityFree."

Muestra rápidamente el dashboard ya con sesión iniciada.

### 0:30 – 1:30 · Módulo de Seguridad (Login)
- Cierra sesión y muestra la **pantalla de login**.
- Escribe una contraseña mal **2–3 veces** para mostrar el contador de intentos.
  Menciona: *"al tercer intento fallido el usuario se bloquea"*.
- Muestra **¿Olvidaste tu contraseña?** → aparece el **enlace de recuperación** en
  pantalla. Explica: *"como InfinityFree no permite enviar correos en el plan gratuito, el
  enlace se muestra aquí; en producción llegaría al correo"*.
- Abre el enlace, pon una contraseña que **cumpla la política** (8–11 caracteres, con
  mayúscula, minúscula, número y especial) y muestra el **medidor de fortaleza**.
- Inicia sesión correctamente con `admin` / `Admin#2024`.

> Frase clave: *"La contraseña se guarda encriptada con bcrypt; nunca en texto plano."*

### 1:30 – 3:00 · Módulo de Ventas + actualización de stock
- Anota el **stock actual** de un producto (entra a Productos o Kardex y muéstralo).
- Ve a **Nueva Venta**: busca un producto, agrégalo al carrito, cambia la cantidad y elige
  cliente y tipo **Contado**.
- Registra la venta.
- Muestra el **Comprobante de venta** y el **Comprobante de pago** (imprimibles).
- Regresa a Productos/Kardex y muestra que el **stock bajó** y que se registró una
  **salida** en el Kardex. → *Esto cubre "actualización de stock".*

### 3:00 – 4:00 · Módulo de Compras + Kardex (entrada y devolución)
- Ve a **Nueva Compra**, elige proveedor, agrega un producto con cantidad y costo, guarda.
- Muestra que el **stock subió** y la **entrada** en el Kardex.
- Entra a la compra → **Registrar devolución**, devuelve una unidad y muestra que el stock
  baja y se registra una **salida (devolución a proveedor)** en el Kardex.

### 4:00 – 4:40 · Reporte de ventas
- Ve a **Ventas**, usa el **filtro por fechas** y muestra el total facturado del periodo.
- Abre un comprobante desde el listado.

### 4:40 – 6:00 · Explicación breve del código y la BD
Comparte pantalla con VS Code y muestra, sin entrar en demasiado detalle:
- **`sql/pos_retail.sql`**: *"este es el modelo entidad-relación; tablas de usuarios,
  productos, ventas, compras, devoluciones y el kardex, todo con llaves foráneas."*
- **`includes/functions.php`** → `validar_password()` y, sobre todo,
  **`registrar_kardex()`**: *"esta función es el corazón del inventario: dentro de una
  transacción bloquea el producto, recalcula el saldo y guarda el movimiento, así el stock
  y el kardex siempre quedan sincronizados."*
- **`modules/ventas/procesar.php`**: *"aquí la venta es atómica: si un producto no tiene
  stock, se revierte todo con rollback."*
- **`config/db.php`**: *"conexión con PDO y sentencias preparadas para evitar inyección
  SQL."*

### 6:00 – 6:30 · Cierre
> "En resumen, POS Retail cumple los tres módulos pedidos, mantiene el inventario con
> Kardex y genera comprobantes y reportes. El código está en GitHub y el enlace está en el
> documento. ¡Gracias!"

---

## ✅ Checklist antes de subir
- [ ] El video dura entre **5 y 7 minutos**.
- [ ] Se ve **login, venta, comprobante, reporte de ventas y actualización de stock**.
- [ ] Se explica brevemente **código y BD**.
- [ ] Subido a **OneDrive** y el enlace es **público** (pruébalo en ventana de incógnito).
- [ ] El enlace quedó pegado en el **PDF de entrega**.

## 🗣️ Consejos de presentación
- Habla con seguridad y a buen ritmo; no leas palabra por palabra.
- Si te equivocas, sigue: es mejor un video fluido que muchos cortes.
- Ten los datos de prueba a la mano para no perder tiempo escribiendo.
