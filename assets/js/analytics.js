(() => {
  'use strict';

  const measurementId = 'G-SEPYR5QG6X';
  const preferenceKey = 'easytechinfo_analytics_consent';
  const production = ['easytechinfo.net', 'www.easytechinfo.net'].includes(window.location.hostname.toLowerCase());
  const allowedEvents = new Set([
    'whatsapp_click', 'phone_click', 'email_click', 'quote_click', 'generate_lead',
    'service_click', 'service_page_view', 'form_start', 'portfolio_click',
    'portfolio_filter', 'github_click', 'linkedin_click'
  ]);
  let preference = null;
  let tagConfigured = false;

  try {
    const saved = window.localStorage.getItem(preferenceKey);
    if (saved === 'accepted' || saved === 'rejected') preference = saved;
  } catch (_) {
    // Private browsing may block storage; the choice still works for this visit.
  }

  const banner = document.querySelector('[data-consent-banner]');
  const acceptButton = banner?.querySelector('[data-consent-accept]');
  const rejectButton = banner?.querySelector('[data-consent-reject]');
  const analyticsAllowed = () => production && preference === 'accepted';

  const updateConsent = () => {
    const granted = analyticsAllowed();
    window[`ga-disable-${measurementId}`] = !granted;
    window.gtag('consent', 'update', {
      analytics_storage: granted ? 'granted' : 'denied',
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied'
    });

    if (!granted || tagConfigured) return;
    tagConfigured = true;
    window.gtag('js', new Date());
    window.gtag('config', measurementId, {
      send_page_view: true,
      page_location: `${window.location.origin}${window.location.pathname}`,
      page_referrer: '',
      allow_google_signals: false,
      allow_ad_personalization_signals: false
    });
    const currentService = document.body?.dataset.serviceName;
    if (currentService) window.gtag('event', 'service_page_view', { send_to: measurementId, service_name: currentService });

    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${measurementId}`;
    document.head.appendChild(script);
  };

  const choose = (choice) => {
    preference = choice;
    try { window.localStorage.setItem(preferenceKey, choice); } catch (_) {}
    updateConsent();
    if (banner) banner.hidden = true;
  };

  acceptButton?.addEventListener('click', () => choose('accepted'));
  rejectButton?.addEventListener('click', () => choose('rejected'));
  document.querySelectorAll('[data-cookie-settings]').forEach((button) => {
    button.addEventListener('click', () => {
      if (banner) {
        banner.hidden = false;
        acceptButton?.focus();
      }
    });
  });

  updateConsent();
  if (banner && !preference) banner.hidden = false;

  const track = (name, details = {}) => {
    if (!analyticsAllowed() || !allowedEvents.has(name)) return;
    const params = { send_to: measurementId };
    if (typeof details.service_name === 'string') params.service_name = details.service_name.slice(0, 80);
    if (typeof details.project_name === 'string') params.project_name = details.project_name.slice(0, 80);
    if (typeof details.category === 'string') params.category = details.category.slice(0, 40);
    window.gtag('event', name, params);
  };
  window.easytechAnalytics = { track };

  // Keep outbound URLs out of GA4's automatic click measurement. The normal
  // link action still runs; only click propagation is stopped.
  window.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    const href = link.getAttribute('href') || '';
    const outbound = ['mailto:', 'tel:'].includes(link.protocol) ||
      (['http:', 'https:'].includes(link.protocol) && link.origin !== window.location.origin);
    if (!outbound) return;
    let name = link.dataset.analyticsEvent;
    if (!name) {
      if (href.startsWith('mailto:')) name = 'email_click';
      else if (href.startsWith('tel:')) name = 'phone_click';
      else if (/^https:\/\/wa\.me\//i.test(href)) name = 'whatsapp_click';
      else if (/^https:\/\/github\.com\//i.test(href)) name = 'github_click';
      else if (/^https:\/\/www\.linkedin\.com\//i.test(href)) name = 'linkedin_click';
    }
    if (name) track(name, { service_name: link.dataset.serviceName, project_name: link.dataset.projectName });
    event.stopImmediatePropagation();
  }, true);

  document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link) return;

    let name = link.dataset.analyticsEvent;
    if (!name) {
      const href = link.getAttribute('href') || '';
      if (href.startsWith('tel:')) name = 'phone_click';
      else if (href.startsWith('mailto:')) name = 'email_click';
      else if (/^https:\/\/wa\.me\//i.test(href)) name = 'whatsapp_click';
      else if (/^https:\/\/github\.com\//i.test(href)) name = 'github_click';
      else if (/^https:\/\/www\.linkedin\.com\//i.test(href)) name = 'linkedin_click';
    }
    if (name) track(name, { service_name: link.dataset.serviceName, project_name: link.dataset.projectName });
  });
})();
