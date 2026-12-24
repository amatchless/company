<?php
/**
 * Careers: the open roles on /careers/ and their Google job listing schema (JobPosting).
 *
 * To post a role, add a row to amatchless_roles() with:
 * title, openings (number), type ('Internship' or 'Full-time'), pay ([min, max] rupees a month, or null for
 * "Salary based on experience"), length and after (internships only: duration, and what can follow), text (one or
 * two sentences), do / need / learn (short bullet lists for the full description), posted (Y-m-d, for the schema).
 * To close a role, delete its row. Location is the office address in functions.php (AMATCHLESS_ADDRESS).
 * page-careers.php shows the roles in the 4.0.0 design.
 */
defined('ABSPATH') || exit;

function amatchless_roles() {
    return [
      [
        'title'    => 'Social Media Intern',
        'openings' => 2,
        'type'     => 'Internship',
        'pay'      => [2000, 3000],
        'length'   => '3 months, extendable to 6',
        'after'    => 'On successful completion, there may be a chance to join full-time, based on openings and your skills.',
        'posted'   => '2026-11-22',
        'text'     => 'Learn how an agency runs social media for real brands. You\'ll help plan, write and schedule content, and see how SMM, SMO and ORM work day to day.',
        'do'       => [
          'Help build monthly content calendars for client brands on Instagram, Facebook and LinkedIn',
          'Write captions, research hashtags and find trending audio and reel ideas',
          'Schedule posts and keep an eye on comments, messages and reviews',
          'Track reach, engagement and follower growth, and help put together monthly client reports',
          'Support the team on shoots and influencer outreach',
        ],
        'need'     => [
          'You use social media every day and notice what makes a post work',
          'Good written English (Hindi is a plus)',
          'Basic Canva skills, or happy to learn them in week one',
          'A student or recent graduate in marketing, mass communication or a related field. Any background is welcome if you can show us your work',
        ],
        'learn'    => [
          'How SMM, SMO, ORM and Meta ads fit together on a live brand',
          'Writing content briefs and calendars that clients approve',
          'Reading Meta Business Suite insights and turning them into a clear report',
          'Real work for real brands to put in your portfolio',
        ],
      ],
      [
        'title'    => 'Social Media Manager',
        'openings' => 1,
        'type'     => 'Full-time',
        'pay'      => null,
        'posted'   => '2026-11-22',
        'text'     => 'Own social media for a set of client brands, from strategy and content calendars to community management, online reputation and monthly reporting.',
        'do'       => [
          'Build social media strategies and monthly content calendars that match each client\'s business goals',
          'Lead content production with our designer and video editor: write briefs and copy, review work and get client approval',
          'Run publishing, community management and online reputation (comments, DMs and reviews) across platforms',
          'Work with our Meta ads team so organic posts and paid campaigns pull in the same direction',
          'Report on reach, engagement, leads and growth every month, and walk clients through the results',
          'Guide and review the work of our social media interns',
        ],
        'need'     => [
          '2+ years managing social media for brands, at an agency or in-house',
          'Strong copywriting and a steady flow of reel and content ideas',
          'Confident with Meta Business Suite, Instagram, Facebook, LinkedIn and YouTube',
          'Comfortable with analytics, and on calls with clients',
          'Working knowledge of Meta Ads Manager, SEO or ORM tools is a plus',
        ],
        'learn'    => [
          'Run accounts end to end, with direct client contact from day one',
          'Work across SEO, SMO, ORM and paid ads, not only organic posting',
          'Help shape how the team works and lead the interns as we grow',
        ],
      ],
      [
        'title'    => 'Graphic Designer',
        'openings' => 1,
        'type'     => 'Full-time',
        'pay'      => null,
        'posted'   => '2026-11-22',
        'text'     => 'Design posts, carousels, ad creatives and brand assets for our clients, and keep every brand looking consistent across platforms.',
        'do'       => [
          'Design social posts, carousels, stories and reel covers from content briefs',
          'Create Meta ad creatives in several sizes and variants for testing',
          'Build brand guidelines and templates for each client, and stick to them',
          'Take on brand work when it comes up: logos, brochures, banners and website graphics',
          'Turn feedback from the social team and clients into quick revisions',
        ],
        'need'     => [
          'A portfolio with social media or digital work',
          'Strong in Adobe Photoshop and Illustrator. Canva and Figma are a plus',
          'A good eye for typography, layout and colour',
          'Basic motion design (After Effects or similar) is a bonus',
          '1+ year of experience. Freshers with a strong portfolio are welcome to apply',
        ],
        'learn'    => [
          'See how your ad creatives perform (clicks, cost per lead) and design with the numbers',
          'Work across fashion, wellness, toys, tourism and more',
        ],
      ],
      [
        'title'    => 'Video Editor',
        'openings' => 1,
        'type'     => 'Full-time',
        'pay'      => null,
        'posted'   => '2026-11-22',
        'text'     => 'Edit reels, shorts, ads and brand videos for our clients. Turn raw footage into short videos that hold attention and get results.',
        'do'       => [
          'Edit Instagram Reels, YouTube Shorts and video ads from raw footage, stock and creator content',
          'Add captions, motion text, transitions, sound design and colour correction',
          'Cut versions and sizes (9:16, 1:1, 16:9) for organic posts and paid campaigns',
          'Keep up with trends, hooks and audio, and pitch ideas to the social team',
          'Keep project files organised and deliver on time across several clients',
          'Guide our video editing interns',
        ],
        'need'     => [
          'A portfolio of short-form edits: reels, shorts or ads',
          'Strong in Premiere Pro or DaVinci Resolve. After Effects and CapCut are a plus',
          'A feel for hooks, pacing and keeping viewers watching',
          '1+ year of editing experience',
        ],
        'learn'    => [
          'Edit ads for Meta campaigns and see which cuts bring in leads',
          'Work on shoots and help plan video content with the social team',
        ],
      ],
      [
        'title'    => 'Video Editor Intern',
        'openings' => 2,
        'type'     => 'Internship',
        'pay'      => [2000, 3000],
        'length'   => '3 months, extendable to 6',
        'after'    => 'On successful completion, there may be a chance to join full-time, based on openings and your skills.',
        'posted'   => '2026-11-22',
        'text'     => 'Learn short-form video editing on real client work. You\'ll cut reels, add captions and music, and learn what makes a video perform on social media.',
        'do'       => [
          'Edit reels and stories from raw footage, guided by our video editor',
          'Add captions, text animation, music and simple transitions',
          'Resize and export videos for each platform',
          'Organise footage and project files',
          'Help on shoots and capture behind-the-scenes content',
          'Research trending formats and audio',
        ],
        'need'     => [
          'Basic editing skills in Premiere Pro, CapCut, DaVinci Resolve or similar',
          'A few sample edits. College or personal projects count',
          'An eye for detail and timing',
          'Keen to learn and happy to take feedback',
        ],
        'learn'    => [
          'A professional editing workflow, from raw footage to final export',
          'Hooks, pacing and how to keep viewers watching',
          'How video ads are cut and tested for Meta campaigns',
          'Real work for real brands to put in your showreel',
        ],
      ],
    ];
}

// Office hours, shown on every role.
function amatchless_role_hours() {
    return '9:30 AM to 6:00 PM';
}

// Where the roles are based: the office address, or the area when the address is hidden.
function amatchless_role_where() {
    return AMATCHLESS_SHOW_ADDRESS ? AMATCHLESS_ADDRESS : 'Rohini, Delhi';
}

// Apply links for one role: an email with the subject and a short checklist, or the contact form with the
// role filled in (assets/js/track.js reads ?role= and picks "Careers, joining the team").
function amatchless_role_mail($title) {
    $body = "Hi Amatchless team,\n\nI'd like to apply for the {$title} role.\n\nCV / LinkedIn:\nPortfolio or work samples:\nWhy Amatchless:\n";
    return 'mailto:' . AMATCHLESS_EMAIL . '?subject=' . rawurlencode('Careers: ' . $title) . '&body=' . rawurlencode($body);
}

function amatchless_role_form_url($title) {
    return add_query_arg('role', rawurlencode($title), home_url('/contact/')) . '#contact';
}

function amatchless_role_pay($r) {
    if (empty($r['pay'])) return 'Salary based on experience';
    [$lo, $hi] = $r['pay'];
    $label = $r['type'] === 'Internship' ? 'Stipend' : 'Salary';
    return $label . ' ₹' . number_format($lo) . ($hi && $hi !== $lo ? ' to ₹' . number_format($hi) : '') . ' a month';
}

// Google job listing schema, one JobPosting per role, in the <head> of /careers/.
add_action('wp_head', function () {
    if (!is_page('careers')) return;
    $roles = amatchless_roles();
    $hours = amatchless_role_hours();
    if ($roles) {
        $jobs = [];
        foreach ($roles as $r) {
            $desc = '<p>' . esc_html($r['text']) . '</p>' . (!empty($r['after']) ? '<p>' . esc_html($r['after']) . '</p>' : '') . '<p>' . esc_html((!empty($r['length']) ? 'Internship: ' . $r['length'] . ' months. ' : '') . amatchless_role_pay($r) . '. Office hours ' . $hours . ', work from office.') . '</p>';
            foreach (['do' => 'What you\'ll do', 'need' => 'What you\'ll need', 'learn' => ($r['type'] === 'Internship' ? 'What you\'ll learn' : 'How you\'ll grow')] as $k => $h) {
                $desc .= '<p><strong>' . esc_html($h) . '</strong></p><ul><li>' . implode('</li><li>', array_map('esc_html', $r[$k])) . '</li></ul>';
            }
            $job = [
                '@type'              => 'JobPosting',
                'title'              => $r['title'],
                'description'        => $desc,
                'datePosted'         => $r['posted'],
                'employmentType'     => $r['type'] === 'Internship' ? 'INTERN' : 'FULL_TIME',
                'totalJobOpenings'   => $r['openings'],
                'workHours'          => $hours,
                'directApply'        => false,
                'hiringOrganization' => ['@type' => 'Organization', 'name' => 'Amatchless', 'sameAs' => home_url('/')],
                'jobLocation'        => ['@type' => 'Place', 'address' => array_filter([
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => AMATCHLESS_SHOW_ADDRESS ? preg_replace('/,\s*Delhi\s*\d{6}$/', '', AMATCHLESS_ADDRESS) : null,
                    'addressLocality' => 'Delhi',
                    'addressRegion'   => 'Delhi',
                    'postalCode'      => AMATCHLESS_SHOW_ADDRESS && preg_match('/(\d{6})$/', AMATCHLESS_ADDRESS, $pin) ? $pin[1] : null,
                    'addressCountry'  => 'IN',
                ])],
            ];
            if (!empty($r['pay'])) {
                $job['baseSalary'] = ['@type' => 'MonetaryAmount', 'currency' => 'INR', 'value' => [
                    '@type' => 'QuantitativeValue', 'minValue' => $r['pay'][0], 'maxValue' => $r['pay'][1], 'unitText' => 'MONTH']];
            }
            $jobs[] = $job;
        }
        echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $jobs], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
});
