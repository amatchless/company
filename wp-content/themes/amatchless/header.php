<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<?php get_template_part('template-parts/head-tags'); ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N5F7RG6V"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#top">Skip to content</a>
<?php $blog_url = amatchless_blog_url(); ?>

<header class="nav" id="nav">
  <nav class="nav-pill" aria-label="Primary">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Amatchless home">
      <svg class="spin" width="30" height="30" viewBox="0 0 40 40" aria-hidden="true"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#5B2EFF"/></svg>
      <span>amatchless</span>
    </a>
    <?php
    $nav_services = amatchless_nav_services();
    $nav_on_service = is_page('services');
    foreach ($nav_services as [, $items]) { if (is_page(array_keys($items))) $nav_on_service = true; }
    $chev = '<svg class="nav-chev" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9 L12 15 L18 9"/></svg>';
    ?>
    <div class="navlinks">
      <div class="nav-dd" id="navDd">
        <button class="nav-dd-btn<?php echo $nav_on_service ? ' is-current' : ''; ?>" id="navDdBtn" type="button" aria-expanded="false" aria-controls="navDdPanel">Services <?php echo $chev; ?></button>
        <div class="nav-dd-panel" id="navDdPanel">
          <div class="nav-dd-cols">
            <?php foreach ($nav_services as $grp => [$grp_label, $items]) : ?>
            <div class="nav-dd-col nav-dd-<?php echo $grp; ?>">
              <p class="nav-dd-label" id="navDd-<?php echo $grp; ?>"><?php echo $grp_label; ?></p>
              <ul aria-labelledby="navDd-<?php echo $grp; ?>">
                <?php foreach ($items as $slug => [$label, $desc, $icon]) : ?>
                <li><a class="nav-dd-link" href="<?php echo esc_url(amatchless_page_url($slug)); ?>" data-nav="<?php echo esc_attr(html_entity_decode($label)); ?>"<?php echo is_page($slug) ? ' aria-current="page"' : ''; ?>>
                  <span class="nav-dd-ic"><?php echo amatchless_nav_icon($icon); ?></span>
                  <span class="nav-dd-txt"><b><?php echo $label; ?></b><small><?php echo esc_html($desc); ?></small></span>
                </a></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="nav-dd-foot">
            <a class="nav-dd-all" href="<?php echo esc_url(amatchless_page_url('services')); ?>" data-nav="All services"<?php echo is_page('services') ? ' aria-current="page"' : ''; ?>>All services overview <span aria-hidden="true">→</span></a>
            <span class="nav-dd-help">Not sure where to start? <a <?php echo amatchless_calendly_attrs(); ?>>Book a free call</a></span>
          </div>
        </div>
      </div>
      <a href="<?php echo esc_url(is_front_page() ? '#process' : home_url('/#process')); ?>" class="nav-how">How we work</a>
      <a href="<?php echo esc_url(amatchless_page_url('work')); ?>">Work</a>
      <a href="<?php echo esc_url(amatchless_page_url('about')); ?>">About</a>
      <a href="<?php echo esc_url($blog_url ?: amatchless_anchor('blog')); ?>">Blog</a>
      <a href="<?php echo esc_url(amatchless_page_url('contact')); ?>">Contact</a>
    </div>
    <div class="nav-cta">
      <a <?php echo amatchless_calendly_attrs(); ?> class="btn btn-ink">Book a call <span aria-hidden="true">↗</span></a>
      <button class="menu-btn" id="menuBtn" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </nav>
  <div class="mobile-menu" id="mobileMenu">
    <div class="mm-group">
      <button class="mm-toggle" id="mmToggle" type="button" aria-expanded="false" aria-controls="mmServices">Services <?php echo $chev; ?></button>
      <ul class="mm-sub" id="mmServices" hidden>
        <li><a class="mm-all" href="<?php echo esc_url(amatchless_page_url('services')); ?>" data-nav="All services">All services overview <span aria-hidden="true">→</span></a></li>
        <?php foreach ($nav_services as [, $items]) : foreach ($items as $slug => [$label]) : ?>
        <li><a href="<?php echo esc_url(amatchless_page_url($slug)); ?>" data-nav="<?php echo esc_attr(html_entity_decode($label)); ?>"<?php echo is_page($slug) ? ' aria-current="page"' : ''; ?>><?php echo $label; ?></a></li>
        <?php endforeach; endforeach; ?>
      </ul>
    </div>
    <a href="<?php echo esc_url(is_front_page() ? '#process' : home_url('/#process')); ?>">How we work</a>
    <a href="<?php echo esc_url(amatchless_page_url('work')); ?>">Work</a>
    <a href="<?php echo esc_url(amatchless_page_url('about')); ?>">About</a>
    <a href="<?php echo esc_url($blog_url ?: amatchless_anchor('blog')); ?>">Blog</a>
    <a href="<?php echo esc_url(amatchless_page_url('contact')); ?>">Contact</a>
  </div>
</header>

<main id="top">
