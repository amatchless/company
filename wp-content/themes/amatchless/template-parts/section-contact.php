<!-- ============ CTA / CONTACT ============ -->
<?php
// Optional $args from a service page: 'title' (static HTML), 'lede', 'cta' / 'cta_id' (the book button's label and
// tracking id), and 'book' => false to leave out the
// Calendly button when the page has one action (the form). 'service' and the form copy pass on to lead-form.
$c_title = $args['title'] ?? 'Let\'s make your business <span style="color:#FFE14D">matchless.</span>';
$c_lede  = $args['lede']  ?? 'Tell us what\'s slowing you down and where you want to be in twelve months. Pick a 30-minute slot on our calendar, or send us a message and we\'ll reply within 24 hours.';
$c_book  = $args['book']  ?? true;
?>
<section class="cta-sec" id="contact">
  <div class="cta">
    <div class="blob cta-blob" aria-hidden="true"></div>
    <svg class="float hide-sm cta-star" aria-hidden="true" width="110" height="110" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FFE14D"/></svg>

    <div class="cta-grid">
      <div class="cta-copy">
        <span class="label" style="color:#FFE14D">LET'S TALK</span>
        <h2 class="h2 h2-xl reveal"><?php echo $c_title; // static HTML from the template ?></h2>
        <p class="cta-lede"><?php echo esc_html($c_lede); ?></p>
        <div class="btn-row">
          <?php if ($c_book) : ?><a class="btn btn-yellow btn-lg" <?php echo amatchless_calendly_attrs(); ?> id="ctaBook"<?php if (!empty($args['cta_id'])) echo ' data-cta="' . esc_attr($args['cta_id']) . '"'; ?>><?php echo esc_html($args['cta'] ?? 'Book a discovery call'); ?> <span aria-hidden="true">↗</span></a><?php endif; ?>
          <a class="btn btn-outline-white btn-lg" href="mailto:<?php echo esc_attr(AMATCHLESS_EMAIL); ?>"><?php echo esc_html(AMATCHLESS_EMAIL); ?></a>
        </div>
        <ul class="cta-contacts">
          <li><a href="<?php echo esc_url(AMATCHLESS_WHATSAPP); ?>" target="_blank" rel="noopener">WhatsApp us ↗</a></li>
          <li><a href="https://www.instagram.com/amatchless_/" target="_blank" rel="noopener" data-social="Instagram">@amatchless_ ↗</a></li>
          <li><a href="https://www.facebook.com/amatchless" target="_blank" rel="noopener" data-social="Facebook">Facebook ↗</a></li>
        </ul>
      </div>

      <?php get_template_part('template-parts/lead-form', null, $args ?? []); ?>
    </div>
  </div>
</section>
