# Implementation Brief — Persian News Magazine (WordPress, fa_IR, RTL, Light-only)

Status: implementable specification. All values are normative unless marked "optional".
Target: WordPress ≥ 6.5, PHP ≥ 8.1, `fa_IR` locale, `dir="rtl"` site-wide.

---

## 1. Scope

- One block theme (or a classic child theme; block theme is the recommended path — see §5).
- Native `post` post type + native `category` taxonomy. No custom post types.
- Light theme only. No dark mode, no `prefers-color-scheme` dark branch.
- Templates: front page, single post, category archive, tag archive, date/author archive, search results, 404, static page.
- No page builders. No slider/carousel libraries. No icon fonts (inline SVG only).

---

## 2. Visual tokens

Define once as CSS custom properties on `:root` (classic) or in `theme.json` → `settings.custom` + palette (block theme). All components consume tokens; no hard-coded values in component CSS.

### 2.1 Color

| Token | Value | Use |
|---|---|---|
| `--c-bg` | `#FFFFFF` | Page background |
| `--c-surface` | `#FAFAF8` | Off-white sections (footer, popular list background) |
| `--c-text` | `#1A1A1A` | Body text (contrast on white 16.7:1) |
| `--c-text-2` | `#5C5C5C` | Meta, excerpts, captions (contrast 6.4:1) |
| `--c-heading` | `#111111` | Headings |
| `--c-line` | `#E6E4E0` | Hairlines, default card border |
| `--c-link` | `#0F5CA8` | Links in running text (contrast 6.2:1) |
| `--c-focus` | `#0F5CA8` | Focus ring |

### 2.2 Category accent map

Border color of a card = accent of the post's **primary category**. Exposed as Customizer color controls (§10); defaults:

| Category (slug) | Token | Default | Contrast vs white (for label text) |
|---|---|---|---|
| سیاست `siasat` | `--cat-politics` | `#B3261E` | 6.9:1 |
| اقتصاد `eghtesad` | `--cat-economy` | `#1B6E3C` | 6.0:1 |
| جامعه `jameeh` | `--cat-society` | `#8A4B00` | 6.3:1 |
| فناوری `fanavari` | `--cat-tech` | `#0F5CA8` | 6.2:1 |
| فرهنگ و هنر `farhang` | `--cat-culture` | `#6A3AA0` | 7.0:1 |
| ورزش `varzesh` | `--cat-sport` | `#0E6E6E` | 5.9:1 |
| بین‌الملل `jahan` | `--cat-world` | `#334155` | 9.9:1 |
| Uncategorized / fallback | `--cat-default` | `#9A968E` (border only; label uses `--c-text-2`) | — |

Rules:
- Accents are used **only** for: card border (1–2 px), category label text, section-title underline (2 px), small tag pills' border. Never as large fills, never as body-text color.
- Any accent used as *text* must keep ≥ 4.5:1 on white. Customizer must warn (or clamp) below that (§10).
- Category → color mapping is stored as term meta keyed by term ID (not slug), so renames don't break it.

### 2.3 Typography

| Token | Value |
|---|---|
| Font stack | `Vazirmatn, Vazir, "Segoe UI", Tahoma, "Iranian Sans", system-ui, sans-serif` |
| Font files | Vazirmatn variable font or Regular 400 / Medium 500 / Bold 700 static `woff2`, self-hosted, `font-display: swap`, Persian `unicode-range` subset (`U+0600–06FF, U+200C–200F, U+FB8A, U+067E, U+0686, U+06AF, U+06CC, U+06A9, U+FEFF, U+061F, U+060C, U+061B`). Latin/digits fall through to system fonts. No Google Fonts requests. |
| Body size | `1rem` = 17 px desktop, 16 px mobile (`clamp(1rem, 0.95rem + 0.2vw, 1.0625rem)`) |
| Body line-height | `1.75` (allowed range 1.65–1.8) |
| Headings line-height | `1.4` |
| Persian digits | `font-feature-settings: "ss01"` where Vazirmatn maps Persian digits; dates/numbers additionally converted server-side (§12) |

Type scale (rem):

| Level | Size | Weight | Use |
|---|---|---|---|
| Display | `clamp(1.6rem, 1.2rem + 1.6vw, 2.25rem)` | 700 | Post H1, featured-story title |
| H2 | `1.5rem` | 700 | In-content H2, section titles |
| H3 | `1.25rem` | 700 | In-content H3, card title (featured card) |
| Card title | `1.125rem` | 700 | Standard card |
| Body | `1rem` | 400 | Paragraphs, excerpts |
| Meta | `0.8125rem` | 400/500 | Dates, author, category label |

Reading measure on single post: `max-width: 42rem` (~65–70 Persian chars/line).

### 2.4 Spacing, radius, borders, motion

| Token | Value |
|---|---|
| Space scale | `4 / 8 / 12 / 16 / 24 / 32 / 48 / 64 px` (`--sp-1 … --sp-8`) |
| Card border | `1.5px solid var(--cat-*)` (2 px on hover/focus via inset box-shadow — see §3.4; never changes layout) |
| Radius | `--radius: 8px` cards; `6px` inputs/pills |
| Shadow | None at rest. Hover: `0 4px 16px rgb(0 0 0 / 0.06)` max |
| Motion | Transitions ≤ 200 ms, `opacity`/`box-shadow`/`border-color` only (no `transform` on cards containing images to avoid repaint jank; optional `transform: translateY(-2px)` allowed if `content-visibility` not used). All motion removed under `prefers-reduced-motion: reduce` |

### 2.5 Breakpoints & grid

Mobile-first. Container `max-width: 1200px`, padding-inline `16px` (mobile) / `24px` (≥ 600 px).

| Breakpoint | Card grid columns |
|---|---|
| base (< 600 px) | 1 |
| ≥ 600 px | 2 |
| ≥ 900 px | 3 |
| ≥ 1200 px | 3 (featured row: 1 large + 2 stacked) |

Grid: `display: grid; gap: var(--sp-5) (24px)`. Row gap 32 px on ≥ 900 px.

---

## 3. Component specs

### 3.1 Header

- Structure: `<header>` → skip link (first focusable), container → logo, `<nav aria-label="منوی اصلی">`, search.
- Height 64 px desktop / 56 px mobile. Background `--c-bg`, `border-block-end: 1px solid var(--c-line)`. **Not** fixed/sticky (saves layout cost and mobile viewport); optional sticky behind a Customizer toggle, default off.
- Logo: `custom-logo`, explicit `width`/`height` attributes (CLS). Site title as text fallback. H1 is **not** used for the logo on any template (§7).
- Nav: single-level list of categories (WP menu, location `primary`). Mobile: `<button aria-expanded aria-controls>` toggling a plain block list (no off-canvas library, ~1 KB JS). Current item: `aria-current="page"` + 2 px underline in that category's accent.
- Search: on desktop an inline `role="search"` form (input + submit); on mobile a toggle button opening the same form below the header row. Input `type="search"`, visible label or `aria-label="جستجو"`, placeholder is not the only label.

### 3.2 Featured section (homepage top)

- Query: `sticky` posts first, fill to 3 with latest. No separate "featured" taxonomy.
- Layout ≥ 900 px: 1 large card (spans 2 cols, 2 rows, image ratio 16:9, H2-level title at Display size is **not** used — title is H2 styled `1.5rem`) + 2 standard cards. Below 900 px: single column, large card first.
- The large card's image is the **LCP candidate**: rendered with `fetchpriority="high"`, `loading="eager"`, `decoding="async"`, explicit `width/height`, `sizes` matching actual slot. All other homepage images lazy-load.

### 3.3 Category sections (homepage)

- 3–5 sections, each: section header (H2 title + accent 2 px underline 48 px wide + "همه مطالب →" link with visible text, arrow flipped by logical properties) + grid of 3 cards + no "load more".
- One `WP_Query` per section, `no_found_rows => true`, `update_post_term_cache`/`update_post_meta_cache` tuned, `posts_per_page => 3`. Sections chosen/ordered in Customizer (§10).

### 3.4 Article card (canonical component, used everywhere)

Markup:

```html
<article class="card" style="--cat: var(--cat-tech)">
  <a class="card__link" href="…">
    <figure class="card__media"><img … width height loading="lazy" decoding="async" alt=""></figure>
    <div class="card__body">
      <p class="card__kicker">فناوری</p>
      <h3 class="card__title">…</h3>
      <p class="card__excerpt">…</p>
      <p class="card__meta"><time datetime="2026-07-26">۴ مرداد ۱۴۰۴</time><span>نویسنده</span></p>
    </div>
  </a>
</article>
```

Spec:
- One anchor wraps the whole card (single tab stop). Card image `alt=""` (decorative; title carries the link text). If author name must itself be a link, it sits **outside** the main anchor.
- Border: `border: 1.5px solid var(--cat); border-radius: var(--radius);` background `--c-bg`.
- Kicker: category name, `0.8125rem`, weight 500, `color: var(--cat)` (contrast-checked, §2.2).
- Title: `1.125rem`, 700, `--c-heading`, max 3 lines (`-webkit-line-clamp: 3` with fallback max-height).
- Excerpt: `0.9375rem`, `--c-text-2`, 2 lines, generated via `excerpt_length` 24 words, custom `excerpt_more` `"…"` (no "[…]").
- Meta: `<time datetime>` (Jalali display, Gregorian `datetime` attr) + author. `0.8125rem`, `--c-text-2`.
- Image: 16:9, `aspect-ratio: 16/9` reserved in CSS (CLS 0), `object-fit: cover`.
- Hover/focus-within: `box-shadow: inset 0 0 0 0.5px var(--cat), 0 4px 16px rgb(0 0 0 / .06)` (visual thickening to 2 px without layout shift) + title color → `var(--cat)`. Focus: `:focus-visible` ring 2 px `--c-focus`, offset 2 px, on the anchor.
- Variant `card--row` (popular list, related on mobile): horizontal — 96 px square thumb inline-end of text; degrades to no-thumb below 360 px.
- Variant `card--noimg`: identical minus figure (grid must not break).

### 3.5 Popular articles

- Homepage block on `--c-surface` band: H2 "پربازدیدترین‌ها", ordered list of 5 `card--row` items with visible Persian ordinal numerals (`۱ ۲ ۳ …`) rendered as list markers.
- Data source: comment count or a lightweight self-managed view counter (single autoloaded-off option or postmeta, incremented via cached-safe endpoint) — **not** a heavy analytics plugin. Falls back to "latest" if counts are empty.

### 3.6 Single post

Order inside `<main>`:
1. Breadcrumb (`nav aria-label="مسیر"`): خانه ‹ دسته ‹ عنوان. Visual separator `‹` via CSS pseudo-element (RTL-correct), not in DOM text.
2. Header: category kicker (accent link) → `<h1>` (single H1 on page) → lead/excerpt (optional) → meta row: author (link), `<time>` published, updated date if > published, reading time (optional, computed on save).
3. Featured image: 16:9, `fetchpriority="high"`, eager, explicit dimensions, caption from media library.
4. Content: measure 42 rem; block styles for quotes (3 px accent inline-start border), tables (scroll wrapper), figures. In-content images lazy (WP default keeps first content image eager — acceptable only when no featured image; otherwise filter to lazy-load all content images).
5. Tags: pill list (1 px `--c-line` border, no accent fills).
6. Author box: name, avatar 48 px, one-line bio. Plain, `--c-surface`.
7. Related articles: H2 "مطالب مرتبط", 3 standard cards from same primary category (`no_found_rows`, exclude current, transient-cached 12 h keyed by post ID).
8. Prev/next post nav (optional, Customizer toggle).
9. Comments (optional; if disabled globally, markup absent entirely).

No sidebar. No social-share JS SDKs — share links are plain anchors (Telegram, WhatsApp, X, copy-link button ≤ 0.5 KB JS).

### 3.7 Archive / category / tag / search

- Header block: H1 = term name (category H1 prefixed visually with 8 px accent bar), term description below, result count for search ("۱۲ نتیجه برای «…»").
- Same card grid as homepage (all cards standard variant). Category archive cards all carry that category's accent; mixed archives (tag/search/date) use each post's own primary-category accent.
- Pagination: numbered `the_posts_pagination`, min target size 44×44 px, `aria-current="page"` on current. No infinite scroll.
- Empty search: message + search form + 6 latest posts.

### 3.8 Footer

- `--c-surface` background, `border-block-start: 1px solid var(--c-line)`.
- Columns (stack on mobile): about (logo + 2-line description), category links (menu location `footer`), static pages (درباره ما، تماس، حریم خصوصی). Bottom bar: copyright + optional RSS link.
- No widgets requirement; block-theme template part or two registered menus.

---

## 4. Template structure

### Block theme (recommended)

```
haftpa-magazine/
├─ style.css                 # header only; real CSS in assets
├─ theme.json                # tokens §2, layout sizes, disable core palette/gradients,
│                            # typography scale, spacing scale, appearanceTools off where unused
├─ functions.php             # setup, enqueue, image sizes, excerpt filters, schema, perf filters
├─ templates/
│  ├─ index.html
│  ├─ front-page.html
│  ├─ single.html
│  ├─ page.html
│  ├─ archive.html           # covers category/tag/date/author via query loop
│  ├─ search.html
│  └─ 404.html
├─ parts/
│  ├─ header.html
│  └─ footer.html
├─ patterns/
│  ├─ featured-section.php
│  ├─ category-section.php
│  └─ popular-list.php
├─ inc/
│  ├─ customizer.php         # accent controls (§10)
│  ├─ schema.php             # JSON-LD (§7)
│  ├─ performance.php        # dequeues, preload, lazy rules (§6)
│  ├─ security.php           # headers, hardening hooks (§9)
│  └─ jalali.php             # optional date conversion (§12)
├─ assets/
│  ├─ css/critical.css       # inlined; ≤ 12 KB min
│  ├─ css/main.css           # deferred remainder; target ≤ 35 KB min total CSS
│  ├─ js/app.js              # nav toggle, search toggle, copy-link; ≤ 4 KB min, type=module, defer
│  └─ fonts/vazirmatn/*.woff2
└─ languages/fa_IR.po|mo
```

Card/related/breadcrumb render as PHP (block pattern wrappers or `render_block` filters) so the accent variable, schema, and image attributes stay controlled.

### Classic child theme (alternative)

Parent: bundled minimal parent or `_s`-style own parent. Files: `front-page.php`, `single.php`, `archive.php`, `category.php` (only if it must differ), `search.php`, `404.php`, `header.php`, `footer.php`, `template-parts/card.php` (single source for the card), `template-parts/card-row.php`, `inc/*` as above. `category.php` must not duplicate `archive.php` logic — shared loop part.

`style.css` header must include `Tags: rtl-language-support` and the theme ships `style-rtl.css` **or** (preferred) uses only logical properties so no RTL override file is needed (§8).

---

## 5. Core Web Vitals targets & performance checklist

Targets (75th percentile, mobile, measured via CrUX/PSI after launch and Lighthouse in CI before):

| Metric | Target | Budget notes |
|---|---|---|
| LCP | < 2.5 s (aim ≤ 1.8 s lab, Moto G4-class throttle) | LCP element = featured image (home/single) |
| INP | < 200 ms | Total JS ≤ 30 KB gz first-party incl. plugin front-end |
| CLS | < 0.1 (aim ≈ 0) | All media dimensioned; fonts `swap` + metric-matched fallback |
| TTFB | < 500 ms | Full-page cache mandatory |

Checklist (each item verifiable):

- [ ] Critical CSS (above-the-fold: header, featured card, tokens, fonts) inlined ≤ 12 KB; `main.css` loaded normally (small enough) or `media="print"` swap only if measurably better.
- [ ] `<link rel="preload" as="font" type="font/woff2" crossorigin>` for the 1–2 font files used above the fold; max 2 preloads.
- [ ] Fallback font metrics tuned: `@font-face { font-family: "Vazirmatn Fallback"; src: local("Tahoma"); size-adjust/ascent-override/descent-override }` to keep CLS ≈ 0 during swap.
- [ ] Images: WebP generated on upload (AVIF where server supports); `<picture>` or content-type negotiation via optimization plugin. Registered sizes: `card` 480×270, `card@2x` 960×540, `hero` 1280×720; correct `sizes` attributes per slot.
- [ ] Every `<img>` has `width`+`height` (or `aspect-ratio` reservation). Lazy-load all except the identified LCP image per template; LCP image `fetchpriority="high"` and excluded from lazy (filter `wp_get_loading_optimization_attributes`).
- [ ] JS: one deferred module ≤ 4 KB min. No jQuery on the front end (`wp_deregister_script('jquery')` front-only), no emoji script (`remove_action print_emoji_*`), no embed script unless oEmbeds used, dashicons dequeued for guests, `wp_dequeue_style('classic-theme-styles')`/global-styles trimmed as applicable.
- [ ] Block themes: `should_load_separate_core_block_assets` true; no unused block CSS shipped.
- [ ] Full-page cache (§11 plugin) with cache warming for front page + top categories; browser caching: static assets `Cache-Control: max-age=31536000, immutable` (hashed filenames), HTML no-store at CDN edge or short TTL with purge-on-publish.
- [ ] Object cache if host provides Redis/Memcached; otherwise transients for related-posts and popular queries.
- [ ] All homepage secondary queries `no_found_rows => true`; term/meta caches primed in one pass.
- [ ] GZIP/Brotli enabled; HTTP/2 or 3; no render-blocking third-party requests; zero third-party scripts at launch (analytics, if any, must be cookieless and deferred or server-side).
- [ ] CI check: Lighthouse (mobile, throttled) ≥ 95 performance on home, single, category before deploy.

---

## 6. SEO checklist

- [ ] Semantic layout per template: one `<header>`, one `<nav>` (labelled; second nav in footer also labelled), one `<main>`, `<article>` per post/card, one `<footer>`.
- [ ] Exactly one `<h1>` per page: post title (single), term name (archives), search phrase heading (search), site headline block on front page (logo stays a `<p>`/`<div>`). Heading levels never skip.
- [ ] Permalinks: `/%category%/%postname%/` with Persian slugs preserved (UTF-8, no transliteration); category base `مطالب` optional or stripped. Verify server passes percent-encoded UTF-8 paths.
- [ ] Schema (JSON-LD, emitted by SEO plugin or `inc/schema.php` — never both):
  - Single post: `NewsArticle` — `headline` (≤ 110 chars), `datePublished`, `dateModified` (ISO 8601, Gregorian, `+03:30`), `author` (`Person` + `url`), `publisher` (`Organization` + logo ≥ 112×112), `image` (1200×675 min), `mainEntityOfPage`, `inLanguage: "fa-IR"`, `isAccessibleForFree: true`.
  - All templates: `BreadcrumbList` matching the visible breadcrumb.
  - Site-wide: `WebSite` + `Organization` (front page only).
  - Validate with Rich Results Test on 3 sample URLs pre-launch.
- [ ] `<html lang="fa-IR" dir="rtl">`; `og:locale` = `fa_IR`.
- [ ] Open Graph + Twitter Card on every template: `og:type=article` (single) / `website`, `og:title`, `og:description`, `og:image` 1200×630 (site-wide default image required in theme options), `article:published_time`, `article:section`.
- [ ] Canonical URL on every page (SEO plugin); paginated archives use `rel="canonical"` self-referencing per page (no canonical-to-page-1).
- [ ] `noindex`: search results, date/author archives (unless authors are editorially meaningful), paginated pages remain indexable.
- [ ] XML sitemap: posts, pages, categories, tags; excludes noindexed types; pinged automatically; referenced in `robots.txt`. Google **News sitemap** (last 48 h) if the site will apply to Google News — supported by Yoast News (paid) or a 40-line custom generator.
- [ ] RSS feeds valid; full-text vs summary decided editorially; feed image via `rss2_item` filter.
- [ ] `titles`: «عنوان مطلب - نام سایت»; meta descriptions from excerpt with manual override.
- [ ] Redirect policy: publish-time slug edits auto-redirect (SEO plugin's redirect module or Redirection plugin only if needed — counts against plugin budget).
- [ ] 404 template returns real 404 status, offers search + latest posts.

---

## 7. Accessibility checklist (WCAG 2.1 AA)

- [ ] Contrast: all text tokens ≥ 4.5:1 (§2.1/2.2 verified); UI borders/focus indicators ≥ 3:1 against adjacent colors. Category accents used as text pass 4.5:1 or are clamped (§10).
- [ ] Keyboard: every interactive element reachable and operable; visible `:focus-visible` ring (2 px, offset 2 px) never removed; skip link «پرش به محتوا» first in DOM, visible on focus; mobile menu and search toggles manage `aria-expanded`, close on `Esc`, and don't trap focus.
- [ ] Landmarks: `banner`, `navigation` (×2, each `aria-label`ed), `main` (with `id="content"` for skip link), `contentinfo`, `search`.
- [ ] Headings form a logical outline per template (§6 item 2); card titles are H3 under section H2s on home, H2 on plain archive lists if no section heading exists — pick one and keep it consistent (spec: archives use H2 "cards" only when the page H1 is present, so card titles = H2? **Normative decision: card titles are always `<h3>`; archive pages insert a visually-hidden `<h2>مطالب</h2>` above the grid.**)
- [ ] Images: featured/content images require alt text (enforce editorially; empty alt allowed only for decorative). Card thumbnails `alt=""` (§3.4). Logo alt = site name.
- [ ] Links: card link text = full title (never «ادامه مطلب» alone; if a more-link exists it includes visually-hidden title text). Link purpose clear out of context.
- [ ] Forms: search inputs labelled; comment form fields with `<label>`, `autocomplete`, error text linked via `aria-describedby`.
- [ ] Target size: nav items, pagination, pills, toggles ≥ 44×44 px touch target (padding may provide it).
- [ ] Motion: all animation disabled under `prefers-reduced-motion`; nothing flashes; no autoplaying media.
- [ ] Zoom/reflow: layout usable at 320 px width and 200 % zoom; no horizontal scroll; text spacing override (1.5 line height, 2× letter/word spacing) breaks nothing.
- [ ] `aria-current="page"` on active nav/pagination items; breadcrumb `nav aria-label="مسیر"`; time elements carry machine-readable `datetime`.
- [ ] Audit: axe DevTools + NVDA/VoiceOver pass on home, single, category, search before launch; keyboard-only walkthrough recorded as QA artifact.

---

## 8. RTL requirements

- [ ] `<html dir="rtl" lang="fa-IR">` from `language_attributes()`; admin locale `fa_IR` with formal Persian translations loaded.
- [ ] CSS uses **logical properties exclusively**: `margin-inline-start`, `padding-block`, `inset-inline-end`, `border-inline-start`, `text-align: start`, etc. No `left/right` physical properties anywhere in theme CSS → no `style-rtl.css` needed; theme still declares `rtl-language-support`.
- [ ] Directional glyphs (arrows «→», chevrons «‹») rendered via CSS pseudo-elements or inline SVG flipped with `[dir="rtl"] { scale: -1 1 }` where semantically "forward". Never hard-code a left arrow in content strings.
- [ ] Numerals: Persian digits (۰–۹) for dates, counters, pagination display; `datetime`/schema attributes stay Latin/Gregorian. Conversion helper `fa_num()` applied at output.
- [ ] Persian typography: ZWNJ (`U+200C`) preserved by editor (verify TinyMCE/Gutenberg doesn't strip it); «گیومه فارسی» in UI strings; `%` and units placed per Persian convention in UI copy.
- [ ] Mixed-direction content: post content container `dir="rtl"`; inline Latin/URLs isolated with `unicode-bidi: isolate` default (browsers) — add `bdi`/`dir="ltr"` for code blocks, URLs, phone numbers in templates (e.g., footer contact).
- [ ] Forms: `input[type=search]`, `email`, `url` fields render `dir="ltr"` internally where content is Latin (`email`, `url`) but placeholder aligned start; search stays RTL.
- [ ] Line-clamp, ellipsis, and `text-overflow` verified in RTL (ellipsis appears at inline-end = left).
- [ ] Test matrix: Chrome/Firefox/Safari + Android Chrome/iOS Safari, verifying header order (logo inline-start = visually right), breadcrumb flow right→left, card meta order, pagination order.

---

## 9. Security checklist

- [ ] Core, theme, plugins on latest stable; auto-updates: core minor ON, plugins ON for the short list in §11.
- [ ] `wp-config.php`: `define('DISALLOW_FILE_EDIT', true);` — mandatory. `DISALLOW_FILE_MODS` optional if deploys are Git-based. Unique salts, `WP_DEBUG` off in production, DB table prefix non-default on fresh install.
- [ ] Login protection: rate limiting + lockouts (§11 security plugin), strong-password enforcement for `author`+, 2FA for `editor`/`administrator`, login error messages unified, `author` archives don't leak usernames if noindexed (also block `?author=N` enumeration and usernames in REST `wp/v2/users` for guests).
- [ ] XML-RPC disabled (filter or server rule) unless Jetpack-style dependency exists (it doesn't in this stack). Application passwords disabled if unused.
- [ ] Security headers (server config or security plugin):
  - `Strict-Transport-Security: max-age=31536000; includeSubDomains`
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN` (or CSP `frame-ancestors 'self'`)
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
  - `Content-Security-Policy`: start `default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self'` in report-only, tighten after a week of reports.
- [ ] HTTPS everywhere, HTTP→HTTPS 301, cookies `Secure`; `wp-admin` optionally IP-restricted or behind basic auth at server level.
- [ ] File permissions 644/755, `wp-content/uploads` PHP execution blocked at server config.
- [ ] Comments (if enabled): moderation on first comment, honeypot/antispam without external calls where possible.
- [ ] Daily off-site backups (host-level or plugin outside the front-end path) with tested restore.
- [ ] Theme code: all output escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`), all queries via WP APIs, nonces on any state-changing endpoint (view counter), no direct `$_GET/$_POST` reads without sanitization. PHPCS with `WordPress-Extra` + `WordPress.Security` rulesets in CI.

---

## 10. Configuration & Customizer controls

Panel «تنظیمات نشریه» (Customizer for classic; for block theme the same settings live in Customizer via `WP_Customize_Manager`, which block themes still support, or as theme.json style variations — normative: Customizer, because per-category color pickers aren't expressible in theme.json):

| Control | Type | Default | Notes |
|---|---|---|---|
| Accent per category | color picker, one per public category | table §2.2 | Stored as term meta `haftpa_accent`. Sanitize hex; on save compute contrast vs `#FFFFFF`; if < 4.5:1 show notice and use the color for **borders only**, falling back to `--c-text-2` for kicker text (flag stored alongside). |
| Fallback accent | color | `#9A968E` | For uncategorized/new terms |
| Homepage sections | sortable multi-select of categories (or 5 dropdowns) | top 4 by count | Drives §3.3 |
| Popular source | select: views / comments / latest | views | §3.5 |
| Sticky header | checkbox | off | §3.1 |
| Jalali dates | checkbox | on | §12 |
| Prev/next on single | checkbox | off | §3.6 |
| Default OG image | image | — | §6 |
| Footer text | text | © + سال + نام سایت | Year auto, Persian digits |

All settings `sanitize_callback` mandatory; selective refresh for color/footer controls.

Content configuration:
- Reading settings: front page = latest posts is **not** used; `front-page.html`/`front-page.php` renders the magazine layout regardless.
- Media: default image sizes per §5; big-image threshold left at 2560; `MAX_UPLOAD` guidance to editors (source images ≥ 1280×720).
- Editorial rules baked into docs: every post needs featured image (16:9), one primary category, excerpt ≤ 30 words, alt text on featured image.

---

## 11. Plugin list (complete — nothing else at launch)

| Role | Plugin | Notes |
|---|---|---|
| Caching / page cache | **WP Super Cache** or host-native (LiteSpeed Cache if LiteSpeed server, which is common on Iranian hosting) | Exactly one. If LiteSpeed Cache is used it also covers critical-CSS/asset tweaks — then skip manual duplicates in §5. |
| SEO | **Yoast SEO** or **The SEO Framework** | Provides canonicals, OG, sitemap, breadcrumb data, Article schema — set schema type to `NewsArticle`; disable theme's own `schema.php` emitters to avoid duplication. |
| Image optimization | **Performance Lab** (WebP/AVIF generation, WP core team) or host-level conversion | No external-API compressors that block uploads. |
| Security | **Wordfence** (free) *or* server-level equivalent + **Limit Login Attempts Reloaded** | One security surface, not two overlapping firewalls. |
| Jalali (optional) | **wp-parsidate** | Only if §12's in-theme converter is not used. Pick one source of Jalali truth. |

Explicitly excluded: page builders, slider plugins, social feed embeds, multipurpose "optimization suites" alongside the chosen cache, related-posts plugins (theme handles it), analytics plugins with front-end JS.

---

## 12. Jalali dates (optional, default on)

- Display layer only: `get_the_date`/`get_the_time` filtered to Jalali with Persian digits and month names («۴ مرداد ۱۴۰۴»). `datetime` attributes, schema, sitemaps, feeds remain Gregorian ISO 8601.
- Implementation: bundled converter in `inc/jalali.php` (pure PHP arithmetic, no extension dependency) **or** wp-parsidate plugin — one or the other, controlled by the Customizer toggle which no-ops when the plugin is active.
- Archive URLs stay Gregorian (`/2026/07/`); date archives are noindexed anyway (§6).

---

## 13. Acceptance criteria (QA gate)

1. Lighthouse mobile ≥ 95 perf / 100 a11y-audit-passing / ≥ 95 SEO on home, single, category (throttled).
2. Lab LCP ≤ 1.8 s, CLS = 0 reported on all three templates; INP clean in a 30-interaction manual pass.
3. axe: 0 critical/serious issues on all templates; keyboard-only walkthrough completes every user flow.
4. Rich Results Test: valid `NewsArticle` + `BreadcrumbList` on a sample post.
5. RTL matrix (§8) passes; Persian permalink round-trips (publish → share → open in clean browser).
6. securityheaders.com grade A; login lockout verified; file editor absent from admin.
7. PHPCS (WordPress-Extra) clean; theme passes Theme Check plugin; `define('WP_DEBUG', true)` run shows no notices on all templates.
8. All copy in `fa_IR` textdomain, translation-ready; no hard-coded UI strings.
