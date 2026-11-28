<?php
if (strtolower($_SERVER['HTTP_HOST'] ?? '') === 'www.easytechinfo.net') {
    header('Location: https://easytechinfo.net/privacy.php', true, 301);
    exit;
}
$cssVersion = filemtime(__DIR__ . '/assets/css/style.css');
$faviconVersion = filemtime(__DIR__ . '/favicon.svg');
$currentYear = (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Privacy Policy | EasyTechInfo</title>
<meta name="description" content="Learn how EasyTechInfo uses optional Google Analytics, handles cookie preferences and protects information shared through this website.">
<meta name="robots" content="index,follow">
<link rel="canonical" href="https://easytechinfo.net/privacy.php">
<meta property="og:type" content="website">
<meta property="og:title" content="Privacy Policy | EasyTechInfo">
<meta property="og:description" content="How EasyTechInfo uses optional analytics and respects your cookie choices.">
<meta property="og:url" content="https://easytechinfo.net/privacy.php">
<meta property="og:site_name" content="EasyTechInfo">
<meta name="theme-color" content="#06111f">
<link rel="icon" href="favicon.svg?v=<?= $faviconVersion ?>" type="image/svg+xml">
<link rel="stylesheet" href="assets/css/style.css?v=<?= $cssVersion ?>">
<?php require __DIR__ . '/includes/analytics-head.php'; ?>
</head>
<body class="privacy-page">
<a class="skip-link" href="#main">Skip to content</a>
<header class="privacy-header">
  <div class="container privacy-header-inner">
    <a class="brand" href="/"><strong>EasyTechInfo</strong></a>
    <a class="privacy-home-link" href="/">← Back to home</a>
  </div>
</header>
<main id="main" class="privacy-main container">
  <p class="eyebrow">Your privacy</p>
  <h1>Privacy policy</h1>
  <p class="lead">EasyTechInfo uses optional analytics to learn how visitors use this website. You can accept or reject analytics at any time.</p>

  <section>
    <h2>Google Analytics 4</h2>
    <p>If you accept analytics, this site loads Google Analytics 4 with measurement ID <code>G-SEPYR5QG6X</code>. We record a page view and interactions such as clicks on contact methods, quote links, services, portfolio links, GitHub and LinkedIn. These events contain only the event name and measurement destination. We do not send enquiry messages, names, email addresses or phone numbers as custom event data.</p>
    <p>Google may receive technical information associated with a visit, such as browser and device details. We provide the page URL without query parameters and do not send the referring page URL through our Google tag configuration. Google Analytics may use cookies or similar storage after you accept.</p>
  </section>

  <section>
    <h2>Your choice</h2>
    <p>Analytics is off until you select “Accept analytics.” Selecting “Reject” keeps the Google Analytics script from loading. Your choice is saved in your browser’s local storage so the banner does not reappear on every visit. You can change it using the “Cookie settings” button below. If you previously accepted and later reject, this site stops sending further analytics events; you can also clear existing cookies in your browser.</p>
    <button class="privacy-settings-button" type="button" data-cookie-settings>Cookie settings</button>
  </section>

  <section>
    <h2>Contacting us</h2>
    <p>When you contact EasyTechInfo by email, telephone or WhatsApp, the information you share is handled through that service. We use it to respond to your enquiry. The site does not send your message contents to Google Analytics.</p>
    <p>For privacy questions, email <a href="mailto:info@easytechinfo.com">info@easytechinfo.com</a>.</p>
  </section>
</main>
<footer class="site-footer privacy-footer">
  <div class="container footer-bottom">
    <p>© <?= $currentYear ?> EasyTechInfo.</p>
    <a href="/">Home</a>
  </div>
</footer>
<?php require __DIR__ . '/includes/consent-ui.php'; ?>
</body>
</html>
