<?php
/* Any other page: Privacy Policy, Terms and pages made in wp-admin. The text comes from WordPress;
   the layout is the 4.0.0 design for the legal pages (contents list built from the page's h2 headings). */
get_header();
while (have_posts()) : the_post();
$title = get_the_title();
$prose = amx_prose(apply_filters('the_content', get_the_content()));
if (!$prose['updated']) $prose['updated'] = 'Last updated: ' . get_the_modified_date('j F Y');
?>
<section data-hero="0" style="background: #000000; color: #ffffff; padding: clamp(130px, 15vw, 210px) clamp(20px, 2.8vw, 40px) clamp(48px, 6vw, 88px)"><nav aria-label="Breadcrumb" style="display: flex; flex-wrap: wrap; align-items: center; gap: 0 10px; font-size: 17px; font-weight: 500; margin-bottom: 14px"><a href="<?php amx_link('/'); ?>" style="padding: 8px 0">Home</a> <span aria-hidden="true">/</span> <span aria-current="page" style="padding: 8px 0"><?php echo esc_html($title); ?></span></nav><h1 data-lock="" style="margin: 0; max-width: 1200px; font-size: clamp(46px, 7.4vw, 112px); line-height: 0.96; font-weight: 500; letter-spacing: -0.06em"><?php echo amx_words($title); ?></h1><?php if ($prose["updated"]) : ?><p style="margin: 32px 0 0; font-size: 19px"><?php echo esc_html($prose["updated"]); ?></p><?php endif; ?></section>
<div style="position: relative">
<section style="position: relative; background: #ffffff; color: #000000; padding: clamp(56px, 7vw, 100px) clamp(20px, 2.8vw, 40px)">
<div style="display: flex; flex-wrap: wrap; gap: 40px clamp(40px, 6vw, 96px); align-items: flex-start"><?php if ($prose["toc"]) : ?><nav class="sk" aria-label="On this page" style="flex: 1 1 260px; max-width: 380px; position: sticky; top: 100px; font-size: 17px"><h2 style="margin: 0 0 10px; font-size: 17px; font-weight: 500">On this page</h2><div style="color: #434343"><?php foreach ($prose["toc"] as [$id, $text]) : ?><a href="#<?php echo esc_attr($id); ?>" style="display: block; padding: 8px 0; line-height: 1.35"><?php echo esc_html($text); ?></a><?php endforeach; ?></div></nav><?php endif; ?><article class="amx-prose" style="flex: 2.4 1 460px; min-width: 0; max-width: 740px; font-size: clamp(19px, 1.5vw, 21px); line-height: 1.62"><?php echo $prose["html"]; ?></article></div>
</section>
<?php endwhile; ?>
<?php get_footer(); ?>
