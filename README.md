# Alpine Template for Zen Cart

**Version:** 1.0.1  
**Platform:** Zen Cart 2.2.2 (Zen Cart 2.x)  
**Architecture:** Bootstrap 5 storefront template + admin auto-installer  

> **Disclaimer:** Please note that this template is installed and used at your own risk. If you are unsure of how to complete the installation procedure documented below, please seek support in the official Forum section (keep in mind Forums are public and work on voluntary basis) or contact me for paid assistance. ZenExpert takes no responsibility for problems related to the installation or use of this template.

Alpine is a modern Bootstrap 5 storefront template for Zen Cart, ported from Pixel Rocket's free Alpine HTML ecommerce theme. It ships with catalog, account, cart, and checkout templates, a header mini-cart, homepage modules driven by Banner Manager, a footer newsletter with optional double opt-in, and a dedicated **Tools → Alpine Template** control panel. Upload the files, log into Admin once, select Alpine as the active template, and configure appearance from the Tools menu — no core file edits required.

## Table of Contents
- [Installation](#installation)
- [Enabling the Template](#enabling-the-template)
- [Admin Control Panel](#admin-control-panel)
  - [General](#general)
  - [Header](#header)
  - [Homepage](#homepage)
  - [Shop](#shop)
  - [Footer](#footer)
  - [Newsletter](#newsletter)
  - [Version](#version)
- [Features & Usage](#features--usage)
  - [Homepage Modules](#homepage-modules)
  - [Banner Manager Groups](#banner-manager-groups)
  - [Header, Search & Cart Offcanvas](#header-search--cart-offcanvas)
  - [Product Pages & Listings](#product-pages--listings)
  - [Cart & Checkout](#cart--checkout)
  - [Footer Newsletter](#footer-newsletter)
  - [Footer, Socials & Payment Icons](#footer-socials--payment-icons)
- [Customization](#customization)
- [Common Issues](#common-issues)
- [Sources and Credits](#sources-and-credits)
- [Support](#support)
- [Contributing](#contributing)
- [License](#license)

## Installation

Alpine is a classic Zen Cart template drop-in (not an encapsulated `zc_plugins` plugin). An admin auto-installer registers the Tools menu entry and creates configuration keys, layout-box rows, and the newsletter table on first admin login. Uploading over an older Alpine install upgrades the schema automatically (e.g. 1.0.0 → 1.0.1 newsletter double-opt-in columns and settings).

1. Backup your database and files.
2. Upload the package into your store, preserving paths:
   - Merge `includes/` into your catalog `includes/` directory.
   - Merge `email/` into your catalog `email/` directory (confirmation email template).
   - Merge the contents of `YOUR_ADMIN/` into your **renamed** admin directory (whatever you named it during Zen Cart install).
3. Log into Zen Cart Admin. The installer runs automatically and adds **Tools → Alpine Template**.
4. Go to **Tools → Template Selection** and select **Alpine**.
5. Open **Tools → Alpine Template** and configure colors, modules, newsletter, and icons.
6. Create Banner Manager groups for the homepage slideshow, promo banners, and Instagram gallery (see below).

> Settings live under **Tools → Alpine Template** only. The installer creates a Configuration group named "Alpine Template" but keeps it hidden so you do not manage these keys from Configuration.

## Enabling the Template

1. Admin login (triggers schema install / upgrade).
2. **Tools → Template Selection** → Alpine.
3. **Tools → Alpine Template** → set primary color, homepage modules, payment icons, social URLs.
4. **Tools → Banner Manager** → add banners to groups `alpine_slides`, `alpine_banners`, and `alpine_insta` (names are configurable).
5. Optionally create define pages `define_productinfo_delivery.php` and `define_productinfo_returns.php` for product Delivery / Returns tabs.
6. Assign Featured / Specials products as usual; adjust Layout Boxes for the `alpine` template if you use shop filters.

## Admin Control Panel

All Alpine-specific options are edited at **Tools → Alpine Template** (*Alpine Template Control*). Changes are saved with CSRF protection and take effect on the next catalog page load.

### General
*   **Primary Color:** Accent color (default `#fc6229`). Applied as CSS variables `--alpine-primary` / `--bs-orange` for buttons, cart badge, and other accents.
*   **Phone / Address:** Footer contact details (defaults from store telephone / address when installed).
*   **Payment Icons:** Multi-select of footer SVG marks (Visa, Mastercard, PayPal, Amex, Apple Pay, Google Pay, Klarna, crypto options, and more).

### Header
*   **Header Search:** Search icon opens a full-page search overlay.
*   **Cart Offcanvas:** Bootstrap offcanvas mini-cart in the header (items, remove, subtotal, View cart / Checkout).
*   **Social URLs:** Facebook, Instagram, X, Pinterest, YouTube. Full `https://` URLs; blank hides that icon. Used mainly by the footer social bar and Instagram profile link.

### Homepage
*   **Side Columns on Home:** Off by default for a full-bleed marketing home.
*   **Slideshow:** Enable/disable, banner group name, layout (`hero` under transparent navbar vs `below` header), width (`full` / `boxed`), prev/next controls, and pagination dots.
*   **Featured Products / Specials / Home Reviews:** Toggle Alpine's home blocks (when on, matching core home centerboxes are skipped to avoid duplicates).
*   **Banner Group:** Promo strip banners (image = background, HTML text = copy, URL = "View More").
*   **Instagram Feed:** Footer gallery from a banner group, plus optional Instagram handle (username without `@`).

### Shop
*   **Shop Filters:** Category/search listings use Layout Boxes left/right columns; on mobile they appear in a Filters offcanvas.
*   **Product Listing Width:** `full` (`container-fluid`) or `boxed`.
*   **Centerbox Button:** `off`, `buy_now`, or `more_info` for home/new/featured/specials cards. Never shows a quantity field; buy-now falls back to more info when attributes are required.
*   **Disable Columns On:** Comma-separated `main_page` values that force a single-column layout (product info, cart, checkout, account, contact, etc. by default).
*   **Product Tabs:** Description, Reviews, Delivery, Returns.
*   **Product Share:** Facebook / X / Pinterest share links on the product page.

### Footer
*   **Footer Social:** Show or hide the social icon bar (icons still need URLs under Header).

### Newsletter
*   **Footer Newsletter:** Show or hide the footer signup form.
*   **Newsletter Double Opt-In:** When enabled (default), new signups stay *Pending* until the visitor confirms via email link. Recommended for GDPR / anti-spam compliance. When disabled, signups are marked *Confirmed* immediately.
*   **Subscribers list:** Table of emails with status (Pending / Confirmed), date added, date confirmed, and a Remove action.

### Version
Read-only installed version, about text, and links to the ZenExpert template page and changelog.

## Features & Usage

### Homepage Modules
The home page (`tpl_index_default.php`) renders Alpine modules in a fixed order, then any remaining Zen Cart centerboxes from Layout Settings:

1. Slideshow (Banner Manager)
2. Featured products (Swiper carousel + product cards)
3. Promo banners
4. Specials (Swiper)
5. Customer reviews (latest approved reviews + aggregate stats)

Instagram tiles render in the footer when enabled. AOS fade animations and Swiper carousels are included in the theme bundles.

### Banner Manager Groups
Zen Cart limits `banners_group` to **15 characters**. Defaults:

| Purpose | Default group | Notes |
|--------|---------------|-------|
| Home slideshow | `alpine_slides` | Hero or below-header; HTML `<h1>` is demoted to `<h2>` for a single page H1 |
| Promo strip | `alpine_banners` | Image background, HTML text, URL for View More |
| Instagram gallery | `alpine_insta` | Footer; 5+ banners use a hero + grid layout |
| Category megamenu | `megamenu_{id}` | Optional; e.g. `megamenu_3` for category ID 3 (root categories with more than 6 children use a megamenu) |

### Header, Search & Cart Offcanvas
*   Logo from `HEADER_LOGO_IMAGE`, or an SVG mark plus store name.
*   Root-category navbar with dropdowns; megamenu for large trees; Sale Items link; EZ-Pages header bar folded into an Information dropdown.
*   Transparent dark navbar on home when slideshow layout is `hero`.
*   Search overlay, account dropdown, mobile hamburger, and optional offcanvas cart.
*   Developers can hook `NOTIFY_ALPINE_CART_OFFCANVAS_BEFORE_FOOTER` to inject extras into the mini-cart footer.

### Product Pages & Listings
*   Product cards with image, title, price, optional sale badge, and optional add-to-cart.
*   Product info: vertical Swiper thumbnails, lightbox, quantity stepper, chunky add-to-cart, sold-out / call-for-price via Zen Cart's buy-now helpers.
*   Tabs for Details, Reviews, Delivery, and Returns (Delivery/Returns content from language define pages).
*   Listing filters from Layout Boxes; mobile Filters drawer clones column HTML with unique DOM IDs.
*   Pagination via Alpine page-link markup.

### Cart & Checkout
Custom templates cover shopping cart, shipping, payment, confirmation, and success, plus login, create account, account history, address book, contact, and search. Checkout uses a two-column layout with a sticky Order Summary module.

### Footer Newsletter
Footer signup is handled by the auto-loaded observer `includes/classes/observers/auto.alpine_newsletter.php` (no core edits).

*   Form posts to `action=alpine_subscribe` with CSRF token + email.
*   Addresses are stored in `{prefix}alpine_newsletter` (`pending` or `confirmed`, optional confirm token, timestamps).
*   **Double opt-in on:** inserts/updates as pending, emails a confirmation link (`action=alpine_confirm_subscribe&token=…`) using `email/email_template_alpine_newsletter_confirm.html`, then marks confirmed when the link is used.
*   **Double opt-in off:** marks confirmed immediately.
*   On successful confirm (or immediate subscribe), matching rows in `customers` get `customers_newsletter = 1` for that email address.
*   Already-confirmed emails show an “already subscribed” message; invalid tokens show an error message.

Manage subscribers and the double-opt-in toggle under **Tools → Alpine Template → Newsletter**.

### Footer, Socials & Payment Icons
*   Social bar, Instagram gallery, support / delivery / returns infobar.
*   Shop links (root categories + New Arrivals), Company (EZ-Pages footer bar), Customer links.
*   Newsletter form (when enabled), address/phone, copyright, and selected payment SVGs from `includes/templates/alpine/svgs/`.

## Customization

### CSS
Load order: `libs.bundle.css` → `theme.bundle.css` → `alpine-icons.css` → inline primary-color variables → Zen Cart style discovery (`stylesheet.css`, page/language sheets, etc.). Prefer edits in `css/stylesheet.css` or a `site_specific_styles.php` override rather than rebuilding the Pixel Rocket bundles.

### JavaScript
*   jQuery 3.7.1 from CDN (falls back to `template_default` local copy).
*   End of body: `vendor.bundle.js`, `theme.bundle.js`.
*   Alpine behaviors in `jscript/jscript_template.php` (search overlay, qty stepper, lightbox, megamenu width).

### Language
Storefront strings: `includes/languages/english/extra_definitions/lang.alpine.php`.  
Admin UI: `YOUR_ADMIN/includes/languages/english/lang.alpine_control.php`.

### Template overrides
Standard Zen Cart pattern: copy files under `includes/templates/alpine/`, or use language/html_includes define pages. Shared fragments live in `objects/` and are loaded via `alpine_require_tpl()`.

## Common Issues
*   **Slideshow / banners empty:** Create banners in Banner Manager using the exact group name configured under Homepage (default `alpine_slides` / `alpine_banners`). Group names must be ≤ 15 characters.
*   **Wrong admin folder:** Files under `YOUR_ADMIN/` must land in your real admin directory name, not a folder literally named `YOUR_ADMIN`.
*   **Delivery / Returns tabs empty:** Create `define_productinfo_delivery.php` and `define_productinfo_returns.php` under the language `html_includes` path.
*   **Side columns missing on listings:** Enable Shop Filters and ensure Layout Boxes are assigned for the `alpine` template.
*   **Confirmation email not arriving:** Ensure store email transport works, that `email/email_template_alpine_newsletter_confirm.html` was uploaded, and that Double Opt-In is enabled under the Newsletter tab. Check spam folders for the confirm message.
*   **Upgrade from 1.0.0:** Log into Admin after uploading 1.0.1 files so the installer can add newsletter columns and the double-opt-in setting.

## Sources and Credits
* Storefront design/CSS/JS theme assets are derived from Pixel Rocket's free **Alpine** Bootstrap 5 HTML ecommerce template (MIT). See `includes/templates/alpine/NOTICE` for the full MIT notice and upstream links.
* Bootstrap Icons (subset): `fonts/BOOTSTRAP-ICONS-LICENSE.txt`.
* Bundled / referenced libraries include Swiper, AOS, SimpleBar, Bootstrap 5 behaviors (via theme/vendor bundles), jQuery, Google Fonts (Barlow), and payment brand SVGs for display only.

If you find this template useful, [please consider donating via PayPal](https://zenexpert.com/shop/donations/donation) to ensure it is supported and improved ($10-$30 recommended).

## Support
This template comes with limited support. There is an official support thread on the public Forum, but keep in mind that support is on voluntary basis so you might have to wait a while before your question gets answered.

Please note that I don't provide support for this template via email for free. Any private support is considered commercial work and will be billed at my standard hourly rate.

Stay up-to-date: you can always find the most recent version [here](https://zenexpert.com/zen-alpine-template).

Built and tested against Zen Cart 2.2.2; earlier 2.x releases may work but are untested. Future Zen Cart compatibility is not guaranteed, but I'll do my best to keep it current.

## Contributing
Found a bug? Feel free to submit an issue or pull request.

## License
Zen Cart PHP template and admin code: GPL.  
Theme CSS/JS assets derived from Pixel Rocket Alpine: MIT (see `NOTICE`). Keep that notice when redistributing.
