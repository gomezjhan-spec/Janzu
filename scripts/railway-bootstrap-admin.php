<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$pdo = db();
$promotionEmail = filter_var(getenv('JANZU_PROMOTE_ADMIN_EMAIL') ?: '', FILTER_VALIDATE_EMAIL);
if ($promotionEmail) {
    $findAccount = $pdo->prepare('SELECT rol FROM usuarios WHERE email = ? LIMIT 1');
    $findAccount->execute([$promotionEmail]);
    $currentRole = $findAccount->fetchColumn();

    if ($currentRole === false) {
        fwrite(STDOUT, "[JANZU] No se encontró una cuenta para asignarle el rol de administrador.\n");
    } elseif ((string) $currentRole === 'admin') {
        fwrite(STDOUT, "[JANZU] La cuenta solicitada ya tiene el rol de administrador.\n");
    } else {
        $promoteAccount = $pdo->prepare("UPDATE usuarios SET rol = 'admin' WHERE email = ?");
        $promoteAccount->execute([$promotionEmail]);
        fwrite(STDOUT, "[JANZU] Se asignó el rol de administrador a la cuenta existente.\n");
    }
}

$email = filter_var(getenv('JANZU_BOOTSTRAP_ADMIN_EMAIL') ?: '', FILTER_VALIDATE_EMAIL);
$password = getenv('JANZU_BOOTSTRAP_ADMIN_PASSWORD') ?: '';
if (!$email || strlen($password) < 16) {
    fwrite(STDERR, "La cuenta inicial de administración no está configurada; puedes habilitarla después de crear una cuenta.\n");
    exit(0);
}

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
