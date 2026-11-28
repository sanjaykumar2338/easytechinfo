<?php
require __DIR__ . '/includes/contact-form.php';
require __DIR__ . '/includes/smtp.php';
eti_start_contact_session();
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function respond(int $status, string $message, array $errors = []): never {
    http_response_code($status);
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => $status === 200, 'message' => $message, 'errors' => $errors], JSON_UNESCAPED_SLASHES);
    } else {
        header('Content-Type: text/html; charset=UTF-8');
        echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Project enquiry | EasyTechInfo</title><main style="max-width:42rem;margin:4rem auto;padding:1rem;font:1rem/1.6 system-ui"><h1>Project enquiry</h1><p role="status">' . eti_h($message) . '</p><p><a href="' . eti_h(eti_path('/')) . '">Return to EasyTechInfo</a></p></main></html>';
    }
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); respond(405, 'This endpoint accepts project enquiries by POST only.'); }
if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 20000) respond(413, 'Your enquiry is too long. Please shorten it and try again.');
$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['eti_csrf']) || !hash_equals($_SESSION['eti_csrf'], $token)) respond(403, 'Your session expired. Refresh the page and try again.');
$now = time();
$attempts = array_values(array_filter($_SESSION['eti_attempts'] ?? [], fn($time) => is_int($time) && $time > $now - 900));
if (count($attempts) >= 5) respond(429, 'Too many attempts. Please wait 15 minutes before trying again.');
$attempts[] = $now;
$_SESSION['eti_attempts'] = $attempts;
if (!empty($_POST['website'])) respond(422, 'We could not process this enquiry.');
$fields = ['full_name', 'email', 'company', 'phone', 'service', 'budget', 'project_description'];
$data = [];
foreach ($fields as $field) {
    $value = $_POST[$field] ?? '';
    if (!is_string($value)) respond(422, 'Please correct the highlighted fields.', [$field => 'Enter a valid value.']);
    $data[$field] = trim($value);
}
$errors = [];
if ($data['full_name'] === '' || mb_strlen($data['full_name']) > 120 || preg_match('/[\x00-\x1F\x7F]/', $data['full_name'])) $errors['full_name'] = 'Enter your full name (up to 120 characters).';
if (strlen($data['email']) > 254 || preg_match('/[\r\n]/', $data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
if (mb_strlen($data['company']) > 120 || preg_match('/[\x00-\x1F\x7F]/', $data['company'])) $errors['company'] = 'Enter a company name up to 120 characters.';
if ($data['phone'] !== '' && !preg_match('/^[+()0-9\s-]{7,30}$/D', $data['phone'])) $errors['phone'] = 'Enter a valid phone number.';
$services = eti_services();
if (!isset($services[$data['service']]) && $data['service'] !== 'not-sure') $errors['service'] = 'Select a service.';
$budgets = ['' => '', 'under-1000' => 'Under USD 1,000', '1000-5000' => 'USD 1,000–5,000', '5000-10000' => 'USD 5,000–10,000', '10000-plus' => 'USD 10,000+'];
if (!array_key_exists($data['budget'], $budgets)) $errors['budget'] = 'Select a listed budget or prefer to discuss.';
if (mb_strlen($data['project_description']) < 20 || mb_strlen($data['project_description']) > 5000 || str_contains($data['project_description'], "\0")) $errors['project_description'] = 'Describe the project in 20 to 5,000 characters.';
if ($errors) respond(422, 'Please correct the highlighted fields.', $errors);
$data['service_name'] = $data['service'] === 'not-sure' ? 'Not sure yet' : $services[$data['service']]['name'];
$data['budget_name'] = $budgets[$data['budget']];
try {
    $config = eti_smtp_config();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = hash_hmac('sha256', $ip, $config['rate_secret']);
    $file = sys_get_temp_dir() . '/eti-rate-' . $key;
    $handle = fopen($file, 'c+');
    if (!$handle || !flock($handle, LOCK_EX)) throw new RuntimeException('Rate limit store unavailable.');
    try {
        $state = json_decode(stream_get_contents($handle), true) ?: [];
        $fresh = (int) ($state['since'] ?? 0) <= $now - 3600;
        $window = $fresh ? $now : (int) $state['since'];
        $count = $fresh ? 0 : (int) ($state['count'] ?? 0);
        $limited = $count >= 10;
        if (!$limited) {
            rewind($handle); ftruncate($handle, 0);
            fwrite($handle, json_encode(['since' => $window, 'count' => $count + 1])); fflush($handle);
        }
    } finally { flock($handle, LOCK_UN); fclose($handle); }
    if ($limited) respond(429, 'Too many enquiries. Please try again later.');
    if (random_int(1, 100) === 1) foreach (glob(sys_get_temp_dir() . '/eti-rate-*') ?: [] as $old) if (filemtime($old) < $now - 3600) @unlink($old);
    eti_send_enquiry($data, $config);
    respond(200, 'Thank you. Your project enquiry was received successfully.');
} catch (Throwable $error) {
    respond(503, 'We could not send your enquiry right now. Please contact us by email or WhatsApp.');
}
