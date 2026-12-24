<?php
/* Case study page, /work/{project}/. The page and its SEO come from inc/cases.php; the body is the
   4.0.0 design for that project in template-parts/case/{slug}.php. */
$case = amatchless_current_case();
get_header();
if (!$case || !locate_template('template-parts/case/' . $case['slug'] . '.php', true, false)) {
    get_template_part('template-parts/404-body');
}
get_footer();
