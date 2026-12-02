# DESIGN.md

## Status
Inferred from the existing implementation (login and dashboard Blade/CSS). This document records observed direction; confirm or adjust it as the product owner.

## Product
- Name: KonsultasiSekolah
- Audience: siswa, guru, admin sekolah
- Purpose: ruang konsultasi belajar antara siswa dan guru, dengan pengajuan, pemantauan status, dan catatan guru

## Visual Direction
- Mood: calm, clear, trustworthy, school-friendly
- Personality: simple, supportive, professional
- Density: comfortable, readable, not crowded

## Dials (current inferred)
- ENERGY: 2 (Balanced)
- RHYTHM: 1 (Uniform, predictable)
- MOTION: 1 (Subtle entrance only; non-essential motion respects reduced-motion)

## Color
- Core blues: `#0e3557`, `#123f66`, `#14507f`, `#1a6399`, `#2a7cb8`
- Accent: `#ffb511` (brand mark/highlight)
- Neutrals: white, `#f5f6fa`, `#111827`, muted grays for secondary text
- Status colors: waiting amber, processing blue, done green, role badges with soft backgrounds

## Typography
- Display/headings: Manrope
- Body/UI: DM Sans
- Reason: readable sans-serif pairing with clear hierarchy for dashboard and form UI

## Layout
- Auth: split layout (brand/value panel left, form panel right), responsive stack on smaller screens
- App/dashboard: fixed sidebar + main content area, summary cards, data tables, form sections
- Components: cards, tables, badges, form fields, primary/outline buttons

## Accessibility Baseline
- Visible labels/sr-only labels where needed
- Focus indicators on form controls
- Reduced-motion support in CSS
- Contrast fixes applied to key muted/placeholder text (audit 001)

## Content Rules
- Use real data or honest placeholders
- No fabricated stats/testimonials
- Copy should be clear, specific, and natural in Bahasa Indonesia where appropriate