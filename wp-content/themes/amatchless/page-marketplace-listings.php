<?php
/**
 * /marketplace-listings/: the marketplace listing (Amazon, Flipkart, Meesho) service page.
 * Same layout family as the other service pages: an outcome-led hero with a free marketplace audit card, confirmed
 * proof stats, a live client spotlight (The Golden Months, listed on Amazon, Flipkart and Meesho), six signs, six
 * services, a found / trusted / bought section on what makes a listing sell, marketplace cards, a typical-seller-agency
 * comparison, a five-step process, an FAQ and the enquiry form preset to this service.
 * Only facts the owner has confirmed. No invented sales, ranking or fee numbers: marketplace commissions changed often
 * in 2025-26, so the copy talks about checking real margins rather than quoting rates.
 * Service and FAQPage schema for this page are in inc/seo.php; the FAQ copy is amatchless_marketplace_faqs().
 */
get_header();

$team = get_template_directory_uri() . '/assets/img/team/';
$ver  = '?ver=' . AMATCHLESS_VERSION;
$cta  = 'Get a free marketplace audit';

// What the free audit covers (hero card).
$call = [
  'Which marketplaces suit your products and margins',
  'What your listings are missing today, if you have any',
  'Fees, shipping and stock: what you really keep per sale',
  'A plan to go live, and what it would cost',
];

// Confirmed proof points only.
$proof = [
  ['3',  'Marketplaces The Golden Months now sells on',   '#FF7A1A'],
  ['4×', 'Return on Meta ad spend for a Shark Tank brand', '#5B2EFF'],
  ['2',  'Shark Tank–featured brands we work with',       '#0E9F6E'],
  ['3',  'Countries served: India, US &amp; Canada',      '#FF4F9A'],
];

// The Golden Months: where the products are live. [marketplace, colour, what we run there]
$tgm = [
  ['Amazon',   '#FF7A1A', 'Seller account, catalogue and listings'],
  ['Flipkart', '#5B2EFF', 'Seller account, catalogue and listings'],
  ['Meesho',   '#E0307F', 'Supplier account, catalogue and listings'],
];

// Signs → what we do: [sign, fix, tone]
$pains = [
  ['Your products sell well on your own site or Instagram, but not on marketplaces', 'Listings built for how people search and buy on Amazon, Flipkart and Meesho', 'yellow'],
  ['The seller panels, category rules and approvals keep blocking you',              'We set up the accounts, brand approvals and category paperwork for you',       'mint'],
  ['Your listings sit on page five and nobody finds them',                           'Titles, keywords and attributes written so the marketplace search shows you',  'pink'],
  ['Photos and descriptions look different on every platform',                       'One set of images, copy and size charts, adapted to each marketplace\'s rules', 'mint'],
  ['Stock runs out on one site while orders pile up on another',                     'Prices, stock and orders kept in step across every marketplace',               'pink'],
  ['You sell, but after fees and returns you are not sure you made money',           'Margins worked out per platform, so you price and advertise where it pays',    'yellow'],
];

// Line icons on a 48×48 grid (same style as the services page).
$ic = [
  'store'   => '<path d="M6 18 L10 6 H38 L42 18"/><path d="M6 18 C6 22, 14 22, 14 18 C14 22, 24 22, 24 18 C24 22, 34 22, 34 18 C34 22, 42 22, 42 18"/><path d="M9 22 V42 H39 V22"/><path d="M20 42 V31 H28 V42"/>',
  'list'    => '<rect x="8" y="6" width="32" height="36" rx="5"/><circle cx="16" cy="16" r="2"/><circle cx="16" cy="25" r="2"/><circle cx="16" cy="34" r="2"/><path d="M22 16 H33 M22 25 H33 M22 34 H29"/>',
  'photo'   => '<rect x="5" y="12" width="38" height="28" rx="5"/><path d="M16 12 L19 6 H29 L32 12"/><circle cx="24" cy="26" r="8"/><circle cx="24" cy="26" r="3"/>',
  'search'  => '<circle cx="20" cy="20" r="12"/><path d="M29 29 L42 42"/><path d="M14 20 H26 M20 14 V26"/>',
  'sync'    => '<path d="M38 18 A15 15 0 0 0 10 16"/><path d="M10 8 V16 H18"/><path d="M10 30 A15 15 0 0 0 38 32"/><path d="M38 40 V32 H30"/><rect x="18" y="19" width="12" height="10" rx="2"/>',
  'ads'     => '<path d="M8 40 V30 M18 40 V24 M28 40 V18"/><path d="M6 14 L18 10 L26 12 L40 4"/><path d="M33 4 H40 V11"/><path d="M36 26 L38 31 L43 31 L39 34.5 L40.5 40 L36 37 L31.5 40 L33 34.5 L29 31 L34 31 Z"/>',
];

// Services: [group, icon, title, text]
$services = [
  ['understand', 'store',  'Seller Account Setup &amp; Onboarding', 'Seller and supplier accounts on Amazon, Flipkart and Meesho, with GST, bank, brand and category approvals done properly, so you are not stuck in a verification loop.'],
  ['understand', 'list',   'Catalogue &amp; Listing Creation',      'Every product listed with the right category, variants, sizes, attributes and HSN details, single listings or bulk catalogue uploads, ready to pass each marketplace\'s checks.'],
  ['build',      'photo',  'Product Images &amp; A+ Content',       'Marketplace-ready photos, infographics and size charts, and brand content such as Amazon A+ pages, so shoppers trust what they see before they buy.'],
  ['build',      'search', 'Listing SEO &amp; Keywords',            'Titles, bullet points, descriptions and search terms built around what your buyers actually type, so the marketplace search puts you in front of them.'],
  ['grow',       'sync',   'Pricing, Stock &amp; Order Management', 'Prices, stock and orders kept in step across marketplaces, with returns, ratings and customer questions watched so the account stays healthy.'],
  ['grow',       'ads',    'Marketplace Ads &amp; Growth',          'Sponsored product ads, deals and sale-event plans, measured on sales and margin, plus a monthly report on what sold where and what to do next.'],
];
$groups = ['understand' => 'SET UP &amp; LIST', 'build' => 'GET FOUND', 'grow' => 'SELL &amp; GROW'];

// Marketplaces: [name, colour, what it is best for, what we do]
$platforms = [
  ['Amazon',   '#FF7A1A', 'Trust and search-led buying',     ['Brand Registry and A+ content', 'Keyword-led titles, bullets and search terms', 'Sponsored Products and deals']],
  ['Flipkart', '#5B2EFF', 'Reach across India',              ['Catalogue built to Flipkart\'s category rules', 'Listings ready for the big sale events', 'Product listing ads measured on sales']],
  ['Meesho',   '#E0307F', 'Value buyers in smaller cities',  ['Supplier account and catalogue uploads', 'Prices that work for value shoppers', 'Catalogues refreshed to stay visible']],
  ['And more', '#0E9F6E', 'Where buyers already shop',  ['Myntra, Nykaa, Ajio, JioMart or Shopsy', 'Added when the category and margins fit', 'Run from the same catalogue as the rest']],
];

// What makes a listing sell: [name, colour, title, text, what we do]
$anatomy = [
  ['Found',   '#3DEBB0', 'It shows up in search', 'Shoppers type a few words and scroll. If your title, keywords and attributes do not match those words, your product never appears.', 'Keyword research, titles, attributes and search terms for each marketplace'],
  ['Trusted', '#FFE14D', 'It looks worth buying', 'Next to a dozen similar products, shoppers pick the one with clear photos, honest details, a size chart and good ratings.', 'Images, infographics, A+ content, size charts and review care'],
  ['Bought',  '#FF4F9A', 'It is easy to say yes', 'A fair price, stock on hand, quick delivery and an easy return policy turn a visit into an order, and keep the account healthy.', 'Pricing, stock, delivery options, sale events and ads'],
];

// Typical listing agency vs Amatchless
$them = [
  'Products uploaded once, then left alone',
  'The same copy pasted on every marketplace',
  'Stock photos and thin descriptions',
  'Reports on listings live, not sales made',
  'Marketplaces, your website and social run by different people',
];
$us = [
  'Listings watched and improved every month',
  'Copy and keywords written for each marketplace\'s search',
  'Images, infographics and A+ content that sell',
  'Reports on orders, returns, ad spend and margin',
  'One team for marketplaces, your store, ads and social',
];

// How we work: [num, colour, tag, title, text]
$steps = [
  ['01', '#5B2EFF', 'AUDIT',   'Products &amp; margins', 'A free call to look at your products, prices and margins, and agree which marketplaces to start with.'],
  ['02', '#E0307F', 'SET UP',  'Accounts &amp; approvals', 'Seller accounts, GST and bank details, brand and category approvals, done and checked on each marketplace.'],
  ['03', '#FF7A1A', 'LIST',    'Catalogue &amp; content', 'Titles, keywords, images and details for every product. You approve the listings before they go live.'],
  ['04', '#0E9F6E', 'LAUNCH',  'Go live &amp; first sales', 'Listings live, stock and prices set, and launch ads to get the first orders and reviews in.'],
  ['05', '#3DEBB0', 'GROW',    'Report &amp; improve', 'A monthly report on sales, returns and margin per marketplace, and the changes we will make next.'],
];
?>

<!-- ============ HERO ============ -->
<section class="page-head ct-head sm-head mp-head">
  <div class="blob page-blob" aria-hidden="true"></div>
  <svg class="float2 hide-sm ct-spark" aria-hidden="true" width="64" height="64" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FFE14D"/></svg>
  <div class="sec-in ct-head-in">
    <div class="ct-head-copy">
      <span class="pill-dark pop"><span class="pulse-dot" aria-hidden="true"></span>MARKETPLACE LISTINGS</span>
      <h1 class="h1 rise d1 bc-h1">Marketplace listings that get found <span class="hl-purple">and get bought.</span></h1>
      <p class="hero-lede rise d2">Sell on Amazon, Flipkart and Meesho without the seller-panel headache. We set up your seller accounts, list your products with the photos, keywords and details each marketplace rewards, keep prices and stock in step, and grow your sales with ads. Right now we list The Golden Months on all three.</p>
      <div class="btn-row rise d3">
        <a class="btn btn-pink btn-lg" href="#contact" data-cta="marketplace-hero"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </div>
      <p class="bc-micro rise d4"><span>Free, no commitment</span><span>You approve every listing</span><span>Reply within 24 hours</span></p>
      <?php get_template_part('template-parts/blog-trustline'); ?>
    </div>

    <figure class="ct-hotline bc-plan sm-card mp-card pop d4">
      <figcaption class="ch-caption">Your free marketplace audit covers</figcaption>
      <svg class="ch-sfx" viewBox="0 0 120 120" aria-hidden="true"><polygon points="60,4 71,32 101,19 88,48 116,60 88,72 101,101 71,88 60,116 49,88 19,101 32,72 4,60 32,48 19,19 49,32" fill="#FF4F9A" stroke="#0E0B1F" stroke-width="3" stroke-linejoin="round"/><text x="60" y="66" text-anchor="middle">FREE!</text></svg>
      <img class="ct-kim" src="<?php echo esc_url($team . 'kim.svg' . $ver); ?>" width="320" height="300" decoding="async" alt="Cartoon of Kim, our Client Head, who looks after your marketplace accounts">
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

<!-- ============ CLIENT SPOTLIGHT ============ -->
<section class="sec sec-yellow mp-spot" id="the-golden-months">
  <div class="sec-in mp-spot-in">
    <div class="sec-head reveal">
      <span class="label" style="color:#5B2EFF">NOW LIVE</span>
      <h2 class="h2">The Golden Months, <span class="hl-purple">on three marketplaces.</span></h2>
      <p class="mp-spot-text">For The Golden Months, we set up the seller accounts and list the products on Amazon, Flipkart and Meesho: catalogue, photos, titles, keywords and details, adapted to each marketplace's rules and kept up to date as the range grows.</p>
    </div>
    <ul class="mp-stores" aria-label="Where The Golden Months is listed">
      <?php foreach ($tgm as $i => [$name, $c, $what]) : ?>
      <li class="mp-store reveal" style="--c:<?php echo esc_attr($c); ?>;--r:<?php echo esc_attr(['-2deg', '1.5deg', '-1deg'][$i]); ?>">
        <span class="mp-store-top" aria-hidden="true"><span></span><span></span><span></span></span>
        <span class="mp-store-name"><?php echo esc_html($name); ?></span>
        <span class="mp-store-what"><?php echo esc_html($what); ?></span>
        <span class="mp-live">Live</span>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ============ SIGNS ============ -->
<section class="sec pain-sec" id="signs">
  <div class="blob pain-blob" aria-hidden="true"></div>
  <svg class="spin hide-sm pain-star" aria-hidden="true" width="96" height="96" viewBox="0 0 40 40"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z" fill="#FF4F9A"/></svg>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#FF4F9A">SOUND FAMILIAR?</span>
        <h2 class="h2">Six signs you need a <span class="mark-yellow">marketplace listing partner.</span></h2>
      </div>
      <p class="sec-aside">Getting onto a marketplace is the easy part. Getting found, trusted and paid there is where most brands get stuck.</p>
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
<section class="sec sx" id="marketplace-services">
  <div class="blob sx-blob" aria-hidden="true"></div>
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#5B2EFF">WHAT'S INCLUDED</span>
        <h2 class="h2">Your marketplace stores, <span class="mark-yellow">managed</span> from setup to sales.</h2>
      </div>
      <p class="sec-aside">You approve the products, prices and listings. We do the paperwork, uploads, writing, photos, fixes and reporting, and answer for the results.</p>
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
        <h3>Book a free audit. We'll tell you which marketplaces fit your products and what you would keep per sale.</h3>
        <a class="btn btn-yellow" href="#contact" data-cta="marketplace-services"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
      </aside>
    </div>
  </div>
</section>

<!-- ============ FOUND, TRUSTED, BOUGHT ============ -->
<section class="sec sec-ink sg-shift" id="listings-that-sell">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#3DEBB0">WHAT MAKES A LISTING SELL</span>
        <h2 class="h2">Found, trusted, <span style="color:#FFE14D">bought.</span></h2>
      </div>
      <p class="sec-aside">A marketplace is a search engine with a checkout. Every listing has three jobs, and a product that fails any one of them does not sell, however good it is.</p>
    </div>
    <div class="sg-engines">
      <?php foreach ($anatomy as [$name, $c, $title, $text, $do]) : ?>
      <article class="sg-engine reveal" style="--c:<?php echo esc_attr($c); ?>">
        <span class="sg-key"><?php echo esc_html($name); ?></span>
        <h3><?php echo esc_html($title); ?></h3>
        <p><?php echo esc_html($text); ?></p>
        <dl class="sg-dl">
          <dt>What we do</dt>
          <dd><?php echo esc_html($do); ?></dd>
        </dl>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="sg-note reveal">Marketplace fees and commissions have changed a lot lately, and they differ by category and price. So before we pick where to sell, we work out what you actually keep per order on each marketplace, after fees, shipping and returns.</p>
  </div>
</section>

<!-- ============ MARKETPLACES ============ -->
<section class="sec sec-tight" id="marketplaces">
  <div class="sec-in">
    <div class="sec-split reveal">
      <div class="sec-head">
        <span class="label" style="color:#E0307F">MARKETPLACES</span>
        <h2 class="h2">Amazon, Flipkart and Meesho, each run for <span class="hl-purple">the buyers it brings.</span></h2>
      </div>
      <p class="sec-aside">The same product sells differently on each marketplace. We adapt the listing, the price and the ads to the shoppers each one brings.</p>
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
        <h2 class="h2">More than uploads. <span class="hl-purple">One team for the whole sale.</span></h2>
      </div>
      <p class="sec-aside">We build online stores, run Meta ads that return 4× for a Shark Tank brand, and manage social for brands and creators. So your marketplace listings, your own store and your ads work together instead of competing.</p>
    </div>
    <div class="bc-compare reveal">
      <div class="bc-col bc-them">
        <p class="bc-col-title">A typical listing agency</p>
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
        <h2 class="h2">Audit, set up, list, launch, <span style="color:#FF4F9A">grow.</span></h2>
      </div>
      <p class="sec-aside">You approve the marketplaces, the prices and every listing before it goes live. Every month you get a report on what sold, where, and what we would change.</p>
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
      <a class="btn btn-yellow btn-lg" href="#contact" data-cta="marketplace-process"><?php echo esc_html($cta); ?> <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/section', 'testimonials', ['only' => ['the-golden-months', 'baileys-blossoms', 'isola']]); ?>

<?php get_template_part('template-parts/section', 'faq', [
  'faqs'  => amatchless_marketplace_faqs(),
  'title' => 'Marketplace listing questions, answered.',
]); ?>

<?php get_template_part('template-parts/section', 'contact', [
  'service' => 'Marketplace listings',
  'form'    => [
    'title'           => 'Get your free marketplace audit',
    'msg_label'       => 'Your products and marketplaces *',
    'msg_placeholder' => 'What you sell, roughly how many products, and where you sell today (your site, Instagram, Amazon, Flipkart, Meesho)',
    'submit'          => 'Book my free audit',
    'note'            => 'Confidential. No spam. A real person replies within 24 hours to set up the call.',
  ],
  'title'   => 'Get a free <span style="color:#FFE14D">marketplace audit.</span>',
  'lede'    => 'Tell us what you sell and where. On a free 30-minute call we will tell you which marketplaces fit, what you would keep per order, and what it takes to get your products live and selling. No obligation.',
  'book'    => false,
]); ?>

<?php get_footer(); ?>
