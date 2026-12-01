# LEEME — Proyecto final "Estilo León"

Tienda de ropa en línea hecha con **PHP tradicional orientado a objetos**, **MySQL con
PDO**, **Bootstrap 5** y **JavaScript**. Sin frameworks.

### Requisitos

- XAMPP con **PHP 8.2 o superior** y **MySQL/MariaDB**.
- Navegador moderno con JavaScript y `localStorage` habilitados.
- Bootstrap 5 se carga por CDN, así que hace falta conexión la primera vez (o copiar
  los archivos localmente).
- No se necesita Composer, framework ni virtual hosts.

---

## 1. Cómo instalar y correr el proyecto en XAMPP

1. Instala XAMPP (PHP 8.2 o superior) y abre el panel de control.
2. Inicia **Apache** y **MySQL**.
3. Copia la carpeta del proyecto en:

   ```
   C:\xampp\htdocs\tienda_ropa
   ```

   (Si vienes del ZIP, extrae `tienda_ropa.zip` dentro de `htdocs` y comprueba que
   quede `htdocs\tienda_ropa\public\index.php`.)

4. Importa la base de datos (paso 2 más abajo).
5. Abre en el navegador:

   ```
   http://localhost/tienda_ropa/public/index.php
   ```

> Si Apache o MySQL ya estaban apagados, el panel de XAMPP permite encenderlos con los
> botones *Start*. No hace falta configurar virtual hosts.

---

## 2. Cómo importar `esquema.sql`

El archivo canónico es **`database/esquema.sql`** (una copia idéntica está en la raíz).
Crea la base de datos, las 6 tablas y los datos de ejemplo.

### Opción A: phpMyAdmin (la más fácil)

1. Entra a `http://localhost/phpmyadmin`.
2. Pulsa la pestaña **Importar**.
3. Elige `C:\xampp\htdocs\tienda_ropa\database\esquema.sql`.
4. Pulsa **Importar**. Debe aparecer el mensaje *"Se ha importado correctamente"*.

### Opción B: línea de comandos

```powershell
$OutputEncoding = [System.Text.UTF8Encoding]::new()
Get-Content -Raw -Encoding UTF8 "C:\xampp\htdocs\tienda_ropa\database\esquema.sql" | & "C:\xampp\mysql\bin\mysql.exe" --default-character-set=utf8mb4 -h 127.0.0.1 -u root
```

En Windows con `cmd` también puedes usar:

```
C:\xampp\mysql\bin\mysql --default-character-set=utf8mb4 -u root < C:\xampp\htdocs\tienda_ropa\database\esquema.sql
```

> El SQL está en UTF-8 sin BOM y usa `utf8mb4_unicode_ci`. El parámetro
> `--default-character-set=utf8mb4` evita que los acentos se guarden como `?`.
> Con phpMyAdmin no hace falta ningún parámetro.

> **Importante:** importar el archivo borra y recrea las tablas (`DROP TABLE IF EXISTS`).
> Si quieres conservar pedidos de prueba, haz antes un backup desde phpMyAdmin.

### Comprobar la importación

Deben existir 6 tablas: `usuarios`, `categorias`, `productos`, `producto_tallas`,
`pedidos` y `detalle_pedido`.

---

## 3. Credenciales de prueba

| Rol | Correo | Contraseña |
|-----|--------|------------|
| Administrador | `admin@estiloleon.com` | `admin123` |
| Cliente | `cliente@estiloleon.com` | `cliente123` |

Las contraseñas están cifradas con `password_hash()` en el SQL; en texto plano solo
aparecen aquí para la demostración. También puedes registrar clientes nuevos desde
`?c=auth&a=registro`.

---

## 4. Estructura y explicación sencilla de cada parte

```
tienda_ropa/
├─ .htaccess                       Apache: índice público y bloqueo de carpetas internas
├─ config/config.php               Configuración (BASE automática, DB), helper h(), CSRF y flash
├─ config/config.local.php         Opcional: credenciales del hosting (no se sube a Git)
├─ database/esquema.sql            BD completa + datos de ejemplo (XAMPP)
├─ database/esquema_hosting.sql    Mismas tablas y datos, sin CREATE DATABASE (hosting)
├─ esquema.sql                     Copia del esquema (por si miras la raíz)
├─ public/
│  ├─ index.php                    Front controller: ?c=controlador&a=accion
│  ├─ css/estilo.css               Diseño propio (se suma a Bootstrap 5)
│  ├─ js/carrusel.js               Carrusel: lee productos del data-attribute generado en PHP
│  ├─ js/carrito.js                Carrito en localStorage: agregar/quitar/cantidad/total
│  ├─ js/tienda.js                 Confirmaciones y auto-ocultado de avisos
│  ├─ img/                         3 fotos de playeras + 4 fotos de hoodies/sudaderas (+ SVG de respaldo)
│  └─ prueba.php                   Prueba rápida de conexión PDO
├─ api/
│  ├─ productos.php                Servicio JSON: catálogo y filtro por categoría
│  └─ pedidos.php                  Servicio JSON: pedidos (sesión; admin ve todos)
└─ app/
   ├─ controllers/
   │  ├─ Controller.php            Base: vista(), redirigir(), requiereLogin(), requiereAdmin(), CSRF, subida
   │  ├─ AuthController.php        Login, registro, logout, regeneración de sesión
   │  ├─ ProductoController.php    Inicio y catálogo por categoría (público)
   │  ├─ PaginaController.php      Página Nosotros
   │  ├─ CarritoController.php     Ver carrito y confirmar pedido (login)
   │  ├─ PedidoController.php      Mis pedidos y detalle (login)
   │  └─ AdminController.php       Panel: CRUD productos/categorías, stock y estados
   ├─ models/
   │  ├─ Conexion.php              Singleton PDO
   │  ├─ Usuario.php               Usuarios y contraseñas cifradas
   │  ├─ Categoria.php             CRUD de categorías
   │  ├─ Producto.php              Fachada que delega en el repositorio
   │  └─ Pedido.php                Pedidos + transacción con descuento de stock
   ├─ repositories/
   │  └─ ProductoRepository.php    Acceso a datos de productos (patrón Repository)
   └─ views/
      ├─ layout/header.php         Menú común y mensajes flash (cambia según el rol)
      ├─ layout/footer.php         Bootstrap JS + scripts propios
      ├─ catalogo/listar.php       Portada/carrusel + rejilla de productos
      ├─ pagina/nosotros.php       Página Nosotros
      ├─ auth/                     Login y registro
      ├─ carrito/                  Carrito y confirmación
      ├─ pedidos/                  Historial y detalle del cliente
      └─ admin/                    Panel de administración
```

### ¿Qué hace cada parte?

- **Visitantes:** pueden ver Inicio, Playeras, Hoodies, Sudaderas, Nosotros, login y
  registro sin sesión. Solo carrito, pedidos y panel piden login.
- **Roles:** el menú muestra *Entrar* al visitante, *Mis pedidos* al cliente y
  *Panel admin / Pedidos* al administrador. `requiereAdmin()` bloquea el panel.
- **Catálogo y carrusel:** leen productos, precios e imágenes desde MySQL. Las playeras
  ya no están escritas a mano en JavaScript. Las fotos de hoodies y sudaderas son las
  cuatro imágenes reales (`hoodies-gris.jpeg`, `hoodies-negra.jpeg`,
  `sudaderas-azul.jpeg`, `sudaderas-rosa.jpeg`).
- **Precios visibles:** cada tarjeta muestra el precio sobre la foto (con el precio
  anterior tachado) para que se vea sin tener que desplazarse hasta el final de la
  tarjeta; el precio del carrusel lleva un fondo oscuro que se lee sobre cualquier imagen.
- **Carrito:** JavaScript guarda los artículos en `localStorage` y calcula el total sin
  recargar. El formulario envía un JSON oculto; PHP valida cada línea contra la BD.
  Solo el rol **cliente** puede comprar: el admin ve el Panel admin y no ve Carrito ni
  Mis pedidos. La cantidad se elige en un `select` (del 1 al stock, máximo 10 opciones)
  y el servidor comprueba otra vez que no supere el stock real.
- **Pedido:** `Pedido::crear()` usa una transacción: bloquea el stock (`FOR UPDATE`),
  comprueba disponibilidad, descuenta, guarda `pedidos` y `detalle_pedido`. Si algo
  falla, hace `rollback`.
- **Admin:** alta/baja/cambio de productos y categorías, subida de imagen a
  `public/img` (validando tipo y tamaño), edición de stock por talla y cambio de
  estado de pedidos.
- **Web services:** `api/productos.php` devuelve el catálogo en JSON (con
  `?categoria=Playeras` o `?categoria=1`); `api/pedidos.php` requiere sesión y devuelve
  los pedidos del cliente o todos si es admin (`?estado=enviado` también funciona).
- **Seguridad:** sentencias preparadas en TODA consulta, `h()` (`htmlspecialchars`) en
  toda salida, token CSRF en formularios POST, `session_regenerate_id()` al entrar,
  validación en servidor, menú por roles y cabeceras de seguridad. Si el usuario de la
  sesión ya no existe, se cierra la sesión y aparece *"Tu sesión expiró, inicia sesión
  de nuevo"*; los errores SQL se registran en el log (Apache / `error_log`) y nunca se
  muestran al usuario.

---

## 5. Rutas principales para probar

| Página | URL |
|--------|-----|
| Inicio / carrusel | `?c=producto&a=listar` |
| Playeras | `?c=producto&a=categoria&cat=Playeras` |
| Hoodies | `?c=producto&a=categoria&cat=Hoodies` |
| Sudaderas | `?c=producto&a=categoria&cat=Sudaderas` |
| Nosotros | `?c=pagina&a=nosotros` |
| Entrar / Registro | `?c=auth&a=login` / `?c=auth&a=registro` |
| Carrito (login) | `?c=carrito&a=ver` |
| Mis pedidos (login) | `?c=pedido&a=mis` |
| Panel admin | `?c=admin&a=index` |
| Productos admin | `?c=admin&a=productos` |
| Categorías admin | `?c=admin&a=categorias` |
| Pedidos admin | `?c=admin&a=pedidos` |
| API productos | `/tienda_ropa/api/productos.php` |
| API pedidos (login) | `/tienda_ropa/api/pedidos.php` |

Todas las URL relativas van precedidas de `http://localhost/tienda_ropa/public/index.php`
o de `/public/index.php` cuando el proyecto está en la raíz de un dominio (ver apartado 7).

### Web services (JSON)

**1) Catálogo — `GET /tienda_ropa/api/productos.php`**

Filtros opcionales: `?categoria=Playeras`, `?categoria=1`, `?id=3`.

```json
{
  "ok": true,
  "total": 1,
  "filtro": "Playeras",
  "productos": [
    {
      "id": 1,
      "nombre": "Playera negra",
      "descripcion": "Playera de algodón, corte clásico y acabado suave.",
      "precio": "299.00",
      "precio_anterior": "399.00",
      "imagen": "playera-negra.jpeg",
      "categoria": "Playeras",
      "tallas": [
        { "talla": "CH", "color": "Negro", "stock": 6 },
        { "talla": "M", "color": "Negro", "stock": 8 }
      ]
    }
  ]
}
```

Error: `HTTP 404` → `{"ok":false,"producto":null,"error":"Producto no encontrado"}`.

**2) Pedidos — `GET /tienda_ropa/api/pedidos.php`** (requiere la misma sesión del front controller)

Sin sesión: `HTTP 401` → `{"ok":false,"error":"Debes iniciar sesión para consultar pedidos."}`.
Con sesión de cliente devuelve solo los suyos; con sesión de admin devuelve todos
(admite `?estado=pagado`):

```json
{
  "ok": true,
  "rol": "cliente",
  "total": 1,
  "pedidos": [
    {
      "id": 1,
      "id_usuario": 2,
      "fecha": "2026-11-20 18:35:00",
      "total": "598.00",
      "estado": "entregado",
      "cliente": "Simone",
      "articulos": 1,
      "items": [
        {
          "id": 1,
          "id_pedido": 1,
          "id_producto": 1,
          "talla": "CH",
          "cantidad": 2,
          "precio": "299.00",
          "producto": "Playera negra",
          "imagen": "playera-negra.jpeg"
        }
      ]
    }
  ]
}
```

---

## 6. Qué se probó

- Las 7 rutas públicas devuelven HTTP 200 y muestran el menú común.
- Sin sesión, carrito / pedidos / panel redirigen al login (HTTP 302).
- Login de admin y de cliente; el menú cambia según el rol.
- Confirmación de pedido: se creó el registro en `pedidos` + `detalle_pedido` y el
  stock bajó exactamente en la cantidad comprada.
- Historial y detalle del pedido del cliente.
- CRUD de productos (con subida real de imagen y edición de stock por talla),
  CRUD de categorías y cambio de estado de pedido.
- `api/productos.php` sin filtro, filtrado por categoría y por id.
- `api/pedidos.php`: 401 sin sesión, pedidos propios como cliente, todos como admin
  y filtro por estado.
- Un POST con token CSRF inválido es rechazado.
- Un cliente intentando entrar al panel es redirigido.
- En el navegador: el carrusel cambia de producto, elegir talla y agregar al carrito
  actualiza el contador, cambiar cantidad y quitar artículos recalcula el total, y
  confirmar desde el formulario real crea el pedido y vacía el carrito.
- `php -l` sin errores en todos los archivos PHP y sin avisos nuevos en el log de Apache.

---

## 7. Despliegue en un hosting externo (InfinityFree u otro con PHP + MySQL)

La aplicación detecta sola su carpeta y su URL, así que el mismo código corre en
`http://localhost/tienda_ropa/public/index.php` y en un dominio propio sin tocar nada.

**Sitio en producción:** <https://estiloleon.infinityfreeapp.com/>  
**Repositorio:** <https://github.com/20simoneramos-stack/estilo-leon>  
Hosting: InfinityFree (PHP 8.4 + MySQL), base `if0_43578633_tienda`. La configuración del
servidor vive en `config/config.local.php`, que está excluido de Git.

1. **Sube los archivos** por FTP a la carpeta pública del hosting (`htdocs/`). Mantén la
   estructura: `app/`, `config/`, `database/`, `public/`, `api/`, `.htaccess`.
2. **Crea la base de datos** en el panel del hosting. Anota estos cuatro datos:
   servidor MySQL, nombre de la base, usuario y contraseña.
3. **Importa `database/esquema_hosting.sql`** desde phpMyAdmin (pestaña *Importar*).
   Ese archivo no crea la base porque el hosting ya la creó y con otro nombre.
4. **Crea `config/config.local.php`** con tus credenciales (este archivo no se sube a Git):

   ```php
   <?php
   define('DB_HOST', 'sqlXXX.infinityfree.com');
   define('DB_NOMBRE', 'if0_XXXXXXX_tienda_ropa');
   define('DB_USUARIO', 'if0_XXXXXXX');
   define('DB_CLAVE', 'tu_contraseña');
   ```

5. Abre el dominio. La portada queda en `https://tudominio/` y el front controller en
   `https://tudominio/public/index.php`; las dos rutas funcionan.
6. **Comprueba:** portada con productos, login de cliente, agregar al carrito y confirmar
   un pedido de prueba, y que `/app/`, `/config/` y `/database/` queden bloqueadas (403 en
   local; en InfinityFree el proxy responde 500/502), nunca con el código visible.

> Las contraseñas de ejemplo del SQL (`admin123`, `cliente123`) son solo para la
> demostración: si el sitio queda público, cámbialas desde el panel de administración
> o con un `UPDATE usuarios SET password_hash = ...` generado por `password_hash()`.

> Si el hosting no permite `.htaccess`, borra esos archivos; la tienda sigue funcionando,
> solo se pierde el bloqueo de carpetas internas y el índice automático.

---

## 8. Entregables complementarios

- `Diagramas_UML_Estilo_Leon.pdf`: diagrama de clases, casos de uso y secuencia.
- `Reporte_Tecnico_Estilo_Leon.pdf`: documentación técnica con capturas reales.
- `Presentacion_Estilo_Leon.pdf`: presentación de 10 diapositivas.

---

## 9. Alcance

- Pasarela de pago real y correos de confirmación quedan fuera del alcance del curso.
- Los diagramas UML y el reporte viven fuera del repositorio (solo se sube el código,
  el `LEEME.md` y los `.sql`).
