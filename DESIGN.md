---
name: "SPK TOPSIS · Kanvas Klinis Hangat"
description: "Warm cream and deep clinical teal decision-support workspace for dynamic TOPSIS multi-criteria evaluation, 1-5 scoring rubrics, and 7-step mathematical transparency."
colors:
  clinical-teal: "#0F5C5E"
  clinical-teal-hover: "#0B4749"
  clinical-teal-tint: "#EAF4F3"
  clinical-teal-border: "#B7D8D5"
  teal-focus-halo: "rgba(15, 92, 94, 0.14)"
  warm-copper: "#B85D19"
  copper-ink: "#8E410B"
  copper-tint: "#FDF3E7"
  copper-border: "#EEC9A4"
  calibration-emerald: "#157347"
  emerald-ink: "#0F5735"
  emerald-tint: "#EAF6EF"
  emerald-border: "#B2DEC6"
  winner-row-tint: "#F4FBF6"
  winner-row-hover: "#EBF7EF"
  crimson-danger: "#B91C1C"
  danger-tint: "#FEF2F2"
  danger-border: "#FECACA"
  warm-cream-canvas: "#FAF8F3"
  plate-white: "#FFFFFF"
  warm-cream-subtle: "#F5F2EA"
  table-row-hover: "#FCFBF8"
  gauge-track-neutral: "#E5E0D4"
  hairline-border: "#E4E0D5"
  strong-border: "#CEC7B8"
  input-border-hover: "#9D9586"
  scrollbar-thumb: "#C9C3B4"
  scrollbar-thumb-hover: "#9E9685"
  step-arrow-muted: "#9CA3AF"
  print-hairline: "#CBD5E1"
  primary-ink: "#1A2228"
  body-ink: "#3E4C50"
  muted-ink: "#5C6B70"
  rail-clinical-teal: "#0F3D3E"
  rail-deep-teal: "#0A2D2E"
  rail-active-teal: "#16595A"
  rail-hover-teal: "#144B4C"
  rail-edge-border: "#0B2C2D"
  rail-divider-line: "#1A5152"
  rail-active-border: "#2B7678"
  brand-mark-border: "#286B6D"
  rail-control-border: "#246567"
  rail-ice-ink: "#D4E6E4"
  rail-group-ink: "#90B7B4"
  rail-sub-ink: "#9CC1BE"
  rail-badge-ink: "#A8D5D2"
  rail-count-active-bg: "rgba(10, 45, 46, 0.72)"
  rail-scrim: "rgba(15, 61, 62, 0.45)"
  dialog-shadow-tint: "rgba(15, 61, 62, 0.16)"
  mobile-rail-shadow: "rgba(0, 0, 0, 0.25)"
typography:
  root:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.5
  headline:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.025em"
  display-metric:
    fontFamily: "\"JetBrains Mono\", ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.2
    fontFeature: "\"tnum\" 1"
  title:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "1.0625rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.02em"
  subhead:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 700
    lineHeight: 1.3
  body:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
  body-compact:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "0.84375rem"
    fontWeight: 400
    lineHeight: 1.5
  control-sm:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 600
    lineHeight: 1.3
  code-inline:
    fontFamily: "\"JetBrains Mono\", ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "0.8125em"
    fontWeight: 400
    lineHeight: 1.4
  table-mobile:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "0.78125rem"
    fontWeight: 400
    lineHeight: 1.4
  label:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.25
    letterSpacing: "0.04em"
  micro:
    fontFamily: "\"Public Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif"
    fontSize: "0.6875rem"
    fontWeight: 600
    lineHeight: 1.2
    letterSpacing: "0.06em"
rounded:
  xs: "4px"
  micro: "5px"
  sm: "6px"
  md: "8px"
  circle: "50%"
  pill: "99px"
spacing:
  2xs: "4px"
  xs: "6px"
  sm: "8px"
  10: "10px"
  md: "12px"
  gutter: "14px"
  base: "16px"
  18: "18px"
  lg: "20px"
  xl: "24px"
  2xl: "36px"
components:
  button-primary:
    backgroundColor: "{colors.clinical-teal}"
    textColor: "{colors.plate-white}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "0.55rem 1rem"
  button-primary-hover:
    backgroundColor: "{colors.clinical-teal-hover}"
  button-secondary:
    backgroundColor: "{colors.plate-white}"
    textColor: "{colors.primary-ink}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "0.55rem 1rem"
  button-secondary-hover:
    backgroundColor: "{colors.warm-cream-subtle}"
  button-emerald:
    backgroundColor: "{colors.calibration-emerald}"
    textColor: "{colors.plate-white}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "0.55rem 1rem"
  button-emerald-hover:
    backgroundColor: "{colors.emerald-ink}"
  button-danger-outline:
    backgroundColor: "{colors.plate-white}"
    textColor: "{colors.crimson-danger}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "0.55rem 1rem"
  button-danger-outline-hover:
    backgroundColor: "{colors.danger-tint}"
  nav-rail:
    backgroundColor: "{colors.rail-clinical-teal}"
    textColor: "{colors.rail-ice-ink}"
    width: "268px"
    padding: "1.5rem 1rem"
  nav-rail-link-active:
    backgroundColor: "{colors.rail-active-teal}"
    textColor: "{colors.plate-white}"
    rounded: "{rounded.sm}"
    padding: "0.5rem 0.625rem"
  stepper-bar:
    backgroundColor: "{colors.plate-white}"
    textColor: "{colors.primary-ink}"
    rounded: "{rounded.md}"
    padding: "0.75rem 1.125rem"
  panel:
    backgroundColor: "{colors.plate-white}"
    textColor: "{colors.primary-ink}"
    rounded: "{rounded.md}"
    padding: "1.25rem 1.375rem"
  drawer-panel:
    backgroundColor: "{colors.warm-cream-subtle}"
    textColor: "{colors.primary-ink}"
    rounded: "{rounded.md}"
    padding: "1.125rem 1.25rem"
  gauge-card:
    backgroundColor: "{colors.warm-cream-subtle}"
    textColor: "{colors.primary-ink}"
    rounded: "{rounded.sm}"
    padding: "0.9375rem 1rem"
  gauge-card-winner:
    backgroundColor: "{colors.emerald-tint}"
    textColor: "{colors.emerald-ink}"
    rounded: "{rounded.sm}"
    padding: "0.9375rem 1rem"
  gauge-track:
    backgroundColor: "{colors.gauge-track-neutral}"
    rounded: "{rounded.pill}"
    height: "9px"
  criterion-tile-benefit:
    backgroundColor: "{colors.clinical-teal-tint}"
    textColor: "{colors.primary-ink}"
    rounded: "{rounded.sm}"
    padding: "0.75rem 0.875rem"
  criterion-tile-cost:
    backgroundColor: "{colors.copper-tint}"
    textColor: "{colors.primary-ink}"
    rounded: "{rounded.sm}"
    padding: "0.75rem 0.875rem"
  input-field:
    backgroundColor: "{colors.plate-white}"
    textColor: "{colors.primary-ink}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "0.55rem 0.75rem"
  badge-valid:
    backgroundColor: "{colors.emerald-tint}"
    textColor: "{colors.emerald-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.micro}"
    padding: "0.1875rem 0.5rem"
  badge-cost:
    backgroundColor: "{colors.copper-tint}"
    textColor: "{colors.copper-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.micro}"
    padding: "0.1875rem 0.5rem"
  badge-benefit:
    backgroundColor: "{colors.clinical-teal-tint}"
    textColor: "{colors.clinical-teal}"
    typography: "{typography.label}"
    rounded: "{rounded.micro}"
    padding: "0.1875rem 0.5rem"
  inline-code:
    backgroundColor: "{colors.warm-cream-subtle}"
    textColor: "{colors.primary-ink}"
    typography: "{typography.code-inline}"
    rounded: "{rounded.xs}"
    padding: "0.125rem 0.375rem"
---

# Design System: SPK TOPSIS · Kanvas Klinis Hangat

## Overview

**Creative North Star: "The Warm Clinical Ledger"**

This workspace frames multi-criteria TOPSIS decision support as an unhurried, clinical-grade analytical ledger anchored on a warm cream paper canvas (`#FAF8F3`) and a deep clinical teal sidebar (`#0F3D3E`). Rather than scattering controls behind a generic SaaS topbar or four-card KPI row, a sticky `268px` grouped rail organizes every route into three intuitive sections—*Analisis & Simulasi*, *Kelola Data Master*, and *Referensi & Cadangan*—opening directly onto a hairline-ruled page header, a three-stage workflow stepper, and Top-3 calibration gauge cards.

Flat pure-white panels (`#FFFFFF`) bounded by crisp `1px` warm borders (`#E4E0D5`) rely on tonal contrast and zero resting drop shadows while pairing `Public Sans` prose with tabular `JetBrains Mono` precision. Semantic color carries strict analytical meaning: Clinical Teal (`#0F5C5E`) drives primary actions and `Benefit` criteria, Warm Copper (`#B85D19` / `#8E410B`) marks `Cost` criteria and weight alerts, Calibration Emerald (`#157347` / `#0F5735`) confirms `ΣWj = 100%` validity and Rank #1 optimality, and Crimson Danger (`#B91C1C`) stays reserved for destructive deletion actions.

**Key Characteristics:**
- Grouped deep clinical teal left rail (`268px`, `#0F3D3E`) paired with a warm cream analytical canvas (`#FAF8F3`) and no separate desktop topbar.
- Flat, shadowless pure-white panels (`#FFFFFF`) separated strictly by `1px` warm hairline borders (`#E4E0D5`) and `#F5F2EA` subtle layers.
- Strict semantic axis: Clinical Teal (`Benefit` / primary CTA), Warm Copper (`Cost` / warning), Calibration Emerald (valid / Rank #1), and Crimson Danger (destructive).
- Self-hosted `Public Sans` interface copy paired with tabular `JetBrains Mono` alignment across catalog codes (`C1..Cn`, `A1..An`), calibration gauges, and 7-step matrices.
- Guided three-step workflow stepper bar, Top-3 calibration gauge cards (`0.00 – 1.00`), and progressive inline disclosure via `.drawer-panel` and `.detail-row`.

## Colors

A warm archival-paper and clinical-teal palette anchored by charcoal-mineral inks and four disciplined semantic roles.

### Primary
- **Clinical Teal** (`#0F5C5E`): Primary CTAs, `Benefit` badge/legend ink, active focus outlines, checkbox/radio `accent-color`, input `caret-color`, text selection, inline `.formula-box` text, `.step-num` circles, and default `.gauge-fill` / `.mini-fill` bars.
- **Clinical Teal Hover** (`#0B4749`): Darkened hover fill on primary `.btn-primary` actions.
- **Clinical Teal Tint** (`#EAF4F3`): Soft background wash for `Benefit` `.crit-tile` cards, `.badge-benefit` tags, and `.step-jump:hover` pills.
- **Clinical Teal Border** (`#B7D8D5`): Complete `1px` perimeter around `Benefit` `.crit-tile` cards and `.badge-benefit` tags.
- **Teal Focus Halo** (`rgba(15, 92, 94, 0.14)`): `3px` outer focus halo around `.input`, `.select`, and `.textarea` controls.

### Secondary
- **Warm Copper** (`#B85D19`): Hover border accent on `Cost` `.crit-tile` cards and progress bar fill when total weights deviate from `ΣWj = 1.00`.
- **Copper Ink** (`#8E410B`): High-contrast text ink inside `.badge-cost`, `.badge-warn`, `.alert-warn`, dashboard `Cost` legend text, and Step 5 `A-` ideal-negative labels.
- **Copper Tint** (`#FDF3E7`): Warm background wash for `Cost` `.crit-tile` cards, `.badge-cost`, `.badge-warn`, `.alert-warn`, and Step 5 `A-` rows.
- **Copper Border** (`#EEC9A4`): Complete `1px` perimeter around `Cost` `.crit-tile` cards, `.badge-cost`, `.badge-warn`, and `.alert-warn` banners.

### Tertiary
- **Calibration Emerald** (`#157347`): Rank #1 `.gauge-fill` and `.mini-fill` progress fills, `.btn-emerald` weight normalization and JSON import triggers, and valid weight progress bars.
- **Emerald Ink** (`#0F5735`): Deep ink for the winner `.gauge-score`, `.badge-valid`, `.alert-success`, `.btn-emerald:hover`, and Step 5 `A+` ideal-positive labels.
- **Emerald Tint** (`#EAF6EF`): Soft mint wash for `.gauge-card.is-winner`, `.badge-valid`, `.alert-success`, and Step 5 `A+` ideal-positive rows.
- **Emerald Border** (`#B2DEC6`): Complete `1px` perimeter around `.gauge-card.is-winner`, `.badge-valid`, and `.alert-success`.
- **Winner Row Tint** (`#F4FBF6`): Quiet resting background highlight for Rank #1 and active-study `.is-winner-row` table rows.
- **Winner Row Hover** (`#EBF7EF`): Hover state background on `.is-winner-row` table rows.
- **Crimson Danger** (`#B91C1C`): Text on `.btn-danger-outline`, solid fill on `.btn-danger-solid`, and alert text in `.alert-danger`.
- **Danger Tint** (`#FEF2F2`): Soft crimson hover wash on `.btn-danger-outline` and background on `.alert-danger`.
- **Danger Border** (`#FECACA`): `1px` border on `.btn-danger-outline` and `.alert-danger`.

### Neutral
- **Warm Cream Canvas** (`#FAF8F3`): Outer `body` workspace background and custom scrollbar track.
- **Plate White** (`#FFFFFF`): Flat `.panel` containers, `.stepper-bar`, `.detail-panel` interiors, secondary buttons, `.step-jump` pills, form inputs, and `@media print` canvas.
- **Warm Cream Subtle** (`#F5F2EA`): Non-winner `.gauge-card` backgrounds, `.drawer-panel`, `.detail-row` and `.detail-item` interiors, `.empty-state`, `.data-table th` bands, `.badge-neutral`, `.formula-box`, `.inline-code`, and Step 2 sum-of-squares rows.
- **Table Row Hover** (`#FCFBF8`): Gentle warm hover wash on standard `.data-table tbody tr:hover` rows.
- **Gauge Track Neutral** (`#E5E0D4`): Unfilled track background on `.gauge-track` and `.mini-track`.
- **Hairline Border** (`#E4E0D5`): Default `1px` perimeter across `.panel`, `.stepper-bar`, `.gauge-card`, `.detail-panel`, `.detail-item`, `.drawer-panel`, `.data-table td`, `.page-header`, and horizontal `<hr>` dividers.
- **Strong Border** (`#CEC7B8`): `1px` border on `.btn-secondary`, `.input`/`.select`/`.textarea` fields, `.data-table th` bottom borders, and dashed `.empty-state` outlines.
- **Input Border Hover** (`#9D9586`): Darkened border color on hovered `.input`, `.select`, and `.textarea` fields.
- **Scrollbar Thumb** (`#C9C3B4`): Custom `8px` scrollbar thumb fill (`#9E9685` on hover).
- **Step Arrow Muted** (`#9CA3AF`): Directional `→` separator ink inside `.stepper-bar`.
- **Print Hairline** (`#CBD5E1`): Print stylesheet `.panel` border color under `@media print`.
- **Primary Ink** (`#1A2228`): Headings (`.page-title`, `.panel-title`), `.gauge-score`, `.crit-name`, input text, and primary table values.
- **Body Ink** (`#3E4C50`): Page subtitles, neutral badges, `.step-jump` text, dialog body copy, and prose lists.
- **Muted Ink** (`#5C6B70`): Panel descriptions, table headers, field hints, placeholders, gauge scales, and secondary cell metadata.
- **Rail Clinical Teal** (`#0F3D3E`): Sticky `.rail` background, `.mobile-bar`, and `.study-select` fill.
- **Rail Deep Teal** (`#0A2D2E`): Recessed `.study-switcher` container and rest `.rail-count` pill fill.
- **Rail Active Teal** (`#16595A`): Active `.rail-link.is-active`, `.brand-mark`, and `.mobile-menu-btn` background.
- **Rail Hover Teal** (`#144B4C`): Hover fill on `.rail-link` items.
- **Rail Structural Borders** (`#0B2C2D` edge, `#1A5152` divider, `#2B7678` active border, `#286B6D` brand mark border, `#246567` select/menu border): Crisp `1px` framing inside the dark teal sidebar.
- **Rail Text Spectrum** (`#D4E6E4` link ink, `#90B7B4` group titles, `#9CC1BE` brand sub & footer meta, `#A8D5D2` count badges, `rgba(10, 45, 46, 0.72)` active count pill): High-contrast legible hierarchy inside `#0F3D3E`.
- **Overlay & Shadow Tints** (`rgba(15, 61, 62, 0.45)` rail/dialog scrim, `rgba(15, 61, 62, 0.16)` confirm dialog shadow, `rgba(0, 0, 0, 0.25)` mobile off-canvas rail shadow): Strictly reserved for modal overlays and mobile drawer depth.

### Named Rules
**The Benefit-vs-Cost Axis Rule.** Clinical Teal exclusively signals Benefit criteria (higher is better) and primary workspace actions, while Warm Copper exclusively signals Cost criteria (lower is better), ideal-negative vectors (A-), and weight-balance warnings—never swap or blend the two hues on criteria.

**The Calibration Signal Rule.** Calibration Emerald is reserved exclusively for confirmed mathematical validity (ΣWj = 100%), Rank #1 optimal gauge cards and table rows, positive ideal vectors (A+), and weight-normalization or JSON-import confirmation actions.

**The Tinted Ink Pairing Rule.** Text inside tinted status badges, alerts, and criterion tiles always pairs with the darkened ink of that exact hue (#0F5C5E on #EAF4F3, #8E410B on #FDF3E7, #0F5735 on #EAF6EF, #B91C1C on #FEF2F2)—never neutral gray.

## Typography

**Display Font:** Public Sans (`-apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif`)
**Body Font:** Public Sans (`-apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif`)
**Label/Mono Font:** JetBrains Mono (`ui-monospace, SFMono-Regular, Menlo, monospace`, self-hosted WOFF2 with `font-variant-numeric: tabular-nums`)

**Character:** `Public Sans` delivers crisp, unhurried Indonesian CRUD labels and editorial clarity on warm cream surfaces, while `JetBrains Mono` enforces strict vertical column alignment across 4-8 decimal TOPSIS matrices, weights, and `C1..Cn` / `A1..An` catalog codes.

### Hierarchy
- **Root Base** (`400`, `16px` on `html`, `1.5` line-height): Document root `rem` anchor (`1rem = 16px`).
- **Headline** (`700`, `1.5rem` / 24px, `1.2` line-height, `-0.025em` tracking): Direct `.page-title` `<h1>` in `.page-header`.
- **Display Metric** (`700`, `1.25rem` / 20px, `1.2` line-height, `JetBrains Mono`, `tabular-nums`): Calibration `.gauge-score` percentages and summary counts in `migration.blade.php`.
- **Title** (`700`, `1.0625rem` / 17px, `1.2` line-height, `-0.02em` to `-0.015em` tracking): `.panel-title`, `.brand-title`, `.empty-state h3`, and confirmation dialog titles.
- **Subhead** (`700`, `0.9375rem` / 15px, `1.3` line-height): Contender names inside `.gauge-card`, criterion card headers in `alternative-form.blade.php`, and sub-section titles in `migration.blade.php`.
- **Body** (`400-600`, `0.875rem` / 14px, `1.5` line-height): `.page-subtitle` (`68ch` max), `.rail-link`, `.btn`, `.data-table`, `.input`/`.select`/`.textarea`, `.alert`, `.empty-state p` (`54ch` max), and `.step-arrow`.
- **Body Compact** (`400-600`, `0.84375rem` / 13.5px, `1.5` line-height): `.panel-desc` (`72ch` max; unconstrained inside `.panel-head`), `.stepper-item`, `.crit-name`, and guide prose cards.
- **Control Small** (`400-700`, `0.8125rem` / 13px, `1.3` line-height): `.study-select`, `.mobile-menu-btn`, `.crit-weight` (mono), `.btn-sm`, `.field label`, `.input-sm`, `.step-jump`, `.formula-box` (mono), and inline evaluation details.
- **Inline Code** (`400`, `0.8125em`, `1.4` line-height, `JetBrains Mono`): `.inline-code` chips in rubrics, guide prose, and backup notes.
- **Mobile Table** (`400`, `0.78125rem` / 12.5px, `1.4` line-height): Responsive `.data-table th, td` cells below `960px`.
- **Label** (`600-700`, `0.75rem` / 12px, `1.25` line-height, `0.04em` tracking on table headers): Uppercase `.data-table th`, `.badge`, `.brand-sub`, `.rail-count`, `.rail-footer-meta`, `.step-num`, `.field-hint`, and secondary cell metadata.
- **Micro** (`600`, `0.6875rem` / 11px, `1.2` line-height, `0.06em` uppercase tracking): `.rail-group-title`, `.study-switcher label`, and `.gauge-scale` (`0.00` / `Vi` / `1.00` in mono).

### Named Rules
**The Tabular Precision Rule.** Every numerical cell in 7-step TOPSIS matrices, weight inputs, catalog codes (C1..Cn, A1..An), gauge percentages, and preference scores uses JetBrains Mono with font-variant-numeric: tabular-nums so decimal points align down every column.

**The Measure & Heading Rule.** Narrative prose caps at 68ch in page subtitles, 72ch in standalone panel descriptions, and 54ch in empty states, and headings always lead directly without kickers or eyebrow labels above them.

## Layout

A two-column `.app-shell` flexbox shell pairs a sticky `268px` left `.rail` (`100vh`) with a fluid `.main-area` (`flex: 1; min-width: 0`) that omits any separate desktop topbar. Instead, `.content-wrap` (`max-width: 1380px`, `1.5rem 2.25rem 2.5rem` / `24px 36px 40px` padding, `1.25rem` / `20px` vertical gap) opens directly with a hairline-bottom `.page-header` carrying `h1.page-title`, `p.page-subtitle`, the live `ΣWj` calibration pill, and primary `.page-actions` CTAs.

- **Grids:** `.three-col` (`repeat(3, minmax(0, 1fr))`, `0.875rem` / `14px` gap) for Top-3 calibration gauge cards; `.two-col` (`repeat(2, minmax(0, 1fr))`, `1.125rem` / `18px` gap) for guide and backup/restore columns; `.criteria-grid` (`repeat(3, minmax(0, 1fr))`, `0.75rem` / `12px` gap); `.form-grid` (`repeat(2, minmax(0, 1fr))`, `1rem` / `16px` gap, `.is-full` full span); `.detail-grid` (`repeat(auto-fit, minmax(175px, 1fr))`, `0.75rem` / `12px` gap).
- **Breakpoints:** At `<= 1120px`, `.three-col`, `.two-col`, and `.criteria-grid` step down to `repeat(2, minmax(0, 1fr))`. At `<= 960px`, `.app-shell` switches to column layout, `.mobile-bar` (`display: flex`) replaces the sticky rail at the top, `.rail` slides off-canvas (`translateX(-100%)` with `200ms ease` over a `rgba(15, 61, 62, 0.45)` scrim), `.content-wrap` tightens to `1rem 0.875rem 2rem` (`1rem` gap), `.stepper-bar` stacks vertically (hiding `.step-arrow`), `.panel` padding narrows to `1rem 0.875rem`, `.three-col`/`.two-col`/`.criteria-grid`/`.form-grid` stack to `1fr`, `.hide-mobile` hides (`.show-mobile-only` reveals), and `.data-table` cells tighten to `0.5rem 0.3125rem` at `0.78125rem` (`12.5px`) with `.btn-sm` at `0.3125rem 0.5rem` (`0.75rem` font).
- **Print (`@media print`):** Hides `.rail`, `.mobile-bar`, `.page-actions`, and `.no-print`; forces white `#FFFFFF` background, switches `.panel` borders to `#CBD5E1`, and sets `break-inside: avoid` on panels.

### Named Rules
**The Progressive Disclosure Rule.** Secondary CRUD drawers (new study or criterion creation) and per-alternative mathematical breakdowns (X, R, Y, Di+, Di-) expand inline via .drawer-panel and .detail-row toggles rather than stacking modal dialogs.

## Elevation & Depth

This system uses a **flat hairline panel architecture with zero resting shadows**. Primary `.panel` containers, `.stepper-bar`, `.gauge-card`, `.crit-tile`, and `.drawer-panel` sit completely flat at rest, establishing hierarchy purely through crisp `1px` warm borders (`#E4E0D5` / `#CEC7B8`) and calm tonal contrast across the `#0F3D3E` rail, `#FAF8F3` canvas, `#FFFFFF` panels, and `#F5F2EA` subtle layers.

### Shadow Vocabulary
- **Input Focus Halo** (`box-shadow: 0 0 0 3px rgba(15, 92, 94, 0.14)`): Clinical Teal outer glow paired with a `#0F5C5E` border shift on focused `.input`, `.select`, and `.textarea` fields.
- **Confirmation Dialog Overlay** (`box-shadow: 0 12px 32px rgba(15, 61, 62, 0.16)`): Floating elevation strictly for native `dialog.confirm-dialog` over a `rgba(15, 61, 62, 0.45)` backdrop.
- **Mobile Off-Canvas Rail** (`box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25)`): Slide-out drawer elevation below `960px` over a `rgba(15, 61, 62, 0.45)` scrim.

### Named Rules
**The Flat Hairline Panel Rule.** Analytical panels, stepper bars, gauge cards, and criterion tiles remain completely flat with zero box-shadow at rest; hierarchy comes strictly from 1px warm borders (#E4E0D5) and surface contrast, reserving shadows solely for focus rings, modal dialogs, and mobile off-canvas drawers.

## Shapes

Disciplined rectangular geometry distinguishes surfaces from controls and tracks:
- **Micro (`4px–5px`):** `.inline-code` (`4px` radius, `1px solid #E4E0D5`, `#F5F2EA` fill); `.badge`, `.formula-box`, `.study-select`, and `.rail-count` (`5px` radius).
- **Control & Tile (`6px`):** `.brand-mark`, `.study-switcher`, `.rail-link`, `.mobile-menu-btn`, `.gauge-card`, `.crit-tile`, `.btn`, `.detail-panel`, `.detail-item`, `.input`/`.select`/`.textarea`, and `.step-jump`.
- **Panel & Container (`8px`):** `.stepper-bar`, `.panel`, `.alert`, `.drawer-panel`, `dialog.confirm-dialog`, and `.empty-state` (`1px dashed #CEC7B8`).
- **Circular & Pill (`50%` / `99px`):** `22px` `.step-num` badges (`50%`); `.gauge-track`, `.gauge-fill`, `.mini-track`, `.mini-fill`, and `8px` custom scrollbar thumbs (`99px`).
- **Browser Surfaces:** Clinical Teal `::selection` (`#0F5C5E` / `#FFFFFF`), Clinical Teal `caret-color`, Clinical Teal `accent-color` on checkboxes/radios, `2px` solid `#0F5C5E` `:focus-visible` outline (`2px` offset), and `3px` link underline offset.

### Named Rules
**The Full-Perimeter Tile Rule.** Every rounded surface—especially Cost and Benefit criterion tiles and calibration gauge cards—carries a complete four-sided 1px border; one-sided accent stripes on rounded boxes are banned.

## Components

Interactive controls combine crisp `1px` borders, `150ms–240ms` transitions, and uniform inline SVG icons (`stroke="currentColor"`, `1.75–2.2` stroke width).

### Buttons
- **Shape:** Gently rounded technical corners (`6px` radius, `0.55rem 1rem` padding, `0.875rem` semibold; `.btn-sm` uses `0.375rem 0.6875rem` at `0.8125rem`).
- **Primary:** `#0F5C5E` fill with `#FFFFFF` text (`#0B4749` hover).
- **Hover / Focus:** `150ms ease` background, border, and color transitions; `2px` `#0F5C5E` `:focus-visible` outline (`2px` offset); disabled state drops to `0.55` opacity.
- **Secondary / Emerald / Danger:** Secondary (`#FFFFFF`, `#1A2228` text, `#CEC7B8` border, `#F5F2EA` hover); Emerald (`#157347` fill, `#0F5735` hover); Danger Outline (`#FFFFFF`, `#B91C1C` text, `#FECACA` border, `#FEF2F2` hover); Danger Solid (`#B91C1C` fill inside delete confirmation dialogs).

### Chips
- **Style:** Full-bordered `5px`-radius `.badge` pills (`0.1875rem 0.5rem` padding, `0.75rem` semibold), `.step-jump` white-to-teal anchor pills (`6px` radius, `0.4375rem 0.75rem` padding), `.formula-box` (`5px` radius, `#F5F2EA` fill, `#0F5C5E` mono), and `.inline-code` (`4px` radius, `#F5F2EA` fill, `0.8125em` mono).
- **State:** `.badge-valid` (emerald), `.badge-warn` / `.badge-cost` (copper), `.badge-benefit` (clinical teal), and `.badge-neutral` (`#3E4C50` on `#F5F2EA` / `#E4E0D5`), combined with `.badge-mono` for tabular codes.

### Cards / Containers
- **Corner Style:** `8px` radius on `.panel`, `.drawer-panel`, `.stepper-bar`, and `.empty-state`; `6px` radius on `.gauge-card`, `.crit-tile`, `.detail-panel`, and `.detail-item`.
- **Background:** `#FFFFFF` (`.panel`, `.stepper-bar`, `.detail-panel`), `#F5F2EA` (default `.gauge-card`, `.drawer-panel`, `.detail-item`, `.empty-state`), `#EAF6EF` (`.gauge-card.is-winner`), `#EAF4F3` (`Benefit` `.crit-tile`), `#FDF3E7` (`Cost` `.crit-tile`).
- **Shadow Strategy:** Completely flat (zero box-shadow) at rest and on hover; `.crit-tile:hover` deepens border color to `#0F5C5E` (`Benefit`) or `#B85D19` (`Cost`).
- **Border:** Full four-sided `1px solid` (`#E4E0D5`, `#B2DEC6`, `#B7D8D5`, `#EEC9A4`, or `1px dashed #CEC7B8` on empty states).
- **Internal Padding:** `1.25rem 1.375rem` (`.panel`, narrowing to `1rem 0.875rem` below `960px`), `1.125rem 1.25rem` (`.drawer-panel`), `0.9375rem 1rem` (`.gauge-card`), `0.75rem 0.875rem` (`.crit-tile`), `0.9375rem 1.125rem` (`.detail-panel`), `2.25rem 1.5rem` (`.empty-state`).

### Inputs / Fields
- **Style:** `#FFFFFF` background, `1px solid #CEC7B8` border (`6px` radius, `0.55rem 0.75rem` padding; `.input-sm` uses `0.375rem 0.5625rem` at `0.8125rem`), `0.8125rem` semibold label, `0.75rem` `.field-hint`, `#0F5C5E` `caret-color`, and `#0F5C5E` `accent-color` on checkboxes and radios.
- **Focus:** Border shifts to `#0F5C5E` with `0 0 0 3px rgba(15, 92, 94, 0.14)` halo (`150ms ease`); hover shifts border to `#9D9586`.
- **Error / Disabled:** Validation errors display in `.alert-danger` banners above the active form.

### Navigation
- Sticky `268px` `#0F3D3E` `.rail` anchored by `.rail-brand` (`36px` `#16595A` `.brand-mark` with `#286B6D` border), recessed `#0A2D2E` `.study-switcher`, and `.rail-groups` dividing links into three uppercase `#90B7B4` (`0.6875rem`) categories (*Analisis & Simulasi*, *Kelola Data Master*, *Referensi & Cadangan*). Each `.rail-link` (`0.5rem 0.625rem` padding, `6px` radius, `#D4E6E4` text, `17px` inline SVGs, `#0A2D2E` `.rail-count` badge) shifts to `#144B4C` on hover and `#16595A` with `#2B7678` border (`rgba(10, 45, 46, 0.72)` count badge) when `.is-active`. Below `960px`, `.mobile-bar` triggers off-canvas `.rail` slide (`200ms ease`).

### Signature Component: Three-Step Stepper Bar & Top-3 Calibration Gauge Cards
The dashboard pairs a horizontal `.stepper-bar` (linking `1` Kriteria & Bobot → `2` Data Alternatif → `3` Matriks 7 Langkah & Ranking Akhir with `22px` `#0F5C5E` circles) with a `.three-col` grid of `.gauge-card` calibration meters (`0.00 – 1.00`). Rank #1 highlights with `.is-winner` (`#EAF6EF` fill, `#B2DEC6` border, `1.25rem` `#0F5735` tabular percentage readout, `#157347` `9px` `.gauge-fill`), while contenders #2 and #3 use `#F5F2EA` surfaces and `#0F5C5E` fills; every card closes with a `0.00 / Vi / 1.00` mono scale and `Di-` / `Di+` Euclidean distance footer above the `.criteria-grid` and `.data-table` ledger.

## Do's and Don'ts

### Do:
- **Do** keep analytical panels, stepper bars, gauge cards, and criterion tiles flat with `1px` warm borders (`#E4E0D5` on `#FFFFFF` / `#FAF8F3`) and zero resting shadows.
- **Do** organize sidebar navigation inside the three grouped `.rail-groups` categories (`Analisis & Simulasi`, `Kelola Data Master`, `Referensi & Cadangan`) on the `#0F3D3E` rail without adding a desktop topbar.
- **Do** reserve Clinical Teal (`#0F5C5E` / `#EAF4F3`) for primary actions and `Benefit` attributes, Warm Copper (`#B85D19` / `#FDF3E7`) for `Cost` attributes and weight warnings, and Calibration Emerald (`#157347` / `#EAF6EF`) for `ΣWj = 100%` validation and Rank #1 winners.
- **Do** format every numerical matrix cell, weight (`Wj`), Euclidean distance (`Di+`/`Di-`), preference score (`Vi`), and catalog code (`C1..Cn`, `A1..An`) with `JetBrains Mono` and `tabular-nums`.
- **Do** render every navigation, action, and status icon as uniform inline SVGs (`stroke="currentColor"`, `1.75–2.2` stroke width).

### Don't:
- **Don't** introduce cool blue-gray canvases, charcoal-gray sidebars, resting `box-shadow` elevations on panels, or a separate sticky desktop topbar.
- **Don't** place kickers or eyebrows above headings—let `.page-title` and `.panel-title` lead directly, followed by concise descriptions (`<= 68ch` subtitles, `<= 72ch` standalone panel descriptions).
- **Don't** draw one-sided left or top accent stripes on rounded tiles or cards, and don't swap `Cost` (copper) and `Benefit` (teal) semantic colors.
- **Don't** use emoji or Unicode glyphs as UI icons, or surface database engine names in the sidebar footer or user-facing prose.
- **Don't** stack modal dialogs for create/edit/inspection tasks—use inline `.drawer-panel` and `.detail-row` expansions, reserving native `<dialog>` exclusively for delete confirmations.
