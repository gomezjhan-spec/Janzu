<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_name('janzu_session');
    $https = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$projectRoot = realpath(dirname(__DIR__));
$basePath = '';
if ($documentRoot && $projectRoot && str_starts_with(strtolower($projectRoot), strtolower($documentRoot))) {
    $basePath = '/' . trim(str_replace('\\', '/', substr($projectRoot, strlen($documentRoot))), '/');
    if ($basePath === '/') {
        $basePath = '';
    }
}
define('BASE', $basePath);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE . '/' . ltrim($path, '/');
}

function dinero(int|float|string $amount): string
{
    return '$' . number_format((float) $amount, 0, ',', '.');
}

function icono(string $name): string
{
    $icons = [
        'coleccion' => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/>',
        'adultos' => '<circle cx="12" cy="8" r="3.3"/><path d="M5 20c.6-3.2 2.9-4.9 7-4.9s6.4 1.7 7 4.9"/>',
        'jovenes' => '<path d="m2 9 10-5 10 5-10 5-10-5Z"/><path d="M6 11v5c3.3 2.1 8.7 2.1 12 0v-5M22 9v6"/>',
        'ninos' => '<circle cx="12" cy="12" r="9"/><path d="M8.5 10h.01M15.5 10h.01M8.5 14c.8 1.2 2 1.8 3.5 1.8s2.7-.6 3.5-1.8"/>',
        'marca' => '<path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z"/><path d="m19 14 .9 2.1L22 17l-2.1.9L19 20l-.9-2.1L16 17l2.1-.9L19 14Z"/>',
        'cuenta' => '<circle cx="12" cy="8" r="3.5"/><path d="M4.5 20c.7-3.6 3.2-5.5 7.5-5.5s6.8 1.9 7.5 5.5"/>',
        'carrito' => '<path d="M2.5 4h2.2l2.1 10.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.5L21 8H6"/><circle cx="9.5" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
        'panel' => '<rect x="3.5" y="4" width="17" height="16" rx="1.5"/><path d="M3.5 9h17M9 9v11"/>',
        'resumen' => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/>',
        'productos' => '<path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z"/><path d="m3.8 7.7 8.2 4.5 8.2-4.5M12 12.2V21"/>',
        'pedidos' => '<path d="M6 3.5h12v17l-3-2-3 2-3-2-3 2v-17Z"/><path d="M9 8h6M9 12h6M9 16h3"/>',
        'clientes' => '<circle cx="9" cy="8" r="3"/><path d="M3.5 20c.5-3 2.3-4.5 5.5-4.5s5 1.5 5.5 4.5M16 5.4a3 3 0 0 1 0 5.8M17 15.8c2.1.5 3.2 1.9 3.5 4.2"/>',
        'mensajes' => '<path d="M4 5.5h16v11H9l-5 3v-14Z"/><path d="M8 9h8M8 13h5"/>',
        'salir' => '<path d="M10 4H5.5A1.5 1.5 0 0 0 4 5.5v13A1.5 1.5 0 0 0 5.5 20H10M14 8l4 4-4 4M8 12h10"/>',
        'perfil' => '<circle cx="12" cy="8" r="3.2"/><path d="M5 20c.5-3.2 2.8-4.8 7-4.8s6.5 1.6 7 4.8"/>',
        'historial' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'contacto' => '<path d="M3.5 6h17v12h-17z"/><path d="m4 7 8 6 8-6"/>',
    ];

    if (!isset($icons[$name])) {
        return '';
    }

    return '<svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">' . $icons[$name] . '</svg>';
}

function ir(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function volver_a(string $fallback): void
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $parts = $referer !== '' ? parse_url($referer) : false;
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $refererHost = strtolower((string) ($parts['host'] ?? $host));
    $path = (string) ($parts['path'] ?? '');
    $prefix = BASE === '' ? '/' : BASE . '/';

    if ($parts && $refererHost === $host && str_starts_with($path, $prefix)) {
        $target = $path . (isset($parts['query']) ? '?' . $parts['query'] : '');
        header('Location: ' . $target);
        exit;
    }
    ir($fallback);
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">';
}

function csrf_ok(): void
{
    $token = (string) ($_POST['csrf'] ?? '');
    if ($token === '' || !hash_equals(csrf(), $token)) {
        http_response_code(419);
        exit('La sesión venció. Recarga la página e inténtalo de nuevo.');
    }
}

function aviso(?string $message = null, string $type = 'ok'): ?array
{
    if ($message !== null) {
        $_SESSION['aviso'] = [$type, $message];
        return null;
    }
    $flash = $_SESSION['aviso'] ?? null;
    unset($_SESSION['aviso']);
    return $flash;
}

function usuario(): ?array
{
    return $_SESSION['user'] ?? null;
}

function exigir_login(): void
{
    if (!usuario()) {
        aviso('Inicia sesión para continuar.', 'error');
        ir('auth/login.php');
    }
}

function exigir_admin(): void
{
    if (!usuario() || (usuario()['rol'] ?? '') !== 'admin') {
        aviso('Esta sección requiere una cuenta administradora.', 'error');
        ir('auth/login.php');
    }
}

function carrito(): array
{
    if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    $clean = [];
    foreach ($_SESSION['carrito'] as $id => $quantity) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
        if ($id && $id > 0 && $quantity && $quantity > 0) {
            $clean[$id] = min($quantity, 99);
        }
    }
    $_SESSION['carrito'] = $clean;
    return $clean;
}

function carrito_cantidad(): int
{
    return array_sum(carrito());
}

function carrito_detalle(): array
{
    $cart = carrito();
    if (!$cart) {
        return [[], 0];
    }

    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $query = db()->prepare(
        "SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id = p.categoria_id " .
        "WHERE p.activo = 1 AND p.id IN ($placeholders)"
    );
    $query->execute($ids);

    $items = [];
    $total = 0;
    foreach ($query->fetchAll() as $product) {
        $quantity = min((int) $cart[$product['id']], (int) $product['stock']);
        if ($quantity < 1) {
            continue;
        }
        $product['cant'] = $quantity;
        $product['sub'] = $quantity * (int) $product['precio'];
        $total += $product['sub'];
        $items[] = $product;
    }
    return [$items, $total];
}

function foto_src(array $product): string
{
    $storedPath = (string) ($product['imagen'] ?? '');
    $isPersistentUpload = str_starts_with($storedPath, 'uploads/');
    $filename = basename($storedPath);
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $uploadDirectory = getenv('JANZU_UPLOAD_DIR') ?: (__DIR__ . '/../assets/img/productos/uploads');
    $file = $isPersistentUpload
        ? rtrim($uploadDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename
        : __DIR__ . '/../assets/img/productos/' . $filename;

    if ($filename !== '' && in_array($extension, $allowed, true) && is_file($file)) {
        return $isPersistentUpload
            ? url('product-uploads/' . rawurlencode($filename))
            : url('assets/img/productos/' . rawurlencode($filename));
    }
    return url('assets/img/cap-placeholder.svg');
}

function foto(array $product, string $class = ''): string
{
    return '<img class="foto ' . e($class) . '" src="' . e(foto_src($product)) . '" alt="Gorra ' .
        e($product['nombre'] ?? 'JANZU') . '" loading="lazy" width="640" height="480">';
}

function familia_color_producto(array $product): ?array
{
    $id = (int) ($product['id'] ?? 0);
    if (!in_array($id, [8, 9, 10], true)) {
        return null;
    }

    return [
        'key' => 'mini',
        'ids' => [8, 9, 10],
        'nombre' => 'Mini',
        'descripcion' => 'Una gorra infantil de silueta clásica, con visera flexible y ajuste cómodo. Disponible en amarillo, azul cielo y coral.',
    ];
}

function nombre_color_producto(array $product): string
{
    return match ((int) ($product['id'] ?? 0)) {
        8 => 'Amarillo',
        9 => 'Azul cielo',
        10 => 'Coral',
        default => (string) ($product['nombre'] ?? 'Color'),
    };
}

function color_hex_producto(array $product): string
{
    $color = strtolower(trim((string) ($product['color'] ?? '')));
    return preg_match('/^#[0-9a-f]{6}$/', $color) ? $color : '#d8d0c4';
}

function productos_unicos_por_familia_color(array $products): array
{
    $unique = [];
    $seenFamilies = [];

    foreach ($products as $product) {
        $family = familia_color_producto($product);
        if ($family !== null) {
            if (isset($seenFamilies[$family['key']])) {
                continue;
            }
            $seenFamilies[$family['key']] = true;
        }
        $unique[] = $product;
    }

    return $unique;
}

function variantes_color_producto(array $product): array
{
    $family = familia_color_producto($product);
    if ($family === null) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($family['ids']), '?'));
    $query = db()->prepare(
        'SELECT p.*, c.nombre AS categoria FROM productos p ' .
        'JOIN categorias c ON c.id = p.categoria_id ' .
        "WHERE p.activo = 1 AND p.id IN ($placeholders) ORDER BY p.id"
    );
    $query->execute($family['ids']);
    return $query->fetchAll();
}

function tarjeta(array $product): string
{
    $family = familia_color_producto($product);
    $variants = $family !== null ? variantes_color_producto($product) : [];
    if ($family !== null && $variants) {
        $product = $variants[0];
        $product['nombre'] = $family['nombre'];
        $product['descripcion'] = $family['descripcion'];
    } elseif (!$variants) {
        $family = null;
    }

    $id = (int) $product['id'];
    $stock = $family !== null
        ? array_sum(array_map(static fn(array $variant): int => (int) $variant['stock'], $variants))
        : (int) $product['stock'];
    $price = $family !== null
        ? min(array_map(static fn(array $variant): int => (int) $variant['precio'], $variants))
        : (int) $product['precio'];

    $html = '<article class="product-card">';
    $html .= '<a class="product-image" href="' . e(url('producto.php?id=' . $id)) . '">';
    $html .= foto($product);
    if (!empty($product['destacado'])) {
        $html .= '<span class="product-label">Selección JANZU</span>';
    }
    if ($stock < 1) {
        $html .= '<span class="product-label product-label-muted">Agotada</span>';
    }
    $html .= '</a><div class="product-info">';
    $html .= '<div class="product-category">' . e($product['categoria'] ?? 'Colección') . '</div>';
    $html .= '<a class="product-title" href="' . e(url('producto.php?id=' . $id)) . '"><h3>' . e($product['nombre']) . '</h3></a>';

    if ($family !== null) {
        $html .= '<div class="product-variant-preview" aria-label="Colores disponibles">';
        foreach ($variants as $variant) {
            $colorName = nombre_color_producto($variant);
            $html .= '<a class="product-variant-swatch" href="' . e(url('producto.php?id=' . (int) $variant['id'])) . '" aria-label="' . e('Ver Mini color ' . $colorName) . '" title="' . e($colorName) . '">';
            $html .= '<span class="product-variant-dot" style="--swatch:' . e(color_hex_producto($variant)) . '"></span></a>';
        }
        $colorCount = count($variants);
        $html .= '<span class="product-variant-count">' . $colorCount . ' ' . ($colorCount === 1 ? 'color' : 'colores') . '</span></div>';
    }

    if (!empty($product['descripcion'])) {
        $description = trim((string) $product['descripcion']);
        if (mb_strlen($description) > 118) {
            $description = mb_substr($description, 0, 115) . '…';
        }
        $html .= '<p class="product-copy">' . e($description) . '</p>';
    }
    $html .= '<div class="product-buy"><strong>' . ($family !== null ? 'Desde ' : '') . dinero($price) . '</strong>';
    if ($family !== null) {
        $html .= '<a class="button button-small" href="' . e(url('producto.php?id=' . $id)) . '">Elegir color</a>';
    } elseif ($stock > 0) {
        $html .= '<form method="post" action="' . e(url('carrito.php')) . '" data-cart-add>' . csrf_campo();
        $html .= '<input type="hidden" name="accion" value="agregar"><input type="hidden" name="id" value="' . $id . '">';
        $html .= '<input type="hidden" name="cantidad" value="1"><button class="button button-small" type="submit">Añadir</button></form>';
    } else {
        $html .= '<span class="stock-note">Sin existencias</span>';
    }
    $html .= '</div></div></article>';
    return $html;
}

function cart_payload(): array
{
    [$items, $total] = carrito_detalle();
    $payload = [];
    foreach ($items as $item) {
        $payload[] = [
            'id' => (int) $item['id'],
            'name' => (string) $item['nombre'],
            'quantity' => (int) $item['cant'],
            'stock' => (int) $item['stock'],
            'price' => (int) $item['precio'],
            'subtotal' => (int) $item['sub'],
            'image' => foto_src($item),
            'productUrl' => url('producto.php?id=' . (int) $item['id']),
        ];
    }
    return [
        'items' => $payload,
        'count' => array_sum(array_column($payload, 'quantity')),
        'total' => (int) $total,
    ];
}

function responder_carrito(bool $ok, string $message, string $fallback): void
{
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message] + cart_payload(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    aviso($message, $ok ? 'ok' : 'error');
    volver_a($fallback);
}
