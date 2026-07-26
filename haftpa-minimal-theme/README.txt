=== HaftPa Minimal ===

Theme Name:        HaftPa Minimal
Theme URI:         https://haftpa.ir
Author:            HaftPa
Version:           1.0.0
Requires at least: WordPress 6.0
Requires PHP:      7.4
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html
Text Domain:       haftpa

A minimal, full-width, RTL-first WordPress theme for a Persian pet website
covering exactly three animal groups: dogs (سگ), cats (گربه) and ornamental
birds (پرنده‌های زینتی). No sidebars, no widgets, no page builders, no
third-party libraries. Every option lives in the Customizer.


== 1. INSTALLATION ==

1. WordPress admin → Appearance → Themes → Add New → Upload Theme.
2. Choose haftpa-minimal-theme.zip → Install Now → Activate.
3. On first activation the theme creates automatically (once only, guarded by
   the option flag `haftpa_demo_content_loaded`):
   - 5 primary categories
   - 4 static pages (home / about_us / cantact_us / privacy_policy)
   - 50 Persian articles (each 900+ words, H2/H3 structure, internal links,
     160-character meta description, 16:9 featured image with keyword alt text)
   - 10–15 approved Persian comments per article, dated across the last 12 months
   - a `_haftpa_views` counter per article with a random value of 1000–3000
   - "Home" is set as the static front page
4. Follow the admin notice: Settings → Permalinks → Custom Structure `/%postname%`
   and press Save (required for the URLs in section 4).
5. Appearance → Customize → «تنظیمات قالب هفت‌پا» to configure everything.

Re-activating the theme never duplicates content: the routine runs inside
`after_switch_theme` and aborts immediately when the option flag is set.


== 2. EXACT FILE STRUCTURE ==

haftpa-minimal-theme/
├── style.css                        Theme header + full minified stylesheet
├── style-rtl.css                    Full minified stylesheet + RTL tweaks
│                                    (WordPress loads this INSTEAD of style.css
│                                    in RTL locales, so it is self-contained)
├── functions.php                    Setup, enqueues, SEO/meta, schema, helpers
├── functions-customizer.php         All Customizer panels, sections, controls
├── functions-demo.php               One-time activation content generator
├── inc-demo-data.php                Persian content pools (articles, comments)
├── index.php                        Blog / fallback loop
├── front-page.php                   Homepage: hero + 3 blocks + showcase
├── header.php                       Fixed full-width header
├── footer.php                       Promo bar + 2-column footer + copyright
├── single.php                       Post: breadcrumbs, reading time, prefetch
├── page.php                         Static page
├── archive.php                      Generic archive
├── category.php                     Category archive
├── search.php                       Search results
├── 404.php                          Not found
├── screenshot.png                   1200×900 homepage preview
├── README.txt                       This file
├── assets/
│   ├── css/                         (intentionally empty — all CSS is in style.css)
│   ├── js/
│   │   └── app.min.js               Only script: search toggle, sticky header, prefetch
│   ├── fonts/vazir/
│   │   ├── Vazir-Regular-WOL.woff2  Local subset (Persian, no Latin)
│   │   ├── Vazir-Medium-WOL.woff2
│   │   └── Vazir-Bold-WOL.woff2
│   ├── svg/
│   │   ├── dog-cat.svg              Hero: continuous-stroke dog + cat line art
│   │   ├── dog-nutrition.svg        Category placeholders (warm palette)
│   │   ├── dog-training.svg
│   │   ├── dog-breeds.svg
│   │   ├── cat-care.svg
│   │   └── bird-care.svg
│   └── img/
│       ├── dog-nutrition.png        16:9 (1200×675) featured-image placeholders
│       ├── dog-training.png
│       ├── dog-breeds.png
│       ├── cat-care.png
│       └── bird-care.png
└── template-parts/
    ├── content.php                  Post card (thumb/excerpt/date/author toggles)
    ├── content-none.php             Empty-state
    ├── block-popular.php            Homepage block: most viewed
    ├── block-recent.php             Homepage block: latest
    ├── block-category.php           Homepage block: one category
    └── category-bar.php             One colored showcase bar

Total size: ~282 KB (~206 KB excluding the three local Vazir woff2 files).


== 3. PAGES CREATED ON ACTIVATION (exact slugs) ==

Home             /                 (static front page, template front-page.php)
About Us         /about_us
Contact Us       /cantact_us       (spelling intentional, as specified)
Privacy Policy   /privacy_policy   (also registered as the WP privacy page)

The theme registers no other page templates and removes post-format support,
so no unused template can be selected in the editor.


== 4. RECOMMENDED PERMALINK STRUCTURE ==

Settings → Permalinks → Custom Structure:   /%postname%

Resulting URLs:
  Posts:      https://haftpa.ir/%post_name%
  Categories: https://haftpa.ir/category/%category_name%/
  Pages:      https://haftpa.ir/about_us, /cantact_us, /privacy_policy

All 50 demo posts already carry English-compatible slugs
(e.g. dog-nutrition-guide-1 … bird-care-guide-10), so no percent-encoded URLs
appear. Use the same pattern for new posts and media files.


== 5. LOCATION OF EVERY CUSTOMIZER CONTROL ==

All controls live under: Appearance → Customize (سفارشی‌سازی).
Every control carries a short Persian help text.

--- Site Identity (هویت سایت) — core WordPress section ---
  Logo (SVG preferred, max-height 48px), site title, tagline, site icon.

--- Panel: «تنظیمات قالب هفت‌پا» ---

[A] هدر (سربرگ)                       — Header
    • جای لوگو                        Logo position: start (right in RTL) / end / center
    • نمایش آیکن جست‌وجو               Show/hide the single search icon + overlay form

[B] بخش قهرمان (هیرو)                 — Hero
    • نمایش بخش هیرو                  Toggle the dog+cat SVG hero
    • عنوان هیرو                      H1 of the homepage (only H1 on the page)
    • زیرعنوان هیرو                   One-line subtitle

[C] بلوک‌های صفحه اصلی                — Homepage blocks (3 independent blocks)
    For each block 1, 2, 3 (defaults: 1 = محبوب, 2 = تازه‌ترین, 3 = دسته منتخب):
    • نمایش بلوک N                    Enable / disable
    • عنوان فارسی بلوک N              Editable H2 title (block 1 default: «نوشته‌های محبوب»)
    • نوع محتوای بلوک N               popular (_haftpa_views → comment_count fallback)
                                      / recent / a single category
    • دسته بلوک N                     Category selector (used by the "category" type)
    • تعداد نوشته بلوک N              Post count (default 4)
    • چیدمان بلوک N                   Layout: 2-column grid (default) or stacked list
    • ترتیب نمایش بلوک N              Order value (lower renders first)
    • نمایش تصویر شاخص / چکیده /
      تاریخ / نویسنده در بلوک N       Four independent per-block toggles

[D] ویترین دسته‌ها                    — Category Showcase (full-width colored bars)
    • نمایش ویترین دسته‌ها            Enable / disable the whole section
    • عنوان ویترین                    Section H2
    • گردی گوشه نوارها                Border-radius in px (global)
    For each bar 1 … 7 (bars 1–5 enabled by default):
    • نمایش نوار N                    Enable / disable
    • دسته نوار N                     Which category the bar links to
    • رنگ نوار N                      Warm-palette color picker (free hex)
    • تصویر پس‌زمینه نوار N           Optional 16:9 background image + dark overlay
    • ارتفاع نوار N                   Height in px (48–320)
    • ترتیب نوار N                    Order value
    • متن تیره روی نوار N             Dark label instead of white (for light backgrounds)

[E] نوار تبلیغاتی پیش از پاورقی       — Pre-footer promotional bar
    • نمایش نوار تبلیغاتی             Enable / disable
    • عنوان نوار تبلیغاتی             Heading
    • متن نوار تبلیغاتی               Short paragraph
    • رنگ پس‌زمینه نوار               Warm-palette / free hex picker
    • فاصله عمودی نوار                Vertical padding in px (controls the height)

[F] رنگ‌ها                            — Colors (background is always #ffffff)
    • رنگ عنوان‌ها                    Headings, default #3d2b1f
    • رنگ تأکید اول                   Links / accents, default #5c3a21
    • رنگ تأکید دوم                   Hover / underline, default #8b5a2b
    • رنگ متن بدنه                    Body text, default #222222

[G] تایپوگرافی                        — Typography (Vazir only, loaded locally)
    • مقیاس اندازه قلم                Font scale 0.85 – 1.30 (1 = 16px base)

[H] سئو و آنالیتیکس                   — SEO & Analytics
    • توضیح متا پیش‌فرض               Default meta description (140–160 chars)
    • تصویر پیش‌فرض اشتراک‌گذاری      Default Open Graph / Twitter image (1200×675)
    • کد گوگل آنالیتیکس یا GTM        Paste-code textarea, printed in <head>
    • کد مایکروسافت کلَریتی یا Bing UET  Paste-code textarea, printed in <head>
    (No tracking code is hard-coded anywhere in the theme.)

[I] کد سفارشی (CSS/JS/HTML)           — Custom code, three separate sanitized fields
    • CSS سفارشی                      Printed as <style> at the end of <head>
    • جاوااسکریپت سفارشی               Printed as <script> in the footer
    • HTML سفارشی پاورقی               wp_kses_post-filtered HTML in the footer

[J] پاورقی                            — Footer
    • لوگوی کوچک پاورقی               Column 1 logo
    • توضیح کوتاه پاورقی              Column 1 site description
    • عنوان/نشانی پیوند افزوده ۱ … ۴  Four optional extra links in column 2
      (About / Contact / Privacy are always present)
    • متن کپی‌رایت                    "%s" is replaced by the current year
    • رنگ متن کپی‌رایت                Copyright bar text color

[K] تنظیمات تصویر                     — Images
    • اجبار نسبت ۱۶:۹                 Force 16:9 via object-fit: cover
    • کیفیت تصویر                     JPEG/WebP quality 60–95 (default 82)

[L] کارایی                            — Performance
    • بارگذاری تعویقی جاوااسکریپت      Adds defer to app.min.js
    • پیش‌بارگذاری قلم وزیر            <link rel=preload> for Regular + Bold woff2
    • حذف اسکریپت ایموجی               Removes the core emoji script
    • حذف کوئری‌استرینگ فایل‌ها        Strips ?ver= from static assets
    • پیش‌واکشی نوشته بعدی و قبلی      Prefetch adjacent posts on hover/focus


== 6. WHAT THE THEME OUTPUTS FOR SEO ==

  • <title> via add_theme_support('title-tag')
  • meta description (per post excerpt, per category description, or the default)
  • rel=canonical (core rel_canonical is removed to avoid duplicates)
  • Open Graph: locale, type, site_name, title, description, url, image
  • Twitter Cards: summary_large_image, title, description, image
  • JSON-LD WebSite + SearchAction on the front page
  • JSON-LD Article (headline, dates, author, publisher, image) on single posts
  • BreadcrumbList microdata on single, page, archive and search
  • exactly one <h1> per page, semantic HTML5 landmarks, skip link, ARIA labels

Image SEO: all images are cropped to 16:9 (haftpa-card 640×360,
haftpa-wide 1200×675) and every demo image carries keyword-rich Persian alt
text. Converting uploads to WebP (via any image-optimization plugin or your
CDN) is recommended: it saves roughly 25–35% over JPEG at equal quality.
Always write descriptive alt text and use English file names for new media.


== 7. PERFORMANCE NOTES ==

  • Exactly three front-end requests belong to the theme: one stylesheet
    (style.css or style-rtl.css), one script (app.min.js) and the local Vazir
    woff2 files. No jQuery, no CDN, no external HTTP request.
  • Core block-library / classic-theme / global-styles CSS is dequeued.
  • Critical CSS variables are inlined; the rest is minified to a single line.
  • Fonts are subsetted (Persian, no Latin), preloaded and use font-display:swap.
  • Below-the-fold images use loading="lazy" and decoding="async".
  • Animations are limited to opacity/transform transitions and are disabled
    under prefers-reduced-motion.


== 8. ACCESSIBILITY ==

  • Contrast: #222222, #3d2b1f, #5c3a21 and #8b5a2b on #ffffff all exceed the
    WCAG 2.1 AA 4.5:1 threshold.
  • Skip-to-content link, visible :focus-visible outlines, ARIA-labelled
    landmarks, aria-expanded on the search toggle, Escape closes the search
    panel and returns focus to the button.
  • Full keyboard navigation; no hamburger and no dropdown menus.


== 9. CHILD THEME ==

Create wp-content/themes/haftpa-child/style.css:

    /*
    Theme Name: HaftPa Child
    Template: haftpa-minimal-theme
    Version: 1.0.0
    */

and wp-content/themes/haftpa-child/functions.php:

    <?php
    add_action( 'wp_enqueue_scripts', function () {
        wp_enqueue_style( 'haftpa-child', get_stylesheet_uri(), array( 'haftpa-style' ), '1.0.0' );
    } );

All template parts are loaded with get_template_part() and every option is a
theme_mod, so a child theme can override any file safely.


== 10. TRANSLATION ==

Every string uses the text domain "haftpa". Place .po/.mo files in
wp-content/languages/themes/ (e.g. haftpa-fa_IR.mo) or in the theme's
/languages directory.


== 11. CREDITS & LICENSE ==

Theme code: HaftPa — GPL-2.0-or-later.
Vazir font by Saber Rastikerdar — SIL Open Font License 1.1
(https://github.com/rastikerdar/vazir-font).
All SVG/PNG placeholders were produced for this theme and are GPL-2.0-or-later.
