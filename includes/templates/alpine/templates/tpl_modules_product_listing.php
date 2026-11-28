<?php
/**
 * Module Template
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (empty($listing_sql)) {
    echo '<p class="text-muted">' . TEXT_NO_PRODUCTS . '</p>';
    return;
}

// Enable clickable table column headings (Product Listing Display order + per-column sort).
if (!isset($show_table_header_row)) {
    $show_table_header_row = true;
}

include DIR_WS_MODULES . zen_get_module_directory(FILENAME_PRODUCT_LISTING);

if (!isset($max_display_page_links)) {
    $max_display_page_links = MAX_DISPLAY_PAGE_LINKS;
}
if (!isset($paginateAsUL)) {
    $paginateAsUL = false;
}

$columns_per_row = defined('PRODUCT_LISTING_COLUMNS_PER_ROW') ? (int)PRODUCT_LISTING_COLUMNS_PER_ROW : 1;
$layoutStyle = $product_listing_layout_style ?? ($columns_per_row > 1 ? 'columns' : ($columns_per_row === 0 ? 'fluid' : 'table'));

$gridColClass = 'row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4';
if ($layoutStyle === 'columns' && $columns_per_row > 1) {
    $c = max(2, min(6, $columns_per_row));
    $gridColClass = 'row-cols-2 row-cols-md-3 row-cols-xl-' . $c;
} elseif ($layoutStyle === 'fluid') {
    $gridColClass = 'row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4';
    if (!empty($center_column_width)) {
        $matrix = [
            12 => 'row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6',
            10 => 'row-cols-1 row-cols-md-2 row-cols-lg-4 row-cols-xl-5',
            9 => 'row-cols-1 row-cols-md-3 row-cols-lg-4 row-cols-xl-5',
            8 => 'row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4',
            6 => 'row-cols-1 row-cols-md-2 row-cols-lg-2 row-cols-xl-3',
        ];
        foreach ($matrix as $width => $classes) {
            if ((int)$center_column_width >= $width) {
                $gridColClass = $classes;
                break;
            }
        }
    }
}

$renderPagination = static function (string $position) use ($listing_split) {
    if (!is_object($listing_split) || (int)$listing_split->number_of_rows < 1) {
        return;
    }
    $loc = (string)PREV_NEXT_BAR_LOCATION;
    if ($position === 'top' && $loc !== '1' && $loc !== '3') {
        return;
    }
    if ($position === 'bottom' && $loc !== '2' && $loc !== '3') {
        return;
    }
    $suffix = $position === 'top' ? 'Top' : 'Bottom';
    $countHtml = $listing_split->display_count(TEXT_DISPLAY_NUMBER_OF_PRODUCTS);
    $navClass = $position === 'bottom'
        ? 'border-top mt-5 pt-5 d-flex justify-content-between align-items-center flex-wrap gap-3 alpine-listing-pagination'
        : 'd-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 alpine-listing-pagination alpine-listing-pagination-top';
    ?>
  <div class="alpine-listing-pager" id="productsListing<?= $suffix ?>">
    <?php if ($position === 'top') { ?>
    <div class="text-muted small navSplitPagesResult mb-2" id="productsListing<?= $suffix ?>Number"><?= $countHtml ?></div>
    <?php } ?>
    <div class="navSplitPagesLinks" id="productsListingListing<?= $suffix ?>Links">
      <?= alpine_page_links($listing_split, ['class' => $navClass]) ?>
    </div>
    <?php if ($position === 'bottom' && (int)$listing_split->number_of_pages <= 1) { ?>
    <div class="text-muted small navSplitPagesResult mt-3" id="productsListing<?= $suffix ?>Number"><?= $countHtml ?></div>
    <?php } ?>
  </div>
    <?php
};
?>
<div class="alpine-listing" id="productListing">
<?php if (!empty($show_top_submit_button)) { ?>
  <div class="d-flex justify-content-end mb-3">
    <button type="submit" class="btn btn-dark text-white" id="submit1" name="submit1" value="1"><?= BUTTON_ADD_PRODUCTS_TO_CART_ALT ?></button>
  </div>
<?php } ?>

<?php $renderPagination('top'); ?>

<?php if (!isset($listing_split) || !is_object($listing_split) || (int)$listing_split->number_of_rows < 1) { ?>
  <p class="text-muted"><?= TEXT_NO_PRODUCTS ?></p>
<?php } elseif ($layoutStyle === 'table') { ?>
  <?php
  require $template->get_template_dir('tpl_tabular_display.php', DIR_WS_TEMPLATE, $current_page_base, 'common') . '/tpl_tabular_display.php';
  ?>
<?php } else { ?>
  <div class="row <?= zen_output_string_protected($gridColClass) ?> g-4">
    <?php
    foreach (($records ?? []) as $record) {
        if (empty($record['products_name'])) {
            $record['products_name'] = zen_get_products_name((int)$record['products_id']);
        }
        if (empty($record['products_image'])) {
            $record['products_image'] = zen_get_products_image((int)$record['products_id']);
        }
        echo '<div class="col d-flex">' . alpine_product_card($record, ['show_buy' => true]) . '</div>';
    }
    ?>
  </div>
<?php } ?>

<?php $renderPagination('bottom'); ?>

<?php if (!empty($show_bottom_submit_button)) { ?>
  <div class="d-flex justify-content-end mt-3">
    <button type="submit" class="btn btn-dark text-white" id="submit2" name="submit1" value="1"><?= BUTTON_ADD_PRODUCTS_TO_CART_ALT ?></button>
  </div>
<?php } ?>
</div>
<?php
if (!empty($show_top_submit_button) || !empty($show_bottom_submit_button)) {
    echo '</form>';
}
