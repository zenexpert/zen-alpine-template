<?php
/**
 * Common Template - tpl_columnar_display.php
 *
 * This file is used for generating columnar output where needed, based on the supplied array of table-cell contents.
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 $
 */
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$zco_notifier->notify('NOTIFY_TPL_COLUMNAR_DISPLAY_START', $current_page_base, $list_box_contents, $title);

// Centerboxes always use a card grid. Prefer Columns Per Row when it is a multi-column value;
// when listing is in rows mode (1) or fluid (0), fall back to a responsive 4-up grid.
$columns_per_row = defined('PRODUCT_LISTING_COLUMNS_PER_ROW') ? (int)PRODUCT_LISTING_COLUMNS_PER_ROW : 4;
if ($columns_per_row > 1) {
    $c = max(2, min(6, $columns_per_row));
    $gridRowClass = 'row row-cols-2 row-cols-md-3 row-cols-xl-' . $c . ' g-4';
} else {
    $gridRowClass = 'row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4';
    if (!empty($center_column_width)) {
        $matrix = [
            12 => 'row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-4',
            10 => 'row row-cols-1 row-cols-md-2 row-cols-lg-4 row-cols-xl-5 g-4',
            9 => 'row row-cols-1 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4',
            8 => 'row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4',
            6 => 'row row-cols-1 row-cols-md-2 row-cols-lg-2 row-cols-xl-3 g-4',
        ];
        foreach ($matrix as $width => $classes) {
            if ((int)$center_column_width >= $width) {
                $gridRowClass = $classes;
                break;
            }
        }
    }
}

$heading = '';
if (!empty($title)) {
    $heading = preg_replace('/<\/?h2[^>]*>/i', '', (string)$title);
    $heading = trim(strip_tags($heading, '<span><small><em><strong>'));
}
?>
<div class="alpine-centerbox alpine-listing mb-5">
<?php if ($heading !== '') { ?>
  <h2 class="fw-bold mb-4 centerBoxHeading"><?= $heading ?></h2>
<?php } ?>
  <div class="<?= zen_output_string_protected($gridRowClass) ?>">
<?php
if (is_array($list_box_contents)) {
    foreach ($list_box_contents as $colsRow) {
        if (!is_array($colsRow)) {
            continue;
        }
        foreach ($colsRow as $key => $col) {
            if ($key === 'params' || !is_array($col) || !isset($col['text'])) {
                continue;
            }
            $pid = 0;
            if (!empty($col['products_id'])) {
                $pid = (int)$col['products_id'];
            } elseif (preg_match('/products_id=(\d+)/', (string)$col['text'], $m)) {
                $pid = (int)$m[1];
            }
            if ($pid > 0) {
                $record = [
                    'products_id' => $pid,
                    'products_name' => zen_get_products_name($pid),
                    'products_image' => zen_get_products_image($pid),
                ];
                if (class_exists('Product')) {
                    $data = (new Product($pid))->withDefaultLanguage()->getData();
                    if (is_array($data)) {
                        $record = array_merge($record, $data);
                    }
                }
                $buyHtml = alpine_centerbox_buy_button($record);
                echo '<div class="col d-flex">' . alpine_product_card($record, [
                    'show_buy' => ($buyHtml !== ''),
                    'buy_html' => $buyHtml,
                ]) . '</div>';
            } else {
                $wrap = !empty($col['wrap_with_classes']) ? $col['wrap_with_classes'] : '';
                $cellClass = 'col';
                if ($wrap !== '') {
                    $cellClass .= ' ' . $wrap;
                }
                echo '<div class="' . zen_output_string_protected(trim($cellClass)) . '"><div class="card h-100 border-0 text-center alpine-subcat-card">' . $col['text'] . '</div></div>';
            }
        }
    }
}
?>
  </div>
</div>
<?php $zco_notifier->notify('NOTIFY_TPL_COLUMNAR_DISPLAY_END', $current_page_base, $list_box_contents, $title); ?>