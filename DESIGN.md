# DESIGN.md — E-commerce Website

Design tokens live in `public/client/css/custom.css`. This file is the contract; edit tokens
there and update this list together.

## World
Print studio: warm paper surfaces, deep ink text, halftone dots and crop marks behind the
main product, and one red (from the Imagin Creative logo) for every action. Product photos
stay the loudest thing on the page.

## Tokens
- Surfaces: `--ecom-bg #faf8f4`, `--ecom-bg-tint #f2eee6` (alternating sections),
  `--ecom-surface #ffffff`, `--ecom-line #e3dccf`
- Ink: `--ecom-ink #1b1a17`, `--ecom-ink-soft #3a372f`, `--ecom-muted #5f584d` (≥4.5:1 on bg), placeholders `#7d7466`
- Brand: `--ecom-primary #262262` (links, badges, focus ring), `--ecom-primary-dark #1a1747`,
  `--ecom-accent #c8361f` (every main action, white text 5.2:1), `--ecom-accent-dark #a32b17`
  (hover), `--ecom-dot #e84030` (decoration only, never text)
- State: `--ecom-success #2e7d4f`, `--ecom-danger #b3372f`
- Radii: `--ecom-radius 12px`, `--ecom-radius-sm 8px`, pills `999px` for badges only
- Shadows: `--ecom-shadow-sm/md` — always with y-offset + blur, never flat halos
- Type: Inter (`--ecom-font`), body 14.5–15px, `.ecom-hero-title` clamp(34px…58px). Use px, not rem: the
  theme sets a 10px root size;
  totals and price columns use `tabular-nums`
- Buttons: one style, `.ecom-cta` (red, 8px radius, 46px high); secondary = underlined text
  link `.ecom-hero-link`; focus-visible ring `3px --ecom-primary` offset 2px on ALL links & buttons

## Motion (authored once)
- Entrance: one hero moment — `.ecom-rise` 0.6s `cubic-bezier(.22,1,.36,1)`, no chained delays;
  CTA is interactive within ~1s of paint
- Hover: card lift `translateY(-3px)`, image scale 1.03, 0.3–0.35s same ease
- Feedback: toasts slide+fade; at least one `aria-live` region per async surface
- Reduced motion: keep state change (instant swap) — never a global 0.01ms kill that
  erases feedback; disable only decorative loops

## Components
- Phone and tablet menu: `.ecom-mobile-nav`, four links always visible below 992px
- Cart: a table from 992px, cards below it
- Product card: `.product-item` surface + 1px line border, badge top-left (white on
  `--ecom-primary`), wishlist heart top-right (`.ecom-wish`, `.is-active` = accent fill),
  one action `.ecom-btn-add`; the title link covers the whole card
- Status pills `.ecom-status--*`; toasts `.ecom-toast--success|error` inside
  `#ecom-toast-container[role=status][aria-live=polite]`
- Form controls: 1.5px line border, focus ring 4px rgba(47,93,80,.14); VISIBLE labels on
  checkout; `…` in placeholders; autocomplete on every identity field

## Frame rules
- `<main id="main-content">` + skip link; exactly one `h1` per page; kickers as styled
  `<p>` not headings (no eyebrow ban workaround via h6)
- Per-page `<title>` and meta description via `@section('title'/'meta')`
- Images: real `width`/`height`, `loading="lazy" decoding="async"` below the fold,
  hero `fetchpriority="high"`
- Browser chrome themed: `::selection`, `::marker`, focus rings, scroll on modals
