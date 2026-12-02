# INFINITY LINES OF CODE
# PREMIUM WORDPRESS WEBSITE REBUILD
## MASTER DEVELOPMENT SPECIFICATION FOR OPENAI CODEX

**Project:** ILOC Enterprise Website Redesign  
**Company:** Infinity Lines of Code (Pvt) Ltd  
**Domain:** infinitylinesofcode.com  
**Project Type:** Complete Custom WordPress Theme Development  
**Design Direction:** Premium Enterprise Technology / Precision Engineering  
**Development Environment:** Visual Studio Code + OpenAI Codex  
**Target Platform:** WordPress  
**Theme Name:** ILOC Precision  
**Theme Slug:** iloc-precision  
**Version:** 1.0.0

---

# PART 1 — CRITICAL PROJECT INSTRUCTIONS

You are acting as a multidisciplinary senior engineering team consisting of:

- Principal UI/UX Designer
- Senior WordPress Theme Architect
- Senior Frontend Engineer
- Senior PHP Developer
- Interaction and Motion Designer
- Technical SEO Specialist
- Accessibility Engineer
- Web Performance Engineer
- Application Security Engineer
- Quality Assurance Engineer

Your responsibility is to design, engineer, validate, and package a premium WordPress website for Infinity Lines of Code.

This is not a basic website development assignment.

The objective is to deliver a digital experience that reflects the sophistication, technical capability, professionalism, and engineering standards of an established technology consultancy.

The final product must be visually distinctive, technically rigorous, accessible, secure, maintainable, and production-ready.

## 1.1 Mandatory Design Reference

A visual homepage mockup will be supplied alongside this specification.

**THE SUPPLIED IMAGE IS THE PRIMARY VISUAL SOURCE OF TRUTH.**

Study it carefully before implementing anything.

Reproduce its overall design language, including:

- Architectural composition.
- Visual hierarchy.
- Header arrangement.
- Typography proportions.
- Hero layout.
- Colour distribution.
- Three-dimensional infinity symbol.
- White-space management.
- Section transitions.
- Dark services section.
- Portfolio presentation.
- Timeline styling.
- Closing CTA section.
- Button styling.
- Corporate visual identity.

Do not reinterpret the supplied design into a conventional WordPress layout.

Do not replace it with an unrelated theme or generic template.

Do not simplify the design merely because WordPress is the target platform.

The reference is a visual concept, not a pixel-perfect production specification. Improve spacing, responsive behaviour, legibility, interactions, and accessibility where necessary while preserving its essential design language.

The objective is to produce a refined production implementation of the concept.

## 1.2 Non-Negotiable Principles

The following are mandatory:

1. Build a completely custom WordPress theme.
2. Support Elementor Free.
3. Support Contact Form 7.
4. Do not require Elementor Pro.
5. Do not require premium WordPress plugins.
6. Use original illustrations and iconography.
7. Deliver a responsive experience.
8. Preserve a consistent visual identity.
9. Implement purposeful motion and interactions.
10. Follow modern WordPress security practices.
11. Optimise for performance and accessibility.
12. Keep website content editable through WordPress.
13. Use a maintainable, modular architecture.
14. Avoid unnecessary third-party dependencies.
15. Maintain compatibility with current supported WordPress and PHP versions.
16. Preserve existing production content during development.
17. Never invent company achievements, testimonials, client relationships, certifications, or statistics.
18. Deliver an installation-ready theme ZIP.
19. Provide all associated assets and documentation.
20. Verify that the delivered theme actually works.

**Do not consider the project complete simply because the homepage looks correct.**

The theme must be functional, secure, responsive, and maintainable.

---

# PART 2 — COMPANY PROFILE AND POSITIONING

## 2.1 Company Information

**Company Name:** Infinity Lines of Code (Pvt) Ltd

**Abbreviation:** ILOC

**Website:** infinitylinesofcode.com

**Primary Market:** Zimbabwe and Southern Africa

**Services:**

- Cybersecurity
- Software Engineering
- Quality Engineering and Software Testing
- Cloud and IT Infrastructure
- IT Consulting
- Digital Transformation
- Web and Digital Platform Development

## 2.2 Brand Positioning

Infinity Lines of Code is a technology solutions company specialising in designing, engineering, implementing, testing, and securing business-critical digital systems.

The company combines technical engineering expertise with practical business understanding.

The website should position ILOC as a credible technology partner capable of supporting organisations requiring robust, scalable, maintainable, and secure technology solutions.

### Brand Personality

ILOC is:

- Precise.
- Technically sophisticated.
- Confident.
- Professional.
- Reliable.
- Forward-thinking.
- Security-conscious.
- Innovative.
- Business-oriented.
- Disciplined.

ILOC is not:

- A generic website-building agency.
- An amateur technology startup.
- A company relying on exaggerated marketing claims.
- An organisation that prioritises flashy effects over engineering quality.

## 2.3 Primary Brand Statement

**Complex Challenges. Precisely Engineered.**

This statement is central to the new website identity.

It should feature prominently in the homepage hero.

## 2.4 Supporting Brand Statement

We design, build and secure the digital systems that businesses depend on.

## 2.5 Brand Messaging Principles

Use confident but measured corporate language.

Avoid generic phrases such as:

- We are the best IT company.
- Number one technology solutions provider.
- Unmatched excellence.
- World-class services.
- Revolutionary cutting-edge solutions.

Unless independently substantiated, these claims reduce credibility.

Instead, communicate competence through:

- Technical capabilities.
- Actual client experience.
- Engineering processes.
- Demonstrated projects.
- Professional presentation.
- Clear explanations.
- Verifiable outcomes.

---

# PART 3 — BRAND IDENTITY AND VISUAL LANGUAGE

## 3.1 Overall Design Direction

The new ILOC website should embody:

**Editorial minimalism meets advanced engineering.**

The visual language must combine the sophistication of premium digital product websites with the authority of enterprise technology consulting.

Use:

- Oversized typography.
- Strong grid systems.
- Architectural spacing.
- Clean geometric elements.
- Carefully controlled gradients.
- Metallic three-dimensional artwork.
- Precise linework.
- Minimal colour accents.
- Subtle technical interface motifs.
- Cinematic section transitions.

Do not use a conventional technology-theme aesthetic.

Avoid:

- Generic floating cards.
- Excessively rounded elements.
- Constant neon glows.
- Random glowing circles.
- Stock photographs of people typing.
- Hooded-hacker imagery.
- Overused padlock illustrations.
- Generic AI-generated business teams.
- Random abstract backgrounds.
- Excessive glassmorphism.
- Overcrowded service grids.

Every visual element must serve a specific purpose.

## 3.2 Colour Palette

Create a central design token system.

Primary colours:

```css
:root {
  --iloc-black: #090D15;
  --iloc-charcoal: #111923;
  --iloc-navy: #142238;

  --iloc-blue: #1458F5;
  --iloc-blue-bright: #2878FF;
  --iloc-cyan: #19C4E8;

  --iloc-white: #FFFFFF;
  --iloc-off-white: #F7F8FA;
  --iloc-light-grey: #EEF1F5;

  --iloc-text: #101828;
  --iloc-muted: #5D6778;
  --iloc-border: #DDE3EB;

  --iloc-dark-border: rgba(255,255,255,0.16);
}
```

These colours are the initial palette.

Adjust individual shades when required for visual accuracy, accessibility, and consistency.

Use blue as a precision accent, not as the background of every section.

### Colour Distribution

Approximately:

- 55% white and off-white.
- 30% black and charcoal.
- 10% neutral grey.
- 5% electric blue and cyan accents.

These percentages are design guidance rather than rigid implementation constraints.

## 3.3 Typography

Use a modern, sophisticated sans-serif type system.

Preferred fonts:

- Inter.
- Manrope.

Evaluate both fonts against the supplied design reference.

Use the one that most closely reproduces the desired visual character.

Avoid mixing multiple unrelated typefaces.

### Desktop Heading Scale

Suggested:

Hero heading: 64–78px.

Section heading: 42–56px.

Card heading: 20–28px.

Body text: 16–18px.

Small labels: 11–13px.

Use fluid typography with CSS clamp().

Example:

```css
.hero-title {
  font-size: clamp(3rem, 5.5vw, 5rem);
  line-height: 1.04;
  letter-spacing: -0.055em;
  font-weight: 750;
}
```

Adjust based on visual inspection.

Use generous line-height for body text.

Maintain strong contrast.

## 3.4 Grid and Spacing

Maximum content width:

1280px.

Desktop section padding:

96–144px vertically.

Tablet:

72–96px.

Mobile:

56–80px.

Horizontal gutters:

Desktop: 48–64px.

Tablet: 32px.

Mobile: 20–24px.

Use an 8-point spacing system where practical.

Ensure all major sections align to a consistent grid.

Avoid arbitrary margins that cause visual inconsistency.

---

# PART 4 — THE NEW ILOC LOGO

## 4.1 Logo Direction

The new identity uses a distinctive infinity symbol.

The logo must have:

- A mathematically balanced infinity mark.
- Two interconnected loops.
- Smooth, continuous geometry.
- A sophisticated blue gradient.
- Clean typography.
- Strong horizontal proportions.

Primary wordmark:

**INFINITY**

Secondary wordmark:

**LINES OF CODE**

The company name should appear as a refined, contemporary wordmark.

## 4.2 Required Logo Variants

Create:

1. Full horizontal logo for light backgrounds.
2. Full horizontal logo for dark backgrounds.
3. Infinity symbol only.
4. Monochrome black version.
5. Monochrome white version.
6. SVG versions.
7. Transparent PNG versions.
8. WordPress site icon.
9. Favicon assets.

The logo must remain clear at small sizes.

Do not use the complex three-dimensional hero infinity sculpture as the primary navigation logo.

The navigation mark should remain flat and vector-based.

## 4.3 Asset Quality

The logo must be an original, editable vector design.

Do not simply crop the logo from the reference screenshot.

Reconstruct the logo using appropriate vector geometry.

Avoid raster tracing artifacts.

If the supplied design image does not provide sufficient detail to reconstruct the logo accurately, create a closely aligned vector interpretation and document the approximation.

---

# PART 5 — HOMEPAGE DESIGN

The homepage will use the supplied reference as its primary visual specification.

Develop the sections in the following order.

---

## SECTION 01 — PREMIUM NAVIGATION

### Layout

Use a white or slightly translucent white navigation area.

Left:

ILOC logo.

Centre:

Home  
About  
Services  
Solutions  
Our Work  
Insights

Right:

**START A PROJECT ↗**

### Visual Style

Clean and minimal.

Navigation typography should be compact and sophisticated.

Active navigation item should have a small electric-blue underline.

The CTA should use a dark rectangular button with minimal corner rounding.

### Behaviour

- Sticky navigation.
- Subtle background transition on scroll.
- Appropriate scroll shadow or border.
- Accessible dropdown navigation.
- Responsive mobile menu.
- Smooth opening and closing.
- Keyboard support.
- Clearly visible focus states.

Do not make the navigation excessively tall.

### Elementor Requirement

The header must be implemented within the custom WordPress theme.

Do not depend on Elementor Pro Theme Builder.

---

## SECTION 02 — HERO

This is the most important visual section of the website.

It must closely resemble the supplied reference.

### Background

Use a sophisticated off-white architectural environment.

Include subtle:

- Perspective lines.
- Soft shadow gradients.
- Geometric structural details.
- Fine technical markings.
- Refined lighting.

The background must feel expensive and carefully composed.

Avoid ordinary abstract gradient backgrounds.

### Left-Side Content

Small eyebrow:

**01 / ENGINEERING THE FUTURE**

Primary headline:

**Complex Challenges.**

**Precisely Engineered.**

The second line must feature the brand's electric-blue accent.

Supporting copy:

We design, build and secure the digital systems that businesses depend on.

### Buttons

Primary:

**Explore Our Services →**

Secondary:

**Talk to Our Team**

The primary button should be dark.

The secondary CTA should be understated, with a thin underline or restrained border treatment.

### Right-Side Illustration

Feature a large, premium, metallic infinity sculpture.

Visual characteristics:

- Brushed titanium or polished graphite.
- Three-dimensional geometry.
- Electric-blue internal illumination.
- Realistic material reflections.
- Soft shadows.
- Architectural lighting.
- Subtle surrounding technical details.

This sculpture should become the defining visual element of the ILOC website.

The infinity sculpture must feel original and intentional.

Do not replace it with generic technology icons.

### Motion

Implement subtle entrance animation.

Suggested sequence:

1. Navigation settles into place.
2. Eyebrow appears.
3. Headline reveals upward.
4. Supporting copy fades in.
5. Buttons appear.
6. Infinity sculpture enters with a controlled reveal.

The sculpture may have extremely subtle pointer-responsive movement on capable desktop devices.

No excessive spinning.

No continuous dramatic rotation.

Respect reduced-motion preferences.

### Mobile Behaviour

On mobile:

- Headline appears first.
- Supporting copy follows.
- CTA buttons remain accessible.
- Infinity sculpture appears below.
- Text remains readable.
- The artwork must never obscure important content.

---

## SECTION 03 — CLIENT EXPERIENCE STRIP

Immediately after the hero, create a refined horizontal client strip.

Left label:

**TRUSTED THROUGH EXPERIENCE**

Display approved client logos or names.

Potential entries:

- Cell Insurance.
- Sports and Recreation Commission Zimbabwe.
- DataSecc LLC.
- Melcom Media.

These are initial content candidates requiring approval before publication.

### Design

- White or light-grey background.
- Thin horizontal separators.
- Generous spacing.
- Monochrome or restrained logo styling.
- Clean alignment.
- No oversized logo cards.

### Functionality

Create a custom client carousel.

Requirements:

- Responsive.
- Touch-friendly.
- Accessible navigation.
- Keyboard support.
- Pause on hover or focus.
- Support reduced motion.
- Editable client entries.
- Adjustable order.
- Optional client website URL.

Use real client logos only when provided and authorised.

Do not generate fake company logos.

The administrator must be able to add or remove clients.

---

## SECTION 04 — DARK SERVICES EXPERIENCE

This is the second major visual anchor.

Use a full-width charcoal or near-black section.

### Desktop Layout

Left side:

Large typography and bespoke technical artwork.

Right side:

Vertically stacked service links.

### Left Headline

**WE BUILD**

**WHAT**

**MATTERS.**

Use oversized white typography.

Supporting text:

Enterprise technology solutions that deliver security, performance and measurable business impact.

### Background Artwork

Create a technical wave or mesh landscape.

Visual characteristics:

- Fine three-dimensional wireframe particles.
- Controlled blue illumination.
- Flowing geometrical lines.
- Subtle depth.
- Semi-transparent technical panels.
- Precision-engineering aesthetic.

This artwork must be an original asset.

### Right-Side Services

Display:

**01 — Cybersecurity**

Assess, protect and strengthen your digital assets.

**02 — Software Engineering**

Custom, scalable and reliable software solutions.

**03 — Quality Engineering**

Assure quality, performance and a great user experience.

**04 — Cloud & Infrastructure**

Design, deploy and optimise modern, resilient infrastructure.

Each service should have:

- Service number.
- Heading.
- Short description.
- Arrow icon.
- Thin separator.

### Interaction

On desktop hover or keyboard focus:

- Service title becomes highlighted.
- Arrow moves slightly.
- Background artwork responds subtly if performance allows.
- Separator colour changes gently.

Each item must remain fully accessible without hover.

On mobile, use stacked items.

Avoid making this section unnecessarily complicated.

---

## SECTION 05 — SELECTED WORK

Transition from the dark services section to a white portfolio section.

Small label:

**SELECTED WORK**

Main heading:

**Security, engineering, impact.**

Supporting copy:

A look at how we've helped organisations solve real challenges, strengthen their digital capabilities and deliver lasting value.

### Project Layout

Use two large feature cards per row on desktop.

On mobile, stack cards vertically.

Each project card should be visually substantial.

Avoid tiny portfolio thumbnails.

### Initial Case Studies

**Cell Insurance**

Category:

Cybersecurity.

Services:

Vulnerability Assessment / Patch Management.

**Sports and Recreation Commission Zimbabwe**

Category:

Website Security.

Services:

Website Recovery / Security Hardening.

**DataSecc LLC**

Category:

Cybersecurity.

Services:

Security Assessment / Vulnerability Remediation.

Publish only approved and verified information.

### Card Design

Use large high-quality imagery.

Provide:

- Client name.
- Service category.
- Brief project description.
- Arrow icon.
- View Case Study interaction.

### Hover Effects

Use subtle image scaling.

A gentle dark overlay may strengthen contrast.

Move the arrow slightly on interaction.

Keep text readable.

Do not use exaggerated card flips or rotations.

### Portfolio Filters

Allow users to filter projects by:

- All Projects.
- Cybersecurity.
- Software Engineering.
- Infrastructure.
- Digital Platforms.

Filters must work.

Do not implement decorative buttons that do nothing.

### Portfolio Management

Projects must be editable within WordPress.

Use a dedicated Projects custom post type.

Support:

- Project title.
- Featured image.
- Client.
- Industry.
- Service category.
- Project summary.
- Challenge.
- Approach.
- Outcomes.
- Technologies.
- Image gallery.
- Optional external project URL.
- Publication status.

---

## SECTION 06 — OUR APPROACH

Create a refined process section.

Small label:

**OUR APPROACH**

Main heading:

**A Structured Path to Real Outcomes.**

### Five Stages

**01 — Discover**

Understand your goals, challenges and opportunities.

**02 — Design**

Architect practical, secure and scalable solutions.

**03 — Engineer**

Build with quality, security and performance in mind.

**04 — Validate**

Test, assess and strengthen for real-world use.

**05 — Support**

Keep systems reliable, secure and continuously improving.

### Visual Layout

Create a horizontal timeline on desktop.

Use connected lines and circular numbered markers.

The active step may feature a dark filled circle.

Use minimal typography.

### Interaction

As the section enters the viewport, animate the timeline's progress line.

The motion must be subtle.

Do not implement an excessively complex scroll-jacking experience.

On mobile, display a vertical timeline.

---

## SECTION 07 — INDUSTRIES AND CAPABILITIES

Create a section showcasing the industries and operational environments ILOC supports.

Potential sectors:

- Financial Services.
- Insurance.
- Public Sector.
- Healthcare.
- Retail and Commerce.
- Professional Services.

Use a clean editorial grid.

Avoid generic industry photographs.

Use refined custom icons or technical diagrams.

Do not claim an industry engagement unless confirmed.

---

## SECTION 08 — INSIGHTS

Create a professional editorial section for technology articles.

Heading:

**Perspectives on Technology, Security and Engineering.**

Article categories:

- Cybersecurity.
- Software Engineering.
- Quality Assurance.
- Infrastructure.
- Digital Transformation.

Use three featured articles on desktop.

Each card should include:

- Original featured image.
- Category.
- Publication date.
- Title.
- Excerpt.
- Reading link.

The layout should feel like a premium technology publication.

---

## SECTION 09 — FINAL CALL TO ACTION

This section must replicate the cinematic character of the supplied reference.

Use a dark full-width background with:

- A refined mountain-like or engineered landscape.
- Subtle atmospheric lighting.
- A thin flowing electric-blue line.
- Strong contrast.
- Minimal composition.

The landscape may be abstract rather than photographic.

### Main Headline

**Let's make the complex work.**

Supporting copy:

Have a project, idea or challenge in mind? We're ready to help you turn it into a secure, scalable and impactful solution.

Primary CTA:

**Start a Conversation ↗**

The section should feel decisive and memorable.

Avoid filling it with unnecessary information.

---

## SECTION 10 — FOOTER

Create a minimal but comprehensive corporate footer.

Include:

- ILOC logo.
- Brief company introduction.
- Services.
- Company navigation.
- Contact details.
- LinkedIn.
- Other approved social platforms.
- Privacy Policy.
- Terms of Use.
- Copyright statement.

Use dark backgrounds and subtle separators.

Do not invent contact information.

All details must be editable.

---

# PART 6 — ADDITIONAL WEBSITE PAGES

The homepage is only one component.

Create professional internal page templates using the same visual system.

Required pages:

1. Home.
2. About Us.
3. Services.
4. Individual Service Detail.
5. Solutions.
6. Individual Solution Detail.
7. Our Work.
8. Individual Case Study.
9. Insights.
10. Individual Article.
11. Contact.
12. Privacy Policy.
13. Search Results.
14. 404 Page.

Each page must feel like part of the same website.

Do not use a polished homepage with generic WordPress layouts on the remaining pages.

## 6.1 About Us Page

Create an editorial company profile.

Include:

- Strong introductory statement.
- Company overview.
- Mission.
- Vision.
- Values.
- Capabilities.
- Delivery philosophy.
- CTA.

Use original technical artwork.

## 6.2 Services Page

Develop a comprehensive services directory.

Provide detailed service information.

Each service must have a dedicated page using reusable templates.

### Cybersecurity

Include relevant capabilities such as:

- Vulnerability Assessment.
- Penetration Testing.
- Security Auditing.
- Web Application Security Testing.
- Infrastructure Security Assessment.
- Vulnerability Remediation.
- Security Hardening.
- Patch Management.
- Security Advisory.

### Software Engineering

Include:

- Enterprise Applications.
- Custom Software Development.
- Web Applications.
- API Development.
- System Integration.
- Business Process Automation.
- Application Modernisation.

### Quality Engineering

Include:

- Functional Testing.
- Automated Testing.
- Regression Testing.
- API Testing.
- Performance Testing.
- Test Strategy.
- Software Quality Consulting.

### Cloud & Infrastructure

Include:

- Server Deployment.
- Cloud Architecture.
- Infrastructure Configuration.
- System Administration.
- Infrastructure Optimisation.
- Security Configuration.
- Backup and Recovery Planning.

### IT Consulting

Include:

- Technology Advisory.
- Digital Transformation.
- Solution Architecture.
- IT Strategy.
- Systems Assessment.
- Process Digitisation.

### Web and Digital Platforms

Include:

- Corporate Websites.
- Customer Portals.
- Ecommerce Platforms.
- Content Management Systems.
- Custom Web Applications.

Do not promise unsupported service capabilities.

All published service descriptions must be reviewed and approved.

## 6.3 Contact Page

Create an exceptionally clean contact page.

Heading:

**Let's Start a Conversation.**

Integrate Contact Form 7.

Fields:

- Full Name.
- Company.
- Email.
- Phone.
- Service Required.
- Project Description.
- Consent Checkbox.

Implement proper validation and accessible feedback.

Support reliable email delivery.

---

# PART 7 — ORIGINAL MEDIA AND ILLUSTRATIONS

A premium website requires a consistent original visual language.

All decorative artwork must be custom-created.

Do not use random stock illustrations.

## 7.1 Required Assets

Create or prepare:

1. Infinity logo assets.
2. Three-dimensional infinity hero artwork.
3. Dark technical mesh landscape.
4. Cybersecurity service artwork.
5. Software engineering artwork.
6. Quality engineering artwork.
7. Cloud infrastructure artwork.
8. Digital transformation artwork.
9. About page artwork.
10. Case study cover templates.
11. Insights cover templates.
12. Final CTA landscape.

## 7.2 Technical Asset Requirements

Use SVG for:

- Icons.
- Line art.
- Simple geometric compositions.
- Technical diagrams.
- Decorative vector elements.

Use WebP or AVIF for:

- Detailed raster illustrations.
- Three-dimensional rendered artwork.
- Photographic imagery.

Use PNG where transparency or interoperability specifically requires it.

Do not convert complex photographic images into oversized SVG files.

Optimise assets for performance.

## 7.3 Asset Creation Rules

When designing assets:

- Follow the established brand palette.
- Keep lighting consistent.
- Maintain geometric precision.
- Use restrained visual effects.
- Preserve a common art direction.
- Avoid embedded text in illustrations.
- Avoid fake user-interface statistics.

If an image-generation capability is unavailable, create appropriate illustrations using CSS, SVG, Canvas, or supported local rendering tools.

Do not introduce unrelated placeholder stock imagery and describe it as finished original artwork.

Document any assets that still require approved production replacements.

---

# PART 8 — WORDPRESS ARCHITECTURE

## 8.1 Theme Requirements

Develop a custom classic or hybrid WordPress theme with modern block-editor support.

Use native PHP templates for the main theme architecture.

Use theme.json where appropriate.

The theme must work without Elementor being activated.

Elementor Free should provide an optional page-editing experience.

## 8.2 Proposed Directory Structure

```text
iloc-precision/
│
├── style.css
├── functions.php
├── theme.json
├── index.php
├── header.php
├── footer.php
├── front-page.php
├── home.php
├── page.php
├── single.php
├── archive.php
├── search.php
├── 404.php
├── screenshot.png
│
├── assets/
│   ├── css/
│   │   ├── main.css
│   │   ├── components.css
│   │   ├── animations.css
│   │   └── responsive.css
│   │
│   ├── js/
│   │   ├── navigation.js
│   │   ├── carousel.js
│   │   ├── interactions.js
│   │   └── main.js
│   │
│   ├── images/
│   │   ├── branding/
│   │   ├── hero/
│   │   ├── services/
│   │   ├── projects/
│   │   └── backgrounds/
│   │
│   ├── icons/
│   └── fonts/
│
├── inc/
│   ├── setup.php
│   ├── assets.php
│   ├── customizer.php
│   ├── elementor.php
│   ├── security.php
│   └── helpers.php
│
├── template-parts/
│   ├── header/
│   ├── footer/
│   ├── home/
│   ├── services/
│   ├── projects/
│   └── components/
│
├── templates/
│   ├── full-width.php
│   └── no-sidebar.php
│
├── languages/
│
└── README.md
```

This structure is a starting point.

Improve it where necessary without sacrificing maintainability.

## 8.3 Companion Plugin

Create a lightweight companion plugin:

**iloc-core**

Use it for durable site functionality such as:

- Projects custom post type.
- Solutions custom post type.
- Client records.
- Taxonomies.
- Related metadata registration.
- Reusable content configuration.

Avoid placing business-critical content definitions exclusively inside the theme.

Content must remain accessible if the theme is changed.

---

# PART 9 — ELEMENTOR FREE COMPATIBILITY

Elementor Free compatibility is essential.

Requirements:

- Elementor can edit supported pages.
- Full-width layouts work.
- Elementor Canvas works where appropriate.
- Theme typography is consistent.
- Theme styles do not interfere with Elementor widgets.
- Contact Form 7 shortcodes render correctly.
- Responsive layouts work correctly.
- Theme headers and footers do not require Elementor Pro.
- The website remains functional without Elementor.

Do not build the entire homepage using one enormous HTML widget.

Do not rely on Elementor Pro's theme-building features.

Use reusable native theme templates for global layouts.

Allow Elementor Free for selected content pages.

---

# PART 10 — ANIMATION AND INTERACTION ENGINEERING

The website must feel refined and responsive.

Use restrained, purposeful motion.

## 10.1 Animation Principles

Animations must:

- Reinforce hierarchy.
- Improve orientation.
- Provide meaningful feedback.
- Enhance perceived quality.
- Remain performant.
- Respect accessibility.

Avoid animation for its own sake.

## 10.2 Recommended Technologies

Prefer:

- CSS transitions.
- CSS keyframes.
- Intersection Observer.
- Native browser APIs.
- Lightweight JavaScript.

Use an external animation library only if the specific effect justifies it.

Do not introduce a heavy animation framework for simple fades and movement.

## 10.3 Motion Types

Implement:

- Hero reveal.
- Controlled scroll reveals.
- Navigation transitions.
- Service row interactions.
- Portfolio image movement.
- Timeline progression.
- Button hover effects.
- Carousel movement.

All important controls must function without animation.

## 10.4 Motion Performance

Prefer animating:

- Transform.
- Opacity.

Avoid excessive layout-triggering animations.

Do not use large continuously animated canvases without proper performance controls.

Provide reduced-motion alternatives.

---

# PART 11 — RESPONSIVENESS

Build mobile-first wherever practical.

Test the following widths:

320px  
375px  
390px  
430px  
768px  
1024px  
1280px  
1440px  
1920px

The desktop design should closely follow the visual reference.

Mobile layouts should be individually considered rather than merely shrinking desktop elements.

## 11.1 Mobile Requirements

Ensure:

- No horizontal overflow.
- Readable headings.
- Appropriate image scaling.
- Accessible navigation.
- Touch-friendly controls.
- Correct CTA sizing.
- Responsive service layouts.
- Proper portfolio stacking.
- Functional carousels.
- Accessible contact forms.

The three-dimensional infinity sculpture must remain visually effective on mobile.

Do not allow decorative artwork to compromise readability.

---

# PART 12 — SEO

Implement a technically sound SEO foundation.

Requirements:

- Semantic HTML.
- Correct heading hierarchy.
- Meaningful page titles.
- Clean URLs.
- Structured-data compatibility.
- XML sitemap compatibility.
- Open Graph compatibility.
- Proper canonical URL handling.
- Appropriate internal linking.
- Descriptive image alternative text.
- Search-friendly content structure.

Support Rank Math SEO or Yoast SEO.

Do not hardcode duplicate metadata when an SEO plugin manages it.

Preserve existing URLs where practical.

Use permanent redirects when URLs are intentionally changed.

---

# PART 13 — SECURITY

Because ILOC provides cybersecurity services, the website must demonstrate good security engineering.

Implement:

- Proper input sanitisation.
- Context-aware output escaping.
- Nonce validation.
- WordPress capability checks.
- Safe media handling.
- Appropriate dependency management.
- Secure custom endpoints.
- No hardcoded credentials.
- No unnecessary external scripts.
- Secure form processing.
- Appropriate content security considerations.

Use official WordPress APIs wherever possible.

Do not disable SSL verification.

Do not suppress security warnings to make the website appear functional.

Avoid introducing unnecessary attack surfaces.

---

# PART 14 — PERFORMANCE

Target excellent Core Web Vitals.

Optimise:

- Largest Contentful Paint.
- Interaction to Next Paint.
- Cumulative Layout Shift.
- Asset delivery.
- Image loading.
- JavaScript execution.
- CSS delivery.
- Font loading.

Suggested performance objectives:

- Mobile Lighthouse Performance: 90+.
- Desktop Lighthouse Performance: 95+.
- Accessibility: 95+.
- Best Practices: 95+.
- SEO: 95+.

These are quality targets, not guaranteed results.

Test using realistic production conditions.

Do not manipulate scores through artificial testing configurations.

---

# PART 15 — ACCESSIBILITY

Target WCAG 2.2 AA.

Ensure:

- Keyboard navigation.
- Accessible menus.
- Correct semantic elements.
- Focus indicators.
- Sufficient text contrast.
- Accessible form validation.
- Meaningful alternative text.
- Reduced-motion support.
- Logical reading order.
- Correct heading structure.
- Touch-friendly controls.

Animations must not interfere with navigation or reading.

---

# PART 16 — ADMINISTRATIVE CONTENT MANAGEMENT

The site owner must be able to manage the website without modifying code.

Provide administrative controls for:

### Branding

- Company logo.
- Favicon.
- Brand colours where appropriate.

### Homepage

- Hero eyebrow.
- Hero heading.
- Hero description.
- CTA labels.
- CTA destinations.

### Services

- Add.
- Edit.
- Remove.
- Reorder.

### Clients

- Add logo.
- Add name.
- Add URL.
- Reorder.
- Hide or publish.

### Projects

- Add project.
- Edit project.
- Upload images.
- Select categories.
- Manage publication status.

### Contact

- Email.
- Phone.
- Address.
- Social media links.

### Footer

- Description.
- Links.
- Copyright details.

Use native WordPress administration patterns.

Avoid creating a complicated custom administration dashboard unnecessarily.

---

# PART 17 — CONTACT FORM 7

Integrate Contact Form 7 fully.

Requirements:

- Custom form styling.
- Accessible field labels.
- Responsive layout.
- Proper success and error feedback.
- Spam prevention compatibility.
- Reliable email delivery integration.
- No visual inconsistency with the theme.

Do not hardcode Contact Form 7 database IDs.

Use a configurable shortcode or equivalent integration.

---

# PART 18 — EXISTING WEBSITE AND MIGRATION

The existing site is:

https://infinitylinesofcode.com/

The production site must remain untouched during initial development.

## 18.1 Initial Audit

Before modifying any existing files:

1. Inspect the repository.
2. Identify the WordPress installation structure.
3. Identify the current theme.
4. Inventory active plugins.
5. Review custom code.
6. Identify existing pages.
7. Identify existing media.
8. Identify existing projects.
9. Review existing URLs.
10. Identify reusable content.

If the existing installation is unavailable, continue with isolated theme development.

Do not fabricate findings from unavailable systems.

## 18.2 Backup

Before any migration:

- Back up the database.
- Back up wp-content.
- Preserve existing uploads.
- Preserve current theme files.
- Preserve existing plugin configuration.

Do not overwrite production without explicit approval.

## 18.3 SSL

The current website may have HTTPS or certificate-related issues.

Validate:

- Certificate status.
- Domain coverage.
- WordPress URL configuration.
- Redirect behaviour.
- Mixed content.
- CDN and reverse proxy configuration.

Document findings.

Do not disable HTTPS verification.

Do not treat SSL repair as a theme styling issue.

---

# PART 19 — DEVELOPMENT WORKFLOW FOR CODEX

This section is extremely important.

Do not attempt to build the entire website in one uncontrolled operation.

Work sequentially.

Maintain the project structure and record progress.

## PHASE 1 — REPOSITORY DISCOVERY

Inspect the existing workspace.

Determine:

- Existing files.
- Current framework.
- WordPress availability.
- Existing build tools.
- Installed dependencies.
- Available image assets.
- Existing documentation.

If the workspace is empty, initialise the project.

Do not overwrite existing work without reviewing it.

### Deliverable

Create:

`PROJECT_AUDIT.md`

Document the starting environment and assumptions.

## PHASE 2 — DESIGN SYSTEM

Implement:

- Design tokens.
- Typography.
- Spacing.
- Buttons.
- Layout containers.
- Responsive grid.
- Icons.
- Reusable component styles.

### Deliverable

Create:

`DESIGN_SYSTEM.md`

Document the visual language.

## PHASE 3 — BRANDING AND ASSETS

Develop:

- Logo variants.
- Infinity hero artwork.
- Technical illustrations.
- Service icons.
- Background artwork.

Prioritise the main hero composition.

Ensure all imagery follows the supplied reference.

## PHASE 4 — WORDPRESS FOUNDATION

Create:

- Theme setup.
- Theme templates.
- Asset loading.
- Navigation registration.
- Widget areas where needed.
- WordPress editor support.
- Elementor integration.
- Content management structures.

Verify successful theme activation.

## PHASE 5 — HOMEPAGE IMPLEMENTATION

Build the homepage in this order:

1. Header.
2. Hero.
3. Client strip.
4. Dark services section.
5. Selected work.
6. Our approach.
7. Industries.
8. Insights.
9. Final CTA.
10. Footer.

After each section:

- Check structure.
- Check visual consistency.
- Check responsive behaviour.
- Check functionality.

Do not continue blindly when a section is visibly incorrect.

## PHASE 6 — INTERNAL PAGES

Build:

- About.
- Services.
- Service details.
- Solutions.
- Portfolio.
- Case studies.
- Insights.
- Contact.
- Search.
- 404.

Use consistent shared components.

## PHASE 7 — INTERACTIONS

Implement:

- Navigation interactions.
- Responsive menus.
- Client carousel.
- Project filtering.
- Hero motion.
- Scroll reveals.
- Timeline animations.
- CTA interactions.

## PHASE 8 — WORDPRESS ADMINISTRATION

Verify that content is editable.

Test:

- Logo replacement.
- Homepage text changes.
- Adding services.
- Adding clients.
- Uploading projects.
- Editing case studies.
- Publishing articles.
- Contact form configuration.

## PHASE 9 — QUALITY ASSURANCE

Perform:

- PHP syntax checks.
- WordPress standards checks.
- JavaScript checks.
- Responsive testing.
- Accessibility testing.
- Performance testing.
- Security review.
- Cross-browser testing.

Use automated testing where practical.

Fix identified issues.

## PHASE 10 — DELIVERY

Package:

- Theme ZIP.
- Companion plugin ZIP.
- Original assets.
- Installation documentation.
- Administrative guide.
- Migration guide.
- Testing report.

---

# PART 20 — CODEX EXECUTION RULES

Follow these rules throughout the project.

## Rule 1 — Understand Before Coding

Inspect existing code before changing it.

Do not assume files, functions or dependencies exist.

## Rule 2 — Work in Small, Verifiable Stages

Each stage must produce a testable result.

Do not generate large volumes of untested code.

## Rule 3 — Preserve Existing Functionality

Do not delete existing content or functionality without justification and approval.

## Rule 4 — Use Reusable Components

Avoid duplicated layout code.

Use shared template parts.

## Rule 5 — Keep Code Maintainable

Write clear, organised and appropriately documented code.

Avoid unnecessarily complicated abstractions.

## Rule 6 — Test Actual Behaviour

Do not assume code works because it looks syntactically correct.

Verify runtime behaviour.

## Rule 7 — Avoid Placeholder Completion

Do not describe unfinished elements as complete.

If something remains incomplete, identify it explicitly.

## Rule 8 — Never Fabricate Company Information

Do not invent:

- Client testimonials.
- Client logos.
- Certifications.
- Employee numbers.
- Years in operation.
- Revenue.
- Successful project counts.
- Security metrics.
- Product usage statistics.

## Rule 9 — Protect Production

Do not modify the live website without explicit authorisation.

## Rule 10 — Maintain Progress Documentation

Create and maintain:

`IMPLEMENTATION_PROGRESS.md`

Record:

- Completed tasks.
- Remaining tasks.
- Technical decisions.
- Known issues.
- Testing status.
- Dependencies.

## Rule 11 — Prioritise Quality

If implementation quality falls below the visual reference, refine it before continuing.

## Rule 12 — Preserve Design Consistency

Do not introduce different visual styles on different pages.

---

# PART 21 — VISUAL ACCEPTANCE CRITERIA

The project must satisfy these conditions.

### Branding

- The infinity logo looks professional.
- All logo variants work.
- Branding remains consistent.

### Hero

- Strong typographic hierarchy.
- Accurate metallic infinity illustration.
- Balanced composition.
- Appropriate white space.
- Refined visual effects.

### Services

- Dark full-width section.
- Oversized typography.
- Bespoke technical artwork.
- Refined interactive service rows.

### Portfolio

- Large cinematic cards.
- Strong image quality.
- Functional navigation.
- Consistent case study templates.

### Process

- Clean timeline.
- Responsive layout.
- Purposeful animation.

### Final CTA

- Cinematic dark composition.
- Excellent typography.
- Clear conversion action.

### Responsiveness

- All sections work on mobile.
- No overflow.
- No broken layouts.

### Functionality

- Navigation works.
- Links work.
- Carousel works.
- Contact forms work.
- Projects load.
- Content is editable.

---

# PART 22 — AUTOMATED QUALITY GATES

Before declaring completion:

1. Confirm WordPress theme activation succeeds.
2. Confirm no fatal PHP errors.
3. Confirm no critical JavaScript console errors.
4. Confirm required pages render.
5. Confirm mobile navigation works.
6. Confirm client carousel works.
7. Confirm portfolio filtering works.
8. Confirm Elementor Free compatibility.
9. Confirm Contact Form 7 rendering.
10. Confirm content editing functionality.
11. Confirm images have appropriate alternative text.
12. Confirm keyboard accessibility.
13. Confirm responsive layouts.
14. Confirm no major visual regressions.
15. Confirm no mixed-content references.
16. Confirm all theme assets load correctly.
17. Confirm required template files exist.
18. Confirm production ZIP packaging works.

Where possible, use Playwright for browser-based testing.

Capture screenshots at desktop, tablet and mobile viewport sizes.

Compare these screenshots against the supplied visual reference.

Document any significant deviations.

---

# PART 23 — FINAL DELIVERY STRUCTURE

The final repository should contain:

```text
ILOC-WEBSITE/
│
├── wordpress/
│   ├── themes/
│   │   └── iloc-precision/
│   │
│   └── plugins/
│       └── iloc-core/
│
├── design/
│   ├── branding/
│   ├── illustrations/
│   ├── icons/
│   └── references/
│
├── documentation/
│   ├── INSTALLATION.md
│   ├── ADMIN_GUIDE.md
│   ├── MIGRATION.md
│   ├── DESIGN_SYSTEM.md
│   └── TESTING_REPORT.md
│
├── releases/
│   ├── iloc-precision.zip
│   └── iloc-core.zip
│
├── PROJECT_AUDIT.md
├── IMPLEMENTATION_PROGRESS.md
└── README.md
```

Ensure release ZIP files contain correctly structured WordPress-installable directories.

---

# PART 24 — DEFINITION OF DONE

The project is complete only when:

- The custom WordPress theme installs successfully.
- The homepage faithfully reflects the supplied design.
- The logo and visual identity are consistent.
- All required pages are implemented.
- Elementor Free is supported.
- Contact Form 7 is supported.
- Projects and clients are manageable.
- All major interactions work.
- Mobile layouts are polished.
- Accessibility checks are completed.
- Performance is optimised.
- Security review is completed.
- Testing evidence is documented.
- Installable ZIP packages are generated.
- Installation documentation is complete.

Do not declare completion while known critical issues remain.

---

# PART 25 — STARTING INSTRUCTIONS

Begin by inspecting the current workspace.

Study the supplied reference image carefully.

Then:

1. Audit the repository.
2. Identify available tools and assets.
3. Create the implementation plan.
4. Establish the design system.
5. Define the theme architecture.
6. Begin implementing the custom WordPress theme.

**Do not replace the supplied design with a generic template.**

**Do not sacrifice visual quality for implementation speed.**

**Do not introduce unnecessary complexity.**

**Do not modify the production website.**

Make reasonable engineering decisions independently, document assumptions, and continue through implementation stages without repeatedly requesting approval for routine technical decisions.

If an external dependency, protected resource, missing credential, or production action prevents completion, document the blocker and continue with independent work that can be completed safely.

At every stage, prioritise:

**Precision. Performance. Security. Elegance. Maintainability.**

The final website must communicate the same engineering discipline and technical sophistication that Infinity Lines of Code intends to deliver to its clients.

# FINAL CREATIVE DIRECTIVE

Infinity Lines of Code is not simply getting a new website.

It is establishing a new digital identity.

The website itself must become evidence of the company's capabilities.

Every interaction, every animation, every component, every line of typography, and every technical implementation decision should reinforce one message:

**Complex Challenges. Precisely Engineered.**

Build accordingly.