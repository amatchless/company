<?php
/**
 * 301 redirects from old and guessable service URLs to the eight service pages.
 *
 * The site used to describe every service on one page (/services/). Each service now has its own page,
 * so short or older names (/seo/, /ai-solutions/, /services/branding/, ...) are sent to the right page
 * with a permanent redirect instead of a 404 or WordPress's own guess (which sent /influencer/ to the
 * noindex ad landing page and /meta-ads/ to a blog post).
 *
 * Only URLs that would otherwise be a 404 are redirected, so a real page or post with one of these
 * slugs always wins. /services/ itself stays: it is the hub that links to every service page.
 *
 * Fragment links (/services/#seo, /#ads) never reach the server; site.js forwards those in the browser.
 */
defined('ABSPATH') || exit;

// Old or short slug => service page slug.
function amatchless_service_redirects() {
    return [
        // Business discovery & strategy
        'business-discovery' => 'business-discovery-strategy',
        'discovery'          => 'business-discovery-strategy',
        'strategy'           => 'business-discovery-strategy',
        'business-strategy'  => 'business-discovery-strategy',
        // Business consultancy
        'consultancy'         => 'business-consultancy',
        'consulting'          => 'business-consultancy',
        'business-consulting' => 'business-consultancy',
        // Custom software & web
        'custom-software'   => 'custom-software-web',
        'software'          => 'custom-software-web',
        'web'               => 'custom-software-web',
        'web-development'   => 'custom-software-web',
        'web-design'        => 'custom-software-web',
        'website'           => 'custom-software-web',
        'websites'          => 'custom-software-web',
        'website-design'    => 'custom-software-web',
        'ecommerce'         => 'custom-software-web',
        // AI & automation (formerly "AI solutions" and "Process automation")
        'ai'                  => 'ai-automation',
        'ai-solutions'        => 'ai-automation',
        'ai-services'         => 'ai-automation',
        'automation'          => 'ai-automation',
        'process-automation'  => 'ai-automation',
        'business-automation' => 'ai-automation',
        // Google & Meta ads (formerly "Digital marketing and ads")
        'ads'                   => 'google-meta-ads',
        'digital-marketing'     => 'google-meta-ads',
        'google-ads'            => 'google-meta-ads',
        'meta-ads'              => 'google-meta-ads',
        'facebook-ads'          => 'google-meta-ads',
        'ppc'                   => 'google-meta-ads',
        'paid-ads'              => 'google-meta-ads',
        'performance-marketing' => 'google-meta-ads',
        // SEO, AEO & GEO
        'seo'       => 'seo-aeo-geo',
        'aeo'       => 'seo-aeo-geo',
        'geo'       => 'seo-aeo-geo',
        'local-seo' => 'seo-aeo-geo',
        'seo-aeo'   => 'seo-aeo-geo',
        // Social media management (formerly "Content, social and branding")
        'social'                  => 'social-media-management',
        'social-media'            => 'social-media-management',
        'social-media-marketing'  => 'social-media-management',
        'content'                 => 'social-media-management',
        'content-marketing'       => 'social-media-management',
        'branding'                => 'social-media-management',
        'content-social-branding' => 'social-media-management',
        // Influencer marketing
        'influencer'  => 'influencer-marketing',
        'influencers' => 'influencer-marketing',
        // Marketplace listings
        'marketplace'          => 'marketplace-listings',
        'marketplaces'         => 'marketplace-listings',
        'marketplace-listing'  => 'marketplace-listings',
        'amazon-listing'       => 'marketplace-listings',
        'flipkart-listing'     => 'marketplace-listings',
        'meesho-listing'       => 'marketplace-listings',
        'ecommerce-listing'    => 'marketplace-listings',
    ];
}

// Priority 1: before redirect_canonical() (priority 10) makes its own guess for a 404.
add_action('template_redirect', function () {
    if (!is_404()) return;
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $path = strtolower(preg_replace('#^services/#', '', $path)); // /services/seo/ works like /seo/
    $map  = amatchless_service_redirects();
    if ($path === '' || !isset($map[$path])) return;
    $to = amatchless_page_url($map[$path]);
    if (strpos($to, '#') !== false) return; // service page not published
    $qs = (string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
    wp_safe_redirect($to . ($qs !== '' ? '?' . $qs : ''), 301, 'Amatchless');
    exit;
}, 1);
