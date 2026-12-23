<!-- ============ PORTFOLIO / WORK ============ -->
<?php
// [case slug, name, services, panel colour, word colour, wordmark HTML, word size, extra classes, badges HTML, link]
// link (optional): a page slug the card opens instead of the case study, for clients with no case study yet.
$work = [
    ['isola', 'Isola by SK', 'WEB DEVELOPMENT · SOCIAL MEDIA', '#FF7A1A', '#0E0B1F', 'Isola', 68, ' italic',
        '<span class="wbadge tilt" style="background:#FFFFFF">575K CREATOR</span>'],
    ['aleuco', 'AleuCo Beauty Studio', 'SEO · AEO/GEO · BRANDING', '#FFC2DD', '#B0125B', 'AleuCo', 62, '',
        '<span class="wbadge tilt" style="background:#0E0B1F;color:#FFFFFF">BEAUTY ON DEMAND</span>'],
    ['baileys-blossoms', "Bailey's Blossoms", 'META ADS · 4× ROAS', '#FFE14D', '#0E0B1F', 'Bailey\'s<br>Blossoms', 46, '',
        '<span class="wbadge wiggle" style="background:#FF4F9A">★ SHARK TANK</span><span class="wcoin">4×</span>'],
    ['moment', 'Moment', 'SEO · BRANDING · ADS', '#5B2EFF', '#FFFFFF', 'moment', 66, '',
        '<span class="wbadge wiggle" style="background:#FF4F9A">★ SHARK TANK</span>'],
    ['haliburton-forest', 'Haliburton Forest', 'WEB DEVELOPMENT · BOOKING SYSTEM', '#3DEBB0', '#0E0B1F', 'Haliburton<br>Forest', 44, '',
        '<span class="wbadge tilt" style="background:#FFFFFF">BOOKING SYSTEM</span>'],
    // No case study yet (23 Dec 2026): the card opens the marketplace listings page, like their testimonial does.
    ['the-golden-months', 'The Golden Months', 'WEBSITE · MARKETPLACES · SOCIAL MEDIA', '#FF4F9A', '#FFFFFF', 'The Golden<br>Months', 50, '',
        '<span class="wbadge tilt" style="background:#FFFFFF">AMAZON · FLIPKART · MEESHO</span>', 'marketplace-listings'],
];
?>
<section class="sec" id="work">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">SELECTED WORK</span>
        <h2 class="h2">Projects we're proud to put our name on.</h2>
      </div>
      <?php if (!is_page('work')) : ?>
      <a class="btn btn-white btn-lg" href="<?php echo esc_url(amatchless_page_url('work')); ?>">See all case studies →</a>
      <?php endif; ?>
    </div>

    <div class="work-grid">
      <?php foreach ($work as $row) : [$slug, $name, $svc, $bg, $fg, $word, $size, $cls, $badges] = $row; ?>
      <?php $href = !empty($row[9]) ? amatchless_page_url($row[9]) : amatchless_case_url($slug); ?>
      <a class="work reveal" href="<?php echo esc_url($href); ?>"<?php if (!empty($row[9])) : ?> aria-label="<?php echo esc_attr($name . ': see what we do for brands like them'); ?>"<?php endif; ?>>
        <div class="work-panel" style="background:<?php echo esc_attr($bg); ?>">
          <span class="work-word<?php echo esc_attr($cls); ?>" style="color:<?php echo esc_attr($fg); ?>;font-size:<?php echo (int) $size; ?>px"><?php echo wp_kses($word, ['br' => []]); ?></span>
          <?php echo $badges; // static markup above ?>
        </div>
        <div class="work-info">
          <div><span class="work-name"><?php echo esc_html($name); ?></span><span class="work-svc"><?php echo esc_html($svc); ?></span></div>
          <span class="work-arrow" aria-hidden="true">→</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <?php $more = array_filter(amatchless_clients(), fn($c) => empty($c['case']) && empty($c['card'])); ?>
    <?php if (is_page('work') && $more) : ?>
    <div class="more-clients reveal">
      <span class="label" style="color:#5B2EFF">ALSO WORKING WITH</span>
      <ul class="more-grid">
        <?php foreach ($more as $c) : ?>
        <li><a class="more" href="<?php echo esc_url($c['url']); ?>" target="_blank" rel="noopener">
          <span class="more-name"><?php echo esc_html($c['name']); ?></span>
          <span class="work-svc"><?php echo esc_html($c['svc']); ?></span>
          <span class="more-arrow" aria-hidden="true">↗</span>
        </a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
  </div>
</section>
