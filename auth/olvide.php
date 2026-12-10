<?php
require_once __DIR__ . '/../includes/funciones.php';
require_once __DIR__ . '/../includes/correo.php';

if (usuario()) {
    ir(usuario()['rol'] === 'admin' ? 'admin/index.php' : 'cliente/index.php');
}

$email = '';
$emailError = '';
$mailConfigured = janzu_smtp_configured();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_ok();
    $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $emailError = 'Escribe un correo electrónico válido asociado a tu cuenta.';
    } else {
        $database = db();
        $database->exec(
            'DELETE FROM password_reset_tokens WHERE expires_at < DATE_SUB(NOW(), INTERVAL 1 DAY) ' .
            'OR used_at < DATE_SUB(NOW(), INTERVAL 1 DAY)'
        );
        $accountQuery = $database->prepare('SELECT id, nombre, email FROM usuarios WHERE email = ? LIMIT 1');
        $accountQuery->execute([$email]);
        $account = $accountQuery->fetch();

        if ($account && $mailConfigured) {
            $rateQuery = $database->prepare(
                'SELECT COUNT(*) FROM password_reset_tokens WHERE user_id = ? ' .
                'AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)'
            );
            $rateQuery->execute([(int) $account['id']]);
            if ((int) $rateQuery->fetchColumn() < 3) {
                $token = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $token);
                $database->prepare(
                    'UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL'
                )->execute([(int) $account['id']]);
                $database->prepare(
                    'INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) ' .
                    'VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
                )->execute([(int) $account['id'], $tokenHash]);

                $resetUrl = janzu_absolute_url('auth/restablecer.php?token=' . rawurlencode($token));
                try {
                    if ($resetUrl === '') {
                        throw new RuntimeException('Public application URL is not configured.');
                    }
                    janzu_send_recovery_email($account['email'], $account['nombre'], $resetUrl);
                } catch (Throwable $exception) {
                    $database->prepare('DELETE FROM password_reset_tokens WHERE token_hash = ?')->execute([$tokenHash]);
                    error_log('[JANZU] Password recovery email delivery failed or is not configured.');
                }
            }
        }

        if ($mailConfigured) {
            aviso('Si existe una cuenta con ese correo, recibirás un enlace para cambiar la contraseña. Revisa también la carpeta de correo no deseado. El enlace vence en 30 minutos.');
        } else {
            aviso('La recuperación por correo aún no está configurada. Contacta al administrador para restablecer tu acceso.', 'error');
        }
        ir('auth/olvide.php');
    }
}

$titulo = 'Olvidé mi contraseña';
require __DIR__ . '/../includes/header.php';
?>
<section class="shell section form-shell">
    <span class="eyebrow">JANZU / Recuperar acceso</span>
    <h1>Volvamos a entrar.</h1>
    <p class="lead">Escribe el correo de tu cuenta y te enviaremos un enlace seguro para crear una contraseña nueva.</p>
    <?php if (!$mailConfigured): ?><p class="flash error" role="status">La recuperación por correo aún no está configurada. Contacta al administrador para restablecer tu acceso.</p><?php endif; ?>
    <form method="post" class="form-card">
        <?= csrf_campo() ?>
        <h2>Recupera tu contraseña</h2>
        <div class="form-field">
            <label for="email">Correo electrónico</label>
            <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email" maxlength="150" data-required-message="Escribe el correo electrónico de tu cuenta." aria-invalid="<?= $emailError !== '' ? 'true' : 'false' ?>" <?= $emailError !== '' ? 'aria-describedby="email-error"' : '' ?> required>
            <?php if ($emailError !== ''): ?><p id="email-error" class="field-error" role="alert"><?= e($emailError) ?></p><?php endif; ?>
        </div>
        <button class="button button-dark" type="submit">Enviar enlace <span aria-hidden="true">→</span></button>
        <p class="form-links"><a href="<?= e(url('auth/login.php')) ?>">Volver a iniciar sesión.</a></p>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
