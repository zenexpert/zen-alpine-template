<?php
/**
 * Displays information related to a single specific order, both for checkout_success and in account_history_info
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$extra_headings = [];
$zco_notifier->notify('NOTIFY_ACCOUNT_HISTORY_INFO_EXTRA_COLUMN_HEADING', $order, $extra_headings);
$showTax = isset($order->info['tax_groups']) && count($order->info['tax_groups']) > 1;
?>
<section class="container py-5 alpine-inner-page alpine-account-page" id="accountHistInfo">
<?php if ($current_page != FILENAME_CHECKOUT_SUCCESS) { ?>
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
    <h1 class="display-6 fw-bold mb-0"><?= HEADING_TITLE . ORDER_HEADING_DIVIDER . sprintf(HEADING_ORDER_NUMBER, zen_output_string_protected($_GET['order_id'])) ?></h1>
    <p class="text-muted mb-0"><?= HEADING_ORDER_DATE . ' ' . zen_date_long($order->info['date_purchased']) ?></p>
  </div>
<?php } else { ?>
  <p class="text-muted mb-4"><?= HEADING_ORDER_DATE . ' ' . zen_date_long($order->info['date_purchased']) ?></p>
<?php } ?>

  <div class="table-responsive mb-4">
    <table class="table align-middle" id="orderHistoryHeading">
      <thead>
        <tr>
          <th scope="col"><?= HEADING_QUANTITY ?></th>
          <th scope="col"><?= HEADING_PRODUCTS ?></th>
          <?php if ($showTax) { ?><th scope="col"><?= HEADING_TAX ?></th><?php } ?>
          <th scope="col" class="text-end"><?= HEADING_TOTAL ?></th>
          <?php
          if (is_array($extra_headings)) {
              foreach ($extra_headings as $heading_info) {
                  echo '<th scope="col"' . (empty($heading_info['params']) ? '' : ' ' . $heading_info['params']) . '>' . $heading_info['text'] . '</th>';
              }
          }
          ?>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($order->products as $op) {
          $extra_data = [];
          $zco_notifier->notify('NOTIFY_ACCOUNT_HISTORY_INFO_EXTRA_COLUMN_DATA', ['order' => $order, 'orders_product' => $op], $extra_data);
          $ppe = zen_round(zen_add_tax($op['final_price'], $op['tax']), $currencies->get_decimal_places($order->info['currency']));
          $ppt = $ppe * $op['qty'];
      ?>
        <tr>
          <td><?= $op['qty'] . CART_QUANTITY_SUFFIX ?></td>
          <td>
            <a class="fw-semibold text-decoration-none text-body" href="<?= zen_href_link(zen_get_info_page($op['id']), 'products_id=' . $op['id']) ?>"><?= $op['name'] ?></a>
            <?php
            if (isset($op['attributes']) && !empty($op['attributes'])) {
                echo '<ul class="list-unstyled small text-muted mb-0 mt-1">';
                foreach ($op['attributes'] as $attr) {
                    echo '<li>' . $attr['option'] . TEXT_OPTION_DIVIDER . nl2br(zen_output_string_protected($attr['value'])) . '</li>';
                }
                echo '</ul>';
            }
            ?>
          </td>
          <?php if ($showTax) { ?>
          <td><?= zen_display_tax_value($op['tax']) . '%' ?></td>
          <?php } ?>
          <td class="text-end fw-semibold">
            <?php
            echo $currencies->format($ppt, true, $order->info['currency'], $order->info['currency_value']);
            if ($op['onetime_charges'] != 0) {
                echo '<br><span class="small fw-normal">' . $currencies->format(zen_add_tax($op['onetime_charges'], $op['tax']), true, $order->info['currency'], $order->info['currency_value']) . '</span>';
            }
            ?>
          </td>
          <?php
          if (!empty($extra_data)) {
              foreach ($extra_data as $data_info) {
                  echo '<td' . (empty($data_info['params']) ? '' : ' ' . $data_info['params']) . '>' . $data_info['text'] . '</td>';
              }
          }
          ?>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>

  <div id="orderTotals" class="alpine-order-totals border rounded-3 p-3 p-lg-4 mb-4 ms-md-auto" style="max-width:24rem">
    <?php foreach ($order->totals as $ot) { ?>
    <div class="d-flex justify-content-between gap-3 py-1">
      <span class="alpine-ot-title"><?= $ot['title'] ?></span>
      <strong class="alpine-ot-amount text-nowrap"><?= $ot['text'] ?></strong>
    </div>
    <?php } ?>
  </div>

  <?php
  if (DOWNLOAD_ENABLED == 'true') {
      require $template->get_template_dir('tpl_modules_downloads.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_downloads.php';
  }

  $additional_content = false;
  $zco_notifier->notify('NOTIFY_INVOICE_ADDITIONAL_DATA_MIDDLE', $order, $additional_content);
  if ($additional_content !== false) {
      echo '<div class="border rounded-3 p-3 mb-4">' . $additional_content . '</div>';
  }

  if (!empty($order->statuses)) {
  ?>
  <h2 class="h5 fw-bold mb-3" id="orderHistoryStatus"><?= HEADING_ORDER_HISTORY ?></h2>
  <div class="table-responsive mb-4">
    <table class="table align-middle" id="myAccountOrdersStatus">
      <thead>
        <tr>
          <th scope="col"><?= TABLE_HEADING_STATUS_DATE ?></th>
          <th scope="col"><?= TABLE_HEADING_STATUS_ORDER_STATUS ?></th>
          <?php
          $extra_headings = [];
          $zco_notifier->notify('NOTIFY_ACCOUNT_HISTORY_INFO_OSH_HEADINGS', $order, $extra_headings);
          foreach ($extra_headings as $next_heading) {
              echo '<th scope="col">' . $next_heading . '</th>';
          }
          ?>
          <th scope="col"><?= TABLE_HEADING_STATUS_COMMENTS ?></th>
        </tr>
      </thead>
      <tbody>
      <?php
      $protected = true;
      foreach ($order->statuses as $statuses) {
          $extra_data = [];
          $zco_notifier->notify('NOTIFY_ACCOUNT_HISTORY_INFO_OSH_DATA', $statuses, $extra_data);
      ?>
        <tr>
          <td><?= zen_date_short($statuses['date_added']) ?></td>
          <td><?= $statuses['orders_status_name'] ?></td>
          <?php
          foreach ($extra_data as $next_data) {
              if ($protected === true) {
                  $next_data = zen_output_string_protected($next_data);
              }
              echo '<td>' . $next_data . '</td>';
          }
          ?>
          <td>
            <?php
            if (!empty($statuses['comments'])) {
                echo nl2br(zen_output_string($statuses['comments'], false, $protected));
            }
            ?>
          </td>
        </tr>
      <?php
          $protected = false;
      }
      ?>
      </tbody>
    </table>
  </div>
  <?php } ?>

  <div class="row g-4" id="myAccountShipInfo">
    <div class="col-md-6">
      <div class="border rounded-3 p-4 h-100">
        <?php if (!empty($order->delivery['format_id'])) { ?>
        <h2 class="h5 fw-bold mb-3"><?= HEADING_DELIVERY_ADDRESS ?></h2>
        <address class="mb-3"><?= zen_address_format($order->delivery['format_id'], $order->delivery, 1, ' ', '<br>') ?></address>
        <?php } ?>
        <?php if (!empty($order->info['shipping_method'])) { ?>
        <h3 class="h6 fw-bold mb-1"><?= HEADING_SHIPPING_METHOD ?></h3>
        <p class="mb-0"><?= $order->info['shipping_method'] ?></p>
        <?php } else { ?>
        <p class="mb-0 text-muted"><?= TEXT_MISSING_SHIPPING_INFO ?></p>
        <?php } ?>
      </div>
    </div>
    <div class="col-md-6" id="myAccountPaymentInfo">
      <div class="border rounded-3 p-4 h-100 bg-light">
        <h2 class="h5 fw-bold mb-3"><?= HEADING_BILLING_ADDRESS ?></h2>
        <address class="mb-3"><?= zen_address_format($order->billing['format_id'], $order->billing, 1, ' ', '<br>') ?></address>
        <h3 class="h6 fw-bold mb-1"><?= HEADING_PAYMENT_METHOD ?></h3>
        <p class="mb-0"><?= $order->info['payment_method'] ?></p>
      </div>
    </div>
  </div>
</section>
