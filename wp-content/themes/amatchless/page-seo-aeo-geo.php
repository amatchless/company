<?php
/**
 * /seo-aeo-geo/: the SEO, AEO and GEO service page.
 * Built from what the leading search agencies do well (an outcome-led headline, named sub-services, a plain
 * explanation of answer and generative engine optimisation, a clear method, client proof), with the conversion
 * basics many skip: one action repeated everywhere (get a free SEO audit), a form preset to this service,
 * objections answered in an FAQ, and only facts the owner has confirmed. Market figures carry their source.
 * FAQ and Service schema for this page are in inc/seo.php; the FAQ copy is amatchless_seo_faqs().
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;
$cta  = 'Get a free SEO audit';

// What the free audit covers (hero card).
$audit = [
  'Where you rank on Google and Maps against your top competitors',
  'Whether ChatGPT, Gemini and AI Overviews mention you',
  'The technical issues holding your pages back',
  'The first fixes to make, ranked by impact',
];

// Confirmed proof points only (same facts as the rest of the site).
$proof = [
  ['2',       'Shark Tank–featured brands we work with',  '#5B2EFF'],
  ['₹100 Cr', 'Company among our clients',                '#0E9F6E'],
  ['3',       'Countries served: India, US &amp; Canada', '#FF7A1A'],
  ['5★',      'Rating in every client testimonial',       '#FF4F9A'],
];

// Pain → fix cards: [pain, fix, tone]
$pains = [
  ['Competitors outrank you for the searches you should own', 'A keyword and competitor gap plan',              'yellow'],
  ['Traffic is falling even though rankings look the same',   'AEO for AI Overviews and zero-click searches',   'mint'],
  ['ChatGPT and Gemini recommend your competitors, not you',  'GEO: get your brand named and cited by AI',      'pink'],
  ['You don\'t show up for "near me" searches on Maps',       'Local SEO and your Google Business Profile',     'mint'],
  ['Pages are slow, or Google isn\'t indexing them',          'A technical SEO audit and fixes',                'pink'],
  ['You publish blog posts that nobody finds',                'Content mapped to the questions buyers ask',     'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'technical' => '<rect x="5" y="8" width="38" height="32" rx="5"/><path d="M5 16 H43"/><path d="M19 23 L14 28 L19 33 M29 23 L34 28 L29 33"/>',
  'onpage'    => '<path d="M12 4 H30 L38 12 V44 H12 Z"/><path d="M30 4 V12 H38"/><path d="M18 22 H32 M18 29 H32 M18 36 H26"/>',
  'local'     => '<path d="M24 44 C24 44 10 30 10 19 A14 14 0 0 1 38 19 C38 30 24 44 24 44 Z"/><circle cx="24" cy="19" r="5"/>',
  'aeo'       => '<path d="M6 10 H42 V32 H26 L16 40 V32 H6 Z"/><path d="M19 18 A5 5 0 1 1 25 23 V25"/><circle cx="25" cy="28.5" r=".8"/>',
  'geo'       => '<path d="M20 6 L23 17 L34 20 L23 23 L20 34 L17 23 L6 20 L17 17 Z"/><path d="M37 30 L38.5 35.5 L44 37 L38.5 38.5 L37 44 L35.5 38.5 L30 37 L35.5 35.5 Z"/>',
  'links'     => '<path d="M20 28 L28 20"/><path d="M22 14 L27 9 A8 8 0 0 1 39 21 L34 26"/><path d="M26 34 L21 39 A8 8 0 0 1 9 27 L14 22"/>',
];

// SEO services: [group, icon, title, text]
$services = [
  ['build',      'technical', 'Technical SEO',                          'Site speed, Core Web Vitals, crawling, indexing and structured data, so search engines and AI tools can read every page that matters.'],
  ['build',      'onpage',    'On-page SEO &amp; Content',              'Titles, headings, internal links and content written around what your buyers actually search for, and the questions they ask.'],
  ['build',      'local',     'Local SEO',                              'Google Business Profile, Maps, reviews and local listings, so you show up when people nearby search for what you do.'],
  ['grow',       'aeo',       'Answer Engine Optimisation (AEO)',       'Clear, direct answers and FAQ markup that win featured snippets, People Also Ask, AI Overviews and voice search results.'],
  ['grow',       'geo',       'Generative Engine Optimisation (GEO)',   'Make your brand the one ChatGPT, Gemini, Perplexity and Claude name and cite, with consistent facts and mentions they trust.'],
  ['understand', 'links',     'Link Building &amp; Digital PR',         'Mentions and links from sites your customers already read, earned with stories and data, never bought in bulk.'],
];
$groups = ['build' => 'SEO', 'grow' => 'AI SEARCH', 'understand' => 'AUTHORITY'];

// Why AEO and GEO matter now: [figure, what, source]. Public figures, each with its source.
$shift = [
  ['2.5B+', 'people a month see Google\'s AI Overviews', 'Google, I/O 2026'],
  ['1B+',   'people a week use ChatGPT',                 'OpenAI, 2026'],
  ['1B+',   'people a month use the Gemini app',         'Google, Aug 2026'],
];

// SEO vs AEO vs GEO: [key, colour, question, answer, where, win]
$engines = [
  ['SEO', '#3DEBB0', 'What is SEO?', 'Search engine optimisation gets your pages to rank in Google\'s results, so people click through to your site.', 'Google and Bing results, Google Maps', 'A ranking and a click'],
  ['AEO', '#FFE14D', 'What is AEO?', 'Answer engine optimisation makes your content the direct answer a search engine or assistant shows or reads out, without the searcher scrolling.', 'Featured snippets, People Also Ask, AI Overviews, voice assistants', 'Being the answer'],
  ['GEO', '#FF4F9A', 'What is GEO?', 'Generative engine optimisation makes your brand one that AI assistants name, recommend and cite when someone asks who to buy from.', 'ChatGPT, Gemini, Perplexity, Claude, Google AI Mode', 'A mention and a citation'],
];

// Typical SEO agency vs Amatchless
$them = [
  'Reports rankings for keywords nobody buys from',
  'Ignores AI Overviews, ChatGPT and Gemini',
  'The same monthly blog-post package for every client',
  'Bulk links from sites nobody reads',
  'Long reports full of jargon',
];
$us = [
  'Tracks enquiries and sales, not just rankings',
  'One plan for Google, Maps and AI answers',
  'Technical fixes first, then content for the questions your buyers ask',
  'Mentions on sites your customers actually read',
  'A plain update: what we did, what moved, what\'s next',
];

// How it works: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'AUDIT',   'Free SEO audit',      'We search like your customers do, on Google, Maps and AI assistants, and check the technical health of your site.'],
  ['02', '#E0307F', 'PLAN',    'Map the opportunity', 'The keywords, questions and AI prompts worth winning, ranked by how close they are to a sale and how fast we can win them.'],
  ['03', '#0E9F6E', 'BUILD',   'Fix, write, earn',    'Technical fixes, on-page work, answer-ready content, structured data, local listings and mentions on trusted sites.'],
  ['04', '#FF7A1A', 'MEASURE', 'Track and refine',    'Rankings, AI mentions, traffic and enquiries, reviewed with you so we double down on what brings in business.'],
];

// Case studies with SEO, AEO or GEO work: [case slug, client, services, line]
$cases = [
  ['aleuco', 'AleuCo',  'SEO · AEO/GEO · Branding', 'A luxury mobile hair and makeup studio in the US with no shopfront. We mapped where competitors showed up on Google, Maps and in AI answers, and closed the gaps.'],
  ['moment', 'Moment',  'Branding · SEO · Ads',     'A Shark Tank–featured functional drinks brand. We built the search foundations and content so people looking for wellness drinks find it.'],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head bc-head sg-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>SEO · AEO · GEO AGENCY</span>
      <h1 class="h1 rise d1 bc-h1">Get found on Google, in AI answers and in <span class="hl-purple">ChatGPT.</span></h1>
      <p class="hero-lede rise d2">We're an SEO agency in India for businesses that want more customers from search. Technical, on-page and local SEO to rank on Google, plus answer engine optimisation (AEO) and generative engine optimisation (GEO), so AI Overviews, ChatGPT and Gemini recommend you too.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" href="#contact" data-cta="seo-hero"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </div>
      <p class="bc-micro rise d4"><span>Google, Maps &amp; AI answers</span><span>No commitment</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan sg-audit pop d4">
      <figcaption class="ch-caption">What your free audit covers</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#3DEBB0" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">FOUND!</text></svg>
      <img class="ct-kim" src="<?php echo esc_url($team . 'dexter.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Dexter, our Director of Technology, who leads our search work">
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

<!-- ============ PAIN → FIX ============ -->
<section class="sec pain-sec" id="signs">
  <div class="blob pain-blob" aria-hidden="true"></div>
  <svg class="spin hide-sm pain-star" aria-hidden="true" width="96" height="96" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#FF4F9A">SOUND FAMILIAR?</span>
        <h2 class="h2">Six signs you need an <span class="mark-yellow">SEO, AEO and GEO</span> partner.</h2>
      </div>
      <p class="sec-aside">Search has changed faster in the last two years than in the ten before. These are the gaps we see most often, and what we do about each one.</p>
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
<section class="sec sx" id="seo-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">OUR SEO SERVICES</span>
        <h2 class="h2">SEO, AEO and GEO services, run as <span class="mark-yellow">one plan.</span></h2>
      </div>
      <p class="sec-aside">Classic SEO is still the foundation. AEO and GEO build on it, so we run all six together instead of selling them as separate packages.</p>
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
        <h3>Start with the free audit. We'll show you where you're missing on Google, Maps and AI answers, and what to fix first.</h3>
        <a class="btn btn-yellow" href="#contact" data-cta="seo-services"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ WHY AEO AND GEO MATTER NOW ============ -->
<section class="sec sec-ink sg-shift" id="aeo-geo">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#3DEBB0">WHY AEO AND GEO MATTER NOW</span>
        <h2 class="h2">Search didn't go away. It <span style="color:#FF4F9A">split into three.</span></h2>
      </div>
      <p class="sec-aside">People still Google. But more and more of them read the AI answer at the top, or ask ChatGPT or Gemini who to buy from, and never see the list of links. If you're not in those answers, you're not in the running.</p>
    </div>

    <ul class="sg-stats reveal" aria-label="How people search now">
      <?php foreach ($shift as [$v, $l, $src]) : ?>
      <li class="sg-stat"><span class="sg-stat-v"><?php echo esc_html($v); ?></span><span class="sg-stat-l"><?php echo esc_html($l); ?></span><span class="sg-src">Source: <?php echo esc_html($src); ?></span></li>
      <?php endforeach; ?>
    </ul>

    <div class="sg-engines">
      <?php foreach ($engines as [$key, $c, $q, $a, $where, $win]) : ?>
      <article class="sg-engine reveal" style="--c:<?php echo esc_attr($c); ?>">
        <span class="sg-key"><?php echo esc_html($key); ?></span>
        <h3><?php echo esc_html($q); ?></h3>
        <p><?php echo esc_html($a); ?></p>
        <dl class="sg-dl">
          <dt>Where it shows</dt><dd><?php echo esc_html($where); ?></dd>
          <dt>What you win</dt><dd><?php echo esc_html($win); ?></dd>
        </dl>
      </article>
      <?php endforeach; ?>
    </div>

    <p class="sg-note reveal">Most agencies still only sell the first one. We plan all three together, because the same work (fast pages, clear answers, consistent facts and trusted mentions) helps you rank on Google and get quoted by AI.</p>
    <div class="btn-row reveal">
      <a class="btn btn-yellow btn-lg" href="#contact" data-cta="seo-aeo-geo"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="sec sec-tight bc-why" id="why">
  <div class="sec-in">
    <div class="sec-head reveal">
      <span class="label" style="color:#5B2EFF">WHY AMATCHLESS</span>
      <h2 class="h2">Most SEO agencies sell rankings. We work for <span class="hl-purple">enquiries.</span></h2>
    </div>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">A typical SEO agency</p>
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
        <span class="label" style="color:#3DEBB0">HOW OUR SEO WORKS</span>
        <h2 class="h2">Four steps from <span style="color:#FF4F9A">invisible</span> to recommended.</h2>
      </div>
      <p class="sec-aside">It starts with a free audit, so you see where you stand and what we'd do before you commit to anything.</p>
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
      <a class="btn btn-yellow btn-lg" href="#contact" data-cta="seo-process"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<!-- ============ CASE STUDIES ============ -->
<section class="sec sec-yellow" id="seo-work">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">SEO IN PRACTICE</span>
        <h2 class="h2">Brands we help get found.</h2>
      </div>
      <p class="sec-aside">Search work for clients in India, the US and Canada, from local service businesses to Shark Tank–featured brands.</p>
    </div>
    <div class="bc-aud">
      <?php foreach ($cases as [$slug, $name, $svc, $line]) : $url = amatchless_case_url($slug); ?>
      <article class="aud reveal">
        <h3><?php echo esc_html($name); ?></h3>
        <p><?php echo esc_html($line); ?></p>
        <div class="chips"><?php foreach (explode(' · ', $svc) as $ch) : ?><span><?php echo esc_html($ch); ?></span><?php endforeach; ?></div>
        <?php if ($url) : ?><a class="sx-more" href="<?php echo esc_url($url); ?>">Read the <?php echo esc_html($name); ?> case study <span aria-hidden="true">→</span></a><?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/section', 'testimonials', ['feature' => 'aleuco', 'first' => ['moment']]); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_seo_faqs(),
  'title' => 'SEO, AEO and GEO questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', [
  'service' => 'SEO / AEO / GEO',
  'title'   => 'Get your free <span style="color:#FFE14D">SEO audit.</span>',
  'lede'    => 'Tell us your website and the searches you want to win. We\'ll check where you show up on Google, Maps and AI answers, and reply within 24 hours to walk you through what we find.',
  'book'    => false,
  'form'    => [
    'title'           => 'Request your free SEO audit',
    'msg_label'       => 'Your website, and the searches you want to win *',
    'msg_placeholder' => 'Your website address, the products or services you want to be found for, and the cities or countries you sell in.',
    'submit'          => 'Get my free SEO audit',
    'note'            => 'Confidential. No spam. No commitment.',
  ],
]); ?>

<?php get_footer(); ?>
