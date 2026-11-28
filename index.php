<?php
// Keep every public homepage URL on the canonical host and path.
$requestHost = strtolower($_SERVER['HTTP_HOST'] ?? '');
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($requestHost === 'www.easytechinfo.net' || ($requestHost === 'easytechinfo.net' && $requestPath === '/index.php')) {
    header('Location: https://easytechinfo.net/', true, 301);
    exit;
}
$cssVersion = filemtime(__DIR__ . '/assets/css/style.css');
$jsVersion = filemtime(__DIR__ . '/assets/js/main.js');
$logoVersion = filemtime(__DIR__ . '/assets/images/logo-mark.svg');
$touchIconVersion = filemtime(__DIR__ . '/assets/images/logo-mark.png');
$faviconVersion = filemtime(__DIR__ . '/favicon.svg');
$currentYear = (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<script>document.documentElement.classList.add('js');</script>
<title>Web, Mobile &amp; AI Development | EasyTechInfo</title>
<meta name="description" content="Custom web apps, mobile apps, SaaS platforms and AI automation from EasyTechInfo. Work directly with Sanjay Kumar in India, serving businesses worldwide.">
<meta name="author" content="Sanjay Kumar">
<meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
<link rel="canonical" href="https://easytechinfo.net/">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="Web, Mobile &amp; AI Development | EasyTechInfo">
<meta property="og:description" content="Custom web apps, mobile apps, SaaS platforms and AI automation for businesses worldwide.">
<meta property="og:url" content="https://easytechinfo.net/">
<meta property="og:site_name" content="EasyTechInfo">
<meta property="og:image" content="https://easytechinfo.net/assets/images/social-preview.png">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="EasyTechInfo — Web, Mobile, SaaS and AI development">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Web, Mobile &amp; AI Development | EasyTechInfo">
<meta name="twitter:description" content="Custom web apps, mobile apps, SaaS platforms and AI automation for businesses worldwide.">
<meta name="twitter:image" content="https://easytechinfo.net/assets/images/social-preview.png">
<meta name="twitter:image:alt" content="EasyTechInfo — Web, Mobile, SaaS and AI development">
<meta name="theme-color" content="#06111f">
<link rel="icon" href="favicon.svg?v=<?= $faviconVersion ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="assets/images/logo-mark.png?v=<?= $touchIconVersion ?>">
<link rel="manifest" href="site.webmanifest">
<link rel="stylesheet" href="assets/css/style.css?v=<?= $cssVersion ?>">
<?php require __DIR__ . '/includes/analytics-head.php'; ?>
<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"Organization","@id":"https://easytechinfo.net/#organization","name":"EasyTechInfo","url":"https://easytechinfo.net/","logo":"https://easytechinfo.net/assets/images/logo-mark.png","email":"info@easytechinfo.com","telephone":"+91-78149-76130","founder":{"@id":"https://easytechinfo.net/#sanjay-kumar"},"sameAs":["https://www.linkedin.com/in/sanjay-kumar-058b3b185/","https://github.com/sanjaykumar2338"]},{"@type":"Person","@id":"https://easytechinfo.net/#sanjay-kumar","name":"Sanjay Kumar","jobTitle":"Full Stack Software Developer & IT Consultant","worksFor":{"@id":"https://easytechinfo.net/#organization"},"url":"https://easytechinfo.net/#developer","sameAs":["https://www.linkedin.com/in/sanjay-kumar-058b3b185/","https://github.com/sanjaykumar2338"],"knowsAbout":["Laravel","PHP","React","Mobile application development","SaaS development","AI integration","Business automation","REST APIs"]},{"@type":"ProfessionalService","@id":"https://easytechinfo.net/#service","name":"EasyTechInfo","url":"https://easytechinfo.net/","image":"https://easytechinfo.net/assets/images/logo-mark.svg","telephone":"+91-78149-76130","email":"info@easytechinfo.com","areaServed":"Worldwide","address":{"@type":"PostalAddress","addressLocality":"Kangra","addressRegion":"Himachal Pradesh","postalCode":"176208","addressCountry":"IN"},"provider":{"@id":"https://easytechinfo.net/#organization"}},{"@type":"WebSite","@id":"https://easytechinfo.net/#website","url":"https://easytechinfo.net/","name":"EasyTechInfo","description":"Web, mobile, SaaS and AI development services worldwide.","publisher":{"@id":"https://easytechinfo.net/#organization"},"inLanguage":"en-IN"}]}</script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
<div class="scroll-progress" aria-hidden="true"></div>
<div class="container nav-wrap">
<a class="brand header-brand" href="#home">
<img class="brand-mark" src="assets/images/logo-mark.svg?v=<?= $logoVersion ?>" alt="" width="42" height="42">
<span class="brand-copy"><strong>EasyTechInfo</strong><small>WEB · MOBILE · AI</small></span>
</a>
<button class="nav-toggle" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation menu">
<span>
</span>
<span>
</span>
<span>
</span>
</button>
<nav aria-label="Primary navigation">
<ul class="nav-links" id="primary-navigation">
<li>
<a href="#home">Home</a>
</li>
<li>
<a href="#about">About</a>
</li>
<li>
<a href="#services">Services</a>
</li>
<li>
<a href="#portfolio">Work</a>
</li>
<li>
<a href="#technologies">Stack</a>
</li>
<li>
<a href="#contact">Contact</a>
</li>
<li>
<a class="button button-small" href="#contact" data-analytics-event="quote_click">Request a Quote</a>
</li>
</ul>
</nav>
</div>
</header>
<main id="main">
<section class="hero" id="home">
<div class="container hero-grid">
<div class="hero-copy">
<p class="eyebrow">Full Stack Development · IT Consulting</p>
<h1><span class="hero-line">Your technology</span> <span class="hero-line">partner for <span class="hero-accent">Web,</span></span> <span class="hero-line"><span class="hero-accent">Mobile &amp; AI.</span></span></h1>
<p class="lead">We design and develop scalable websites, mobile applications, SaaS platforms and AI-powered business solutions for startups and businesses worldwide.</p>
<div class="button-row">
<a class="button" href="#contact" data-analytics-event="quote_click">Discuss Your Project</a>
<a class="button button-secondary" href="#services">Explore Our Services</a>
</div>
<ul class="trust-line">
<li>Full Stack Development</li>
<li>AI &amp; Automation</li>
<li>Android &amp; iOS</li>
<li>Custom SaaS</li>
</ul>
</div>
<div class="hero-visual">
<div class="hero-summary">
<p class="eyebrow">What we build</p>
<h2>Full-stack solutions for modern businesses.</h2>
<ul><li><strong>Web &amp; SaaS</strong><span>Scalable applications, portals and dashboards.</span></li><li><strong>Mobile apps</strong><span>Android, iOS and Flutter connected to reliable APIs.</span></li><li><strong>AI &amp; automation</strong><span>Assistants, document workflows and intelligent features.</span></li><li><strong>Integrations</strong><span>Payments, services, data and business systems.</span></li></ul>
<div class="summary-stack"><small>CORE TECHNOLOGIES</small><p>Laravel · React · Flutter · Python · OpenAI · MySQL</p></div>
</div>
</div>
</div>
</section>
<section class="section" id="about">
<div class="container split about-grid">
<div>
<p class="eyebrow">About EasyTechInfo</p>
<h2>Independent software expertise, aligned with your business.</h2>
</div>
<div>
<p class="lead">EasyTechInfo is an independent software development and IT services business based in Himachal Pradesh, India, serving clients worldwide.</p>
<p>We build practical, secure and scalable digital solutions that improve operations, automate processes and enhance customer experiences. Our expertise covers requirements, architecture, databases, full-stack development, testing, deployment and maintenance.</p>
</div>
</div>
</section>
<section class="section surface" id="services">
<div class="container">
<div class="section-head">
<div>
<p class="eyebrow">Services</p>
<h2>End-to-end technology capabilities.</h2>
</div>
</div>
<div class="grid grid-3 service-grid">
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">Web Development</a></h3>
<p>Laravel, PHP, React, JavaScript, business websites, dashboards and optimization.</p>
</article>
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">Mobile Applications</a></h3>
<p>Android, iOS and Flutter apps, Firebase, payments, notifications and deployment.</p>
</article>
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">SaaS Development</a></h3>
<p>Multi-tenant platforms, subscriptions, roles, billing, analytics and scalable backends.</p>
</article>
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">AI &amp; Automation</a></h3>
<p>OpenAI integrations, assistants, chatbots, transcription, document and workflow automation.</p>
</article>
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">Chrome Extensions &amp; Python</a></h3>
<p>Manifest V3 tools, browser automation, Flask, FastAPI, scripts and data processing.</p>
</article>
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">Custom Business Software</a></h3>
<p>CRM, ERP, portals, inventory, booking, reporting and internal tools.</p>
</article>
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">WordPress &amp; Commerce</a></h3>
<p>WordPress, WooCommerce, Shopify integrations, plugins, payments and memberships.</p>
</article>
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">APIs &amp; Integrations</a></h3>
<p>REST APIs, Stripe, Twilio, Google APIs, OAuth, webhooks and gateways.</p>
</article>
<article class="card">
<h3><a href="#contact" data-analytics-event="service_click">Cloud, Data &amp; Support</a></h3>
<p>Linux, Docker, CI/CD, SQL and MongoDB, migrations, consulting and maintenance.</p>
</article>
</div>
</div>
</section>
<section class="section" id="portfolio">
<div class="container">
<div class="section-head">
<div>
<p class="eyebrow">Selected experience</p>
<h2>Platforms built around real workflows.</h2>
</div>
</div>
<div class="portfolio-filters" role="group" aria-label="Filter projects">
<button type="button" data-filter="all" aria-pressed="true">All projects</button>
<button type="button" data-filter="saas" aria-pressed="false">SaaS</button>
<button type="button" data-filter="ai" aria-pressed="false">AI</button>
<button type="button" data-filter="mobile" aria-pressed="false">Mobile</button>
<button type="button" data-filter="integrations" aria-pressed="false">Integrations</button>
</div>
<p class="portfolio-count" role="status" aria-live="polite">Showing all 6 projects</p>
<div class="portfolio-grid">
<article class="portfolio-card featured" data-categories="saas">
<small>Developer Tools &amp; SaaS</small>
<h3>ToolPool.dev</h3>
<p>Productivity, developer, image, SEO, calculator, converter and security utilities.</p>
<b>Laravel · React · Inertia.js · Tailwind · SSR</b>
<br>
<a class="text-link" href="https://toolpool.dev" data-analytics-event="portfolio_click">Visit website ↗</a>
</article>
<article class="portfolio-card" data-categories="ai saas">
<h3>AI Content Platform</h3>
<p>Transcription, AI conversations, structured content and dashboards.</p>
<b>Laravel · React · OpenAI · MySQL</b>
</article>
<article class="portfolio-card" data-categories="mobile">
<h3>Mobile Streaming Platform</h3>
<p>Native streaming, camera, upload and media applications.</p>
<b>Kotlin · SwiftUI · REST APIs</b>
</article>
<article class="portfolio-card" data-categories="saas ai">
<h3>Safety &amp; Incident SaaS</h3>
<p>Role-based reporting, AI risk analysis, analytics and subscriptions.</p>
<b>Laravel · AI · Stripe</b>
</article>
<article class="portfolio-card" data-categories="integrations">
<h3>NFC &amp; QR Platform</h3>
<p>Activation, account management, scan analytics and Shopify integration.</p>
</article>
<article class="portfolio-card" data-categories="integrations">
<h3>Compliance Platform</h3>
<p>Registration, dashboards, WooCommerce, CRM and affiliate workflows.</p>
</article>
<aside class="portfolio-cta">
<p class="eyebrow">Your next project</p>
<h3>Have a workflow worth improving?</h3>
<p>Share what your team needs and we’ll help shape a practical way forward.</p>
<a class="text-link" href="#contact" data-analytics-event="quote_click">Start a conversation <span aria-hidden="true">→</span></a>
</aside>
</div>
</div>
</section>
<section class="section dark" id="technologies">
<div class="container">
<div class="tech-intro">
<p class="eyebrow">Technology stack</p>
<h2>Modern tools. Sensible architecture.</h2>
</div>
<div class="tech-categories">
<article>
<div class="tech-card-heading"><span aria-hidden="true">01</span><h3>Frontend</h3></div>
<ul class="tech-tags"><li data-icon="R">React</li><li data-icon="TS">TypeScript</li><li data-icon="JS">JavaScript</li><li data-icon="H">HTML &amp; CSS</li></ul>
<details class="tech-more"><summary>Other tools</summary><ul class="tech-tags"><li data-icon="T">Tailwind</li><li data-icon="V">Vue</li><li data-icon="A">Angular</li><li data-icon="B">Bootstrap</li><li data-icon="I">Inertia</li></ul></details>
</article>
<article>
<div class="tech-card-heading"><span aria-hidden="true">02</span><h3>Backend</h3></div>
<ul class="tech-tags"><li data-icon="L">Laravel</li><li data-icon="P">PHP</li><li data-icon="N">Node.js</li><li data-icon="Py">Python</li></ul>
<details class="tech-more"><summary>Other tools</summary><ul class="tech-tags"><li data-icon="API">REST APIs</li><li data-icon="CI">CodeIgniter</li><li data-icon="Ex">Express</li><li data-icon="F">Flask</li><li data-icon="FA">FastAPI</li></ul></details>
</article>
<article>
<div class="tech-card-heading"><span aria-hidden="true">03</span><h3>Mobile</h3></div>
<ul class="tech-tags"><li data-icon="F">Flutter</li><li data-icon="K">Kotlin</li><li data-icon="S">SwiftUI</li><li data-icon="Fb">Firebase</li></ul>
<details class="tech-more"><summary>Other tools</summary><ul class="tech-tags"><li data-icon="D">Dart</li><li data-icon="J">Java</li><li data-icon="S">Swift</li><li data-icon="A">Android SDK</li></ul></details>
</article>
<article>
<div class="tech-card-heading"><span aria-hidden="true">04</span><h3>Data &amp; AI</h3></div>
<ul class="tech-tags"><li data-icon="My">MySQL</li><li data-icon="Pg">PostgreSQL</li><li data-icon="M">MongoDB</li><li data-icon="AI">OpenAI</li></ul>
<details class="tech-more"><summary>Other tools</summary><ul class="tech-tags"><li data-icon="Ma">MariaDB</li><li data-icon="Su">Supabase</li><li data-icon="G">Gemini</li><li data-icon="Au">Automation</li></ul></details>
</article>
<article>
<div class="tech-card-heading"><span aria-hidden="true">05</span><h3>Cloud &amp; Commerce</h3></div>
<ul class="tech-tags"><li data-icon="A">AWS</li><li data-icon="D">Docker</li><li data-icon="W">WordPress</li><li data-icon="S">Shopify</li></ul>
<details class="tech-more"><summary>Other tools</summary><ul class="tech-tags"><li data-icon="S">Stripe</li><li data-icon="L">Linux</li><li data-icon="A">Apache</li><li data-icon="N">Nginx</li><li data-icon="GH">GitHub Actions</li><li data-icon="W">WooCommerce</li></ul></details>
</article>
<article>
<div class="tech-card-heading"><span aria-hidden="true">06</span><h3>APIs &amp; Integrations</h3></div>
<ul class="tech-tags"><li data-icon="API">REST APIs</li><li data-icon="O">OAuth</li><li data-icon="W">Webhooks</li><li data-icon="T">Twilio</li></ul>
<details class="tech-more"><summary>Other tools</summary><ul class="tech-tags"><li data-icon="G">Google APIs</li><li data-icon="S">Stripe</li><li data-icon="P">Payment gateways</li></ul></details>
</article>
</div>
</div>
</section>
<section class="section founder-section" id="developer">
<div class="container">
<div class="founder-panel">
<div class="founder-heading">
<p class="eyebrow">Meet the developer behind EasyTechInfo</p>
<span class="profile-label">Independent developer &amp; IT consultant</span>
<h2>Sanjay Kumar</h2>
<p class="profile-role">Full Stack Developer · SaaS Specialist · AI Integration &amp; Automation</p>
</div>
<div class="founder-story">
<p class="lead">Helping startups, small businesses and international clients turn complex ideas into reliable, scalable digital products.</p>
<p>From initial requirements and system architecture to production deployment, Sanjay provides direct technical ownership across databases, frontend and backend engineering, API integrations, testing and long-term maintenance.</p>
<div class="button-row"><a class="button" href="https://www.linkedin.com/in/sanjay-kumar-058b3b185/" target="_blank" rel="noopener">Connect on LinkedIn ↗</a><a class="button button-secondary" href="https://github.com/sanjaykumar2338" target="_blank" rel="noopener">View GitHub ↗</a></div>
</div>
<div class="expertise-strip">
<div><span>01</span><strong>Product thinking</strong><small>Requirements, planning and practical technical direction</small></div>
<div><span>02</span><strong>Full-stack engineering</strong><small>Web, mobile, SaaS, APIs and business automation</small></div>
<div><span>03</span><strong>Production delivery</strong><small>Testing, deployment, performance and security</small></div>
<div><span>04</span><strong>Long-term support</strong><small>Maintenance, improvements and reliable communication</small></div>
</div>
</div>
</div>
</section>
<section class="section surface">
<div class="container">
<p class="eyebrow">Why EasyTechInfo</p>
<h2>Direct expertise. Flexible collaboration.</h2>
<div class="benefit-grid">
<span>Direct communication</span>
<span>Tailored solutions</span>
<span>Full-stack expertise</span>
<span>Maintainable code</span>
<span>Scalable architecture</span>
<span>Mobile-first delivery</span>
<span>Security-conscious work</span>
<span>Transparent updates</span>
<span>Deployment &amp; support</span>
</div>
<div class="industries">
<h3>Industries our services can support</h3>
<p>IT · Education · E-commerce · Healthcare technology · Media · Business management · Professional services · Real estate · Startups · SaaS · Gaming · Retail</p>
</div>
</div>
</section>
<section class="section contact-section" id="contact">
<div class="container">
<div class="contact-heading">
<div>
<p class="eyebrow">Start a conversation</p>
<h2>Let’s build the right solution.</h2>
</div>
<p class="lead">Speak directly with Sanjay Kumar about your web, mobile, SaaS or AI project.</p>
</div>
<div class="contact-layout">
<div class="contact-methods">
<a class="contact-method" href="mailto:sk963070@gmail.com?subject=Project%20enquiry%20for%20EasyTechInfo&amp;body=Hi%20Sanjay%2C%0A%0AI%20would%20like%20to%20discuss%20a%20project.%0A%0AMy%20name%3A%20%0AProject%20details%3A%20%0APreferred%20timeline%3A%20%0A%0AThanks%2C">
<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
<span class="contact-details">Email<strong>info@easytechinfo.com</strong>
</span>
</a>
<a class="contact-method" href="tel:+917814976130">
<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3H4.5A1.5 1.5 0 0 0 3 4.5C3 13.6 10.4 21 19.5 21a1.5 1.5 0 0 0 1.5-1.5V17l-4.8-2.1-2.2 2.2a15 15 0 0 1-7.1-7.1l2.2-2.2L7 3Z"/></svg></span>
<span class="contact-details">Phone<strong>+91 78149 76130</strong>
</span>
</a>
<a class="contact-method" href="https://wa.me/917814976130?text=Hi%20EasyTechInfo%2C%20I%20would%20like%20to%20discuss%20a%20project.%0A%0AMy%20name%3A%20%0AProject%20details%3A%20%0APreferred%20timeline%3A%20%0A%0APlease%20let%20me%20know%20how%20we%20can%20get%20started.">
<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.4 7.6L3 21l1.9-5.1a8.5 8.5 0 1 1 15.6-4.4Z"/><path d="M8.5 9.5c.8 2.5 2.5 4.2 5 5l1.6-1.4 2 1"/></svg></span>
<span class="contact-details">WhatsApp<strong>Message directly</strong>
</span>
</a>
<div class="contact-method">
<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
<span class="contact-details">Location<strong>Kangra, Himachal Pradesh, India – 176208</strong>
</span>
</div>
</div>
<aside class="card engagement-card">
<p class="eyebrow">Flexible collaboration</p>
<h3>Engagement models</h3>
<p>Fixed-price projects, hourly development, dedicated support, maintenance, application improvements and technical consulting.</p>
<a class="button" href="mailto:sk963070@gmail.com?subject=Project%20enquiry%20for%20EasyTechInfo&amp;body=Hi%20Sanjay%2C%0A%0AI%20would%20like%20to%20discuss%20a%20project.%0A%0AMy%20name%3A%20%0AProject%20details%3A%20%0APreferred%20timeline%3A%20%0A%0AThanks%2C" data-analytics-event="quote_click">Email Your Project <span aria-hidden="true">→</span></a>
</aside>
</div>
</div>
</section>
</main>
<footer class="site-footer">
<div class="container">
<div class="footer-grid">
<div class="footer-brand">
<a class="brand" href="#home">
<img class="brand-mark" src="assets/images/logo-mark.svg?v=<?= $logoVersion ?>" alt="" width="34" height="34">EasyTechInfo</a>
<p>Practical web, mobile, SaaS and AI solutions for businesses worldwide.</p>
<div class="footer-social"><a href="https://www.linkedin.com/in/sanjay-kumar-058b3b185/" target="_blank" rel="noopener">LinkedIn ↗</a><a href="https://github.com/sanjaykumar2338" target="_blank" rel="noopener">GitHub ↗</a></div>
</div>
<nav aria-label="Footer navigation">
<h2>Explore</h2>
<ul class="plain-list">
<li>
<a href="#services">Services</a>
</li>
<li>
<a href="#portfolio">Portfolio</a>
</li>
<li>
<a href="#developer">Developer</a>
</li>
</ul>
</nav>
<div>
<h2>Connect</h2>
<p>
<a href="mailto:sk963070@gmail.com?subject=Project%20enquiry%20for%20EasyTechInfo&amp;body=Hi%20Sanjay%2C%0A%0AI%20would%20like%20to%20discuss%20a%20project.%0A%0AMy%20name%3A%20%0AProject%20details%3A%20%0APreferred%20timeline%3A%20%0A%0AThanks%2C">info@easytechinfo.com</a>
<br><a href="tel:+917814976130">+91 78149 76130</a></p>
</div>
<div>
<h2>Location</h2>
<p>Kangra, Himachal Pradesh<br>India – 176208</p>
</div>
</div>
<div class="footer-bottom">
<p>© <?= $currentYear ?> EasyTechInfo.</p>
<div class="footer-privacy"><a href="privacy.php">Privacy policy</a><button type="button" data-cookie-settings>Cookie settings</button></div>
</div>
</div>
</footer>
<a class="whatsapp" href="https://wa.me/917814976130?text=Hi%20EasyTechInfo%2C%20I%20would%20like%20to%20discuss%20a%20project.%0A%0AMy%20name%3A%20%0AProject%20details%3A%20%0APreferred%20timeline%3A%20%0A%0APlease%20let%20me%20know%20how%20we%20can%20get%20started." aria-label="WhatsApp" title="Message on WhatsApp"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.4 7.6L3 21l1.9-5.1a8.5 8.5 0 1 1 15.6-4.4Z"/><path d="M8.5 9.5c.8 2.5 2.5 4.2 5 5l1.6-1.4 2 1"/></svg></a>
<a class="back-to-top" href="#home" aria-label="Back to top" title="Back to top" hidden>
<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7M12 5v14"/></svg>
</a>
<?php require __DIR__ . '/includes/consent-ui.php'; ?>
<script src="assets/js/main.js?v=<?= $jsVersion ?>" defer></script>
</body>
</html>
