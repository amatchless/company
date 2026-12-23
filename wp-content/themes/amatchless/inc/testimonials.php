<?php
/**
 * Client testimonials for template-parts/section-testimonials.php.
 *
 * The five written quotes were approved by the clients on 25 Oct 2026 (theme 3.10.0); The Golden Months sent their video on 23 Dec 2026.
 * A card with 'video' shows that clip (assets/video/<video>.mp4, poster <video>.jpg) above its quote.
 * To add a new one, get the client's sign-off first, then add it with 'approved' => true.
 * Fill in 'name' when a client gives the name they want shown; until then the card shows role and company.
 *
 * Visitors only ever see approved quotes; if none are approved the section is left out.
 * Logged-in admins also see unapproved drafts, marked DRAFT, so the layout can be checked on the live site.
 */
defined('ABSPATH') || exit;

function amatchless_testimonials() {
    return [
        [
            // Video testimonial, sent by the client on 23 Dec 2026 (theme 3.38.0). The quote is her own words from the video's captions.
            'slug'     => 'the-golden-months',
            'company'  => 'The Golden Months',
            'name'     => 'Namita Sharma',
            'role'     => 'Founder',
            'services' => 'Website · Marketplaces · Social media',
            'rating'   => 0,                        // no star rating: the video speaks for itself
            'bg'       => '#FF4F9A',
            'quote'    => "These guys just don't talk to you with pen and paper, sit with you and understand your emotions.",
            'mark'     => 'understand your emotions',
            'video'    => 'golden-months-namita',   // assets/video/<name>.mp4 + .jpg poster
            'avatar'   => 'the-golden-months.jpg',  // photo instead of an illustrated client SVG
            'link'     => 'marketplace-listings',   // no case study yet: the arrow goes to this page
            'approved' => true,
        ],
        [
            'slug'     => 'baileys-blossoms',
            'company'  => "Bailey's Blossoms",
            'name'     => '',                       // add the name the client wants shown
            'role'     => 'Founder',
            'services' => 'Meta ads',
            'rating'   => 5,
            'bg'       => '#FFE14D',
            'quote'    => "Shark Tank got people to know our name. Amatchless made our ads pay for themselves. They test creative properly, track every dollar, and our Meta campaigns now return four times what we put in, so we scale spend with confidence instead of crossing our fingers.",
            'mark'     => 'return four times what we put in',
            'featured' => true,
            'approved' => true,
        ],
        [
            'slug'     => 'isola',
            'company'  => 'Isola',
            'name'     => 'Saanya Khatter',
            'role'     => 'Creator and founder',
            'services' => 'Website · Social media',
            'rating'   => 5,
            'bg'       => '#FF7A1A',
            'quote'    => "For years my DMs were full of “where can I buy this?” and all I could say was “coming soon”. Amatchless built Isola around how my followers actually shop, on their phones and straight from Instagram, and they run our social every day. The feed and the store finally feel like one brand.",
            'mark'     => 'feel like one brand',
            'approved' => true,
        ],
        [
            'slug'     => 'moment',
            'company'  => 'Moment',
            'name'     => '',
            'role'     => 'Founder',
            'services' => 'Branding · SEO · Ads',
            'rating'   => 5,
            'bg'       => '#5B2EFF',
            'quote'    => "A drink built around calm can't win by shouting, and Amatchless got that on the first call. They sharpened our branding, grew our organic search and run our paid ads as one plan, so the people looking for a better kind of drink actually find us.",
            'mark'     => 'one plan',
            'approved' => true,
        ],
        [
            'slug'     => 'aleuco',
            'company'  => 'AleuCo',
            'name'     => '',
            'role'     => 'Founder',
            'services' => 'SEO · AEO/GEO · Branding',
            'rating'   => 5,
            'bg'       => '#FFC2DD',
            'quote'    => "We don't have a salon window anyone walks past. Every booking starts with a search. Amatchless showed us exactly where competitors appeared and we didn't, on Google, on Maps and in AI answers, and they've been closing those gaps month by month. Our brand finally looks as polished as our artists' work.",
            'mark'     => 'as polished as our artists\' work',
            'approved' => true,
        ],
        [
            'slug'     => 'haliburton-forest',
            'company'  => 'Haliburton Forest',
            'name'     => '',
            'role'     => 'Marketing lead',
            'services' => 'Website · Booking system',
            'rating'   => 5,
            'bg'       => '#3DEBB0',
            'quote'    => "We're 100,000 acres and 100 lakes, open all year, and our old website didn't do any of it justice. Amatchless designed a site that feels like the forest and built a booking system our visitors use to reserve stays and activities in every season.",
            'mark'     => 'in every season',
            'approved' => true,
        ],
    ];
}

// The testimonials this visitor may see: approved ones, plus drafts for logged-in admins.
function amatchless_visible_testimonials() {
    $preview = current_user_can('edit_theme_options');
    return array_values(array_filter(amatchless_testimonials(), function ($t) use ($preview) {
        return !empty($t['approved']) || $preview;
    }));
}

// The quote, escaped, with its 'mark' phrase highlighted.
function amatchless_testimonial_quote($t) {
    $quote = esc_html($t['quote']);
    if (empty($t['mark'])) return $quote;
    $mark = esc_html($t['mark']);
    $pos  = strpos($quote, $mark);
    if ($pos === false) return $quote;
    $cls = empty($t['featured']) ? 'mark-yellow' : 'mark-mint';
    return substr_replace($quote, '<span class="' . $cls . '">' . $mark . '</span>', $pos, strlen($mark));
}
