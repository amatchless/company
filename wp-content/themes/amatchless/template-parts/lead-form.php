<!-- Enquiry form (posts to amatchless_contact_submit via assets/js/site.js) -->
<?php
// $args['service']: the option to preselect when the form sits on a service page.
$pick = $args['service'] ?? '';
// $args['form']: optional copy for a service page: title, msg_label, msg_placeholder, submit, note.
$f = ($args['form'] ?? []) + [
    'title'           => 'Tell us about your project',
    'msg_label'       => "What's slowing your business down? *",
    'msg_placeholder' => "What's not working today, and where do you want to be in twelve months?",
    'submit'          => 'Send — we reply within 24 hours',
    'note'            => 'Confidential. No spam. A 30-minute call, then a clear plan.',
];
$opts = ['Business consultancy', 'AI automation', 'Business discovery & strategy', 'Custom software & web', 'AI solutions', 'Process automation', 'SEO / AEO / GEO', 'Ads management (Google & Meta)', 'Social media management', 'Influencer marketing', 'Marketplace listings', 'Content, social & branding', 'Not sure yet — help me decide', 'Careers / joining the team'];
?>
<div class="lead-card" id="book">
  <form id="leadForm" novalidate>
    <p class="lead-title"><?php echo esc_html($f['title']); ?></p>
    <div class="form-row">
      <div class="form-grp">
        <label class="form-lbl" for="f-name">Your name *</label>
        <input class="form-ctrl" type="text" id="f-name" name="name" placeholder="Full name" required autocomplete="name">
      </div>
      <div class="form-grp">
        <label class="form-lbl" for="f-co">Business name</label>
        <input class="form-ctrl" type="text" id="f-co" name="company" placeholder="Company / brand" autocomplete="organization">
      </div>
    </div>
    <div class="form-row">
      <div class="form-grp">
        <label class="form-lbl" for="f-email">Email *</label>
        <input class="form-ctrl" type="email" id="f-email" name="email" placeholder="you@company.com" required autocomplete="email">
      </div>
      <div class="form-grp">
        <label class="form-lbl" for="f-phone">Phone</label>
        <input class="form-ctrl" type="tel" id="f-phone" name="phone" placeholder="+91 98765 43210" autocomplete="tel">
      </div>
    </div>
    <div class="form-grp">
      <label class="form-lbl" for="f-service">Service</label>
      <select class="form-ctrl" id="f-service" name="service">
        <option value="">Select a service</option>
        <?php foreach ($opts as $o) : ?>
        <option<?php selected($pick, $o); ?>><?php echo esc_html($o); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-grp">
      <label class="form-lbl" for="f-msg"><?php echo esc_html($f['msg_label']); ?></label>
      <textarea class="form-ctrl" id="f-msg" name="message" placeholder="<?php echo esc_attr($f['msg_placeholder']); ?>" required></textarea>
    </div>
    <button type="submit" class="btn btn-pink btn-lg form-submit"><?php echo esc_html($f['submit']); ?> <span aria-hidden="true">↗</span></button>
    <p class="form-note"><?php echo esc_html($f['note']); ?></p>
    <p class="form-legal">By sending this form you agree to our <a href="<?php echo esc_url(amatchless_privacy_url()); ?>">Privacy Policy</a> and <a href="<?php echo esc_url(amatchless_terms_url()); ?>">Terms</a>.</p>
  </form>
  <div class="form-success" id="formOk" tabindex="-1" hidden>
    <div class="tick" aria-hidden="true">✓</div>
    <h3>You're all set.</h3>
    <p>We've got your details. Expect to hear from the Amatchless team within 24 hours. In a hurry? <a href="<?php echo esc_url(AMATCHLESS_WHATSAPP); ?>" target="_blank" rel="noopener">Message us on WhatsApp</a>.</p>
    <a class="btn btn-pink" <?php echo amatchless_calendly_attrs(); ?>>Pick a time for your call <span aria-hidden="true">↗</span></a>
  </div>
</div>
