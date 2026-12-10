<?php
require_once __DIR__ . '/../includes/funciones.php';

$token = trim((string) ($_POST['token'] ?? $_GET['token'] ?? ''));
$tokenValid = preg_match('/^[a-f0-9]{64}$/D', $token) === 1;
$tokenHash = $tokenValid ? hash('sha256', $token) : '';
$errors = [];
$linkError = false;

if ($tokenValid) {
    $tokenQuery = db()->prepare(
        'SELECT id FROM password_reset_tokens WHERE token_hash = ? AND expires_at > NOW() AND used_at IS NULL LIMIT 1'
    );
    $tokenQuery->execute([$tokenHash]);
    $tokenValid = (bool) $tokenQuery->fetchColumn();
}
if (!$tokenValid) {
    $linkError = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_ok();
    if ($tokenValid) {
        $password = (string) ($_POST['clave_nueva'] ?? '');
        $confirmation = (string) ($_POST['confirmar_clave'] ?? '');

        if (strlen($password) < 10 || strlen($password) > 120 || !preg_match('/[0-9]/', $password) || !preg_match('/[A-Za-z]/', $password)) {
            $errors['clave_nueva'] = 'Usa al menos 10 caracteres, con una letra y un número.';
        }
        if ($password !== $confirmation) {
            $errors['confirmar_clave'] = 'La confirmación debe coincidir con la nueva contraseña.';
        }

        if (!$errors) {
            $database = db();
            $database->beginTransaction();
            try {
                $lockQuery = $database->prepare(
                    'SELECT user_id FROM password_reset_tokens ' .
                    'WHERE token_hash = ? AND expires_at > NOW() AND used_at IS NULL LIMIT 1 FOR UPDATE'
                );
                $lockQuery->execute([$tokenHash]);
                $accountId = $lockQuery->fetchColumn();
                if (!$accountId) {
                    $database->rollBack();
                    $linkError = true;
                    $tokenValid = false;
                } else {
                    $database->prepare('UPDATE usuarios SET password = ? WHERE id = ?')
                        ->execute([password_hash($password, PASSWORD_DEFAULT), (int) $accountId]);
                    $database->prepare(
                        'UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL'
                    )->execute([(int) $accountId]);
                    $database->commit();
                    aviso('Tu contraseña se actualizó. Ya puedes entrar con tu clave nueva.');
                    ir('auth/login.php');
                }
            } catch (Throwable $exception) {
                if ($database->inTransaction()) {
                    $database->rollBack();
                }
                throw $exception;
            }
        }
    }
}

$titulo = 'Crear una contraseña nueva';
require __DIR__ . '/../includes/header.php';
?>
<section class="shell section form-shell">
    <span class="eyebrow">JANZU / Recuperar acceso</span>
    <h1>Una nueva contraseña.</h1>
    <?php if ($linkError): ?>
        <div class="flash error" role="alert">
            <p>Este enlace ya no es válido o venció. Solicita uno nuevo para continuar.</p>
            <a href="<?= e(url('auth/olvide.php')) ?>">Solicitar otro enlace</a>
        </div>
    <?php else: ?>
        <p class="lead">Elige una contraseña segura para volver a tu cuenta.</p>
        <form method="post" class="form-card">
            <?= csrf_campo() ?>
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <h2>Crea tu contraseña</h2>
            <div class="form-field">
                <label for="clave_nueva">Nueva contraseña</label>
                <input id="clave_nueva" name="clave_nueva" type="password" autocomplete="new-password" minlength="10" maxlength="120" data-required-message="Escribe la contraseña nueva de tu cuenta." aria-invalid="<?= isset($errors['clave_nueva']) ? 'true' : 'false' ?>" <?= isset($errors['clave_nueva']) ? 'aria-describedby="clave-nueva-error"' : '' ?> required>
                <?php if (isset($errors['clave_nueva'])): ?><p id="clave-nueva-error" class="field-error" role="alert"><?= e($errors['clave_nueva']) ?></p><?php endif; ?>
            </div>
            <div class="form-field">
                <label for="confirmar_clave">Confirma la contraseña</label>
                <input id="confirmar_clave" name="confirmar_clave" type="password" autocomplete="new-password" minlength="10" maxlength="120" data-required-message="Confirma la contraseña nueva." aria-invalid="<?= isset($errors['confirmar_clave']) ? 'true' : 'false' ?>" <?= isset($errors['confirmar_clave']) ? 'aria-describedby="confirmar-clave-error"' : '' ?> required>
                <?php if (isset($errors['confirmar_clave'])): ?><p id="confirmar-clave-error" class="field-error" role="alert"><?= e($errors['confirmar_clave']) ?></p><?php endif; ?>
            </div>
            <p class="form-note">Usa al menos 10 caracteres e incluye una letra y un número.</p>
            <button class="button button-dark" type="submit">Guardar contraseña <span aria-hidden="true">→</span></button>
        </form>
    <?php endif; ?>
    <p class="form-links"><a href="<?= e(url('auth/login.php')) ?>">Volver a iniciar sesión.</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
