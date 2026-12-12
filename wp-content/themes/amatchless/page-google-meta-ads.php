<?php
/**
 * /google-meta-ads/: the Google Ads and Meta Ads (PPC) service page.
 * Structure follows what the leading PPC agencies do well (KlientBoost, Disruptive Advertising, Single Grain, Tinuiti,
 * WordStream): an outcome-led headline about return, not clicks; proof up front; named campaign types; a clear
 * "why us" comparison; and one free, low-risk offer (the ads audit) repeated as the only call to action.
 * Every CTA scrolls to the enquiry form, which is preset to "Ads management (Google & Meta)".
 * Only facts the owner has confirmed are used as proof (4× ROAS is Bailey's Blossoms on Meta ads).
 * FAQ and Service schema for this page are in inc/seo.php (amatchless_service_page_schema); the FAQ copy is amatchless_ads_faqs() in functions.php.
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;
$cta  = 'Get a free ads audit';

// What the free audit covers (hero card).
$audit = [
  'Where your budget is wasted: search terms, placements, audiences',
  'Whether your tracking counts real sales and leads',
  'Your ads and landing pages, scored for conversion',
  'A ranked fix list and a realistic ROAS target',
];

// Confirmed proof points only (same facts as the home page).
$proof = [
  ['4×',      'Return on ad spend from Meta ads for a client', '#FF4F9A'],
  ['2',       'Shark Tank–featured brands we work with',       '#5B2EFF'],
  ['₹100 Cr', 'Company among our clients',                     '#0E9F6E'],
  ['3',       'Countries served: India, US &amp; Canada',      '#FF7A1A'],
];

// Signs you're wasting ad spend → what we do: [sign, fix, tone]
$pains = [
  ["You can't say what a sale or lead costs you",  'Conversion tracking that counts real revenue',    'yellow'],
  ["Clicks keep rising but sales don't",           'Search terms, audiences and placements cleaned up', 'mint'],
  ['Boosting posts and hoping for the best',       'Full-funnel Meta campaigns with a clear goal',     'pink'],
  ['The same ad creative has run for months',      'New creative tested every month',                  'mint'],
  ['Every ad sends people to your home page',      'Landing pages built for each campaign',            'pink'],
  ['Reports full of impressions and CTR',          'Reporting on ROAS, cost per lead and revenue',     'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'search'   => '<circle cx="20" cy="20" r="12"/><path d="M29 29 L42 42"/><path d="M14 20 H26"/>',
  'shopping' => '<path d="M6 8 H12 L17 32 H38 L42 15 H14"/><circle cx="19" cy="40" r="3"/><circle cx="35" cy="40" r="3"/>',
  'display'  => '<rect x="5" y="8" width="38" height="28" rx="5"/><path d="M17 42 H31 M24 36 V42"/><path d="M12 28 L19 20 L25 25 L36 15"/>',
  'youtube'  => '<rect x="4" y="10" width="40" height="28" rx="9"/><path d="M20 17 L31 24 L20 31 Z"/>',
  'meta'     => '<path d="M6 30 C6 18, 12 12, 17 12 C24 12, 28 34, 34 34 C39 34, 42 30, 42 24 C42 17, 38 12, 33 12 C26 12, 22 34, 14 34 C9 34, 6 32, 6 30 Z"/>',
  'retarget' => '<path d="M38 18 A15 15 0 0 0 10 16"/><path d="M10 8 V16 H18"/><path d="M10 30 A15 15 0 0 0 38 32"/><path d="M38 40 V32 H30"/><circle cx="24" cy="24" r="4"/>',
  'landing'  => '<rect x="6" y="6" width="36" height="36" rx="5"/><path d="M6 15 H42"/><path d="M13 23 H35 M13 29 H27"/><rect x="13" y="33" width="12" height="4" rx="2"/>',
];

// Campaign types: [group, icon, title, text]
$services = [
  ['google',  'search',   'Google Search Ads',                      'Show up the moment buyers search for what you sell. Tight keyword themes, negative keywords and ad copy written for intent, so you pay for buyers, not browsers.'],
  ['google',  'shopping', 'Google Shopping &amp; Performance Max',   'Your products with price and photo at the top of Google. Clean product feeds and campaigns split by margin, so the best sellers get the budget.'],
  ['google',  'display',  'Google Display Ads',                      'Banner and responsive ads across millions of sites and apps, aimed at audiences that match your customers, to build demand you can capture later.'],
  ['google',  'youtube',  'YouTube Ads',                             'Short video ads that introduce the brand and drive action, targeted by interest, search history and your own customer lists.'],
  ['meta',    'meta',     'Meta Ads (Facebook &amp; Instagram)',     'Feed, Reels and Stories campaigns built for sales and leads, with Pixel and Conversions API tracking and new creative tested every month.'],
  ['meta',    'retarget', 'Remarketing',                             'Bring back visitors, cart abandoners and past buyers on Google and Meta with the right message for where they stopped.'],
  ['convert', 'landing',  'Landing Page Optimisation',               'Fast, focused pages built for each campaign, then A/B tested, so more of the clicks you pay for turn into customers.'],
];
$groups = ['google' => 'GOOGLE ADS', 'meta' => 'META ADS', 'convert' => 'CONVERSION'];
$card   = ['google' => 'build', 'meta' => 'grow', 'convert' => 'understand']; // card colours: mint, pink, yellow

// The full funnel we own: [step, text]
$funnel = [
  ['Ads',          'Google and Meta campaigns aimed at buyers'],
  ['Landing page', 'Built for the ad, tested to convert'],
  ['Tracking',     'Pixel, Conversions API and Google tag'],
  ['Revenue',      'ROAS and cost per lead, reported monthly'],
];

// Typical ads agency vs Amatchless
$them = [
  'Manages the ad account and nothing else',
  'Sends your paid clicks to the home page',
  'Trusts whatever the platform reports',
  'Runs the same creative until it dies',
  'Reports clicks, impressions and CTR',
];
$us = [
  'Runs ads, landing pages and tracking as one system',
  'Builds a landing page for every campaign',
  'Checks conversions against your real sales and leads',
  'Tests new creative every month and scales the winners',
  'Reports ROAS, cost per lead and revenue in plain language',
];

// How we work: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'AUDIT',   'Free ads audit',      'We go through your accounts, tracking, creative and landing pages and show you where spend is leaking. No cost, no commitment.'],
  ['02', '#E0307F', 'BUILD',   'Fix the foundations', 'Tracking you can trust, a clean campaign structure, fresh creative and landing pages that match each ad.'],
  ['03', '#0E9F6E', 'LAUNCH',  'Launch and test',     'Campaigns go live on Google and Meta with clear tests on audiences, offers and creative, watched every week.'],
  ['04', '#FF7A1A', 'SCALE',   'Scale what pays back', 'Budget moves to the campaigns with the best return. You get a monthly report on ROAS, cost per lead and revenue.'],
];

// Who it's for: [title, text, chips]
$who = [
  ['D2C &amp; e-commerce brands', 'Sell more online at a profit. Shopping, Performance Max and Meta catalogue campaigns, tracked to the order.', ['ROAS', 'Shopping', 'Meta catalogue']],
  ['Local &amp; service businesses', 'Fill the calendar with real enquiries. Search ads for buying-intent keywords, lead forms and calls, tracked to the lead.', ['Leads', 'Search', 'Cost per lead']],
  ['Founders &amp; creators launching', 'Launch a product or brand with paid reach behind it. YouTube and Meta to build an audience, remarketing to convert it.', ['Launch', 'Video', 'Remarketing']],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head bc-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>PERFORMANCE MARKETING AGENCY</span>
      <h1 class="h1 rise d1 bc-h1 ads-h1">Google &amp; Meta ads that <span class="hl-purple">pay for themselves.</span></h1>
      <p class="hero-lede rise d2">We're a performance marketing agency: we plan, run and optimise Google Ads and Meta Ads for growing brands in India, the US and Canada, and we build the landing pages and tracking behind them. Every rupee is measured against sales and leads, not clicks. For one Shark Tank–featured brand, our Meta ads return 4× what they cost.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" href="#contact" data-cta="ads-hero"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </div>
      <p class="bc-micro rise d4"><span>Free, no commitment</span><span>Google &amp; Meta</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan ads-audit pop d4">
      <figcaption class="ch-caption">Your free ads audit covers</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#FF4F9A" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">4× ROAS</text></svg>
      <img class="ct-kim" src="<?php echo esc_url($team . 'dexter.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Dexter, our Director of Technology, who sets up the tracking">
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

<!-- ============ SIGNS YOU'RE WASTING SPEND ============ -->
<section class="sec pain-sec" id="signs">
  <div class="blob pain-blob" aria-hidden="true"></div>
  <svg class="spin hide-sm pain-star" aria-hidden="true" width="96" height="96" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#FF4F9A">SOUND FAMILIAR?</span>
        <h2 class="h2">Six signs you're <span class="mark-yellow">wasting ad spend.</span></h2>
      </div>
      <p class="sec-aside">Most ad accounts we audit leak money in the same places. Each one is fixable, and the free audit shows which ones apply to you.</p>
    </div>
    <div class="pain-grid">
      <?php foreach ($pains as $i => [$pain, $fix, $tone]) : ?>
      <div class="pain pain-<?php echo esc_attr($tone); ?> reveal">
        <div class="pain-top">
          <span class="pain-label">SIGN <?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
          <p class="pain-text"><?php echo esc_html($pain); ?></p>
        </div>
        <div class="pain-fix">
          <span class="pain-fix-label">WHAT WE DO</span>
          <p><?php echo esc_html($fix); ?></p>
          <span class="pain-arrow" aria-hidden="true">→</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CAMPAIGN TYPES ============ -->
<section class="sec sx" id="ads-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHAT WE MANAGE</span>
        <h2 class="h2">PPC management across <span class="mark-yellow">Google and Meta.</span></h2>
      </div>
      <p class="sec-aside">One channel or all of them. We put budget where your buyers are and move it to whatever returns the most.</p>
    </div>

    <div class="sx-grid bc-grid ads-grid">
      <?php foreach ($services as $i => [$grp, $icon, $title, $text]) : ?>
      <article class="sx-card sx-<?php echo $card[$grp]; ?> reveal">
        <span class="sx-num" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
        <span class="sx-icon" aria-hidden="true"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><?php echo $ic[$icon]; ?></svg></span>
        <div class="sx-body">
          <span class="sx-tag"><?php echo $groups[$grp]; ?></span>
          <h3><?php echo $title; ?></h3>
          <p><?php echo esc_html($text); ?></p>
        </div>
      </article>
      <?php endforeach; ?>

      <aside class="sx-card sx-cta reveal">
        <span class="sx-tag">NOT SURE WHERE TO START?</span>
        <h3>Send us your current ad accounts and we'll show you where the budget leaks and which channel to grow first.</h3>
        <a class="btn btn-yellow" href="#contact" data-cta="ads-services"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ HOW WE'RE DIFFERENT ============ -->
<section class="sec sec-tight bc-why" id="why">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">HOW WE'RE DIFFERENT</span>
        <h2 class="h2">Most agencies manage ads. We manage the <span class="hl-purple">whole path to the sale.</span></h2>
      </div>
      <p class="sec-aside">Great ads can't fix a slow landing page or broken tracking. We own all of it, so nothing falls between agencies.</p>
    </div>
    <ol class="ads-funnel reveal" aria-label="What we run for you">
      <?php foreach ($funnel as $i => [$t, $d]) : ?>
      <li><span class="ads-funnel-n"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span><b><?php echo esc_html($t); ?></b><span><?php echo esc_html($d); ?></span></li>
      <?php endforeach; ?>
    </ol>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">A typical ads agency</p>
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
        <span class="label" style="color:#3DEBB0">HOW WE WORK</span>
        <h2 class="h2">Four steps from <span style="color:#FF4F9A">wasted spend</span> to profitable growth.</h2>
      </div>
      <p class="sec-aside">You see the audit, the plan and the price before you commit to anything. After that, the same senior team runs your account.</p>
    </div>
    <div class="step-grid">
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
      <a class="btn btn-yellow btn-lg" href="#contact" data-cta="ads-process">Start with a free ads audit <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<!-- ============ WHO IT'S FOR ============ -->
<section class="sec sec-yellow" id="who">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHO WE RUN ADS FOR</span>
        <h2 class="h2">Paid advertising for brands that need ads to make money, not noise.</h2>
      </div>
      <p class="sec-aside">Whether you sell online, take bookings or are launching something new, the goal is the same: more revenue for every rupee spent.</p>
    </div>
    <div class="bc-aud">
      <?php foreach ($who as [$title, $text, $chips]) : ?>
      <article class="aud reveal">
        <h3><?php echo $title; // static, contains &amp; ?></h3>
        <p><?php echo esc_html($text); ?></p>
        <div class="chips"><?php foreach ($chips as $ch) : ?><span><?php echo esc_html($ch); ?></span><?php endforeach; ?></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/section', 'testimonials', ['feature' => 'baileys-blossoms', 'first' => ['moment']]); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_ads_faqs(),
  'title' => 'Google Ads and Meta Ads questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', [
  'service' => 'Ads management (Google & Meta)',
  'title'   => 'Get your free <span style="color:#FFE14D">ads audit.</span>',
  'lede'    => "Tell us your website, which platforms you advertise on and roughly what you spend each month. We'll review your accounts, tracking and landing pages and send back where the budget leaks and what to fix first. We reply within 24 hours.",
  'book'    => false,
  'form'    => [
    'title'           => 'Request your free ads audit',
    'msg_label'       => 'Where do you advertise today, and what do you spend? *',
    'msg_placeholder' => 'Your website, Google and/or Meta, rough monthly ad spend, and what you want more of (sales, leads, bookings).',
    'submit'          => 'Get my free ads audit',
    'note'            => 'Confidential. No spam. Free audit, no commitment.',
  ],
]); ?>

<?php get_footer(); ?>
