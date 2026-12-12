<?php
/**
 * /business-consultancy/: the business consultancy service page.
 * Structure follows what the big strategy firms do well (outcome-led headline, named sub-services, a clear method,
 * client proof), with the conversion basics they skip: one primary action repeated (book a call), a form preset to
 * this service, objections answered in an FAQ, and only facts the owner has confirmed.
 * FAQ, Service and Breadcrumb schema for this page are in inc/seo.php; the FAQ copy is amatchless_consultancy_faqs().
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;

// What the client walks away with (hero card).
$deliverables = [
  'A health check of operations, sales, marketing and tech',
  'Your biggest bottlenecks and where money leaks',
  'A 12-month plan ranked by impact, with owners',
  'The KPIs we agree to measure it by',
];

// Confirmed proof points only (same facts as the home page).
$proof = [
  ['4×',    'Return on ad spend delivered for a client', '#FF4F9A'],
  ['2',     'Shark Tank–featured brands we work with',   '#5B2EFF'],
  ['₹100 Cr', 'Company among our clients',               '#0E9F6E'],
  ['3',     'Countries served: India, US &amp; Canada',  '#FF7A1A'],
];

// Pain → fix cards: [pain, fix, tone]
$pains = [
  ['Growth has stalled and nobody can say why',      'A full business diagnostic',                 'yellow'],
  ['Every decision still runs through the founder',   'Clear roles, processes and delegation',      'mint'],
  ['Costs keep rising faster than revenue',           'Cost and process optimisation',              'pink'],
  ['The plan lives in your head, not on paper',       'A written 12-month strategy with owners',    'mint'],
  ['Marketing spend with no clear return',            'A go-to-market and channel strategy',        'pink'],
  ['Too many tools, vendors and spreadsheets',        'A technology roadmap that joins it up',      'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'strategy'   => '<circle cx="24" cy="24" r="18"/><circle cx="24" cy="24" r="10"/><circle cx="24" cy="24" r="2.5"/><path d="M24 24 L40 8 M34 8 H40 V14"/>',
  'diagnostic' => '<circle cx="20" cy="20" r="12"/><path d="M29 29 L42 42"/><path d="M14 22 L18 17 L22 20 L27 14"/>',
  'process'    => '<path d="M38 18 A15 15 0 0 0 10 16"/><path d="M10 8 V16 H18"/><path d="M10 30 A15 15 0 0 0 38 32"/><path d="M38 40 V32 H30"/><path d="M26 15 L20 25 H28 L22 34"/>',
  'tech'       => '<rect x="5" y="8" width="38" height="32" rx="5"/><path d="M5 16 H43"/><path d="M19 23 L14 28 L19 33 M29 23 L34 28 L29 33"/>',
  'growth'     => '<path d="M8 40 V30 M18 40 V24 M28 40 V18 M38 40 V12"/><path d="M6 20 L18 12 L26 15 L40 4"/><path d="M33 4 H40 V11"/>',
  'gtm'        => '<path d="M6 19 V29 H13 L30 38 V10 L13 19 Z"/><path d="M13 29 L16 41 H21 L19 30"/><path d="M36 17 Q40 24 36 31 M41 13 Q47 24 41 35"/>',
];

// Consulting services: [group, icon, title, text]
$services = [
  ['understand', 'strategy',   'Strategic Planning',                    'Where you are, where you want to be in one to three years, and the priorities, budgets and owners to get there.'],
  ['understand', 'diagnostic', 'Business Diagnostic &amp; Audit',       'A close look at operations, finance, sales and marketing to find where time and money leak, before anything is recommended.'],
  ['build',      'process',    'Process Optimisation',                  'We map how work really flows, remove bottlenecks and standardise what should run the same way every time.'],
  ['build',      'tech',       'Digital Transformation Roadmap',        'Which software, AI and automation to adopt, in what order, and what each one should pay back.'],
  ['grow',       'growth',     'Growth Advisory',                       'New markets, products, pricing and sales strategy, tested against your numbers before you commit money to them.'],
  ['grow',       'gtm',        'Go-to-Market &amp; Marketing Strategy', 'Positioning, channels and budgets for a launch or the next stage of growth, so every rupee of spend has a job and a target.'],
];
$groups = ['understand' => 'STRATEGY', 'build' => 'OPERATIONS', 'grow' => 'GROWTH'];

// Typical consultancy vs Amatchless
$them = [
  'Weeks of interviews before you hear anything useful',
  'A long slide deck, then they leave',
  'Frameworks built for corporations',
  'You hire other vendors to carry out the plan',
  'Success is the report being delivered',
];
$us = [
  'Sharp questions and first ideas on the very first call',
  'A short plan ranked by impact on revenue and efficiency',
  'Advice sized for founders and growing companies',
  'One team that builds the software, automation and marketing',
  'Success is the KPIs we agree with you up front',
];

// How an engagement runs: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'DIAGNOSE', 'Listen and audit', 'Interviews, numbers and a look at how work really gets done. We find the pain points before suggesting anything.'],
  ['02', '#E0307F', 'PLAN',     'Prioritise',       'A clear strategy and roadmap: what to fix, build and market first, ranked by its impact on revenue and efficiency.'],
  ['03', '#0E9F6E', 'EXECUTE',  'Build it with you', 'Our team implements alongside yours: processes, software, AI, automation and campaigns, all to one plan.'],
  ['04', '#FF7A1A', 'MEASURE',  'Review and refine', 'We track the KPIs agreed at the start, review progress with you and double down on what works.'],
];

// Who it's for: [title, text, chips]
$who = [
  ['Founders &amp; owner-led businesses', 'You built it on instinct and hard work. Now you need systems, a team that runs without you, and a plan everyone can follow.', ['Delegation', 'Systems', 'Strategy']],
  ['Growing SMEs', 'Revenue is up but so are costs, tools and confusion. We find the leaks and set up the processes that let you scale profitably.', ['Efficiency', 'Cost control', 'Scale']],
  ['D2C brands &amp; startups', 'Launching, raising or entering a new market. Get go-to-market, pricing and growth plans tested against real numbers.', ['Go-to-market', 'Pricing', 'Growth']],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head bc-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>BUSINESS CONSULTANCY</span>
      <h1 class="h1 rise d1 bc-h1">Business consultancy that doesn't stop at <span class="hl-purple">advice.</span></h1>
      <p class="hero-lede rise d2">Business consultants for founders and growing companies: strategic planning, process optimisation and growth advisory. We find what's holding your business back, give you a clear plan, then help you build it with one team for software, AI and marketing.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" <?php echo amatchless_calendly_attrs(); ?> data-cta="consultancy-hero">Book a free strategy call <span aria-hidden="true">↗</span></a>
        <a class="btn btn-white btn-lg" href="#contact">Get a written plan →</a>
      </div>
      <p class="bc-micro rise d4"><span>30 minutes</span><span>Zero commitment</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan pop d4">
      <figcaption class="ch-caption">What you walk away with</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#FF4F9A" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">PLAN!</text></svg>
      <img class="ct-kim bc-bravo" src="<?php echo esc_url($team . 'bravo.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Bravo, our Sales Director, holding out a plan">
      <ul class="ch-built bc-deliver">
        <?php foreach ($deliverables as $d) : ?><li><?php echo esc_html($d); ?></li><?php endforeach; ?>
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

<!-- ============ PAIN → FIX ============ -->
<section class="sec pain-sec" id="signs">
  <div class="blob pain-blob" aria-hidden="true"></div>
  <svg class="spin hide-sm pain-star" aria-hidden="true" width="96" height="96" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#FF4F9A">SOUND FAMILIAR?</span>
        <h2 class="h2">Six signs your business needs a <span class="mark-yellow">business consultant.</span></h2>
      </div>
      <p class="sec-aside">Most growing companies hit the same walls. A good consultant spots them early, puts a number on what they cost you and shows the way through.</p>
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

<!-- ============ CONSULTING SERVICES ============ -->
<section class="sec sx" id="consulting-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">OUR CONSULTING SERVICES</span>
        <h2 class="h2">Business consulting services, from <span class="mark-yellow">strategy</span> to execution.</h2>
      </div>
      <p class="sec-aside">Pick one area or bring us the whole business. Every engagement starts with understanding how you work today.</p>
    </div>

    <div class="sx-grid bc-grid">
      <?php foreach ($services as $i => [$grp, $icon, $title, $text]) : ?>
      <article class="sx-card sx-<?php echo $grp; ?> reveal">
        <span class="sx-num" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
        <span class="sx-icon" aria-hidden="true"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><?php echo $ic[$icon]; ?></svg></span>
        <div class="sx-body">
          <span class="sx-tag"><?php echo $groups[$grp]; ?></span>
          <h3><?php echo $title; ?></h3>
          <p><?php echo esc_html($text); ?></p>
        </div>
      </article>
      <?php endforeach; ?>

      <aside class="sx-card sx-cta bc-cta-card reveal">
        <span class="sx-tag">NOT SURE WHERE TO START?</span>
        <h3>Most clients start with a business diagnostic. Tell us what's slowing you down and we'll point to the first move.</h3>
        <a class="btn btn-yellow" <?php echo amatchless_calendly_attrs(); ?> data-cta="consultancy-services">Book a free strategy call <span aria-hidden="true">↗</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="sec sec-tight bc-why" id="why">
  <div class="sec-in">
    <div class="sec-head reveal">
      <span class="label" style="color:#5B2EFF">WHY AMATCHLESS</span>
      <h2 class="h2">Most consultants hand you a report. We help you <span class="hl-purple">build it.</span></h2>
    </div>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">A typical consultancy</p>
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
        <span class="label" style="color:#3DEBB0">HOW BUSINESS CONSULTING WORKS WITH US</span>
        <h2 class="h2">Four steps from <span style="color:#FF4F9A">pain points</span> to measurable results.</h2>
      </div>
      <p class="sec-aside">You see the plan and the price before you commit to anything. After that, one team owns the result with you.</p>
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
      <a class="btn btn-yellow btn-lg" <?php echo amatchless_calendly_attrs(); ?> data-cta="consultancy-process">Start with a free strategy call <span aria-hidden="true">↗</span></a>
    </div>
  </div>
</section>

<!-- ============ WHO IT'S FOR ============ -->
<section class="sec sec-yellow" id="who">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHO WE ADVISE</span>
        <h2 class="h2">Consulting for founders and growing businesses, not just corporations.</h2>
      </div>
      <p class="sec-aside">Big-firm thinking without the big-firm overhead. You work directly with senior people, in India, the US and Canada.</p>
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

<?php get_template_part('template-parts/section', 'testimonials'); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_consultancy_faqs(),
  'title' => 'Business consultancy questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', ['service' => 'Business consultancy']); ?>

<?php get_footer(); ?>
