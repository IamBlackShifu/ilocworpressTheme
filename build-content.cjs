const fs = require('fs'); const path = require('path');
const root = __dirname; const theme = path.join(root, 'infinity-enterprise');
const write = (p, text) => fs.writeFileSync(path.join(theme, p), text);
const p = text => `<!-- wp:paragraph --><p>${text}</p><!-- /wp:paragraph -->`;
const h = (text, level=2, cls='') => `<!-- wp:heading {"level":${level}${cls?`,"className":"${cls}"`:''}} --><h${level} class="wp-block-heading${cls?' '+cls:''}">${text}</h${level}><!-- /wp:heading -->`;
const group = (content, cls='section', tag='div') => `<!-- wp:group {"tagName":"${tag}","className":"${cls}","layout":{"type":"default"}} --><${tag} class="wp-block-group ${cls}">${content}</${tag}><!-- /wp:group -->`;
const image = (name, cls='', alt='') => { const filename = name.includes('.') ? name : `${name}.svg`; return `<!-- wp:image {"sizeSlug":"full","className":"${cls}"} --><figure class="wp-block-image size-full${cls?' '+cls:''}"><img src="{{ASSET}}/${filename}" alt="${alt}"/></figure><!-- /wp:image -->`; };
const eyebrow = text => `<!-- wp:paragraph {"className":"eyebrow"} --><p class="eyebrow">${text}</p><!-- /wp:paragraph -->`;
const button = (label, url, outline=false) => `<!-- wp:button {"className":"${outline?'is-style-outline':''}"} --><div class="wp-block-button ${outline?'is-style-outline':''}"><a class="wp-block-button__link wp-element-button" href="{{HOME}}/${url}/">${label} <span aria-hidden="true">↗</span></a></div><!-- /wp:button -->`;
const buttons = content => `<!-- wp:buttons --><div class="wp-block-buttons">${content}</div><!-- /wp:buttons -->`;
const dynamic = kind => `<!-- wp:infinity/${kind} /-->`;
const section = (content, cls='') => group(group(content, 'wrap'), 'section '+cls, 'section');
const heading = (label, title, copy='') => group(eyebrow(label)+h(title)+(copy?p(copy):''), 'section-heading');
const cta = section(group(eyebrow('The next step')+h('Let’s build something that matters.')+p('Tell us where you want to go. We’ll help you work out how to get there.')+buttons(button('Discuss your project','contact')), 'cta-inner'), 'cta-band');
const strengths = [
 ['Security-Conscious Engineering','Security considerations are integrated into development and infrastructure decisions.'],
 ['Business-Focused Solutions','Technology designed around operational requirements and measurable business objectives.'],
 ['End-to-End Capabilities','Support across design, development, testing, security and ongoing improvement.'],
 ['Accountability & Professionalism','Structured communication, clear deliverables and responsible project execution.'],
 ['Long-Term Thinking','Solutions developed with maintainability, scalability and organisational resilience in mind.']
];
const stages = [['Discover','Understand business objectives, technical requirements and operational constraints.'],['Design','Develop architecture, user experiences and implementation strategies.'],['Engineer','Build and integrate solutions using appropriate technologies and practices.'],['Secure & Validate','Perform quality assurance, security assessments and technical validation.'],['Support & Improve','Assist with deployment, maintenance, improvements and ongoing optimisation.']];
const referenceServices = [
 ['01','Cybersecurity','Assess, protect and strengthen your digital estate.'],
 ['02','Software Engineering','Design, build and integrate reliable software systems.'],
 ['03','Quality Engineering','Test, verify and improve software delivery.'],
 ['04','Cloud & Infrastructure','Create resilient and maintainable foundations.']
];
const referenceServiceRows = group(
 referenceServices.map(([number,title,copy]) =>
  group(eyebrow(number)+h(title,3)+p(copy)+`<a class="reference-service-link" href="{{HOME}}/services/" aria-label="${title}"><span aria-hidden="true">↗</span></a>`,`reference-service-row`)
 ).join(''),'reference-service-list'
);
const home = section(
 group(
  group(eyebrow('01 / Engineering the future')+h('Complex Challenges.<br><span>Precisely engineered.</span>',1)+p('We design, build and secure the digital systems that businesses depend on.')+buttons(button('Explore Our Services','services')+button('Talk to Our Team','contact',true))+group(p('SOFTWARE <span aria-hidden="true">/</span> SECURITY <span aria-hidden="true">/</span> INFRASTRUCTURE <span aria-hidden="true">/</span> TRANSFORMATION'), 'hero-caption'),'hero-copy')
  +image('iloc-infinity-sculpture.png','hero-art','Metallic infinity sculpture representing precision engineering'),'hero-grid'
),'hero')
+section(group(eyebrow('Trusted<br>through<br>experience')+dynamic('clients'),'reference-trust'),'trust-section')
+section(group(
  group(eyebrow('Enterprise technology solutions')+h('WE BUILD<br>WHAT MATTERS.',1)+p('Enterprise technology solutions that deliver security, performance and lasting impact.'),'reference-services-copy')
  +group(referenceServiceRows,'reference-services-panel')
,'reference-services-grid'),'reference-services-section dark-section')
+section(heading('Selected work','Security, engineering, impact.','A look at how we solve real organisational challenges and deliver measurable capabilities.')+dynamic('projects'),'reference-work-section')
+section(group(
  group(eyebrow('Our approach')+h('A structured<br>path to real<br>outcomes.',2),'reference-process-heading')
  +group(stages.map(([title,copy],i)=>group(eyebrow('0'+(i+1))+h(title,3)+p(copy),'reference-process-step')).join(''),'reference-process-grid')
),'reference-process-section')
+section(group(
  h('Let’s make<br>the complex work.',2)+
  group(p('Have a project, idea or challenge in mind? We’ll help you turn it into a secure, scalable and maintainable solution.')+buttons(button('Start a Conversation','contact')),'reference-cta-copy')
,'reference-cta-inner'),'reference-cta-section');
const pages = {home};
pages.about = section(heading('Our company','Technology built around real business needs.','Engineering discipline. Security awareness. Business understanding.'),'page-hero dark-section')+section(group(group(h('A practical technology partner.')+p('Infinity Lines of Code (Pvt) Ltd designs, develops and secures the digital systems that organisations depend on. We bring software engineering, information security and technology consulting together to address practical business challenges.')+p('Technology should do more than simply function. It should create measurable value, strengthen operational resilience and support sustainable growth.'),'about-copy')+image('editorial/about-team.webp','section-photo','Technology team reviewing a system architecture'),'split-layout'))+section(group(group(h('Our mission',3)+p('To help organisations build and operate dependable digital systems through considered engineering and security-conscious delivery.'),'statement')+group(h('Our vision',3)+p('A future where organisations can use technology confidently to grow, adapt and serve their communities.'),'statement'),'two-columns'),'pale')+section(heading('What guides us','Principles that shape our work.')+group(strengths.map(([title,copy])=>group(h(title,3)+p(copy),'strength')).join(''),'strength-grid'))+section(h('Partnerships across borders.')+p('Our focus is Zimbabwe and Southern Africa, with an approach designed to support regional and international collaboration. We agree communication, delivery responsibilities and support arrangements at the start of each engagement.')+h('Technical competencies')+dynamic('services'))+cta;
pages.services = section(heading('Our expertise','Technology that moves<br>your organisation forward.','From strategy and architecture to engineering, security and ongoing improvement.'),'page-hero dark-section')+section(dynamic('services'))+section(h('A clear engagement from day one.')+p('We start by understanding your context, agree a scope and measurable deliverables, and identify dependencies before implementation. The right engagement may be a focused assessment, a defined project or an ongoing technical partnership.'),'pale')+cta;
pages['our-work'] = section(heading('Our work','Work That Demonstrates Capability','Explore published case studies. Client identities and engagement details are shared only with permission.'),'page-hero dark-section')+section(dynamic('projects'))+cta;
pages.solutions = section(heading('Solutions & products','Software with a practical purpose.','Explore our verified platforms, capabilities and availability. Each product page states its current development status.'),'page-hero dark-section')+section(dynamic('solutions'))+cta;
pages.contact = section(heading('Start a conversation','Let’s Build Something That Matters','Whether you are securing existing systems, modernising infrastructure or developing a new digital solution, we would welcome the opportunity to understand your requirements.'),'page-hero dark-section')+section(group(group(h('Tell us about your project.',2)+p('Share your objectives, the service you need and any timing considerations. Please do not include passwords or sensitive system information.')+dynamic('contact'),'contact-form')+group(image('editorial/contact-consultation.webp','section-photo','Technology consultant listening during a project discussion')+h('A thoughtful first step.',3)+p('We’ll use your enquiry to understand the requirement and discuss the appropriate next step. A clear scope starts with a useful conversation.'),'contact-aside'),'split-layout'));
const services = [
 ['cybersecurity','Cybersecurity Services','Understand exposure. Strengthen defences. Build resilience through assessment, remediation and security advisory.','editorial/cybersecurity.webp',
 'Unclear exposure, legacy systems and fragmented security controls can make it difficult to prioritise remediation. We help you understand risk in the context of the systems you operate.',
 ['Vulnerability assessment and prioritised remediation plans','Authorised penetration testing with agreed scope and rules of engagement','Application, configuration and infrastructure security reviews','Patch management guidance, remediation verification and hardening','Security advisory for architecture and operational decisions'],
 'We establish written authorisation, scope, testing windows and escalation routes before assessment. Findings are documented for the intended audience, discussed with your team and followed by an agreed remediation and verification plan.',
 'Assessment methods are chosen for the environment. These may include authenticated scanning, manual testing, configuration review and code analysis. Tool output is reviewed and contextualised rather than treated as a final result.',
 'A clearer view of exposure, prioritised actions and practical recommendations your technical team can implement. Testing scope and limitations are documented.'],
 ['software-engineering','Software Engineering','Purpose-built applications, APIs and business systems that connect your operations and support growth.','editorial/software-engineering.webp',
 'Disconnected tools, manual workflows and inflexible applications slow down delivery. We design software around the information, users and processes that matter to your business.',
 ['Enterprise applications and internal business systems','Web platforms and service-oriented backends','API design, integration and data exchange','Workflow digitisation and application modernisation','Maintainable architecture and technical documentation'],
 'We map the workflow, agree requirements and design the architecture before building in reviewable increments. Testing, deployment preparation and handover are included in the delivery plan.',
 'Languages, application frameworks and databases are selected after assessing integration requirements, expected load, hosting constraints and the skills of the team that will maintain the system.',
 'More coherent workflows, fewer manual handoffs and software that can evolve with changing requirements. Success measures are agreed against the business problem.'],
 ['quality-engineering','Quality Engineering & Testing','Release with confidence through functional testing, automation, performance assessment and quality strategy.','quality',
 'Unclear acceptance criteria and inconsistent testing create uncertainty at release time. We make quality expectations explicit and focus effort on the areas with the greatest operational impact.',
 ['Functional and regression testing','Test automation for repeatable checks','Performance and load assessment','Test planning, strategy and risk analysis','Defect reporting and release-readiness evidence'],
 'We review requirements and risks, design a test approach, prepare representative data and environments, then execute and report. Your team receives reproducible defects and a clear account of coverage and limitations.',
 'Test tooling is selected for the application stack and delivery process. API checks, browser automation, load generation and continuous integration can be combined where appropriate.',
 'Earlier feedback, more repeatable checks and better evidence for release decisions. Quality work supports informed decisions rather than promising defect-free software.'],
 ['cloud-infrastructure','Cloud & Infrastructure','Reliable foundations for your digital operations, from infrastructure planning to deployment and optimisation.','editorial/cloud-infrastructure.webp',
 'Inconsistent configuration, capacity constraints and fragile deployment practices can undermine otherwise sound applications. We help make the operating environment understandable and maintainable.',
 ['Infrastructure assessment and planning','Server deployment and environment configuration','Cloud environment design and implementation','Configuration management and system optimisation','Monitoring, recovery planning and operational documentation'],
 'We assess the current estate, define service requirements and design an implementation plan with rollback considerations. Changes are validated before handover to the people responsible for operations.',
 'Cloud services, operating systems, deployment tools and monitoring approaches are chosen around workload, data requirements, cost constraints and existing investments.',
 'A more consistent environment, clearer operating procedures and infrastructure decisions tied to workload needs. Capacity and resilience targets are agreed as part of the scope.'],
 ['digital-transformation','IT Consulting & Digital Transformation','Turn operational challenges into a practical technology roadmap, with clear priorities and considered architecture.','transformation',
 'Technology investment is difficult when priorities, processes and system ownership are unclear. We help translate operational objectives into a sequence of achievable technical decisions.',
 ['Technology strategy and technical advisory','Business process analysis and digitisation','Systems modernisation planning','Architecture and integration reviews','Implementation roadmaps and delivery priorities'],
 'We speak with stakeholders, map the current process and identify constraints. Options are evaluated against value, complexity and dependencies before recommendations become a phased roadmap.',
 'Recommendations consider existing systems, integration standards, data flows and team capabilities. Platform choices follow the problem and the operating context.',
 'A shared direction, clearer priorities and a practical basis for investment and implementation decisions. Recommendations include tradeoffs and assumptions.'],
 ['web-platforms','Web Development & Digital Platforms','Fast, accessible websites, customer portals and commerce platforms built around the people who use them.','web',
 'Outdated content structures, difficult user journeys and disconnected web tools reduce the value of a digital platform. We connect content, design and engineering around a clear visitor task.',
 ['Corporate websites and content management platforms','Customer and partner portals','Ecommerce systems and integrations','Web application design and development','Accessibility, performance and maintainability improvements'],
 'We define audiences and journeys, organise content and prototype key interactions. Development includes responsive layouts, testing, content handover and a considered launch plan.',
 'Content management systems, frontend frameworks, APIs and commerce integrations are chosen around editorial workflows, transaction requirements and long-term maintenance.',
 'Clearer user journeys, manageable content and a platform that supports the organisation’s day-to-day work. Goals and measurement approaches are defined before launch.']
];
for (const [slug,title,summary,art,challenge,capabilities,process,tech,benefits] of services) {
 pages['services/'+slug] = section(eyebrow('Our expertise')+h(title,1)+p(summary),'page-hero dark-section')+section(group(group(h('The challenges we address')+p(challenge),'service-intro')+image(art),'split-layout'))+section(h('Capabilities')+group(capabilities.map(x=>group(h(x,3),'capability')).join(''),'capability-grid'),'pale')+section(h('How we engage')+p(process)+h('Technologies & methods')+p(tech)+h('Expected business benefits')+p(benefits))+cta;
}
for (const slug of Object.keys(pages)) { if (!pages[slug].includes('<h1')) pages[slug] = pages[slug].replace('wp:heading {"level":2}', 'wp:heading {"level":1}').replace('<h2 ', '<h1 ').replace('</h2>', '</h1>'); }
for (const [slug, content] of Object.entries(pages)) { const file=slug.replaceAll('/','-'); const title = file === 'home' ? 'Enterprise homepage' : file.replaceAll('-',' '); write('patterns/'+file+'.php', `<?php\n/**\n * Title: ${title}\n * Slug: infinity-enterprise/${file}\n * Categories: infinity\n * Inserter: yes\n */\nif (!defined('ABSPATH')) { exit; }\n?>\n`+content.replaceAll('{{ASSET}}',"<?php echo esc_url(get_theme_file_uri('/assets/images')); ?>").replaceAll('{{HOME}}',"<?php echo esc_url(home_url()); ?>")); }
fs.writeFileSync(path.join(root,'infinity-content/starter-data.json'), JSON.stringify({pages,services:services.map(s=>({slug:s[0],title:s[1],excerpt:s[2]}))},null,2));
console.log('Created editable patterns for '+Object.keys(pages).length+' pages.');
