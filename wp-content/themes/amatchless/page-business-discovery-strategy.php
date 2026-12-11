<?php
/**
 * /business-discovery-strategy/: the business discovery and strategy service page.
 * Built from what the strategy and discovery leaders do well: a discovery kept separate from building (Thoughtworks),
 * strategy designed around real customers, not hype (IDEO), insight that ends in something you can act on (Deloitte
 * Digital), growth measured against the market (McKinsey). Sized for founders and growing companies, with one primary
 * action repeated throughout (book a free discovery call), a form preset to this service, objections answered in an
 * FAQ, and only facts the owner has confirmed (no durations, prices or results that aren't on the site already).
 * Service and FAQ schema for this page are in inc/seo.php; the FAQ copy is amatchless_discovery_faqs().
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;
$cta  = 'Book a free discovery call';

// What the client walks away with (hero card).
$takeaways = [
  'A strategic roadmap ranked by impact, with owners',
  'A go-to-market plan: who to target, what to say, where',
  'Your customers and competitors, mapped',
  'A digital maturity scorecard with quick wins',
];

// Confirmed proof points only (same facts as the home page).
$proof = [
  ['4×',      'Return on ad spend delivered for a client', '#FF4F9A'],
  ['2',       'Shark Tank–featured brands we work with',   '#5B2EFF'],
  ['₹100 Cr', 'Company among our clients',                 '#0E9F6E'],
  ['3',       'Countries served: India, US &amp; Canada',  '#FF7A1A'],
];

// Signs → fix cards: [sign, fix, tone]
$signs = [
  ['You\'re about to spend on a website, app or campaign without a plan behind it', 'A roadmap before the budget',               'yellow'],
  ['Growth has flattened and the team can\'t agree on why',                         'A diagnosis built on evidence, not opinion', 'mint'],
  ['Competitors are winning customers you should be winning',                       'Market and competitor analysis',              'pink'],
  ['You can\'t describe your ideal customer in one sentence',                       'Customer persona mapping',                    'mint'],
  ['You\'re launching a product, entering a new city or a new market',              'A go-to-market plan',                         'pink'],
  ['Your tools, data and channels grew up by accident',                             'A digital maturity audit',                    'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'model'    => '<rect x="6" y="6" width="15" height="15" rx="3"/><rect x="27" y="6" width="15" height="15" rx="3"/><rect x="6" y="27" width="15" height="15" rx="3"/><path d="M34.5 27 V42 M27 34.5 H42"/>',
  'market'   => '<circle cx="20" cy="20" r="12"/><path d="M29 29 L42 42"/><path d="M14 22 L18 17 L22 20 L27 14"/>',
  'persona'  => '<circle cx="17" cy="15" r="7"/><path d="M4 40 C4 30, 30 30, 30 40"/><circle cx="35" cy="18" r="5"/><path d="M32 30 C38 29, 44 32, 44 38"/>',
  'maturity' => '<path d="M6 34 A18 18 0 0 1 42 34"/><path d="M24 34 L33 22"/><circle cx="24" cy="34" r="3"/><path d="M10 40 H38"/>',
  'roadmap'  => '<path d="M8 40 C8 28, 22 32, 22 22 S36 16, 38 8"/><circle cx="8" cy="40" r="3"/><circle cx="22" cy="22" r="3"/><path d="M33 4 L41 4 L41 12"/>',
  'gtm'      => '<path d="M6 19 V29 H13 L30 38 V10 L13 19 Z"/><path d="M13 29 L16 41 H21 L19 30"/><path d="M36 17 Q40 24 36 31 M41 13 Q47 24 41 35"/>',
];

// What the engagement covers: [group, icon, title, text, what you get]
$services = [
  ['understand', 'model',    'Business Model Review',          'How you make money today: revenue streams, pricing, margins, costs and the unit economics behind them, with the levers that move profit most.', 'A one-page business model and its biggest levers'],
  ['understand', 'market',   'Market &amp; Competitor Analysis', 'Where your market is heading, who you really compete with, and how they are positioned, priced and found online, including in AI answers.', 'A competitor map and the gaps you can own'],
  ['understand', 'persona',  'Customer Persona Mapping',       'Interviews, reviews, search and sales data to learn who buys from you, why they choose you and what stops the rest.', 'Buyer personas and the path from first search to sale'],
  ['build',      'maturity', 'Digital Maturity Audit',         'Your website, analytics, CRM, automation, ads and social, scored against where a business your size should be.', 'A scorecard with quick wins and priority gaps'],
  ['grow',       'roadmap',  'Strategic Roadmap',              'Every recommendation weighed against your numbers, ranked by impact and effort, with an owner, a budget and a KPI for each.', 'A 12-month roadmap your team can act on'],
  ['grow',       'gtm',      'Go-to-Market Plan',              'Positioning, messaging, pricing, channels and launch order for a new product, market or growth push, in India or abroad.', 'Positioning, channels and a launch sequence'],
];
$groups = ['understand' => 'DISCOVER', 'build' => 'ANALYSE', 'grow' => 'STRATEGY'];

// Jumping straight in vs discovery first
$them = [
  'Budget goes to the loudest idea in the room',
  'The website or campaign is built on guesses about the customer',
  'Competitors get studied after the launch, not before',
  'Each vendor optimises their own piece',
  'Success means "it went live"',
];
$us = [
  'Budget goes where the numbers say it pays back',
  'Built on what real customers told us',
  'Gaps in the market found before you spend',
  'One roadmap ties operations, software and marketing together',
  'Success is the KPIs written into the roadmap',
];

// How the engagement runs: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'DISCOVER',  'Listen and gather',     'A kickoff with you, then interviews with your team and customers, your numbers, and access to your website, analytics and ad accounts.'],
  ['02', '#E0307F', 'ANALYSE',   'Find the gaps',         'Business model, market, competitors, customers and digital maturity studied side by side, so the real constraints show up.'],
  ['03', '#0E9F6E', 'STRATEGISE', 'Build the roadmap',    'Options tested against your numbers, ranked by impact and effort, and reviewed with you before anything is final.'],
  ['04', '#FF7A1A', 'HAND OVER', 'Walk through and act',  'A working session on the roadmap and go-to-market plan, with documents you keep. Your team runs it, or we build it with you.'],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head bc-head bd-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#5B2EFF"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>BUSINESS DISCOVERY &amp; STRATEGY</span>
      <h1 class="h1 rise d1 bc-h1 bd-h1">Know exactly where to take your business <span class="hl-purple">next.</span></h1>
      <p class="hero-lede rise d2">Business strategy consulting in India, the US and Canada for founders and growing companies. We study your business model, market, competitors and customers, score your digital maturity, and hand you a strategic roadmap and go-to-market plan your team can act on, before you spend a rupee on building or marketing.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" <?php echo amatchless_calendly_attrs(); ?> data-cta="discovery-hero"><?php echo esc_html($cta); ?> <span aria-hidden="true">↗</span></a>
      </div>
      <p class="bc-micro rise d4"><span>30 minutes</span><span>Zero commitment</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan bd-plan pop d4">
      <figcaption class="ch-caption">What you walk away with</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#3DEBB0" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">MAP!</text></svg>
      <img class="ct-kim bc-bravo" src="<?php echo esc_url($team . 'kim.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Kim, our Client Head">
      <ul class="ch-built bc-deliver">
        <?php foreach ($takeaways as $d) : ?><li><?php echo esc_html($d); ?></li><?php endforeach; ?>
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
        <h2 class="h2">Six signs you need a <span class="mark-yellow">discovery &amp; strategy</span> engagement.</h2>
      </div>
      <p class="sec-aside">Most expensive mistakes start with skipping the thinking. Discovery costs far less than a year of building or marketing the wrong thing.</p>
    </div>
    <div class="pain-grid">
      <?php foreach ($signs as $i => [$sign, $fix, $tone]) : ?>
      <div class="pain pain-<?php echo esc_attr($tone); ?> reveal">
        <div class="pain-top">
          <span class="pain-label">SIGN <?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
          <p class="pain-text"><?php echo esc_html($sign); ?></p>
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

<!-- ============ WHAT'S INCLUDED ============ -->
<section class="sec sx" id="discovery-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">BUSINESS DISCOVERY SERVICES</span>
        <h2 class="h2">Business discovery services that end in one <span class="mark-yellow">strategic roadmap.</span></h2>
      </div>
      <p class="sec-aside">Take the full engagement or the parts you need. Every piece ends in something you keep and can act on, not a slide that gathers dust.</p>
    </div>

    <div class="sx-grid bc-grid">
      <?php foreach ($services as $i => [$grp, $icon, $title, $text, $out]) : ?>
      <article class="sx-card sx-<?php echo $grp; ?> reveal">
        <span class="sx-num" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
        <span class="sx-icon" aria-hidden="true"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><?php echo $ic[$icon]; ?></svg></span>
        <div class="sx-body">
          <span class="sx-tag"><?php echo $groups[$grp]; ?></span>
          <h3><?php echo $title; // static, contains &amp; ?></h3>
          <p><?php echo esc_html($text); ?></p>
          <p class="bd-out"><b>You get</b><?php echo esc_html($out); ?></p>
        </div>
      </article>
      <?php endforeach; ?>

      <aside class="sx-card sx-cta bc-cta-card reveal">
        <span class="sx-tag">NOT SURE WHAT YOU NEED?</span>
        <h3>Tell us the decision you're facing. On the call we'll say which parts of discovery would answer it, and which you can skip.</h3>
        <a class="btn btn-yellow" <?php echo amatchless_calendly_attrs(); ?> data-cta="discovery-services"><?php echo esc_html($cta); ?> <span aria-hidden="true">↗</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ WHY DISCOVERY FIRST ============ -->
<section class="sec sec-tight bc-why" id="why">
  <div class="sec-in">
    <div class="sec-head reveal">
      <span class="label" style="color:#5B2EFF">WHY DISCOVERY FIRST</span>
      <h2 class="h2">Plan it once, properly. Then <span class="hl-purple">build with confidence.</span></h2>
    </div>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">Jumping straight in</p>
        <ul><?php foreach ($them as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul>
      </div>
      <div class="bc-col bc-us">
        <p class="bc-col-title">Discovery first, with Amatchless</p>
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
        <span class="label" style="color:#3DEBB0">HOW THE ENGAGEMENT WORKS</span>
        <h2 class="h2">From <span style="color:#FF4F9A">discovery</span> to a roadmap in your hands.</h2>
      </div>
      <p class="sec-aside">Scope, timeline and price agreed before we start. You see findings as they come in, not only at the end.</p>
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
      <a class="btn btn-yellow btn-lg" <?php echo amatchless_calendly_attrs(); ?> data-cta="discovery-process"><?php echo esc_html($cta); ?> <span aria-hidden="true">↗</span></a>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/section', 'testimonials', ['feature' => 'moment', 'first' => ['aleuco', 'isola']]); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_discovery_faqs(),
  'title' => 'Business discovery and strategy questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', [
  'service' => 'Business discovery & strategy',
  'cta'     => $cta,
  'cta_id'  => 'discovery-contact',
  'title'   => 'Get a roadmap you can <span style="color:#FFE14D">act on.</span>',
  'lede'    => 'Tell us where the business is today and the decision you\'re facing. Pick a 30-minute slot for a free discovery call, or send a message and we\'ll reply within 24 hours.',
  'form'    => [
    'msg_label'       => 'What decision are you facing? *',
    'msg_placeholder' => 'A launch, a new market, stalled growth, a big build... where are you today and where do you want to be?',
  ],
]); ?>

<?php get_footer(); ?>
