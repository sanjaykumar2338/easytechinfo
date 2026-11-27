(() => {
  const projectEmailHref = 'mailto:sk963070@gmail.com?subject=Project%20enquiry%20for%20EasyTechInfo&amp;body=Hi%20Sanjay%2C%0A%0AI%20would%20like%20to%20discuss%20a%20project.%0A%0AMy%20name%3A%20%0AProject%20details%3A%20%0APreferred%20timeline%3A%20%0A%0AThanks%2C';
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
  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const filter = button.dataset.filter;
      let visibleCount = 0;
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
    const endpoint = form.dataset.endpoint || '';
    const fields = [...form.querySelectorAll('input, select, textarea')];

    const showError = (field, message) => {
      field.setAttribute('aria-invalid', message ? 'true' : 'false');
      const error = form.querySelector(`#${field.id}-error`);
      if (error) error.textContent = message;
    };

    const validateField = (field) => {
      let message = '';
      const value = field.value.trim();
      if (field.required && !value) message = 'This field is required.';
      if (!message && field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) message = 'Enter a valid email address.';
      if (!message && field.type === 'tel' && value && !/^[+()\d\s-]{7,20}$/.test(value)) message = 'Enter a valid phone number.';
      showError(field, message);
      return !message;
    };

    fields.forEach((field) => field.addEventListener('blur', () => validateField(field)));

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      status.textContent = '';
      const valid = fields.filter((field) => !['submit', 'hidden'].includes(field.type)).every(validateField);
      if (!valid) {
        status.textContent = 'Please correct the highlighted fields before sending your enquiry.';
        form.querySelector('[aria-invalid="true"]')?.focus();
        return;
      }

      if (!endpoint) {
        status.innerHTML = `Online form delivery is not configured yet. Please email <a href="${projectEmailHref}">info@easytechinfo.com</a> or contact us on WhatsApp.`;
        status.focus();
        return;
      }

      const submitButton = form.querySelector('[type="submit"]');
      submitButton.disabled = true;
      submitButton.textContent = 'Sending…';
      try {
        const response = await fetch(endpoint, {
          method: 'POST',
          headers: { Accept: 'application/json' },
          body: new FormData(form)
        });
        if (!response.ok) throw new Error('Submission was not accepted.');
        status.style.color = '#065f46';
        status.style.background = '#ecfdf5';
        status.style.borderColor = '#10b981';
        status.textContent = 'Thank you. Your project enquiry was received successfully.';
        form.reset();
        window.dataLayer?.push({ event: 'contact_form_submit' });
      } catch (error) {
        status.innerHTML = `We could not send your enquiry. Please email <a href="${projectEmailHref}">info@easytechinfo.com</a> or try WhatsApp.`;
      } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Send project enquiry';
        status.focus();
      }
    });
  });

  document.querySelectorAll('[data-track]').forEach((link) => {
    link.addEventListener('click', () => {
      window.dataLayer?.push({ event: link.dataset.track, link_url: link.href });
    });
  });

  const year = document.querySelector('[data-year]');
  if (year) year.textContent = String(new Date().getFullYear());

  const backToTop = document.querySelector('.back-to-top');
  const siteHeader = document.querySelector('.site-header');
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
