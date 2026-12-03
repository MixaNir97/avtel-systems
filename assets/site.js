(() => {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.getElementById('primary-navigation');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(isOpen));
    });
    nav.addEventListener('click', event => {
      if (event.target.closest('a')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  document.querySelectorAll('[data-conversion]').forEach(element => {
    element.addEventListener('click', () => {
      document.dispatchEvent(new CustomEvent('avtel:conversion', {
        detail: { action: element.dataset.conversion }
      }));
    });
  });

  const serviceSelect = document.getElementById('contact-service');
  if (serviceSelect) {
    const requestedService = new URLSearchParams(location.search).get('service');
    if (requestedService && Array.from(serviceSelect.options).some(option => option.value === requestedService)) {
      serviceSelect.value = requestedService;
    }
  }

  const form = document.getElementById('contact-form');
  if (form) {
    const status = document.getElementById('form-status');
    form.addEventListener('submit', async event => {
      event.preventDefault();
      const submit = form.querySelector('[type="submit"]');
      submit.disabled = true;
      status.textContent = 'Anfrage wird gesendet …';
      try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
        const body = await response.text();
        const finalLine = body.trim().split(/\r?\n/).filter(Boolean).pop();
        if (!response.ok || finalLine !== 'E-Mail gesendet!') {
          throw new Error(`HTTP ${response.status}: ${body}`);
        }
        status.classList.remove('form-error');
        status.textContent = 'Vielen Dank. Ihre Anfrage wurde gesendet.';
        form.reset();
        document.dispatchEvent(new CustomEvent('avtel:conversion', { detail: { action: 'form-submit-success' } }));
      } catch (error) {
        console.error('Contact form submission failed:', error);
        status.classList.add('form-error');
        status.textContent = 'Die Anfrage konnte nicht gesendet werden. Bitte versuchen Sie es erneut oder schreiben Sie an aleksei.shcherbakov@avtel-systems.de.';
      } finally {
        submit.disabled = false;
      }
    });
  }
})();
