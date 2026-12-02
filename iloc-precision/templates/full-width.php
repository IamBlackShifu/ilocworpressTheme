<?php
/* Template Name: Full width (blocks / Elementor) */
if (!defined('ABSPATH')) { exit; }
get_header();
while (have_posts()) : the_post();
    $service = function_exists('iloc_get_current_service') ? iloc_get_current_service() : null;
    if ($service) {
        iloc_render_service_page($service);
    } else {
        ?><article <?php post_class('page-content'); ?>><?php the_content(); wp_link_pages(); ?></article><?php
    }
endwhile;
get_footer();
