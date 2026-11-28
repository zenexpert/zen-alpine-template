<?php
/**
 * Common Template - tpl_tabular_display.php
 *
 * This file is used for generating tabular output where needed, based on the supplied array of table-cell contents.
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$zco_notifier->notify('NOTIFY_TPL_TABULAR_DISPLAY_START', $current_page_base, $list_box_contents);

$cell_scope = empty($cell_scope) ? 'col' : $cell_scope;
$cell_title = empty($cell_title) ? 'list' : $cell_title;
$tableId = 'productListingTable';
if (!empty($cPath)) {
    $tableId = 'cat' . preg_replace('/[^0-9_]/', '', (string)$cPath) . 'Table';
}
?>
<div class="table-responsive">
  <table id="<?= zen_output_string_protected($tableId) ?>" class="table table-hover align-middle alpine-listing-table tabTable">
<?php
if (is_array($list_box_contents)) {
    foreach ($list_box_contents as $row => $cols) {
        if (!is_array($cols)) {
            continue;
        }
        $r_params = '';
        if (isset($list_box_contents[$row]['params'])) {
            $r_params = ' ' . $list_box_contents[$row]['params'];
        }
        $isHeader = ($row === 0 && !empty($show_table_header_row));
        ?>
    <tr<?= $r_params ?>>
        <?php
        foreach ($cols as $num => $col) {
            if (!is_array($col) || !isset($col['text'])) {
                continue;
            }
            $c_params = '';
            $cell_type = $isHeader ? 'th' : 'td';
            if (isset($col['params'])) {
                $c_params .= ' ' . $col['params'];
            }
            $align = !empty($col['align']) ? 'text-' . ($col['align'] === 'right' ? 'end' : ($col['align'] === 'center' ? 'center' : 'start')) : '';
            $scope = ($cell_type === 'th') ? ' scope="' . zen_output_string_protected($cell_scope) . '" id="' . zen_output_string_protected($cell_title) . 'Cell' . (int)$row . '-' . (int)$num . '"' : '';
            $text = (string)($col['text'] ?? '');
            if (!$isHeader && function_exists('alpine_restyle_listing_cell_html')) {
                $text = alpine_restyle_listing_cell_html($text);
            }
            echo '<' . $cell_type . $c_params . $scope . ' class="' . zen_output_string_protected(trim($align . ' productListing-data')) . '">' . $text . '</' . $cell_type . '>' . "\n";
        }
        ?>
    </tr>
        <?php
    }
}
?>
  </table>
</div>
<?php
$zco_notifier->notify('NOTIFY_TPL_TABULAR_DISPLAY_END', $current_page_base, $list_box_contents);
