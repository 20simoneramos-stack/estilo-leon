<?php
/**
 * Configuración global del proyecto "Estilo León".
 * Se incluye desde el front controller y desde los web services.
 */

/**
 * Credenciales y rutas propias de cada entorno.
 * En el hosting se sube config/config.local.php (ignorado por Git) con:
 *   define('DB_HOST', 'sqlXXX.infinityfree.com');
 *   define('DB_NOMBRE', 'if0_XXXXXXX_tienda_ropa');
 *   define('DB_USUARIO', 'if0_XXXXXXX');
 *   define('DB_CLAVE', 'la_contraseña');
 */
$configLocal = __DIR__ . '/config.local.php';
if (is_file($configLocal)) {
    require $configLocal;
}

// BASE ya la define public/index.php. Si se llama a este archivo desde /api la definimos aquí.
// Se calcula sola comparando la carpeta del proyecto con la raíz del sitio, así funciona
// igual en http://localhost/tienda_ropa/public/ y en un dominio propio.
if (!defined('BASE')) {
    $documentRoot = str_replace('\\', '/', rtrim((string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''), '/'));
    $raizProyecto = str_replace('\\', '/', (string) realpath(dirname(__DIR__)));
    $prefijo = '';

    if ($documentRoot !== '' && stripos($raizProyecto, $documentRoot) === 0) {
        $prefijo = substr($raizProyecto, strlen($documentRoot));   // p. ej. "/tienda_ropa" o ""
        define('BASE', $prefijo . '/public/index.php');
        define('URL_PUBLICA', $prefijo . '/public/');
    } elseif ($documentRoot !== '' && stripos($raizProyecto . '/public', $documentRoot) === 0) {
        // El dominio apunta directo a la carpeta public/.
        define('BASE', '/index.php');
        define('URL_PUBLICA', '/');
    } else {
        define('BASE', '/tienda_ropa/public/index.php');
        define('URL_PUBLICA', '/tienda_ropa/public/');
    }
}
if (!defined('URL_PUBLICA')) {
    define('URL_PUBLICA', rtrim(str_replace('/index.php', '/', BASE), '/') . '/');
}

define('URL_IMGS', URL_PUBLICA . 'img/');        // URL pública de las imágenes
define('RUTA_IMGS', dirname(__DIR__) . '/public/img/'); // Ruta física para subir archivos

// Datos de conexión a MySQL. Por defecto, XAMPP (root sin contraseña);
// el hosting los redefine en config/config.local.php.
if (!defined('DB_HOST')) { define('DB_HOST', '127.0.0.1'); }
if (!defined('DB_NOMBRE')) { define('DB_NOMBRE', 'tienda_ropa'); }
if (!defined('DB_USUARIO')) { define('DB_USUARIO', 'root'); }
if (!defined('DB_CLAVE')) { define('DB_CLAVE', ''); }

/**
 * Escapa cualquier salida hacia HTML. Úsalo siempre en las vistas.
 */
function h(mixed $valor): string
{
    return htmlspecialchars($valor === null ? '' : (string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Devuelve (y crea si hace falta) el token CSRF de la sesión actual.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Imprime el campo oculto con el token CSRF para los formularios POST.
 */
function csrf_input(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

/**
 * Guarda un mensaje flash (se muestra una sola vez en la siguiente página).
 */
function flash(string $mensaje, string $tipo = 'success'): void
{
    $tipos = ['success', 'danger', 'warning', 'info'];
    $_SESSION['flash'] = [
        'mensaje' => $mensaje,
        'tipo' => in_array($tipo, $tipos, true) ? $tipo : 'info',
    ];
}

/**
 * Lee y borra el mensaje flash actual.
 */
function flash_tomar(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $mensaje = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $mensaje;
}
