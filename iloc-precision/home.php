<?php
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<section class="insights-hero"><div class="wrap"><p class="precision-label"><?php esc_html_e('Ideas and perspectives', 'iloc-precision'); ?></p><h1><?php esc_html_e('Practical thinking for complex digital systems.', 'iloc-precision'); ?></h1><p><?php esc_html_e('Clear guidance on security, engineering, infrastructure and the decisions that make technology dependable.', 'iloc-precision'); ?></p></div></section>
<section class="precision-section insights-archive"><div class="wrap">
<?php if (have_posts()) : ?><div class="content-grid"><?php while (have_posts()) : the_post(); get_template_part('template-parts/card'); endwhile; ?></div><div class="pagination"><?php the_posts_pagination(); ?></div>
<?php else : echo infinity_insights_placeholder(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
endif; ?>
</div></section>
<section class="insights-brief"><div class="wrap"><p class="precision-label"><?php esc_html_e('Editorial focus', 'iloc-precision'); ?></p><div><h2><?php esc_html_e('Useful enough to apply.', 'iloc-precision'); ?></h2><p><?php esc_html_e('Our editorial standard is simple: explain the decision, show the trade-off and leave the reader with a practical next step. We do not publish filler for the sake of activity.', 'iloc-precision'); ?></p></div></div></section>
<?php get_footer(); ?>
