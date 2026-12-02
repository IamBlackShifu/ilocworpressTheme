<?php if (!defined('ABSPATH')) { exit; } get_header(); while (have_posts()) : the_post(); $type = get_post_type(); ?>
<article <?php post_class('single-entry'); ?>>
<header class="page-title wrap narrow"><p class="eyebrow"><?php echo esc_html(get_post_type_object($type)->labels->singular_name); ?></p><h1><?php the_title(); ?></h1>
<?php if ($type === 'post') { ?><p><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time> · <?php the_author_posts_link(); ?></p><?php } ?>
<?php if (has_excerpt()) { ?><p class="lead"><?php echo esc_html(get_the_excerpt()); ?></p><?php } ?>
<?php foreach (['industry' => __('Industry', 'infinity-enterprise'), 'status' => __('Availability', 'infinity-enterprise')] as $key => $label) { $value = get_post_meta(get_the_ID(), '_iloc_' . $key, true); if ($value) { echo '<p class="status">' . esc_html($label . ': ' . $value) . '</p>'; } } ?>
</header>
<?php if (has_post_thumbnail()) { ?><div class="wrap featured-cover"><?php the_post_thumbnail('large', ['loading' => 'eager']); ?></div><?php } ?>
<?php $is_shopaflow = $type === 'iloc_solution' && in_array(get_post_field('post_name', get_the_ID()), ['shopaflow-pos', 'shopaflow'], true); ?>
<?php
$solution_slug = $type === 'iloc_solution' ? get_post_field('post_name', get_the_ID()) : '';
$product_enquiries = [
    'pharmasure' => ['PharmaSure enquiry', 'Pharmacy operations software', 'Tell us which pharmacy workflows you need to support, how many locations you operate and which systems you use today. We can discuss product fit and availability.'],
    'tipsygo' => ['TipsyGo enquiry', 'A platform for requesting drinks and cocktails', 'Tell us whether you are enquiring as a venue, a potential partner or a prospective customer, and where you plan to use the platform. We can discuss fit and availability.'],
];
$product_enquiry = $product_enquiries[$solution_slug] ?? null;
?>
<div class="entry-content wrap narrow"><?php the_content(); wp_link_pages(); ?>
<?php if ($is_shopaflow) { ?>
    <p><a class="precision-button precision-button-dark" href="#shopaflow-demo">Request a demo</a></p>
    <h2>Run your point of sale through connectivity interruptions</h2>
    <p>ShopaFlow is a mobile POS app for shops, bars and wholesalers. Use the app at the counter and the web dashboard for store administration.</p>
    <h2>What you can do</h2>
    <ul>
        <li>Create sales and manage products, customers and inventory from the POS app.</li>
        <li>View sales, inventory and financial reports.</li>
        <li>Print receipts using Bluetooth ESC/POS printers or supported Sunmi built-in printers, with PDF as a fallback.</li>
        <li>Import and export product data as CSV and export a local data backup.</li>
        <li>Manage stores, inventory, team roles and reports from the role-based web dashboard.</li>
    </ul>
    <h2>How offline use works</h2>
    <p>Sign in while online. An existing signed-in session can continue offline. The Flutter app keeps operational data locally and queued changes can sync to Firebase when connectivity returns.</p>
    <h2>What to discuss in a demo</h2>
    <p>Bring your store count, device and printer models, and any existing product CSV. Ask about setup, team roles and support for your operation.</p>
<?php } ?>
<?php
$story = $type === 'iloc_project' ? (iloc_project_stories()[get_post_field('post_name', get_the_ID())] ?? null) : null;
if ($story) {
    echo '<h2>' . esc_html(isset($story['url']) ? __('Who the site serves', 'infinity-enterprise') : __('Cell Insurance', 'infinity-enterprise')) . '</h2>';
    echo '<p>' . esc_html($story['audience']) . '</p>';
    echo '<h2>' . esc_html__('Scope of work', 'infinity-enterprise') . '</h2><p>' . esc_html($story['scope']) . '</p>';
}
?>
<?php foreach (['features' => __('Features', 'infinity-enterprise'), 'technologies' => __('Technologies & methods', 'infinity-enterprise')] as $key => $label) { $value = get_post_meta(get_the_ID(), '_iloc_' . $key, true); if ($value) { echo '<h2>' . esc_html($label) . '</h2><p>' . nl2br(esc_html($value)) . '</p>'; } } ?>
<?php
$url = get_post_meta(get_the_ID(), '_iloc_url', true);
if (!$url && $type === 'iloc_project' && get_post_field('post_name', get_the_ID()) === 'zisco-steel-website') {
    $url = 'https://ziscosteel.co.zw/';
}
$url = $url ?: ($story['url'] ?? '');
if ($url) {
    $label = $type === 'iloc_project' ? __('Visit the live website', 'infinity-enterprise') : __('Visit product website', 'infinity-enterprise');
    echo '<p><a class="button" href="' . esc_url($url) . '">' . esc_html($label) . '</a></p>';
}
?>
</div></article>
<?php if ($is_shopaflow) { ?>
<section id="shopaflow-demo" class="portfolio-cta">
    <div class="wrap narrow">
        <h2>Request a ShopaFlow demo</h2>
        <p>Tell us about your stores and what you’d like to see in the demo.</p>
        <a class="precision-button precision-button-dark" href="<?php echo esc_url(add_query_arg('service', 'ShopaFlow POS demo', infinity_page_url('contact')) . '#service-enquiry'); ?>">Open demo enquiry</a>
        <p><a href="mailto:info@infinitylinesofcode.com?subject=ShopaFlow%20POS%20demo">Email us about a demo</a></p>
    </div>
</section>
<?php } elseif ($product_enquiry) { ?>
<section class="portfolio-cta">
    <div class="wrap narrow">
        <h2><?php echo esc_html($product_enquiry[1]); ?></h2>
        <p><?php echo esc_html($product_enquiry[2]); ?></p>
        <a class="precision-button precision-button-dark" href="<?php echo esc_url(add_query_arg('service', $product_enquiry[0], infinity_page_url('contact')) . '#service-enquiry'); ?>"><?php echo esc_html($product_enquiry[0]); ?></a>
        <p><a href="<?php echo esc_url('mailto:info@infinitylinesofcode.com?subject=' . rawurlencode($product_enquiry[0])); ?>">Email the product team</a></p>
    </div>
</section>
<?php } elseif (in_array($type, ['iloc_project', 'iloc_solution'], true)) { $subject = $type === 'iloc_solution' ? get_the_title() : __('a similar engagement', 'infinity-enterprise'); ?>
<?php if ($story) { $subject = iloc_service_catalogue()[$story['services'][0]]['title']; } ?>
<section class="portfolio-cta"><div class="wrap narrow"><p class="precision-label"><?php esc_html_e('Discuss the next step', 'infinity-enterprise'); ?></p><h2><?php echo esc_html($type === 'iloc_solution' ? __('Is this solution relevant to your operation?', 'infinity-enterprise') : __('Have a related requirement?', 'infinity-enterprise')); ?></h2><p><?php esc_html_e('Tell us about the organisation, the current challenge and the outcome you need. We will help identify an appropriate starting point.', 'infinity-enterprise'); ?></p><a class="precision-button precision-button-dark" href="<?php echo esc_url(add_query_arg('service', $subject, infinity_page_url('contact')) . '#service-enquiry'); ?>"><?php echo esc_html($story ? __('Discuss a similar project', 'infinity-enterprise') : __('Discuss your requirement', 'infinity-enterprise')); ?></a></div></section>
<?php } ?>
<div class="wrap narrow post-navigation-wrap"><?php the_post_navigation(); ?></div>
<?php if (comments_open() || get_comments_number()) { comments_template(); } endwhile; get_footer(); ?>
