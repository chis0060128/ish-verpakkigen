# ISH Verpakkingen – WordPress + WooCommerce theme

Custom, lightweight theme for **ish-verpakkingen.be** (horeca disposable packaging, Belgium).
No page builder, no template, no CSS framework: one CSS file (~35 KB), one deferred JS file (~20 KB), self-hosted fonts.

---

## What the theme does

| Area | What you get |
|---|---|
| **Homepage** | Banner slider (up to 3 banners in red/green/cream with cut-out product photos or a full background photo, round discount badge), 2 promo tiles that show the lowest category price, selling-points strip, **Shop by business** tiles, popular products with category tabs, logo-print and business-account promos, **best price guarantee** block with rotating seal, category tiles, help + payment logos, SEO text. Every block can be switched on/off and edited in the Customizer. |
| **Mega menu** | Two menus: *All categories* (category list with icons, sub-categories or products with photos, size chips such as 8 oz / 12 oz, and a **seasonal promo card** with 2 product photos and badge) and *Shop by business* (coloured sector tiles). Each category can have its own promo; otherwise the general promo from the Customizer is used. Change them per sales season without touching code. |
| **Shop by business** | New product taxonomy *Business types* (restaurant, koffiebar, frituur, pizzeria, bakkerij, traiteur, beenhouwerij, foodtruck). Each has an icon and tile colour and its own SEO page at `/sector/<name>/` with a coloured header and filters. |
| **Category pages** | SEO heading (H1), intro, sub-category chips with photos, **left-hand filters built from the attributes used in that category** (cups get Volume/Material, pizza boxes get Size, …), stock and price filters, active-filter chips, sorting, SEO buying guide and FAQ below the grid. |
| **Product cards** | Badge, photo, stock, pieces per box, size chips, **yellow price box** (excl. or incl. btw, the other one below) and a one-click AJAX add-to-cart button for the chosen size. |
| **Product page** | Size buttons (instead of dropdowns), live **volume discount table** (price per box and per piece, highlights your tier, shows total and savings), delivery/trust list, specifications, FAQ tab with FAQ schema, related products. |
| **Volume discount** | Tiers like `5:4, 10:8, 25:12` (4 % from 5 boxes …). Shop-wide default in the Customizer, override or switch off per product. Applied in the cart price, so it works with taxes, coupons, Mollie, emails and invoices. |
| **Btw switch** | Header toggle *Excl. btw / Incl. btw*. Instant, remembered in a cookie, cache-safe (works with LiteSpeed Cache on Hostinger). Cart and checkout follow the choice. |
| **B2B checkout** | "I order as: Business / Private person", company name and VAT number (required for business), format check, optional **EU VIES check**, optional **reverse charge** for valid EU VAT numbers outside Belgium. VAT number appears on the order, emails, invoices (address block) and account. |
| **Delivery** | Shipping method *ISH delivery*: fixed cost, free from a minimum. Both amounts live in the Customizer, so top bar, cart progress bar and real shipping cost always match. |
| **Languages** | Built in, no plugin: Dutch at `/`, French at `/fr/`, English at `/en/` (`inc/lang.php`). Language switch in the top bar, hreflang + `x-default`, FR/EN fields on products, pages, categories, sectors and attributes. Theme strings in `languages/*.mo`. If WPML or Polylang is ever installed, the theme hands over to it. |
| **SEO** | hreflang (from WPML/Polylang, the theme adds `x-default`), Organization + WebSite search schema, Product schema with brand/shipping/returns, FAQPage schema, breadcrumbs, `noindex` on filtered URLs, meta description/Open Graph fallback when no SEO plugin is active, clean heading structure. |
| **Admin helpers** | *Appearance > ISH setup*: status check plus one-click buttons to create business types, the info and legal pages (Dutch drafts), menus, and to switch cart/checkout to the classic version. |

---

## 1. Plugins

Required

- **WooCommerce**
- **Mollie Payments for WooCommerce** (Bancontact, cards, KBC/CBC, Belfius, iDEAL, bank transfer)

Recommended

- SEO: **Rank Math** (free) or **Yoast SEO**. The theme detects them and leaves titles/meta to them.
- Cache: **LiteSpeed Cache** (already on Hostinger).
- Invoices: **PDF Invoices & Packing Slips for WooCommerce** (shows the VAT number in the billing address).
- Forms: **Contact Form 7** or **WPForms Lite** for the contact and logo-print request pages.
- Newsletter (optional): **MailPoet**; paste its form shortcode in the Customizer.

Not needed: page builders (Elementor etc.), extra tiered-pricing, VAT or filter plugins.

---

## 2. Install on Hostinger with Git deploy

### 2.1 WordPress and WooCommerce

1. hPanel > **Websites** > your site. If WordPress is not installed yet: *Auto Installer > WordPress*.
   If you keep the **current** ish-verpakkingen.be install (recommended: keeps products, customers and Google rankings), skip this and continue on that site. Make a backup first (*hPanel > Backups*).
2. Install and activate **WooCommerce**. In *WooCommerce > Settings*:
   - General: store address in Belgium, currency **Euro (€)**.
   - Tax: enable taxes, **Prices entered exclusive of tax**, *Display prices in the shop: excluding tax*, standard rate **21 %** for country **BE**.
3. Settings > Permalinks: *Post name*.

### 2.2 Connect the theme through Git

1. hPanel > **Websites** > *Manage site* > **Advanced > Git**.
2. Click **Connect with GitHub**, authorise Hostinger and give it access to the repository `chis0060128/ish-verpakkigen`.
3. Choose the repository and confirm:
   - **Branch:** `main`
   - **Source directory:** `./`
   - **Root directory:** `public_html/wp-content/themes/ish-verpakkingen`
     (adjust `public_html` if the site lives in a sub-folder; the folder should not exist yet or be empty).
4. Click **Deploy**. After this first deploy every push to `main` redeploys automatically (switch it under *Auto-deployment* in the Git overview, or press *Redeploy*).
5. WordPress > **Appearance > Themes** > activate **ISH Verpakkingen**.

> Keep the folder name `ish-verpakkingen`. WordPress stores the theme settings under that name; renaming the folder later means the Customizer starts empty.

### 2.3 First-time setup (10 minutes)

1. **Appearance > ISH setup**
   - *Create default business types*
   - *Create info and legal pages* (Dutch drafts, including *Prijsgarantie* and *Shop per sector*; legal texts must be checked by a Belgian lawyer)
   - *Create and assign menus*
   - *Switch cart and checkout to classic* (the VAT-number fields need the classic checkout)
   - Check that all status lines are green.
2. **Appearance > Customize > ISH Verpakkingen**
   - *Prices, delivery & discounts*: free-delivery minimum, delivery cost, delivery promise, volume discount tiers, default excl./incl. btw, VIES check, reverse charge (only after your accountant agrees).
   - *Company & contact details*: phone, email, address, VAT number, social links.
   - *Top bar*, *Mega menu promo*, *Homepage* sections and banners, *Footer*.
   - *Site Identity*: upload the logo (the ISH logo is used until you do).
3. **WooCommerce > Settings > Shipping** > zone *Belgium* > **Add shipping method > ISH delivery**. Remove other flat-rate/free-shipping methods in that zone.
4. **Mollie**: enter your live API key, enable Bancontact and the other methods.
5. **Products > Attributes**: create the attributes you want as filters, e.g. *Volume*, *Maat*, *Diameter*, *Materiaal*, *Kleur*. Add terms (8 oz, 12 oz, 32 cm …).
6. **Products > Categories**: per category set the image, description (intro), and in the ISH fields the SEO heading, SEO text, FAQ and optional mega menu promo. **Products > Business types**: pick an icon and tile colour per sector (defaults are set by ISH setup); an image is optional.
7. **Products from the current site**: install this theme on the existing WordPress (keeps products, URLs and Google ranking), or on the old site use *Products > Export* (CSV) and on the new site *Products > Import*.

---

## 3. Product data – how to fill a product

| Field | Where | Used for |
|---|---|---|
| Sizes | *Product data: Variable product* > Attributes (tick *Used for variations*) > Variations | Size buttons on the product page, size picker on cards |
| Price | Per variation, **excl. btw** | Everything; incl. btw is calculated |
| Pieces per box | *General* tab (and per variation) | Cards, product page, price per piece |
| Badge | *General* tab | Label on the photo (Bestseller, Nieuw …) |
| Volume discount | *General* tab: override or *No volume discount* | Tier table and cart price |
| FAQ | *General* tab, one per line `Vraag | Antwoord` | FAQ tab + Google FAQ schema |
| Attributes | *Attributes* tab (global attributes) | Left-hand filters |
| Business types | Right sidebar *Business types* | Shop by business pages and filter |
| Featured ★ | Products list, star column | Homepage *Popular products* |

---

## 4. Translations (NL / FR / EN)

Built into the theme (`inc/lang.php`), no plugin:

- Dutch has no prefix, French lives under `/fr/`, English under `/en/`. Links, cart and checkout stay in the chosen language.
- WordPress/WooCommerce strings: install the French language pack once (Settings > General > Site language Français (Belgique), save, switch back to Nederlands (België), then Dashboard > Updates > Update translations). English needs nothing.
- Products, pages and posts: box **Vertalingen (FR / EN)** on the edit screen. Categories, sectors and attribute values: FR/EN fields on the term edit screen. Empty = Dutch text.
- Customizer texts: section **Vertalingen (FR / EN)** in the ISH Verpakkingen panel.
- *Appearance > ISH setup > Fill in French and English texts* fills empty fields from `languages/content-i18n.json`.
- hreflang `nl-BE`, `fr-BE`, `en` and `x-default` are printed on every page.

Theme strings: `languages/ish.pot`. Dutch (`nl_BE`, `nl_NL`) and French (`fr_BE`, `fr_FR`) are included. Edit with Poedit or the Loco Translate plugin.

---

## 5. Day-to-day

- **New sales season**: change banners (Customize > Homepage: banner 1–3), the mega menu promo, and per-category promo images. No code.
- **Change delivery minimum or cost**: Customize > Prices, delivery & discounts. The shipping method, top bar and cart bar update together.
- **Orders, stock, products**: WooCommerce app on the phone works as usual.

---

## 6. For developers

```
style.css               theme header only
functions.php           loads inc/
inc/helpers.php         settings defaults, ish_mod()/ish_t(), icons, tier parser, languages
inc/lang.php            built-in NL/FR/EN: /fr/ /en/ URLs, locale switch, FR/EN fields, hreflang
inc/setup.php           supports, menus, image sizes, head cleanup, logo
inc/customizer.php      all Customizer settings (spec-driven)
inc/assets.php          CSS/JS, font preload, inline btw class script
inc/i18n.php            Polylang/WPML string registration
inc/term-meta.php       category/sector fields (SEO H1, SEO text, FAQ, mega promo, image)
inc/seo.php             robots, x-default hreflang, meta/OG fallback, canonical
inc/schema.php          JSON-LD
inc/woocommerce.php     wrappers, cards, product page layout, header cart, free-delivery bar
inc/product-fields.php  pieces per box, badge, tier override, FAQ
inc/tiered-pricing.php  volume discount in cart + product tier table
inc/vat-display.php     excl./incl. btw price output + toggle
inc/b2b-checkout.php    business fields, VAT validation, VIES, reverse charge
inc/filters.php         attribute filters sidebar
inc/shipping.php        "ISH delivery" shipping method
inc/sectors.php         Business types taxonomy
inc/mega-menu.php       cached mega menu
inc/admin-setup.php     Appearance > ISH setup
woocommerce/            archive-product.php, content-product.php
template-parts/home/    homepage blocks
assets/                 css, js, fonts, img
languages/              .pot, nl/fr .po/.mo
```

- No build step: edit `assets/css/main.css` and `assets/js/main.js` directly; cache busting uses the file modification time.
- Hooks for extension: `ish_tiers` filter (change tiers per product/customer).
- Regenerate the `.pot` after adding strings (WP-CLI: `wp i18n make-pot . languages/ish.pot --domain=ish`).

---

## 7. Status and known limits

- Checked here: PHP 8.3 syntax of every file, JavaScript syntax, and unit checks of the tier, VAT-number and FAQ logic. **Not yet run on a live WordPress/WooCommerce install** – test on a staging copy (Hostinger: *WordPress > Staging*) before going live.
- The B2B fields use the classic checkout (shortcode). The block checkout is not supported yet; ISH setup switches it in one click.
- The volume discount counts boxes per product (all sizes together) by default; switch to per size in the Customizer.
- Legal pages are drafts and must be reviewed by a lawyer.
- Placeholder values to confirm: free-delivery minimum (€150), delivery cost (€12,50), discount tiers (4/8/12 %), delivery promise, address, email, VAT number.
