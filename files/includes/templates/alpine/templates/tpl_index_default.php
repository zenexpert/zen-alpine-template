<?php
/**
 * Page Template
 *
 * Main index page
 * Displays greetings, welcome text (define-page content), and various centerboxes depending on switch settings in Admin
 * Centerboxes are called as necessary
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$blocks = [
    ['slideshow', 'SLIDESHOW'],
    ['featured', 'FEATURED'],
    ['banners', null],
    ['specials', 'SPECIALS'],
    ['reviews', 'REVIEWS'],
];
foreach ($blocks as [$file, $key]) {
    if ($key !== null && !alpine_on($key)) {
        continue;
    }
    $tpl = 'tpl_modules_alpine_' . $file . '.php';
    $path = $template->get_template_dir($tpl, DIR_WS_TEMPLATE, $current_page_base, 'templates') . 'tpl_index_default.php/' . $tpl;
    if (is_file($path)) {
        require $path;
    }
}
?>
<section class="container py-5 alpine-home-main" id="indexDefault">
<?php if (defined('SHOW_CUSTOMER_GREETING') && (int)SHOW_CUSTOMER_GREETING === 1) { ?>
  <p class="h4 fw-bold mb-3 greeting"><?= zen_customer_greeting() ?></p>
<?php } ?>

<?php if (defined('DEFINE_MAIN_PAGE_STATUS') && DEFINE_MAIN_PAGE_STATUS >= 1 && DEFINE_MAIN_PAGE_STATUS <= 2 && !empty($define_page) && is_file($define_page)) { ?>
  <div id="indexDefaultMainContent" class="content alpine-define-main mb-5"><?php require $define_page; ?></div>
<?php } ?>

<?php
/**
 * Zen Cart centerboxes - order/visibility from Admin -> Configuration -> Layout Settings
 * (SHOW_PRODUCT_INFO_MAIN_*). Alpine Featured/Specials modules above already cover those
 * when ALPINE_FEATURED / ALPINE_SPECIALS are on, so those keys are skipped to avoid duplicates.
 */
foreach (alpine_home_centerbox_keys() as $cfgKey) {
    if ($cfgKey === 'SHOW_PRODUCT_INFO_MAIN_FEATURED_PRODUCTS') {
        if (!alpine_on('FEATURED')) {
            require $template->get_template_dir('tpl_modules_featured_products.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_featured_products.php';
        }
    } elseif ($cfgKey === 'SHOW_PRODUCT_INFO_MAIN_SPECIALS_PRODUCTS') {
        if (!alpine_on('SPECIALS')) {
            require $template->get_template_dir('tpl_modules_specials_default.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_specials_default.php';
        }
    } elseif ($cfgKey === 'SHOW_PRODUCT_INFO_MAIN_NEW_PRODUCTS') {
        require $template->get_template_dir('tpl_modules_whats_new.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_whats_new.php';
    } elseif ($cfgKey === 'SHOW_PRODUCT_INFO_MAIN_UPCOMING') {
        include DIR_WS_MODULES . zen_get_module_directory(FILENAME_UPCOMING_PRODUCTS);
    } elseif ($cfgKey === 'SHOW_PRODUCT_INFO_MAIN_FEATURED_CATEGORIES') {
        require $template->get_template_dir('tpl_modules_featured_categories.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_featured_categories.php';
    }
}
?>
</section>
