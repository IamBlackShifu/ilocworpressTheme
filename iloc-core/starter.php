<?php
if (!defined('ABSPATH')) { exit; }
add_action('admin_menu', function () { add_theme_page(__('Infinity setup', 'infinity-content'), __('Infinity setup', 'infinity-content'), 'manage_options', 'iloc-setup', 'iloc_setup_screen'); });
function iloc_setup_screen() {
    if (!current_user_can('manage_options')) { return; }
    ?><div class="wrap"><h1><?php esc_html_e('Infinity starter content', 'infinity-content'); ?></h1><p><?php esc_html_e('Creates missing pages as drafts, six service pages, article categories and draft client/product placeholders. Existing pages, menus and Reading settings are never replaced. Review copy before publishing. Requires Infinity Enterprise to resolve its illustration assets.', 'infinity-content'); ?></p>
    <?php if (isset($_GET['created'])) { echo '<div class="notice notice-success"><p>' . esc_html__('Starter content is ready. Review your draft pages, publish approved content, then configure Settings → Reading and Appearance → Menus.', 'infinity-content') . '</p></div>'; } ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="iloc_seed"><?php wp_nonce_field('iloc_seed'); submit_button(__('Create missing starter drafts', 'infinity-content')); ?></form></div><?php
}
add_action('admin_post_iloc_seed', function () {
    if (!current_user_can('manage_options')) { wp_die(esc_html__('Permission denied.', 'infinity-content')); }
    check_admin_referer('iloc_seed');
    $active_theme = wp_get_theme();
    $active_stylesheet = $active_theme->get_stylesheet();
    $active_name = (string) $active_theme->get('Name');
    $is_iloc_theme = in_array($active_stylesheet, ['iloc-precision', 'infinity-enterprise'], true)
        || strpos(strtolower($active_name), 'iloc') !== false
        || strpos(strtolower($active_name), 'precision') !== false;
    if (!$is_iloc_theme) { wp_die(esc_html__('Activate ILOC Precision or Infinity Enterprise before creating starter pages.', 'infinity-content')); }
    $data = json_decode(file_get_contents(__DIR__ . '/starter-data.json'), true);
    $titles = ['home' => 'Home', 'about' => 'About Us', 'services' => 'Services', 'our-work' => 'Our Work', 'solutions' => 'Solutions', 'contact' => 'Contact'];
    $services = array_column($data['services'], null, 'slug');
    foreach ($data['pages'] as $path => $content) {
        if (get_page_by_path($path)) { continue; }
        $slug = basename($path); $service = $services[$slug] ?? null; $parent = strpos($path, 'services/') === 0 ? get_page_by_path('services') : null;
        $content = str_replace(['{{HOME}}', '{{ASSET}}'], [esc_url(home_url()), esc_url(get_theme_file_uri('/assets/images'))], $content);
        $id = wp_insert_post(['post_type' => 'page', 'post_status' => 'draft', 'post_title' => $service ? $service['title'] : $titles[$path], 'post_name' => $slug, 'post_parent' => $parent ? $parent->ID : 0, 'post_content' => wp_slash($content), 'post_excerpt' => $service ? $service['excerpt'] : ''], true);
        if (is_wp_error($id)) { wp_die(esc_html($id->get_error_message())); }
        update_post_meta($id, '_wp_page_template', 'templates/full-width.php');
    }
    if (!get_page_by_path('insights')) { wp_insert_post(['post_type' => 'page', 'post_status' => 'draft', 'post_title' => 'Insights', 'post_name' => 'insights']); }
    foreach (['Cybersecurity', 'Software Engineering', 'Quality Assurance', 'Cloud & Infrastructure', 'Technology Strategy', 'Industry Insights'] as $term) { if (!term_exists($term, 'category')) { wp_insert_term($term, 'category'); } }
    foreach (['Software Engineering', 'Cybersecurity', 'Infrastructure', 'Web Platforms'] as $term) { if (!term_exists($term, 'iloc_service')) { wp_insert_term($term, 'iloc_service'); } }
    foreach (['iloc_client' => ['Sports and Recreation Commission Zimbabwe', 'DataSecc LLC', 'Melcom Media'], 'iloc_solution' => ['InfinityOps', 'ShopaFlow']] as $type => $names) {
        foreach ($names as $name) {
            if (get_page_by_path(sanitize_title($name), OBJECT, $type)) { continue; }
            $id = wp_insert_post(['post_type' => $type, 'post_status' => 'draft', 'post_title' => $name, 'post_name' => sanitize_title($name), 'post_content' => '<!-- wp:paragraph --><p>Editorial placeholder. Verify facts, availability and permission before publishing. Replace this text with approved content.</p><!-- /wp:paragraph -->']);
            if ($id && !is_wp_error($id)) { update_post_meta($id, '_iloc_approval', 'Pending verification and authorisation. Do not publish yet.'); if ($type === 'iloc_solution') { update_post_meta($id, '_iloc_status', 'Unverified — editorial review required'); } }
        }
    }
    iloc_install_approved_clients();
    wp_safe_redirect(admin_url('themes.php?page=iloc-setup&created=1')); exit;
});

/** Install only the client marks supplied for public use with this project. */
function iloc_install_approved_clients() {
    $clients = [
        'Cell Insurance' => 'cell-insurance.jpg',
        'Tanganda Tea Company Limited' => 'tanganda-tea.gif',
        'Axis Solutions' => 'axis-solutions.png',
        'First Mutual Holdings Limited' => 'first-mutual.png',
        'Medicines Control Authority of Zimbabwe' => 'mcaz.jpg',
        'Womandla Foundation' => 'womandla-foundation.jpg',
        "Zimbabwe Women's Resource Centre & Network" => 'zwrcn.jpg',
    ];
    require_once ABSPATH . 'wp-admin/includes/image.php';
    foreach ($clients as $name => $filename) {
        $post = get_page_by_path(sanitize_title($name), OBJECT, 'iloc_client');
        $post_id = $post ? $post->ID : wp_insert_post([
            'post_type' => 'iloc_client',
            'post_status' => 'publish',
            'post_title' => $name,
            'post_name' => sanitize_title($name),
        ]);
        if (!$post_id || is_wp_error($post_id)) { continue; }
        wp_update_post(['ID' => $post_id, 'post_status' => 'publish', 'post_title' => $name]);
        if (has_post_thumbnail($post_id)) { continue; }
        $source = __DIR__ . '/assets/clients/' . $filename;
        if (!is_readable($source)) { continue; }
        $upload = wp_upload_bits($filename, null, file_get_contents($source));
        if (!empty($upload['error'])) { continue; }
        $type = wp_check_filetype($upload['file']);
        $attachment_id = wp_insert_attachment([
            'post_mime_type' => $type['type'],
            'post_title' => $name,
            'post_status' => 'inherit',
        ], $upload['file'], $post_id);
        if (!$attachment_id || is_wp_error($attachment_id)) { continue; }
        wp_update_attachment_metadata($attachment_id, wp_generate_attachment_metadata($attachment_id, $upload['file']));
        update_post_meta($attachment_id, '_wp_attachment_image_alt', $name);
        set_post_thumbnail($post_id, $attachment_id);
    }
}

/**
 * Install portfolio information explicitly supplied by the site owner.
 * No performance figures, outcomes or unconfirmed project scopes are added.
 */
function iloc_install_supplied_portfolio() {
    if (get_option('iloc_supplied_portfolio_version') === '1.1') { return; }

    $client_names = [
        'Ilifa Property Group',
        'Benson Mukandiwa',
        'All Weather Surfaces',
        'Alberta Black Therapists Network',
        'Happiness Foundation',
        'TNH Renovations and Property',
        'Elegant Legal Resources',
        'Thomas Nelson Attorneys',
        'ZISCO Steel',
        'Envirogas',
    ];
    foreach ($client_names as $order => $name) {
        $existing = get_page_by_path(sanitize_title($name), OBJECT, 'iloc_client');
        if ($existing) {
            wp_update_post(['ID' => $existing->ID, 'post_status' => 'publish', 'post_title' => $name, 'menu_order' => 20 + $order]);
            continue;
        }
        wp_insert_post(['post_type' => 'iloc_client', 'post_status' => 'publish', 'post_title' => $name, 'post_name' => sanitize_title($name), 'menu_order' => 20 + $order]);
    }

    $engagements = [
        [
            'title' => 'ZISCO Steel website',
            'excerpt' => 'Corporate website design and development for ZISCO Steel.',
            'content' => '<!-- wp:paragraph --><p>Infinity Lines of Code delivered a corporate website engagement for ZISCO Steel. The published scope is limited to website design and development.</p><!-- /wp:paragraph -->',
            'industry' => 'Industry and manufacturing',
            'service' => 'Web Platforms',
        ],
        [
            'title' => 'Thomas Nelson Attorneys website',
            'excerpt' => 'Professional-services website design and development for Thomas Nelson Attorneys.',
            'content' => '<!-- wp:paragraph --><p>Infinity Lines of Code delivered a website engagement for Thomas Nelson Attorneys. The published scope is limited to website design and development.</p><!-- /wp:paragraph -->',
            'industry' => 'Legal and professional services',
            'service' => 'Web Platforms',
        ],
        [
            'title' => 'Benson Mukandiwa website',
            'excerpt' => 'Personal professional website design and development for Benson Mukandiwa.',
            'content' => '<!-- wp:paragraph --><p>Infinity Lines of Code delivered a professional website engagement for Benson Mukandiwa. The published scope is limited to website design and development.</p><!-- /wp:paragraph -->',
            'industry' => 'Professional profile',
            'service' => 'Web Platforms',
        ],
        [
            'title' => 'Security and quality assurance engagements',
            'excerpt' => 'Vulnerability assessment, penetration testing and quality assurance work for Cell Insurance, MCAZ and Envirogas.',
            'content' => '<!-- wp:paragraph --><p>Infinity Lines of Code has undertaken vulnerability assessment and penetration testing (VAPT) and quality assurance work for Cell Insurance, the Medicines Control Authority of Zimbabwe (MCAZ) and Envirogas.</p><!-- /wp:paragraph --><p>Detailed systems, findings and security-sensitive engagement information are not published.</p><!-- /wp:paragraph -->',
            'industry' => 'Insurance, regulatory and energy',
            'service' => 'Cybersecurity',
        ],
        [
            'title' => 'Odoo customisation',
            'excerpt' => 'Odoo customisation work shaped around organisation-specific workflows and operational requirements.',
            'content' => '<!-- wp:paragraph --><p>Infinity Lines of Code provides Odoo customisation for organisation-specific workflows and operating requirements. Individual client configurations are not disclosed.</p><!-- /wp:paragraph -->',
            'industry' => 'Business systems',
            'service' => 'Software Engineering',
        ],
    ];
    foreach ($engagements as $order => $item) {
        $slug = sanitize_title($item['title']);
        $existing = get_page_by_path($slug, OBJECT, 'iloc_project');
        $post_id = wp_insert_post([
            'ID' => $existing ? $existing->ID : 0,
            'post_type' => 'iloc_project',
            'post_status' => 'publish',
            'post_title' => $item['title'],
            'post_name' => $slug,
            'post_excerpt' => $item['excerpt'],
            'post_content' => $item['content'],
            'menu_order' => $order,
        ]);
        if (!$post_id || is_wp_error($post_id)) { continue; }
        update_post_meta($post_id, '_iloc_industry', $item['industry']);
        update_post_meta($post_id, '_iloc_approval', 'Scope supplied by the site owner on 2026-11-24. Do not add outcomes without further approval.');
        wp_set_object_terms($post_id, $item['service'], 'iloc_service');
    }

    $solutions = [
        ['ShopaFlow POS', 'Point-of-sale software for retail and commerce operations.', 'Point-of-sale platform'],
        ['PharmaSure', 'Pharmacy operations software designed around day-to-day pharmacy workflows.', 'Pharmacy operations'],
        ['TipsyGo', 'A drinks and cocktail hailing platform.', 'Commerce platform'],
    ];
    foreach ($solutions as [$title, $summary, $category]) {
        $slug = sanitize_title($title);
        $existing = get_page_by_path($slug, OBJECT, 'iloc_solution');
        $post_id = wp_insert_post([
            'ID' => $existing ? $existing->ID : 0,
            'post_type' => 'iloc_solution',
            'post_status' => 'publish',
            'post_title' => $title,
            'post_name' => $slug,
            'post_excerpt' => $summary,
            'post_content' => '<!-- wp:paragraph --><p>' . esc_html($summary) . '</p><!-- /wp:paragraph --><p>Contact Infinity Lines of Code to discuss the solution, current scope and suitability for your requirements.</p>',
        ]);
        if (!$post_id || is_wp_error($post_id)) { continue; }
        update_post_meta($post_id, '_iloc_status', 'Contact us for current scope and availability');
        update_post_meta($post_id, '_iloc_approval', 'Product description supplied by the site owner on 2026-11-24.');
        wp_set_object_terms($post_id, $category, 'iloc_product_category');
    }

    update_option('iloc_supplied_portfolio_version', '1.1', false);
}
add_action('init', 'iloc_install_supplied_portfolio', 40);

/** Add the public website references while preserving existing editorial changes. */
function iloc_install_website_references() {
    if (get_option('iloc_website_references_installed')) { return; }

    $websites = [
        ['ZISCO Steel website', 'https://ziscosteel.co.zw/', 'Industry and manufacturing', 'Corporate website for ZISCO Steel, with information about its industrial services and products.'],
        ['Thomas Nelson Attorneys website', 'https://thomasnelsonattorneys.co.zw/', 'Legal and professional services', 'Website for a Harare law firm, with practice areas, firm information and a consultation enquiry.'],
        ['Alberta Black Therapists Network website', 'https://albertablacktherapistnetwork.com/', 'Nonprofit', 'Website for the Alberta Black Therapists Network, with a therapist directory, resources and ways to get involved.'],
        ['Happiness Foundation website', 'https://happinesssfoundation.org/', 'Nonprofit', 'Website introducing the foundation and its work to expand educational opportunities in Zimbabwe.'],
        ['All Weather Surfaces website', 'https://all-weathersurfaces.co.zw/', '', 'Website project for All Weather Surfaces.'],
    ];
    $complete = true;
    foreach ($websites as $order => [$title, $url, $industry, $summary]) {
        $slug = sanitize_title($title);
        $project = get_page_by_path($slug, OBJECT, 'iloc_project');
        $id = $project ? $project->ID : wp_insert_post([
            'post_type' => 'iloc_project',
            'post_status' => 'publish',
            'post_name' => $slug,
            'post_title' => $title,
            'post_excerpt' => $summary,
            'post_content' => '<p>' . esc_html($summary) . '</p>',
            'menu_order' => 10 + $order,
        ], true);
        if (!$id || is_wp_error($id)) {
            $complete = false;
            continue;
        }
        add_post_meta($id, '_iloc_url', $url, true);
        if (!$project) {
            if ($industry) { add_post_meta($id, '_iloc_industry', $industry, true); }
            wp_set_object_terms($id, 'Web Platforms', 'iloc_service');
        }
    }
    if ($complete) { update_option('iloc_website_references_installed', true, false); }
}
add_action('init', 'iloc_install_website_references', 41);
