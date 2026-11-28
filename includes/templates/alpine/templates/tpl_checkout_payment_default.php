<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=checkout_payment.
 * Displays the allowed payment modules, for selection by customer.
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
echo $payment_modules->javascript_validation();
$selection = $payment_modules->selection();
?>
<section class="alpine-checkout container py-4" id="checkoutPayment">
  <h1 class="h2 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <?php
  if ($messageStack->size('redemptions') > 0) echo $messageStack->output('redemptions');
  if ($messageStack->size('checkout') > 0) echo $messageStack->output('checkout');
  if ($messageStack->size('checkout_payment') > 0) echo $messageStack->output('checkout_payment');
  echo zen_draw_form('checkout_payment', zen_href_link(FILENAME_CHECKOUT_CONFIRMATION, '', 'SSL'), 'post', 'class="alpine-checkout-form"');
  echo zen_draw_hidden_field('action', 'submit');
  ?>
  <div class="row g-4 g-lg-5">
    <div class="col-lg-7">
      <?php if (!$payment_modules->in_special_checkout()) { ?>
      <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mb-3">
        <h2 class="h5 fw-bold mb-3"><?= TITLE_BILLING_ADDRESS ?></h2>
        <address class="mb-2"><?= zen_address_label($_SESSION['customer_id'], $_SESSION['billto'], true, ' ', '<br>') ?></address>
        <p class="text-muted small mb-2"><?= TEXT_SELECTED_BILLING_DESTINATION ?></p>
        <?php if (MAX_ADDRESS_BOOK_ENTRIES >= 2) { ?>
        <a class="fw-semibold text-decoration-none" href="<?= zen_href_link(FILENAME_CHECKOUT_PAYMENT_ADDRESS, '', 'SSL') ?>"><?= BUTTON_CHANGE_ADDRESS_ALT ?></a>
        <?php } ?>
      </div>
      <?php } ?>

      <?php
      $credits = $order_total_modules->credit_selection();
      if (sizeof($credits) > 0) {
          for ($i = 0, $n = sizeof($credits); $i < $n; $i++) {
              if (isset($_GET['credit_class_error_code']) && $_GET['credit_class_error_code'] == ($credits[$i]['id'] ?? 0)) {
                  echo '<div class="alert alert-danger">' . zen_output_string_protected($_GET['credit_class_error']) . '</div>';
              }
              for ($j = 0, $n2 = isset($credits[$i]['fields']) ? sizeof($credits[$i]['fields']) : 0; $j < $n2; $j++) {
      ?>
      <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mb-3">
        <h2 class="h6 fw-bold mb-2"><?= $credits[$i]['module'] ?></h2>
        <div class="small text-muted mb-2"><?= $credits[$i]['redeem_instructions'] ?></div>
        <div class="mb-2"><?= $credits[$i]['checkbox'] ?? '' ?></div>
        <label class="form-label"<?= $credits[$i]['fields'][$j]['tag'] ? ' for="' . $credits[$i]['fields'][$j]['tag'] . '"' : '' ?>><?= $credits[$i]['fields'][$j]['title'] ?></label>
        <?= $credits[$i]['fields'][$j]['field'] ?>
      </div>
      <?php }
          }
      } ?>

      <?php if (!$payment_modules->in_special_checkout()) { ?>
      <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mb-3">
        <h2 class="h5 fw-bold mb-3"><?= HEADING_PAYMENT_METHOD ?></h2>
        <?php if (SHOW_ACCEPTED_CREDIT_CARDS == '1') echo '<p class="small">' . TEXT_ACCEPTED_CREDIT_CARDS . zen_get_cc_enabled() . '</p>'; ?>
        <?php if (SHOW_ACCEPTED_CREDIT_CARDS == '2') echo '<p class="small">' . TEXT_ACCEPTED_CREDIT_CARDS . zen_get_cc_enabled('IMAGE_') . '</p>'; ?>
        <?php if (sizeof($selection) > 1) { ?><p class="text-muted small"><?= TEXT_SELECT_PAYMENT_METHOD ?></p><?php } ?>
        <?php if (sizeof($selection) == 0) { ?><p><?= TEXT_NO_PAYMENT_OPTIONS_AVAILABLE ?></p><?php } ?>
        <div class="alpine-payment-methods">
          <?php foreach ($selection as $method) { ?>
          <div class="alpine-pay-method mb-2">
            <label class="alpine-choice d-flex align-items-center gap-2 py-2 border-bottom mb-0" for="pmt-<?= $method['id'] ?>">
              <?php
              if (count($selection) > 1) {
                  if (empty($method['noradio'])) {
                      echo zen_draw_radio_field('payment', $method['id'], ($method['id'] == ($_SESSION['payment'] ?? '')), 'id="pmt-' . $method['id'] . '" class="form-check-input mt-0"');
                  }
              } else {
                  echo zen_draw_hidden_field('payment', $method['id'], 'id="pmt-' . $method['id'] . '"');
              }
              ?>
              <span class="fw-semibold"><?= $method['module'] ?></span>
            </label>
            <?php if (!empty($method['text'])) { ?><div class="small text-muted ps-4 py-1"><?= $method['text'] ?></div><?php } ?>
            <?php if (isset($method['error'])) { ?><div class="text-danger ps-4"><?= $method['error'] ?></div><?php } ?>
            <?php if (!empty($method['fields']) && is_array($method['fields'])) { ?>
            <div class="ps-4 pt-2">
              <?php foreach ($method['fields'] as $field) { ?>
              <label class="form-label"<?= isset($field['tag']) ? ' for="' . $field['tag'] . '"' : '' ?>><?= $field['title'] ?></label>
              <?= $field['field'] ?>
              <?php } ?>
            </div>
            <?php } ?>
          </div>
          <?php } ?>
        </div>
      </div>
      <?php } else { ?>
      <input type="hidden" name="payment" value="<?= $_SESSION['payment'] ?>">
      <?php } ?>

      <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mb-3">
        <h2 class="h6 fw-bold mb-3"><?= HEADING_ORDER_COMMENTS ?></h2>
        <?= zen_draw_textarea_field('comments', '45', '3', $comments ?? '', 'class="form-control" aria-label="' . HEADING_ORDER_COMMENTS . '"') ?>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="alpine-checkout-aside sticky-top">
        <?php
        $alpine_summary_no_sticky = true;
        require $template->get_template_dir('tpl_modules_alpine_checkout_summary.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_alpine_checkout_summary.php';
        ?>

        <?php if (DISPLAY_CONDITIONS_ON_CHECKOUT === 'true') { ?>
        <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mt-3">
          <h2 class="h6 fw-bold mb-2"><?= TABLE_HEADING_CONDITIONS ?></h2>
          <div class="small text-muted mb-2"><?= TEXT_CONDITIONS_DESCRIPTION ?></div>
          <label class="alpine-choice d-flex align-items-start gap-2 mb-0" for="conditions">
            <?= zen_draw_checkbox_field('conditions', '1', (isset($_SESSION['conditions']) && $_SESSION['conditions'] === '1'), 'id="conditions" class="form-check-input mt-1" required') ?>
            <span><?= TEXT_CONDITIONS_CONFIRM ?></span>
          </label>
        </div>
        <?php } ?>

        <div class="alpine-checkout-actions mt-3">
          <p class="mb-3 small text-muted"><strong><?= TITLE_CONTINUE_CHECKOUT_PROCEDURE ?></strong> <?= TEXT_CONTINUE_CHECKOUT_PROCEDURE ?></p>
          <button type="submit" class="btn btn-dark btn-dark-chunky text-white w-100 button_continue_checkout" onclick="submitFunction(<?= (float)($gv_balance ?? 0) ?>, <?= (float)$order->info['total'] ?>)"><?= BUTTON_CONTINUE_ALT ?></button>
        </div>
      </div>
    </div>
  </div>
  </form>
</section>
