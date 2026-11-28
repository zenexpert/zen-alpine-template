<?php
/**
 * index category_row.php
 *
 * Prepares the content for displaying a category's sub-category listing in grid format.  
 * Once the data is prepared, it calls the standard tpl_list_box_content template for display.
 *
 * @package page
 * @copyright Copyright 2003-2005 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
// Only run when index nested-categories query populated $categories (queryFactory).
if (!isset($categories) || !is_object($categories) || !method_exists($categories, 'RecordCount')) {
    return;
}
require DIR_WS_MODULES . zen_get_module_directory('category_row.php');
if (empty($list_box_contents) || !is_array($list_box_contents)) {
    return;
}

$columns_per_row = defined('MAX_DISPLAY_CATEGORIES_PER_ROW') ? (int)MAX_DISPLAY_CATEGORIES_PER_ROW : 0;
$catCols = $columns_per_row > 0 ? max(2, min(6, $columns_per_row)) : 4;
$rowClass = 'row row-cols-2 row-cols-md-3 row-cols-xl-' . $catCols . ' g-4 mb-4 alpine-subcategories';
if (isset($category_row_layout_style) && $category_row_layout_style === 'fluid') {
    $rowClass = 'row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4 mb-4 alpine-subcategories';
    foreach ($list_box_contents as $rowData) {
        if (isset($rowData['params']) && preg_match('/class="([^"]+)"/', (string)$rowData['params'], $m)) {
            if (strpos($m[1], 'row') !== false) {
                $rowClass = $m[1] . ' g-4 mb-4 alpine-subcategories';
                break;
            }
        }
    }
}
?>
<div class="<?= zen_output_string_protected($rowClass) ?>">
<?php
foreach ($list_box_contents as $colsRow) {
    if (!is_array($colsRow)) {
        continue;
    }
    foreach ($colsRow as $key => $col) {
        if ($key === 'params' || !is_array($col) || empty($col['text'])) {
            continue;
        }
        ?>
  <div class="col">
    <div class="card h-100 border text-center alpine-subcat-card py-3 px-2">
      <div class="card-body p-2 alpine-subcat-card-body"><?= $col['text'] ?></div>
    </div>
  </div>
        <?php
    }
}
?>
</div>
