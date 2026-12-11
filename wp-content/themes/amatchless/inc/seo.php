<?php
/**
 * SEO: page titles and descriptions, share image, structured data.
 * Values here override Yoast's stored ones for the main pages so they live in git.
 */

function amatchless_seo_map() {
    $cases = [];
    foreach (amatchless_cases() as $slug => $c) {
        $cases['case-' . $slug] = ['title' => $c['seo_title'], 'desc' => $c['seo_desc']];
    }
    return $cases + [
        'home' => [
            'title' => 'Custom Software, AI & Marketing Partner | Amatchless',
            'desc'  => 'We learn your business and its pain points, then build custom software, AI and automation, and grow it with SEO and marketing. Book a discovery call.',
        ],
        'services' => [
            'title' => 'Services: Software, AI, Automation & Marketing | Amatchless',
            'desc'  => 'From business discovery and custom software to AI, process automation, SEO, ads, influencer and content marketing. One team, one plan.',
        ],
        'business-consultancy' => [
            'title' => 'Business Consultancy Services in India | Amatchless',
            'desc'  => 'Business consultancy for growing companies: strategic planning, process optimisation and growth advisory, then one team to build it. Book a free call.',
        ],
        'google-meta-ads' => [
            'title' => 'Google Ads & Meta Ads Agency in India | Amatchless',
            'desc'  => 'PPC management in India built for ROAS: Google Search, Shopping, YouTube and Meta (Facebook & Instagram) ads, landing pages and tracking. Get a free ads audit.',
        ],
        'work' => [
            'title' => 'Our Work: Brands, Creators & Businesses We Help | Amatchless',
            'desc'  => "Case studies from Isola, AleuCo, Bailey's Blossoms, Moment and Haliburton Forest: software, automation and marketing in practice.",
        ],
        'about' => [
            'title' => 'About Amatchless | One Partner for the Whole Business',
            'desc'  => 'Amatchless is one team for creative, media and code. We understand your business first, then build and market what helps it run leaner and grow faster.',
        ],
        'ai-automation' => [
            'title' => 'AI & Automation for Business | Amatchless',
            'desc'  => 'Practical AI and automation that cut manual work in sales, HR and onboarding, plus custom software built around how your business runs.',
        ],
        'contact' => [
            'title' => 'Contact Amatchless | Book a Discovery Call',
            'desc'  => 'Book a free 30-minute discovery call, email info@amatchless.com or message us on WhatsApp. One team for software, AI and marketing replies within 24 hours.',
        ],
        'careers' => [
            'title' => 'Careers at Amatchless | Join Our Digital Marketing Team',
            'desc'  => 'Work on social media and Meta ads for real brands in a small, growing team. See open roles or send a speculative application to Amatchless.',
        ],
        'blog' => [
            'title' => 'Blog: Ideas on Brand, Growth & Automation | Amatchless',
            'desc'  => 'Practical articles on branding, paid ads and marketing automation for businesses and creators.',
        ],
    ];
}

function amatchless_seo_key() {
    if (is_front_page()) return 'home';
    if (is_home()) return 'blog';
    if ($case = amatchless_current_case()) return 'case-' . $case['slug'];
    if (is_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        if (isset(amatchless_seo_map()[$slug])) return $slug;
    }
    return '';
}

function amatchless_seo_field($field, $fallback) {
    $key = amatchless_seo_key();
    $map = amatchless_seo_map();
    return ($key && isset($map[$key][$field])) ? $map[$key][$field] : $fallback;
}

function amatchless_seo_image() {
    return get_template_directory_uri() . '/assets/og-image.jpg';
}

// Yoast: override titles, descriptions and share image when Yoast is active.
add_filter('wpseo_title',               fn($v) => amatchless_seo_field('title', $v));
add_filter('wpseo_opengraph_title',     fn($v) => amatchless_seo_field('title', $v));
add_filter('wpseo_twitter_title',       fn($v) => amatchless_seo_field('title', $v));
add_filter('wpseo_metadesc',            fn($v) => amatchless_seo_field('desc', $v));
add_filter('wpseo_opengraph_desc',      fn($v) => amatchless_seo_field('desc', $v));
add_filter('wpseo_twitter_description', fn($v) => amatchless_seo_field('desc', $v));
add_filter('wpseo_opengraph_image',     function ($v) { return $v ?: amatchless_seo_image(); });
add_filter('wpseo_twitter_image',       function ($v) { return $v ?: amatchless_seo_image(); });
add_filter('wpseo_add_opengraph_images', function ($images) {
    if (is_front_page() || is_home() || is_page()) {
        $images->add_image(['url' => amatchless_seo_image(), 'width' => 1200, 'height' => 630, 'type' => 'image/jpeg']);
    }
    return $images;
});

// Without Yoast: plain title and description for the main pages.
add_filter('pre_get_document_title', function ($t) {
    if (function_exists('wpseo_init')) return $t;
    return amatchless_seo_key() ? amatchless_seo_field('title', $t) : $t;
});
add_action('wp_head', function () {
    if (function_exists('wpseo_init')) return;
    $d = amatchless_seo_key() ? amatchless_seo_field('desc', '') : '';
    if ($d) echo '<meta name="description" content="' . esc_attr($d) . '">' . "\n";
}, 4);

/* ── Structured data (home page): only facts the owner has confirmed ── */
function amatchless_schema() {
    if (!is_front_page()) return;

    $org = [
        '@type'       => 'Organization',
        '@id'         => 'https://amatchless.com/#organization',
        'name'        => 'Amatchless',
        'url'         => 'https://amatchless.com/',
        'logo'        => ['@type' => 'ImageObject', 'url' => get_template_directory_uri() . '/assets/icons/icon-512.png', 'width' => 512, 'height' => 512],
        'image'       => amatchless_seo_image(),
        'description' => 'Amatchless is a one-stop partner for custom software, AI and automation, and marketing. We learn your business and its pain points, then build what makes it efficient and market it to grow.',
        'email'       => AMATCHLESS_EMAIL,
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Delhi',
            'addressRegion'   => 'Delhi',
            'addressCountry'  => 'IN',
        ],
        'sameAs'      => ['https://www.instagram.com/amatchless_/', 'https://www.facebook.com/amatchless', 'https://www.linkedin.com/company/amatchless'],
        'knowsAbout'  => ['Custom software', 'AI and automation', 'SEO', 'Digital marketing', 'Influencer marketing', 'Content marketing'],
    ];

    $services = ['Business discovery and strategy', 'Custom software and web', 'AI solutions', 'Process automation', 'SEO', 'Digital marketing and ads', 'Influencer marketing', 'Content, social and branding'];
    $graph = [$org, [
        '@type'      => 'WebSite',
        '@id'        => 'https://amatchless.com/#website',
        'name'       => 'Amatchless',
        'url'        => 'https://amatchless.com/',
        'inLanguage' => 'en-IN',
        'publisher'  => ['@id' => 'https://amatchless.com/#organization'],
    ], [
        '@type'       => 'WebPage',
        '@id'         => 'https://amatchless.com/#webpage',
        'url'         => 'https://amatchless.com/',
        'name'        => amatchless_seo_map()['home']['title'],
        'description' => amatchless_seo_map()['home']['desc'],
        'isPartOf'    => ['@id' => 'https://amatchless.com/#website'],
        'about'       => ['@id' => 'https://amatchless.com/#organization'],
        'inLanguage'  => 'en-IN',
    ], [
        '@type'       => 'ItemList',
        '@id'         => 'https://amatchless.com/#services',
        'name'        => 'Amatchless services',
        'itemListElement' => array_map(function ($n, $i) {
            return ['@type' => 'ListItem', 'position' => $i + 1, 'item' => ['@type' => 'Service', 'name' => $n, 'provider' => ['@id' => 'https://amatchless.com/#organization']]];
        }, $services, array_keys($services)),
    ]];

    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'amatchless_schema');

/* ── FAQ structured data: the services page is the one marked up, since contact shows the same questions ── */
function amatchless_faq_schema() {
    if (amatchless_seo_key() !== 'services') return;
    $url = amatchless_page_url('services');
    $faq = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        '@id'        => $url . '#faq',
        'url'        => $url,
        'inLanguage' => 'en-IN',
        'mainEntity' => array_map(function ($qa) {
            return ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]];
        }, amatchless_faqs()),
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'amatchless_faq_schema');

/* ── /business-consultancy/: Service and FAQ structured data, built from the same copy the page shows ── */
function amatchless_consultancy_schema() {
    if (amatchless_seo_key() !== 'business-consultancy') return;
    $url  = amatchless_page_url('business-consultancy');
    $seo  = amatchless_seo_map()['business-consultancy'];
    $org  = ['@id' => 'https://amatchless.com/#organization'];
    $subs = ['Strategic planning', 'Business diagnostic and audit', 'Process optimisation', 'Digital transformation roadmap', 'Growth advisory', 'Go-to-market and marketing strategy'];
    // Yoast already outputs the WebPage and breadcrumb for every page, so only the Service and FAQ are added here.
    $graph = [[
        '@type'       => 'Service',
        '@id'         => $url . '#service',
        'name'        => 'Business Consultancy',
        'serviceType' => 'Business consulting',
        'description' => $seo['desc'],
        'url'         => $url,
        'provider'    => [
            '@type' => 'Organization',
            '@id'   => $org['@id'],
            'name'  => 'Amatchless',
            'url'   => 'https://amatchless.com/',
            'email' => AMATCHLESS_EMAIL,
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Delhi', 'addressRegion' => 'Delhi', 'addressCountry' => 'IN'],
        ],
        'areaServed'  => [['@type' => 'Country', 'name' => 'India'], ['@type' => 'Country', 'name' => 'United States'], ['@type' => 'Country', 'name' => 'Canada']],
        'audience'    => ['@type' => 'BusinessAudience', 'audienceType' => 'Founders, SMEs, startups and D2C brands'],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name'  => 'Business consulting services',
            'itemListElement' => array_map(function ($n) use ($org) {
                return ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $n, 'provider' => $org]];
            }, $subs),
        ],
    ], [
        '@type'      => 'FAQPage',
        '@id'        => $url . '#faq',
        'url'        => $url,
        'inLanguage' => 'en-IN',
        'mainEntity' => array_map(function ($qa) {
            return ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]];
        }, amatchless_consultancy_faqs()),
    ]];
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'amatchless_consultancy_schema');

/* ── /google-meta-ads/: Service and FAQ structured data, built from the same copy the page shows ── */
function amatchless_ads_schema() {
    if (amatchless_seo_key() !== 'google-meta-ads') return;
    $url  = amatchless_page_url('google-meta-ads');
    $seo  = amatchless_seo_map()['google-meta-ads'];
    $org  = ['@id' => 'https://amatchless.com/#organization'];
    $subs = ['Google Search Ads', 'Google Shopping and Performance Max', 'Google Display Ads', 'YouTube Ads', 'Meta Ads (Facebook and Instagram)', 'Remarketing', 'Landing page optimisation', 'Conversion tracking'];
    // Yoast already outputs the WebPage and breadcrumb for every page, so only the Service and FAQ are added here.
    $graph = [[
        '@type'       => 'Service',
        '@id'         => $url . '#service',
        'name'        => 'Google Ads and Meta Ads Management',
        'alternateName' => ['PPC management', 'Paid advertising', 'Facebook Ads management'],
        'serviceType' => 'Pay-per-click advertising management',
        'description' => $seo['desc'],
        'url'         => $url,
        'provider'    => [
            '@type' => 'Organization',
            '@id'   => $org['@id'],
            'name'  => 'Amatchless',
            'url'   => 'https://amatchless.com/',
            'email' => AMATCHLESS_EMAIL,
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Delhi', 'addressRegion' => 'Delhi', 'addressCountry' => 'IN'],
        ],
        'areaServed'  => [['@type' => 'Country', 'name' => 'India'], ['@type' => 'Country', 'name' => 'United States'], ['@type' => 'Country', 'name' => 'Canada']],
        'audience'    => ['@type' => 'BusinessAudience', 'audienceType' => 'D2C and e-commerce brands, local and service businesses, founders and creators'],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name'  => 'Paid advertising services',
            'itemListElement' => array_map(function ($n) use ($org) {
                return ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $n, 'provider' => $org]];
            }, $subs),
        ],
    ], [
        '@type'      => 'FAQPage',
        '@id'        => $url . '#faq',
        'url'        => $url,
        'inLanguage' => 'en-IN',
        'mainEntity' => array_map(function ($qa) {
            return ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]];
        }, amatchless_ads_faqs()),
    ]];
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'amatchless_ads_schema');
