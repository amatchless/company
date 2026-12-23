<?php
/**
 * /llms.txt: a plain Markdown guide to the site for AI assistants and LLM crawlers (llmstxt.org).
 *
 * - The intro, services and facts are written here (edit amatchless_llms_intro() to change the wording).
 * - Section pages, case studies, FAQ and blog posts are read from the same functions the site uses,
 *   so a new case study, client or post shows up here without touching this file.
 * - Ad landing pages and /thank-you/ are left out on purpose (they are noindex).
 * - Yoast SEO's own llms.txt generator is switched off below, because it writes a physical llms.txt
 *   file that the web server would serve instead of this one. deploy-theme-3.23.0.sh removes that file.
 */
defined('ABSPATH') || exit;

// Hand-written part: who we are, who we help, how we work and what we do. Plain Markdown.
function amatchless_llms_intro() {
    return <<<MD
# Amatchless

> Amatchless is a digital agency based in Delhi, India, and a one-stop partner for custom software, AI and automation, and marketing. We learn how a business works and where it is losing time, money or customers, then build what makes it efficient (software, AI tools, automations) and market it to grow (SEO, ads, influencer, content and social). One senior team plans and delivers all of it, for businesses, founders and creators in India, the US and Canada.

## About Amatchless

Amatchless ("peerless by name, relentless by nature") was started to be the one partner a business needs to run better and grow faster. Most businesses juggle a developer here, a marketing freelancer there and a stack of tools that don't talk to each other. Amatchless replaces that with one team that understands the business first, suggests how to make it more efficient, and then builds and runs the fix with the client.

What makes us different:

- Understand first: every plan starts with the client's business and its real pain points, not a template.
- One accountable team: strategy, software, AI and marketing in one room, with one point of contact.
- Systems that scale: we automate the repeatable work so growth doesn't depend on hustle.
- Honest partnership: clear reporting, straight talk and no jargon.
- Senior team, direct access: clients work 1:1 with the people doing the work.

At a glance:

- Based in: Delhi, India. Working with clients worldwide.
- Countries served: India, the United States and Canada.
- Services: 8 core services under one roof, across software, AI, automation and marketing.
- Results: 4x return on ad spend delivered on Meta ads for a D2C clothing brand.

## Who we help

- Businesses and founders, from local shops to funded startups: we find what is slowing the business down, then fix it with custom software, AI and automation, and marketing that brings in qualified leads.
- D2C and e-commerce brands: online stores, Meta and Google ads built for return on ad spend, creative testing and conversion tracking.
- Service and local businesses (studios, salons, travel and hospitality): SEO, Google Maps and review growth, visibility in AI answers, booking and lead-handling automation.
- Creators and influencers: audience growth, brand deals through influencer marketing, and launching their own products and stores, with a team that treats their name as an asset.

## How we work

1. Understand (listen): we learn the business, its customers and where time and money leak, before suggesting anything. This starts with a free 30-minute discovery call.
2. Recommend (advise): a clear written plan of what to build, automate and market, ranked by impact on revenue and efficiency, with the price agreed before any commitment.
3. Build (deliver): software, AI, automations and campaigns go live, built by one team to one plan.
4. Scale (improve): we measure, refine and automate what works, so results build on themselves.

Enquiries get a reply within 24 hours. Ownership of software, access and data handling are agreed in writing before work starts.
MD;
}

// The nine services, one per service page, in the order of the header's Services dropdown:
// slug => [what it is, what it includes]. The name and link come from amatchless_nav_services().
function amatchless_llms_services() {
    return [
        'business-discovery-strategy' => ['We learn how the business operates, find the pain points and bottlenecks, and hand over a clear plan to run leaner and grow faster.', 'Business model and market review, competitor analysis, customer personas, digital audit, prioritised roadmap and go-to-market plan.'],
        'business-consultancy'        => ['Senior, ongoing advice for growing companies on strategy, operations and growth, with one team to carry out what is agreed.', 'Strategic planning, process optimisation, growth advisory, KPIs and reviews, hands-on help putting the plan into action.'],
        'custom-software-web'         => ['Websites, online stores, web apps, portals and dashboards built around how the business actually works, not the other way round.', 'Custom WordPress sites, web apps, WooCommerce and Shopify stores, booking systems, client portals, landing pages, integrations, maintenance.'],
        'ai-automation'               => ['AI assistants and automations that connect existing tools and take repeatable work off the team, so it runs on its own.', 'AI chat and enquiry assistants, lead capture and instant follow-up, CRM and sheet sync, WhatsApp and email automation, reporting, Zapier, Make and n8n workflows.'],
        'google-meta-ads'             => ['Google and Meta (Facebook and Instagram) campaigns built for return on ad spend across Search, Shopping, YouTube and Social.', 'Campaign strategy, ad creative and testing, landing pages, Meta Pixel and Conversions API, Google tag and conversion tracking, ROAS reporting.'],
        'seo-aeo-geo'                 => ['Ranking where buyers search: technical, on-page and local SEO, plus visibility in AI answers (answer engine and generative engine optimisation) such as Google AI Overviews and ChatGPT.', 'Technical SEO, keyword and content strategy, local SEO and Google Business Profile, Google Maps and reviews, content AI assistants can find and quote.'],
        'social-media-management'     => ['Social media content, posting and community management for brands and founders, with brand identity and storytelling that earn attention.', 'Instagram, LinkedIn, Facebook and YouTube content, content calendars, graphic design, short-form video and editing, community management, reports.'],
        'influencer-marketing'        => ['Creators and campaigns matched to the brand, so the right audiences hear about it from voices they trust, tracked on sales rather than likes.', 'Creator search and shortlists, outreach and negotiation, content briefs and disclosure, campaign management, sales tracking.'],
        'marketplace-listings'        => ['Getting products live and selling on Amazon, Flipkart, Meesho and other Indian marketplaces, with listings built to be found, trusted and bought.', 'Seller account setup and approvals, catalogue and bulk listing, product images and A+ content, listing SEO, pricing, stock and order management, marketplace ads.'],
    ];
}

// Link text and descriptions can't contain Markdown link syntax or line breaks.
function amatchless_llms_clean($s) {
    $s = wp_strip_all_tags(html_entity_decode((string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $s = trim(preg_replace('/\s+/', ' ', $s));
    return str_replace(['[', ']'], ['(', ')'], $s);
}

function amatchless_llms_link($title, $url, $desc = '') {
    $line = '- [' . amatchless_llms_clean($title) . '](' . esc_url_raw($url) . ')';
    $desc = amatchless_llms_clean($desc);
    return $line . ($desc !== '' ? ': ' . $desc : '');
}

function amatchless_llms_txt() {
    $seo = amatchless_seo_map();
    $out = [amatchless_llms_intro(), ''];

    $out[] = '## Services';
    $out[] = '';
    $svc_names = [];
    foreach (amatchless_nav_services() as [, $items]) $svc_names += $items;
    foreach (amatchless_llms_services() as $slug => [$text, $incl]) {
        $out[] = '### [' . amatchless_llms_clean($svc_names[$slug][0] ?? $slug) . '](' . esc_url_raw(amatchless_page_url($slug)) . ')';
        $out[] = '';
        $out[] = $text;
        $out[] = '';
        $out[] = 'Includes: ' . $incl;
        $out[] = '';
    }

    // One page per service, in the same order as the header's Services dropdown.
    $service_pages = [];
    foreach (amatchless_nav_services() as [, $items]) $service_pages += $items;
    $out[] = '## Service pages';
    $out[] = '';
    $out[] = amatchless_llms_link('All services', amatchless_page_url('services'), $seo['services']['desc'] ?? '');
    foreach ($service_pages as $slug => [$title]) {
        $out[] = amatchless_llms_link($title, amatchless_page_url($slug), $seo[$slug]['desc'] ?? '');
    }
    $out[] = '';

    $out[] = '## Main pages';
    $out[] = '';
    $out[] = amatchless_llms_link('Home', home_url('/'), $seo['home']['desc']);
    foreach (amatchless_section_pages() as $slug => [$title]) {
        if ($slug === 'services' || isset($service_pages[$slug])) continue;
        $out[] = amatchless_llms_link($title, amatchless_page_url($slug), $seo[$slug]['desc'] ?? '');
    }
    if ($blog = amatchless_blog_url()) {
        $out[] = amatchless_llms_link('Blog', $blog, $seo['blog']['desc']);
    }
    $out[] = '';

    $out[] = '## Case studies';
    $out[] = '';
    foreach (amatchless_cases() as $slug => $c) {
        $title = $c['name'] . ': ' . $c['title'];
        $desc  = $c['seo_desc'] . (empty($c['services']) ? '' : ' Services: ' . implode(', ', $c['services']) . '.');
        $out[] = amatchless_llms_link($title, amatchless_case_url($slug), $desc);
    }
    $others = array_filter(amatchless_clients(), fn($c) => empty($c['case']));
    if ($others) {
        $out[] = '';
        $out[] = 'Also working with: ' . implode('; ', array_map(
            fn($c) => amatchless_llms_clean($c['name']) . (empty($c['svc']) ? '' : ' (' . str_replace('meta', 'Meta', strtolower(amatchless_llms_clean(str_replace(' · ', ', ', $c['svc'])))) . ')'),
            $others
        )) . '.';
    }
    $out[] = '';

    $posts = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 30, 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => false]);
    if ($posts) {
        $out[] = '## Blog articles';
        $out[] = '';
        foreach ($posts as $p) {
            $desc = get_post_meta($p->ID, '_yoast_wpseo_metadesc', true) ?: ($p->post_excerpt ?: wp_trim_words($p->post_content, 30, '…'));
            $out[] = amatchless_llms_link(get_the_title($p), get_permalink($p), $desc);
        }
        $out[] = '';
    }

    $out[] = '## FAQ';
    $out[] = '';
    foreach (amatchless_faqs() as [$q, $a]) {
        $out[] = '### ' . amatchless_llms_clean($q);
        $out[] = '';
        $out[] = amatchless_llms_clean($a);
        $out[] = '';
    }

    $out[] = '## Contact';
    $out[] = '';
    $out[] = '- Book a free 30-minute discovery call: ' . AMATCHLESS_CALENDLY;
    $out[] = '- Email: ' . AMATCHLESS_EMAIL;
    $out[] = '- Phone and WhatsApp: ' . AMATCHLESS_PHONE . ' (https://wa.me/' . ltrim(AMATCHLESS_PHONE_TEL, '+') . ')';
    $out[] = '- Enquiry form: ' . amatchless_page_url('contact');
    $out[] = '- Instagram: https://www.instagram.com/amatchless_/';
    $out[] = '- LinkedIn: https://www.linkedin.com/company/amatchless';
    $out[] = '- Facebook: https://www.facebook.com/amatchless';
    $out[] = '';

    $out[] = '## Optional';
    $out[] = '';
    $out[] = amatchless_llms_link('Privacy Policy', amatchless_privacy_url());
    $out[] = amatchless_llms_link('Terms', amatchless_terms_url());
    $out[] = amatchless_llms_link('Sitemap', home_url('/sitemap_index.xml'));

    return implode("\n", $out) . "\n";
}

// Serve it at /llms.txt (WordPress gets the request because no physical file exists).
function amatchless_llms_serve($wp) {
    if ($wp->request !== 'llms.txt') return;
    if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex');
    header('Cache-Control: public, max-age=3600');
    echo amatchless_llms_txt();
    exit;
}
add_action('parse_request', 'amatchless_llms_serve', 0);

// Keep Yoast's llms.txt generator off so it doesn't write a static llms.txt that would hide this one.
add_filter('option_wpseo', function ($v) {
    if (is_array($v)) $v['enable_llms_txt'] = false;
    return $v;
});
