/* Amatchless theme JS — header, mobile menu, lead form and GTM dataLayer tracking */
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

  /* ── Header border on scroll ──────────────────────────────── */
  var nav = document.getElementById('nav');
  if (nav) {
    var onScroll = function() { nav.classList.toggle('scrolled', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ── Mobile menu ──────────────────────────────────────────── */
  var mb = document.getElementById('menuBtn');
  var mm = document.getElementById('mobileMenu');
  if (mb && mm) {
    var open = false;
    var setMenu = function(v) {
      open = v;
      mm.style.display = v ? 'block' : 'none';
      mb.setAttribute('aria-expanded', v ? 'true' : 'false');
      mb.setAttribute('aria-label', v ? 'Close menu' : 'Open menu');
    };
    mb.addEventListener('click', function() { setMenu(!open); });
    mm.addEventListener('click', function(e) { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', function(e) { if (open && e.key === 'Escape') { setMenu(false); mb.focus(); } });
    window.addEventListener('resize', function() { if (open && window.innerWidth > 920) setMenu(false); });

    /* Services group: tap to expand or collapse */
    var mt = document.getElementById('mmToggle');
    var ms = document.getElementById('mmServices');
    if (mt && ms) {
      mt.addEventListener('click', function() {
        var v = mt.getAttribute('aria-expanded') !== 'true';
        mt.setAttribute('aria-expanded', v ? 'true' : 'false');
        ms.hidden = !v;
      });
    }
  }

  /* ── Services dropdown (desktop) ──────────────────────────────
     Opens on hover (pointer devices), on click/tap of the button, and from the keyboard
     (Enter/Space on the button, ArrowDown into the links). Escape, a click outside, or
     tabbing out closes it. Without JS, CSS opens it on :hover and :focus-within. */
  var dd = document.getElementById('navDd');
  var ddBtn = document.getElementById('navDdBtn');
  var ddPanel = document.getElementById('navDdPanel');
  if (dd && ddBtn && ddPanel) {
    dd.classList.add('dd-js');
    var ddOpen = false, ddTimer = null;
    var ddLinks = function() { return Array.prototype.slice.call(ddPanel.querySelectorAll('a[href]')); };
    var setDd = function(v) {
      clearTimeout(ddTimer);
      if (v === ddOpen) return;
      ddOpen = v;
      dd.classList.toggle('open', v);
      ddBtn.setAttribute('aria-expanded', v ? 'true' : 'false');
    };
    var hover = window.matchMedia ? window.matchMedia('(hover: hover) and (pointer: fine)') : { matches: true };
    ddBtn.addEventListener('click', function() { setDd(!ddOpen); });
    dd.addEventListener('mouseenter', function() { if (hover.matches) setDd(true); });
    dd.addEventListener('mouseleave', function() {
      if (!hover.matches) return;
      clearTimeout(ddTimer);
      ddTimer = setTimeout(function() { setDd(false); }, 220);
    });
    dd.addEventListener('focusout', function(e) { if (ddOpen && !dd.contains(e.relatedTarget)) setDd(false); });
    document.addEventListener('click', function(e) { if (ddOpen && !dd.contains(e.target)) setDd(false); });
    dd.addEventListener('keydown', function(e) {
      var links = ddLinks(), i = links.indexOf(document.activeElement);
      if (e.key === 'Escape' && ddOpen) {
        setDd(false); ddBtn.focus();
      } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        if (!ddOpen) setDd(true);
        var next = i < 0 ? (e.key === 'ArrowDown' ? 0 : links.length - 1)
                         : (i + (e.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length;
        links[next].focus();
      } else if ((e.key === 'Home' || e.key === 'End') && i >= 0) {
        e.preventDefault();
        links[e.key === 'Home' ? 0 : links.length - 1].focus();
      }
    });
    window.addEventListener('resize', function() { if (ddOpen && window.innerWidth <= 920) setDd(false); });
  }

  /* ── Lead form — AJAX submission ──────────────────────────── */
  var leadForm  = document.getElementById('leadForm');

  /* Careers "Apply with the form" links: /contact/?role=Video%20Editor#contact picks the Careers option
     and starts the message with the role, so the applicant only adds their details. */
  var role = '';
  try { role = (new URLSearchParams(location.search).get('role') || '').replace(/[\r\n]+/g, ' ').trim().substring(0, 80); } catch (e) {}
  if (leadForm && role) {
    var svc = document.getElementById('f-service'), msg = document.getElementById('f-msg');
    if (svc) {
      for (var i = 0; i < svc.options.length; i++) {
        if (/^Careers/.test(svc.options[i].text)) { svc.selectedIndex = i; break; }
      }
    }
    if (msg && !msg.value) {
      msg.value = 'I\'d like to apply for the ' + role + ' role.\n\nCV / LinkedIn: \nPortfolio or work samples: \nWhy Amatchless: ';
    }
  }
  var formOk    = document.getElementById('formOk');
  var submitBtn = leadForm ? leadForm.querySelector('.form-submit') : null;
  var submitLabel = submitBtn ? submitBtn.innerHTML : '';

  if (leadForm && formOk && typeof amatchlessAjax !== 'undefined') {
    var formStartFired = false;
    leadForm.querySelectorAll('input, select, textarea').forEach(function(field) {
      field.addEventListener('focus', function() {
        if (!formStartFired) {
          formStartFired = true;
          dataLayer.push({ event: 'form_start', form_name: 'contact_lead_form' });
        }
      }, { once: true });
    });

    var resetBtn = function() {
      if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = submitLabel; }
    };
    var val = function(id) { var el = document.getElementById(id); return el ? el.value.trim() : ''; };

    leadForm.addEventListener('submit', function(e) {
      e.preventDefault();

      var required = ['f-name', 'f-email', 'f-msg'].map(function(id) { return document.getElementById(id); });
      var firstBad = null;
      required.forEach(function(el) {
        var bad = !el.value.trim() || (el.type === 'email' && !el.checkValidity());
        el.classList.toggle('err', bad);
        el.setAttribute('aria-invalid', bad ? 'true' : 'false');
        if (bad) {
          firstBad = firstBad || el;
          el.addEventListener('input', function() { el.classList.remove('err'); el.removeAttribute('aria-invalid'); }, { once: true });
        }
      });
      if (firstBad) {
        firstBad.focus();
        dataLayer.push({ event: 'form_error', form_name: 'contact_lead_form', error_type: 'validation_failed' });
        return;
      }

      dataLayer.push({ event: 'form_submit_attempt', form_name: 'contact_lead_form' });
      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Sending…'; }

      var fd = new FormData();
      fd.append('action',  'amatchless_contact');
      fd.append('nonce',   amatchlessAjax.nonce);
      fd.append('name',    val('f-name'));
      fd.append('email',   val('f-email'));
      fd.append('company', val('f-co'));
      fd.append('phone',   val('f-phone'));
      fd.append('service', val('f-service'));
      fd.append('message', val('f-msg'));

      fetch(amatchlessAjax.url, { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (data.success) {
            leadForm.hidden = true;
            formOk.hidden = false;
            formOk.focus();
            dataLayer.push({
              event: 'form_submit_success',
              form_name: 'contact_lead_form',
              service_interest: val('f-service') || 'not_specified'
            });
            // Job applications sent through the form are not sales leads: keep them out of generate_lead
            // (it fires the Meta Pixel Lead event) and show an applicant-friendly thank-you.
            if (/^Careers/.test(val('f-service'))) {
              dataLayer.push({ event: 'careers_application', form_name: 'contact_lead_form' });
              var okText = formOk.querySelector('p'), okBtn = formOk.querySelector('a[data-calendly]');
              if (okText) okText.textContent = 'Thanks for your interest in joining Amatchless. We read every application and will be in touch if there\'s a fit.';
              if (okBtn) okBtn.style.display = 'none';
            } else {
              dataLayer.push({ event: 'generate_lead', currency: 'INR', value: 1 });
            }
          } else {
            resetBtn();
            dataLayer.push({ event: 'form_error', form_name: 'contact_lead_form', error_type: 'server_error' });
            alert(data.data && data.data.message ? data.data.message : 'Something went wrong. Please try again.');
          }
        })
        .catch(function() {
          resetBtn();
          dataLayer.push({ event: 'form_error', form_name: 'contact_lead_form', error_type: 'network_error' });
          alert('Connection error. Please email us directly at ' + (amatchlessAjax.email || 'info@amatchless.com'));
        });
    });
  }


  /* ── Click tracking ───────────────────────────────────────
     One delegated listener, and each click sends exactly one event, picked in
     this order: WhatsApp, email, phone, social, other outbound, CTA button,
     card, navigation, then any other link (link_click) or button (button_click).
     So a WhatsApp button is a whatsapp_click (not also a cta_click,
     social_click and outbound_click), and a social link is a social_click (not
     also an outbound_click). The form's submit button and the cookie buttons
     send nothing here: form_submit_attempt and consent_update cover them. */
  var clip = function(s) { return (s || '').replace(/\s+/g, ' ').trim().substring(0, 80); };
  var where = function(el) {
    if (el.closest('.mobile-menu')) return 'mobile_menu';
    var s = el.closest('section, header, footer, aside');
    return s ? (s.id || s.className.split(' ')[0] || 'unknown') : 'unknown';
  };
  var cardTitle = function(el) {
    var t = el.querySelector('.work-name, .ct-title, h2, h3, h4');
    return clip(t ? t.textContent : (el.getAttribute('aria-label') || el.textContent));
  };
  var cardType = function(el) {
    if (el.matches('.work, .cs-next')) return 'case_study';
    if (el.matches('.tm-link')) return 'testimonial';
    if (el.matches('.pcard')) return 'blog_post';
    if (el.matches('.chip, .pill-link')) return 'blog_topic';
    if (el.matches('.ct-card')) return 'contact_card';
    return '';
  };

  var navLocation = function(el) {
    if (el.matches('.foot-links a')) return 'footer';
    if (el.closest('.mobile-menu')) return el.closest('#mmServices') ? 'mobile_services_menu' : 'mobile_menu';
    if (el.closest('.nav-dd-panel')) return 'services_dropdown';
    return 'header';
  };

  document.addEventListener('click', function(e) {
    var el = e.target.closest ? e.target.closest('a[href], button') : null;
    if (!el) return;
    var href = el.getAttribute('href') || '';
    var type = cardType(el);
    var text = type ? cardTitle(el) : clip(el.textContent.trim() ? el.textContent : el.getAttribute('aria-label'));
    var source = el.matches('.wa-float') ? 'floating_button' : where(el);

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
    } else if (el.matches('.btn') && !el.matches('[data-cookie], .form-submit')) {
      dataLayer.push({ event: 'cta_click', cta_text: text, cta_location: source, cta_href: href || 'button' });
    } else if (type) {
      dataLayer.push({ event: 'card_click', card_type: type, card_title: text, card_url: href, click_source: source });
    } else if (el.matches('.navlinks a, .mobile-menu a, .foot-links a, .brand')) {
      dataLayer.push({ event: 'nav_click', nav_link_text: el.matches('.brand') ? 'Logo' : (el.getAttribute('data-nav') || text), nav_link_url: href, nav_location: navLocation(el) });
    } else if (el.matches('.form-submit, [data-cookie]')) {
      return;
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
  function calField(id) {
    var f = document.getElementById(id);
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
      var url = a.getAttribute('href') + '?hide_gdpr_banner=1&primary_color=5b2eff';
      var fallback = function() { location.href = a.getAttribute('href'); }; // same tab: a late window.open would be blocked
      loadCalendly().then(function() {
        var prefill = {}, n = calField('f-name'), m = calField('f-email');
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
    if (!d.matches || !d.matches('details.faq-item') || !d.open) return;
    var q = d.querySelector('summary');
    var all = Array.prototype.slice.call(document.querySelectorAll('details.faq-item'));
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
    document.querySelectorAll('main section[id]').forEach(function(el) { so.observe(el); });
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

  /* ── Video testimonials: hide the "Watch" tag while playing, play one at a time, report plays to GA4 ── */
  document.querySelectorAll('.tm-video video').forEach(function(v) {
    var box = v.parentNode, started = false;
    v.addEventListener('play', function() {
      box.classList.add('is-playing');
      document.querySelectorAll('.tm-video video').forEach(function(o) { if (o !== v) o.pause(); });
      if (!started) { started = true; dataLayer.push({ event: 'testimonial_video', video_action: 'play', video_title: v.getAttribute('aria-label') }); }
    });
    v.addEventListener('pause', function() { box.classList.remove('is-playing'); });
    v.addEventListener('ended', function() {
      box.classList.remove('is-playing');
      dataLayer.push({ event: 'testimonial_video', video_action: 'complete', video_title: v.getAttribute('aria-label') });
    });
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
