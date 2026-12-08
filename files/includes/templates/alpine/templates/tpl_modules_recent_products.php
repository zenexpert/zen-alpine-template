<?php
/**
 * Module Template - Recently Viewed Items centerbox
 * Used by Recently View Items plugin if installed
 *
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 */
declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

$zc_show_recent_products = false;

$moduleName = defined('FILENAME_RECENT_PRODUCTS') ? FILENAME_RECENT_PRODUCTS : 'recent_products.php';
$modulePath = DIR_FS_CATALOG . DIR_WS_MODULES . zen_get_module_directory($moduleName);
if (!is_file($modulePath)) {
    // Encapsulated plugin: resolve catalog/includes/modules/{file} from installed plugins.
    global $installedPlugins;
    foreach ($installedPlugins ?? [] as $plugin) {
        $candidate = DIR_FS_CATALOG . 'zc_plugins/' . $plugin['unique_key'] . '/' . $plugin['version']
            . '/catalog/includes/modules/' . $moduleName;
        if (is_file($candidate)) {
            $modulePath = $candidate;
            break;
        }
    }
}
if (is_file($modulePath)) {
    include $modulePath;
}
?>

<?php if (empty($zc_show_recent_products) || empty($list_box_contents) || !is_array($list_box_contents)) {
    return;
} ?>

<section class="container py-5 alpine-also-purchased" id="alsoPurchased">
    <h2 class="fw-bold mb-4 centerBoxHeading"><?= TABLE_HEADING_RECENTLY_VIEWED ?></h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-4">
        <?php
        foreach ($list_box_contents as $colsRow) {
            if (!is_array($colsRow)) {
                continue;
            }
            foreach ($colsRow as $key => $col) {
                if ($key === 'params' || !is_array($col) || empty($col['text'])) {
                    continue;
                }
                $pid = 0;
                if (!empty($col['products_id'])) {
                    $pid = (int)$col['products_id'];
                } elseif (preg_match('/products_id=(\d+)/', (string)$col['text'], $m)) {
                    $pid = (int)$m[1];
                }
                if ($pid < 1) {
                    continue;
                }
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
                echo '<div class="col d-flex">' . alpine_product_card($record, [
                        'show_buy' => true,
                        'buy_html' => alpine_centerbox_buy_button($record),
                    ]) . '</div>';
            }
        }
        ?>
    </div>
</section>
