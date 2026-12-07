<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=checkout_shipping.
 * Displays allowed shipping modules for selection by customer.
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
?>
<section class="alpine-checkout container py-4" id="checkoutShipping">
  <h1 class="h2 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('checkout_shipping') > 0) echo $messageStack->output('checkout_shipping'); ?>
  <?= tpl_checkout_shipping_default . phpzen_draw_form('checkout_address', zen_href_link(FILENAME_CHECKOUT_SHIPPING, '', 'SSL'), 'post', 'class="alpine-checkout-form"') . zen_draw_hidden_field('action', 'process') ?>
  <div class="row g-4 g-lg-5">
    <div class="col-lg-7">
      <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mb-3">
        <h2 class="h5 fw-bold mb-3"><?= TITLE_SHIPPING_ADDRESS ?></h2>
        <address class="mb-2"><?= zen_address_label($_SESSION['customer_id'], $_SESSION['sendto'], true, ' ', '<br>') ?></address>
        <p class="text-muted small mb-2"><?= TEXT_CHOOSE_SHIPPING_DESTINATION ?></p>
        <?php if ($displayAddressEdit) { ?>
        <a class="fw-semibold text-decoration-none" href="<?= $editShippingButtonLink ?>"><?= BUTTON_CHANGE_ADDRESS_ALT ?></a>
        <?php } ?>
      </div>

      <div class="alpine-checkout-block border rounded-3 p-3 p-lg-4 mb-3">
        <h2 class="h5 fw-bold mb-3"><?= (zen_count_shipping_modules() > 0) ? HEADING_SHIPPING_METHOD : TITLE_NO_SHIPPING_AVAILABLE ?></h2>
        <?php if (zen_count_shipping_modules() > 0) { ?>
          <?php if ($free_shipping == true) { ?>
          <p class="fw-semibold mb-1"><?= FREE_SHIPPING_TITLE ?></p>
          <p class="mb-0"><?= sprintf(FREE_SHIPPING_DESCRIPTION, $currencies->format(MODULE_ORDER_TOTAL_SHIPPING_FREE_SHIPPING_OVER)) ?></p>
          <?= zen_draw_hidden_field('shipping', 'free_free') ?>
          <?php } else { ?>
          <p class="text-muted small"><?= (sizeof($quotes) > 1) ? TEXT_CHOOSE_SHIPPING_METHOD : TEXT_ENTER_SHIPPING_INFORMATION ?></p>
          <div class="alpine-shipping-methods">
            <?php for ($i = 0, $n = sizeof($quotes); $i < $n; $i++) {
                if (empty($quotes[$i]['module'])) continue; ?>
            <div class="alpine-ship-module mb-3">
              <div class="fw-semibold mb-2"><?= $quotes[$i]['module'] ?><?php if (!empty($quotes[$i]['icon'])) echo ' ' . $quotes[$i]['icon']; ?></div>
              <?php if (isset($quotes[$i]['error'])) { ?>
              <p class="text-danger mb-0"><?= $quotes[$i]['error'] ?></p>
              <?php } else {
                  for ($j = 0, $n2 = sizeof($quotes[$i]['methods']); $j < $n2; $j++) {
                      $checked = isset($_SESSION['shipping']['id']) && $_SESSION['shipping']['id'] == $quotes[$i]['id'] . '_' . $quotes[$i]['methods'][$j]['id'];
                      $shipId = 'ship-' . $quotes[$i]['id'] . '-' . str_replace(' ', '-', $quotes[$i]['methods'][$j]['id']);
                      $shipValue = $quotes[$i]['id'] . '_' . $quotes[$i]['methods'][$j]['id'];
                      $shipCost = $currencies->format(zen_add_tax($quotes[$i]['methods'][$j]['cost'], $quotes[$i]['tax'] ?? 0));
              ?>
              <label class="alpine-choice d-flex align-items-center gap-2 py-2 border-bottom" for="<?= $shipId ?>">
                <?php if (($n > 1) || ($n2 > 1)) {
                    echo zen_draw_radio_field('shipping', $shipValue, $checked, 'id="' . $shipId . '" class="form-check-input mt-0"');
                } else {
                    echo zen_draw_hidden_field('shipping', $shipValue);
                } ?>
                <span class="flex-grow-1"><?= $quotes[$i]['methods'][$j]['title'] ?></span>
                <span class="fw-semibold text-nowrap"><?= $shipCost ?></span>
              </label>
              <?php }
              } ?>
            </div>
            <?php } ?>
          </div>
          <?php } ?>
        <?php } else { ?>
        <p class="mb-0"><?= TEXT_NO_SHIPPING_AVAILABLE ?></p>
        <?php } ?>
      </div>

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
        <?php $show_contact_us_instead_of_continue = $show_contact_us_instead_of_continue ?? false; ?>
        <div class="alpine-checkout-actions mt-3">
          <p class="mb-3 small text-muted"><strong><?= TITLE_CONTINUE_CHECKOUT_PROCEDURE ?></strong> <?= TEXT_CONTINUE_CHECKOUT_PROCEDURE ?></p>
          <?php if (empty($show_contact_us_instead_of_continue) || zen_count_shipping_modules() > 0) { ?>
          <button type="submit" class="btn btn-dark btn-dark-chunky text-white w-100"><?= BUTTON_CONTINUE_ALT ?></button>
          <?php } else { ?>
          <a class="btn btn-dark btn-dark-chunky text-white w-100" href="<?= zen_href_link(FILENAME_CONTACT_US, '', 'SSL') ?>"><?= BUTTON_CONTACT_US_TEXT ?></a>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
  </form>
</section>
