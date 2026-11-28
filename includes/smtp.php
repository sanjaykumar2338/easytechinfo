<?php
function eti_smtp_config(): array {
    $configPath = getenv('EASYTECHINFO_SMTP_CONFIG');
    $resolved = $configPath ? realpath($configPath) : false;
    $project = realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR;
    $documentRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    if (!$resolved || str_starts_with($resolved, $project) || ($documentRoot && str_starts_with($resolved, rtrim($documentRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR))) throw new RuntimeException('SMTP configuration is unavailable.');
    $config = json_decode(file_get_contents($resolved), true, 512, JSON_THROW_ON_ERROR);
    foreach (['host', 'username', 'password', 'from_email', 'to_email', 'rate_secret'] as $key) {
        if (empty($config[$key]) || !is_string($config[$key])) throw new RuntimeException('SMTP configuration is incomplete.');
    }
    if (($config['port'] ?? null) !== 587 || !filter_var($config['from_email'], FILTER_VALIDATE_EMAIL) || !filter_var($config['to_email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('SMTP configuration is invalid.');
    if ($config['to_email'] !== 'sk963070@gmail.com') throw new RuntimeException('SMTP recipient is invalid.');
    if (!preg_match('/^[A-Za-z0-9.-]+$/D', $config['host'])) throw new RuntimeException('SMTP host is invalid.');
    return $config;
}
function eti_smtp_read($socket, array $codes): string {
    $reply = '';
    do {
        $line = fgets($socket, 1024);
        if ($line === false) throw new RuntimeException('SMTP connection closed.');
        $reply .= $line;
    } while (isset($line[3]) && $line[3] === '-');
    if (!in_array((int) substr($line, 0, 3), $codes, true)) throw new RuntimeException('SMTP server rejected a command.');
    return $reply;
}
function eti_smtp_command($socket, string $command, array $codes): string {
    $payload = $command . "\r\n";
    while ($payload !== '') {
        $written = fwrite($socket, $payload);
        if ($written === false || $written === 0) throw new RuntimeException('SMTP write failed.');
        $payload = substr($payload, $written);
    }
    return eti_smtp_read($socket, $codes);
}
function eti_send_enquiry(array $data, array $config): void {
    $context = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $config['host'], 'SNI_enabled' => true]]);
    $socket = @stream_socket_client('tcp://' . $config['host'] . ':587', $errno, $error, 15, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) throw new RuntimeException('SMTP connection unavailable.');
    stream_set_timeout($socket, 15);
    try {
        eti_smtp_read($socket, [220]);
        eti_smtp_command($socket, 'EHLO easytechinfo.net', [250]);
        eti_smtp_command($socket, 'STARTTLS', [220]);
        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) throw new RuntimeException('SMTP TLS failed.');
        eti_smtp_command($socket, 'EHLO easytechinfo.net', [250]);
        eti_smtp_command($socket, 'AUTH LOGIN', [334]);
        eti_smtp_command($socket, base64_encode($config['username']), [334]);
        eti_smtp_command($socket, base64_encode($config['password']), [235]);
        eti_smtp_command($socket, 'MAIL FROM:<' . $config['from_email'] . '>', [250]);
        eti_smtp_command($socket, 'RCPT TO:<' . $config['to_email'] . '>', [250, 251]);
        eti_smtp_command($socket, 'DATA', [354]);
        $lines = [
            'Full name: ' . $data['full_name'], 'Email: ' . $data['email'],
            'Company: ' . ($data['company'] ?: 'Not provided'), 'Phone: ' . ($data['phone'] ?: 'Not provided'),
            'Service: ' . $data['service_name'], 'Budget: ' . ($data['budget_name'] ?: 'Not provided'),
            '', 'Project description:', $data['project_description']
        ];
        $body = implode("\r\n", $lines);
        $body = preg_replace('/\r\n|\r|\n/', "\r\n", $body);
        $encodedBody = chunk_split(base64_encode($body), 76, "\r\n");
        $message = 'From: EasyTechInfo Website <' . $config['from_email'] . ">\r\n" .
            'To: <' . $config['to_email'] . ">\r\n" .
            'Reply-To: <' . $data['email'] . ">\r\n" .
            "Subject: New EasyTechInfo project enquiry\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . $encodedBody;
        eti_smtp_command($socket, $message . "\r\n.", [250]);
        eti_smtp_command($socket, 'QUIT', [221]);
    } finally { fclose($socket); }
}
