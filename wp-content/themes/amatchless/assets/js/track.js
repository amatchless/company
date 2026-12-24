/* Amatchless theme 4.0.0: lead form sending, GTM dataLayer events, Calendly popup and cookie banner.
   The design's own scripts (site.js, home.js, services.js, blog.js, 3d.js) run the menu, bindings and 3D;
   their form "send" action calls window.amxSend() from here. */
(function() {
  'use strict';

  window.dataLayer = window.dataLayer || [];

  /* ── track(): every event push goes through here ─────────────
     GTM's data layer keeps a key's value until something overwrites it, so a
     parameter from one event (value, currency, cta_text...) was being sent again
     on every later event on the page. track() sets every known parameter to
     undefined in the same push, unless the event sets it, so each GA4 event
     carries only its own parameters. Add any new parameter to DL_KEYS. */
  var DL_KEYS = ['form_name', 'error_type', 'service_interest', 'currency', 'value', 'click_source', 'link_text',
    'link_url', 'phone_number', 'social_platform', 'outbound_url', 'cta_text', 'cta_location', 'cta_href',
    'card_type', 'card_title', 'card_url', 'nav_link_text', 'nav_link_url', 'nav_location', 'faq_question',
    'faq_position', 'lp_service', 'scroll_percentage', 'section_id', 'page_scroll_pct', 'seconds_on_page', 'consent_choice'];
  var dataLayer = {
    push: function(o) {
      var e = {};
      for (var i = 0; i < DL_KEYS.length; i++) e[DL_KEYS[i]] = undefined;
      for (var k in o) if (Object.prototype.hasOwnProperty.call(o, k)) e[k] = o[k];
      return window.dataLayer.push(e);
    }
  };

  /* ── Old one-page service anchors ─────────────────────────────
     Before each service had its own page, services were sections of one page.
     Fragments never reach the server, so links like /services/#seo or /#ads are
     forwarded here to the service page (the server handles /seo/, /services/seo/). */
  (function() {
    var h = (location.hash || '').replace(/^#/, '').toLowerCase();
    if (!h || !/^\/(services\/?)?$/.test(location.pathname)) return;
    var to = {
      'business-discovery-strategy': 'business-discovery-strategy', 'discovery': 'business-discovery-strategy', 'strategy': 'business-discovery-strategy',
      'business-consultancy': 'business-consultancy', 'consultancy': 'business-consultancy', 'consulting': 'business-consultancy',
      'custom-software-web': 'custom-software-web', 'software': 'custom-software-web', 'web': 'custom-software-web', 'web-development': 'custom-software-web', 'custom-software': 'custom-software-web',
      'ai-automation': 'ai-automation', 'automation': 'ai-automation', 'ai': 'ai-automation', 'ai-solutions': 'ai-automation', 'process-automation': 'ai-automation',
      'google-meta-ads': 'google-meta-ads', 'ads': 'google-meta-ads', 'digital-marketing': 'google-meta-ads', 'google-ads': 'google-meta-ads', 'meta-ads': 'google-meta-ads',
      'seo-aeo-geo': 'seo-aeo-geo', 'seo': 'seo-aeo-geo', 'aeo': 'seo-aeo-geo', 'geo': 'seo-aeo-geo',
      'social-media-management': 'social-media-management', 'social': 'social-media-management', 'social-media': 'social-media-management', 'content': 'social-media-management', 'branding': 'social-media-management',
      'influencer-marketing': 'influencer-marketing', 'influencer': 'influencer-marketing'
    }[h];
    if (to) location.replace('/' + to + '/');
  })();

  var clip = function(s) { return (s || '').replace(/\s+/g, ' ').trim().substring(0, 80); };

  /* ── Lead form: sends to amatchless_contact_submit() (functions.php) ──
     Every design page has one form (name, company, email, phone, service, message). The browser
     checks the required fields before "submit" fires. On success the page script shows its thank-you. */
  var forms = document.querySelectorAll('[data-ref="root"] form');
  var field = function(form, name) { var f = form.querySelector('[name="' + name + '"]'); return f ? f.value.trim() : ''; };

  /* Careers "Apply" links: /contact/?role=Video%20Editor#contact picks the Careers option
     and starts the message with the role, so the applicant only adds their details. */
  var role = '';
  try { role = (new URLSearchParams(location.search).get('role') || '').replace(/[\r\n]+/g, ' ').trim().substring(0, 80); } catch (e) {}
  forms.forEach(function(form) {
    var started = false;
    form.addEventListener('focusin', function() {
      if (started) return;
      started = true;
      dataLayer.push({ event: 'form_start', form_name: 'contact_lead_form' });
    });
    if (!role) return;
    var svc = form.querySelector('[name="service"]'), msg = form.querySelector('[name="message"]');
    if (svc) for (var i = 0; i < svc.options.length; i++) if (/^Careers/.test(svc.options[i].text)) { svc.selectedIndex = i; break; }
    if (msg && !msg.value) msg.value = 'I\'d like to apply for the ' + role + ' role.\n\nCV / LinkedIn: \nPortfolio or work samples: \nWhy Amatchless: ';
  });

  window.amxSend = function(form, done) {
    if (typeof amatchlessAjax === 'undefined') return;
    var btn = form.querySelector('[type="submit"]'), label = btn ? btn.textContent : '';
    if (btn) { if (btn.disabled) return; btn.disabled = true; btn.textContent = 'Sending…'; }
    var reset = function() { if (btn) { btn.disabled = false; btn.textContent = label; } };
    var service = field(form, 'service');
    dataLayer.push({ event: 'form_submit_attempt', form_name: 'contact_lead_form' });

    var fd = new FormData();
    fd.append('action', 'amatchless_contact');
    fd.append('nonce', amatchlessAjax.nonce);
    ['name', 'email', 'company', 'phone', 'service', 'message'].forEach(function(n) { fd.append(n, field(form, n)); });

    fetch(amatchlessAjax.url, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (!data.success) {
          reset();
          dataLayer.push({ event: 'form_error', form_name: 'contact_lead_form', error_type: 'server_error' });
          alert(data.data && data.data.message ? data.data.message : 'Something went wrong. Please try again.');
          return;
        }
        done();
        dataLayer.push({ event: 'form_submit_success', form_name: 'contact_lead_form', service_interest: service || 'not_specified' });
        // Job applications are not sales leads: keep them out of generate_lead (it fires the Meta Pixel Lead
        // event) and show an applicant-friendly thank-you.
        if (/^Careers/.test(service)) {
          dataLayer.push({ event: 'careers_application', form_name: 'contact_lead_form' });
          var ok = form.parentNode.querySelector('[role="status"]');
          var p = ok && ok.querySelector('p'), a = ok && ok.querySelector('a');
          if (p) p.textContent = 'Thanks for your interest in joining Amatchless. We read every application and will be in touch if there\'s a fit.';
          if (a) a.style.display = 'none';
        } else {
          dataLayer.push({ event: 'generate_lead', currency: 'INR', value: 1 });
        }
      })
      .catch(function() {
        reset();
        dataLayer.push({ event: 'form_error', form_name: 'contact_lead_form', error_type: 'network_error' });
        alert('Connection error. Please email us directly at ' + (amatchlessAjax.email || ''));
      });
  };

  /* ── Click tracking ───────────────────────────────────────
     One delegated listener, and each click sends exactly one event, picked in
     this order: Calendly, WhatsApp, email, phone, social, other outbound, CTA button
     (.bt), card, navigation, then any other link (link_click) or button (button_click).
     The form's submit button and the cookie buttons send nothing here:
     form_submit_attempt and consent_update cover them. */
  var sections = Array.prototype.slice.call(document.querySelectorAll('[data-ref="root"] section'));
  var where = function(el) {
    if (el.closest('#menu')) return 'mobile_menu';
    if (el.closest('header')) return 'header';
    if (el.closest('footer')) return 'footer';
    if (el.closest('#cookieBanner')) return 'cookie_banner';
    var s = el.closest('section');
    if (!s) return 'unknown';
    if (s.id) return s.id;
    if (s.hasAttribute('data-hero')) return 'hero';
    return 'section_' + (sections.indexOf(s) + 1);
  };
  var cardType = function(el) {
    if (el.tagName !== 'A') return '';
    var href = el.getAttribute('href') || '';
    if (el.closest('#posts') || (el.closest('article') && !el.closest('header, footer'))) return 'blog_post';
    if (el.matches('.sv') && /\/work\/[^\/]+\/?$/.test(href)) return 'case_study';
    if (el.matches('.sv')) return 'service';
    if (/\/work\/[^\/#]+\/?$/.test(href) && el.querySelector('h2, h3, img')) return 'case_study';
    return '';
  };
  var cardTitle = function(el) {
    var t = el.querySelector('h2, h3, h4');
    return clip(t ? t.textContent : (el.getAttribute('aria-label') || el.textContent));
  };
  var navLocation = function(el) {
    if (el.closest('#menu')) return 'mobile_menu';
    if (el.closest('footer')) return 'footer';
    return 'header';
  };

  document.addEventListener('click', function(e) {
    var el = e.target.closest ? e.target.closest('a[href], button') : null;
    if (!el) return;
    var href = el.getAttribute('href') || '';
    var type = cardType(el);
    var text = type ? cardTitle(el) : clip(el.textContent.trim() ? el.textContent : el.getAttribute('aria-label'));
    var source = where(el);
    var isNav = el.matches('header a, #menu nav a, footer nav a, footer a[aria-label]');

    if (el.hasAttribute('data-calendly')) {
      dataLayer.push({ event: 'calendly_click', click_source: source, link_text: text });
    } else if (/^https?:\/\/(wa\.me|api\.whatsapp\.com|chat\.whatsapp\.com)\//i.test(href)) {
      dataLayer.push({ event: 'whatsapp_click', click_source: source, link_text: text });
    } else if (href.indexOf('mailto:') === 0) {
      dataLayer.push({ event: 'email_click', click_source: source, link_text: text });
    } else if (href.indexOf('tel:') === 0) {
      dataLayer.push({ event: 'phone_call_click', click_source: source, phone_number: href.replace('tel:', '') });
    } else if (el.hasAttribute('data-social')) {
      dataLayer.push({ event: 'social_click', social_platform: el.getAttribute('data-social'), click_source: source });
    } else if (/^https?:\/\//i.test(href) && el.hostname && el.hostname.replace(/^www\./, '') !== location.hostname.replace(/^www\./, '')) {
      dataLayer.push({ event: 'outbound_click', outbound_url: href, link_text: text, click_source: source });
    } else if (el.matches('[data-cookie], [type="submit"], [data-cookie-open]')) {
      return;
    } else if (isNav) {
      dataLayer.push({ event: 'nav_click', nav_link_text: el.getAttribute('data-nav') || text, nav_link_url: href, nav_location: navLocation(el) });
    } else if (el.matches('.bt')) {
      dataLayer.push({ event: 'cta_click', cta_text: text, cta_location: source, cta_href: href || 'button' });
    } else if (type) {
      dataLayer.push({ event: 'card_click', card_type: type, card_title: text, card_url: href, click_source: source });
    } else if (el.tagName === 'A') {
      dataLayer.push({ event: 'link_click', link_text: text, link_url: href, click_source: source });
    } else {
      dataLayer.push({ event: 'button_click', link_text: text, click_source: source });
    }
  });

  /* ── Calendly booking popup ───────────────────────────────
     Links with data-calendly point at the Calendly page (new tab without JS).
     With JS, the first click loads Calendly's widget and opens it as a popup
     over the page; if the widget can't load, the Calendly page opens instead.
     Name and email typed into the lead form are passed on as prefill. */
  var CAL_JS = 'https://assets.calendly.com/assets/external/widget.js';
  var CAL_CSS = 'https://assets.calendly.com/assets/external/widget.css';
  var calReady = null;
  function loadCalendly() {
    if (calReady) return calReady;
    calReady = new Promise(function(resolve, reject) {
      if (window.Calendly) return resolve();
      var css = document.createElement('link');
      css.rel = 'stylesheet'; css.href = CAL_CSS;
      document.head.appendChild(css);
      var s = document.createElement('script');
      s.src = CAL_JS; s.async = true;
      s.onload = function() { window.Calendly ? resolve() : reject(); };
      s.onerror = reject;
      document.head.appendChild(s);
      setTimeout(reject, 8000);
    });
    calReady.catch(function() { calReady = null; });
    return calReady;
  }
  function calField(name) {
    var f = document.querySelector('form [name="' + name + '"]');
    return f && f.value ? f.value.trim().substring(0, 200) : '';
  }
  document.querySelectorAll('[data-calendly]').forEach(function(a) {
    // Start loading on hover / focus so the popup opens quickly on click.
    ['mouseenter', 'focus', 'touchstart'].forEach(function(ev) {
      a.addEventListener(ev, function() { loadCalendly().catch(function() {}); }, { once: true, passive: true });
    });
    a.addEventListener('click', function(e) {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button > 0) return; // let "open in new tab" work
      e.preventDefault();
      var url = a.getAttribute('href') + '?hide_gdpr_banner=1&primary_color=000000';
      var fallback = function() { location.href = a.getAttribute('href'); }; // same tab: a late window.open would be blocked
      loadCalendly().then(function() {
        var prefill = {}, n = calField('name'), m = calField('email');
        if (n) prefill.name = n;
        if (m) prefill.email = m;
        try { window.Calendly.initPopupWidget({ url: url, prefill: prefill }); } catch (err) { fallback(); }
      }, fallback);
    });
  });
  window.addEventListener('message', function(e) {
    if (e.origin !== 'https://calendly.com' || !e.data || e.data.event !== 'calendly.event_scheduled') return;
    dataLayer.push({ event: 'calendly_scheduled', click_source: 'popup' });
  });

  /* ── FAQ opens ────────────────────────────────────────────── */
  // 'toggle' doesn't bubble, so listen in the capture phase.
  document.addEventListener('toggle', function(e) {
    var d = e.target;
    if (!d.matches || !d.matches('details') || !d.open) return;
    var q = d.querySelector('summary');
    var all = Array.prototype.slice.call(document.querySelectorAll('details'));
    dataLayer.push({ event: 'faq_open', faq_question: clip(q ? q.textContent : ''), faq_position: all.indexOf(d) + 1 });
  }, true);

  /* ── Scroll depth (25 / 50 / 75 / 90%) ────────────────────── */
  var milestones = [25, 50, 75, 90], fired = {};
  var scrollQueued = false;
  window.addEventListener('scroll', function() {
    if (scrollQueued) return;
    scrollQueued = true;
    requestAnimationFrame(function() {
      scrollQueued = false;
      var max = document.documentElement.scrollHeight - window.innerHeight;
      if (max <= 0) return;
      var pct = Math.round(window.scrollY / max * 100);
      milestones.forEach(function(m) {
        if (!fired[m] && pct >= m) { fired[m] = true; dataLayer.push({ event: 'scroll_depth', scroll_percentage: m }); }
      });
    });
  }, { passive: true });

  /* ── Section views ────────────────────────────────────────── */
  if ('IntersectionObserver' in window) {
    var seen = {};
    var so = new IntersectionObserver(function(entries) {
      entries.forEach(function(en) {
        var id = en.target.id;
        if (en.isIntersecting && id && !seen[id]) { seen[id] = true; dataLayer.push({ event: 'section_view', section_id: id }); }
      });
    }, { threshold: 0.3 });
    document.querySelectorAll('[data-ref="root"] section[id]').forEach(function(el) { so.observe(el); });
  }

  /* ── Exit intent and time on page ─────────────────────────── */
  var exitFired = false;
  document.addEventListener('mouseleave', function(e) {
    if (!exitFired && e.clientY < 5) {
      exitFired = true;
      var max = document.documentElement.scrollHeight - window.innerHeight;
      dataLayer.push({ event: 'exit_intent', page_scroll_pct: max > 0 ? Math.round(window.scrollY / max * 100) : 100 });
    }
  });
  [30, 60, 180].forEach(function(s) {
    setTimeout(function() { dataLayer.push({ event: 'time_on_page', seconds_on_page: s }); }, s * 1000);
  });

  /* ── Cookie consent (consent mode defaults are set in header.php) ── */
  var cookie = document.getElementById('cookieBanner');
  if (cookie) {
    var choice = null;
    try { choice = localStorage.getItem('amx-consent'); } catch (e) {}
    if (!choice) cookie.hidden = false;
    cookie.querySelectorAll('[data-cookie]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var v = btn.getAttribute('data-cookie');
        try { localStorage.setItem('amx-consent', v); } catch (e) {}
        if (typeof window.gtag === 'function') {
          window.gtag('consent', 'update', { analytics_storage: v, ad_storage: v, ad_user_data: v, ad_personalization: v });
        }
        dataLayer.push({ event: 'consent_update', consent_choice: v });
        cookie.hidden = true;
      });
    });
    document.querySelectorAll('[data-cookie-open]').forEach(function(el) {
      el.addEventListener('click', function() {
        cookie.hidden = false;
        var first = cookie.querySelector('[data-cookie]');
        if (first) first.focus();
      });
    });
  }
})();
