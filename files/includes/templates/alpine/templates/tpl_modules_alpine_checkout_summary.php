<?php
/**
 * Module Template - Alpine checkout summary
 *
 * Compact order summary sidebar used on Alpine checkout pages.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 2 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$alpine_summary = [];
if (!empty($_SESSION['cart']) && $_SESSION['cart']->count_contents() > 0) {
    foreach ($_SESSION['cart']->get_products() as $alpine_item) {
        $alpine_pid = (int)$alpine_item['id'];
        $alpine_summary[] = [
            'name' => alpine_plain($alpine_item['name'] ?? ''),
            'qty' => (int)$alpine_item['quantity'],
            'image' => DIR_WS_IMAGES . $alpine_item['image'],
            'href' => zen_href_link(zen_get_info_page($alpine_pid), 'products_id=' . $alpine_pid),
            'price' => $currencies->display_price($alpine_item['final_price'], zen_get_tax_rate($alpine_item['tax_class_id']), $alpine_item['quantity']),
        ];
    }
} elseif (isset($order) && !empty($order->products)) {
    foreach ($order->products as $alpine_item) {
        $alpine_pid = (int)$alpine_item['id'];
        $alpine_file = '';
        if (class_exists('Product')) {
            $alpine_file = (new Product($alpine_pid))->get('products_image') ?? '';
        }
        $alpine_summary[] = [
            'name' => alpine_plain($alpine_item['name'] ?? ''),
            'qty' => (int)$alpine_item['qty'],
            'image' => ($alpine_file !== '') ? DIR_WS_IMAGES . $alpine_file : '',
            'href' => zen_href_link(zen_get_info_page($alpine_pid), 'products_id=' . $alpine_pid),
            'price' => $currencies->display_price($alpine_item['final_price'], $alpine_item['tax'], $alpine_item['qty']),
        ];
    }
}
$stickyClass = empty($alpine_summary_no_sticky) ? ' sticky-top' : '';
?>
<div class="alpine-checkout-summary<?= $stickyClass ?>">
  <div class="alpine-checkout-summary-inner border rounded-3 p-3 p-lg-4 bg-white">
    <h2 class="h5 fw-bold mb-3"><?= TEXT_ALPINE_YOUR_ORDER ?></h2>
    <ul class="list-unstyled alpine-checkout-items mb-0">
      <?php foreach ($alpine_summary as $alpine_line) { ?>
      <li class="d-flex align-items-start gap-3 py-3 border-bottom alpine-checkout-item">
        <a class="alpine-checkout-item-img flex-shrink-0" href="<?= $alpine_line['href'] ?>">
          <?= ($alpine_line['image'] !== '') ? zen_image($alpine_line['image'], $alpine_line['name'], 72, 72, 'class="rounded"') : '' ?>
        </a>
        <div class="flex-grow-1 min-w-0">
          <a class="fw-semibold text-decoration-none text-body d-block" href="<?= $alpine_line['href'] ?>"><?= zen_output_string_protected($alpine_line['name']) ?></a>
          <div class="small text-muted mt-1"><?= TEXT_ALPINE_QTY ?>: <?= $alpine_line['qty'] ?></div>
        </div>
        <div class="fw-semibold text-nowrap"><?= $alpine_line['price'] ?></div>
      </li>
      <?php } ?>
    </ul>
    <?php
    if ($current_page_base === FILENAME_CHECKOUT_SUCCESS && isset($order->totals) && is_array($order->totals)) {
        echo '<div class="alpine-order-totals mt-3">';
        foreach ($order->totals as $alpine_total) {
            echo '<div class="alpine-ot-row d-flex justify-content-between gap-3 py-1"><span class="alpine-ot-title">' . $alpine_total['title'] . '</span><strong class="alpine-ot-amount text-nowrap">' . $alpine_total['text'] . '</strong></div>';
        }
        echo '</div>';
    } elseif (defined('MODULE_ORDER_TOTAL_INSTALLED') && MODULE_ORDER_TOTAL_INSTALLED && isset($order_total_modules) && is_object($order_total_modules)) {
        $order_total_modules->process();
        echo '<div id="orderTotals" class="alpine-order-totals mt-3">';
        $order_total_modules->output();
        echo '</div>';
    } elseif (!empty($_SESSION['cart'])) {
        echo '<div class="d-flex justify-content-between mt-3"><span>' . TEXT_ALPINE_SUBTOTAL . '</span><strong>' . $currencies->format($_SESSION['cart']->show_total()) . '</strong></div>';
    }
    ?>
  </div>
</div>
