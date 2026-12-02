<?php
if (!defined('ABSPATH')) { exit; }
get_header();
$asset = static fn(string $path): string => esc_url(get_theme_file_uri('/assets/images/' . ltrim($path, '/')));
?>
<section class="precision-hero" aria-labelledby="precision-hero-title">
  <div class="precision-hero-art" aria-hidden="true"><img src="<?php echo $asset('precision/hero-infinity.webp'); ?>" width="1536" height="1024" alt=""></div>
  <div class="wrap precision-hero-inner">
    <div class="precision-hero-copy">
      <p class="precision-kicker"><span>01</span><span aria-hidden="true">/</span><?php esc_html_e('Engineering the future', 'iloc-precision'); ?></p>
      <h1 id="precision-hero-title"><?php esc_html_e('Complex challenges.', 'iloc-precision'); ?><br><em><?php esc_html_e('Precisely engineered.', 'iloc-precision'); ?></em></h1>
      <p class="precision-lead"><?php esc_html_e('We design, build and secure the digital systems that businesses depend on.', 'iloc-precision'); ?></p>
      <div class="precision-actions"><a class="precision-button precision-button-dark" href="<?php echo esc_url(infinity_page_url('services')); ?>"><?php esc_html_e('Explore Our Services', 'iloc-precision'); ?></a><a class="precision-text-link" href="<?php echo esc_url(infinity_page_url('contact')); ?>"><?php esc_html_e('Talk to Our Team', 'iloc-precision'); ?></a></div>
    </div>
    <div class="precision-hero-meta" aria-hidden="true"><span>ILOC</span><span>EST. DIGITAL<br>SOLUTIONS</span></div>
    <div class="precision-coordinate" aria-hidden="true">17.8252° S<br>31.0335° E</div>
    <div class="precision-disciplines"><span class="precision-slashes" aria-hidden="true">///</span><span>Software</span><i>/</i><span>Security</span><i>/</i><span>Infrastructure</span><i>/</i><span>Transformation</span></div>
  </div>
</section>
<section class="precision-trust" aria-label="<?php esc_attr_e('Trusted through experience', 'iloc-precision'); ?>"><div class="wrap precision-trust-inner"><p><?php esc_html_e('Trusted through experience', 'iloc-precision'); ?></p><?php echo infinity_render_collection('clients'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></section>
<section class="precision-services" aria-labelledby="precision-services-title">
  <img class="precision-services-art" src="<?php echo $asset('precision/services-mesh.webp'); ?>" width="2048" height="683" loading="lazy" alt="">
  <div class="wrap precision-services-grid"><div class="precision-services-intro"><span class="precision-rule"></span><h2 id="precision-services-title"><?php esc_html_e('We build what matters.', 'iloc-precision'); ?></h2><p><?php esc_html_e('Enterprise technology solutions that deliver security, performance and measurable business impact.', 'iloc-precision'); ?></p></div><div class="precision-service-list">
  <?php
  $service_images = [
      'cybersecurity' => 'cybersecurity.webp',
      'software-engineering' => 'software-engineering.webp',
      'quality-engineering' => 'about-team.webp',
      'cloud-infrastructure' => 'cloud-infrastructure.webp',
  ];
  foreach (array_slice(infinity_services(), 0, 4, true) as $slug => $service) : ?>
    <a class="precision-service-row" href="<?php echo esc_url(infinity_page_url('services/' . $slug)); ?>">
      <img src="<?php echo $asset('editorial/' . ($service_images[$slug] ?? 'software-engineering.webp')); ?>" alt="" width="1400" height="876" loading="lazy">
      <div class="precision-service-card-copy">
        <?php echo infinity_icon($service[2]); ?>
        <strong><?php echo esc_html($service[0]); ?></strong>
        <small><?php echo esc_html($service[1]); ?></small>
      </div>
    </a>
  <?php endforeach; ?></div></div>
</section>
<section class="precision-work precision-section" aria-labelledby="precision-work-title"><div class="wrap"><div class="precision-section-head"><div><p class="precision-label"><?php esc_html_e('Selected experience', 'iloc-precision'); ?></p><h2 id="precision-work-title"><?php esc_html_e('Built across sectors, systems and risk.', 'iloc-precision'); ?></h2></div><p><?php esc_html_e('Website delivery, business software, platform customisation, security assessment and quality assurance—grounded in real organisational requirements.', 'iloc-precision'); ?></p></div>
<?php $projects = infinity_render_collection('projects'); if (strpos($projects, 'collection-empty') === false) { echo $projects; } else { ?><div class="precision-work-grid" aria-label="<?php esc_attr_e('Capability previews', 'iloc-precision'); ?>"><article class="precision-work-card"><img src="<?php echo $asset('editorial/cybersecurity.webp'); ?>" width="1400" height="876" loading="lazy" alt="Cybersecurity analyst reviewing operational risk"><div><small><?php esc_html_e('Capability preview', 'iloc-precision'); ?></small><h3><?php esc_html_e('Security assessment and remediation', 'iloc-precision'); ?></h3><p><?php esc_html_e('Vulnerability assessment / practical remediation', 'iloc-precision'); ?></p></div></article><article class="precision-work-card"><img src="<?php echo $asset('editorial/cloud-infrastructure.webp'); ?>" width="1400" height="876" loading="lazy" alt="Infrastructure engineer inspecting a data centre"><div><small><?php esc_html_e('Capability preview', 'iloc-precision'); ?></small><h3><?php esc_html_e('Resilient digital infrastructure', 'iloc-precision'); ?></h3><p><?php esc_html_e('Infrastructure review / operational hardening', 'iloc-precision'); ?></p></div></article></div><?php } ?></div></section>
<section class="precision-process precision-section" aria-labelledby="precision-process-title"><div class="wrap precision-process-layout"><div><p class="precision-label"><?php esc_html_e('Our approach', 'iloc-precision'); ?></p><h2 id="precision-process-title"><?php esc_html_e('A structured path to real outcomes.', 'iloc-precision'); ?></h2></div><ol><?php $steps = [['Discover','Understand your goals, challenges and opportunities.'],['Design','Architect practical, secure and scalable solutions.'],['Engineer','Build with quality, security and performance in mind.'],['Validate','Test, assess and strengthen for real-world use.'],['Support','Keep systems reliable, secure and continuously improving.']]; foreach ($steps as $index => [$title,$copy]) : ?><li><span aria-hidden="true"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($copy); ?></p></li><?php endforeach; ?></ol></div></section>
<section class="precision-capabilities precision-section"><div class="wrap"><div class="precision-section-head"><div><p class="precision-label"><?php esc_html_e('Built for real environments', 'iloc-precision'); ?></p><h2><?php esc_html_e('Engineering for the way organisations operate.', 'iloc-precision'); ?></h2></div><p><?php esc_html_e('Each environment brings different controls, workflows and continuity requirements. Our approach adapts without compromising maintainability, security or operational clarity.', 'iloc-precision'); ?></p></div><?php $sectors = [['finance','Financial services','Secure systems, controlled change and dependable customer-facing operations.'],['public','Public sector','Accessible digital services, accountable delivery and maintainable platforms.'],['commerce','Retail & commerce','Connected journeys, resilient transactions and platforms that can evolve.'],['professional','Professional services','Efficient workflows, protected information and practical business systems.']]; ?><div class="precision-capability-grid"><?php foreach ($sectors as [$icon,$title,$copy]) : ?><article><?php echo infinity_sector_icon($icon); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($copy); ?></p></article><?php endforeach; ?></div></div></section>
<section class="precision-insights precision-section"><div class="wrap"><div class="precision-section-head"><div><p class="precision-label"><?php esc_html_e('Insights', 'iloc-precision'); ?></p><h2><?php esc_html_e('Clear thinking for complex systems.', 'iloc-precision'); ?></h2></div><a class="precision-text-link" href="<?php echo esc_url(infinity_page_url('insights')); ?>"><?php esc_html_e('View all insights', 'iloc-precision'); ?></a></div><?php echo infinity_render_collection('insights'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></section>
<section class="precision-final-cta" aria-labelledby="precision-cta-title"><div class="wrap precision-final-grid"><h2 id="precision-cta-title"><?php esc_html_e('Let’s make the complex work.', 'iloc-precision'); ?></h2><p><?php esc_html_e('Have a project, idea or challenge in mind? We’re ready to help you turn it into a secure, scalable and impactful solution.', 'iloc-precision'); ?></p><a class="precision-button precision-button-light" href="<?php echo esc_url(infinity_page_url('contact')); ?>"><?php esc_html_e('Start a Conversation', 'iloc-precision'); ?></a></div></section>
<?php get_footer(); ?>
