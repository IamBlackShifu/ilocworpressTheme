<?php
if (!defined('ABSPATH')) { exit; }

function infinity_services() {
    return [
        'cybersecurity' => [__('Cybersecurity Services', 'infinity-enterprise'), __('Understand exposure. Strengthen defences. Build resilience through assessment, remediation and security advisory.', 'infinity-enterprise'), 'shield-check'],
        'software-engineering' => [__('Software Engineering', 'infinity-enterprise'), __('Purpose-built applications, APIs and business systems that connect your operations and support growth.', 'infinity-enterprise'), 'code-xml'],
        'quality-engineering' => [__('Quality Engineering & Testing', 'infinity-enterprise'), __('Release with confidence through functional testing, automation, performance assessment and quality strategy.', 'infinity-enterprise'), 'badge-check'],
        'cloud-infrastructure' => [__('Cloud & Infrastructure', 'infinity-enterprise'), __('Reliable foundations for your digital operations, from infrastructure planning to deployment and optimisation.', 'infinity-enterprise'), 'cloud-cog'],
        'digital-transformation' => [__('IT Consulting & Digital Transformation', 'infinity-enterprise'), __('Turn operational challenges into a practical technology roadmap, with clear priorities and considered architecture.', 'infinity-enterprise'), 'network'],
        'web-platforms' => [__('Web Development & Digital Platforms', 'infinity-enterprise'), __('Fast, accessible websites, customer portals and commerce platforms built around the people who use them.', 'infinity-enterprise'), 'panels-top-left'],
    ];
}

/** A small, consistent Lucide-style icon set kept inline to avoid another request. */
function infinity_icon($name) {
    $paths = [
        'shield-check' => '<path d="M20 13c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V5l8-3 8 3v8Z"/><path d="m9 12 2 2 4-4"/>',
        'code-xml' => '<path d="m8 9-3 3 3 3"/><path d="m16 9 3 3-3 3"/><path d="m14 5-4 14"/>',
        'badge-check' => '<path d="M3.85 8.62a4 4 0 0 1 4.77-4.77 4 4 0 0 1 6.76 0 4 4 0 0 1 4.77 4.77 4 4 0 0 1 0 6.76 4 4 0 0 1-4.77 4.77 4 4 0 0 1-6.76 0 4 4 0 0 1-4.77-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
        'cloud-cog' => '<path d="M12 19H6a4 4 0 0 1-.8-7.92A7 7 0 0 1 18.5 9.5"/><circle cx="17" cy="17" r="3"/><path d="M17 12.5V14m0 6v1.5m4.5-4.5H20m-6 0h-1.5m7.7-3.2-1.1 1.1m-4.2 4.2-1.1 1.1m6.4 0-1.1-1.1m-4.2-4.2-1.1-1.1"/>',
        'network' => '<rect width="6" height="6" x="9" y="2" rx="1"/><rect width="6" height="6" x="16" y="16" rx="1"/><rect width="6" height="6" x="2" y="16" rx="1"/><path d="M5 16v-3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3M12 8v3"/>',
        'panels-top-left' => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M9 21V9"/>',
    ];
    $path = $paths[$name] ?? $paths['network'];
    return '<span class="service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg></span>';
}

/** Sector icons use the same restrained stroke language as the service system. */
function infinity_sector_icon($name) {
    $paths = [
        'finance' => '<path d="M3 10h18"/><path d="M5 10v8m4-8v8m6-8v8m4-8v8"/><path d="M2 22h20M12 2l9 5H3l9-5Z"/>',
        'public' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 7h2m4 0h2M8 11h2m4 0h2M8 15h2m4 0h2M9 21v-3h6v3"/>',
        'commerce' => '<path d="M6 8h12l1 13H5L6 8Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/>',
        'professional' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m5 5H3m7 0v2h4v-2"/>',
    ];
    $path = $paths[$name] ?? $paths['professional'];
    return '<span class="sector-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg></span>';
}

function infinity_is_editor_preview() {
    return defined('REST_REQUEST') && REST_REQUEST && current_user_can('edit_posts');
}

function infinity_empty_collection($kind) {
    if (infinity_is_editor_preview()) {
        return '<div class="editor-note">' . esc_html(sprintf(__('No published %s yet. Publish approved content to display this section.', 'infinity-enterprise'), $kind)) . '</div>';
    }
    if ($kind === 'projects') {
        $cards = [
            ['editorial/cybersecurity.webp', __('Security assessment and remediation', 'infinity-enterprise'), __('Security review / practical remediation', 'infinity-enterprise'), __('Cybersecurity analyst reviewing operational risk', 'infinity-enterprise')],
            ['editorial/cloud-infrastructure.webp', __('Resilient digital infrastructure', 'infinity-enterprise'), __('Infrastructure review / operational hardening', 'infinity-enterprise'), __('Infrastructure engineer inspecting a data centre', 'infinity-enterprise')],
        ];
        $html = '<div class="precision-work-grid capability-preview-grid" aria-label="' . esc_attr__('Representative capabilities', 'infinity-enterprise') . '">';
        foreach ($cards as [$image, $title, $meta, $alt]) {
            $html .= '<article class="precision-work-card"><img src="' . esc_url(get_theme_file_uri('/assets/images/' . $image)) . '" width="1400" height="876" loading="lazy" alt="' . esc_attr($alt) . '"><div><small>' . esc_html__('Capability preview', 'infinity-enterprise') . '</small><h3>' . esc_html($title) . '</h3><p>' . esc_html($meta) . '</p></div></article>';
        }
        return $html . '</div><p class="collection-disclosure">' . esc_html__('Published client case studies appear here only after the engagement details and permissions have been reviewed.', 'infinity-enterprise') . '</p>';
    }
    if ($kind === 'solutions') {
        $items = [
            [__('Secure operations', 'infinity-enterprise'), __('Tools and workflows shaped around visibility, risk reduction and dependable day-to-day operation.', 'infinity-enterprise')],
            [__('Connected workflows', 'infinity-enterprise'), __('Purpose-built software that reduces manual hand-offs and connects the information teams rely on.', 'infinity-enterprise')],
            [__('Digital platforms', 'infinity-enterprise'), __('Maintainable customer, partner and content experiences designed around a clear business task.', 'infinity-enterprise')],
        ];
        $html = '<div class="solution-directions"><div class="solution-directions-intro"><p class="precision-label">' . esc_html__('Solution directions', 'infinity-enterprise') . '</p><h2>' . esc_html__('Built around an operating need, not a feature list.', 'infinity-enterprise') . '</h2><p>' . esc_html__('We publish named products only after their scope and availability have been verified. These are the practical solution areas that guide our product work.', 'infinity-enterprise') . '</p></div><div class="solution-direction-grid">';
        foreach ($items as $index => [$title, $copy]) {
            $html .= '<article><span>' . esc_html(sprintf('%02d', $index + 1)) . '</span><h3>' . esc_html($title) . '</h3><p>' . esc_html($copy) . '</p></article>';
        }
        return $html . '</div></div>';
    }
    return '<div class="collection-empty" hidden></div>';
}

function infinity_insights_placeholder() {
    $topics = [
        [__('Cybersecurity', 'infinity-enterprise'), __('Practical guidance on exposure, controls, remediation priorities and operational resilience.', 'infinity-enterprise')],
        [__('Software Engineering', 'infinity-enterprise'), __('Clear thinking on architecture, maintainability, quality and dependable delivery.', 'infinity-enterprise')],
        [__('Technology Strategy', 'infinity-enterprise'), __('Decision frameworks for aligning platforms, infrastructure and investment with operating needs.', 'infinity-enterprise')],
    ];
    $html = '<div class="content-grid insights-placeholder" aria-label="' . esc_attr__('Editorial focus areas', 'infinity-enterprise') . '">';
    foreach ($topics as $index => [$topic, $summary]) {
        $html .= '<article class="content-card insight-placeholder-card"><div class="placeholder-art placeholder-art-' . esc_attr((string) ($index + 1)) . '" aria-hidden="true"><span></span></div><div class="card-body"><div class="eyebrow">' . esc_html__('Editorial focus', 'infinity-enterprise') . '</div><h3>' . esc_html($topic) . '</h3><p>' . esc_html($summary) . '</p></div></article>';
    }
    return $html . '</div>';
}

function infinity_photo_story() {
    $cards = [
        ['cybersecurity', __('Secure', 'infinity-enterprise'), __('Assess and strengthen', 'infinity-enterprise'), __('Security reviews grounded in the systems and risks your organisation actually operates.', 'infinity-enterprise'), __('Cybersecurity analyst reviewing infrastructure risk', 'infinity-enterprise')],
        ['software-engineering', __('Engineer', 'infinity-enterprise'), __('Build with purpose', 'infinity-enterprise'), __('Applications and platforms shaped through clear architecture and close technical collaboration.', 'infinity-enterprise'), __('Software engineers reviewing application architecture', 'infinity-enterprise')],
        ['cloud-infrastructure', __('Operate', 'infinity-enterprise'), __('Reliable foundations', 'infinity-enterprise'), __('Infrastructure planned, configured and improved with operational continuity in mind.', 'infinity-enterprise'), __('Infrastructure engineer inspecting a data centre', 'infinity-enterprise')],
    ];
    $html = '<div class="photo-story"><div class="photo-story-heading"><p class="eyebrow">' . esc_html__('Inside the work', 'infinity-enterprise') . '</p><h2>' . esc_html__('Disciplined engineering. Visible collaboration.', 'infinity-enterprise') . '</h2><p>' . esc_html__('Experienced people, structured decisions and technology environments designed for dependable delivery.', 'infinity-enterprise') . '</p></div><div class="photo-story-grid">';
    foreach ($cards as [$asset, $label, $title, $copy, $alt]) {
        $html .= '<article class="photo-card"><div class="photo-card-media"><img src="' . esc_url(get_theme_file_uri('/assets/images/editorial/' . $asset . '.webp')) . '" width="1400" height="876" loading="lazy" alt="' . esc_attr($alt) . '"></div><div class="photo-card-copy"><p class="eyebrow">' . esc_html($label) . '</p><h3>' . esc_html($title) . '</h3><p>' . esc_html($copy) . '</p></div></article>';
    }
    return $html . '</div></div>';
}

function infinity_render_collection($kind) {
    ob_start();
    if ($kind === 'contact') {
        $id = absint(get_theme_mod('infinity_contact_form_id', get_option('iloc_cf7_form_id', 0)));
        if ($id && shortcode_exists('contact-form-7')) {
            echo '<div id="service-enquiry" class="service-enquiry-form">' . do_shortcode('[contact-form-7 id="' . esc_attr((string) $id) . '"]') . '</div>';
        } else {
            echo '<div id="service-enquiry" class="contact-fallback"><h3>' . esc_html__('Ready to discuss your requirement?', 'infinity-enterprise') . '</h3><p>' . esc_html__('Contact Form 7 can be activated at any time. Until then, email our team and include the service you need, your objective and any timing considerations.', 'infinity-enterprise') . '</p><a class="precision-button precision-button-dark" href="' . esc_url('mailto:info@infinitylinesofcode.com?subject=Service%20enquiry') . '">' . esc_html__('Email your enquiry', 'infinity-enterprise') . '</a></div>';
            if (infinity_is_editor_preview()) { echo '<p class="editor-note">' . esc_html__('Contact Form 7 is not active. The email fallback is displayed.', 'infinity-enterprise') . '</p>'; }
        }
        infinity_contact_details();
        return ob_get_clean();
    }
    if ($kind === 'services') {
        echo '<div class="service-grid">';
        foreach (infinity_services() as $slug => $service) {
            $page = get_page_by_path('services/' . $slug);
            $title = $page ? get_the_title($page) : $service[0];
            $summary = $page && has_excerpt($page) ? get_the_excerpt($page) : $service[1];
            echo '<article class="service-card">' . infinity_icon($service[2]) . '<h3><a href="' . esc_url(infinity_page_url('services/' . $slug)) . '">' . esc_html($title) . '</a></h3><p>' . esc_html($summary) . '</p><div class="service-card-actions"><a class="text-link" href="' . esc_url(infinity_page_url('services/' . $slug)) . '">' . esc_html__('View service', 'infinity-enterprise') . '</a><a class="service-request-link" href="' . esc_url(add_query_arg('service', $title, infinity_page_url('contact')) . '#service-enquiry') . '">' . esc_html__('Request this service', 'infinity-enterprise') . '</a></div></article>';
        }
        echo '</div>';
        if (is_front_page()) { echo infinity_photo_story(); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped component markup.
        return ob_get_clean();
    }

    $map = ['clients' => 'iloc_client', 'projects' => 'iloc_project', 'solutions' => 'iloc_solution', 'testimonials' => 'iloc_testimonial', 'insights' => 'post'];
    if (!isset($map[$kind])) { return ''; }
    $args = [
        'post_type' => $map[$kind],
        'post_status' => 'publish',
        'posts_per_page' => $kind === 'clients' ? 50 : ($kind === 'projects' ? (is_front_page() ? 4 : 12) : 3),
        'orderby' => in_array($kind, ['clients', 'projects'], true) ? ['menu_order' => 'ASC', 'title' => 'ASC'] : 'date',
        'no_found_rows' => true,
    ];
    if ($kind === 'insights') {
        $hello = get_page_by_path('hello-world', OBJECT, 'post');
        if ($hello && strpos($hello->post_content, 'Welcome to WordPress') !== false) { $args['post__not_in'] = [$hello->ID]; }
    }
    $query = new WP_Query($args);
    if (!$query->have_posts()) {
        echo $kind === 'insights' ? infinity_insights_placeholder() : infinity_empty_collection($kind); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        return ob_get_clean();
    }

    if ($kind === 'clients') {
        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $name = get_the_title();
            if ($url) {
                $items[] = '<li><svg class="client-logo" viewBox="0 0 220 64" role="img" aria-label="' . esc_attr($name) . '"><image href="' . esc_url($url) . '" x="0" y="0" width="220" height="64" preserveAspectRatio="xMidYMid meet"/></svg></li>';
            } else {
                $items[] = '<li><span class="client-name">' . esc_html($name) . '</span></li>';
            }
        }
        $group = implode('', $items);
        echo '<div class="client-carousel" role="region" aria-label="' . esc_attr__('Client organisations', 'infinity-enterprise') . '"><div class="client-controls" role="group" aria-label="' . esc_attr__('Client carousel controls', 'infinity-enterprise') . '"><button type="button" data-prev aria-label="' . esc_attr__('Previous clients', 'infinity-enterprise') . '">←</button><button type="button" data-pause aria-label="' . esc_attr__('Pause client carousel', 'infinity-enterprise') . '">' . esc_html__('Pause', 'infinity-enterprise') . '</button><button type="button" data-next aria-label="' . esc_attr__('Next clients', 'infinity-enterprise') . '">→</button></div><div class="client-marquee" tabindex="0" aria-label="' . esc_attr__('Client organisations — animation pauses on hover or focus', 'infinity-enterprise') . '"><div class="client-track"><ul class="client-group">' . $group . '</ul><ul class="client-group" aria-hidden="true">' . $group . '</ul></div></div></div>';
    } else {
        if ($kind === 'projects') {
            $terms = get_terms(['taxonomy' => 'iloc_service', 'hide_empty' => true]);
            echo '<div class="project-filters" role="group" aria-label="' . esc_attr__('Filter projects', 'infinity-enterprise') . '"><button class="is-active" aria-pressed="true" data-filter="all">' . esc_html__('All Projects', 'infinity-enterprise') . '</button>';
            if (!is_wp_error($terms)) { foreach ($terms as $term) { echo '<button aria-pressed="false" data-filter="' . esc_attr($term->slug) . '">' . esc_html($term->name) . '</button>'; } }
            echo '</div><p class="screen-reader-text" data-filter-status aria-live="polite"></p>';
        }
        echo '<div class="content-grid" data-collection="' . esc_attr($kind) . '">';
        while ($query->have_posts()) { $query->the_post(); get_template_part('template-parts/card'); }
        echo '</div>';
        if ($kind === 'projects') { echo '<a class="text-link collection-link" href="' . esc_url(get_post_type_archive_link('iloc_project')) . '">' . esc_html__('View all case studies', 'infinity-enterprise') . ' ↗</a>'; }
    }
    wp_reset_postdata();
    return ob_get_clean();
}
