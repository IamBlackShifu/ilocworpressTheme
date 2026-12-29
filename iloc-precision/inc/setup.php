<?php
if (!defined('ABSPATH')) { exit; }
add_action('after_setup_theme', function () {
    load_theme_textdomain('infinity-enterprise', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['height' => 80, 'width' => 280, 'flex-height' => true, 'flex-width' => true]);
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');
    register_nav_menus(['primary' => __('Primary navigation', 'infinity-enterprise'), 'footer' => __('Footer navigation', 'infinity-enterprise'), 'legal' => __('Legal navigation', 'infinity-enterprise')]);
    add_image_size('infinity-card', 800, 560, true);
    $GLOBALS['content_width'] = 1240;
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('infinity-fonts', get_theme_file_uri('/assets/fonts/fonts.css'), [], '1.0.0');
    wp_enqueue_style('infinity-enterprise', get_theme_file_uri('/assets/css/main.css'), ['infinity-fonts'], '1.2.2');
    wp_enqueue_style('infinity-refactor', get_theme_file_uri('/assets/css/refactor.css'), ['infinity-enterprise'], '2.5.0');
    wp_enqueue_style('iloc-precision', get_theme_file_uri('/assets/css/precision.css'), ['infinity-refactor'], '2.5.4');
    wp_enqueue_script('infinity-enterprise', get_theme_file_uri('/assets/js/main.js'), [], '2.5.0', ['strategy' => 'defer', 'in_footer' => true]);
    if (is_front_page()) {
        wp_enqueue_style('iloc-home-hero', get_theme_file_uri('/assets/css/home-hero.css'), ['iloc-precision'], '2.5.1');
        wp_enqueue_style('iloc-home-composition', get_theme_file_uri('/assets/css/home-composition.css'), ['iloc-home-hero', 'iloc-project-layout'], '2.5.8');
    }
    wp_enqueue_style('iloc-project-layout', get_theme_file_uri('/assets/css/project-layout.css'), ['iloc-precision'], '2.5.8');
    if (is_singular() && comments_open() && get_option('thread_comments')) { wp_enqueue_script('comment-reply'); }
});
add_filter('body_class', function ($classes) {
    foreach (['about', 'our-work', 'contact'] as $slug) {
        if (is_page($slug)) { $classes[] = 'page-' . $slug; }
    }
    return $classes;
});
add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_style('infinity-editor-fonts', get_theme_file_uri('/assets/fonts/fonts.css'), [], '1.0.0');
});
add_action('init', function () {
    register_block_pattern_category('infinity', ['label' => __('Infinity Enterprise', 'infinity-enterprise')]);
});
function infinity_page_url($slug) {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url('/' . $slug . '/');
}

add_filter('the_content', function ($content) {
    if (!is_page('about') || !in_the_loop() || !is_main_query()) { return $content; }

    $photo_url = get_theme_file_uri('/assets/images/editorial/about-team.webp');
    $processor = new WP_HTML_Tag_Processor($content);
    $has_image = false;
    while ($processor->next_tag('img')) {
        $src = (string) $processor->get_attribute('src');
        $has_image = $has_image || $src !== '';
        if (wp_basename((string) wp_parse_url($src, PHP_URL_PATH)) === 'about-team.webp') {
            $processor->set_attribute('src', $photo_url);
            $processor->remove_attribute('srcset');
            return $processor->get_updated_html();
        }
    }
    if ($has_image) { return $content; }

    if (has_post_thumbnail()) {
        if (strpos($content, 'wp-post-image') !== false) { return $content; }
        $photo = get_the_post_thumbnail(get_the_ID(), 'large');
    } else {
        $photo = '<img src="' . esc_url($photo_url) . '" width="1400" height="1050" alt="">';
    }
    return $content . '<figure class="wrap featured-cover">' . $photo . '</figure>';
}, 25);

function infinity_brand($on_dark = false) {
    $logo = '';
    if (!$on_dark) {
        $custom_logo_id = absint(get_theme_mod('custom_logo'));
        if ($custom_logo_id) {
            $logo = wp_get_attachment_image($custom_logo_id, 'full', false, ['class' => 'brand-logo iloc-custom-logo', 'alt' => '']);
        }
    }
    if (!$logo) {
        $file = $on_dark ? 'iloc-custom-logo-light.png' : 'iloc-custom-logo-dark.png';
        $logo = '<img class="brand-logo iloc-theme-logo" src="' . esc_url(get_theme_file_uri('/assets/images/precision/' . $file)) . '" width="2172" height="724" alt="" decoding="async">';
    }
    ?>
    <a class="brand iloc-horizontal-lockup" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Infinity Lines of Code — Home', 'infinity-enterprise'); ?>">
        <?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress attachment markup or escaped theme asset markup. ?>
    </a>
    <?php
}
function infinity_fallback_menu() {
    echo '<ul class="menu">';
    $items = ['' => __('Home', 'infinity-enterprise'), 'about' => __('About Us', 'infinity-enterprise'), 'services' => __('Services', 'infinity-enterprise'), 'solutions' => __('Solutions', 'infinity-enterprise'), 'our-work' => __('Our Work', 'infinity-enterprise'), 'insights' => __('Insights', 'infinity-enterprise'), 'contact' => __('Contact', 'infinity-enterprise')];
    foreach ($items as $slug => $label) { echo '<li><a href="' . esc_url($slug ? infinity_page_url($slug) : home_url('/')) . '">' . esc_html($label) . '</a></li>'; }
    echo '</ul>';
}

/** Carry the selected service into the contact enquiry from every service page. */
add_filter('the_content', function ($content) {
    if (!is_page() || !in_the_loop() || !is_main_query()) { return $content; }
    $post = get_post();
    if (!$post) { return $content; }
    $parent = $post->post_parent ? get_post($post->post_parent) : null;
    if (!$parent || $parent->post_name !== 'services') { return $content; }
    $contact = add_query_arg('service', get_the_title($post), infinity_page_url('contact')) . '#service-enquiry';
    $replaced = preg_replace_callback(
        '/href=(["\'])([^"\']*\/contact\/?)(?:\?[^"\']*)?\1/i',
        static fn() => 'href="' . esc_url($contact) . '"',
        $content
    );
    return is_string($replaced) ? $replaced : $content;
}, 20);

// Upgrade legacy pattern artwork at render time so existing pages receive the
// editorial photography without destructive database migrations.
add_filter('render_block_core/image', function ($html) {
    if (!class_exists('WP_HTML_Tag_Processor')) {
        return $html;
    }
    $processor = new WP_HTML_Tag_Processor($html);
    if ($processor->next_tag('img')) {
        $src = $processor->get_attribute('src');
        $legacy = [
            'hero.svg' => ['editorial/hero-enterprise.webp', 1536, 1024, __('Technology consultants reviewing secure digital infrastructure', 'infinity-enterprise')],
            'about.svg' => ['editorial/about-team.webp', 1400, 1050, __('Technology team reviewing a system architecture', 'infinity-enterprise')],
            'contact.svg' => ['editorial/contact-consultation.webp', 1400, 1050, __('Technology consultant listening during a project discussion', 'infinity-enterprise')],
            'cybersecurity.svg' => ['editorial/cybersecurity.webp', 1400, 876, __('Cybersecurity analyst reviewing infrastructure risk', 'infinity-enterprise')],
            'software.svg' => ['editorial/software-engineering.webp', 1400, 876, __('Software engineers reviewing application architecture', 'infinity-enterprise')],
            'cloud.svg' => ['editorial/cloud-infrastructure.webp', 1400, 876, __('Infrastructure engineer inspecting a data centre', 'infinity-enterprise')],
        ];
        $filename = is_string($src) ? wp_basename(wp_parse_url($src, PHP_URL_PATH)) : '';
        if (isset($legacy[$filename])) {
            [$asset, $width, $height, $alt] = $legacy[$filename];
            $processor->set_attribute('src', get_theme_file_uri('/assets/images/' . $asset));
            $processor->set_attribute('width', (string) $width);
            $processor->set_attribute('height', (string) $height);
            $processor->set_attribute('alt', $alt);
        } elseif (is_string($src) && strpos($src, get_theme_file_uri('/assets/images/')) === 0 && substr($src, -4) === '.svg') {
            $processor->set_attribute('width', '800');
            $processor->set_attribute('height', '640');
        }
    }
    return $processor->get_updated_html();
});
add_action('admin_notices', function () {
    if (current_user_can('activate_plugins') && !function_exists('iloc_register_content')) {
        echo '<div class="notice notice-info"><p>' . esc_html__('Infinity Enterprise: activate the included Infinity Content plugin for collection blocks and the optional starter-page installer.', 'infinity-enterprise') . '</p></div>';
    }
});

// Keep a fresh installation professional even before the default WordPress
// tagline and site icon have been replaced in Settings.
add_filter('document_title_parts', function ($parts) {
    if (is_front_page() && isset($parts['tagline']) && in_array(strtolower(trim($parts['tagline'])), ['my wordpress blog', 'just another wordpress site'], true)) {
        unset($parts['tagline']);
    }
    return $parts;
});
add_action('wp_head', function () {
    if (!has_site_icon()) {
        echo '<link rel="icon" type="image/png" sizes="64x64" href="' . esc_url(get_theme_file_uri('/assets/images/precision/iloc-classic-icon.png')) . '">';
    }
}, 2);

add_filter('the_content', function ($content) {
    if (!is_page('contact') || !in_the_loop() || !is_main_query()) { return $content; }

    $processor = new WP_HTML_Tag_Processor($content);
    while ($processor->next_tag('img')) {
        $src = (string) $processor->get_attribute('src');
        $filename = wp_basename((string) wp_parse_url($src, PHP_URL_PATH));
        if (!in_array($filename, ['contact.svg', 'contact-consultation.webp'], true)) { continue; }

        $processor->set_attribute('src', get_theme_file_uri('/assets/images/editorial/contact-consultation.webp'));
        $processor->remove_attribute('srcset');
        $processor->remove_attribute('sizes');
        $processor->set_attribute('width', '1400');
        $processor->set_attribute('height', '1050');
    }
    return $processor->get_updated_html();
}, 25);
