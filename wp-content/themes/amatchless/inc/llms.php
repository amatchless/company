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

// Hand-written part: who we are and what we do. Plain Markdown.
function amatchless_llms_intro() {
    return <<<MD
# Amatchless

> Amatchless is a Delhi-based digital agency and one-stop partner for custom software, AI and automation, and marketing. We learn how a business works and where it is losing time or customers, then build what makes it efficient and market it to grow. One team plans and delivers all of it, for brands, creators and businesses in India and worldwide.

Key facts:

- What we do: business discovery and strategy, custom software and websites, AI solutions, process automation, SEO (including AEO and GEO, visibility in AI answers), digital marketing and ads (Google and Meta), influencer marketing, and content, social and branding.
- How we work: a free 30-minute discovery call, then a clear written plan of what to build, automate and market, in order of impact, with the price before any commitment. We reply to enquiries within 24 hours.
- Where: Delhi, India. We work with clients across India and abroad (including the US and Canada).
- Ownership: software ownership, access and data handling are agreed in writing before work starts.
MD;
}

// The services, in the order shown on /services/: [name, one-line description].
function amatchless_llms_services() {
    return [
        ['Business discovery and strategy', 'We learn how you operate, find the pain points and bottlenecks, and hand you a clear plan to run leaner and grow faster.'],
        ['Custom software and web', 'Software, apps, dashboards, websites and online stores built around how the business actually works.'],
        ['AI solutions', 'AI assistants and tools put to work where they save the most time or win the most business.'],
        ['Process automation', 'Connecting existing tools and automating repeatable work such as leads, follow-ups, reporting and operations.'],
        ['SEO, AEO and GEO', 'Technical, on-page and content SEO, local and map listings, and content that AI assistants can find and quote.'],
        ['Digital marketing and ads', 'Google and Meta campaigns built for return on ad spend across Search, Social and Shopping.'],
        ['Influencer marketing', 'Creators and campaigns matched to the brand, with tracking so campaigns can be judged on sales.'],
        ['Content, social and branding', 'Brand identity, storytelling and social media, from strategy through production.'],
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
    foreach (amatchless_llms_services() as [$name, $text]) {
        $out[] = '- ' . $name . ': ' . $text;
    }
    $out[] = '';

    $out[] = '## Main pages';
    $out[] = '';
    $out[] = amatchless_llms_link('Home', home_url('/'), $seo['home']['desc']);
    foreach (amatchless_section_pages() as $slug => [$title]) {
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
        $out[] = '- ' . amatchless_llms_clean($q) . ' ' . amatchless_llms_clean($a);
    }
    $out[] = '';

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
