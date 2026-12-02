<?php
if (!defined('ABSPATH')) { exit; }
$type = get_post_type();
$taxonomy = $type === 'post' ? 'category' : ($type === 'iloc_solution' ? 'iloc_product_category' : 'iloc_service');
$terms = get_the_terms(get_the_ID(), $taxonomy);
$slugs = $terms && !is_wp_error($terms) ? wp_list_pluck($terms, 'slug') : [];
$link_label = $type === 'iloc_project' ? __('View engagement', 'infinity-enterprise') : ($type === 'iloc_solution' ? __('View solution', 'infinity-enterprise') : __('Read article', 'infinity-enterprise'));
$fallback = $type === 'post' ? 'insight.svg' : 'portfolio.svg';
if ($type === 'iloc_project') {
    $category_images = [
        'mobile-apps' => 'mobile-app.svg',
        'mobile-app' => 'mobile-app.svg',
        'mobile-development' => 'mobile-app.svg',
        'web-platforms' => 'web.svg',
        'web-development' => 'web.svg',
        'cybersecurity' => 'editorial/cybersecurity.webp',
        'quality-engineering' => 'software.svg',
        'infrastructure' => 'editorial/cloud-infrastructure.webp',
        'cloud-infrastructure' => 'editorial/cloud-infrastructure.webp',
        'software-engineering' => 'editorial/software-engineering.webp',
    ];
    foreach ($category_images as $category => $image) {
        if (in_array($category, $slugs, true)) {
            $fallback = $image;
            break;
        }
    }
}
$image_loading = is_front_page() && $type === 'iloc_project' ? 'eager' : 'lazy';
?>
<article class="content-card" data-categories="<?php echo esc_attr(implode(' ', $slugs)); ?>">
  <a class="card-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
    <?php if (has_post_thumbnail()) { the_post_thumbnail('infinity-card', ['loading' => $image_loading]); } else { ?>
      <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/' . $fallback)); ?>" width="800" height="560" alt="" loading="<?php echo esc_attr($image_loading); ?>">
    <?php } ?>
  </a>
  <div class="card-body">
    <div class="eyebrow"><?php echo esc_html($terms && !is_wp_error($terms) ? $terms[0]->name : get_post_type_object($type)->labels->singular_name); ?></div>
    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <?php if ($type === 'post') { ?><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time><?php } ?>
    <?php if ($industry = get_post_meta(get_the_ID(), '_iloc_industry', true)) { echo '<p class="card-meta">' . esc_html($industry) . '</p>'; } ?>
    <?php if ($status = get_post_meta(get_the_ID(), '_iloc_status', true)) { echo '<p class="status">' . esc_html($status) . '</p>'; } ?>
    <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 25)); ?></p>
    <a class="text-link" href="<?php the_permalink(); ?>"><?php echo esc_html($link_label); ?><span class="screen-reader-text"> — <?php the_title(); ?></span></a>
  </div>
</article>
