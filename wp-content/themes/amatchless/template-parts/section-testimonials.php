<!-- ============ TESTIMONIALS ============ -->
<?php
// Quotes live in inc/testimonials.php. Visitors see approved ones only; nothing renders until one is approved.
$tms = amatchless_visible_testimonials();
// $args['only']: client slugs to show, in that order (a service page shows the quotes closest to that service).
if (!empty($args['only'])) {
    $by  = array_column($tms, null, 'slug');
    $tms = array_values(array_filter(array_map(function ($s) use ($by) { return $by[$s] ?? null; }, $args['only'])));
}
if (!$tms) return;
// Optional $args from a service page: 'feature' => slug of the quote to show large and first, 'first' => slugs to show next.
if (!empty($args['feature'])) {
    $lead = array_merge([$args['feature']], $args['first'] ?? []);
    $rank = function ($t) use ($lead) { $i = array_search($t['slug'], $lead, true); return $i === false ? 99 : $i; };
    foreach ($tms as &$t) { $t['featured'] = ($t['slug'] === $args['feature']); }
    unset($t);
    usort($tms, function ($a, $b) use ($rank) { return $rank($a) <=> $rank($b); });
}
$drafts = count(array_filter($tms, function ($t) { return empty($t['approved']); }));
$star   = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M12 1.8l3.1 6.6 7.2.9-5.3 5 1.4 7.1L12 17.9l-6.4 3.5L7 14.3l-5.3-5 7.2-.9z"/></svg>';
?>
<section class="sec sec-tm" id="testimonials">
  <svg class="float hide-sm tm-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FFE14D" stroke="#0E0B1F" stroke-width="1.6"/></svg>
  <div class="sec-in">
    <?php if ($drafts) : ?>
    <p class="tm-notice" role="note"><b>Only admins can see this.</b> <?php echo (int) $drafts; ?> testimonial<?php echo $drafts > 1 ? 's are drafts' : ' is a draft'; ?> waiting for client sign-off. Visitors see approved ones only (set <code>'approved' => true</code> in <code>inc/testimonials.php</code>).</p>
    <?php endif; ?>

    <?php
    $has_vid = (bool) array_filter(array_column($tms, 'video'));
    // One video on its own (a case study page): the heading sits beside the card and speaks about that client.
    $solo = $has_vid && count($tms) === 1;
    ?>
    <?php if ($solo) : $t0 = $tms[0]; $first = strtok($t0['name'], ' ') ?: $t0['company']; ?>
    <div class="tm-solo">
    <div class="sec-head reveal">
      <span class="label" style="color:#5B2EFF">VIDEO TESTIMONIAL</span>
      <h2 class="h2">Hear it from <span class="mark-yellow"><?php echo esc_html($first); ?>.</span></h2>
      <p class="sec-aside"><?php echo esc_html($t0['name'] . ', ' . strtolower($t0['role']) . ' of ' . $t0['company'] . ', on working with us. Press play.'); ?></p>
    </div>
    <?php else : ?>
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHAT CLIENTS SAY</span>
        <h2 class="h2">Don't take our word for it. <span class="mark-yellow">Take theirs.</span></h2>
      </div>
      <p class="sec-aside">Founders and teams we build and grow with, in India, the US and Canada.</p>
    </div>
    <?php endif; ?>

    <div class="tm-grid<?php echo $solo ? ' tm-grid-solo' : ($has_vid ? (count($tms) >= 5 ? ' tm-grid-many' : ' tm-grid-video') : ''); ?>">
      <?php foreach ($tms as $i => $t) :
          $who  = $t['name'] !== '' ? $t['name'] : $t['role'] . ', ' . $t['company'];
          $role = $t['name'] !== '' ? $t['role'] . ', ' . $t['company'] : $t['services'];
          $img  = get_template_directory_uri() . '/assets/img/clients/' . (!empty($t['avatar']) ? $t['avatar'] : $t['slug'] . '.svg') . '?ver=' . AMATCHLESS_VERSION;
          $url  = !empty($t['link']) ? amatchless_page_url($t['link']) : amatchless_case_url($t['slug']);
          $self = ($cur = amatchless_current_case()) && $cur['slug'] === $t['slug']; // no arrow back to the page you're on
          $vid  = !empty($t['video']) ? get_template_directory_uri() . '/assets/video/' . $t['video'] : '';
          $cls  = 'tm-card reveal' . (!empty($t['featured']) ? ' tm-feature' : '') . ($vid ? ' tm-video-card' : '') . (empty($t['approved']) ? ' tm-draft' : '');
      ?>
      <figure class="<?php echo esc_attr($cls); ?>" style="--c:<?php echo esc_attr($t['bg']); ?>">
        <?php if (empty($t['approved'])) : ?><span class="tm-draft-tag">DRAFT · NEEDS CLIENT OK</span><?php endif; ?>
        <?php if ($vid) : ?>
        <div class="tm-video">
          <video controls playsinline preload="none" width="720" height="1280" poster="<?php echo esc_url($vid . '.jpg?ver=' . AMATCHLESS_VERSION); ?>" aria-label="<?php echo esc_attr('Video testimonial from ' . $who . ', ' . $t['role'] . ' of ' . $t['company']); ?>">
            <source src="<?php echo esc_url($vid . '.mp4?ver=' . AMATCHLESS_VERSION); ?>" type="video/mp4">
          </video>
          <span class="tm-video-tag" aria-hidden="true">▶ Watch <?php echo esc_html(strtok($who, ' ')); ?>'s story</span>
        </div>
        <?php endif; ?>
        <div class="tm-top">
          <?php if ((int) $t['rating'] > 0) : ?>
          <span class="tm-stars" role="img" aria-label="<?php echo esc_attr((int) $t['rating'] . ' out of 5 stars'); ?>"><?php echo str_repeat($star, max(0, min(5, (int) $t['rating']))); // static SVG ?></span>
          <?php else : ?><span></span><?php endif; ?>
          <span class="tm-mark" aria-hidden="true">”</span>
        </div>
        <blockquote class="tm-quote"><p><?php echo amatchless_testimonial_quote($t); // escaped in the helper ?></p></blockquote>
        <?php if ($vid && !empty($t['services'])) : ?>
        <div class="tm-did"><span class="tm-did-h">What we do for them</span><ul><?php foreach (explode(' · ', $t['services']) as $sv) : ?><li><?php echo esc_html($sv); ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <figcaption class="tm-who">
          <span class="tm-av<?php echo !empty($t['avatar']) ? ' tm-av-photo' : ''; ?>"><img src="<?php echo esc_url($img); ?>" width="64" height="60" loading="lazy" decoding="async" alt=""></span>
          <span class="tm-id"><b><?php echo esc_html($who); ?></b><span><?php echo esc_html($role); ?></span></span>
          <?php if (!$self) : ?><a class="tm-link" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr(!empty($t['link']) ? 'See what we do for brands like ' . $t['company'] : 'Read the ' . $t['company'] . ' story'); ?>">→</a><?php endif; ?>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <?php if ($solo) : ?></div><?php endif; ?>
  </div>
</section>
