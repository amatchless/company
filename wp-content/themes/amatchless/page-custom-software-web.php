<?php
/**
 * /custom-software-web/: the custom software and web development service page.
 * Built from what the leading web and software agencies do well (thoughtbot, Fueled, 10up, Toptal, Webflow agencies):
 * outcome first, deliverables a non-technical buyer recognises, the platforms named plainly, real builds as proof,
 * a visible process from discovery to maintenance, and one free, low-risk offer (the web audit) as the only call to
 * action. Every CTA scrolls to the enquiry form, which is preset to "Custom software & web".
 * Case highlights read their facts from inc/cases.php, so the page never says more than the case studies do.
 * Service and FAQ schema for this page are in inc/seo.php; the FAQ copy is amatchless_web_faqs() in functions.php.
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;
$cta  = 'Get a free web audit';

// What the free web audit covers (hero card).
$audit = [
  'Speed and Core Web Vitals on mobile and desktop',
  'Where visitors drop off before they enquire or buy',
  'Technical SEO, security and plugin health',
  'A ranked fix list, or a plan and price for a rebuild',
];

// Proof from the case studies and the home page (confirmed facts only).
$proof = [
  ['575K',    'Follower creator whose first online store we built', '#FF4F9A'],
  ['100K',    'Acres of Haliburton Forest now bookable online',      '#0E9F6E'],
  ['2',       'Shark Tank–featured brands we work with',             '#5B2EFF'],
  ['3',       'Countries served: India, US &amp; Canada',            '#FF7A1A'],
];

// Signs → what we build: [sign, fix, tone]
$signs = [
  ['Your website looks dated next to your competitors',          'A modern, mobile-first site that looks like the brand you are today', 'yellow'],
  ['Pages crawl on a phone, and visitors leave before they load', 'Fast pages that pass Core Web Vitals',                                'mint'],
  ['People visit but rarely enquire, book or buy',                'Pages built around one clear next step, tracked to the lead or sale', 'pink'],
  ['Every small text change needs a developer',                   'A site your team can edit themselves, without breaking the design',  'mint'],
  ['Orders, bookings or quotes still run on email and spreadsheets', 'A web app, store or booking system built around how you work',    'pink'],
  ['Nobody updates the plugins or checks the backups',            'Maintenance: updates, backups, security and uptime, handled',        'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'wordpress' => '<circle cx="24" cy="24" r="18"/><path d="M12 17 L19 36 L24 22 L29 36 L36 17"/><path d="M9 17 H16 M32 17 H39"/>',
  'webapp'    => '<rect x="5" y="8" width="38" height="30" rx="5"/><path d="M5 16 H43"/><path d="M18 24 L13 29 L18 34 M30 24 L35 29 L30 34 M26 22 L22 36"/>',
  'store'     => '<path d="M6 8 H12 L17 32 H38 L42 15 H14"/><circle cx="19" cy="40" r="3"/><circle cx="35" cy="40" r="3"/>',
  'landing'   => '<rect x="6" y="6" width="36" height="36" rx="5"/><path d="M6 15 H42"/><path d="M13 23 H35 M13 29 H27"/><rect x="13" y="33" width="12" height="4" rx="2"/>',
  'speed'     => '<path d="M8 34 A17 17 0 1 1 40 34"/><path d="M24 30 L33 18"/><circle cx="24" cy="30" r="3"/><path d="M12 34 H16 M32 34 H36"/>',
  'care'      => '<path d="M24 5 L39 11 V23 C39 33, 32 40, 24 43 C16 40, 9 33, 9 23 V11 Z"/><path d="M17 24 L22 29 L31 19"/>',
];

// What we build: [card colour, tag, icon, title, text]
$services = [
  ['understand', 'WEBSITES',       'wordpress', 'Custom WordPress Development', 'Hand-built WordPress themes, not page-builder templates: fast, secure and easy for your team to update, with the content structure your business needs.'],
  ['build',      'APPS &amp; SYSTEMS', 'webapp', 'Web App Development',          'Portals, dashboards, booking and order systems built around how your business actually runs, connected to the tools you already use.'],
  ['build',      'APPS &amp; SYSTEMS', 'store',  'E-commerce: WooCommerce &amp; Shopify', 'Online stores that feel as good as your products, with mobile-first product pages, a short checkout, payments, shipping and tracking set up properly.'],
  ['understand', 'WEBSITES',       'landing',   'Landing Pages',                'Fast, focused pages for a campaign, launch or offer, built to turn paid and organic clicks into enquiries, then tested and improved.'],
  ['grow',       'SPEED &amp; CARE', 'speed',   'Performance &amp; Core Web Vitals', 'Slow sites lose visitors and rankings. We fix load times, layout shift and responsiveness, so pages pass Core Web Vitals on real phones.'],
  ['grow',       'SPEED &amp; CARE', 'care',    'Ongoing Maintenance &amp; Support', 'Updates, backups, security monitoring, uptime checks and small changes each month, so the site keeps working long after launch.'],
];

// Case highlights: [case slug, what we built (short tag), headline figure, which 'built' items to list (null = all)].
// Stories and lists come from inc/cases.php; the figures are the ones those case studies state.
// Bailey's Blossoms is an ads client, so its card shows the tracking result only.
$highlights = [
  ['isola',             'E-commerce store',             ['575K', 'Instagram followers given a store to buy from'], null],
  ['haliburton-forest', 'Website &amp; booking system', ['4-season', 'Stays &amp; activities bookable online'],       null],
  ['baileys-blossoms',  'Sales tracking',               ['4×', 'Return on Meta ad spend, every sale tracked to its ad'], []],
];

// Platforms and tools (names only; no partnership implied).
$stack = ['WordPress', 'WooCommerce', 'Shopify', 'PHP', 'JavaScript', 'React', 'MySQL', 'REST APIs', 'Figma', 'Google Analytics 4', 'Google Tag Manager', 'Meta Pixel', 'Cloudflare'];

// A typical web build vs Amatchless
$them = [
  'A template bent to fit, slow on a phone',
  'Launches, sends the invoice and disappears',
  'Nobody knows if the site brings in enquiries',
  'Every change means waiting for a developer',
  'Built in their accounts, hard to move away from',
];
$us = [
  'Designed and built for your business, fast on any device',
  'Maintenance and support after launch, from the same team',
  'Analytics and conversion tracking set up from day one',
  'A site your team can edit, with training at handover',
  'Domain, hosting and data in your accounts, ownership agreed in writing',
];

// How a web project runs: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'DISCOVER', 'Understand the business', 'A free web audit and a call about your customers, goals and what the site has to do. You get a plan, a timeline and the price before you commit.'],
  ['02', '#E0307F', 'DESIGN',   'Design the journey',      'Sitemap, wireframes and designs for mobile and desktop, shaped around the actions that matter: enquire, book or buy.'],
  ['03', '#0E9F6E', 'BUILD',    'Build and test',          'Clean, fast code on the right platform, tested on real devices, with tracking and SEO foundations built in.'],
  ['04', '#FF7A1A', 'LAUNCH',   'Launch without drama',    'Content moved, redirects mapped and everything checked before go-live, then training so your team can run it.'],
  ['05', '#0E0B1F', 'MAINTAIN', 'Keep it fast and safe',   'Updates, backups, security and performance checks every month, and a team on call when you need a change.'],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head bc-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#3DEBB0"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>CUSTOM WEB DEVELOPMENT AGENCY</span>
      <h1 class="h1 rise d1 bc-h1 cw-h1">Websites and web apps that <span class="hl-purple">bring in business.</span></h1>
      <p class="hero-lede rise d2">We design and build custom websites, WordPress sites, online stores and web apps for growing businesses in India, the US and Canada. Fast on every phone, easy for your team to update, and set up to turn visitors into enquiries, bookings and sales. Then we keep them running.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" href="#contact" data-cta="web-hero"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </div>
      <p class="bc-micro rise d4"><span>Free, no commitment</span><span>Plan and price up front</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan cw-audit pop d4">
      <figcaption class="ch-caption">Your free web audit covers</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#FFE14D" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">ZOOM!</text></svg>
      <img class="ct-kim" src="<?php echo esc_url($team . 'dexter.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Dexter, our Director of Technology">
      <ul class="ch-built bc-deliver">
        <?php foreach ($audit as $d) : ?><li><?php echo esc_html($d); ?></li><?php endforeach; ?>
      </ul>
    </figure>
  </div>
</section>

<!-- ============ PROOF ============ -->
<section class="bc-proof" aria-label="Results and reach">
  <ul class="bc-proof-in">
    <?php foreach ($proof as [$v, $l, $c]) : ?>
    <li class="proof-stat reveal"><span class="stat-v" style="color:<?php echo esc_attr($c); ?>"><?php echo esc_html($v); ?></span><span><?php echo $l; // static, contains &amp; ?></span></li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- ============ SIGNS ============ -->
<section class="sec pain-sec" id="signs">
  <div class="blob pain-blob" aria-hidden="true"></div>
  <svg class="spin hide-sm pain-star" aria-hidden="true" width="96" height="96" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#FF4F9A">SOUND FAMILIAR?</span>
        <h2 class="h2">Six signs you need a <span class="mark-yellow">custom web partner.</span></h2>
      </div>
      <p class="sec-aside">Your website is often the first thing a customer sees and the last thing they touch before they buy. If it's holding you back, it's costing you business every day.</p>
    </div>
    <div class="pain-grid">
      <?php foreach ($signs as $i => [$sign, $fix, $tone]) : ?>
      <div class="pain pain-<?php echo esc_attr($tone); ?> reveal">
        <div class="pain-top">
          <span class="pain-label">SIGN <?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
          <p class="pain-text"><?php echo esc_html($sign); ?></p>
        </div>
        <div class="pain-fix">
          <span class="pain-fix-label">WHAT WE BUILD</span>
          <p><?php echo esc_html($fix); ?></p>
          <span class="pain-arrow" aria-hidden="true">→</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="sec sx" id="web-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHAT WE BUILD</span>
        <h2 class="h2">Web design and development, <span class="mark-yellow">from first sketch to support.</span></h2>
      </div>
      <p class="sec-aside">A new website, a store, a system your team uses every day, or a faster version of what you already have. One team designs it, builds it and looks after it.</p>
    </div>

    <div class="sx-grid bc-grid">
      <?php foreach ($services as $i => [$col, $tag, $icon, $title, $text]) : ?>
      <article class="sx-card sx-<?php echo $col; ?> reveal">
        <span class="sx-num" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
        <span class="sx-icon" aria-hidden="true"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><?php echo $ic[$icon]; ?></svg></span>
        <div class="sx-body">
          <span class="sx-tag"><?php echo $tag; // static, contains &amp; ?></span>
          <h3><?php echo $title; // static, contains &amp; ?></h3>
          <p><?php echo esc_html($text); ?></p>
        </div>
      </article>
      <?php endforeach; ?>

      <aside class="sx-card sx-cta bc-cta-card reveal">
        <span class="sx-tag">NOT SURE WHAT YOU NEED?</span>
        <h3>Send us your current site, or your idea. We'll tell you whether to fix, rebuild or build something new, and what it will cost.</h3>
        <a class="btn btn-yellow" href="#contact" data-cta="web-services"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ CASE HIGHLIGHTS ============ -->
<section class="sec sec-purple" id="web-work">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#FFE14D">RECENT BUILDS</span>
        <h2 class="h2">Real businesses, <em class="hl-yellow">built to sell online.</em></h2>
      </div>
      <p class="sec-aside">A creator's first store, a wilderness reserve taking bookings all year, and a Shark Tank brand that knows which ad sold which dress.</p>
    </div>
    <div class="cw-cases">
      <?php foreach ($highlights as [$slug, $what, $m, $only]) :
        $c     = amatchless_cases()[$slug];
        $built = [];
        foreach ($c['chapters'] as $ch) { if (!empty($ch['built'])) $built = $ch['built']; }
        if ($only !== null) $built = array_values(array_intersect($built, $only));
      ?>
      <article class="cw-case reveal" style="--c:<?php echo esc_attr($c['bg']); ?>">
        <div class="cw-case-top">
          <span class="cw-logo"><img src="<?php echo esc_url(amatchless_img('clients/' . $slug . '.svg') . $ver); ?>" width="64" height="60" loading="lazy" decoding="async" alt=""></span>
          <span class="cw-what"><?php echo $what; // static, contains &amp; ?></span>
        </div>
        <p class="cw-client"><?php echo esc_html($c['name']); ?> <span><?php echo esc_html($c['label']); ?></span></p>
        <h3><?php echo esc_html($c['title']); ?></h3>
        <p class="cw-lede"><?php echo esc_html($c['lede']); ?></p>
        <p class="cw-metric"><b><?php echo esc_html($m[0]); ?></b><span><?php echo $m[1]; // static, contains &amp; ?></span></p>
        <?php if ($built) : ?>
        <ul class="cw-built">
          <?php foreach ($built as $b) : ?><li><?php echo esc_html($b); ?></li><?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <a class="sx-more" href="<?php echo esc_url(amatchless_case_url($slug)); ?>">Read the <?php echo esc_html($c['name']); ?> story <span aria-hidden="true">→</span></a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ STACK + WHY US ============ -->
<section class="sec sec-tight bc-why" id="why">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHY AMATCHLESS</span>
        <h2 class="h2">Proven platforms, built for you, <span class="hl-purple">supported after launch.</span></h2>
      </div>
      <p class="sec-aside">We pick the platform that fits the job and your budget: WordPress for content-led sites, WooCommerce or Shopify for stores, and custom code where off-the-shelf can't do it.</p>
    </div>
    <ul class="chips aa-tools reveal" aria-label="Platforms and tools we build with">
      <?php foreach ($stack as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?>
      <li class="aa-tools-more">+ custom APIs</li>
    </ul>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">A typical web build</p>
        <ul><?php foreach ($them as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul>
      </div>
      <div class="bc-col bc-us">
        <p class="bc-col-title">Amatchless</p>
        <ul><?php foreach ($us as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul>
      </div>
    </div>
  </div>
</section>

<!-- ============ PROCESS ============ -->
<section class="sec sec-ink" id="process">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#3DEBB0">HOW WE BUILD</span>
        <h2 class="h2">Five steps from <span style="color:#FF4F9A">idea</span> to a site that keeps working.</h2>
      </div>
      <p class="sec-aside">You see the plan, the timeline and the price before you commit to anything. The same team that builds your site supports it afterwards.</p>
    </div>
    <div class="step-grid cw-steps">
      <?php foreach ($steps as [$n, $c, $tag, $title, $text]) : ?>
      <div class="step reveal">
        <span class="step-num" style="color:<?php echo esc_attr($c); ?>"><?php echo esc_html($n); ?></span>
        <span class="step-tag"><?php echo esc_html($tag); ?></span>
        <h3><?php echo esc_html($title); ?></h3>
        <p><?php echo esc_html($text); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="btn-row reveal">
      <a class="btn btn-yellow btn-lg" href="#contact" data-cta="web-process">Start with a free web audit <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/section', 'testimonials', ['feature' => 'isola', 'first' => ['haliburton-forest']]); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_web_faqs(),
  'title' => 'Web development questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', [
  'service' => 'Custom software & web',
  'title'   => 'Get your free <span style="color:#FFE14D">web audit.</span>',
  'lede'    => "Send us your website, or tell us what you want to build. We'll check speed, mobile experience, SEO basics and how well the site turns visitors into customers, then tell you what to fix first or what a new build would take. We reply within 24 hours.",
  'book'    => false,
  'form'    => [
    'title'           => 'Request your free web audit',
    'msg_label'       => 'Your website, or what you want to build *',
    'msg_placeholder' => 'Your current site (if you have one), what it should do better, and any deadline or budget we should know about.',
    'submit'          => 'Get my free web audit',
    'note'            => 'Confidential. No spam. Free audit, no commitment.',
  ],
]); ?>

<?php get_footer(); ?>
