<?php
defined('ABSPATH') || exit;

define('AMATCHLESS_VERSION', '4.0.0');
define('AMATCHLESS_EMAIL', 'info@amatchless.com');
// The company's only phone number (also the WhatsApp number). Shown on the ad landing pages and /thank-you/ (display text and the tel: number).
define('AMATCHLESS_PHONE', '+91 92667 36111');
define('AMATCHLESS_PHONE_TEL', '+919266736111');
// Office address. AMATCHLESS_SHOW_ADDRESS controls whether it shows in the footer on every page.
define('AMATCHLESS_ADDRESS', 'Unit No. 612/A, Plot No 8, 6th Floor, Sachdeva Tower, Rohini Sector 5, Delhi 110085');
define('AMATCHLESS_SHOW_ADDRESS', true);
// Calendly booking page. Links with data-calendly open it as a popup (assets/js/site.js); without JS they open it in a new tab.
define('AMATCHLESS_CALENDLY', 'https://calendly.com/amatchless');
define('AMATCHLESS_WHATSAPP', 'https://wa.me/919266736111?text=' . rawurlencode("Hi Amatchless, I'd like to discuss a project with you."));

/* ── Template helpers ────────────────────────────────────────── */
// Link to a section of the homepage: a bare #anchor on the homepage, a full URL elsewhere.
// Attributes for a "book a call" link: the Calendly page in a new tab, opened as a popup by site.js.
function amatchless_calendly_attrs() {
    return 'href="' . esc_url(AMATCHLESS_CALENDLY) . '" target="_blank" rel="noopener" data-calendly';
}

function amatchless_anchor($id) {
    return (is_front_page() || amatchless_is_section_page()) ? '#' . $id : home_url('/#' . $id);
}

// Menu items that have their own page: slug => [title, anchor on the home page].
function amatchless_section_pages() {
    return [
        'services'      => ['Services',      'services'],
        'business-consultancy' => ['Business Consultancy', 'services'],
        'business-discovery-strategy' => ['Business Discovery & Strategy', 'services'],
        'seo-aeo-geo'   => ['SEO, AEO & GEO', 'services'],
        'google-meta-ads' => ['Google & Meta Ads', 'services'],
        'social-media-management' => ['Social Media Management', 'services'],
        'custom-software-web' => ['Custom Software & Web', 'services'],
        'influencer-marketing' => ['Influencer Marketing', 'services'],
        'marketplace-listings' => ['Marketplace Listings', 'services'],
        'work'          => ['Work',          'work'],
        'about'         => ['About',         'about'],
        'ai-automation' => ['AI Automation', 'automation'],
        'contact'       => ['Contact',       'contact'],
        'careers'       => ['Careers',       'careers'],
    ];
}

// True on the individual section pages and the blog (they all end with the contact form).
function amatchless_is_section_page() {
    return is_page(array_keys(amatchless_section_pages())) || is_home() || is_archive() || is_search() || is_singular('post') || amatchless_current_case();
}

// URL of a section's own page, falling back to its home-page anchor if the page is missing.
function amatchless_page_url($slug) {
    $pages = amatchless_section_pages();
    static $urls = [];
    if (!isset($urls[$slug])) {
        $page = get_page_by_path($slug);
        $urls[$slug] = ($page && $page->post_status === 'publish') ? get_permalink($page) : '';
    }
    if ($urls[$slug]) return $urls[$slug];
    return home_url('/#' . ($pages[$slug][1] ?? $slug));
}

// The header's Services dropdown (desktop panel and mobile menu), in two groups, highest-intent first.
// Each service: page slug => [label, one-line description, icon]. Icons are drawn on a 48×48 grid.
function amatchless_nav_services() {
    return [
        'build' => ['Strategy &amp; build', [
            'business-discovery-strategy' => ['Business Discovery &amp; Strategy', 'Find the bottlenecks, get a clear plan', 'discovery'],
            'business-consultancy'        => ['Business Consultancy', 'Senior advice to run leaner and grow', 'consultancy'],
            'custom-software-web'         => ['Custom Software &amp; Web', 'Websites, stores and web apps', 'software'],
            'ai-automation'               => ['AI Automation', 'Take the repetitive work off your team', 'automation'],
        ]],
        'grow' => ['Marketing &amp; growth', [
            'google-meta-ads'             => ['Google &amp; Meta Ads', 'Paid campaigns measured on sales', 'ads'],
            'seo-aeo-geo'                 => ['SEO, AEO &amp; GEO', 'Rank on Google and in AI answers', 'seo'],
            'social-media-management'     => ['Social Media Management', 'Content, posting and community', 'content'],
            'influencer-marketing'        => ['Influencer Marketing', 'Creator campaigns tracked to sales', 'influencer'],
            'marketplace-listings'        => ['Marketplace Listings', 'Sell on Amazon, Flipkart and Meesho', 'marketplace'],
        ]],
    ];
}

function amatchless_nav_icon($icon) {
    $ic = [
        'discovery'   => '<circle cx="20" cy="20" r="12"/><path d="M29 29 L42 42"/><path d="M14 22 L18 17 L22 20 L27 14"/>',
        'consultancy' => '<rect x="5" y="14" width="38" height="26" rx="5"/><path d="M17 14 V9 H31 V14"/><path d="M5 25 H43"/><path d="M21 25 V29 H27 V25"/>',
        'software'    => '<rect x="5" y="8" width="38" height="32" rx="5"/><path d="M5 16 H43"/><path d="M19 23 L14 28 L19 33 M29 23 L34 28 L29 33"/>',
        'automation'  => '<path d="M38 18 A15 15 0 0 0 10 16"/><path d="M10 8 V16 H18"/><path d="M10 30 A15 15 0 0 0 38 32"/><path d="M38 40 V32 H30"/><path d="M26 15 L20 25 H28 L22 34"/>',
        'ads'         => '<path d="M6 19 V29 H13 L30 38 V10 L13 19 Z"/><path d="M13 29 L16 41 H21 L19 30"/><path d="M36 17 Q40 24 36 31 M41 13 Q47 24 41 35"/>',
        'seo'         => '<path d="M8 40 V30 M18 40 V24 M28 40 V18"/><path d="M6 14 L18 10 L26 12 L40 4"/><path d="M33 4 H40 V11"/><circle cx="37" cy="33" r="6"/><path d="M41.5 37.5 L45 41"/>',
        'content'     => '<path d="M30 6 L42 18 L22 38 L8 42 L12 28 Z"/><path d="M26 10 L38 22"/><path d="M12 28 L22 38"/><circle cx="19" cy="31" r="2.5"/>',
        'influencer'  => '<circle cx="18" cy="15" r="7"/><path d="M5 40 C5 30, 31 30, 31 40"/><path d="M38 28 C33 23, 33 18, 37 17 C39 16.5, 40 18, 40 18 C40 18, 41 16.5, 43 17 C47 18, 47 23, 40 28"/>',
        'marketplace' => '<path d="M6 18 L10 6 H38 L42 18"/><path d="M6 18 C6 22, 14 22, 14 18 C14 22, 24 22, 24 18 C24 22, 34 22, 34 18 C34 22, 42 22, 42 18"/><path d="M9 22 V42 H39 V22"/><path d="M20 42 V31 H28 V42"/>',
    ];
    return '<svg viewBox="0 0 48 48" width="22" height="22" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($ic[$icon] ?? '') . '</svg>';
}

// Privacy Policy and Terms page URLs (pages edited in wp-admin). Fixed paths, so the links work even if
// Settings → Privacy points at a different page.
function amatchless_privacy_url() { return home_url('/privacy-policy/'); }
function amatchless_terms_url()   { return home_url('/terms/'); }

// Create the section pages once per set (only the ones that don't exist yet). The stored marker is a hash of the page
// slugs, so adding a page to amatchless_section_pages() is enough, even when several page releases ship in any order.
function amatchless_create_section_pages() {
    $marker = 'p-' . substr(md5(implode(',', array_keys(amatchless_section_pages()))), 0, 10);
    if (get_option('amatchless_pages_created') === $marker) return;
    $excerpts = [
        'services'      => 'Business discovery, custom software, AI, automation and marketing — SEO, digital, influencer and content — from one accountable team.',
        'business-consultancy' => 'Business consultancy for founders and growing companies: strategic planning, process optimisation and growth advisory, then one team to build it.',
        'business-discovery-strategy' => 'Business discovery and strategy: business model review, market and competitor analysis, customer personas, a digital maturity audit, a strategic roadmap and a go-to-market plan.',
        'seo-aeo-geo'   => 'SEO, AEO and GEO services: technical, on-page and local SEO to rank on Google, plus answer and generative engine optimisation so AI Overviews, ChatGPT and Gemini recommend you.',
        'google-meta-ads' => 'Google Ads and Meta Ads management built for return on ad spend: campaigns, landing pages and conversion tracking run as one system by one team.',
        'social-media-management' => 'Social media management for brands, founders and creators: strategy, content, community, paid social, influencers and reporting on Instagram, LinkedIn, Facebook and YouTube.',
        'custom-software-web' => 'Custom web development: WordPress websites, web apps, WooCommerce and Shopify stores, landing pages, Core Web Vitals and maintenance. Get a free web audit.',
        'influencer-marketing' => 'Influencer marketing for brands in India: Instagram, YouTube and LinkedIn creators found, vetted, briefed and managed, with campaigns measured on sales. Free strategy call.',
        'marketplace-listings' => 'Marketplace listing services for brands in India: Amazon, Flipkart and Meesho seller accounts, product listings, images, listing SEO, stock and ads. Free marketplace audit.',
        'work'          => 'Selected projects and case studies for Isola, AleuCo, Bailey\'s Blossoms, Moment, and Haliburton Forest.',
        'about'         => 'Amatchless is one partner for the whole business: we understand it first, then build what makes it efficient and market it to grow.',
        'ai-automation' => 'AI automation for growing businesses: marketing, sales and CRM, reporting, chatbots and custom workflows. Book a free automation audit.',
        'contact'       => 'Book a discovery call, email or WhatsApp the Amatchless team. We reply within 24 hours.',
        'careers'       => 'Work at Amatchless: social media and Meta ads for real brands, in a small team that is growing.',
    ];
    foreach (amatchless_section_pages() as $slug => $info) {
        if (get_page_by_path($slug)) continue;
        wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_name'    => $slug,
            'post_title'   => $info[0],
            'post_excerpt' => $excerpts[$slug],
        ]);
    }
    update_option('amatchless_pages_created', $marker);
}
add_action('init', 'amatchless_create_section_pages', 20);

// The blog index URL, or '' when no "Posts page" is set in Settings → Reading.
function amatchless_blog_url() {
    $id = (int) get_option('page_for_posts');
    return $id ? get_permalink($id) : '';
}

// The FAQ questions and answers: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_faqs() {
    return [
        ['How much does it cost?', 'It depends on what you need, so we scope every engagement after a free 30-minute discovery call. You see the plan and the price before you commit to anything.'],
        ['Do you only do marketing, or do you build software too?', 'Both. We build custom software, websites, AI tools and automations, and we run SEO, ads, social, influencer and content marketing. One team does all of it, so nothing falls between two agencies.'],
        ['Will you work with the tools we already use?', 'Yes, wherever it makes sense. We connect what you already pay for first, and only suggest something new when it saves you more than it costs.'],
        ['How soon will we see results?', 'That depends on the work. An automation can save hours in its first week, ads need a few weeks of testing, and SEO takes months. On the discovery call we tell you what to expect and how we\'ll measure it.'],
        ['Who owns the software and the data?', 'We agree ownership, access and data handling in writing before any work starts.'],
        ['What happens after I send the form?', 'We reply within 24 hours and set up a 30-minute call. After that you get a plan that ranks what to build, automate and market first, with a price.'],
    ];
}

// Questions on /business-consultancy/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_consultancy_faqs() {
    return [
        ['What does a business consultant do?', 'A business consultant looks at how your company runs today, finds what is holding back growth or wasting time and money, and gives you a clear plan to fix it. At Amatchless we also help carry out that plan, from new processes and software to automation and marketing.'],
        ['How much does business consultancy cost?', 'It depends on the scope. We scope every engagement after a free 30-minute discovery call, so you see the plan and the price before you commit to anything.'],
        ['How long does a consulting engagement take?', 'It depends on what we are solving. On the discovery call we agree the scope, the timeline and the KPIs we will measure, so you know what to expect from day one.'],
        ['Do you only advise, or do you also implement?', 'Both. Most consultancies stop at the recommendation. Our team builds the custom software, AI, automations and marketing campaigns the plan calls for, so nothing is lost between strategy and execution.'],
        ['Do you work with small businesses and startups?', 'Yes. We work with founders, creators, D2C brands and established companies, including a ₹100 Cr business. The advice is sized for where your business is today.'],
        ['Can you work with us if we are not in Delhi?', 'Yes. We are based in Delhi and work with businesses across India, the UK, the US, Canada and Australia. Calls and workshops run online, so distance is never a problem.'],
        ['Is what we share with you kept confidential?', 'Yes. We agree confidentiality, ownership and data handling in writing before any work starts.'],
    ];
}

// Questions on /business-discovery-strategy/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_discovery_faqs() {
    return [
        ['What is a business discovery and strategy engagement?', 'It is a structured look at where your business is today and where it can go next. We review your business model, market, competitors and customers, audit your digital maturity, and turn what we find into a strategic roadmap and a go-to-market plan, ranked by impact, with owners and KPIs.'],
        ['How is this different from your business consultancy service?', 'Discovery and strategy is a focused engagement with an agreed scope that ends with a roadmap and a go-to-market plan in your hands. Business consultancy is ongoing advisory and implementation. Many clients start with discovery, then carry on with us to put the roadmap into action.'],
        ['How long does a discovery engagement take?', 'It depends on the size of the business and which parts you need. The timeline is set out in the proposal before we start, and you see findings as they come in rather than waiting for one big reveal at the end.'],
        ['How much does business strategy consulting cost?', 'The discovery call is free. After it we send a proposal with the scope, timeline and price for the parts you need, so you know the cost before you commit to anything.'],
        ['What do we need to provide?', 'Some time with the founders and key people for interviews, access to your numbers (sales, website analytics, ad accounts) and, where possible, a few customers we can speak to. Confidentiality and data handling are agreed in writing before any work starts.'],
        ['Can you also help us carry out the roadmap?', 'Yes. The same team builds software, AI and automation and runs SEO, ads, social and influencer marketing, so nothing is lost between the plan and the work. The roadmap is yours to keep, though, and you are free to run it in-house or with anyone you choose.'],
        ['Do you build go-to-market strategies for launches in India?', 'Yes. We work with founders, startups, SMEs and D2C brands in India, the UK, the US, Canada and Australia, including go-to-market strategy for launching a product, entering a new city or market in India, or taking an Indian brand abroad.'],
    ];
}

// Questions on /social-media-management/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_social_faqs() {
    return [
        ['What does a social media management agency do?', 'We plan your social media, create the posts, reels and videos, publish them, reply to comments and DMs, run paid social and influencer campaigns, and report every month on what it brought in. You approve the plan; we do the daily work.'],
        ['Which platforms do you manage?', 'Instagram, LinkedIn, Facebook and YouTube. We recommend the platforms your buyers actually use, rather than being everywhere for the sake of it.'],
        ['How much does social media management cost?', 'It depends on the platforms, how much content you need and whether ads and influencers are included. We quote after the free social media audit, so you see the plan and the price before you commit.'],
        ['Do you create the content, or do we have to send it?', 'We create it: design, copy, photography direction and short-form video editing, all in-house and in your brand voice. If you have photos, products or people you want featured, we build them into the plan.'],
        ['How soon will we see results?', 'You will see a consistent, on-brand feed from the first month. Growth in reach, enquiries and sales builds over the following months, and paid social can bring leads sooner. We agree the goals and how we measure them up front.'],
        ['Do you also run Instagram and LinkedIn ads?', 'Yes. We run Meta ads on Instagram and Facebook and LinkedIn ads, with creative testing and tracking that ties spend to leads and sales. For one Shark Tank brand our Meta ads return four times what they spend.'],
        ['What is included in the free social media audit?', 'A review of your profiles, your recent content and how it performed, a comparison with competitors, and the first changes we would make. It is free, with no obligation to work with us.'],
    ];
}

// Questions on /seo-aeo-geo/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_seo_faqs() {
    return [
        ['What is the difference between SEO, AEO and GEO?', 'SEO (search engine optimisation) gets your pages ranked in Google\'s results so people click through. AEO (answer engine optimisation) makes your content the direct answer shown in featured snippets, AI Overviews and voice assistants. GEO (generative engine optimisation) makes your brand one that ChatGPT, Gemini and other AI assistants name and cite when someone asks for a recommendation. They build on each other, so we run them as one plan.'],
        ['What is answer engine optimisation (AEO)?', 'AEO is the work of making your content the answer a search engine or assistant gives directly, without the searcher scrolling. It means clear question-and-answer content, well-structured pages and FAQ and other structured data, so you win featured snippets, People Also Ask boxes, AI Overviews and voice search answers.'],
        ['What is generative engine optimisation (GEO)?', 'GEO is the work of getting your brand mentioned and cited in answers from AI assistants like ChatGPT, Gemini, Perplexity and Claude. AI tools recommend brands they can verify, so GEO focuses on consistent facts about your business across the web, content worth quoting, and mentions on sites those tools trust.'],
        ['How long does SEO take to show results?', 'Technical and local fixes can show movement sooner, while competitive keywords and AI visibility take longer to build. Your free audit tells you where the quick wins are and what to expect for each goal, so you know the timeline before you start.'],
        ['Can you guarantee a #1 ranking or a mention in ChatGPT?', 'No, and you should be wary of anyone who does. Google and AI assistants decide what they show. What we can promise is the work that makes you the strongest answer: a technically sound site, content that answers your buyers\' questions, and a reputation those systems can verify.'],
        ['How much do your SEO services cost?', 'It depends on your site, your market and your goals. Every engagement starts with a free SEO audit, so you see the plan and the price before you commit to anything.'],
        ['Do you work with businesses outside India?', 'Yes. We are an SEO agency based in Delhi and work with businesses across India, the UK, the US, Canada and Australia, including local SEO for businesses that serve a city or region.'],
    ];
}

// Questions on /google-meta-ads/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_ads_faqs() {
    return [
        ['How much does Google Ads and Meta Ads management cost?', 'It depends on how many platforms and campaigns you need and whether we also make the creative and landing pages. We quote after the free ads audit, so you see the plan and the price before you commit to anything. Our fee is separate from your ad spend, which you pay to Google and Meta directly.'],
        ['How much should I spend on ads?', 'We work it out backwards from your goal: how many sales or leads you want each month and what each one can cost you and still be profitable. That gives a starting budget you can test, and we only scale it once the numbers prove it pays back.'],
        ['Should I advertise on Google or on Meta (Facebook and Instagram)?', 'Google catches people who are already searching for what you sell. Meta finds people who are not searching yet but match your best customers. Most businesses do best with both, in the right order, and the audit shows which one to start with for your product and budget.'],
        ['How soon will we see results?', 'Search campaigns can bring traffic within days of launch. Google and Meta both need a few weeks of data to learn who converts, so we judge campaigns on the trend over the first two to three months and report ROAS, cost per lead and revenue throughout.'],
        ['What is included in the free ads audit?', 'We look at your ad accounts, tracking, creative and landing pages, show where spend is being wasted and what is holding back return on ad spend, and give you a prioritised list of fixes. You keep the findings whether or not you work with us.'],
        ['Do you make the ad creative and landing pages too?', 'Yes. Our team writes the ads, makes the static, carousel and video creative, and builds or improves the landing pages the ads send people to, so the whole path from ad to sale is tested together.'],
        ['Who owns the ad accounts and the data?', 'You do. Campaigns run in ad accounts that belong to your business, and you keep full access to the accounts, the data and the creative at all times.'],
    ];
}

// Questions on /custom-software-web/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_web_faqs() {
    return [
        ['How much does a custom website cost in India?', 'It depends on what the site has to do: the number of pages and templates, whether it sells online or takes bookings, and what it connects to. Every project starts with a free web audit and a call, and you get a plan, a timeline and the price before you commit to anything.'],
        ['How long does it take to build a website?', 'A focused landing page or small business site is quicker than an online store or a web app with custom features. We agree the timeline in the plan before work starts, and you see designs and a working preview along the way, not just on launch day.'],
        ['Should we use WordPress, Shopify or custom code?', 'WordPress suits content-led sites your team wants to update easily, and WooCommerce adds a store to it. Shopify suits brands that mainly sell products and want hosting and payments handled for them. Custom code fits portals, booking systems and anything off-the-shelf tools cannot do. We recommend whatever fits your business and budget, not what is easiest for us.'],
        ['Will our website work well on mobile and load fast?', 'Yes. Every site is designed mobile-first and tested on real phones, and we build to pass Core Web Vitals: fast loading, no jumping layouts and quick responses to taps. If you already have a site, the free audit shows how it scores today.'],
        ['Will we be able to update the website ourselves?', 'Yes. We set up content so your team can change text, images, products and blog posts without a developer, and we train you at handover. For bigger changes, we are on call.'],
        ['Who owns the website, the code and the data?', 'We agree ownership, access and data handling in writing before any work starts. The domain, hosting, analytics and store accounts are set up in your business\'s name, so you keep full access to them.'],
        ['What does website maintenance include?', 'Software and plugin updates, backups, security monitoring, uptime checks, speed checks and small content changes each month, so the site stays fast, safe and current. You can add maintenance to any site we build, or ask us to look after one you already have.'],
    ];
}

// Questions on /influencer-marketing/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_influencer_faqs() {
    return [
        ['What does an influencer marketing agency do?', 'We plan the campaign around one business goal, find and vet creators whose audiences match your buyers, negotiate fees and contracts, brief the creators, approve their content, make sure posts go live on time with the right disclosure, and report on the clicks, codes and sales each creator brought in.'],
        ['How do you choose the right influencers for our brand?', 'By audience, not follower count. We check where a creator\'s followers live, their age and interests, how many are real, how they engage and which brands the creator has worked with before. You see the shortlist with the reasons for each name and approve every creator before we reach out.'],
        ['Are micro-influencers better than big influencers?', 'Often, for sales and trust. Smaller creators usually have more engaged, closer-knit audiences and cost far less per post, so a group of them can outsell one big name for the same budget. Bigger creators are worth it when a launch needs wide reach fast. Most of our plans mix the two.'],
        ['How much does influencer marketing cost in India?', 'It depends on the creators, the platforms and how much content you need. Creator fees range from free product for nano creators to several lakh rupees for a single post by a big name, plus our management fee. On the free strategy call we suggest a budget split for your goal before you commit to anything.'],
        ['How do you measure the ROI of an influencer campaign?', 'Every creator gets their own tracked link and discount code, so clicks, sign-ups and sales trace back to them. We report those alongside reach and engagement, work out the cost per result for each creator, and tell you who to rebook and which posts are worth running as ads.'],
        ['Which platforms do you run influencer campaigns on?', 'Instagram and YouTube for most consumer brands, and LinkedIn for B2B and founder-led brands. We also test newer platforms and regional-language creators on a small budget when your buyers are already there.'],
        ['Do influencers have to disclose paid posts in India?', 'Yes. ASCI guidelines require creators to clearly label paid partnerships and gifted products, for example with #ad or the platform\'s paid partnership tag. We write disclosure into every contract and brief and check each post before and after it goes live.'],
    ];
}

// Questions on /marketplace-listings/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_marketplace_faqs() {
    return [
        ['What does a marketplace listing service do?', 'We set up your seller accounts on Amazon, Flipkart, Meesho and other marketplaces, get the brand and category approvals, list every product with the right titles, keywords, images and details, keep prices and stock in step, and run marketplace ads. Every month you get a report on what sold, where, and what we will change next.'],
        ['Which marketplace should my brand sell on first?', 'It depends on what you sell, your price point and your margins. Amazon suits search-led buying and brands that want trust, Flipkart brings reach across India, and Meesho reaches value shoppers in smaller cities. On the free audit we look at your products and fees and recommend where to start.'],
        ['What do I need to start selling on Amazon, Flipkart or Meesho?', 'Usually a GST number (or the marketplace\'s exemption for some categories), a business bank account, PAN, a pickup address and product details with photos. Some categories need extra documents or brand approval. We tell you exactly what each marketplace needs and handle the paperwork with you.'],
        ['Can you list products in bulk?', 'Yes. For larger ranges we prepare bulk catalogue files with every variant, size and attribute filled in, and upload them in batches, then fix anything a marketplace rejects.'],
        ['How do you get our products found in marketplace search?', 'Marketplace search works on the words shoppers type. We research those words for your products, then write titles, bullet points, descriptions, attributes and back-end search terms around them, and add the images, A+ content and reviews that help shoppers choose you.'],
        ['Do you manage stock, prices and orders as well?', 'Yes. We keep prices and stock in step across marketplaces so you do not oversell, watch returns, ratings and customer questions, and keep the account in good standing. You stay in control of pricing and approve any change.'],
        ['How much does marketplace listing cost?', 'It depends on how many products and marketplaces you want, and whether ads and ongoing management are included. Marketplace fees are separate and differ by category and price. We quote after the free audit, so you see the plan and the price before you commit.'],
    ];
}

// Questions on /ai-automation/: shown by template-parts/section-faq.php and marked up as FAQPage schema in inc/seo.php.
function amatchless_automation_faqs() {
    return [
        ['What is AI automation, and how is it different from regular automation?', 'Regular automation follows fixed rules: when a form is filled in, add a row and send an email. AI automation adds judgement to those steps, so a workflow can read an enquiry, sort it, draft a reply or summarise a report. We use both, and keep a person in the loop wherever a decision matters.'],
        ['Which processes should a business automate first?', 'The ones your team repeats most often, the same way every time, and that cost you money when they are slow or forgotten: replying to leads, follow-ups, invoicing, reporting and onboarding. The free automation audit ranks your processes by the hours and money each automation would save, so you start with the fastest payback.'],
        ['Do we need to change the tools we already use?', 'Usually not. We connect the apps you already pay for, such as Google Workspace, your CRM, WhatsApp Business, Shopify or your accounting software, using Zapier, Make, n8n or their own APIs. We only suggest a new tool or custom software where it clearly saves more than it costs.'],
        ['How much do your automation services cost?', 'It depends on how many workflows we build and how complex they are. The automation audit is free, and you get a plan with the hours saved and the price for each automation before you commit to anything. Any tool subscriptions are billed to you directly, in your own accounts.'],
        ['How long does it take to set up an automation?', 'It depends on the workflow and the tools involved. Your plan gives a timeline for each automation, and we start with the quick wins so you see time saved early while larger workflows are built and tested.'],
        ['Is our data safe with AI and automation tools?', 'Yes. Everything is built in accounts you own, we only connect the data a workflow needs, and we agree confidentiality, access and data handling in writing before any work starts. Where data is sensitive, we choose tools and settings that keep it out of AI model training.'],
        ['What happens if an automation breaks or one of our tools changes?', 'Every workflow we build has error alerts and a manual fallback, so nothing is silently lost. We document each automation and train your team on it, and we can monitor and maintain your workflows on an ongoing basis.'],
    ];
}

function amatchless_img($file) {
    return get_template_directory_uri() . '/assets/img/' . $file;
}

// The one client list: the home page ticker, the blog "Trusted by" line and the ad landing page brand strip
// all read it. [name, what we do, link]. Clients with a case study have 'case' => slug (shown in Selected Work);
// the rest appear under "Also working with" on /work/. Add a new client here and it shows everywhere.
function amatchless_clients() {
    return [
        ['name' => 'Isola',             'case' => 'isola'],
        ['name' => 'AleuCo',            'case' => 'aleuco'],
        ['name' => "Bailey's Blossoms", 'case' => 'baileys-blossoms'],
        ['name' => 'Moment',            'case' => 'moment'],
        ['name' => 'Haliburton Forest', 'case' => 'haliburton-forest'],
        ['name' => 'The Golden Months', 'case' => 'the-golden-months'],
        ['name' => 'Khilonaa',    'svc' => 'SOCIAL MEDIA · META ADS', 'url' => 'https://khilonaa.com/'],
        ['name' => 'Suman Didi',  'svc' => 'SOCIAL MEDIA',            'url' => 'https://www.instagram.com/dydsumandidi/'],
        ['name' => 'Vihan Sales', 'svc' => 'META ADS',                'url' => 'https://www.facebook.com/profile.php?id=100070857775705'],
    ];
}
function amatchless_client_names() {
    return array_column(amatchless_clients(), 'name');
}

/* ── Theme Setup ─────────────────────────────────────────────── */
function amatchless_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');
    register_nav_menus(['primary' => __('Primary Menu', 'amatchless')]);
}
add_action('after_setup_theme', 'amatchless_setup');

/* ── Links and assets in the page templates ──────────────────── */
// Echo a link to a path on this site, such as amx_link('/services/').
function amx_link($path) {
    echo esc_url(home_url($path));
}
// Echo the URL of a file in assets/, such as amx_asset('images/isola-resort-look.jpg').
function amx_asset($file) {
    echo esc_url(get_template_directory_uri() . '/assets/' . $file);
}

// The main-menu section the current page belongs to (its header link is marked as the current page).
function amx_section() {
    if (is_front_page()) return 'home';
    if (is_home() || is_category() || is_tag()) return 'blog';
    if (amatchless_current_case()) return 'work';
    if (is_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        if ($slug === 'services' || isset(amatchless_section_pages()[$slug])) return 'services';
        if (in_array($slug, ['work', 'about', 'careers', 'contact'], true)) return $slug;
    }
    return '';
}
function amx_current($section) {
    if (amx_section() === $section) echo ' aria-current="page"';
}

// A heading split into one span per word: the design's scripts animate [data-lock] headings word by word.
function amx_words($text) {
    $words = preg_split('/\s+/u', trim(wp_strip_all_tags($text)));
    return implode(' ', array_map(fn($w) => '<span style="display: inline-block">' . esc_html($w) . '</span>', $words));
}

/* ── Enqueue Styles & Scripts ────────────────────────────────── */
// Main site: the 4.0.0 design (site.css, 3d.js, site.js and one page script) plus track.js (lead form, GA4 events,
// Calendly popup, cookie banner). Ad landing pages and /thank-you/ keep the 3.x look: legacy.css and legacy.js,
// plus landing.css/js from inc/landing.php.
function amatchless_assets() {
    $uri  = get_template_directory_uri();
    $ajax = [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('amatchless_contact_nonce'),
        'email' => AMATCHLESS_EMAIL,
    ];
    if (amatchless_is_ad_page()) {
        wp_enqueue_style('amatchless-site', $uri . '/assets/css/legacy.css', [], AMATCHLESS_VERSION);
        wp_enqueue_script('amatchless-legacy', $uri . '/assets/js/legacy.js', [], AMATCHLESS_VERSION, true);
        wp_localize_script('amatchless-legacy', 'amatchlessAjax', $ajax);
        return;
    }
    $defer = ['strategy' => 'defer', 'in_footer' => true];
    wp_enqueue_style('amatchless-site', $uri . '/assets/css/site.css', [], AMATCHLESS_VERSION);
    wp_enqueue_style('amatchless-wp', $uri . '/assets/css/wp.css', ['amatchless-site'], AMATCHLESS_VERSION);
    wp_enqueue_script('amatchless-3d', $uri . '/assets/js/3d.js', [], AMATCHLESS_VERSION, $defer);
    wp_enqueue_script('amatchless-site', $uri . '/assets/js/site.js', ['amatchless-3d'], AMATCHLESS_VERSION, $defer);
    $page = is_front_page() ? 'home' : (is_page('services') ? 'services' : (is_home() ? 'blog' : ''));
    if ($page) wp_enqueue_script('amatchless-' . $page, $uri . '/assets/js/' . $page . '.js', ['amatchless-site'], AMATCHLESS_VERSION, $defer);
    wp_enqueue_script('amatchless-track', $uri . '/assets/js/track.js', [], AMATCHLESS_VERSION, $defer);
    wp_localize_script('amatchless-track', 'amatchlessAjax', $ajax);
}
add_action('wp_enqueue_scripts', 'amatchless_assets');

/* ── Fonts: self-hosted ──────────────────────────────────────── */
// Main site: Geist (its @font-face rules are in site.css). Ad pages: Bricolage Grotesque and DM Sans, inlined from fonts.css.
function amatchless_fonts() {
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    if (!amatchless_is_ad_page()) {
        echo '<link rel="preload" href="' . esc_url($uri . '/assets/fonts/geist-latin.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
        return;
    }
    foreach (['BricolageGrotesque-latin', 'DMSans-latin'] as $f) {
        echo '<link rel="preload" href="' . esc_url($uri . '/assets/fonts/' . $f . '.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
    }
    $css = @file_get_contents($dir . '/assets/css/fonts.css');
    if ($css) {
        echo '<style id="amatchless-fonts">' . str_replace('../fonts/', $uri . '/assets/fonts/', $css) . '</style>' . "\n";
    }
}
add_action('wp_head', 'amatchless_fonts', 2);

/* ── Preconnect Hints ────────────────────────────────────────── */
function amatchless_preconnect() {
    // Flag JS early so entrance animations never hide content when scripts fail.
    echo '<script>document.documentElement.classList.add(\'js\');</script>' . "\n";
}
add_action('wp_head', 'amatchless_preconnect', 1);

/* ── Canonical URL ───────────────────────────────────────────── */
function amatchless_canonical() {
    // Only output when Yoast hasn't already (Yoast outputs canonical at priority 10+)
    if (function_exists('wpseo_init')) return;
    if (is_front_page()) {
        echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '">' . "\n";
    } elseif (is_singular()) {
        echo '<link rel="canonical" href="' . esc_url(get_permalink()) . '">' . "\n";
    }
}
add_action('wp_head', 'amatchless_canonical', 5);

/* ── Open Graph / Twitter Meta ───────────────────────────────── */
function amatchless_og_meta() {
    // Only add when Yoast hasn't covered it
    if (function_exists('wpseo_init')) return;
    if (is_front_page()) {
        $title       = 'Software, AI & Digital Marketing Partner in New Delhi | Amatchless';
        $description = 'Amatchless is a one-stop partner for business growth. We understand your business and its pain points, then build custom software, AI and automation to make it more efficient, and grow it with SEO, digital, influencer and content marketing.';
        $url         = home_url('/');
    } elseif (is_singular()) {
        $title       = get_the_title() . ' | Amatchless';
        $description = has_excerpt() ? get_the_excerpt() : wp_trim_words(get_the_content(), 30, '...');
        $url         = get_permalink();
    } else {
        return;
    }
    echo '<meta property="og:locale" content="en_IN">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:site_name" content="Amatchless">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
}
add_action('wp_head', 'amatchless_og_meta', 5);

/* ── Blog page, categories and the post editor live in inc/blog.php ── */
require_once get_template_directory() . '/inc/blog.php';

/* ── Case study story pages (/work/{project}/) live in inc/cases.php ── */
require_once get_template_directory() . '/inc/cases.php';

/* ── Client testimonials (drafts until each client signs off) live in inc/testimonials.php ── */
require_once get_template_directory() . '/inc/testimonials.php';

/* ── SEO titles, descriptions, share image and schema live in inc/seo.php ── */
require_once get_template_directory() . '/inc/seo.php';

/* ── Contact Form AJAX ───────────────────────────────────────── */
require_once get_template_directory() . '/inc/leads.php';

/* ── Ad landing pages (/lp/…/), /thank-you/, their lead form, Google Sheet and Conversions API live in inc/landing.php ── */
require_once get_template_directory() . '/inc/landing.php';

/* ── /llms.txt (site guide for AI assistants) lives in inc/llms.php ── */
require_once get_template_directory() . '/inc/llms.php';

/* ── 301s from old and short service URLs to the service pages live in inc/redirects.php ── */
require_once get_template_directory() . '/inc/redirects.php';

/* ── Blog posts and legal pages: heading ids and the contents list (inc/prose.php) ── */
require_once get_template_directory() . '/inc/prose.php';

/* ── Careers: open roles and their job listing schema (inc/careers.php) ── */
require_once get_template_directory() . '/inc/careers.php';

function amatchless_contact_submit() {
    check_ajax_referer('amatchless_contact_nonce', 'nonce');

    $name    = sanitize_text_field(wp_unslash($_POST['name']    ?? ''));
    $email   = sanitize_email(wp_unslash($_POST['email']        ?? ''));
    $company = sanitize_text_field(wp_unslash($_POST['company'] ?? ''));
    $phone   = sanitize_text_field(wp_unslash($_POST['phone']   ?? ''));
    $service = sanitize_text_field(wp_unslash($_POST['service'] ?? ''));
    $budget  = sanitize_text_field(wp_unslash($_POST['budget']  ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    $ip      = sanitize_text_field($_SERVER['REMOTE_ADDR'] ?? '');

    if (empty($name) || !is_email($email) || empty($message)) {
        wp_send_json_error(['message' => 'Please fill in all required fields correctly.']);
    }

    // Save first, so the lead is in wp-admin → Leads even if the email fails.
    $lead_id = amatchless_save_lead(compact('name', 'email', 'company', 'phone', 'service', 'budget', 'message', 'ip'));

    $subject = $company !== '' ? "New Lead: {$name} from {$company}" : "New Lead: {$name}";
    if (str_starts_with($service, 'Careers')) $subject = "Careers application: {$name}";
    $body    = "New discovery call enquiry from amatchless.com\n\n"
             . "Name:    {$name}\n"
             . "Company: {$company}\n"
             . "Email:   {$email}\n"
             . "Phone:   {$phone}\n"
             . "Service: {$service}\n"
             . "Budget:  {$budget}\n\n"
             . "Message:\n{$message}\n\n"
             . "IP: {$ip}\n"
             . "Submitted: " . current_time('mysql')
             . ($lead_id ? "\n\nView in admin: " . admin_url('post.php?post=' . $lead_id . '&action=edit') : '');

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'From: Amatchless Website <noreply@amatchless.com>',
        'Reply-To: ' . $email,
    ];

    $sent = wp_mail(AMATCHLESS_EMAIL, $subject, $body, $headers);
    if ($lead_id) {
        update_post_meta($lead_id, '_lead_emailed', $sent ? 'Yes' : 'No — sending failed');
    }

    if (!$lead_id && !$sent) {
        wp_send_json_error(['message' => 'Sorry, something went wrong. Please email us at ' . AMATCHLESS_EMAIL . '.']);
    }
    wp_send_json_success(['message' => 'Success']);
}
add_action('wp_ajax_nopriv_amatchless_contact', 'amatchless_contact_submit');
add_action('wp_ajax_amatchless_contact', 'amatchless_contact_submit');

// Send site mail with an amatchless.com return path, so SPF checks the domain the email claims to be from.
function amatchless_mail_sender($phpmailer) {
    if (!$phpmailer->Sender && str_ends_with(strtolower($phpmailer->From), '@amatchless.com')) {
        $phpmailer->Sender = $phpmailer->From;
    }
}
add_action('phpmailer_init', 'amatchless_mail_sender');

/* ── Excerpt ──────────────────────────────────────────────────── */
function amatchless_excerpt_length() { return 22; }
add_filter('excerpt_length', 'amatchless_excerpt_length');
function amatchless_excerpt_more() { return '&hellip;'; }
add_filter('excerpt_more', 'amatchless_excerpt_more');

/* ── Performance ──────────────────────────────────────────────── */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');

/* ── Security: Disable XML-RPC ───────────────────────────────── */
add_filter('xmlrpc_enabled', '__return_false');
add_filter('wp_xmlrpc_server_class', '__return_false');
remove_action('wp_head', 'wp_generator');

/* ── Security: Hide WP version from scripts/styles ──────────── */
// Strip only the WordPress core version; theme assets keep their own ?ver= so caches refresh on update.
function amatchless_remove_version($src) {
    if (strpos($src, 'ver=' . get_bloginfo('version')) !== false) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src',  'amatchless_remove_version', 9999);
add_filter('script_loader_src', 'amatchless_remove_version', 9999);

/* ── Security: Obfuscate login error messages ───────────────── */
function amatchless_login_error() {
    return 'Invalid credentials. Please try again.';
}
add_filter('login_errors', 'amatchless_login_error');

/* ── Security: Disable user enumeration via REST API ────────── */
function amatchless_disable_rest_user_enum($endpoints) {
    // Signed-in writers keep the endpoints: the block editor loads the current user and the author picker from them.
    if (current_user_can('edit_posts')) {
        return $endpoints;
    }
    if (isset($endpoints['/wp/v2/users'])) {
        unset($endpoints['/wp/v2/users']);
    }
    if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)'])) {
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
}
add_filter('rest_endpoints', 'amatchless_disable_rest_user_enum');

/* ── Security: Restrict REST API to authenticated users ─────── */
function amatchless_rest_auth($result) {
    if (!empty($result)) return $result;
    // Allow public access to specific namespaces only
    $allowed = ['contact-form-7', 'yoast', 'wp/v2/posts', 'wp/v2/pages', 'wp/v2/categories'];
    $route = $GLOBALS['wp']->query_vars['rest_route'] ?? '';
    foreach ($allowed as $ns) {
        if (strpos($route, $ns) !== false) return $result;
    }
    // For everything else, require authentication
    if (!is_user_logged_in() && strpos($route, 'users') !== false) {
        return new WP_Error('rest_not_logged_in', 'You must be logged in to access this resource.', ['status' => 401]);
    }
    return $result;
}
add_filter('rest_authentication_errors', 'amatchless_rest_auth');

/* ── Security: HTTP Security Headers via PHP (backup) ───────── */
// connect.facebook.net and www.facebook.com are allowed for the Meta Pixel, which loads through Tag Manager.
// challenges.cloudflare.com is the Turnstile spam check on the ad landing page form; calendly.com is the booking embed on /thank-you/ and the booking popup on every page.
function amatchless_security_headers() {
    if (!is_admin() && !headers_sent()) {
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.googletagmanager.com https://www.google-analytics.com https://connect.facebook.net https://challenges.cloudflare.com https://assets.calendly.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://assets.calendly.com; font-src 'self' https://fonts.gstatic.com data:; img-src 'self' data: https: https://www.googletagmanager.com https://www.google-analytics.com; connect-src 'self' https://www.googletagmanager.com https://www.google-analytics.com https://analytics.google.com https://region1.google-analytics.com https://*.google-analytics.com https://*.analytics.google.com https://stats.g.doubleclick.net https://www.facebook.com https://connect.facebook.net https://challenges.cloudflare.com https://calendly.com; frame-src 'self' https://www.googletagmanager.com https://www.facebook.com https://challenges.cloudflare.com https://calendly.com https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com; frame-ancestors 'self'; base-uri 'self'; form-action 'self' https://amatchless.com https://www.facebook.com");
    }
}
add_action('send_headers', 'amatchless_security_headers');

/* ── Security: Disable author archive URL redirect ──────────── */
function amatchless_block_author_enum() {
    if (!is_admin() && isset($_GET['author'])) {
        wp_redirect(home_url('/'), 301);
        exit;
    }
}
add_action('init', 'amatchless_block_author_enum');

/* ── Security: Add nonce to admin AJAX URL ───────────────────── */
function amatchless_heartbeat_settings($settings) {
    $settings['interval'] = 60; // reduce heartbeat from 15s to 60s
    return $settings;
}
add_filter('heartbeat_settings', 'amatchless_heartbeat_settings');

/* ── Favicon (the Amatchless logo) ───────────────────────────── */
// Replaces any Site Icon set under Appearance → Customize, so the logo is always used.
remove_action('wp_head', 'wp_site_icon', 99);
function amatchless_favicon_tags() {
    $dir = get_template_directory_uri() . '/assets/icons/';
    echo '<link rel="icon" href="' . esc_url($dir . 'favicon.ico') . '" sizes="48x48">' . "\n";
    echo '<link rel="icon" href="' . esc_url($dir . 'favicon.svg') . '" type="image/svg+xml">' . "\n";
    echo '<link rel="icon" type="image/png" href="' . esc_url($dir . 'favicon-32.png') . '" sizes="32x32">' . "\n";
    echo '<link rel="icon" type="image/png" href="' . esc_url($dir . 'icon-192.png') . '" sizes="192x192">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($dir . 'apple-touch-icon.png') . '">' . "\n";
}
add_action('wp_head', 'amatchless_favicon_tags', 99);
add_action('login_head', 'amatchless_favicon_tags');
add_action('admin_head', 'amatchless_favicon_tags');

// Browsers still ask for /favicon.ico directly; answer with the logo icon.
add_action('do_faviconico', function () {
    $file = get_template_directory() . '/assets/icons/favicon.ico';
    if (!is_readable($file)) return;
    header('Content-Type: image/x-icon');
    header('Cache-Control: public, max-age=604800');
    readfile($file);
    exit;
});

// Author name for article pages: a login-style display name (such as the default admin account) reads as "Amatchless".
function amatchless_author_name() {
    $name  = get_the_author();
    $login = get_the_author_meta('user_login');
    return (!$name || $name === $login) ? 'Amatchless' : $name;
}
