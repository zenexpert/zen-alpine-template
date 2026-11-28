<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=checkout_confirmation.
 * Displays final checkout details, cart, payment and shipping info details.
 *
 * @copyright Copyright 2003-2023 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
echo zen_draw_form('checkout_confirmation', $form_action_url, 'post', 'id="checkout_confirmation" onsubmit="submitonce();"');
if ($credit_covers === false && is_array($payment_modules->modules)) {
    echo $payment_modules->process_button();
}
?>
<section class="alpine-checkout container py-4" id="checkoutConfirmDefault">
  <h1 class="h2 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('redemptions') > 0) echo $messageStack->output('redemptions'); ?>
  <?php if ($messageStack->size('checkout_confirmation') > 0) echo $messageStack->output('checkout_confirmation'); ?>
  <?php if ($messageStack->size('checkout') > 0) echo $messageStack->output('checkout'); ?>
  <?php if (!empty($flagAnyOutOfStock)) echo '<div class="alert alert-warning">' . ((STOCK_ALLOW_CHECKOUT == 'true') ? OUT_OF_STOCK_CAN_CHECKOUT : OUT_OF_STOCK_CANT_CHECKOUT) . '</div>'; ?>

  <div class="row g-4 g-lg-5">
    <div class="col-lg-7">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 h-100">
            <h2 class="h5 fw-bold mb-3"><?= HEADING_BILLING_ADDRESS ?></h2>
            <address><?= zen_address_format($order->billing['format_id'], $order->billing, 1, ' ', '<br>') ?></address>
            <h3 class="h6 fw-bold mt-3 mb-1"><?= HEADING_PAYMENT_METHOD ?></h3>
            <p class="fw-semibold mb-2"><?= $payment_title ?></p>
            <?php
            if ($credit_covers === false && is_array($payment_modules->modules) && ($confirmation = $payment_modules->confirmation())) {
                if (!empty($confirmation['title'])) echo '<p class="small">' . $confirmation['title'] . '</p>';
                if (!empty($confirmation['fields'])) {
                    foreach ($confirmation['fields'] as $field) {
                        echo '<p class="small mb-1"><span class="text-muted">' . $field['title'] . '</span> ' . $field['field'] . '</p>';
                    }
                }
            }
            if (!$flagDisablePaymentAddressChange) {
                echo '<a class="fw-semibold text-decoration-none" href="' . zen_href_link(FILENAME_CHECKOUT_PAYMENT, '', 'SSL') . '">' . BUTTON_EDIT_SMALL_ALT . '</a>';
            }
            ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 h-100">
            <?php if ($_SESSION['sendto'] != false && is_array($order->delivery)) { ?>
            <h2 class="h5 fw-bold mb-3"><?= HEADING_DELIVERY_ADDRESS ?></h2>
            <address><?= zen_address_format($order->delivery['format_id'], $order->delivery, 1, ' ', '<br>') ?></address>
            <a class="fw-semibold text-decoration-none" href="<?= $editShippingButtonLink ?>"><?= BUTTON_EDIT_SMALL_ALT ?></a>
            <?php } ?>
            <?php if (!empty($order->info['shipping_method'])) { ?>
            <h3 class="h6 fw-bold mt-3 mb-1"><?= HEADING_SHIPPING_METHOD ?></h3>
            <p class="fw-semibold"><?= $order->info['shipping_method'] ?></p>
            <?php } ?>
            <h3 class="h6 fw-bold mt-3 mb-1"><?= HEADING_ORDER_COMMENTS ?></h3>
            <p class="small text-muted mb-0"><?= empty($order->info['comments']) ? NO_COMMENTS_TEXT : nl2br(zen_output_string_protected($order->info['comments'])) ?></p>
            <?= zen_draw_hidden_field('comments', $order->info['comments']) ?>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <?php
      $alpine_summary_no_sticky = true;
      require $template->get_template_dir('tpl_modules_alpine_checkout_summary.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_alpine_checkout_summary.php';
      ?>
      <button type="submit" class="btn btn-dark btn-dark-chunky text-white w-100 mt-3" name="btn_submit" id="btn_submit"><?= BUTTON_CONFIRM_ORDER_ALT ?></button>
      <p class="small text-muted mt-2 mb-0"><strong><?= TITLE_CONTINUE_CHECKOUT_PROCEDURE ?></strong> <?= TEXT_CONTINUE_CHECKOUT_PROCEDURE ?></p>
    </div>
  </div>
</section>
</form>
