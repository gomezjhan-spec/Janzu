<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$email = filter_var(getenv('JANZU_BOOTSTRAP_ADMIN_EMAIL') ?: '', FILTER_VALIDATE_EMAIL);
$password = getenv('JANZU_BOOTSTRAP_ADMIN_PASSWORD') ?: '';
if (!$email || strlen($password) < 16) {
    fwrite(STDERR, "La cuenta inicial de administración no está configurada; puedes habilitarla después de crear una cuenta.\n");
    exit(0);
}

$pdo = db();
if ((int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn() > 0) {
    exit(0);
}

$createAdmin = $pdo->prepare('INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)');
$createAdmin->execute([
    'Administración JANZU',
    $email,
    password_hash($password, PASSWORD_DEFAULT),
    'admin',
]);
