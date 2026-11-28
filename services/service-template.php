<?php
require __DIR__ . '/../includes/contact-form.php';
$services = eti_services();
if (!isset($services[$slug])) { http_response_code(404); exit('Service not found.'); }
$service = $services[$slug];
$canonical = 'https://easytechinfo.net/services/' . $slug . '/';
$path = '/services/' . $slug . '/';
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
if ($host === 'www.easytechinfo.net' || ($host === 'easytechinfo.net' && parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === rtrim($path, '/'))) {
    header('Location: ' . $canonical, true, 301); exit;
}
$cssVersion = filemtime(__DIR__ . '/../assets/css/style.css');
$jsVersion = filemtime(__DIR__ . '/../assets/js/main.js');
$currentYear = (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y');
$schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'Service', '@id' => $canonical . '#service', 'name' => $service['name'], 'serviceType' => $service['name'], 'description' => $service['description'], 'url' => $canonical, 'provider' => ['@id' => 'https://easytechinfo.net/#organization'], 'areaServed' => 'Worldwide'],
    ['@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://easytechinfo.net/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $service['name'], 'item' => $canonical]
    ]]
]];
eti_csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= eti_h($service['title']) ?></title>
<meta name="description" content="<?= eti_h($service['description']) ?>">
<meta name="robots" content="index,follow,max-image-preview:large">
<link rel="canonical" href="<?= eti_h($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="<?= eti_h($service['title']) ?>">
<meta property="og:description" content="<?= eti_h($service['description']) ?>">
<meta property="og:url" content="<?= eti_h($canonical) ?>">
<meta property="og:site_name" content="EasyTechInfo">
<meta property="og:image" content="https://easytechinfo.net/assets/images/social-preview.png">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= eti_h(eti_path('/favicon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= eti_h(eti_path('/assets/css/style.css')) ?>?v=<?= $cssVersion ?>">
<?php require __DIR__ . '/../includes/analytics-head.php'; ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</head>
<body class="service-page" data-service-name="<?= eti_h($service['name']) ?>">
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header"><div class="container nav-wrap">
<a class="brand header-brand" href="<?= eti_h(eti_path('/')) ?>"><img class="brand-mark" src="<?= eti_h(eti_path('/assets/images/logo-mark.svg')) ?>" alt="" width="42" height="42"><span class="brand-copy"><strong>EasyTechInfo</strong><small>WEB · MOBILE · AI</small></span></a>
<button class="nav-toggle" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation menu"><span></span><span></span><span></span></button>
<nav aria-label="Primary navigation"><ul class="nav-links" id="primary-navigation"><li><a href="<?= eti_h(eti_path('/')) ?>">Home</a></li><li><a href="<?= eti_h(eti_path('/#about')) ?>">About</a></li><li><a href="<?= eti_h(eti_path('/#services')) ?>">Services</a></li><li><a href="<?= eti_h(eti_path('/#portfolio')) ?>">Work</a></li><li><a href="<?= eti_h(eti_path('/#technologies')) ?>">Stack</a></li><li><a href="#enquiry">Contact</a></li><li><a class="button button-small" href="#enquiry" data-analytics-event="quote_click">Request a Quote</a></li></ul></nav>
</div></header>
<main id="main">
<section class="service-hero"><div class="container"><nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= eti_h(eti_path('/')) ?>">Home</a><span aria-hidden="true">/</span><span><?= eti_h($service['name']) ?></span></nav><p class="eyebrow"><?= eti_h($service['name']) ?></p><h1><?= eti_h($service['hero']) ?></h1><p class="lead"><?= eti_h($service['intro']) ?></p><div class="button-row"><a class="button" href="#enquiry" data-analytics-event="quote_click">Discuss your project</a><a class="button button-secondary" href="#capabilities">Explore capabilities</a></div></div></section>
<section class="section service-content" id="capabilities"><div class="container"><div class="section-head"><div><p class="eyebrow">What we can build</p><h2>Capabilities for your project</h2></div></div><div class="service-detail-grid"><?php foreach ($service['capabilities'] as $capability): ?><div class="service-detail-card"><span aria-hidden="true">✓</span><h3><?= eti_h($capability) ?></h3></div><?php endforeach; ?></div></div></section>
<section class="section surface"><div class="container service-two-columns"><div><p class="eyebrow">Business value</p><h2>Designed to make work easier</h2><ul class="service-checklist"><?php foreach ($service['benefits'] as $benefit): ?><li><?= eti_h($benefit) ?></li><?php endforeach; ?></ul></div><div><p class="eyebrow">Relevant tools</p><h2>Technology choices</h2><p>We select tools to fit the product, team and existing systems.</p><ul class="service-tech-list"><?php foreach ($service['technologies'] as $tech): ?><li><?= eti_h($tech) ?></li><?php endforeach; ?></ul></div></div></section>
<section class="section"><div class="container"><p class="eyebrow">How we work</p><h2>A clear path from idea to release</h2><ol class="service-process"><?php foreach ($service['process'] as $step): ?><li><?= eti_h($step) ?></li><?php endforeach; ?></ol></div></section>
<section class="section surface"><div class="container"><p class="eyebrow">Selected experience</p><h2>Related project work</h2><div class="service-projects"><?php foreach ($service['projects'] as $project): ?><p><?= eti_h($project) ?></p><?php endforeach; ?></div><a class="text-link" href="<?= eti_h(eti_path('/#portfolio')) ?>" data-analytics-event="portfolio_click">Browse all selected work →</a></div></section>
<section class="section"><div class="container service-narrow"><p class="eyebrow">Common questions</p><h2>Frequently asked questions</h2><div class="service-faq"><?php foreach ($service['faqs'] as $faq): ?><details><summary><?= eti_h($faq[0]) ?></summary><p><?= eti_h($faq[1]) ?></p></details><?php endforeach; ?></div></div></section>
<section class="section surface"><div class="container"><p class="eyebrow">Explore more</p><h2>Related services</h2><div class="related-services"><?php foreach ($service['related'] as $related): ?><a href="<?= eti_h(eti_path('/services/' . $related . '/')) ?>" data-analytics-event="service_click" data-service-name="<?= eti_h($services[$related]['name']) ?>"><?= eti_h($services[$related]['name']) ?> <span aria-hidden="true">→</span></a><?php endforeach; ?></div></div></section>
<section class="section contact-section" id="enquiry"><div class="container"><div class="contact-heading"><div><p class="eyebrow">Start a conversation</p><h2>Tell us what you need to build.</h2></div><p class="lead">Share the challenge, timeline and any existing systems. We will use these details to respond to your enquiry.</p></div><div class="enquiry-layout"><div><h3>Discuss <?= eti_h($service['name']) ?></h3><p>You can also email <a href="mailto:info@easytechinfo.com">info@easytechinfo.com</a> or message us on <a href="https://wa.me/917814976130">WhatsApp</a>.</p></div><?php eti_render_contact_form($slug); ?></div></div></section>
</main>
<footer class="site-footer"><div class="container"><div class="footer-grid"><div class="footer-brand"><a class="brand" href="<?= eti_h(eti_path('/')) ?>">EasyTechInfo</a><p>Practical web, mobile, SaaS and AI solutions for businesses worldwide.</p></div><nav aria-label="Footer navigation"><h2>Explore</h2><ul class="plain-list"><li><a href="<?= eti_h(eti_path('/#services')) ?>">Services</a></li><li><a href="<?= eti_h(eti_path('/#portfolio')) ?>">Portfolio</a></li><li><a href="<?= eti_h(eti_path('/#contact')) ?>">Contact</a></li></ul></nav><div><h2>Connect</h2><p><a href="mailto:info@easytechinfo.com">info@easytechinfo.com</a><br><a href="tel:+917814976130">+91 78149 76130</a></p></div><div><h2>Location</h2><p>Kangra, Himachal Pradesh<br>India – 176208</p></div></div><div class="footer-bottom"><p>© <?= $currentYear ?> EasyTechInfo.</p><div class="footer-privacy"><a href="<?= eti_h(eti_path('/privacy.php')) ?>">Privacy policy</a><button type="button" data-cookie-settings>Cookie settings</button></div></div></div></footer>
<?php require __DIR__ . '/../includes/consent-ui.php'; ?>
<script src="<?= eti_h(eti_path('/assets/js/main.js')) ?>?v=<?= $jsVersion ?>" defer></script>
</body></html>
