<?php
require_once __DIR__ . '/contact-form.php';
$analyticsVersion = filemtime(__DIR__ . '/../assets/js/analytics.js');
?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){window.dataLayer.push(arguments);}
gtag('consent', 'default', {
  analytics_storage: 'denied',
  ad_storage: 'denied',
  ad_user_data: 'denied',
  ad_personalization: 'denied',
  wait_for_update: 500
});
</script>
<script src="<?= eti_h(eti_path('/assets/js/analytics.js')) ?>?v=<?= $analyticsVersion ?>" defer></script>
