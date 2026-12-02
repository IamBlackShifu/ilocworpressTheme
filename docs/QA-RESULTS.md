# QA results — 18 November 2026

## ILOC Precision 2.0 reference rebuild — 22 November 2026

- Activated `iloc-precision` with `iloc-core` in the disposable WordPress/PHP 8.4 environment and returned HTTP 200.
- Verified the new infinity SVG identity, metallic hero artwork, technical services artwork, four interactive service rows, two substantial work cards, five process stages, supplied client marks, insights and final CTA.
- Tested 320, 375, 390, 430, 768, 1024, 1280, 1440 and 1920-pixel viewports with no document overflow after the mobile-header correction.
- Automated WCAG 2.0/2.1/2.2 A/AA checks returned no violations; browser console and page-error collection returned no errors.
- Verified one homepage H1, keyboard-capable navigation, reduced-motion fallbacks, local fonts and locally served visual assets.

The delivery was installed in a disposable WordPress site and tested with WordPress 7.1.4, PHP 8.4.27, Contact Form 7 6.2.5 and Elementor Free 4.4.1. The theme declares WordPress 6.6+ and PHP 8.1+; the latest Contact Form 7 tested here independently requires PHP 8.3+.

## Passed

- All 35 PHP files pass syntax checks; both production JavaScript files pass syntax checks; `theme.json` parses successfully.
- Theme and companion plugin activate, and the optional starter installer succeeds on repeat runs without duplicating its pages.
- Starter content creates pages as drafts. Unverified product and client placeholders remain drafts. The seven client images supplied in `imagesof brands` publish with Media Library attachments and descriptive alt text.
- Homepage and all supplied internal/service pages return expected HTTP status codes and contain one H1.
- The enterprise homepage renders at the site root both before Reading settings are configured (`show_on_front=posts`) and after Home is assigned as a static front page. Insights remains the posts archive after assignment.
- Homepage refactor 1.1.0: six unified service icons render; the client carousel has accessible previous, pause/play and next controls, moves continuously, pauses on hover/focus and stops for reduced motion; empty product/project sections stay hidden; the default Hello World post is excluded; and three 16:9 editorial placeholders appear until real articles are published.
- Photography and motion 1.2.0: the optimised hero, company and three operational photographs render from local WebP assets; existing starter pages are upgraded at render time; all three photo-story cards reveal after entering the viewport; and no horizontal overflow or automated accessibility violations were found at 360, 768, 1440 or 1920 pixels.
- Refactored homepage checks pass at 360, 768, 1440 and 1920 pixels with no horizontal overflow, one H1, no browser errors and no automated axe A/AA findings.
- No horizontal overflow at 360, 390, 768, 1024, 1440 or 1920 pixels.
- Mobile navigation opens, closes with Escape and restores focus to the menu control.
- Homepage block content opens without invalid-block warnings.
- Automated axe checks found no WCAG A/AA findings on the homepage or contact page in the tested state.
- Project taxonomy filters work. Client carousel autoplays, pauses, supports manual navigation and starts paused when reduced motion is requested.
- Elementor Free renders content with the theme Full Width template and omits the theme header with Elementor Canvas.
- Contact Form 7 renders all specified fields. Its API returns field-level validation errors for missing Full Name, Business Email, Service Required and Project Description.
- Internal permission notes are absent from unauthenticated REST responses.
- The WordPress theme screenshot is 1200 × 900 pixels.

## Environment limits and production checks

The local PHP development server stalled when a browser form submission triggered a concurrent request. The equivalent Contact Form 7 endpoint was tested directly and returned the expected validation response. Successful outbound email cannot be proven without the production recipient, DNS records and authenticated mail transport.

The existing public site timed out during discovery. URL preservation, redirect mapping, production content migration, SSL/mixed-content review, target-host Lighthouse results, live email delivery, screen-reader testing and real device review remain launch-stage checks. Follow `MIGRATION.md` and `TESTING.md` on staging.
