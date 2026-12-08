<?php
/**
 * Zen Alpine functions
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 8 Modified in v2.2.2 $
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

function alpine_cfg($key, $default = '')
{
    $name = (strpos($key, 'ALPINE_') === 0) ? $key : 'ALPINE_' . $key;
    return defined($name) ? constant($name) : $default;
}

function alpine_on($key)
{
    $v = strtolower((string)alpine_cfg($key, 'true'));
    return in_array($v, ['true', '1', 'on', 'yes'], true);
}

/**
 * Decode catalog text that may already contain HTML entities in database
 * so later zen_output_string_protected() / zen_image() escape only once.
 */
function alpine_plain(?string $string): string
{
    return html_entity_decode((string)$string, ENT_QUOTES, CHARSET);
}
/**
 * Resolve an image path to a browser URL.
 * Image Handler sets medium/large to images/medium|large/... before those files exist;
 * handle_image() (via zen_image) creates/caches them. Alpine galleries must not use the raw path.
 */
function alpine_image_src(string $src, string $alt = '', $width = '', $height = ''): string
{
    $src = trim($src);
    if ($src === '') {
        return '';
    }
    if (function_exists('handle_image')) {
        $handled = handle_image($src, $alt, $width, $height, '');
        if (is_array($handled) && !empty($handled[0])) {
            return (string)$handled[0];
        }
    }
    return $src;
}

/**
 * Include an Alpine objects/*.php fragment and return its buffered output.
 *
 * @param array<string,mixed> $vars
 */
function alpine_require_tpl(string $file, array $vars = []): string
{
    global $template, $current_page_base;
    if (!isset($template) || !is_object($template)) {
        return '';
    }
    $path = $template->get_template_dir($file, DIR_WS_TEMPLATE, $current_page_base ?? 'index', 'objects') . '/' . $file;
    if (!is_file($path)) {
        return '';
    }
    if ($vars !== []) {
        extract($vars, EXTR_SKIP);
    }
    ob_start();
    require $path;
    return (string)ob_get_clean();
}

/**
 * Normalize EZ-Pages bar link strings (core appends '" rel=... target="_blank' into href).
 *
 * @return array{href:string,new_window:bool}
 */
function alpine_ezpage_href(string $raw): array
{
    $newWindow = (strpos($raw, 'target="_blank') !== false);
    $href = $raw;
    if (($pos = strpos($raw, '"')) !== false) {
        $href = substr($raw, 0, $pos);
    }
    return ['href' => $href, 'new_window' => $newWindow];
}

/**
 * Suffix id / aria-controls / fragment targets so a mobile drawer copy stays unique.
 */
function alpine_suffix_dom_ids(string $html, string $suffix): string
{
    if ($html === '' || $suffix === '') {
        return $html;
    }
    $html = preg_replace('/\bid=(["\'])([^"\']+)\1/', 'id=$1$2' . $suffix . '$1', $html) ?? $html;
    $html = preg_replace('/\b(href|data-bs-target)=(["\'])#([^"\']+)\2/', '$1=$2#$3' . $suffix . '$2', $html) ?? $html;
    $html = preg_replace('/\baria-controls=(["\'])([^"\']+)\1/', 'aria-controls=$1$2' . $suffix . '$1', $html) ?? $html;
    return $html;
}

function alpine_banners_in_group($group)
{
    global $db;
    if ($group === '') {
        return [];
    }
    $rows = $db->Execute(
        "SELECT * FROM " . TABLE_BANNERS . " WHERE status = 1 AND banners_group = '" . zen_db_input($group) . "' ORDER BY banners_id"
    );
    $out = [];
    foreach ($rows as $row) {
        $out[] = $row;
    }
    return $out;
}

function alpine_root_categories()
{
    return alpine_categories_by_parent(0);
}

function alpine_categories_by_parent(int $parentId): array
{
    global $db;
    $lang = (int)$_SESSION['languages_id'];
    $sql = "SELECT c.categories_id AS id, cd.categories_name AS name, c.categories_image AS image
            FROM " . TABLE_CATEGORIES . " c
            JOIN " . TABLE_CATEGORIES_DESCRIPTION . " cd ON cd.categories_id = c.categories_id
            WHERE c.parent_id = " . (int)$parentId . " AND c.categories_status = 1 AND cd.language_id = " . $lang . "
            ORDER BY c.sort_order, cd.categories_name";
    $out = [];
    foreach ($db->Execute($sql) as $row) {
        $row['name'] = alpine_plain($row['name'] ?? '');
        $out[] = $row;
    }
    return $out;
}

/**
 * Home centerbox configuration keys in admin display order (SHOW_PRODUCT_INFO_MAIN_*).
 *
 * @return list<string>
 */
function alpine_home_centerbox_keys(): array
{
    global $db;
    if (!isset($db) || !defined('SQL_SHOW_PRODUCT_INFO_MAIN')) {
        return [];
    }
    $keys = [];
    foreach ($db->Execute(SQL_SHOW_PRODUCT_INFO_MAIN) as $row) {
        $key = (string)($row['configuration_key'] ?? '');
        if ($key !== '') {
            $keys[] = $key;
        }
    }
    return $keys;
}

/**
 * Whether the store currently has at least one active special / new / featured product.
 * Used by the categories sidebox extra links.
 */
function alpine_catalog_has_specials(): bool
{
    global $db;
    $r = $db->Execute("SELECT products_id FROM " . TABLE_SPECIALS . " WHERE status = 1 LIMIT 1");
    return !$r->EOF;
}

function alpine_catalog_has_new_products(): bool
{
    global $db;
    $r = $db->Execute(
        "SELECT products_id FROM " . TABLE_PRODUCTS . " p WHERE products_status = 1 " . zen_get_new_date_range() . " LIMIT 1"
    );
    return !$r->EOF;
}

function alpine_catalog_has_featured_products(): bool
{
    global $db;
    $r = $db->Execute("SELECT products_id FROM " . TABLE_FEATURED . " WHERE status = 1 LIMIT 1");
    return !$r->EOF;
}

/**
 * Replace Zen Cart GIF / CSS listing buy controls with Alpine button markup (table/row mode).
 */
function alpine_restyle_listing_cell_html(string $html): string
{
    if ($html === '') {
        return $html;
    }
    $label = defined('TEXT_ALPINE_ADD_TO_CART') ? TEXT_ALPINE_ADD_TO_CART : 'Add To Cart';
    $labelEsc = zen_output_string_protected($label);

    // Buy-now link wrapping an image (or CSS) button
    $html = preg_replace(
        '#<a([^>]*href="[^"]*action=buy_now[^"]*"[^>]*)>\s*(?:<img[^>]*>|<span[^>]*>.*?</span>)\s*</a>#is',
        '<a$1 class="btn btn-dark btn-sm text-white alpine-buy-now">' . $labelEsc . '</a>',
        $html
    ) ?? $html;

    // Qty form image / CSS submit -> text button
    $html = preg_replace(
        '#<input([^>]*type="image"[^>]*)>#i',
        '<button type="submit" class="btn btn-dark btn-sm text-white">' . $labelEsc . '</button>',
        $html
    ) ?? $html;
    $html = preg_replace(
        '#<input([^>]*type="submit"[^>]*)>#i',
        '<button type="submit" class="btn btn-dark btn-sm text-white">' . $labelEsc . '</button>',
        $html
    ) ?? $html;

    // Standalone listingBuyNowButton class leftovers
    $html = preg_replace(
        '#class="([^"]*)\blistingBuyNowButton\b([^"]*)"#i',
        'class="$1btn btn-dark btn-sm text-white alpine-buy-now$2"',
        $html
    ) ?? $html;

    return $html;
}

/**
 * Listing / card ATC markup respecting PRODUCT_LISTING_MULTIPLE_ADD_TO_CART and PRODUCT_LIST_PRICE_BUY_NOW.
 *
 * @param array<string,mixed> $record
 */
function alpine_listing_buy_button(array $record): string
{
    $id = (int)($record['products_id'] ?? 0);
    if ($id < 1) {
        return '';
    }
    $href = zen_href_link(zen_get_info_page($id), 'products_id=' . $id);
    $alpine_buy = [
        'id' => $id,
        'href' => $href,
        'more_label' => MORE_INFO_TEXT,
        'mode' => 'more',
        'buy_link' => '',
        'qty' => 1,
        'form_action' => '',
    ];
    if (zen_requires_attribute_selection($id) || (string)PRODUCT_LIST_PRICE_BUY_NOW === '0') {
        return alpine_require_tpl('tpl_alpine_listing_buy_button.php', compact('alpine_buy'));
    }
    $qtyStatus = (int)($record['products_qty_box_status'] ?? 1);
    $allow = zen_get_products_allow_add_to_cart($id) !== 'N';
    $call = (int)($record['product_is_call'] ?? 0) === 1;
    $stock = (float)($record['products_quantity'] ?? 0);
    $inStockOk = ($stock > 0 || (defined('SHOW_PRODUCTS_SOLD_OUT_IMAGE') && (string)SHOW_PRODUCTS_SOLD_OUT_IMAGE === '0'));
    if (!$allow || $call || !$inStockOk) {
        return alpine_require_tpl('tpl_alpine_listing_buy_button.php', compact('alpine_buy'));
    }
    $buyLink = zen_href_link($_GET['main_page'] ?? FILENAME_DEFAULT, zen_get_all_get_params(['action']) . 'action=buy_now&products_id=' . $id);
    $alpine_buy['buy_link'] = $buyLink;
    $alpine_buy['mode'] = 'buy';

    if ((string)PRODUCT_LISTING_MULTIPLE_ADD_TO_CART !== '0') {
        if ($qtyStatus === 0) {
            return alpine_require_tpl('tpl_alpine_listing_buy_button.php', compact('alpine_buy'));
        }
        $alpine_buy['mode'] = 'multi_qty';
        return alpine_require_tpl('tpl_alpine_listing_buy_button.php', compact('alpine_buy'));
    }
    if ((string)PRODUCT_LIST_PRICE_BUY_NOW === '2' && $qtyStatus !== 0) {
        $alpine_buy['mode'] = 'qty_form';
        $alpine_buy['qty'] = (int)zen_get_buy_now_qty($id);
        $alpine_buy['form_action'] = zen_href_link($_GET['main_page'] ?? FILENAME_DEFAULT, zen_get_all_get_params(['action']) . 'action=add_product&products_id=' . $id);
        return alpine_require_tpl('tpl_alpine_listing_buy_button.php', compact('alpine_buy'));
    }
    return alpine_require_tpl('tpl_alpine_listing_buy_button.php', compact('alpine_buy'));
}

/**
 * Centerbox card action - never uses qty fields (centerboxes are outside listing forms).
 * Admin: ALPINE_CENTERBOX_BUTTON = off | buy_now | more_info
 * buy_now falls back to more_info when attributes are required.
 *
 * @param array<string,mixed> $record
 */
function alpine_centerbox_buy_button(array $record): string
{
    $mode = strtolower(str_replace([' ', '-'], '_', (string)alpine_cfg('CENTERBOX_BUTTON', 'buy_now')));
    if (in_array($mode, ['off', 'false', '0', 'none', ''], true)) {
        return '';
    }
    $id = (int)($record['products_id'] ?? 0);
    if ($id < 1) {
        return '';
    }
    $href = zen_href_link(zen_get_info_page($id), 'products_id=' . $id);
    $moreLabel = defined('TEXT_ALPINE_VIEW_MORE') ? TEXT_ALPINE_VIEW_MORE : MORE_INFO_TEXT;
    $alpine_buy = [
        'href' => $href,
        'more_label' => $moreLabel,
        'mode' => 'more',
        'buy_link' => '',
    ];

    if ($mode === 'more_info' || $mode === 'moreinfo') {
        return alpine_require_tpl('tpl_alpine_centerbox_buy_button.php', compact('alpine_buy'));
    }

    // buy_now (default): link buy-now, or more info when attributes are required / not buyable
    if (zen_requires_attribute_selection($id)) {
        return alpine_require_tpl('tpl_alpine_centerbox_buy_button.php', compact('alpine_buy'));
    }
    $allow = zen_get_products_allow_add_to_cart($id) !== 'N';
    $call = (int)($record['product_is_call'] ?? 0) === 1;
    $stock = (float)($record['products_quantity'] ?? 0);
    $inStockOk = ($stock > 0 || (defined('SHOW_PRODUCTS_SOLD_OUT_IMAGE') && (string)SHOW_PRODUCTS_SOLD_OUT_IMAGE === '0'));
    if (!$allow || $call || !$inStockOk) {
        return alpine_require_tpl('tpl_alpine_centerbox_buy_button.php', compact('alpine_buy'));
    }
    $alpine_buy['mode'] = 'buy';
    $alpine_buy['buy_link'] = zen_href_link($_GET['main_page'] ?? FILENAME_DEFAULT, zen_get_all_get_params(['action']) . 'action=buy_now&products_id=' . $id);
    return alpine_require_tpl('tpl_alpine_centerbox_buy_button.php', compact('alpine_buy'));
}

function alpine_featured_products($limit = 8)
{
    global $db;
    $lang = (int)$_SESSION['languages_id'];
    $sql = "SELECT p.products_id, pd.products_name, p.products_image, p.products_price, p.master_categories_id
            FROM " . TABLE_FEATURED . " f
            JOIN " . TABLE_PRODUCTS . " p ON p.products_id = f.products_id
            JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd ON pd.products_id = p.products_id AND pd.language_id = " . $lang . "
            WHERE p.products_status = 1 AND f.status = 1
            ORDER BY f.featured_date_added DESC LIMIT " . (int)$limit;
    return alpine_fetch_products($sql);
}

function alpine_special_products($limit = 8)
{
    $lang = (int)$_SESSION['languages_id'];
    $sql = "SELECT p.products_id, pd.products_name, p.products_image, p.products_price, p.master_categories_id
            FROM " . TABLE_SPECIALS . " s
            JOIN " . TABLE_PRODUCTS . " p ON p.products_id = s.products_id
            JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd ON pd.products_id = p.products_id AND pd.language_id = " . $lang . "
            WHERE p.products_status = 1 AND s.status = 1
            ORDER BY s.specials_date_added DESC LIMIT " . (int)$limit;
    return alpine_fetch_products($sql);
}

/**
 * Run a SELECT and return rows as a plain list of associative arrays.
 *
 * This is not a replacement for Product / zen_get_products_* - those still handle
 * pricing, stock, names, images, etc. Alpine home modules need a small list of
 * product ids/fields for alpine_product_card(); core centerbox modules render HTML
 * themselves and do not expose a reusable "featured/specials as array" API.
 * queryFactoryResult is Iterable, so callers can foreach either this array or a
 * raw Execute() result; this helper just materializes the list once.
 *
 * @return list<array<string,mixed>>
 */
function alpine_fetch_products($sql)
{
    global $db;
    $out = [];
    foreach ($db->Execute($sql) as $row) {
        if (isset($row['products_name'])) {
            $row['products_name'] = alpine_plain($row['products_name']);
        }
        $out[] = $row;
    }
    return $out;
}

/**
 * @param array<string,mixed> $p
 * @param array{show_buy?:bool,buy_html?:string} $opts
 */
function alpine_product_card($p, array $opts = [])
{
    $id = (int)$p['products_id'];
    // Listing/Product rows may still carry entities; normalize before protect/image alt.
    $nameRaw = alpine_plain($p['products_name'] ?? '');
    $name = zen_output_string_protected($nameRaw);
    $link = zen_href_link(zen_get_info_page($id), 'products_id=' . $id);
    $imgFile = $p['products_image'] ?? '';
    if (strpos((string)$imgFile, '<img') !== false) {
        $img = $imgFile;
    } else {
        $img = zen_image(DIR_WS_IMAGES . $imgFile, $nameRaw, IMAGE_PRODUCT_LISTING_WIDTH, IMAGE_PRODUCT_LISTING_HEIGHT, 'class="w-100 img-fluid position-relative z-index-10"');
    }
    $price = zen_get_products_display_price($id);
    $badge = '';
    $retail = (float)zen_get_products_retail_price($id);
    $now = zen_get_products_special_price($id);
    if ($now !== false && $retail > 0 && (float)$now < $retail) {
        $pct = (int)round((($retail - (float)$now) / $retail) * 100);
        if ($pct > 0) {
            $badge = '<span class="badge card-badge bg-secondary">-' . $pct . '%</span>';
        }
    }
    $showBuy = !empty($opts['show_buy']);
    $buyHtml = $opts['buy_html'] ?? '';
    if ($showBuy && $buyHtml === '') {
        $buyHtml = alpine_listing_buy_button($p);
    }
    $alpine_card = [
        'link' => $link,
        'name' => $name,
        'img' => $img,
        'price' => $price,
        'badge' => $badge,
        'show_buy' => $showBuy,
        'buy_html' => $buyHtml,
    ];
    return alpine_require_tpl('tpl_alpine_product_card.php', compact('alpine_card'));
}

/**
 * Latest approved product reviews for the home testimonials block.
 *
 * @return list<array<string,mixed>>
 */
function alpine_latest_reviews(int $limit = 3): array
{
    global $db;
    if (!isset($db) || !defined('TABLE_REVIEWS') || !defined('TABLE_REVIEWS_DESCRIPTION')) {
        return [];
    }
    $lang = (int)($_SESSION['languages_id'] ?? 1);
    $sql = "SELECT r.reviews_id, r.products_id, r.reviews_rating, r.customers_name, r.date_added,
                   rd.reviews_text, p.products_image, pd.products_name
            FROM " . TABLE_REVIEWS . " r
            JOIN " . TABLE_REVIEWS_DESCRIPTION . " rd ON rd.reviews_id = r.reviews_id AND rd.languages_id = " . $lang . "
            JOIN " . TABLE_PRODUCTS . " p ON p.products_id = r.products_id
            JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd ON pd.products_id = p.products_id AND pd.language_id = " . $lang . "
            WHERE r.status = 1 AND p.products_status = 1
            ORDER BY r.date_added DESC
            LIMIT " . (int)$limit;
    return alpine_fetch_products($sql);
}

/**
 * @return array{count:int,average:float}
 */
function alpine_reviews_stats(): array
{
    global $db;
    $out = ['count' => 0, 'average' => 0.0];
    if (!isset($db) || !defined('TABLE_REVIEWS')) {
        return $out;
    }
    $r = $db->Execute(
        "SELECT COUNT(*) AS cnt, AVG(reviews_rating) AS avg_rating
         FROM " . TABLE_REVIEWS . "
         WHERE status = 1"
    );
    if (!$r->EOF) {
        $out['count'] = (int)$r->fields['cnt'];
        $out['average'] = round((float)$r->fields['avg_rating'], 2);
    }
    return $out;
}

/**
 * Payment icons selected in admin.
 *
 * @return list<array{key:string,label:string,src:string}>
 */
function alpine_payment_icons(): array
{
    $raw = (string)alpine_cfg('PAYMENT_ICONS', 'visa, mastercard, paypal, american-express');
    $raw = str_replace('--none--', '', $raw);
    $keys = array_filter(array_map(static function ($v) {
        return strtolower(trim((string)$v));
    }, preg_split('/\s*,\s*/', $raw) ?: []));
    $labels = [
        'visa' => 'Visa',
        'mastercard' => 'Mastercard',
        'american-express' => 'American Express',
        'paypal' => 'PayPal',
        'maestro' => 'Maestro',
        'apple-pay' => 'Apple Pay',
        'google-pay' => 'Google Pay',
        'klarna' => 'Klarna',
        'alipay' => 'Alipay',
        'bitcoin' => 'Bitcoin',
        'diners-club' => 'Diners Club',
        'ideal' => 'iDEAL',
        'giropay' => 'Giropay',
        'girocard' => 'Girocard',
        'przelewy24' => 'Przelewy24',
        'vpay' => 'V Pay',
        'ethereum' => 'Ethereum',
        'ripple' => 'Ripple',
    ];
    $out = [];
    foreach ($keys as $key) {
        $file = 'svgs/' . $key . '.svg';
        $fs = DIR_FS_CATALOG . DIR_WS_TEMPLATE . $file;
        if (!is_file($fs)) {
            continue;
        }
        $out[] = [
            'key' => $key,
            'label' => $labels[$key] ?? $key,
            'src' => DIR_WS_TEMPLATE . $file,
        ];
    }
    return $out;
}

/**
 * listing pagination: Prev | 1 2 3 | Next
 *
 * @param object $split splitPageResults
 * @param array{class?:string,aria?:string} $opts
 */
function alpine_page_links($split, array $opts = [])
{
    if (!is_object($split) || (int)$split->number_of_pages <= 1) {
        return '';
    }
    $current = (int)$split->current_page_number;
    $pages = (int)$split->number_of_pages;
    $params = zen_get_all_get_params(['page', 'info', 'x', 'y', 'main_page']);
    $link = static function ($page) use ($params) {
        $extra = ($page > 1) ? 'page=' . (int)$page : '';
        return zen_href_link($_GET['main_page'], $params . $extra);
    };
    $start = max(1, $current - 2);
    $end = min($pages, $start + 4);
    $start = max(1, $end - 4);
    $pageUrls = [];
    for ($i = $start; $i <= $end; $i++) {
        $pageUrls[$i] = $link($i);
    }
    $alpine_pager = [
        'nav_class' => $opts['class'] ?? 'border-top mt-5 pt-5 d-flex justify-content-between align-items-center flex-wrap gap-3 alpine-listing-pagination',
        'aria' => $opts['aria'] ?? TEXT_ALPINE_PAGINATION,
        'current' => $current,
        'pages' => $pages,
        'prev_url' => ($current > 1) ? $link($current - 1) : '',
        'next_url' => ($current < $pages) ? $link($current + 1) : '',
        'page_urls' => $pageUrls,
    ];
    return alpine_require_tpl('tpl_alpine_page_links.php', compact('alpine_pager'));
}


function alpine_newsletter_double_optin_enabled(): bool
{
    return alpine_on('NEWSLETTER_DOUBLE_OPTIN');
}

/**
 * Mirror subscription state onto matching customer accounts.
 */
function alpine_newsletter_sync_customer_flag(string $email, bool $subscribed = true): void
{
    global $db;
    $email = trim($email);
    if ($email === '' || !zen_validate_email($email)) {
        return;
    }
    $db->Execute(
        "UPDATE " . TABLE_CUSTOMERS . "
         SET customers_newsletter = " . ($subscribed ? '1' : '0') . "
         WHERE LOWER(customers_email_address) = '" . zen_db_input(strtolower($email)) . "'"
    );
}

/**
 * Send double-opt-in confirmation email with token link.
 */
function alpine_newsletter_send_confirm_email(string $email, string $token): bool
{
    $confirmUrl = zen_href_link(
        FILENAME_DEFAULT,
        'action=alpine_confirm_subscribe&token=' . rawurlencode($token),
        'SSL'
    );
    $subject = sprintf(EMAIL_ALPINE_NEWSLETTER_CONFIRM_SUBJECT, STORE_NAME);
    $safeUrl = zen_output_string_protected($confirmUrl);

    $html = [
        'EMAIL_SUBJECT' => $subject,
        'EMAIL_MESSAGE_HTML' =>
            '<p>' . EMAIL_ALPINE_NEWSLETTER_CONFIRM_INTRO . '</p>' .
            '<p><a href="' . $safeUrl . '" class="btn">' . EMAIL_ALPINE_NEWSLETTER_CONFIRM_BUTTON . '</a></p>' .
            '<p class="text-muted" style="font-size:13px;">' . EMAIL_ALPINE_NEWSLETTER_CONFIRM_IGNORE . '</p>' .
            '<p class="text-muted" style="font-size:12px;word-break:break-all;">' . $safeUrl . '</p>',
        'CONFIRM_URL' => $confirmUrl,
        'CONFIRM_BUTTON' => EMAIL_ALPINE_NEWSLETTER_CONFIRM_BUTTON,
        'CONFIRM_INTRO' => EMAIL_ALPINE_NEWSLETTER_CONFIRM_INTRO,
        'CONFIRM_IGNORE' => EMAIL_ALPINE_NEWSLETTER_CONFIRM_IGNORE,
    ];
    $text =
        EMAIL_ALPINE_NEWSLETTER_CONFIRM_INTRO . "\n\n" .
        EMAIL_ALPINE_NEWSLETTER_CONFIRM_BUTTON . ":\n" . $confirmUrl . "\n\n" .
        EMAIL_ALPINE_NEWSLETTER_CONFIRM_IGNORE . "\n";

    return (bool)zen_mail(
        $email,
        $email,
        $subject,
        $text,
        STORE_NAME,
        EMAIL_FROM,
        $html,
        'alpine_newsletter_confirm'
    );
}

