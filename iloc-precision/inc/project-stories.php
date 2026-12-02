<?php
if (!defined('ABSPATH')) { exit; }

function iloc_project_stories() {
    return [
        'zisco-steel-website' => [
            'services' => ['web-platforms'],
            'audience' => 'Customers and partners looking for ZISCO Steel’s industrial products, engineering services and contact information.',
            'scope' => 'Infinity Lines of Code designed and developed the corporate website. The public site organises information about the company, its products, services and projects.',
            'url' => 'https://ziscosteel.co.zw/',
        ],
        'alberta-black-therapists-network-website' => [
            'services' => ['web-platforms'],
            'audience' => 'People looking for Black therapists in Alberta, and practitioners interested in joining the network.',
            'scope' => 'Infinity Lines of Code designed the network’s website. Visitors can find the therapist directory, browse resources and learn how to join or support the organisation.',
            'url' => 'https://albertablacktherapistnetwork.com/',
        ],
        'security-and-quality-assurance-engagements' => [
            'services' => ['cybersecurity', 'quality-engineering'],
            'audience' => 'Cell Insurance is one of the organisations represented in this security and quality assurance portfolio.',
            'scope' => 'The published engagement scope covers vulnerability assessment, penetration testing and quality assurance. Engagement findings and system details are confidential.',
        ],
    ];
}

function iloc_related_project_stories($service_slug) {
    if (!post_type_exists('iloc_project')) { return; }
    $projects = [];
    foreach (iloc_project_stories() as $slug => $story) {
        if (!in_array($service_slug, $story['services'], true)) { continue; }
        $project = get_page_by_path($slug, OBJECT, 'iloc_project');
        if ($project && $project->post_status === 'publish') { $projects[] = $project; }
    }
    if (!$projects) { return; }
    ?>
    <section class="section pale">
        <div class="wrap iloc-related-projects">
            <h2>Related work</h2>
            <ul>
                <?php foreach ($projects as $project) { ?>
                    <li><a href="<?php echo esc_url(get_permalink($project)); ?>"><?php echo esc_html(get_the_title($project)); ?></a></li>
                <?php } ?>
            </ul>
        </div>
    </section>
    <?php
}
