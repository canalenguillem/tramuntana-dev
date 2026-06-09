<section class="contacto" id="contacto">
  <div class="container">
    <div class="contacto-inner">

      <div class="contacto-info reveal">
        <span class="section-label">Contacto</span>
        <h2>Cuéntanos<br>tu problema</h2>
        <p>
          Sin compromiso. Analizamos tu caso y te decimos qué se puede automatizar,
          qué tiene sentido construir y cuánto costaría.
          Primera conversación gratuita.
        </p>

        <ul class="contacto-links">
          <!-- <li>
            <a href="mailto:hola@tramuntana.dev" class="contacto-link">
              <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
              hola@tramuntana.dev
            </a>
          </li> -->
          <!-- <li>
            <a href="https://wa.me/34600000000" class="contacto-link" target="_blank" rel="noopener">
              <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
              </svg>
              WhatsApp directo
            </a>
          </li> -->
        </ul>
      </div>

      <div class="reveal reveal-delay-2">
        <form class="contact-form" id="contact-form" novalidate>

          <div class="form-group">
            <label for="contact-name">Nombre</label>
            <input
              type="text"
              id="contact-name"
              name="name"
              placeholder="Tu nombre o empresa"
              required
              autocomplete="name"
            >
          </div>

          <div class="form-group">
            <label for="contact-email">Email</label>
            <input
              type="email"
              id="contact-email"
              name="email"
              placeholder="tu@email.com"
              required
              autocomplete="email"
            >
          </div>

          <div class="form-group">
            <label for="contact-message">¿Cuál es tu problema o proyecto?</label>
            <textarea
              id="contact-message"
              name="message"
              placeholder="Descríbenos brevemente qué quieres automatizar o construir…"
              required
            ></textarea>
          </div>

          <div id="form-feedback" role="alert" aria-live="polite" style="display:none; padding: 0.75rem 1rem; border-radius: var(--radius-sm); font-size: 0.9rem;"></div>

          <button type="submit" class="btn btn-primary" id="form-submit">
            Enviar mensaje
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>

        </form>
      </div>

    </div>
  </div>
</section>
