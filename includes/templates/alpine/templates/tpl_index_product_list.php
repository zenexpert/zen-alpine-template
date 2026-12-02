<?php
/**
 * Page Template
 *
 * Loaded by main_page=index
 * Displays product-listing when a particular category/subcategory is selected for browsing
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 2 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$current_categories_name = alpine_plain($current_categories_name ?? '');
?>
<div class="centerColumn" id="indexProductList">
  <h1 class="fw-bold mb-3" id="productListHeading"><?= zen_output_string_protected($current_categories_name) ?></h1>
<?php
if (PRODUCT_LIST_CATEGORIES_IMAGE_STATUS === 'true') {
    if ($categories_image = zen_get_categories_image($current_category_id)) {
        ?>
  <div id="categoryImgListing" class="categoryImg mb-3">
    <?= zen_image(DIR_WS_IMAGES . $categories_image, '', CATEGORY_ICON_IMAGE_WIDTH, CATEGORY_ICON_IMAGE_HEIGHT) ?>
  </div>
        <?php
    }
}
if ($current_categories_description != '') {
    ?>
  <div id="indexProductListCatDescription" class="content mb-4"><?= $current_categories_description ?></div>
    <?php
}

$check_for_alpha = $db->Execute($listing_sql);
$show_listing_filters = $do_filter_list
    || isset($_GET['alpha_filter_id'])
    || ($check_for_alpha->RecordCount() > 0 && PRODUCT_LIST_ALPHA_SORTER === 'true');
?>
  <div class="alpine-listing-toolbar d-flex flex-wrap align-items-end gap-3 mb-4">
<?php if ($show_listing_filters) { ?>
    <div class="alpine-listing-filters d-flex flex-wrap align-items-end gap-3">
    <?php
    echo zen_draw_form('filter', zen_href_link(FILENAME_DEFAULT), 'get', 'class="d-flex flex-wrap align-items-end gap-3"');
    echo zen_draw_hidden_field('main_page', FILENAME_DEFAULT);
    if (empty($getoption_set)) {
        echo zen_draw_hidden_field('cPath', $cPath);
    } else {
        echo zen_draw_hidden_field($get_option_variable, $_GET[$get_option_variable]);
    }
    if (isset($_GET['music_genre_id']) && (int)$_GET['music_genre_id'] > 0) {
        echo zen_draw_hidden_field('music_genre_id', $_GET['music_genre_id']);
    }
    if (isset($_GET['record_company_id']) && (int)$_GET['record_company_id'] > 0) {
        echo zen_draw_hidden_field('record_company_id', $_GET['record_company_id']);
    }
    if (isset($_GET['typefilter']) && $_GET['typefilter'] > 0) {
        echo zen_draw_hidden_field('typefilter', $_GET['typefilter']);
    }
    if (!(isset($get_option_variable) && $get_option_variable === 'manufacturers_id') && !empty($_GET['manufacturers_id'])) {
        echo zen_draw_hidden_field('manufacturers_id', $_GET['manufacturers_id']);
    }
    if (!empty($_GET['disp_order']) && $_GET['disp_order'] !== '8') {
        echo zen_draw_hidden_field('disp_order', $_GET['disp_order']);
    } else {
        unset($_GET['disp_order']);
    }
    if (!empty($_GET['sort']) && $_GET['sort'] !== '20a') {
        echo zen_draw_hidden_field('sort', $_GET['sort']);
    } else {
        unset($_GET['sort']);
    }
    if ($do_filter_list) {
        echo '<div class="alpine-listing-control">';
        echo '<label class="alpine-listing-control-label" for="filter-id">' . TEXT_SHOW . '</label>';
        echo zen_draw_pull_down_menu('filter_id', $options, ($_GET['filter_id'] ?? ''), 'id="filter-id" class="form-select form-select-sm" aria-label="' . zen_output_string_protected(TEXT_SHOW) . '" onchange="this.form.submit()"');
        echo '</div>';
    }
    require DIR_WS_MODULES . zen_get_module_directory(FILENAME_PRODUCT_LISTING_ALPHA_SORTER);
    echo '</form>';
    ?>
    </div>
<?php } ?>
<?php
require $template->get_template_dir('tpl_modules_listing_display_order.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_listing_display_order.php';
?>
  </div>
<?php

// Subcategory grid belongs on tpl_index_categories only (core behavior).

if (!empty($listing)) {
    echo '<br class="clearBoth" />';
}

require $template->get_template_dir('tpl_modules_product_listing.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_product_listing.php';

// Centerbox modules expect $manufacturers_id (normally set by template_default html_header_css_loader).
if (!isset($manufacturers_id)) {
    $manufacturers_id = $_GET['manufacturers_id'] ?? '';
}

if (!empty($error_categories)) {
    $check_category = $db->Execute("SELECT categories_id FROM " . TABLE_CATEGORIES . " WHERE categories_id='" . $cPath . "'");
    if ($check_category->RecordCount() == 0) {
        $new_products_category_id = '0';
        $cPath = '';
    }
    $show_display_category = $db->Execute(SQL_SHOW_PRODUCT_INFO_MISSING);
    foreach ($show_display_category as $content_box_to_display) {
        if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_MISSING_FEATURED_PRODUCTS') {
            require $template->get_template_dir('tpl_modules_featured_products.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_featured_products.php';
        }
        if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_MISSING_SPECIALS_PRODUCTS') {
            require $template->get_template_dir('tpl_modules_specials_default.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_specials_default.php';
        }
        if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_MISSING_NEW_PRODUCTS') {
            require $template->get_template_dir('tpl_modules_whats_new.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_whats_new.php';
        }
        if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_MISSING_UPCOMING') {
            include DIR_WS_MODULES . zen_get_module_directory(FILENAME_UPCOMING_PRODUCTS);
        }
    }
} elseif ($error_categories === false) {
    $show_display_category = $db->Execute(SQL_SHOW_PRODUCT_INFO_LISTING_BELOW);
    if ($show_display_category->RecordCount() > 0) {
        foreach ($show_display_category as $content_box_to_display) {
            if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_LISTING_BELOW_FEATURED_PRODUCTS') {
                require $template->get_template_dir('tpl_modules_featured_products.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_featured_products.php';
            }
            if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_LISTING_BELOW_SPECIALS_PRODUCTS') {
                require $template->get_template_dir('tpl_modules_specials_default.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_specials_default.php';
            }
            if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_LISTING_BELOW_NEW_PRODUCTS') {
                require $template->get_template_dir('tpl_modules_whats_new.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_whats_new.php';
            }
            if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_LISTING_BELOW_UPCOMING') {
                include DIR_WS_MODULES . zen_get_module_directory(FILENAME_UPCOMING_PRODUCTS);
            }
        }
    }
}
?>
</div>
