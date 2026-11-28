<?php
/**
 * Common Template - tpl_main_page.php
 *
 * Governs the overall layout of an entire page
 * Normally consisting of a header, left side column. center column. right side column and footer
 * For customizing, this file can be copied to /templates/your_template_dir/pagename
 * example: to override the privacy page
 * - make a directory /templates/my_template/privacy
 * - copy /templates/templates_defaults/common/tpl_main_page.php to /templates/my_template/privacy/tpl_main_page.php
 *
 * to override the global settings and turn off columns un-comment the lines below for the correct column to turn off
 * to turn off the header and/or footer uncomment the lines below
 * Note: header can be disabled in the tpl_header.php
 * Note: footer can be disabled in the tpl_footer.php
 *
 * $flag_disable_header = true;
 * $flag_disable_left = true;
 * $flag_disable_right = true;
 * $flag_disable_footer = true;
 *
 * // example to not display right column on main page when Always Show Categories is OFF
 *
 * if ($current_page_base == 'index' and $cPath == '') {
 *  $flag_disable_right = true;
 * }
 *
 * example to not display right column on main page when Always Show Categories is ON and set to categories_id 3
 *
 * if ($current_page_base == 'index' and $cPath == '' or $cPath == '3') {
 *  $flag_disable_right = true;
 * }
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$body_id = ($this_is_home_page) ? 'indexHome' : str_replace('_', '', $_GET['main_page'] ?? 'index');
$columns_on = !$this_is_home_page || alpine_on('SIDE_COLUMNS');
$disabled_pages = array_filter(array_map('trim', explode(',', str_replace(' ', '', (string)alpine_cfg('DISABLE_COLUMNS_PAGES', '')))));
if (in_array($current_page_base, $disabled_pages, true)) {
    $columns_on = false;
}
$alpine_filter_pages = ['index', 'products_all', 'products_new', 'featured_products', 'specials', 'advanced_search_result', 'search_result'];
if (!$this_is_home_page && in_array($current_page_base, $alpine_filter_pages, true) && !alpine_on('SHOP_FILTERS')) {
    $columns_on = false;
}
$show_left = $columns_on && defined('COLUMN_LEFT_STATUS') && (string)COLUMN_LEFT_STATUS !== '0';
$show_right = $columns_on && defined('COLUMN_RIGHT_STATUS') && (string)COLUMN_RIGHT_STATUS !== '0';
$center_col = 'col-12';
$center_column_width = 12;
if ($show_left && $show_right) {
    $center_col = 'col-lg-6';
    $center_column_width = 6;
} elseif ($show_left || $show_right) {
    $center_col = 'col-lg-9';
    $center_column_width = 9;
}
$home_full = $this_is_home_page && !$show_left && !$show_right;
$listing_pages = ['index', 'products_all', 'products_new', 'featured_products', 'specials', 'advanced_search_result', 'search_result'];
$is_listing = !$this_is_home_page && in_array($current_page_base, $listing_pages, true);
$listing_width = strtolower((string)alpine_cfg('LISTING_WIDTH', 'full'));
$content_container = ($is_listing && $listing_width === 'boxed') ? 'container' : 'container-fluid';

$alpine_left_html = '';
$alpine_right_html = '';
if ($show_left) {
    ob_start();
    require DIR_WS_MODULES . zen_get_module_directory('column_left.php');
    $alpine_left_html = (string)ob_get_clean();
}
if ($show_right) {
    ob_start();
    require DIR_WS_MODULES . zen_get_module_directory('column_right.php');
    $alpine_right_html = (string)ob_get_clean();
}
$alpine_show_columns_drawer = ($alpine_left_html !== '' || $alpine_right_html !== '');
?>
<body id="<?= $body_id ?>Body" class="tpl_alpine<?= $home_full ? ' alpine-home' : '' ?><?= $is_listing ? ' alpine-listing-page alpine-listing-' . zen_output_string_protected($listing_width) : '' ?>">
<?php $zco_notifier->notify('NOTIFY_PAGE_BODY_BEGIN', $current_page); ?>
<?php require $template->get_template_dir('tpl_header.php', DIR_WS_TEMPLATE, $current_page_base, 'common') . '/tpl_header.php'; ?>
<main class="alpine-main<?= $home_full ? ' alpine-main-home' : '' ?>">
<?php if (!empty($this_is_home_page)) { ?>
<h1 class="visually-hidden"><?= zen_output_string_protected(STORE_NAME) ?></h1>
<?php } ?>
<?php if ($home_full) { ?>
<?php if ($messageStack->size('main_content') > 0) echo $messageStack->output('main_content'); ?>
<?php require $body_code; ?>
<?php } else { ?>
<div class="<?= $content_container ?> alpine-content py-4">
<?php if (!$breadcrumb->isEmpty() && (DEFINE_BREADCRUMB_STATUS == '1' || (DEFINE_BREADCRUMB_STATUS == '2' && !$this_is_home_page))) { ?>
<nav aria-label="breadcrumb" id="navBreadCrumb" class="mb-3"><?= $breadcrumb->trail(BREAD_CRUMBS_SEPARATOR) ?></nav>
<?php } ?>
<?php if ($messageStack->size('main_content') > 0) echo $messageStack->output('main_content'); ?>
<div class="row g-4 alpine-columns-row">
<?php if ($show_left && $alpine_left_html !== '') { ?>
<aside class="col-lg-3 alpine-aside d-none d-lg-block"><?= $alpine_left_html ?></aside>
<?php } ?>
<div class="<?= $center_col ?> centerColumn">
<?php if ($alpine_show_columns_drawer) { ?>
  <div class="d-lg-none mb-3">
    <button class="btn alpine-filters-btn p-3 d-flex align-items-center fs-xs fw-bold text-uppercase w-100"
            type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasFilters"
            aria-controls="offcanvasFilters">
      <i class="bi bi-sliders me-2" aria-hidden="true"></i> <?= TEXT_ALPINE_FILTERS ?>
    </button>
  </div>
<?php } ?>
<?php require $body_code; ?>
</div>
<?php if ($show_right && $alpine_right_html !== '') { ?>
<aside class="col-lg-3 alpine-aside d-none d-lg-block"><?= $alpine_right_html ?></aside>
<?php } ?>
</div>
</div>
<?php } ?>
</main>
<?php require $template->get_template_dir('tpl_footer.php', DIR_WS_TEMPLATE, $current_page_base, 'common') . '/tpl_footer.php'; ?>
<?php if (alpine_on('CART_OFFCANVAS')) {
    require $template->get_template_dir('tpl_modules_alpine_cart_offcanvas.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_alpine_cart_offcanvas.php';
} ?>
<?php if ($alpine_show_columns_drawer) { ?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasFilters" role="dialog" aria-modal="true" aria-labelledby="offcanvasFiltersLabel">
  <div class="offcanvas-header d-flex align-items-center">
    <h2 class="offcanvas-title h5 mb-0" id="offcanvasFiltersLabel"><?= TEXT_ALPINE_FILTERS ?></h2>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="<?= TEXT_ALPINE_CLOSE ?>"></button>
  </div>
  <div class="offcanvas-body">
    <?php
    if ($alpine_left_html !== '') {
        echo alpine_suffix_dom_ids($alpine_left_html, '-drawer');
    }
    if ($alpine_right_html !== '') {
        echo alpine_suffix_dom_ids($alpine_right_html, '-drawer');
    }
    ?>
  </div>
</div>
<?php } ?>
<section class="search-overlay d-none" id="alpineSearchOverlay" aria-hidden="true">
  <div class="container search-container">
    <div class="py-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="lead lh-1 m-0 fw-bold"><?= TEXT_ALPINE_SEARCH_OVERLAY_TITLE ?></p>
        <button type="button" class="btn btn-light btn-close-search" id="alpineSearchClose"><i class="bi bi-x-circle align-bottom"></i> <?= TEXT_ALPINE_CLOSE_SEARCH ?></button>
      </div>
      <?= zen_draw_form('alpine_header_search', zen_href_link(FILENAME_SEARCH_RESULT, '', $request_type, false), 'get') ?>
      <?= zen_draw_hidden_field('main_page', FILENAME_SEARCH_RESULT) ?>
      <?= zen_draw_hidden_field('search_in_description', '1') ?>
      <?= zen_hide_session_id() ?>
      <input type="search" class="form-control" name="keyword" maxlength="100" placeholder="<?= TEXT_ALPINE_SEARCH_PLACEHOLDER ?>" aria-label="<?= TEXT_ALPINE_SEARCH_PLACEHOLDER ?>">
      </form>
    </div>
  </div>
</section>
<script src="<?= DIR_WS_TEMPLATE ?>jscript/vendor.bundle.js"></script>
<script src="<?= DIR_WS_TEMPLATE ?>jscript/theme.bundle.js"></script>
<?php $zco_notifier->notify('NOTIFY_FOOTER_END', $current_page); ?>
</body>
<?php // </html> is emitted by index.php ?>
