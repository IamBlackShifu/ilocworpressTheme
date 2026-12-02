<?php
if (!defined('ABSPATH')) { exit; }

function iloc_service_catalogue() {
    return [
        'cybersecurity' => [
            'title' => 'Cybersecurity Services',
            'kicker' => 'Reduce uncertainty. Prioritise what matters.',
            'summary' => 'Understand exposure, strengthen controls and make defensible security decisions across applications, infrastructure and operations.',
            'image' => 'editorial/cybersecurity.webp',
            'image_alt' => 'Cybersecurity analyst reviewing infrastructure risk',
            'challenge' => 'Security teams often face incomplete asset visibility, fragmented controls and long remediation lists without clear business priority. We translate technical exposure into an actionable programme.',
            'outcome' => 'A documented view of risk, prioritised actions and evidence your technical and leadership teams can use to make decisions.',
            'capabilities' => [
                ['Vulnerability assessment', 'Identify and contextualise weaknesses across approved applications, networks and infrastructure.'],
                ['Penetration testing', 'Authorised testing under agreed scope, rules of engagement and escalation procedures.'],
                ['Application security review', 'Review authentication, access control, configuration and common application risk areas.'],
                ['Infrastructure hardening', 'Assess configuration and recommend practical improvements for servers, endpoints and cloud environments.'],
                ['Remediation verification', 'Retest agreed findings and document whether corrective actions address the reported exposure.'],
                ['Security advisory', 'Support architecture, procurement and operational decisions with risk-informed technical guidance.'],
            ],
            'deliverables' => ['Agreed scope and rules of engagement', 'Executive and technical findings report', 'Prioritised remediation roadmap', 'Findings walkthrough and optional retest'],
            'sectors' => ['Financial services', 'Public and regulatory bodies', 'Energy and infrastructure', 'Digital platforms'],
            'faqs' => [
                ['Will testing disrupt our systems?', 'Testing windows, exclusions, rate limits and escalation routes are agreed before work begins. The method is adjusted to the operational sensitivity of the environment.'],
                ['Do you provide a remediation plan?', 'Yes. Findings are prioritised and accompanied by practical corrective guidance. Implementation support and verification can be scoped separately.'],
                ['Can you test a third-party platform?', 'Only with written authorisation from the system owner and an agreed scope that respects provider policies and legal requirements.'],
                ['Do you publish client security findings?', 'No. Security-sensitive details remain confidential. Public references are limited to approved engagement descriptions.'],
            ],
        ],
        'software-engineering' => [
            'title' => 'Software Engineering',
            'kicker' => 'Software shaped around how your organisation works.',
            'summary' => 'Design, build and integrate maintainable applications, APIs and business systems that support real operational workflows.',
            'image' => 'editorial/software-engineering.webp',
            'image_alt' => 'Software engineers reviewing application architecture',
            'challenge' => 'Disconnected tools, manual handoffs and inflexible legacy systems create delays and unreliable information. We design software around the users, decisions and data flows that matter.',
            'outcome' => 'A dependable system with clear ownership, testable requirements and an architecture your organisation can operate and evolve.',
            'capabilities' => [
                ['Business applications', 'Purpose-built systems for internal operations, service delivery and customer workflows.'],
                ['API engineering', 'Documented interfaces that connect platforms and support controlled data exchange.'],
                ['Systems integration', 'Connect existing tools while accounting for data quality, failure handling and support ownership.'],
                ['Workflow digitisation', 'Replace repetitive manual processes with traceable, role-aware digital workflows.'],
                ['Application modernisation', 'Assess and incrementally improve ageing systems without losing critical business logic.'],
                ['Odoo customisation', 'Adapt Odoo modules and workflows to verified organisation-specific operating requirements.'],
            ],
            'deliverables' => ['Discovery and requirements record', 'Architecture and delivery plan', 'Tested application increments', 'Deployment, documentation and handover'],
            'sectors' => ['Professional services', 'Retail and commerce', 'Public sector', 'Property and operations'],
            'faqs' => [
                ['Can you work with an existing system?', 'Yes. We begin with a technical and operational assessment, then recommend integration, incremental modernisation or replacement based on evidence.'],
                ['How is scope controlled?', 'Requirements are prioritised into reviewable increments. Changes are documented with their effect on cost, timing and technical risk before implementation.'],
                ['Who owns the software?', 'Ownership and licensing are defined in the engagement agreement. Third-party and open-source components retain their respective licences.'],
                ['Do you provide ongoing support?', 'Support, monitoring and improvement can be included as a defined post-launch service with clear response and ownership expectations.'],
            ],
        ],
        'quality-engineering' => [
            'title' => 'Quality Engineering & Testing',
            'kicker' => 'Release with evidence, not assumptions.',
            'summary' => 'Build confidence in software through risk-based testing, quality strategy, automation and clear release evidence.',
            'image' => 'editorial/software-engineering.webp',
            'image_alt' => 'Quality engineering team reviewing application behavior',
            'challenge' => 'Late testing, unclear acceptance criteria and inconsistent environments allow defects to reach customers. We bring quality into planning, engineering and release decisions.',
            'outcome' => 'Clear quality risks, traceable test evidence and a practical path to more dependable releases.',
            'capabilities' => [
                ['Quality strategy', 'Define quality objectives, risks, responsibilities and evidence required for release decisions.'],
                ['Functional testing', 'Validate critical workflows, integrations, business rules and error handling against agreed expectations.'],
                ['Test automation', 'Automate stable, valuable checks with maintainable suites integrated into delivery workflows.'],
                ['Performance assessment', 'Evaluate response behavior and capacity under agreed, controlled workload scenarios.'],
                ['User acceptance support', 'Prepare scenarios, environments and evidence so business stakeholders can validate readiness.'],
                ['Quality coaching', 'Improve requirements, reviews, test design and defect learning within delivery teams.'],
            ],
            'deliverables' => ['Risk-based test strategy', 'Test cases and traceability record', 'Defect and release-readiness reporting', 'Automation assets where agreed'],
            'sectors' => ['Insurance and finance', 'Regulated services', 'Commerce platforms', 'Enterprise applications'],
            'faqs' => [
                ['Can you test before requirements are complete?', 'We can start by identifying risks and clarifying acceptance criteria, but meaningful verification requires agreed expected behavior.'],
                ['Will you automate every test?', 'No. Automation is selected where repeatability and value justify maintenance. Exploratory, usability and changing workflows often need human evaluation.'],
                ['Can you work with our developers?', 'Yes. Quality engineering is most effective when embedded in planning, review, delivery and incident learning rather than isolated at the end.'],
                ['Do you certify that software has no defects?', 'No responsible test programme can prove the absence of all defects. We provide evidence, residual-risk context and a clear account of scope and limitations.'],
            ],
        ],
        'cloud-infrastructure' => [
            'title' => 'Cloud & Infrastructure',
            'kicker' => 'Reliable foundations for critical digital services.',
            'summary' => 'Plan, deploy and improve secure infrastructure with clear operational ownership, recoverability and room to scale.',
            'image' => 'editorial/cloud-infrastructure.webp',
            'image_alt' => 'Infrastructure engineer inspecting a data centre',
            'challenge' => 'Unclear ownership, configuration drift and weak recovery planning make infrastructure expensive and fragile. We connect architecture decisions to operational reality.',
            'outcome' => 'A documented, supportable platform with known dependencies, sensible controls and an improvement path aligned to business needs.',
            'capabilities' => [
                ['Infrastructure assessment', 'Review topology, dependencies, configuration, resilience and operational pain points.'],
                ['Cloud architecture', 'Design hosting patterns around workload, security, availability and cost requirements.'],
                ['Migration planning', 'Sequence changes, dependencies, validation and rollback for controlled platform transitions.'],
                ['Deployment automation', 'Improve repeatability and traceability through appropriate infrastructure and release automation.'],
                ['Backup and recovery', 'Define recovery objectives, responsibilities and testable backup and restoration procedures.'],
                ['Operational improvement', 'Strengthen monitoring, documentation, access control and incident readiness.'],
            ],
            'deliverables' => ['Current-state architecture assessment', 'Target architecture and migration roadmap', 'Configured or automated platform scope', 'Runbooks and operational handover'],
            'sectors' => ['Financial services', 'Public sector', 'Digital products', 'Professional services'],
            'faqs' => [
                ['Do you recommend one cloud provider?', 'No. Provider selection follows workload, regulatory, integration, skills and commercial requirements rather than a default vendor preference.'],
                ['Can you migrate without downtime?', 'Some workloads can support low- or no-downtime patterns, but this depends on architecture and data constraints. We document realistic interruption and rollback expectations.'],
                ['Will you manage the platform after launch?', 'Operational support can be scoped with explicit responsibilities, access controls, response expectations and escalation routes.'],
                ['How do you control cloud cost?', 'We connect resource choices, usage visibility, ownership and review routines. Cost optimisation is treated alongside reliability and security, not in isolation.'],
            ],
        ],
        'digital-transformation' => [
            'title' => 'IT Consulting & Digital Transformation',
            'kicker' => 'Turn technology decisions into an executable programme.',
            'summary' => 'Align systems, investment and delivery priorities with how your organisation operates and where it needs to go.',
            'image' => 'editorial/contact-consultation.webp',
            'image_alt' => 'Technology consultant facilitating a planning discussion',
            'challenge' => 'Technology portfolios accumulate duplicated tools, hidden dependencies and competing priorities. We create decision clarity before recommending platforms or programmes.',
            'outcome' => 'A realistic roadmap with clear priorities, dependencies, governance and next actions your leadership and delivery teams can use.',
            'capabilities' => [
                ['Technology assessment', 'Review systems, processes, risks, costs and operating constraints against business objectives.'],
                ['Digital roadmap', 'Sequence practical initiatives with dependencies, value, risk and organisational readiness in view.'],
                ['Solution architecture', 'Define system boundaries, integrations and non-functional requirements before procurement or build.'],
                ['Vendor and platform evaluation', 'Structure requirements and compare options without allowing feature lists to replace operational fit.'],
                ['Delivery governance', 'Establish decision rights, assurance points, reporting and ownership for technology initiatives.'],
                ['Fractional technology advisory', 'Provide experienced, independent guidance for defined leadership and decision needs.'],
            ],
            'deliverables' => ['Current-state findings', 'Prioritised transformation roadmap', 'Architecture or procurement brief', 'Governance and execution recommendations'],
            'sectors' => ['Growing enterprises', 'Professional services', 'Public institutions', 'Multi-site operations'],
            'faqs' => [
                ['Do you begin by recommending software?', 'No. We first clarify objectives, workflows, constraints and ownership. A platform recommendation only follows when it is supported by those findings.'],
                ['Can you help with an existing programme?', 'Yes. We can assess scope, architecture, delivery evidence and governance, then recommend focused recovery or improvement actions.'],
                ['Is this only for large organisations?', 'No. The depth is adjusted to the decision. A focused assessment can help a smaller organisation avoid an expensive or poorly fitting commitment.'],
                ['Can you remain independent during vendor selection?', 'Yes. Evaluation criteria, conflicts and commercial relationships should be transparent so recommendations remain defensible.'],
            ],
        ],
        'web-platforms' => [
            'title' => 'Web Development & Digital Platforms',
            'kicker' => 'Digital experiences designed to earn action and trust.',
            'summary' => 'Create accessible, fast and maintainable websites, portals and commerce experiences around clear customer and organisational goals.',
            'image' => 'editorial/hero-enterprise.webp',
            'image_alt' => 'Digital team reviewing a modern web platform',
            'challenge' => 'Outdated content, unclear journeys and disconnected web tools make it hard for visitors to understand an organisation or complete important tasks.',
            'outcome' => 'A focused digital platform with clear journeys, manageable content and the technical foundations for reliable day-to-day operation.',
            'capabilities' => [
                ['Corporate websites', 'Position services and experience with a clear content structure, responsive design and credible calls to action.'],
                ['WordPress platforms', 'Develop editable themes and content models without sacrificing performance, security or maintainability.'],
                ['Customer portals', 'Design authenticated experiences around verified user roles, workflows and information needs.'],
                ['Commerce experiences', 'Connect product discovery, transactions and operational integrations for practical customer journeys.'],
                ['Performance and accessibility', 'Improve speed, resilience and inclusive use through measurable engineering and content decisions.'],
                ['Platform care', 'Provide controlled updates, monitoring, content support and continuous improvement after launch.'],
            ],
            'deliverables' => ['Discovery and content architecture', 'Responsive interface design', 'Developed and tested platform', 'Content handover and launch support'],
            'sectors' => ['Legal and professional services', 'Property and construction', 'Public organisations', 'Retail and commerce'],
            'faqs' => [
                ['Can our team update the website?', 'Yes. Editorial roles and content components are designed around the people who will maintain the platform. Training and handover are included when scoped.'],
                ['Do you provide content and photography?', 'We can structure and refine supplied content and coordinate a defined content-production scope. Claims, client references and legal content still require owner approval.'],
                ['Can you improve an existing website?', 'Yes. We can assess content, user journeys, performance, accessibility, security and maintainability before recommending focused improvements or a rebuild.'],
                ['What happens after launch?', 'A launch plan covers validation, ownership and monitoring. Ongoing maintenance and improvement can be provided under a separate support scope.'],
            ],
        ],
    ];
}

function iloc_get_current_service() {
    $post = get_post();
    if (!$post || $post->post_type !== 'page') { return null; }
    $parent = $post->post_parent ? get_post($post->post_parent) : null;
    if (!$parent || $parent->post_name !== 'services') { return null; }
    $catalogue = iloc_service_catalogue();
    if (!isset($catalogue[$post->post_name])) { return null; }
    return array_merge(['slug' => $post->post_name], $catalogue[$post->post_name]);
}

function iloc_render_service_page($service) {
    $contact_url = add_query_arg('service', $service['title'], infinity_page_url('contact')) . '#service-enquiry';
    ?>
    <article <?php post_class('iloc-service-page'); ?> data-service-name="<?php echo esc_attr($service['title']); ?>">
        <header class="iloc-service-hero dark-section">
            <img class="iloc-service-hero-image" src="<?php echo esc_url(get_theme_file_uri('/assets/images/' . $service['image'])); ?>" alt="<?php echo esc_attr($service['image_alt']); ?>" width="1400" height="876">
            <div class="wrap iloc-service-hero-grid">
                <div>
                    <p class="eyebrow">Our expertise</p>
                    <h1><?php echo esc_html($service['title']); ?></h1>
                    <p class="iloc-service-kicker"><?php echo esc_html($service['kicker']); ?></p>
                    <p class="iloc-service-summary"><?php echo esc_html($service['summary']); ?></p>
                    <div class="iloc-service-actions">
                        <a class="precision-button precision-button-light" href="#request-service">Request this service</a>
                        <a class="iloc-quiet-link" href="<?php echo esc_url(infinity_page_url('our-work')); ?>">See our experience</a>
                    </div>
                </div>
            </div>
        </header>

        <section class="iloc-service-context section">
            <div class="wrap iloc-service-context-grid">
                <div><p class="eyebrow">The operating challenge</p><h2>Move from uncertainty to a controlled next step.</h2></div>
                <div><p><?php echo esc_html($service['challenge']); ?></p><p class="iloc-outcome"><strong>What changes:</strong> <?php echo esc_html($service['outcome']); ?></p></div>
            </div>
        </section>

        <section class="iloc-service-capabilities section pale">
            <div class="wrap">
                <div class="iloc-service-heading"><div><p class="eyebrow">Capabilities</p><h2>What we can take responsibility for.</h2></div><p>Scope is selected around the problem, environment and evidence needed—not a generic bundle.</p></div>
                <div class="iloc-capability-grid">
                    <?php foreach ($service['capabilities'] as $capability) { ?>
                        <article><span aria-hidden="true"></span><h3><?php echo esc_html($capability[0]); ?></h3><p><?php echo esc_html($capability[1]); ?></p></article>
                    <?php } ?>
                </div>
            </div>
        </section>

        <section class="iloc-service-delivery section dark-section">
            <div class="wrap iloc-service-delivery-grid">
                <div><p class="eyebrow">A defined engagement</p><h2>Clear work. Clear evidence. Clear handover.</h2><p>Every engagement begins with objectives, scope, responsibilities and constraints. Delivery is reviewed at agreed checkpoints so there are no surprises at handover.</p></div>
                <div>
                    <h3>Typical deliverables</h3>
                    <ul><?php foreach ($service['deliverables'] as $item) { ?><li><?php echo esc_html($item); ?></li><?php } ?></ul>
                </div>
            </div>
        </section>

        <section class="iloc-service-process section">
            <div class="wrap">
                <div class="iloc-service-heading"><div><p class="eyebrow">How we engage</p><h2>A disciplined route from brief to outcome.</h2></div><p>The precise activities vary by service, but ownership and decision points remain visible throughout.</p></div>
                <ol>
                    <li><strong>Discover</strong><span>Clarify the objective, users, environment, constraints and evidence already available.</span></li>
                    <li><strong>Define</strong><span>Agree scope, responsibilities, assumptions, deliverables and acceptance criteria.</span></li>
                    <li><strong>Deliver</strong><span>Execute in reviewable increments with documented risks, decisions and progress.</span></li>
                    <li><strong>Validate</strong><span>Test the result against agreed requirements and resolve material gaps.</span></li>
                    <li><strong>Handover</strong><span>Transfer documentation, knowledge, ownership and the recommended next actions.</span></li>
                </ol>
            </div>
        </section>

        <section class="iloc-service-sectors section pale">
            <div class="wrap iloc-service-context-grid">
                <div><p class="eyebrow">Built for real environments</p><h2>Relevant across organisations with serious operational needs.</h2></div>
                <ul><?php foreach ($service['sectors'] as $sector) { ?><li><?php echo esc_html($sector); ?></li><?php } ?></ul>
            </div>
        </section>

        <?php iloc_related_project_stories($service['slug']); ?>
        <section class="iloc-service-faq section">
            <div class="wrap iloc-service-faq-grid">
                <div><p class="eyebrow">Questions before you engage</p><h2>Practical answers, upfront.</h2><p>If your requirement is unusual, use the form below and describe the operating context rather than trying to choose a perfect category.</p></div>
                <div><?php foreach ($service['faqs'] as $faq) { ?><details><summary><?php echo esc_html($faq[0]); ?></summary><p><?php echo esc_html($faq[1]); ?></p></details><?php } ?></div>
            </div>
        </section>

        <section id="request-service" class="iloc-service-request section dark-section" data-selected-service="<?php echo esc_attr($service['title']); ?>">
            <div class="wrap iloc-service-request-grid">
                <div><p class="eyebrow">Start with the requirement</p><h2>Tell us what needs to change.</h2><p>Share the objective, current situation and any timing or governance constraints. We will respond through <strong>info@infinitylinesofcode.com</strong>.</p><p class="iloc-form-note">The selected service is already set to <strong><?php echo esc_html($service['title']); ?></strong>.</p></div>
                <div class="service-enquiry-form">
                    <?php
                    $form_id = absint(get_option('iloc_cf7_form_id', get_theme_mod('infinity_contact_form_id', 0)));
                    if ($form_id && shortcode_exists('contact-form-7')) {
                        echo do_shortcode('[contact-form-7 id="' . $form_id . '" title="ILOC Service Enquiry"]');
                    } else {
                        ?><div class="contact-fallback"><h3>Email your requirement</h3><p>Contact Form 7 is not active. You can still send the service, objective and preferred timing directly to our team.</p><a class="precision-button precision-button-dark" href="mailto:info@infinitylinesofcode.com?subject=<?php echo rawurlencode($service['title'] . ' enquiry'); ?>">Email info@infinitylinesofcode.com</a><p><a class="iloc-quiet-link" href="<?php echo esc_url($contact_url); ?>">Open the contact page</a></p></div><?php
                    }
                    ?>
                </div>
            </div>
        </section>
    </article>
    <?php
}
