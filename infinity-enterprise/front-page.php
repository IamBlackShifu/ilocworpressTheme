<?php
if (!defined('ABSPATH')) { exit; }
get_header();

// WordPress treats the site root as the posts index until a static front page is
// selected. Render the enterprise homepage in that state after theme activation.
if (is_home() && 'page' !== get_option('show_on_front')) {
    ob_start();
    require get_theme_file_path('/patterns/home.php');
    echo do_blocks(ob_get_clean()); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered blocks escape their output.
    get_footer();
    return;
}
?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<?php if (trim(get_the_content()) !== '') { ?>
    <div class="page-content front-content"><?php the_content(); wp_link_pages(); ?></div>
<?php } elseif (current_user_can('edit_theme_options')) { ?>
    <div class="wrap section">
        <h1><?php esc_html_e('Build your Infinity homepage', 'infinity-enterprise'); ?></h1>
        <p><?php esc_html_e('Use Appearance → Infinity setup to create editable starter drafts, or insert the Enterprise homepage pattern in the block editor.', 'infinity-enterprise'); ?></p>
    </div>
<?php } ?>
<?php endwhile; else : ?>
    <div class="wrap section"><h1><?php bloginfo('name'); ?></h1><p><?php bloginfo('description'); ?></p></div>
<?php endif; ?>
<?php get_footer(); ?>
