<?php
function eti_start_contact_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || in_array($host, ['easytechinfo.net', 'www.easytechinfo.net'], true);
    session_name('eti_contact');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
function eti_csrf_token(): string {
    eti_start_contact_session();
    if (empty($_SESSION['eti_csrf'])) $_SESSION['eti_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['eti_csrf'];
}
function eti_services(): array {
    static $services;
    if ($services === null) {
        $services = json_decode(file_get_contents(__DIR__ . '/services.json'), true, 512, JSON_THROW_ON_ERROR);
    }
    return $services;
}
function eti_h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function eti_path(string $path): string {
    $root = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $project = realpath(__DIR__ . '/..');
    $base = ($root && $project && str_starts_with($project, rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR))
        ? str_replace(DIRECTORY_SEPARATOR, '/', substr($project, strlen(rtrim($root, DIRECTORY_SEPARATOR))))
        : '';
    return $base . $path;
}
function eti_render_contact_form(string $selected = ''): void {
    $services = eti_services();
    ?>
    <form class="contact-form-live" data-contact-form action="<?= eti_h(eti_path('/contact-submit.php')) ?>" method="post">
      <input type="hidden" name="csrf_token" value="<?= eti_h(eti_csrf_token()) ?>">
      <div class="form-trap" aria-hidden="true"><label for="contact-website-<?= eti_h($selected ?: 'home') ?>">Leave this field empty</label><input id="contact-website-<?= eti_h($selected ?: 'home') ?>" name="website" type="text" tabindex="-1" autocomplete="off"></div>
      <div class="form-field"><label for="contact-name-<?= eti_h($selected ?: 'home') ?>">Full name <span aria-hidden="true">*</span></label><input id="contact-name-<?= eti_h($selected ?: 'home') ?>" name="full_name" autocomplete="name" maxlength="120" required><small class="field-error" id="contact-name-<?= eti_h($selected ?: 'home') ?>-error"></small></div>
      <div class="form-field"><label for="contact-email-<?= eti_h($selected ?: 'home') ?>">Email address <span aria-hidden="true">*</span></label><input id="contact-email-<?= eti_h($selected ?: 'home') ?>" name="email" type="email" autocomplete="email" maxlength="254" required><small class="field-error" id="contact-email-<?= eti_h($selected ?: 'home') ?>-error"></small></div>
      <div class="form-field"><label for="contact-company-<?= eti_h($selected ?: 'home') ?>">Company name <span class="optional">optional</span></label><input id="contact-company-<?= eti_h($selected ?: 'home') ?>" name="company" autocomplete="organization" maxlength="120"><small class="field-error" id="contact-company-<?= eti_h($selected ?: 'home') ?>-error"></small></div>
      <div class="form-field"><label for="contact-phone-<?= eti_h($selected ?: 'home') ?>">Phone number <span class="optional">optional</span></label><input id="contact-phone-<?= eti_h($selected ?: 'home') ?>" name="phone" type="tel" autocomplete="tel" maxlength="30"><small class="field-error" id="contact-phone-<?= eti_h($selected ?: 'home') ?>-error"></small></div>
      <div class="form-field"><label for="contact-service-<?= eti_h($selected ?: 'home') ?>">Required service <span aria-hidden="true">*</span></label><select id="contact-service-<?= eti_h($selected ?: 'home') ?>" name="service" required><option value="">Select a service</option><?php foreach ($services as $slug => $service): ?><option value="<?= eti_h($slug) ?>" <?= $selected === $slug ? 'selected' : '' ?>><?= eti_h($service['name']) ?></option><?php endforeach; ?><option value="not-sure">Not sure yet</option></select><small class="field-error" id="contact-service-<?= eti_h($selected ?: 'home') ?>-error"></small></div>
      <div class="form-field"><label for="contact-budget-<?= eti_h($selected ?: 'home') ?>">Estimated project budget <span class="optional">optional</span></label><select id="contact-budget-<?= eti_h($selected ?: 'home') ?>" name="budget"><option value="">Prefer to discuss</option><option value="under-1000">Under USD 1,000</option><option value="1000-5000">USD 1,000–5,000</option><option value="5000-10000">USD 5,000–10,000</option><option value="10000-plus">USD 10,000+</option></select><small class="field-error" id="contact-budget-<?= eti_h($selected ?: 'home') ?>-error"></small></div>
      <div class="form-field form-wide"><label for="contact-description-<?= eti_h($selected ?: 'home') ?>">Project description <span aria-hidden="true">*</span></label><textarea id="contact-description-<?= eti_h($selected ?: 'home') ?>" name="project_description" rows="5" minlength="20" maxlength="5000" required placeholder="What are you building, and what problem should it solve?"></textarea><small class="field-error" id="contact-description-<?= eti_h($selected ?: 'home') ?>-error"></small></div>
      <div class="form-wide form-bottom"><button class="button" type="submit">Send project enquiry</button><p class="form-status" role="status" aria-live="polite" tabindex="-1"></p></div>
    </form>
    <?php
}
