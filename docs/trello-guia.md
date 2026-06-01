# 📋 Guía del tablero Trello — POS Retail (metodología ágil)

El enunciado pide gestionar el avance en **Trello**, mostrando **tareas asignadas y su
avance**. Aquí tienes una estructura lista para copiar, además de tips para que el tablero
demuestre una metodología ágil (tipo Kanban con sprints).

> Cuando termines de armarlo, haz tu tablero **público** (Menú → Configuración →
> Visibilidad → *Público*) y pega el enlace en el PDF de entrega, junto a una captura.

---

## 1. Listas (columnas) del tablero

Crea estas 5 listas, de izquierda a derecha:

1. **📥 Backlog** — todo lo pendiente por hacer.
2. **🎯 Sprint actual** — lo comprometido para esta iteración.
3. **🔨 En progreso** — lo que se está trabajando.
4. **🔍 En revisión / pruebas** — terminado, en validación.
5. **✅ Hecho** — completado y verificado.

## 2. Etiquetas (labels) sugeridas

Usa colores para identificar el módulo de cada tarjeta:

- 🟦 **Seguridad**
- 🟩 **Ventas**
- 🟧 **Compras**
- 🟪 **Inventario/Kardex**
- ⬜ **Documentación**

## 3. Tarjetas (mueve la mayoría a "Hecho" al entregar)

### Seguridad 🟦
- Diseñar tabla `usuarios` con campos de seguridad.
- Login con verificación de contraseña encriptada (bcrypt).
- Bloqueo tras 3 intentos fallidos.
- Recuperación de contraseña por enlace/token.
- Validación de política de contraseña (8–11, may/min/núm/especial).

### Ventas 🟩
- Pantalla POS con búsqueda y carrito en vivo.
- Procesar venta (transacción) y validar stock.
- Comprobante de venta imprimible.
- Comprobante de pago (ventas de contado).
- Reporte de ventas con filtro por fechas.

### Compras 🟧
- Registrar compra a proveedor con líneas dinámicas.
- Aumentar stock al comprar.
- Devolución al proveedor.
- Comprobante de compra.

### Inventario/Kardex 🟪
- Función central `registrar_kardex()` (entradas/salidas + saldo).
- Vista de Kardex por producto.
- Alerta de stock bajo en el dashboard.

### Documentación ⬜
- Modelo Entidad–Relación.
- DERCAS.
- README de despliegue (InfinityFree + local).
- Subir código a GitHub/GitLab (público).
- Grabar video explicativo (5–7 min).

## 4. Buenas prácticas que el catedrático suele valorar

- **Asigna responsables** a cada tarjeta (miembro) — demuestra "tareas asignadas".
- Usa **checklists** dentro de tarjetas grandes (p. ej. "Login" con sus subtareas).
- Pon **fechas de vencimiento** para evidenciar planificación por sprint.
- Mantén tarjetas moviéndose entre columnas: eso es el "avance" que piden.
- Agrega una breve **descripción** en cada tarjeta (qué se hizo / cómo).

## 5. Plantilla rápida (copiar/pegar al crear tarjetas)

```
Título: [Módulo] Acción concreta
Etiqueta: (color del módulo)
Responsable: (tu nombre)
Checklist:
 - [ ] Análisis
 - [ ] Desarrollo
 - [ ] Prueba
Descripción: Qué resuelve y dónde quedó en el código (archivo).
```

> 💡 Si tu tablero ya está en marcha, basta con que reorganices las listas como arriba y
> verifiques que todas las tarjetas tengan etiqueta y responsable antes de tomar la captura.
