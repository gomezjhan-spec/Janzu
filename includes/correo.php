<?php
declare(strict_types=1);

/**
 * Uses authenticated SMTP with STARTTLS (587) or implicit TLS (465).
 * Mail credentials are read only from environment variables.
 */
function janzu_smtp_configured(): bool
{
    $host = trim((string) getenv('JANZU_SMTP_HOST'));
    $from = trim((string) getenv('JANZU_SMTP_FROM'));
    $secure = strtolower(trim((string) (getenv('JANZU_SMTP_SECURE') ?: 'tls')));
    $user = (string) getenv('JANZU_SMTP_USER');
    $pass = (string) getenv('JANZU_SMTP_PASS');

    return $host !== ''
        && preg_match('/^[A-Za-z0-9.-]+$/D', $host) === 1
        && filter_var($from, FILTER_VALIDATE_EMAIL) !== false
        && in_array($secure, ['tls', 'ssl'], true)
        && (($user === '' && $pass === '') || ($user !== '' && $pass !== ''));
}

function janzu_absolute_url(string $path): string
{
    $configuredUrl = trim((string) getenv('JANZU_PUBLIC_URL'));
    if ($configuredUrl !== '') {
        $parts = parse_url($configuredUrl);
        if (!$parts || !in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true)
            || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])
            || isset($parts['query']) || isset($parts['fragment'])) {
            return '';
        }
        $origin = strtolower($parts['scheme']) . '://' . $parts['host'];
        if (isset($parts['port'])) {
            $origin .= ':' . (int) $parts['port'];
        }
        $origin .= rtrim((string) ($parts['path'] ?? ''), '/');
        return $origin . url($path);
    }

    $railwayDomain = trim((string) getenv('RAILWAY_PUBLIC_DOMAIN'));
    if ($railwayDomain !== '' && preg_match('/^[A-Za-z0-9.-]+$/D', $railwayDomain)) {
        return 'https://' . $railwayDomain . url($path);
    }

    $host = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if ($host === '' || !preg_match('/^[A-Za-z0-9.-]+(?::[0-9]{1,5})?$/D', $host)) {
        return '';
    }
    $forwardedProtocol = strtolower(trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $forwardedProtocol === 'https';
    return ($https ? 'https://' : 'http://') . $host . url($path);
}

function janzu_smtp_expect($socket, array $expectedCodes): void
{
    do {
        $line = fgets($socket, 515);
        if ($line === false) {
            throw new RuntimeException('SMTP connection ended unexpectedly.');
        }
        $code = (int) substr($line, 0, 3);
        $moreLines = isset($line[3]) && $line[3] === '-';
    } while ($moreLines);

    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException('SMTP server rejected the request.');
    }
}

function janzu_smtp_write($socket, string $data): void
{
    $length = strlen($data);
    $written = 0;
    while ($written < $length) {
        $result = fwrite($socket, substr($data, $written));
        if ($result === false || $result === 0) {
            throw new RuntimeException('SMTP message could not be sent.');
        }
        $written += $result;
    }
}

function janzu_smtp_command($socket, string $command, array $expectedCodes): void
{
    janzu_smtp_write($socket, $command . "\r\n");
    janzu_smtp_expect($socket, $expectedCodes);
}

function janzu_send_recovery_email(string $recipient, string $recipientName, string $resetUrl): void
{
    if (!janzu_smtp_configured()) {
        throw new RuntimeException('Password recovery email is not configured.');
    }

    $host = trim((string) getenv('JANZU_SMTP_HOST'));
    $port = (int) (getenv('JANZU_SMTP_PORT') ?: 587);
    $secure = strtolower(trim((string) (getenv('JANZU_SMTP_SECURE') ?: 'tls')));
    $username = (string) getenv('JANZU_SMTP_USER');
    $password = (string) getenv('JANZU_SMTP_PASS');
    $from = trim((string) getenv('JANZU_SMTP_FROM'));
    $fromName = trim((string) (getenv('JANZU_SMTP_FROM_NAME') ?: 'JANZU Headwear Collection'));

    if ($port < 1 || $port > 65535 || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
        throw new RuntimeException('SMTP configuration is invalid.');
    }

    $timeout = 15;
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'peer_name' => $host,
            'SNI_enabled' => true,
        ],
    ]);
    $target = ($secure === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
    $socket = @stream_socket_client($target, $errorCode, $errorMessage, $timeout, STREAM_CLIENT_CONNECT, $context);
    if ($socket === false) {
        throw new RuntimeException('SMTP server is unavailable.');
    }

    stream_set_timeout($socket, $timeout);
    try {
        janzu_smtp_expect($socket, [220]);
        $helo = trim((string) (getenv('JANZU_SMTP_HELO') ?: 'janzu.local'));
        if (!preg_match('/^[A-Za-z0-9.-]+$/D', $helo)) {
            $helo = 'janzu.local';
        }
        janzu_smtp_command($socket, 'EHLO ' . $helo, [250]);

        if ($secure === 'tls') {
            janzu_smtp_command($socket, 'STARTTLS', [220]);
            if (stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT) !== true) {
                throw new RuntimeException('SMTP TLS could not be enabled.');
            }
            janzu_smtp_command($socket, 'EHLO ' . $helo, [250]);
        }

        if ($username !== '') {
            janzu_smtp_command($socket, 'AUTH LOGIN', [334]);
            janzu_smtp_command($socket, base64_encode($username), [334]);
            janzu_smtp_command($socket, base64_encode($password), [235]);
        }

        janzu_smtp_command($socket, 'MAIL FROM:<' . $from . '>', [250]);
        janzu_smtp_command($socket, 'RCPT TO:<' . $recipient . '>', [250, 251]);
        janzu_smtp_command($socket, 'DATA', [354]);

        $cleanRecipientName = preg_replace('/[\r\n]+/', ' ', $recipientName) ?: 'Cliente';
        $cleanFromName = preg_replace('/[\r\n]+/', ' ', $fromName) ?: 'JANZU';
        $boundary = '=_JANZU_' . bin2hex(random_bytes(16));
        $recipientHeader = '=?UTF-8?B?' . base64_encode($cleanRecipientName) . '?= <' . $recipient . '>';
        $fromHeader = '=?UTF-8?B?' . base64_encode($cleanFromName) . '?= <' . $from . '>';
        $subject = '=?UTF-8?B?' . base64_encode('Restablece tu contraseña de JANZU') . '?=';
        $plain = "Hola {$cleanRecipientName},\n\nRecibimos una solicitud para cambiar la contraseña de tu cuenta JANZU. Abre este enlace dentro de los próximos 30 minutos:\n\n{$resetUrl}\n\nSi no solicitaste el cambio, puedes ignorar este mensaje.";
        $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeName = htmlspecialchars($cleanRecipientName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $html = '<!doctype html><html lang="es"><meta charset="utf-8"><body style="margin:0;background:#f7f6f2;font-family:Arial,sans-serif;color:#151515">'
            . '<main style="max-width:560px;margin:32px auto;padding:32px;background:#fff">'
            . '<p style="letter-spacing:.28em;font-weight:bold">JANZU</p><p style="color:#747474">HEADWEAR COLLECTION</p>'
            . '<h1 style="font-size:26px">Restablece tu contraseña</h1>'
            . '<p>Hola ' . $safeName . ', recibimos una solicitud para cambiar la contraseña de tu cuenta.</p>'
            . '<p style="margin:28px 0"><a href="' . $safeUrl . '" style="display:inline-block;padding:14px 22px;background:#151515;color:#fff;text-decoration:none">Crear nueva contraseña</a></p>'
            . '<p style="color:#747474;font-size:13px">Este enlace vence en 30 minutos y solo se puede usar una vez. Si no solicitaste el cambio, ignora este mensaje.</p>'
            . '</main></body></html>';
        $message = 'From: ' . $fromHeader . "\r\n"
            . 'To: ' . $recipientHeader . "\r\n"
            . 'Subject: ' . $subject . "\r\n"
            . 'Date: ' . gmdate('D, d M Y H:i:s') . " +0000\r\n"
            . 'MIME-Version: 1.0' . "\r\n"
            . 'Content-Type: multipart/alternative; boundary="' . $boundary . '"' . "\r\n\r\n"
            . '--' . $boundary . "\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n"
            . quoted_printable_encode($plain) . "\r\n"
            . '--' . $boundary . "\r\n"
            . "Content-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n"
            . quoted_printable_encode($html) . "\r\n"
            . '--' . $boundary . "--\r\n";
        $message = preg_replace("/\r?\n/", "\r\n", $message) ?? $message;
        $message = preg_replace('/^\./m', '..', $message) ?? $message;

        janzu_smtp_write($socket, $message . "\r\n.\r\n");
        janzu_smtp_expect($socket, [250]);
        janzu_smtp_command($socket, 'QUIT', [221]);
    } finally {
        fclose($socket);
    }
}
