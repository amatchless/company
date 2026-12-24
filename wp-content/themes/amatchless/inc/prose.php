<?php
/**
 * Long-form text from WordPress (blog posts, Privacy Policy, Terms) in the 4.0.0 design:
 * every h2 gets an id for the "On this page" list, and a leading "Last updated" line moves under the title.
 * Styles for the text itself are .amx-prose in assets/css/wp.css.
 */
defined('ABSPATH') || exit;

function amx_prose($html) {
    $out = ['html' => $html, 'toc' => [], 'updated' => ''];

    // A "Last updated: ..." first paragraph is shown under the page title instead.
    if (preg_match('#^\s*<p[^>]*>\s*((?:<(?:strong|em|b)>)?\s*Last updated:?.*?)</p>#is', $html, $m)) {
        $out['updated'] = trim(wp_strip_all_tags($m[1]));
        $html = substr($html, strlen($m[0]));
    }

    $used = [];
    $html = preg_replace_callback('#<h2([^>]*)>(.*?)</h2>#is', function ($m) use (&$used, &$out) {
        $attrs = $m[1];
        $text  = trim(html_entity_decode(wp_strip_all_tags($m[2]), ENT_QUOTES, 'UTF-8'));
        if (preg_match('#\bid=["\']([^"\']+)["\']#', $attrs, $id)) {
            $id = $id[1];
        } else {
            $base = sanitize_title($text) ?: 'section';
            $id = $base;
            for ($n = 2; isset($used[$id]); $n++) $id = $base . '-' . $n;
            $attrs .= ' id="' . esc_attr($id) . '"';
        }
        $used[$id] = true;
        if ($text !== '') $out['toc'][] = [$id, $text];
        return '<h2' . $attrs . '>' . $m[2] . '</h2>';
    }, $html);

    $out['html'] = $html;
    return $out;
}
