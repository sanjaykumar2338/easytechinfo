(() => {
  document.documentElement.classList.add('js');
  const navToggle = document.querySelector('.nav-toggle');
  const navLinks = document.querySelector('.nav-links');

  if (navToggle && navLinks) {
    const closeMenu = () => {
      navToggle.setAttribute('aria-expanded', 'false');
      navToggle.setAttribute('aria-label', 'Open navigation menu');
      navLinks.classList.remove('open');
    };

    navToggle.addEventListener('click', () => {
      const expanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!expanded));
      navToggle.setAttribute('aria-label', expanded ? 'Open navigation menu' : 'Close navigation menu');
      navLinks.classList.toggle('open', !expanded);
    });

    navLinks.addEventListener('click', (event) => {
      if (event.target.closest('a')) closeMenu();
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeMenu();
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 1100) closeMenu();
    });
  }

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const heroHeading = document.querySelector('.hero h1');
  if (heroHeading && !reducedMotion) {
    const startHeroAnimation = () => {
      window.setTimeout(() => heroHeading.classList.add('hero-loaded'), 350);
    };
    if (document.readyState === 'complete') startHeroAnimation();
    else window.addEventListener('load', startHeroAnimation, { once: true });
  }
  document.querySelectorAll('.service-grid .card, .portfolio-card, .tech-categories article, .expertise-strip > div, .benefit-grid span').forEach((item) => {
    item.dataset.reveal = '';
  });
  const revealItems = document.querySelectorAll('[data-reveal]');
  if (reducedMotion || !('IntersectionObserver' in window)) {
    revealItems.forEach((item) => item.classList.add('revealed'));
  } else {
    const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          currentObserver.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revealItems.forEach((item) => observer.observe(item));
  }

  const filterButtons = [...document.querySelectorAll('.portfolio-filters [data-filter]')];
  const portfolioCards = [...document.querySelectorAll('.portfolio-card[data-categories]')];
  const portfolioCount = document.querySelector('.portfolio-count');
  const portfolioGrid = document.querySelector('.portfolio-grid');
  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const filter = button.dataset.filter;
      window.easytechAnalytics?.track('portfolio_filter', { category: filter });
      let visibleCount = 0;
      portfolioGrid?.classList.toggle('is-filtered', filter !== 'all');
      filterButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
      portfolioCards.forEach((card) => {
        const visible = filter === 'all' || card.dataset.categories.split(' ').includes(filter);
        card.hidden = !visible;
        if (visible) visibleCount += 1;
      });
      if (portfolioCount) {
        portfolioCount.textContent = filter === 'all'
          ? `Showing all ${visibleCount} projects`
          : `Showing ${visibleCount} ${button.textContent.trim()} ${visibleCount === 1 ? 'project' : 'projects'}`;
      }
    });
  });

  document.querySelectorAll('[data-contact-form]').forEach((form) => {
    const status = form.querySelector('.form-status');
    const fields = [...form.querySelectorAll('input:not([type="hidden"]):not([name="website"]), select, textarea')];
    let started = false;
    form.noValidate = true;
    const showError = (field, message) => {
      field.setAttribute('aria-invalid', message ? 'true' : 'false');
      const error = document.getElementById(`${field.id}-error`);
      if (error) error.textContent = message;
    };
    const validateField = (field) => {
      const value = field.value.trim();
      let message = '';
      if (field.required && !value) message = 'This field is required.';
      else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) message = 'Enter a valid email address.';
      else if (field.type === 'tel' && value && !/^[+()\d\s-]{7,30}$/.test(value)) message = 'Enter a valid phone number.';
      else if (field.name === 'project_description' && value.length < 20) message = 'Please describe your project in at least 20 characters.';
      else if (field.maxLength > 0 && value.length > field.maxLength) message = `Use ${field.maxLength} characters or fewer.`;
      showError(field, message);
      return !message;
    };
    form.addEventListener('focusin', (event) => {
      if (started || !fields.includes(event.target)) return;
      started = true;
      window.easytechAnalytics?.track('form_start', { service_name: form.querySelector('[name="service"]')?.selectedOptions[0]?.textContent || 'Not selected' });
    });
    fields.forEach((field) => {
      field.addEventListener('blur', () => validateField(field));
      field.addEventListener('input', () => { if (field.getAttribute('aria-invalid') === 'true') validateField(field); });
    });
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      status.textContent = '';
      const valid = fields.map(validateField).every(Boolean);
      if (!valid) {
        status.textContent = 'Please correct the highlighted fields before sending your enquiry.';
        form.querySelector('[aria-invalid="true"]')?.focus();
        return;
      }
      const submitButton = form.querySelector('[type="submit"]');
      const serviceName = form.querySelector('[name="service"]')?.selectedOptions[0]?.textContent || 'Not selected';
      submitButton.disabled = true;
      submitButton.textContent = 'Sending…';
      try {
        const response = await fetch(form.action, { method: 'POST', headers: { Accept: 'application/json' }, body: new FormData(form), credentials: 'same-origin' });
        const result = await response.json();
        if (!response.ok || !result.ok) {
          Object.entries(result.errors || {}).forEach(([name, message]) => {
            const field = form.elements.namedItem(name);
            if (field instanceof HTMLElement) showError(field, message);
          });
          throw new Error(result.message || 'We could not send your enquiry.');
        }
        status.classList.add('is-success');
        status.textContent = result.message;
        form.reset();
        started = false;
        window.easytechAnalytics?.track('generate_lead', { service_name: serviceName });
      } catch (error) {
        status.classList.remove('is-success');
        status.textContent = error.message || 'We could not send your enquiry. Please try again or contact us by email or WhatsApp.';
        form.querySelector('[aria-invalid="true"]')?.focus();
      } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Send project enquiry';
        status.focus();
      }
    });
  });

  const backToTop = document.querySelector('.back-to-top');
  const siteHeader = document.querySelector('.site-header');
  document.querySelectorAll('main > section[id]').forEach((section) => {
    const content = section.querySelector('.container');
    if (!content) return;

    document.querySelectorAll(`a[href="#${section.id}"]`).forEach((link) => {
      link.addEventListener('click', (event) => {
        const bounds = section.getBoundingClientRect();
        const visibleTop = (siteHeader?.offsetHeight || 0) + 80;
        if (bounds.top > visibleTop || bounds.bottom <= visibleTop) return;

        event.preventDefault();
        if (reducedMotion) return;
        content.classList.remove('section-shake');
        void content.offsetWidth;
        content.classList.add('section-shake');
      });
    });
    content.addEventListener('animationend', (event) => {
      if (event.target === content && event.animationName === 'section-shake') {
        content.classList.remove('section-shake');
      }
    });
  });
  const progress = document.querySelector('.scroll-progress');
  const sectionLinks = [...document.querySelectorAll('.nav-links a[href^="#"]')]
    .filter((link) => link.getAttribute('href') !== '#contact' || !link.classList.contains('button'));
  const sections = sectionLinks.map((link) => document.querySelector(link.getAttribute('href')));
  let scrollFrame = 0;
  const updateScrollUI = () => {
    scrollFrame = 0;
    siteHeader?.classList.toggle('is-scrolled', window.scrollY > 24);
    if (backToTop) backToTop.hidden = window.scrollY < 400;
    if (progress) {
      const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
      progress.style.transform = `scaleX(${maxScroll > 0 ? Math.min(1, window.scrollY / maxScroll) : 0})`;
    }
    const currentOffset = window.scrollY + (siteHeader?.offsetHeight || 0) + 80;
    let activeSection = -1;
    sections.forEach((section, index) => {
      if (section && section.offsetTop <= currentOffset) activeSection = index;
    });
    sectionLinks.forEach((link, index) => {
      if (index === activeSection) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
  };
  const scheduleScrollUI = () => {
    if (!scrollFrame) scrollFrame = window.requestAnimationFrame(updateScrollUI);
  };
  updateScrollUI();
  window.addEventListener('scroll', scheduleScrollUI, { passive: true });
  window.addEventListener('resize', scheduleScrollUI);
})();
