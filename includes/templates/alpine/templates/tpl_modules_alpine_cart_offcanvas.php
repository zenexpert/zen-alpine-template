<?php
/**
 * Module Template - Alpine cart offcanvas
 *
 * Bootstrap offcanvas shopping cart panel used by the Alpine header.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 6 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$alpine_cart_products = $_SESSION['cart']->get_products();
?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCart" role="dialog" aria-modal="true" aria-labelledby="offcanvasCartLabel">
  <div class="offcanvas-header d-flex align-items-center">
    <h2 class="offcanvas-title h5 mb-0" id="offcanvasCartLabel"><?= TEXT_ALPINE_CART ?></h2>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="<?= TEXT_ALPINE_CLOSE ?>"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column">
    <?php if (!$alpine_cart_products) { ?>
    <p class="alpine-text-subtle"><?= TEXT_ALPINE_EMPTY_CART ?></p>
    <?php } else { ?>
    <div class="flex-grow-1 overflow-auto">
      <?php foreach ($alpine_cart_products as $item) {
          $pid = (int)$item['id'];
          $link = zen_href_link(zen_get_info_page($pid), 'products_id=' . $pid);
          $remove = zen_href_link(FILENAME_SHOPPING_CART, 'action=remove_product&product_id=' . urlencode($item['id']));
          $itemName = alpine_plain($item['name'] ?? '');
      ?>
      <div class="row mx-0 pb-3 mb-3 border-bottom align-items-center">
        <div class="col-4">
          <a href="<?= $link ?>"><?= zen_image(DIR_WS_IMAGES . $item['image'], $itemName, 80, 80, 'class="img-fluid"') ?></a>
        </div>
        <div class="col-8">
          <a class="fw-bolder text-decoration-none d-block" href="<?= $link ?>"><?= zen_output_string_protected($itemName) ?></a>
          <p class="small mb-1"><?= (int)$item['quantity'] ?> x <?= $currencies->display_price($item['final_price'], zen_get_tax_rate($item['tax_class_id']), 1) ?></p>
          <a class="small" href="<?= $remove ?>"><?= TEXT_ALPINE_REMOVE ?></a>
        </div>
      </div>
      <?php } ?>
    </div>
    <div class="border-top pt-3 mt-auto">
<?php
      // Optional extras (e.g. free-shipping bar)
      $alpine_cart_offcanvas_extras = '';
      $zco_notifier->notify('NOTIFY_ALPINE_CART_OFFCANVAS_BEFORE_FOOTER', $alpine_cart_products, $alpine_cart_offcanvas_extras);
      echo $alpine_cart_offcanvas_extras;
?>
      <div class="d-flex justify-content-between fw-bolder mb-3"><span><?= TEXT_ALPINE_SUBTOTAL ?></span><span><?= $currencies->format($_SESSION['cart']->show_total()) ?></span></div>
      <div class="d-grid gap-2">
        <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_SHOPPING_CART) ?>"><?= TEXT_ALPINE_VIEW_CART ?></a>
        <a class="btn btn-dark text-white" href="<?= zen_href_link(FILENAME_CHECKOUT_SHIPPING, '', 'SSL') ?>"><?= TEXT_ALPINE_CHECKOUT ?></a>
      </div>
    </div>
    <?php } ?>
  </div>
</div>
