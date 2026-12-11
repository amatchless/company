<?php
/**
 * /ai-automation/: the AI automation service page.
 * Built from what the best automation agencies and RPA vendors do well (audit first, highest-payback work first,
 * use cases a non-technical buyer recognises, "works with your stack", a plan for when things break), with one
 * primary action repeated throughout (book a free automation audit), a form preset to this service, objections
 * answered in an FAQ, and only facts the owner has confirmed. Time examples are worked arithmetic, not client claims.
 * Service and FAQ schema for this page are in inc/seo.php; the FAQ copy is amatchless_automation_faqs().
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;
$cta  = 'Book a free automation audit';

// What the free audit covers (hero card).
$audit = [
  'A map of the repetitive work in your team\'s week',
  'The automations that would pay back fastest',
  'Hours saved and cost estimated for each one',
  'What your current tools can already do',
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
  ['Leads wait hours for a reply, or never get one',            'Instant replies and follow-ups that never forget', 'yellow'],
  ['The same data is typed into three different tools',          'Your apps connected so data moves on its own',      'mint'],
  ['Monday mornings go on building the weekly report',           'Reports and dashboards that build themselves',      'pink'],
  ['Invoices, reminders and onboarding run on someone\'s memory', 'Back-office steps triggered automatically',         'mint'],
  ['Customers ask the same ten questions every day',             'An AI assistant that answers in your voice',         'pink'],
  ['Hiring more people is the only way to handle more work',     'Workflows that scale without extra headcount',      'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'marketing' => '<path d="M6 19 V29 H13 L30 38 V10 L13 19 Z"/><path d="M13 29 L16 41 H21 L19 30"/><path d="M36 17 Q40 24 36 31 M41 13 Q47 24 41 35"/>',
  'sales'     => '<circle cx="17" cy="15" r="7"/><path d="M4 40 C4 30, 30 30, 30 40"/><path d="M33 22 L37 26 L45 16"/>',
  'reporting' => '<path d="M8 40 V30 M18 40 V24 M28 40 V18 M38 40 V12"/><path d="M6 20 L18 12 L26 15 L40 4"/><path d="M33 4 H40 V11"/>',
  'chatbot'   => '<path d="M6 10 H42 V32 H22 L12 40 V32 H6 Z"/><circle cx="17" cy="21" r="2"/><circle cx="24" cy="21" r="2"/><circle cx="31" cy="21" r="2"/>',
  'workflow'  => '<path d="M38 18 A15 15 0 0 0 10 16"/><path d="M10 8 V16 H18"/><path d="M10 30 A15 15 0 0 0 38 32"/><path d="M38 40 V32 H30"/><path d="M26 15 L20 25 H28 L22 34"/>',
  'ai'        => '<path d="M20 6 L23 17 L34 20 L23 23 L20 34 L17 23 L6 20 L17 17 Z"/><path d="M37 30 L38.5 35.5 L44 37 L38.5 38.5 L37 44 L35.5 38.5 L30 37 L35.5 35.5 Z"/>',
];

// Automation services: [group, icon, title, text]
$services = [
  ['grow',       'marketing', 'Marketing Automation',                   'Lead capture, nurture sequences, WhatsApp and email journeys, and social scheduling that keep running while you sleep.'],
  ['grow',       'sales',     'Sales &amp; CRM Automation',             'Every enquiry routed, scored and logged in your CRM, with follow-ups, reminders and quotes that go out on time.'],
  ['build',      'reporting', 'Reporting &amp; Analytics Automation',   'Numbers from ads, sales, finance and operations pulled into one live dashboard, with a weekly summary written for you.'],
  ['understand', 'chatbot',   'AI-Powered Chatbots',                    'Assistants on your website and WhatsApp trained on your business, answering questions and booking calls, with a human handover.'],
  ['build',      'workflow',  'Custom Workflow Automation',             'Zapier, Make and n8n workflows that connect your apps and run the repetitive steps between them, built to be monitored.'],
  ['understand', 'ai',        'AI Integration Services',                'AI added to the tools you already use, to draft, sort, summarise and extract, so your team reviews instead of retyping.'],
];
$groups = ['grow' => 'GROWTH', 'build' => 'OPERATIONS', 'understand' => 'AI'];

// What we automate: [tag, title, before, after, win, tone]
$cases = [
  ['LEADS',      'Lead nurturing',        'New enquiries sit in an inbox until someone is free. Follow-ups depend on memory.',            'Every lead gets an instant WhatsApp or email reply, lands in your CRM with its source, and gets follow-ups on a schedule.', 'Replies in seconds, day and night',      'yellow'],
  ['FINANCE',    'Invoice generation',    'Invoices typed by hand from orders or spreadsheets. Late payments chased by phone.',            'Invoices created and sent the moment an order or milestone closes, with polite payment reminders that go out on their own.', 'No invoice missed, no chasing by hand',  'mint'],
  ['SOCIAL',     'Social media scheduling', 'Someone logs in every day to post on each platform, one at a time.',                         'One content calendar publishes across Instagram, Facebook and LinkedIn, with AI drafting captions for your review.', 'A month of posts queued in one sitting', 'pink'],
  ['REPORTING',  'Weekly reporting',      'Numbers copied from ad accounts, the CRM and sales sheets into one report, every week.',        'A live dashboard updates itself, and an AI-written summary of what changed lands in your inbox every Monday.', 'Copy-paste reporting down to zero',     'yellow'],
  ['SUPPORT',    'Customer questions',    'The team answers the same questions about prices, timings and orders all day.',                'An AI assistant answers common questions on your site and WhatsApp, and hands the rest to a person with the context.', 'Common questions answered instantly',   'mint'],
  ['OPERATIONS', 'Client &amp; staff onboarding', 'Welcome emails, forms, documents and account setup done from a checklist, when someone remembers.', 'One form triggers the whole sequence: documents, accounts, welcome messages and reminders, the same way every time.', 'Same steps, every time',                'pink'],
];

// Worked examples of where the hours go (arithmetic, not client results).
$maths = [
  ['10 min', 'to log and answer each new lead by hand', '× 15 leads a day', '= 2.5 hours a day'],
  ['3 hrs',  'every Monday to build the weekly report',  '× 52 weeks',       '= 150+ hours a year'],
  ['5 min',  'to create and send each invoice',          '× 200 a month',    '= 16+ hours a month'],
];

// Tools we work with (names only; no partnership implied).
$tools = ['Zapier', 'Make', 'n8n', 'Google Workspace', 'Microsoft 365', 'WhatsApp Business', 'HubSpot', 'Zoho', 'Shopify', 'WooCommerce', 'Meta Ads', 'Google Ads', 'Slack', 'Notion', 'Airtable', 'OpenAI', 'Claude', 'Gemini'];

// DIY or one-off builds vs Amatchless
$them = [
  'Automations built one at a time, with no plan',
  'Breaks quietly when a tool updates, and nobody notices',
  'Lives in someone\'s personal account',
  'Only the person who built it understands it',
  'Automates a messy process exactly as it is',
];
$us = [
  'A free audit first, then the highest-payback work first',
  'Monitored, with error alerts and a manual fallback',
  'Built in your accounts, so you own every workflow',
  'Documented and handed over with training for your team',
  'We fix the process, then automate it, then help you grow with the time it frees',
];

// How an automation project runs: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'AUDIT',      'Map the busywork',      'A free automation audit: we walk through how work moves through your team today and where the hours go.'],
  ['02', '#E0307F', 'PRIORITISE', 'Rank by payback',       'A short plan of what to automate first, with the hours saved, the cost and the tools for each. You see the price before you commit.'],
  ['03', '#0E9F6E', 'BUILD',      'Build and test',        'We build in your accounts, test with real data and keep a person in the loop wherever a decision matters.'],
  ['04', '#FF7A1A', 'RUN',        'Hand over and improve', 'Training, documentation and monitoring, so it keeps running. Then we look for the next thing to automate.'],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head bc-head aa-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#3DEBB0"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>AI AUTOMATION AGENCY</span>
      <h1 class="h1 rise d1 bc-h1 aa-h1">AI automation that saves your team <span class="hl-purple">hours a week.</span></h1>
      <p class="hero-lede rise d2">We find the repetitive work in your marketing, sales and operations, automate it with tools like Zapier, Make and n8n, and plug AI into the software you already use. Fewer manual steps, faster replies, lower costs, and a team free to do the work that grows the business.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" <?php echo amatchless_calendly_attrs(); ?> data-cta="automation-hero"><?php echo esc_html($cta); ?> <span aria-hidden="true">↗</span></a>
      </div>
      <p class="bc-micro rise d4"><span>30 minutes</span><span>Zero commitment</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan aa-audit pop d4">
      <figcaption class="ch-caption">Your free automation audit</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#FFE14D" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">AUTO!</text></svg>
      <img class="ct-kim bc-bravo" src="<?php echo esc_url($team . 'dexter.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Dexter, our Director of Technology">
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
        <h2 class="h2">Six signs your business is ready for <span class="mark-yellow">automation.</span></h2>
      </div>
      <p class="sec-aside">If your team does the same task the same way more than a few times a week, a machine can probably do it faster, without mistakes and without a day off.</p>
    </div>
    <div class="pain-grid">
      <?php foreach ($signs as $i => [$sign, $fix, $tone]) : ?>
      <div class="pain pain-<?php echo esc_attr($tone); ?> reveal">
        <div class="pain-top">
          <span class="pain-label">SIGN <?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
          <p class="pain-text"><?php echo esc_html($sign); ?></p>
        </div>
        <div class="pain-fix">
          <span class="pain-fix-label">WHAT WE AUTOMATE</span>
          <p><?php echo esc_html($fix); ?></p>
          <span class="pain-arrow" aria-hidden="true">→</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ AUTOMATION SERVICES ============ -->
<section class="sec sx" id="automation-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">OUR AUTOMATION SERVICES</span>
        <h2 class="h2">Business automation services for <span class="mark-yellow">every team.</span></h2>
      </div>
      <p class="sec-aside">Start with one workflow or automate a whole department. Every project starts with understanding how your team works today.</p>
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
        <h3>That's what the audit is for. In 30 minutes we'll show you where the hours go and which fix pays back fastest.</h3>
        <a class="btn btn-yellow" <?php echo amatchless_calendly_attrs(); ?> data-cta="automation-services"><?php echo esc_html($cta); ?> <span aria-hidden="true">↗</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ WHAT WE AUTOMATE ============ -->
<section class="sec sec-purple" id="use-cases">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#FFE14D">WHAT WE AUTOMATE</span>
        <h2 class="h2">Workflow automation for the work you're <em class="hl-yellow">tired of doing by hand.</em></h2>
      </div>
      <p class="sec-aside">Real jobs growing businesses do by hand every week, and what they look like once they run on their own.</p>
    </div>
    <div class="aa-cases">
      <?php foreach ($cases as [$tag, $title, $before, $after, $win, $tone]) : ?>
      <article class="aa-case aa-<?php echo esc_attr($tone); ?> reveal">
        <span class="aa-tag"><?php echo esc_html($tag); ?></span>
        <h3><?php echo $title; // static, may contain &amp; ?></h3>
        <div class="aa-ba">
          <p class="aa-before"><b>Before</b><?php echo esc_html($before); ?></p>
          <p class="aa-after"><b>After</b><?php echo esc_html($after); ?></p>
        </div>
        <p class="aa-win"><?php echo esc_html($win); ?></p>
      </article>
      <?php endforeach; ?>
    </div>

    <div class="aa-maths reveal">
      <p class="aa-maths-title">Where the hours go: do the maths</p>
      <ul>
        <?php foreach ($maths as [$v, $what, $times, $total]) : ?>
        <li><span class="aa-m-v"><?php echo esc_html($v); ?></span><span class="aa-m-what"><?php echo esc_html($what); ?></span><span class="aa-m-x"><?php echo esc_html($times); ?></span><span class="aa-m-total"><?php echo esc_html($total); ?></span></li>
        <?php endforeach; ?>
      </ul>
      <p class="aa-maths-note">Worked examples. Your audit puts real numbers on your own processes.</p>
    </div>
  </div>
</section>

<!-- ============ TOOLS ============ -->
<section class="sec sec-tight aa-tools-sec" id="tools">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">AI INTEGRATION SERVICES</span>
        <h2 class="h2">Works with the tools you <span class="hl-purple">already use.</span></h2>
      </div>
      <p class="sec-aside">No rip-and-replace. We connect the apps you pay for today, pick the right platform for each job, and only build custom software where off-the-shelf can't do it.</p>
    </div>
    <ul class="chips aa-tools reveal" aria-label="Tools we automate with">
      <?php foreach ($tools as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?>
      <li class="aa-tools-more">+ custom APIs</li>
    </ul>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="sec sec-tight bc-why" id="why">
  <div class="sec-in">
    <div class="sec-head reveal">
      <span class="label" style="color:#5B2EFF">WHY AMATCHLESS</span>
      <h2 class="h2">Automations that don't break the day <span class="mark-yellow">you stop watching.</span></h2>
    </div>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">DIY or one-off builds</p>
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
        <span class="label" style="color:#3DEBB0">HOW AUTOMATION WORKS WITH US</span>
        <h2 class="h2">Four steps from <span style="color:#FF4F9A">busywork</span> to work that runs itself.</h2>
      </div>
      <p class="sec-aside">You see the plan, the hours saved and the price before you commit to anything.</p>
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
      <a class="btn btn-yellow btn-lg" <?php echo amatchless_calendly_attrs(); ?> data-cta="automation-process"><?php echo esc_html($cta); ?> <span aria-hidden="true">↗</span></a>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/section', 'testimonials'); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_automation_faqs(),
  'title' => 'AI automation questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', ['service' => 'AI automation', 'cta' => $cta, 'cta_id' => 'automation-contact']); ?>

<?php get_footer(); ?>
