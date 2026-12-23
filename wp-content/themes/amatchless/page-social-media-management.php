<?php
/**
 * /social-media-management/: the social media management service page.
 * Structure borrows what the leading social agencies do well (an outcome-led promise, services broken down by job and by
 * platform, client proof and a clear way of working), plus the conversion basics many skip: one action repeated everywhere
 * (a free social media audit, via the form preset to this service), a typical-agency comparison, objections answered in
 * an FAQ, and only facts the owner has confirmed. No invented follower or engagement numbers.
 * Service and FAQPage schema for this page are in inc/seo.php; the FAQ copy is amatchless_social_faqs().
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;
$cta  = 'Get a free social media audit';

// What the free audit covers (hero card).
$audit = [
  'Your profiles, bios and highlights, platform by platform',
  'What your last 90 days of posts actually achieved',
  'How you compare with three competitors',
  'The three changes we would make first',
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
  ['You post when someone finds the time, not to a plan', 'A monthly content calendar, approved in advance', 'yellow'],
  ['Likes and followers, but no enquiries or sales',       'Content and offers built around one business goal', 'mint'],
  ['Comments and DMs sit unanswered for days',             'Daily community management and DM replies',       'pink'],
  ['Every post looks like it came from a different brand', 'One visual style and voice across every platform',  'mint'],
  ['Boosting posts without knowing what it returns',       'Paid social with tracking back to leads and sales', 'pink'],
  ['No idea which posts work, or why',                     'A monthly report in plain language, with next steps', 'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'strategy'  => '<rect x="6" y="9" width="36" height="33" rx="5"/><path d="M6 18 H42 M15 5 V13 M33 5 V13"/><path d="M14 26 H20 M28 26 H34 M14 34 H20"/>',
  'content'   => '<rect x="5" y="9" width="30" height="30" rx="5"/><path d="M5 31 L15 22 L22 29 L27 24 L35 31"/><circle cx="25" cy="17" r="3"/><path d="M40 16 V40 M36 36 L40 40 L44 36"/>',
  'community' => '<path d="M6 10 H32 A4 4 0 0 1 36 14 V26 A4 4 0 0 1 32 30 H18 L10 37 V30 H6 A4 4 0 0 1 2 26 V14 A4 4 0 0 1 6 10 Z"/><path d="M40 18 H42 A4 4 0 0 1 46 22 V34 A4 4 0 0 1 42 38 H40 V44 L33 38 H24"/>',
  'paid'      => '<path d="M6 19 V29 H13 L30 38 V10 L13 19 Z"/><path d="M13 29 L16 41 H21 L19 30"/><path d="M36 17 Q40 24 36 31 M41 13 Q47 24 41 35"/>',
  'creators'  => '<circle cx="18" cy="15" r="7"/><path d="M5 40 C5 30, 31 30, 31 40"/><path d="M38 28 C33 23, 33 18, 37 17 C39 16.5, 40 18, 40 18 C40 18, 41 16.5, 43 17 C47 18, 47 23, 40 28"/>',
  'analytics' => '<path d="M8 40 V30 M18 40 V24 M28 40 V18 M38 40 V12"/><path d="M6 20 L18 12 L26 15 L40 4"/><path d="M33 4 H40 V11"/>',
];

// Services: [group, icon, title, text]
$services = [
  ['understand', 'strategy',  'Strategy &amp; Planning',         'A social audit, your audience and competitors, then a monthly content calendar with clear goals for every platform.'],
  ['build',      'content',   'Content Creation',                'Reels, carousels, posts, stories and short videos: shot, designed, edited and written in your brand voice.'],
  ['build',      'community', 'Community Management',            'Comments, DMs and mentions answered every day, so followers become conversations and conversations become customers.'],
  ['grow',       'paid',      'Paid Social',                     'Meta and LinkedIn ads with creative testing, audiences and tracking that ties spend to leads and sales.'],
  ['grow',       'creators',  'Influencer Coordination',         'Creators matched to your brand, briefed, managed and measured, with their content reused across your channels.'],
  ['understand', 'analytics', 'Analytics &amp; Reporting',       'A monthly report on reach, engagement, leads and sales, what worked, what did not, and what we change next.'],
];
$groups = ['understand' => 'PLAN &amp; MEASURE', 'build' => 'CREATE &amp; ENGAGE', 'grow' => 'GROW'];

// Platforms: [name, colour, who it's for, what we do]
$platforms = [
  ['Instagram', '#FF4F9A', 'Brands, D2C and creators',     ['Reels and carousels built to be saved and shared', 'Profile, highlights and shop set up to sell', 'Stories and DMs that turn followers into buyers']],
  ['LinkedIn',  '#5B2EFF', 'B2B companies and founders',   ['Company page content that builds trust', 'Founder and leadership posts, ghost-written', 'LinkedIn ads for leads and hiring']],
  ['Facebook',  '#0E9F6E', 'Local, family and wider reach', ['Page and community management', 'Meta ads with Pixel and Conversions API', 'Groups, events and offers']],
  ['YouTube',   '#FF7A1A', 'Brands with a story to show',   ['Shorts cut from your best content', 'Channel setup, titles and thumbnails', 'Long-form plans for search and evergreen views']],
];

// Results: [client, what we do, outcome, case slug or url]
$results = [
  ['Isola',             'Social media · Website', 'We run the social for creator Saanya Khatter\'s label day to day, so her 575K-follower feed and her store pull in the same direction.', amatchless_case_url('isola')],
  ["Bailey's Blossoms", 'Meta ads on Facebook &amp; Instagram', 'Weekly creative testing and sales tracked back to each ad took the Shark Tank brand to a 4× return on ad spend.', amatchless_case_url('baileys-blossoms')],
  ['Khilonaa',          'Social media · Meta ads', 'Social media and Meta ads run by one team as one plan, so organic content and paid campaigns push the same message.', 'https://khilonaa.com/'],
  ['Suman Didi',        'Social media',            'Instagram managed day to day for a personal brand, in a voice her audience recognises.', 'https://www.instagram.com/dydsumandidi/'],
];

// Typical agency vs Amatchless
$them = [
  'A fixed number of posts a month, whatever they achieve',
  'Vanity metrics: likes, followers and impressions',
  'Organic, ads and influencers handled by different people',
  'Stock templates that look like everyone else',
  'Reports full of charts and no next steps',
];
$us = [
  'A content plan built around leads, sales or hiring',
  'Reporting on enquiries, sales and cost per result',
  'One team for content, community, ads and creators',
  'Original content in your brand voice, made in-house',
  'A plain-language report with three things to change',
];

// How we work: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'AUDIT',    'Free social audit',   'We review your profiles, content and competitors and show you what is working, what is not and where the quick wins are.'],
  ['02', '#E0307F', 'PLAN',     'Strategy &amp; calendar', 'Goals, platforms, content pillars and a monthly calendar you approve before anything goes live.'],
  ['03', '#0E9F6E', 'CREATE',   'Create &amp; engage',  'We shoot, design, write, post and reply every day, and run ads and creators where they will pay back.'],
  ['04', '#FF7A1A', 'IMPROVE',  'Report &amp; refine',  'A monthly review of the numbers that matter, then more of what works and less of what does not.'],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head sm-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>SOCIAL MEDIA MANAGEMENT</span>
      <h1 class="h1 rise d1 bc-h1">Social media that brings in <span class="hl-purple">customers,</span> not just likes.</h1>
      <p class="hero-lede rise d2">A social media management agency in India for brands, founders and creators. We plan, create, post, reply and run the ads on Instagram, LinkedIn, Facebook and YouTube, and report on the enquiries and sales it brings, every month.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" href="#contact" data-cta="social-hero"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </div>
      <p class="bc-micro rise d4"><span>Free, no commitment</span><span>Made by our in-house team</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan sm-card pop d4">
      <figcaption class="ch-caption">Your free audit covers</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#FF4F9A" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">FREE!</text></svg>
      <img class="ct-kim" src="<?php echo esc_url($team . 'blossom.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Blossom, our creative lead, sketching a post">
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
        <h2 class="h2">Six signs you need a <span class="mark-yellow">social media partner.</span></h2>
      </div>
      <p class="sec-aside">Most businesses know social matters. Few have the time, the team or the plan to do it every day. Here is where it usually breaks.</p>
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
<section class="sec sx" id="social-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHAT'S INCLUDED</span>
        <h2 class="h2">Social media marketing, <span class="mark-yellow">handled</span> end to end.</h2>
      </div>
      <p class="sec-aside">Take the full service or start with the part you need most. Either way, one team plans it, makes it and answers for the results.</p>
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
        <span class="sx-tag">NOT SURE WHAT YOU NEED?</span>
        <h3>Start with a free audit. We'll show you what's working, what isn't and what we'd change first.</h3>
        <a class="btn btn-yellow" href="#contact" data-cta="social-services"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ PLATFORMS ============ -->
<section class="sec sec-tight" id="platforms">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#E0307F">PLATFORMS</span>
        <h2 class="h2">Instagram, LinkedIn, Facebook and YouTube, each played <span class="hl-purple">its own way.</span></h2>
      </div>
      <p class="sec-aside">The same post does not work everywhere. We pick the platforms your buyers use and make content native to each.</p>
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

<!-- ============ RESULTS ============ -->
<section class="sec sec-yellow" id="results">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">RESULTS &amp; CLIENTS</span>
        <h2 class="h2">Brands and creators whose social we run.</h2>
      </div>
      <p class="sec-aside">From a 575K-follower creator launching her label to a Shark Tank brand scaling Meta ads, in India, the US and Canada.</p>
    </div>
    <div class="sm-res">
      <?php foreach ($results as [$name, $svc, $text, $url]) :
        $ext  = strpos($url, home_url()) !== 0;
        $more = !$ext ? 'Read the case study' : (strpos($url, 'instagram.com') !== false ? 'See their Instagram' : 'Visit their site'); ?>
      <article class="aud sm-res-card reveal">
        <span class="sx-tag"><?php echo $svc; // static, contains &amp; ?></span>
        <h3><?php echo esc_html($name); ?></h3>
        <p><?php echo esc_html($text); ?></p>
        <a class="sx-more" href="<?php echo esc_url($url); ?>"<?php echo $ext ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($more); ?> <span aria-hidden="true">→</span></a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="sec sec-tight bc-why" id="why">
  <div class="sec-in">
    <div class="sec-head reveal">
      <span class="label" style="color:#5B2EFF">WHY AMATCHLESS</span>
      <h2 class="h2">Most agencies sell you posts. We're measured on <span class="hl-purple">results.</span></h2>
    </div>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">A typical social media agency</p>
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
        <h2 class="h2">Four steps from a free audit to <span style="color:#FF4F9A">a feed that sells.</span></h2>
      </div>
      <p class="sec-aside">You approve the plan and the calendar before anything is posted. After that, we run it and you get a report every month.</p>
    </div>
    <div class="step-grid">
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
      <a class="btn btn-yellow btn-lg" href="#contact" data-cta="social-process"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/section', 'testimonials', ['only' => ['the-golden-months', 'baileys-blossoms', 'isola']]); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_social_faqs(),
  'title' => 'Social media management questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', [
  'service'    => 'Social media management',
  'form'       => [
    'title'           => 'Get your free social media audit',
    'msg_label'       => 'Your handles and goals *',
    'msg_placeholder' => 'Your Instagram, LinkedIn, Facebook or YouTube handles, and what you want social media to do for the business',
    'submit'          => 'Send me my free audit',
    'note'            => 'Confidential. No spam. A real person reviews your profiles.',
  ],
  'title'      => 'Get a free <span style="color:#FFE14D">social media audit.</span>',
  'lede'       => 'Tell us your brand, your handles and what you want social to do for the business. We will review your profiles and content and send back what is working, what is not and the first changes we would make. Free, with no obligation.',
  'book'       => false,
]); ?>

<?php get_footer(); ?>
