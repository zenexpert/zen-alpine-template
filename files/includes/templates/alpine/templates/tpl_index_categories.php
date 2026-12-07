<?php
/**
 * Page Template
 *
 * Loaded by main_page=index
 * Displays category/sub-category listing
 * Uses tpl_index_category_row.php to render individual items
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 2 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$current_categories_name = alpine_plain($current_categories_name ?? '');
?>
<div class="centerColumn" id="indexCategories">
<?php if (!empty($show_welcome)) { ?>
  <h1 class="fw-bold mb-3" id="indexCategoriesHeading"><?= HEADING_TITLE_NESTED ?></h1>
  <?php if (SHOW_CUSTOMER_GREETING == 1) { ?>
  <p class="greeting h5 alpine-text-subtle mb-3"><?= zen_customer_greeting() ?></p>
  <?php } ?>
  <?php if (DEFINE_MAIN_PAGE_STATUS >= 1 && DEFINE_MAIN_PAGE_STATUS <= 2) { ?>
  <div id="indexCategoriesMainContent" class="content mb-4">
    <?php include $define_page; ?>
  </div>
  <?php } ?>
<?php } else { ?>
  <h1 class="fw-bold mb-3" id="indexCategoriesHeading"><?= zen_output_string_protected($current_categories_name) ?></h1>
<?php } ?>

<?php
if (PRODUCT_LIST_CATEGORIES_IMAGE_STATUS_TOP === 'true') {
    if ($categories_image = zen_get_categories_image($current_category_id)) {
        ?>
  <div id="categoryImgListing" class="categoryImg mb-3"><?= zen_image(DIR_WS_IMAGES . $categories_image, '', SUBCATEGORY_IMAGE_TOP_WIDTH, SUBCATEGORY_IMAGE_TOP_HEIGHT) ?></div>
        <?php
    }
}
if ($current_categories_description != '') {
    ?>
  <div id="categoryDescription" class="catDescContent content mb-4"><?= $current_categories_description ?></div>
    <?php
}
if (PRODUCT_LIST_CATEGORY_ROW_STATUS != 0) {
    require $template->get_template_dir('tpl_modules_category_row.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_category_row.php';
}

$show_display_category = $db->Execute(SQL_SHOW_PRODUCT_INFO_CATEGORY);
foreach ($show_display_category as $content_box_to_display) {
    if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_CATEGORY_FEATURED_PRODUCTS') {
        require $template->get_template_dir('tpl_modules_featured_products.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_featured_products.php';
    }
    if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_CATEGORY_SPECIALS_PRODUCTS') {
        require $template->get_template_dir('tpl_modules_specials_default.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_specials_default.php';
    }
    if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_CATEGORY_NEW_PRODUCTS') {
        require $template->get_template_dir('tpl_modules_whats_new.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_whats_new.php';
    }
    if ($content_box_to_display['configuration_key'] === 'SHOW_PRODUCT_INFO_CATEGORY_UPCOMING') {
        include DIR_WS_MODULES . zen_get_module_directory(FILENAME_UPCOMING_PRODUCTS);
    }
}
?>
</div>
