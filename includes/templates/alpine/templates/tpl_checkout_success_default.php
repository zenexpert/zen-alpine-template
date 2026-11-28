<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=checkout_success.
 * Displays confirmation details after order has been successfully processed.
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$alpine_when = '';
$alpine_total = '';
$alpine_pay = '';
if (isset($order) && is_object($order)) {
    $alpine_when = !empty($order->info['date_purchased']) ? zen_date_long($order->info['date_purchased']) : '';
    $alpine_total = isset($order->info['total']) ? $currencies->format($order->info['total']) : '';
    $alpine_pay = $order->info['payment_method'] ?? '';
}
?>
<section class="alpine-checkout container py-5" id="checkoutSuccess">
  <div class="text-center mb-5">
    <div class="alpine-success-icon mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-dark text-white">
      <i class="bi bi-check bi-2x" aria-hidden="true"></i>
    </div>
    <h1 class="h2 fw-bold mb-2"><?= HEADING_TITLE ?></h1>
    <p class="text-muted mb-0"><?= TEXT_THANKS_FOR_SHOPPING ?></p>
  </div>

  <?php if ($messageStack->size('checkout_success') > 0) echo $messageStack->output('checkout_success'); ?>
  <?php if (!empty($customer_has_gv_balance)) {
      require $template->get_template_dir('tpl_modules_send_or_spend.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_send_or_spend.php';
  } ?>
  <?php if (!empty($additional_payment_messages)) {
      echo '<div class="content mb-4">' . $additional_payment_messages . '</div>';
  } ?>

  <div class="row g-4 g-lg-5">
    <div class="col-lg-8">
      <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mb-4">
        <div class="row g-3 text-center text-md-start">
          <div class="col-6 col-md-3">
            <div class="small text-muted text-uppercase fw-semibold"><?= TEXT_YOUR_ORDER_NUMBER ?></div>
            <div class="fw-bold fs-5">#<?= (int)$zv_orders_id ?></div>
          </div>
          <?php if ($alpine_when !== '') { ?>
          <div class="col-6 col-md-3">
            <div class="small text-muted text-uppercase fw-semibold"><?= TEXT_ALPINE_ORDER_PLACED ?></div>
            <div class="fw-semibold"><?= $alpine_when ?></div>
          </div>
          <?php } ?>
          <?php if ($alpine_total !== '') { ?>
          <div class="col-6 col-md-3">
            <div class="small text-muted text-uppercase fw-semibold"><?= TEXT_ALPINE_ORDER_SUMMARY ?></div>
            <div class="fw-semibold"><?= $alpine_total ?></div>
          </div>
          <?php } ?>
          <?php if ($alpine_pay !== '') { ?>
          <div class="col-6 col-md-3">
            <div class="small text-muted text-uppercase fw-semibold"><?= TEXT_ALPINE_PAYMENT ?></div>
            <div class="fw-semibold"><?= $alpine_pay ?></div>
          </div>
          <?php } ?>
        </div>
      </div>

      <div class="alpine-order-timeline d-flex align-items-start justify-content-between gap-2 mb-4 px-md-3">
        <div class="alpine-timeline-item active text-center flex-fill">
          <div class="alpine-timeline-icon mx-auto mb-2 rounded-circle bg-dark text-white d-flex align-items-center justify-content-center"><i class="bi bi-check-circle"></i></div>
          <div class="fw-semibold small"><?= TEXT_ALPINE_TIMELINE_CONFIRMED ?></div>
          <?php if ($alpine_when !== '') { ?><div class="text-muted small"><?= $alpine_when ?></div><?php } ?>
        </div>
        <div class="alpine-timeline-line flex-grow-1 align-self-center"></div>
        <div class="alpine-timeline-item text-center flex-fill">
          <div class="alpine-timeline-icon mx-auto mb-2 rounded-circle border d-flex align-items-center justify-content-center"><i class="bi bi-truck"></i></div>
          <div class="fw-semibold small"><?= TEXT_ALPINE_TIMELINE_SHIPPED ?></div>
        </div>
        <div class="alpine-timeline-line flex-grow-1 align-self-center"></div>
        <div class="alpine-timeline-item text-center flex-fill">
          <div class="alpine-timeline-icon mx-auto mb-2 rounded-circle border d-flex align-items-center justify-content-center"><i class="bi bi-geo-alt"></i></div>
          <div class="fw-semibold small"><?= TEXT_ALPINE_TIMELINE_DELIVERED ?></div>
        </div>
      </div>

      <?php if (isset($order) && is_object($order) && ((is_array($order->delivery) && !empty($order->delivery)) || (is_array($order->billing) && !empty($order->billing)))) { ?>
      <div class="row g-3 mb-4">
        <?php if (is_array($order->delivery) && !empty($order->delivery)) { ?>
        <div class="col-md-6">
          <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 h-100">
            <h2 class="h6 fw-bold mb-2"><?= TEXT_ALPINE_SHIPPING_ADDRESS ?></h2>
            <address class="mb-0 text-muted"><?= zen_address_format($order->delivery['format_id'], $order->delivery, 1, ' ', '<br>') ?></address>
          </div>
        </div>
        <?php } ?>
        <?php if (is_array($order->billing) && !empty($order->billing)) { ?>
        <div class="col-md-6">
          <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 h-100">
            <h2 class="h6 fw-bold mb-2"><?= TEXT_ALPINE_BILLING_ADDRESS ?></h2>
            <address class="mb-0 text-muted"><?= zen_address_format($order->billing['format_id'], $order->billing, 1, ' ', '<br>') ?></address>
          </div>
        </div>
        <?php } ?>
      </div>
      <?php } ?>

      <?php if (DEFINE_CHECKOUT_SUCCESS_STATUS >= 1 && DEFINE_CHECKOUT_SUCCESS_STATUS <= 2) { ?>
      <div class="content mb-4"><?php require $define_page; ?></div>
      <?php } ?>

      <p class="mb-2"><?= isset($_SESSION['customer_guest_id']) ? TEXT_CHECKOUT_LOGOFF_GUEST : TEXT_CHECKOUT_LOGOFF_CUSTOMER ?></p>
      <p class="text-muted"><?= TEXT_CONTACT_STORE_OWNER ?></p>

      <div class="d-flex flex-wrap gap-2 mt-4">
        <a class="btn btn-dark btn-dark-chunky text-white" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= BUTTON_MY_ORDERS_TEXT ?></a>
        <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_CONTACT_US, '', 'SSL') ?>"><?= BUTTON_CONTACT_US_TEXT ?></a>
        <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_LOGOFF, '', 'SSL') ?>"><?= BUTTON_LOG_OFF_ALT ?></a>
      </div>
    </div>

    <div class="col-lg-4">
      <?php
      $alpine_summary_no_sticky = true;
      require $template->get_template_dir('tpl_modules_alpine_checkout_summary.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_alpine_checkout_summary.php';
      ?>
    </div>
  </div>

  <?php if (!empty($flag_show_products_notification)) { ?>
  <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mt-5" id="csNotifications">
    <h2 class="h5 fw-bold mb-3"><?= TEXT_NOTIFY_PRODUCTS ?></h2>
    <?= zen_draw_form('order', zen_href_link(FILENAME_ACCOUNT_NOTIFICATIONS, 'action=notify', 'SSL')) ?>
    <?php foreach ($notificationsArray as $notifications) { ?>
    <label class="alpine-choice d-flex align-items-center gap-2 mb-2" for="notify-<?= $notifications['counter'] ?>">
      <?= zen_draw_checkbox_field('notify[]', $notifications['products_id'], true, 'id="notify-' . $notifications['counter'] . '" class="form-check-input"') ?>
      <span><?= $notifications['products_name'] ?></span>
    </label>
    <?php } ?>
    <button type="submit" class="btn btn-dark btn-dark-chunky text-white mt-3"><?= BUTTON_UPDATE_ALT ?></button>
    </form>
  </div>
  <?php } ?>
</section>
