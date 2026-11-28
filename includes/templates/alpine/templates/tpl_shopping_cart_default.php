<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=shopping_cart.
 * Displays shopping-cart contents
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
<section class="mt-5 container alpine-cart-page">
  <h1 class="mb-6 display-5 fw-bold text-center"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('shopping_cart') > 0) {
      echo $messageStack->output('shopping_cart');
  } ?>
  <?php if (!empty($flagAnyOutOfStock)) { ?>
  <div class="alert alert-warning"><?= (STOCK_ALLOW_CHECKOUT == 'true') ? OUT_OF_STOCK_CAN_CHECKOUT : OUT_OF_STOCK_CANT_CHECKOUT ?></div>
  <?php } ?>
  <?php if (!empty($flagHasCartContents)) { ?>
  <?= zen_draw_form('cart_quantity', zen_href_link(FILENAME_SHOPPING_CART, 'action=update_product', $request_type), 'post', 'id="shoppingCartForm"') ?>
  <div class="row g-4 g-md-8">
    <div class="col-12 col-lg-6 col-xl-7">
      <div class="table-responsive">
        <table class="table alpine-cart-table align-middle">
          <thead>
            <tr>
              <th class="d-none d-sm-table-cell"></th>
              <th class="ps-sm-3"><?= TABLE_HEADING_PRODUCTS ?></th>
              <th><?= TABLE_HEADING_QUANTITY ?></th>
              <th></th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($productArray as $product) {
              $qtyVal = (string)$product['quantityField'];
              if (preg_match('/value="([^"]*)"/', $qtyVal, $m)) {
                  $qtyVal = $m[1];
              } else {
                  $qtyVal = '1';
              }
              $removeUrl = zen_href_link(FILENAME_SHOPPING_CART, 'action=remove_product&product_id=' . $product['id']);
          ?>
            <tr>
              <td class="d-none d-sm-table-cell">
                <?php if ($product['productsImage'] !== '') { ?>
                <a class="d-block bg-light p-3 f-w-20" href="<?= $product['linkProductsImage'] ?>"><?= $product['productsImage'] ?></a>
                <?php } ?>
              </td>
              <td>
                <div class="ps-sm-3">
                  <h6 class="mb-2 fw-bolder">
                    <a class="text-decoration-none text-body" href="<?= $product['linkProductsName'] ?>"><?= $product['productsName'] ?></a>
                    <?= $product['flagStockCheck'] ?>
                  </h6>
                  <?php if (!empty($product['attributes']) && is_array($product['attributes'])) { ?>
                  <small class="d-block text-muted">
                    <?php
                    // TEXT_OPTION_DIVIDER is intentional HTML (&nbsp;-&nbsp;); do not escape the whole line.
                    $bits = [];
                    foreach ($product['attributes'] as $attr) {
                        $bits[] = $attr['products_options_name'] . TEXT_OPTION_DIVIDER . nl2br($attr['products_options_values_name']);
                    }
                    echo implode(' / ', $bits);
                    ?>
                  </small>
                  <?php } ?>
                  <span class="small text-muted d-block mt-1"><?= $product['productsPriceEach'] ?> <?= TEXT_ALPINE_EACH ?></span>
                </div>
              </td>
              <td>
                <div class="px-sm-3">
                  <?php if (!empty($product['flagShowFixedQuantity'])) {
                      echo $product['showFixedQuantityAmount'];
                  } else { ?>
                  <input class="form-control form-control-sm text-center" style="max-width:4.5rem" type="text" name="cart_quantity[]" value="<?= zen_output_string_protected($qtyVal) ?>" inputmode="numeric" aria-label="<?= ARIA_EDIT_QTY_IN_CART ?>">
                  <?php }
                  echo zen_draw_hidden_field('products_id[]', $product['id']);
                  echo $product['showMinUnits'];
                  if (!empty($product['buttonDelete'])) { ?>
                  <a class="alpine-cart-remove d-inline-block mt-2 small text-muted text-decoration-underline" href="<?= $removeUrl ?>"><?= TEXT_ALPINE_REMOVE ?></a>
                  <?php } ?>
                </div>
              </td>
              <td class="f-h-0">
                <div class="d-flex justify-content-end align-items-start h-100">
                  <p class="fw-bolder mb-0"><?= $product['productsPrice'] ?></p>
                </div>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
      <div class="d-flex flex-wrap gap-2 mt-2">
        <button type="submit" class="btn btn-outline-dark"><?= TEXT_ALPINE_UPDATE ?></button>
        <a class="btn btn-link text-decoration-none" href="<?= zen_href_link(FILENAME_DEFAULT) ?>"><?= BUTTON_CONTINUE_SHOPPING_ALT ?></a>
      </div>
    </div>
    <div class="col-12 col-lg-6 col-xl-5">
      <div class="bg-dark p-4 p-md-5 text-white">
        <h3 class="fs-3 fw-bold m-0 text-center"><?= TEXT_ALPINE_ORDER_SUMMARY ?></h3>
        <div class="py-3 border-bottom-white-opacity">
          <div class="d-flex justify-content-between align-items-center mb-2 flex-column flex-sm-row">
            <p class="m-0 fw-bolder fs-6"><?= TEXT_ALPINE_SUBTOTAL ?></p>
            <p class="m-0 fs-6 fw-bolder"><?= $cartShowTotal ?></p>
          </div>
          <div class="d-flex justify-content-between align-items-center flex-column flex-sm-row mt-3 m-sm-0">
            <p class="m-0 fw-bolder fs-6"><?= TEXT_ALPINE_SHIPPING ?></p>
            <span class="text-white opacity-75 small"><?= TEXT_ALPINE_SHIPPING_AT_CHECKOUT ?></span>
          </div>
        </div>
        <div class="py-3 border-bottom-white-opacity">
          <div class="d-flex justify-content-between align-items-center flex-column flex-sm-row">
            <p class="m-0 fs-5 fw-bold"><?= TEXT_ALPINE_GRAND_TOTAL ?></p>
            <p class="mt-3 m-sm-0 fs-5 fw-bold"><?= $cartShowTotal ?></p>
          </div>
        </div>
        <a href="<?= zen_href_link(FILENAME_CHECKOUT_SHIPPING, '', 'SSL') ?>" class="btn btn-white w-100 text-center mt-3" role="button">
          <i class="bi bi-shield-lock align-bottom"></i> <?= TEXT_ALPINE_PROCEED_CHECKOUT ?>
        </a>
      </div>
    </div>
  </div>
  </form>
  <?php } else { ?>
  <div class="text-center py-5">
    <p class="lead alpine-text-subtle"><?= TEXT_ALPINE_EMPTY_CART ?></p>
    <a class="btn btn-dark text-white" href="<?= zen_href_link(FILENAME_DEFAULT) ?>"><?= BUTTON_CONTINUE_SHOPPING_ALT ?></a>
  </div>
  <?php } ?>
</section>
