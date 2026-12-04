<?php
declare(strict_types=1);

if (PHP_SAPI === 'cli') {
    // Keep the smoke test independent from Laragon's DOCUMENT_ROOT and session path.
    $_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__);
    ini_set('session.save_path', sys_get_temp_dir());
}

require_once __DIR__ . '/../includes/funciones.php';

$checks = 0;
$failures = [];
$assert = static function (bool $condition, string $label) use (&$checks, &$failures): void {
    $checks++;
    if (!$condition) {
        $failures[] = $label;
    }
};

$assert(e('<script>') === '&lt;script&gt;', 'La salida HTML debe escapar etiquetas.');
$assert(dinero(45000) === '$45.000', 'El precio debe mostrarse con separador colombiano.');
$assert(url('tienda.php') === '/tienda.php', 'Las rutas deben resolver desde la raíz del proyecto en CLI.');
$assert(str_contains(csrf_campo(), 'name="csrf"'), 'Los formularios deben incluir el token CSRF.');
$cartIcon = icono('carrito');
$assert(str_contains($cartIcon, '<svg') && str_contains($cartIcon, 'aria-hidden="true"'), 'Los iconos decorativos deben renderizar SVG accesible y coherente.');

$_SESSION['carrito'] = ['2' => '5', '4' => '0', 'bad' => 8, '-5' => 3, '6' => '100'];
$cleanCart = carrito();
$assert($cleanCart === [2 => 5, 6 => 99], 'El carrito debe aceptar IDs y cantidades válidos y limitar cada línea.');
$assert(carrito_cantidad() === 104, 'El contador debe sumar las unidades, no las líneas.');

$photoPath = foto_src(['id' => 1, 'nombre' => 'Prueba', 'imagen' => 'la-azul.jpg']);
$assert(str_contains($photoPath, 'assets/img/productos/la-azul.jpg'), 'La foto local debe resolverse dentro del catálogo.');
$moradaPhotoPath = foto_src(['id' => 6, 'nombre' => 'Morada Street', 'imagen' => 'morada-street.png']);
$assert(str_contains($moradaPhotoPath, 'assets/img/productos/morada-street.png'), 'La foto nueva de Morada Street debe resolverse desde el catálogo.');
$fallbackPath = foto_src(['id' => 2, 'nombre' => 'Prueba', 'imagen' => '../database/janzu.sql']);
$assert(str_contains($fallbackPath, 'assets/img/cap-placeholder.svg'), 'Una ruta de imagen no válida debe usar el recurso neutro.');
$card = tarjeta(['id' => 7, 'nombre' => 'Prueba urbana', 'categoria' => 'Adultos', 'descripcion' => 'Una descripción suficientemente larga para validar la tarjeta.', 'precio' => 52000, 'stock' => 3, 'destacado' => 0, 'imagen' => null]);
$assert(str_contains($card, 'data-cart-add') && str_contains($card, 'action="/carrito.php"'), 'Las tarjetas deben enviar el alta a la bolsa sin forzar navegación.');
$catalogSource = file_get_contents(__DIR__ . '/../tienda.php');
$assert(is_string($catalogSource) && str_contains($catalogSource, 'LIMIT ? OFFSET ?') && !str_contains($catalogSource, 'LIMIT :limit OFFSET :offset'), 'La consulta del catálogo debe usar parámetros PDO de un solo tipo.');
$assert(is_string($catalogSource) && substr_count($catalogSource, 'type="number" min="0" step="1"') === 2, 'Los filtros de precio deben aceptar cualquier valor entero en pesos.');
$adminSource = file_get_contents(__DIR__ . '/../admin/index.php');
$assert(is_string($adminSource) && str_contains($adminSource, 'id="precio" name="precio" type="number" min="1" max="999999999" step="1"'), 'El formulario administrativo debe aceptar valores enteros de precio en pesos.');
$headerSource = file_get_contents(__DIR__ . '/../includes/header.php');
$assert(is_string($headerSource) && str_contains($headerSource, 'class="header-logout"') && str_contains($headerSource, 'aria-label="Cerrar sesión"'), 'Cerrar sesión debe estar agrupado con las acciones de cuenta y conservar nombre accesible.');
$assert(is_string($headerSource) && str_contains($headerSource, "filemtime(__DIR__ . '/../assets/css/style.css')"), 'El navegador debe actualizar los estilos después de una modificación.');
$footerSource = file_get_contents(__DIR__ . '/../includes/footer.php');
$assert(is_string($footerSource) && str_contains($footerSource, "filemtime(__DIR__ . '/../assets/js/app.js')"), 'El navegador debe actualizar JavaScript después de una modificación.');
$appSource = file_get_contents(__DIR__ . '/../assets/js/app.js');
$assert(is_string($appSource) && str_contains($appSource, 'Escribe un correo válido con el formato nombre@dominio.com.'), 'Los correos inválidos deben recibir una instrucción específica.');
$assert(is_string($appSource) && str_contains($appSource, 'input.dataset.requiredMessage'), 'La validación debe admitir mensajes específicos por campo y formulario.');
$loginSource = file_get_contents(__DIR__ . '/../auth/login.php');
$assert(is_string($loginSource) && str_contains($loginSource, 'Escribe el correo electrónico asociado a tu cuenta.'), 'El acceso debe explicar qué correo necesita.');
$registerSource = file_get_contents(__DIR__ . '/../auth/registro.php');
$assert(is_string($registerSource) && str_contains($registerSource, 'Indica tu correo electrónico para crear la cuenta.'), 'El registro debe explicar qué correo necesita.');
$contactSource = file_get_contents(__DIR__ . '/../contacto.php');
$assert(is_string($contactSource) && str_contains($contactSource, 'Escribe tu correo electrónico para recibir la respuesta.'), 'Contacto debe explicar para qué solicita el correo.');
$assert(is_string($appSource) && str_contains($appSource, 'La confirmación debe coincidir con la nueva contraseña.'), 'La confirmación de contraseña debe identificar el campo que necesita corrección.');
$styleSource = file_get_contents(__DIR__ . '/../assets/css/style.css');
$assert(is_string($styleSource) && str_contains($styleSource, '.product-buy strong { font-size: 16px;') && str_contains($styleSource, '.product-detail-price { display: flex; align-items: baseline; gap: 10px; margin: 21px 0; font-size: 26px;'), 'Los precios deben tener mayor presencia en tarjetas y páginas de producto.');
$databaseSource = file_get_contents(__DIR__ . '/../config/database.php');
$assert(is_string($databaseSource) && str_contains($databaseSource, "getenv('MYSQLHOST')") && str_contains($databaseSource, "getenv('MYSQLPORT')"), 'La conexión debe aceptar las variables de Railway sin cambiar Laragon.');
$assert(is_string($databaseSource) && str_contains($databaseSource, "';port=' ."), 'La conexión MySQL debe respetar el puerto configurado.');
$assert(is_file(__DIR__ . '/../Dockerfile') && is_file(__DIR__ . '/../deploy/apache-janzu.conf'), 'El contenedor debe incluir Apache y su configuración de producción.');
$dockerfileSource = file_get_contents(__DIR__ . '/../Dockerfile');
$assert(is_string($dockerfileSource) && str_contains($dockerfileSource, 'a2enmod mpm_prefork rewrite headers') && str_contains($dockerfileSource, 'apache2ctl configtest'), 'La imagen debe cargar un solo MPM y validar Apache antes de desplegar.');
$assert(is_file(__DIR__ . '/../scripts/railway-entrypoint.sh') && is_file(__DIR__ . '/../health/index.php'), 'El despliegue debe exponer una verificación de salud y arrancar Apache.');
$entrypointSource = file_get_contents(__DIR__ . '/../scripts/railway-entrypoint.sh');
$assert(is_string($entrypointSource) && str_contains($entrypointSource, 'mpm_event.load') && str_contains($entrypointSource, 'apache2ctl configtest'), 'El inicio debe corregir y validar los módulos de Apache en tiempo de ejecución.');
$assert(is_file(__DIR__ . '/../healthcheck') && trim((string) file_get_contents(__DIR__ . '/../healthcheck')) === 'ok', 'La ruta de salud de Railway debe responder un recurso sencillo.');
$assert(is_file(__DIR__ . '/../scripts/railway-db-init.sh'), 'La inicialización de MySQL debe ejecutarse desde un script separado.');
$dbInitSource = file_get_contents(__DIR__ . '/../scripts/railway-db-init.sh');
$assert(is_string($dbInitSource) && str_contains($dbInitSource, 'MYSQL_PWD=') && str_contains($dbInitSource, 'database/janzu.sql') && str_contains($dbInitSource, "-e '/^USE janzu;$/d'"), 'El inicio debe importar el esquema en la base asignada sin exponer claves ni requerir permisos globales.');
$assert(is_string($dbInitSource) && str_contains($dbInitSource, '--default-character-set=utf8mb4') && str_contains($dbInitSource, 'CONVERT(BINARY CONVERT'), 'Los textos del catálogo deben conservar UTF-8 al importarse y corregirse si ya quedaron mal codificados.');
$assert(is_string($dbInitSource) && preg_match('/^\s*(?:db_client|mariadb)\b.*CREATE DATABASE/m', $dbInitSource) !== 1, 'El usuario de aplicación no debe requerir permiso para crear bases en el servidor.');
$assert(is_string($entrypointSource) && strpos($entrypointSource, 'janzu-db-init') < strpos($entrypointSource, 'exec apache2-foreground'), 'Apache debe esperar a que el esquema esté listo antes de servir la tienda.');
$railwayConfig = json_decode((string) file_get_contents(__DIR__ . '/../railway.json'), true);
$assert(($railwayConfig['build']['builder'] ?? null) === 'DOCKERFILE' && ($railwayConfig['build']['dockerfilePath'] ?? null) === 'Dockerfile', 'Railway debe compilar el Dockerfile del proyecto de forma explícita.');
$assert(($railwayConfig['deploy']['healthcheckPath'] ?? null) === '/healthcheck', 'Railway debe verificar el archivo de salud estático.');
$adminUploadSource = file_get_contents(__DIR__ . '/../admin/index.php');
$assert(is_string($adminUploadSource) && str_contains($adminUploadSource, "getenv('JANZU_UPLOAD_DIR')"), 'Las fotos administradas deben guardarse en el volumen persistente de Railway.');
$assert(is_string($source = file_get_contents(__DIR__ . '/../includes/funciones.php')) && str_contains($source, "url('product-uploads/'"), 'Las fotos subidas deben servirse desde la ruta persistente protegida.');

if ($failures) {
    fwrite(STDERR, "Fallaron " . count($failures) . " de $checks comprobaciones:\n- " . implode("\n- ", $failures) . "\n");
    exit(1);
}

echo "OK: $checks comprobaciones básicas pasaron.\n";

