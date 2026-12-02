# ILOC design system

## Direction

Editorial minimalism meets advanced engineering: restrained navy surfaces, precise blue/cyan accents, generous white space, geometric linework and clear content hierarchy.

## Tokens

The implementation defines the primary tokens in `iloc-precision/assets/css/precision.css`:

- Black `#090D15`, charcoal `#111923` and navy `#142238` for dark surfaces.
- Electric blue `#1458F5`, bright blue `#2878FF` and cyan `#19C4E8` for precision accents.
- Off-white `#F7F9FC`, white and `#E4EAF1` for surfaces and separators.
- Inter for body copy and Manrope for headings and brand typography.
- A 1280px content maximum with architectural spacing and responsive grid utilities.

## Components

Shared PHP components and block patterns provide the header, footer, service cards, collection cards, client carousel, project filters, process timeline, CTA bands and Contact Form 7 styling. Components remain readable without JavaScript and expose visible focus states.

## Motion

Motion is limited to transforms and opacity. Scroll reveals use Intersection Observer, the client carousel pauses on hover/focus and has explicit controls, and `prefers-reduced-motion` disables continuous movement.

## Content rules

Use approved client marks, project narratives and product claims only. Draft content is clearly editorial and must be reviewed before publication. Keep the existing section classes when editing block content so responsive layouts remain intact.
