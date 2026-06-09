/* ============================================================
   Tramuntana — main.js
   Vanilla JS, sin dependencias
   ============================================================ */

(function () {
  'use strict';

  /* ----------------------------------------------------------
     1. HEADER — añade clase .scrolled al hacer scroll
     ---------------------------------------------------------- */
  const header = document.getElementById('site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('scrolled', window.scrollY > 40);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // estado inicial
  }

  /* ----------------------------------------------------------
     2. NAV MOBILE — toggle menú hamburguesa
     ---------------------------------------------------------- */
  const toggle  = document.getElementById('nav-toggle');
  const navList = document.getElementById('nav-links');

  if (toggle && navList) {
    toggle.addEventListener('click', () => {
      const open = navList.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
    });

    // Cierra el menú al hacer clic en un enlace
    navList.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navList.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ----------------------------------------------------------
     3. SCROLL REVEAL — IntersectionObserver
     ---------------------------------------------------------- */
  const reveals = document.querySelectorAll('.reveal');
  if (reveals.length) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    reveals.forEach(el => observer.observe(el));
  }

  /* ----------------------------------------------------------
     4. FORMULARIO DE CONTACTO — AJAX
     ---------------------------------------------------------- */
  const form     = document.getElementById('contact-form');
  const feedback = document.getElementById('form-feedback');
  const submitBtn = document.getElementById('form-submit');

  if (form && typeof TramuntanaData !== 'undefined') {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const name    = form.querySelector('[name="name"]').value.trim();
      const email   = form.querySelector('[name="email"]').value.trim();
      const message = form.querySelector('[name="message"]').value.trim();

      if (!name || !email || !message) {
        showFeedback('Por favor, rellena todos los campos.', 'error');
        return;
      }

      submitBtn.disabled = true;
      submitBtn.textContent = 'Enviando…';

      try {
        const body = new URLSearchParams({
          action:  'tramuntana_contact',
          nonce:   TramuntanaData.nonce,
          name, email, message
        });

        const res  = await fetch(TramuntanaData.ajaxurl, { method: 'POST', body });
        const data = await res.json();

        if (data.success) {
          showFeedback(data.data.message, 'success');
          form.reset();
        } else {
          showFeedback(data.data.message || 'Error al enviar.', 'error');
        }
      } catch {
        showFeedback('Error de conexión. Inténtalo de nuevo.', 'error');
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Enviar mensaje <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
      }
    });
  }

  function showFeedback(msg, type) {
    if (!feedback) return;
    feedback.textContent = msg;
    feedback.style.display = 'block';
    feedback.style.background = type === 'success'
      ? 'rgba(34, 197, 94, 0.12)'
      : 'rgba(239, 68, 68, 0.12)';
    feedback.style.color = type === 'success' ? '#4ade80' : '#f87171';
    feedback.style.border = `1px solid ${type === 'success' ? 'rgba(34,197,94,0.25)' : 'rgba(239,68,68,0.25)'}`;
  }

})();
