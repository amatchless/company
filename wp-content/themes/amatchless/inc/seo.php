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
            'title' => 'Digital Marketing Agency in India, Software, AI | Amatchless',
            'desc'  => 'Digital marketing agency in India that also builds your software and AI: SEO, ads, social and influencer marketing, plus custom software. Book a free call.',
        ],
        'services' => [
            'title' => 'Digital Marketing, Software & AI Services | Amatchless',
            'desc'  => 'Digital marketing services plus software and AI under one team: business discovery, custom software, automation, SEO, ads, social and influencer marketing.',
        ],
        'business-consultancy' => [
            'title' => 'Business Consultant & Consultancy Services | Amatchless',
            'desc'  => 'Business consultant for growing companies in India: strategic planning, process optimisation and growth advisory, then one team to build it. Book a call.',
        ],
        'business-discovery-strategy' => [
            'title' => 'Business Strategy Consultant in India | Amatchless',
            'desc'  => 'Business strategy consultant in India: business model, market and competitor analysis, personas, digital audit, a strategic roadmap and go-to-market plan.',
        ],
        'seo-aeo-geo' => [
            'title' => 'SEO, AEO & GEO Agency in India | Amatchless',
            'desc'  => 'SEO services in India for Google, AI Overviews and ChatGPT: technical, on-page and local SEO plus answer and generative engine optimisation. Free audit.',
        ],
        'google-meta-ads' => [
            'title' => 'Performance Marketing Agency: Google & Meta Ads | Amatchless',
            'desc'  => 'Performance marketing agency in India: Google Search, Shopping, YouTube and Meta (Facebook & Instagram) ads, landing pages and tracking. Free ads audit.',
        ],
        'social-media-management' => [
            'title' => 'Social Media Marketing Agency in India | Amatchless',
            'desc'  => 'Social media marketing agency in India for brands and founders: Instagram, LinkedIn, Facebook and YouTube content, community, ads and reports. Free audit.',
        ],
        'custom-software-web' => [
            'title' => 'Custom Software & Website Development Company | Amatchless',
            'desc'  => 'Custom software and website development company in India: web apps, WordPress sites, WooCommerce and Shopify stores, landing pages and upkeep. Free audit.',
        ],
        'influencer-marketing' => [
            'title' => 'Influencer Marketing Agency in India | Amatchless',
            'desc'  => 'Influencer marketing company in India: Instagram and YouTube creators vetted, briefed and managed, with campaigns measured on sales. Free strategy call.',
        ],
        'marketplace-listings' => [
            'title' => 'Amazon, Flipkart & Meesho Listing Services | Amatchless',
            'desc'  => 'Marketplace listing services in India: Amazon, Flipkart and Meesho seller setup, product listings, images, listing SEO, stock and ads. Free audit.',
        ],
        'work' => [
            'title' => 'Digital Marketing Case Studies & Results | Amatchless',
            'desc'  => "Digital marketing case studies from Isola, AleuCo, Bailey's Blossoms, Moment and Haliburton Forest: software, automation and marketing in practice.",
        ],
        'about' => [
            'title' => 'About Amatchless | One Partner for the Whole Business',
            'desc'  => 'Amatchless is one team for creative, media and code. We understand your business first, then build and market what helps it run leaner and grow faster.',
        ],
        'ai-automation' => [
            'title' => 'AI Automation Agency India | Workflow Automation | Amatchless',
            'desc'  => 'AI automation agency for business process automation: marketing, sales and CRM, reporting, AI chatbots and Zapier, Make or n8n workflows. Free audit.',
        ],
        'contact' => [
            'title' => 'Contact Amatchless | Book a Discovery Call',
            'desc'  => 'Book a free 30-minute discovery call, email info@amatchless.com or message us on WhatsApp. One team for software, AI and marketing replies within 24 hours.',
        ],
        'careers' => [
            'title' => 'Digital Marketing Jobs in Delhi | Careers at Amatchless',
            'desc'  => 'Digital marketing jobs in Delhi: work on social media and Meta ads for real brands in a small, growing team. See open roles or apply to Amatchless.',
        ],
        'blog' => [
            'title' => 'Blog: Ideas on Brand, Growth & Automation | Amatchless',
            'desc'  => 'Practical articles on branding, paid ads and marketing automation for businesses and creators.',
        ],
        // Descriptions only: these pages keep the title WordPress or Yoast gives them.
        'privacy-policy' => [
            'desc'  => 'How Amatchless collects, uses and protects your personal data on amatchless.com, in our forms, ads and messages, and how to ask us to change or delete it.',
        ],
        'terms' => [
            'desc'  => 'The terms for using amatchless.com, run by Amatchless Private Limited: our services, discovery calls, content, liability and governing law.',
        ],
        // Blog posts: 'post-' + the post's slug.
        'post-first-profitable-ad' => [
            'desc'  => 'Running your first paid ad? Work out your break-even ROAS, make one clear offer, set up tracking and test small. Eight steps for creators and founders.',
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
    if (is_singular('post')) {
        $key = 'post-' . get_post_field('post_name', get_queried_object_id());
        if (isset(amatchless_seo_map()[$key])) return $key;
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

/* ── Service pages: Service and FAQ structured data, built from the same copy the page shows ── */
// Yoast already outputs the WebPage and breadcrumb for every page, so only the Service and FAQ are added here.
function amatchless_service_schema($key, array $service, array $subs, array $faqs) {
    $url = amatchless_page_url($key);
    $org = ['@id' => 'https://amatchless.com/#organization'];
    $graph = [array_merge([
        '@type'       => 'Service',
        '@id'         => $url . '#service',
        'description' => amatchless_seo_map()[$key]['desc'],
        'url'         => $url,
        'provider'    => [
            '@type' => 'Organization',
            '@id'   => $org['@id'],
            'name'  => 'Amatchless',
            'url'   => 'https://amatchless.com/',
            'email' => AMATCHLESS_EMAIL,
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Delhi', 'addressRegion' => 'Delhi', 'addressCountry' => 'IN'],
        ],
        'areaServed'  => [['@type' => 'Country', 'name' => 'India'], ['@type' => 'Country', 'name' => 'United Kingdom'], ['@type' => 'Country', 'name' => 'United States'], ['@type' => 'Country', 'name' => 'Canada'], ['@type' => 'Country', 'name' => 'Australia']],
    ], $service, [
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name'  => $service['name'] . ' services',
            'itemListElement' => array_map(function ($n) use ($org) {
                return ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $n, 'provider' => $org]];
            }, $subs),
        ],
    ]), [
        '@type'      => 'FAQPage',
        '@id'        => $url . '#faq',
        'url'        => $url,
        'inLanguage' => 'en-IN',
        'mainEntity' => array_map(function ($qa) {
            return ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]];
        }, $faqs),
    ]];
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}

function amatchless_service_page_schema() {
    $key = amatchless_seo_key();
    if ($key === 'business-consultancy') {
        amatchless_service_schema($key, [
            'name'        => 'Business Consultancy',
            'serviceType' => 'Business consulting',
            'audience'    => ['@type' => 'BusinessAudience', 'audienceType' => 'Founders, SMEs, startups and D2C brands'],
        ], ['Strategic planning', 'Business diagnostic and audit', 'Process optimisation', 'Digital transformation roadmap', 'Growth advisory', 'Go-to-market and marketing strategy'],
        amatchless_consultancy_faqs());
    } elseif ($key === 'business-discovery-strategy') {
        amatchless_service_schema($key, [
            'name'          => 'Business Discovery & Strategy',
            'alternateName' => ['Business strategy consulting', 'Business discovery services', 'Strategic roadmap', 'Go-to-market strategy'],
            'serviceType'   => 'Business strategy consulting',
            'audience'      => ['@type' => 'BusinessAudience', 'audienceType' => 'Founders, startups, SMEs and D2C brands'],
        ], ['Business model review', 'Market and competitor analysis', 'Customer persona mapping', 'Digital maturity audit', 'Strategic roadmap', 'Go-to-market plan'],
        amatchless_discovery_faqs());
    } elseif ($key === 'seo-aeo-geo') {
        amatchless_service_schema($key, [
            'name'          => 'SEO, AEO & GEO',
            'alternateName' => ['SEO services', 'Answer engine optimisation', 'Generative engine optimisation'],
            'serviceType'   => 'Search engine optimisation',
            'audience'      => ['@type' => 'BusinessAudience', 'audienceType' => 'Businesses, D2C brands, local service businesses and creators'],
        ], ['Technical SEO', 'On-page SEO and content', 'Local SEO', 'Answer engine optimisation (AEO)', 'Generative engine optimisation (GEO)', 'Link building and digital PR'],
        amatchless_seo_faqs());
    } elseif ($key === 'google-meta-ads') {
        amatchless_service_schema($key, [
            'name'          => 'Google Ads & Meta Ads Management',
            'alternateName' => ['PPC management', 'Paid advertising', 'Facebook Ads management'],
            'serviceType'   => 'Pay-per-click advertising management',
            'audience'      => ['@type' => 'BusinessAudience', 'audienceType' => 'D2C and e-commerce brands, local and service businesses, founders and creators'],
        ], ['Google Search Ads', 'Google Shopping and Performance Max', 'Google Display Ads', 'YouTube Ads', 'Meta Ads (Facebook and Instagram)', 'Remarketing', 'Landing page optimisation', 'Conversion tracking'],
        amatchless_ads_faqs());
    } elseif ($key === 'social-media-management') {
        amatchless_service_schema($key, [
            'name'          => 'Social Media Management',
            'alternateName' => ['Social media marketing', 'Instagram marketing', 'LinkedIn marketing'],
            'serviceType'   => 'Social media marketing',
            'audience'      => ['@type' => 'BusinessAudience', 'audienceType' => 'Brands, D2C companies, B2B businesses, founders and creators'],
        ], ['Social media strategy and planning', 'Social media content creation', 'Community management', 'Paid social advertising', 'Influencer coordination', 'Social media analytics and reporting', 'Instagram marketing', 'LinkedIn marketing', 'Facebook marketing', 'YouTube marketing'],
        amatchless_social_faqs());
    } elseif ($key === 'influencer-marketing') {
        amatchless_service_schema($key, [
            'name'          => 'Influencer Marketing',
            'alternateName' => ['Influencer marketing agency', 'Instagram influencer marketing', 'YouTube influencer marketing', 'Creator marketing'],
            'serviceType'   => 'Influencer marketing',
            'audience'      => ['@type' => 'BusinessAudience', 'audienceType' => 'D2C and consumer brands, B2B companies, founders and creators'],
        ], ['Influencer discovery and vetting', 'Influencer campaign strategy', 'Content briefing and creator coordination', 'Instagram influencer marketing', 'YouTube influencer marketing', 'LinkedIn creator marketing', 'Micro and macro influencer strategy', 'Influencer performance reporting'],
        amatchless_influencer_faqs());
    } elseif ($key === 'marketplace-listings') {
        amatchless_service_schema($key, [
            'name'          => 'Marketplace Listings',
            'alternateName' => ['Marketplace listing services', 'Amazon listing services', 'Flipkart listing services', 'Meesho listing services', 'E-commerce marketplace management'],
            'serviceType'   => 'E-commerce marketplace listing and management',
            'audience'      => ['@type' => 'BusinessAudience', 'audienceType' => 'D2C and consumer brands, manufacturers and sellers'],
        ], ['Marketplace seller account setup', 'Product catalogue and bulk listing', 'Product images and A+ content', 'Listing SEO and keywords', 'Pricing, stock and order management', 'Marketplace advertising', 'Amazon listing', 'Flipkart listing', 'Meesho listing'],
        amatchless_marketplace_faqs());
    } elseif ($key === 'ai-automation') {
        amatchless_service_schema($key, [
            'name'          => 'AI Automation',
            'alternateName' => ['Business automation services', 'Workflow automation', 'AI integration services'],
            'serviceType'   => 'Business process and workflow automation',
            'audience'      => ['@type' => 'BusinessAudience', 'audienceType' => 'Founders, SMEs, startups and D2C brands'],
        ], ['Marketing automation', 'Sales and CRM automation', 'Reporting and analytics automation', 'AI-powered chatbots', 'Custom workflow automation (Zapier, Make, n8n)', 'AI integration services'],
        amatchless_automation_faqs());
    } elseif ($key === 'custom-software-web') {
        amatchless_service_schema($key, [
            'name'          => 'Custom Software & Web Development',
            'alternateName' => ['Custom web development', 'WordPress development', 'Web design', 'E-commerce development'],
            'serviceType'   => 'Website and web application development',
            'audience'      => ['@type' => 'BusinessAudience', 'audienceType' => 'Founders, SMEs, D2C and e-commerce brands, creators and service businesses'],
        ], ['Custom WordPress development', 'Web app development', 'E-commerce development (WooCommerce and Shopify)', 'Landing pages', 'Performance and Core Web Vitals optimisation', 'Website maintenance and support'],
        amatchless_web_faqs());
    }
}
add_action('wp_head', 'amatchless_service_page_schema');

/* ── Tag archives: noindex, and out of the sitemap ─────────────
   Tag pages only repeat post cards (thin, near-duplicate pages that Search Console showed with a few
   impressions each). Keep them crawlable for links (follow) but out of the index and the sitemap, so
   Google spends its crawl on the service pages, case studies and posts. Category pages stay indexed. */
add_filter('wpseo_robots', fn($v) => is_tag() ? 'noindex, follow' : $v);
add_filter('wpseo_sitemap_exclude_taxonomy', fn($exclude, $tax) => $tax === 'post_tag' ? true : $exclude, 10, 2);
