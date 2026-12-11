<?php
/**
 * /influencer-marketing/: the influencer marketing service page.
 * Structure borrows what the leading creator agencies do well (Obviously, Viral Nation, Socially Powerful): an outcome-led
 * promise, creators found and vetted on audience fit rather than follower count, creator tiers matched to the job
 * (awareness vs trust vs conversion), a clear campaign process, and reporting tied to sales. Plus the conversion basics:
 * one action repeated everywhere (a free influencer strategy call, via the form preset to this service), a typical-agency
 * comparison and objections answered in an FAQ. Only facts the owner has confirmed; the tier engagement rates are
 * HypeAuditor's published 2026 figures and are labelled with their source. No invented campaign numbers.
 * Service and FAQPage schema for this page are in inc/seo.php; the FAQ copy is amatchless_influencer_faqs().
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;
$cta  = 'Get a free influencer strategy call';

// What the free strategy call covers (hero card).
$call = [
  'Which platforms and creator sizes fit your goal',
  'A shortlist of creator profiles your buyers follow',
  'A realistic budget split: fees, product and ads',
  'How we would measure sales, not just likes',
];

// Confirmed proof points only.
$proof = [
  ['575K', 'Instagram audience of a creator brand whose social we run', '#FF4F9A'],
  ['4×',   'Return on Meta ad spend for a Shark Tank brand',            '#5B2EFF'],
  ['2',    'Shark Tank–featured brands we work with',                   '#0E9F6E'],
  ['3',    'Countries served: India, US &amp; Canada',                  '#FF7A1A'],
];

// Signs → what we do: [sign, fix, tone]
$pains = [
  ['You paid a big creator and saw a spike in likes, then nothing', 'Creators picked for buyers who match yours, not for follower count', 'yellow'],
  ['You cannot tell real followers from bought ones',                'Every creator vetted for fake followers, engagement and audience location', 'mint'],
  ['Sales from creator posts are a guess',                           'Unique links, codes and UTMs so every sale traces back to a creator', 'pink'],
  ['Creators post whatever they like, or miss the date',             'A clear brief, agreed timelines and approval before anything goes live', 'mint'],
  ['DMs, contracts and payments eat your team\'s week',              'We handle outreach, negotiation, contracts, product and payments', 'pink'],
  ['Great creator content disappears after 24 hours',                'Usage rights agreed up front, so the best posts run again as ads', 'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'discover' => '<circle cx="20" cy="20" r="12"/><path d="M29 29 L42 42"/><circle cx="20" cy="17" r="4"/><path d="M13 27 C14 22, 26 22, 27 27"/>',
  'strategy' => '<circle cx="24" cy="24" r="18"/><circle cx="24" cy="24" r="10"/><circle cx="24" cy="24" r="2.5"/><path d="M24 2 V10 M24 38 V46 M2 24 H10 M38 24 H46"/>',
  'brief'    => '<rect x="9" y="6" width="30" height="38" rx="5"/><path d="M18 4 H30 V10 H18 Z"/><path d="M16 20 H32 M16 28 H32 M16 36 H25"/>',
  'platform' => '<rect x="4" y="10" width="26" height="20" rx="5"/><path d="M15 16 L22 20 L15 24 Z"/><rect x="30" y="20" width="14" height="24" rx="4"/><path d="M35 39 H39"/><path d="M8 36 H24"/>',
  'tiers'    => '<circle cx="10" cy="34" r="5"/><circle cx="24" cy="28" r="7"/><circle cx="38" cy="20" r="9"/><path d="M4 44 H44"/>',
  'report'   => '<path d="M8 40 V30 M18 40 V24 M28 40 V18 M38 40 V12"/><path d="M6 20 L18 12 L26 15 L40 4"/><path d="M33 4 H40 V11"/>',
];

// Services: [group, icon, title, text]
$services = [
  ['understand', 'discover', 'Influencer Discovery &amp; Vetting', 'Creators found by who follows them, not how many. We check audience location, age, fake followers, engagement quality and past brand work before anyone is shortlisted.'],
  ['understand', 'strategy', 'Campaign Strategy',                  'One business goal per campaign, whether launch, awareness, sales or app installs, with the right creator mix, budget split and success measures agreed before outreach starts.'],
  ['build',      'brief',    'Content Briefing &amp; Coordination', 'Briefs that give creators the key message and the must-dos, then room to sound like themselves. We run outreach, contracts, product shipping, approvals, payments and ASCI disclosure.'],
  ['build',      'platform', 'Instagram, YouTube &amp; LinkedIn',  'Reels and stories on Instagram, integrations and Shorts on YouTube, and founder and expert voices on LinkedIn, plus newer platforms when your buyers are already there.'],
  ['grow',       'tiers',    'Micro vs Macro Strategy',            'Nano and micro creators for trust and sales, bigger names for reach when a launch needs it. We set the mix by goal and budget, not by who has the most followers.'],
  ['grow',       'report',   'Performance Reporting',              'Clicks, codes, sales and cost per result for every creator, alongside reach and engagement, with a clear call on who to book again and which posts to put ad spend behind.'],
];
$groups = ['understand' => 'FIND &amp; PLAN', 'build' => 'BRIEF &amp; RUN', 'grow' => 'SCALE &amp; MEASURE'];

// Platforms: [name, colour, what it is best for, what we do]
$platforms = [
  ['Instagram', '#FF4F9A', 'Discovery, D2C and lifestyle',  ['Reels, stories and collab posts with creators', 'Swipe-up links and codes tracked to sales', 'Best posts reused as partnership ads']],
  ['YouTube',   '#FF7A1A', 'Considered purchases',           ['Dedicated reviews and integrations in long videos', 'Shorts for reach around a launch', 'Videos that keep bringing views from search']],
  ['LinkedIn',  '#5B2EFF', 'B2B, SaaS and hiring',           ['Founders, experts and niche voices in your industry', 'Thought-leadership posts and live sessions', 'Employee and partner advocacy']],
  ['Emerging',  '#0E9F6E', 'Early reach at lower cost',      ['Threads and regional-language creators', 'Tested on a small budget first', 'Scaled only once the numbers hold up']],
];

// Creator tiers: [name, colour, followers, what they are good at, when we use them]
$tiers = [
  ['Nano &amp; micro', '#3DEBB0', '1K to 100K followers', 'Close-knit audiences that trust their recommendations, at fees most brands can test with.', 'Sales, reviews, local reach and content you can reuse as ads'],
  ['Mid-tier',         '#FFE14D', '100K to 500K followers', 'Enough reach to move a launch, with an audience that still feels personal.', 'Launches, category awareness and always-on programmes'],
  ['Macro &amp; mega', '#FF4F9A', '500K+ followers',       'Fast, wide reach and a name people recognise, at a much higher cost per result.', 'Big moments, brand awareness and credibility'],
];

// Typical agency vs Amatchless
$them = [
  'Creators picked from a database by follower count',
  'Reports on reach, likes and impressions only',
  'One big name and the whole budget gone in a post',
  'Creator content that disappears after it is posted',
  'Influencers, ads and social run by different teams',
];
$us = [
  'Creators vetted on audience fit, real followers and past results',
  'Reports on clicks, codes, sales and cost per result',
  'A creator mix you can test small and scale',
  'Usage rights agreed so the best content runs as ads',
  'One team for creators, Meta ads and your own social',
];

// How we work: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'STRATEGY', 'Goal &amp; plan',       'A free call to agree the goal, the platforms, the creator mix, the budget and how success will be measured.'],
  ['02', '#E0307F', 'TALENT',   'Find &amp; vet',        'We shortlist creators, check their audiences and history, and you approve every name before outreach.'],
  ['03', '#FF7A1A', 'BRIEF',    'Brief &amp; contract',  'Fees, deliverables, dates, usage rights and disclosure agreed in writing, with a brief each creator can work from.'],
  ['04', '#0E9F6E', 'EXECUTE',  'Run the campaign',      'Products shipped, drafts approved, posts live on time, and the best performers boosted with ad spend.'],
  ['05', '#3DEBB0', 'MEASURE',  'Report &amp; rebook',   'Sales, cost per result and lessons for each creator, then we rebook the ones who worked and drop the ones who did not.'],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head sm-head im-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FFE14D"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>INFLUENCER MARKETING</span>
      <h1 class="h1 rise d1 bc-h1">Influencer marketing that sells, <span class="hl-purple">not just trends.</span></h1>
      <p class="hero-lede rise d2">An influencer marketing agency in India for brands that want sales and real awareness from creators. We find and vet the right Instagram, YouTube and LinkedIn creators, brief them, run the campaign and report on the clicks, codes and sales each one brings.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" href="#contact" data-cta="influencer-hero"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </div>
      <p class="bc-micro rise d4"><span>Free, no commitment</span><span>You approve every creator</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan sm-card im-card pop d4">
      <figcaption class="ch-caption">Your free strategy call covers</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#FF4F9A" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">FREE!</text></svg>
      <img class="ct-kim" src="<?php echo esc_url($team . 'blossom.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Blossom, our creative lead, planning a creator campaign">
      <ul class="ch-built bc-deliver">
        <?php foreach ($call as $d) : ?><li><?php echo esc_html($d); ?></li><?php endforeach; ?>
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
        <h2 class="h2">Six signs you need an <span class="mark-yellow">influencer marketing partner.</span></h2>
      </div>
      <p class="sec-aside">Most brands have tried a creator or two. Few know which ones actually sold anything. Here is where influencer marketing usually goes wrong.</p>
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

<!-- ============ SERVICES ============ -->
<section class="sec sx" id="influencer-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHAT'S INCLUDED</span>
        <h2 class="h2">Influencer campaigns, <span class="mark-yellow">managed</span> from shortlist to sales.</h2>
      </div>
      <p class="sec-aside">You approve the plan and every creator. We do the searching, vetting, negotiating, chasing and reporting, and answer for the results.</p>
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

      <aside class="sx-card sx-cta reveal">
        <span class="sx-tag">NOT SURE WHERE TO START?</span>
        <h3>Book a free strategy call. We'll tell you which creators, which platforms and what budget make sense for your goal.</h3>
        <a class="btn btn-yellow" href="#contact" data-cta="influencer-services"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ MICRO VS MEGA ============ -->
<section class="sec sec-ink sg-shift im-tiers" id="micro-influencers">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#3DEBB0">MICRO VS MEGA</span>
        <h2 class="h2">Why micro-influencers often <span style="color:#FFE14D">outperform mega-influencers.</span></h2>
      </div>
      <p class="sec-aside">Bigger audiences are not more engaged ones. As follower counts grow, the share of people who like, comment and act falls, while the fee keeps rising.</p>
    </div>
    <ul class="sg-stats reveal" aria-label="Instagram engagement rate by creator size">
      <li class="sg-stat"><span class="sg-stat-v">1.78%</span><span class="sg-stat-l">Average Instagram engagement for nano creators (1K to 10K followers)</span><span class="sg-src">Source: HypeAuditor, State of Influencer Marketing 2026</span></li>
      <li class="sg-stat"><span class="sg-stat-v">0.54%</span><span class="sg-stat-l">For micro creators (10K to 50K followers)</span><span class="sg-src">Source: HypeAuditor, State of Influencer Marketing 2026</span></li>
      <li class="sg-stat"><span class="sg-stat-v">0.33%</span><span class="sg-stat-l">For mega creators (over 1 million followers)</span><span class="sg-src">Source: HypeAuditor, State of Influencer Marketing 2026</span></li>
    </ul>
    <div class="sg-engines">
      <?php foreach ($tiers as [$name, $c, $size, $good, $use]) : ?>
      <article class="sg-engine reveal" style="--c:<?php echo esc_attr($c); ?>">
        <span class="sg-key"><?php echo $name; // static, contains &amp; ?></span>
        <h3><?php echo esc_html($size); ?></h3>
        <p><?php echo esc_html($good); ?></p>
        <dl class="sg-dl">
          <dt>We use them for</dt>
          <dd><?php echo esc_html($use); ?></dd>
        </dl>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="sg-note reveal">So for most brands we start with a group of well-matched micro creators, find out who actually drives sales, put ad spend behind their best posts and rebook them. A bigger name comes in when a launch needs reach fast, not by default.</p>
  </div>
</section>

<!-- ============ PLATFORMS ============ -->
<section class="sec sec-tight" id="platforms">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#E0307F">PLATFORMS</span>
        <h2 class="h2">Instagram, YouTube and LinkedIn creators, each used for <span class="hl-purple">what it does best.</span></h2>
      </div>
      <p class="sec-aside">A YouTube review and an Instagram reel do different jobs. We pick the platforms your buyers use and plan creator content native to each.</p>
    </div>
    <div class="sm-plat">
      <?php foreach ($platforms as [$name, $c, $for, $items]) : ?>
      <article class="sm-plat-card reveal" style="--c:<?php echo esc_attr($c); ?>">
        <h3><?php echo esc_html($name); ?> <span class="sm-plat-for"><?php echo esc_html($for); ?></span></h3>
        <ul><?php foreach ($items as $it) : ?><li><?php echo esc_html($it); ?></li><?php endforeach; ?></ul>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="sec sec-yellow bc-why" id="why">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHY AMATCHLESS</span>
        <h2 class="h2">We work inside a <span class="hl-purple">575K-follower creator brand.</span> We know both sides.</h2>
      </div>
      <p class="sec-aside">We run the social for creator Saanya Khatter's label, Isola, day to day, and Meta ads that return 4× for a Shark Tank brand. So we brief creators the way creators like to work, and measure them the way a performance team would.</p>
    </div>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">A typical influencer agency</p>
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
        <h2 class="h2">Strategy, talent, brief, execute, <span style="color:#FF4F9A">measure.</span></h2>
      </div>
      <p class="sec-aside">You approve the plan, every creator and every post before it goes live. After each campaign you get a report on what it sold and what we would change.</p>
    </div>
    <div class="step-grid im-steps">
      <?php foreach ($steps as [$n, $c, $tag, $title, $text]) : ?>
      <div class="step reveal">
        <span class="step-num" style="color:<?php echo esc_attr($c); ?>"><?php echo esc_html($n); ?></span>
        <span class="step-tag"><?php echo esc_html($tag); ?></span>
        <h3><?php echo $title; // static, contains &amp; ?></h3>
        <p><?php echo esc_html($text); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="btn-row reveal">
      <a class="btn btn-yellow btn-lg" href="#contact" data-cta="influencer-process"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/section', 'testimonials', ['only' => ['isola', 'baileys-blossoms']]); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_influencer_faqs(),
  'title' => 'Influencer marketing questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', [
  'service' => 'Influencer marketing',
  'form'    => [
    'title'           => 'Get your free influencer strategy call',
    'msg_label'       => 'Your brand and goal *',
    'msg_placeholder' => 'Your brand or Instagram handle, what you sell, and what you want creators to do: launch, awareness or sales',
    'submit'          => 'Book my free strategy call',
    'note'            => 'Confidential. No spam. A real person replies within 24 hours to set up the call.',
  ],
  'title'   => 'Get a free <span style="color:#FFE14D">influencer strategy call.</span>',
  'lede'    => 'Tell us your brand, your audience and what you want creators to do for the business. On a free 30-minute call we will suggest the platforms, the creator mix and a budget, and how we would measure the sales. No obligation.',
  'book'    => false,
]); ?>

<?php get_footer(); ?>
