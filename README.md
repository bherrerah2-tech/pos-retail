# 🛒 POS Retail — Sistema de Punto de Venta

Proyecto del curso **Análisis de Sistemas I**. Sistema de punto de venta con
módulos de **Seguridad (Login)**, **Ventas** y **Compras**, manejo de **Kardex**
de inventario, comprobantes imprimibles y reportes.

**Stack:** PHP (vanilla) + PDO · MySQL / MariaDB · HTML/CSS/JS sin frameworks de build
(100 % compatible con hosting gratuito **InfinityFree**).

---

## 📑 Tabla de contenido
1. [Credenciales de prueba](#-credenciales-de-prueba)
2. [Estructura del proyecto](#-estructura-del-proyecto)
3. [Opción A — Probar localmente en VS Code](#-opción-a--probar-localmente-en-vs-code)
4. [Opción B — Desplegar en InfinityFree](#-opción-b--desplegar-en-infinityfree)
5. [Reglas del módulo de seguridad](#-reglas-del-módulo-de-seguridad)
6. [Cómo se cumple cada requisito](#-cómo-se-cumple-cada-requisito-del-enunciado)
7. [Solución de problemas](#-solución-de-problemas-faq)

---

## 🔑 Credenciales de prueba

| Campo      | Valor          |
|------------|----------------|
| Usuario    | `admin`        |
| Contraseña | `Admin#2024`   |

> La contraseña se guarda **encriptada** (bcrypt) en la base de datos. El valor de
> arriba es el texto plano solo para que puedas iniciar sesión la primera vez.

---

## 📂 Estructura del proyecto

```
pos-retail/
├── index.php                 ← Dashboard (pantalla principal)
├── config/
│   └── db.php                ← Conexión PDO (EDITAR con tus datos)
├── includes/
│   ├── functions.php         ← BASE_URL, validar_password(), registrar_kardex()…
│   ├── auth.php              ← Protege las páginas (exige sesión)
│   ├── header.php / footer.php / sidebar.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── modules/
│   ├── login/                ← index, logout, registro, recuperar, reset
│   ├── ventas/               ← nueva (POS), procesar, comprobante, index (reporte)
│   ├── compras/              ← nueva, procesar, comprobante, devolucion, index
│   ├── productos/            ← index, form
│   ├── proveedores/          ← index (CRUD)
│   ├── clientes/             ← index (CRUD)
│   └── kardex/               ← index (movimientos de inventario)
├── sql/
│   └── pos_retail.sql        ← Esquema + datos de prueba (= Modelo ER)
└── docs/                     ← README, DERCAS, Modelo ER, Trello, guion del video
```

---

## 💻 Opción A — Probar localmente en VS Code

Necesitas un entorno PHP+MySQL local. Lo más rápido es **XAMPP** o **Laragon**.

### 1. Instala el entorno
- **XAMPP** (Windows/Mac/Linux): <https://www.apachefriends.org/>
- o **Laragon** (Windows, recomendado): <https://laragon.org/>

### 2. Abre el proyecto en VS Code
- `Archivo → Abrir carpeta…` y selecciona la carpeta `pos-retail`.
- Extensiones recomendadas: **PHP Intelephense**, **MySQL** (de Weijan Chen).

### 3. Coloca los archivos donde el servidor los sirve
- **XAMPP:** copia la carpeta a `C:\xampp\htdocs\pos-retail`
- **Laragon:** cópiala a `C:\laragon\www\pos-retail`

### 4. Crea la base de datos
1. Inicia Apache y MySQL desde el panel.
2. Entra a **phpMyAdmin**: <http://localhost/phpmyadmin>
3. Crea una base llamada `pos_retail`.
4. Selecciónala → pestaña **Importar** → elige `sql/pos_retail.sql` → **Continuar**.
   *(En local sí puedes importar el archivo completo, incluido el `CREATE DATABASE`.)*

### 5. Configura la conexión local
Abre `config/db.php` y usa el **bloque de pruebas locales** (ya viene comentado):

```php
$DB_HOST = 'localhost';
$DB_NAME = 'pos_retail';
$DB_USER = 'root';
$DB_PASS = '';        // XAMPP suele dejar la contraseña vacía
```

### 6. Abre en el navegador
<http://localhost/pos-retail/> → inicia sesión con `admin` / `Admin#2024`.

> Si lo abres desde una subcarpeta distinta a la raíz, ajusta `BASE_URL` en
> `includes/functions.php` (ver más abajo).

---

## 🌐 Opción B — Desplegar en InfinityFree

InfinityFree es hosting **gratuito**. Tiene tres limitaciones que el proyecto ya
contempla:

- **No hay acceso por consola/SSH ni Composer** → por eso usamos PHP vanilla.
- **La función `mail()` está bloqueada** → la recuperación de contraseña **muestra el
  enlace de restablecimiento en pantalla** (en un hosting de pago se enviaría por correo).
- La base de datos **no se llama como tú quieras**: el panel te asigna un nombre tipo
  `epiz_XXXXXXX_posretail`.

### 1. Crea tu cuenta y un sitio
1. Regístrate en <https://infinityfree.net/>.
2. **Create Account** → elige un subdominio gratis (ej. `posretail.free.nf`) o usa tu dominio.

### 2. Crea la base de datos (¡antes de importar!)
1. En el panel del sitio entra a **MySQL Databases**.
2. Crea una base. Anota los datos que te muestra:
   - **DB Name:** `epiz_XXXXXXX_posretail`
   - **DB User:** `epiz_XXXXXXX`
   - **DB Host:** `sqlXXX.infinityfree.com`
   - **DB Password:** la de tu cuenta.

### 3. Importa el esquema en phpMyAdmin
1. En **MySQL Databases** pulsa **Admin** (abre phpMyAdmin) junto a tu base.
2. Selecciona tu base `epiz_XXXXXXX_posretail` → pestaña **Importar**.
3. ⚠️ **Importante:** en InfinityFree **NO** ejecutes el `CREATE DATABASE` del archivo
   (la base ya existe). Tienes dos formas:
   - **Fácil:** abre `sql/pos_retail.sql`, **borra** las primeras líneas hasta antes de
     `SET FOREIGN_KEY_CHECKS = 0;` y guarda. Importa ese archivo recortado.
   - O copia/pega en la pestaña **SQL** solo **desde** `SET FOREIGN_KEY_CHECKS = 0;` en adelante.

### 4. Configura `config/db.php`
Rellena el **bloque de InfinityFree** con tus datos reales:

```php
$DB_HOST = 'sqlXXX.infinityfree.com';
$DB_NAME = 'epiz_XXXXXXX_posretail';
$DB_USER = 'epiz_XXXXXXX';
$DB_PASS = 'TU_CONTRASEÑA';
```

### 5. Sube los archivos
1. En el panel entra a **File Manager** (o usa FTP con FileZilla; los datos FTP están
   en **FTP Accounts**).
2. Entra a la carpeta **`htdocs`**.
3. Sube **el contenido** de la carpeta `pos-retail` **directamente dentro de `htdocs`**
   (que `index.php` quede en `htdocs/index.php`).
   - Así `BASE_URL` queda en `'/'` y no tienes que tocar nada.
   - Si en cambio subes a `htdocs/pos-retail/`, abre `includes/functions.php` y cambia:
     ```php
     define('BASE_URL', '/pos-retail/');
     ```

### 6. Prueba el sitio
Abre `https://tusubdominio.free.nf/` e inicia sesión con `admin` / `Admin#2024`.

> La primera carga puede tardar; InfinityFree a veces muestra una pantalla de
> verificación inicial. Recarga si es necesario.

---

## 🔐 Reglas del módulo de seguridad

| Regla del enunciado | Implementación |
|---|---|
| Bloqueo tras **más de 3** intentos fallidos | `modules/login/index.php` cuenta `intentos_fallidos`; al llegar a 3 marca `bloqueado=1`. |
| Al menos **un método de recuperación** | `recuperar.php` genera un token (válido 1 h) y `reset.php` permite fijar nueva contraseña **y desbloquea** la cuenta. |
| Contraseña **> 7 y < 12** (8–11) con mayúscula, minúscula, número y especial | `validar_password()` en `includes/functions.php`, con medidor visual en vivo. |
| Contraseña **encriptada** en BD | `password_hash(..., PASSWORD_BCRYPT)` al registrar; `password_verify()` al entrar. |

> **Nota sobre el correo en InfinityFree:** como `mail()` está bloqueado en el plan
> gratuito, `recuperar.php` **muestra el enlace de restablecimiento en pantalla**. El
> código indica claramente dónde se enviaría por correo en un entorno de producción.

---

## ✅ Cómo se cumple cada requisito del enunciado

| Punto | Dónde se demuestra |
|---|---|
| **Módulo Login** | `modules/login/*` (bloqueo, recuperación, reglas, hash). |
| **Módulo Ventas** | `nueva.php` (POS), `comprobante.php` (**comprobante de venta + de pago**), `index.php` (**reporte de ventas**). Cada venta descuenta stock y registra Kardex. |
| **Módulo Compras** | `nueva.php`, `procesar.php` (suma stock + Kardex), **`devolucion.php` (devolución al proveedor)**, `comprobante.php`. |
| **Kardex de productos** | `modules/kardex/index.php` y la función `registrar_kardex()` (entradas por compra, salidas por venta y por devolución). |
| **Modelo ER** | `sql/pos_retail.sql` + `docs/modelo-er.*`. |
| **DERCAS** | `docs/DERCAS.md`. |
| **Trello (ágil)** | `docs/trello-guia.md`. |
| **Video 5–7 min** | `docs/guion-video.md`. |

---

## 🩺 Solución de problemas (FAQ)

- **"Access denied for user…"** → datos incorrectos en `config/db.php` (revisa host, usuario,
  base y contraseña que te dio InfinityFree).
- **Página en blanco / error 500** → revisa que subiste *todas* las carpetas (`includes`,
  `config`, `modules`, `assets`) y que `BASE_URL` corresponde a la ruta donde subiste el sitio.
- **Los estilos no cargan** → casi siempre es `BASE_URL` mal configurada. Debe terminar en `/`.
- **No puedo importar el SQL en InfinityFree** → recuerda **no** ejecutar el `CREATE DATABASE`;
  importa desde `SET FOREIGN_KEY_CHECKS = 0;`.
- **Me bloqueé la cuenta probando** → usa **¿Olvidaste tu contraseña?** en el login; el enlace
  de restablecimiento aparece en pantalla y desbloquea el usuario.

---

*Proyecto académico — Análisis de Sistemas I.*
