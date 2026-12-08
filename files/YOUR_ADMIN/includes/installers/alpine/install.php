<?php
/**
 * Alpine baseline install - configuration group/keys, layout boxes, newsletter table.
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

function alpine_installer_install_base(): void
{
    alpine_installer_install_config_keys();
    alpine_installer_install_layout_boxes();
    alpine_installer_install_newsletter_table();
}

function alpine_installer_install_config_keys(): void
{
    global $db;
    if (!isset($db) || !defined('TABLE_CONFIGURATION') || !defined('TABLE_CONFIGURATION_GROUP')) {
        return;
    }
    $gid = alpine_installer_group_id();
    if ($gid < 1) {
        return;
    }
    $sort = 1;
    $bool = "zen_cfg_select_option(array('true', 'false'),";
    $rows = [
        ['ALPINE_PRIMARY_COLOR', 'PRIMARY COLOR', '#fc6229', 'Theme accent color. Applied to orange buttons, cart badge, and other accent UI via CSS --alpine-primary.', null],
        ['ALPINE_SIDE_COLUMNS', 'SIDE COLUMNS ON HOME', 'false', 'Show layout columns on the home page.', $bool],
        ['ALPINE_SHOP_FILTERS', 'SHOP FILTERS', 'true', 'On: category/search listings use Column Left / Column Right from Layout Boxes.', $bool],
        ['ALPINE_CENTERBOX_BUTTON', 'CENTERBOX BUTTON', 'buy_now', 'Product buttons in centerboxes (new/featured/specials). off = none; buy_now = buy now link (falls back to more info when attributes are required); more_info = always link to the product page. Never shows a quantity field.', "zen_cfg_select_option(array('off', 'buy_now', 'more_info'),"],
        ['ALPINE_CART_OFFCANVAS', 'CART OFFCANVAS', 'true', 'Bootstrap offcanvas mini-cart in the header.', $bool],
        ['ALPINE_HEADER_SEARCH', 'HEADER SEARCH', 'true', 'Search icon opens the search overlay.', $bool],
        ['ALPINE_FOOTER_NEWSLETTER', 'FOOTER NEWSLETTER', 'true', 'Newsletter signup in the footer.', $bool],
        ['ALPINE_NEWSLETTER_DOUBLE_OPTIN', 'NEWSLETTER DOUBLE OPT-IN', 'true', 'Require email confirmation before a footer newsletter signup is marked subscribed. Recommended for GDPR / anti-spam compliance.', $bool],
        ['ALPINE_FOOTER_SOCIAL', 'FOOTER SOCIAL', 'true', 'Social icons in the footer.', $bool],
        ['ALPINE_SOCIAL_FACEBOOK', 'SOCIAL FACEBOOK', '', 'Full https URL. Blank hides the icon.', null],
        ['ALPINE_SOCIAL_INSTAGRAM', 'SOCIAL INSTAGRAM', '', 'Full https URL.', null],
        ['ALPINE_SOCIAL_X', 'SOCIAL X', '', 'Full https URL.', null],
        ['ALPINE_SOCIAL_PINTEREST', 'SOCIAL PINTEREST', '', 'Full https URL.', null],
        ['ALPINE_SOCIAL_YOUTUBE', 'SOCIAL YOUTUBE', '', 'Full https URL.', null],
        ['ALPINE_SLIDESHOW', 'SLIDESHOW', 'true', 'Home hero slideshow from Banner Manager.', $bool],
        ['ALPINE_SLIDESHOW_GROUP', 'SLIDESHOW GROUP', 'alpine_slides', 'Banner group for the home hero. Max 15 chars (Zen Cart banners_group limit).', null],
        ['ALPINE_SLIDESHOW_LAYOUT', 'SLIDESHOW LAYOUT', 'hero', 'hero = full-viewport under transparent header; below = under the normal header.', "zen_cfg_select_option(array('hero', 'below'),"],
        ['ALPINE_SLIDESHOW_WIDTH', 'SLIDESHOW WIDTH', 'full', 'full = edge-to-edge; boxed = constrained in a container (mainly for below-header layout).', "zen_cfg_select_option(array('full', 'boxed'),"],
        ['ALPINE_SLIDESHOW_CONTROLS', 'SLIDESHOW CONTROLS', 'true', 'Show prev/next arrow controls on the home slideshow.', $bool],
        ['ALPINE_SLIDESHOW_NAVIGATION', 'SLIDESHOW NAVIGATION', 'true', 'Show pagination dots on the home slideshow.', $bool],
        ['ALPINE_LISTING_WIDTH', 'PRODUCT LISTING WIDTH', 'full', 'full = container-fluid listing pages; boxed = centered container.', "zen_cfg_select_option(array('full', 'boxed'),"],
        ['ALPINE_FEATURED', 'FEATURED PRODUCTS', 'true', 'Featured products block on the home page.', $bool],
        ['ALPINE_SPECIALS', 'SPECIALS', 'true', 'Specials swiper on the home page.', $bool],
        ['ALPINE_BANNER_GROUP', 'BANNER GROUP', 'alpine_banners', 'Home promo banner(s) (demo hotspot-style, no hotspots). Image = background; HTML Text = left copy; URL = View More link. Max 15 chars (Zen Cart banners_group limit).', null],
        ['ALPINE_REVIEWS', 'HOME REVIEWS', 'true', 'Customer reviews block on the home page (approved product reviews).', $bool],
        ['ALPINE_INSTAGRAM', 'INSTAGRAM FEED', 'true', 'Instagram gallery in the footer (after socials).', $bool],
        ['ALPINE_INSTAGRAM_HANDLE', 'INSTAGRAM HANDLE', '', 'Username without @.', null],
        ['ALPINE_INSTAGRAM_GROUP', 'INSTAGRAM GROUP', 'alpine_insta', 'Banner group for Instagram tiles. Max 15 chars (Zen Cart banners_group limit).', null],
        ['ALPINE_PAYMENT_ICONS', 'PAYMENT ICONS', 'visa, mastercard, paypal, american-express', 'Accepted cards shown bottom-right in the footer. Select from pre-installed icons.', "zen_cfg_select_multioption(array('visa', 'mastercard', 'american-express', 'paypal', 'maestro', 'apple-pay', 'google-pay', 'klarna', 'alipay', 'bitcoin', 'diners-club', 'ideal', 'giropay', 'girocard', 'przelewy24', 'vpay', 'ethereum', 'ripple'),"],
        ['ALPINE_TAB_DESCRIPTION', 'PRODUCT TAB DESCRIPTION', 'true', 'Description tab.', $bool],
        ['ALPINE_TAB_REVIEWS', 'PRODUCT TAB REVIEWS', 'true', 'Reviews tab.', $bool],
        ['ALPINE_TAB_DELIVERY', 'PRODUCT TAB DELIVERY', 'true', 'Delivery tab. Content from Define Pages: define_productinfo_delivery.php', $bool],
        ['ALPINE_TAB_RETURNS', 'PRODUCT TAB RETURNS', 'true', 'Returns tab. Content from Define Pages: define_productinfo_returns.php', $bool],
        ['ALPINE_DISABLE_COLUMNS_PAGES', 'DISABLE COLUMNS ON', 'product_info,document_general_info,document_product_info,product_music_info,product_free_shipping_info,shopping_cart,checkout_shipping,checkout_shipping_address,checkout_payment,checkout_payment_address,checkout_confirmation,checkout_success,login,create_account,password_forgotten,account,account_edit,account_history,account_history_info,account_newsletters,account_notifications,account_password,address_book,address_book_process,contact_us', 'Comma-separated main_page values that hide both side columns.', null],
        ['ALPINE_PHONE', 'PHONE', defined('STORE_TELEPHONE') ? STORE_TELEPHONE : '', 'Phone in footer.', null],
        ['ALPINE_ADDRESS', 'ADDRESS', defined('STORE_NAME_ADDRESS') ? STORE_NAME_ADDRESS : '', 'Store address in footer/contact. Line breaks are preserved.', 'zen_cfg_textarea('],
        ['ALPINE_PRODUCT_SHARE', 'PRODUCT SHARE', 'true', 'Share links on product page.', $bool],
    ];
    foreach ($rows as $row) {
        [$key, $title, $value, $desc, $set] = $row;
        alpine_installer_insert_key($key, $title, $value, $desc, $set, $sort++, $gid);
    }
}

function alpine_installer_install_layout_boxes(): void
{
    global $db;
    if (!isset($db) || !defined('TABLE_LAYOUT_BOXES')) {
        return;
    }
    $mine = $db->Execute("SELECT COUNT(*) AS n FROM " . TABLE_LAYOUT_BOXES . " WHERE layout_template = 'alpine'");
    if ((int)$mine->fields['n'] > 0) {
        return;
    }
    $src = $db->Execute("SELECT * FROM " . TABLE_LAYOUT_BOXES . " WHERE layout_template = 'template_default'");
    while (!$src->EOF) {
        $db->Execute(
            "INSERT INTO " . TABLE_LAYOUT_BOXES . "
             (layout_template, layout_box_name, layout_box_status, layout_box_location, layout_box_sort_order, layout_box_sort_order_single, layout_box_status_single, plugin_details)
             VALUES ('alpine', '" . zen_db_input($src->fields['layout_box_name']) . "', " . (int)$src->fields['layout_box_status'] . ",
                     " . (int)$src->fields['layout_box_location'] . ", " . (int)$src->fields['layout_box_sort_order'] . ",
                     " . (int)$src->fields['layout_box_sort_order_single'] . ", " . (int)$src->fields['layout_box_status_single'] . ",
                     '" . zen_db_input($src->fields['plugin_details']) . "')"
        );
        $src->MoveNext();
    }
}

function alpine_installer_install_newsletter_table(): void
{
    global $db;
    if (!isset($db) || !defined('DB_PREFIX')) {
        return;
    }
    $db->Execute(
        "CREATE TABLE IF NOT EXISTS " . TABLE_ALPINE_NEWSLETTER . " (
            subscriber_id int NOT NULL AUTO_INCREMENT,
            email_address varchar(255) NOT NULL,
            status varchar(16) NOT NULL DEFAULT 'confirmed',
            confirm_token varchar(64) DEFAULT NULL,
            date_added datetime NOT NULL,
            date_confirmed datetime DEFAULT NULL,
            PRIMARY KEY (subscriber_id),
            UNIQUE KEY idx_alpine_newsletter_email (email_address),
            KEY idx_alpine_newsletter_token (confirm_token)
        )"
    );
    // Idempotent column sync for installs that already had the 1.0.0 table shape.
    alpine_installer_ensure_newsletter_columns(TABLE_ALPINE_NEWSLETTER);
}

/**
 * Add double-opt-in columns when upgrading an existing alpine_newsletter table.
 */
function alpine_installer_ensure_newsletter_columns(string $table): void
{
    global $db;
    $columns = [];
    $cols = $db->Execute('SHOW COLUMNS FROM `' . str_replace('`', '``', $table) . '`');
    while (!$cols->EOF) {
        $columns[strtolower((string)$cols->fields['Field'])] = true;
        $cols->MoveNext();
    }
    if (!isset($columns['status'])) {
        $db->Execute(
            "ALTER TABLE `" . str_replace('`', '``', $table) . "`
             ADD COLUMN status varchar(16) NOT NULL DEFAULT 'confirmed' AFTER email_address"
        );
    }
    if (!isset($columns['confirm_token'])) {
        $db->Execute(
            "ALTER TABLE `" . str_replace('`', '``', $table) . "`
             ADD COLUMN confirm_token varchar(64) DEFAULT NULL AFTER status"
        );
    }
    if (!isset($columns['date_confirmed'])) {
        $db->Execute(
            "ALTER TABLE `" . str_replace('`', '``', $table) . "`
             ADD COLUMN date_confirmed datetime DEFAULT NULL AFTER date_added"
        );
    }
    $indexes = [];
    $idx = $db->Execute('SHOW INDEX FROM `' . str_replace('`', '``', $table) . '`');
    while (!$idx->EOF) {
        $indexes[strtolower((string)$idx->fields['Key_name'])] = true;
        $idx->MoveNext();
    }
    if (!isset($indexes['idx_alpine_newsletter_token'])) {
        $db->Execute(
            "ALTER TABLE `" . str_replace('`', '``', $table) . "`
             ADD KEY idx_alpine_newsletter_token (confirm_token)"
        );
    }
}
