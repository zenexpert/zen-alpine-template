<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=product_info.
 * Displays details of a typical product
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 6 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
// Only normalize fields that this template escapes on output (name is echoed raw like core).
$products_model = alpine_plain($products_model ?? '');
$manufacturers_name = alpine_plain($manufacturers_name ?? '');
$alpine_tabs = [];
if (alpine_on('TAB_DESCRIPTION')) {
    $alpine_tabs['details'] = TEXT_ALPINE_DESCRIPTION_TAB;
}
if (alpine_on('TAB_REVIEWS')) {
    $alpine_tabs['reviews'] = TEXT_ALPINE_REVIEWS_TAB;
}
if (alpine_on('TAB_DELIVERY')) {
    $alpine_tabs['delivery'] = TEXT_ALPINE_DELIVERY_TAB;
}
if (alpine_on('TAB_RETURNS')) {
    $alpine_tabs['returns'] = TEXT_ALPINE_RETURNS_TAB;
}
$products_price = zen_get_products_display_price((int)$_GET['products_id']);
$alpine_show_qty = !isset($products_qty_box_status) || ((int)$products_qty_box_status !== 0 && (int)($products_quantity_order_max ?? 0) !== 1);
$alpine_qty_min = (float)zen_get_products_quantity_order_min((int)$_GET['products_id']);
if ($alpine_qty_min < 1) {
    $alpine_qty_min = 1;
}
$alpine_qty_val = (int)$products_get_buy_now_qty;
if ($alpine_qty_val < $alpine_qty_min) {
    $alpine_qty_val = (int)ceil($alpine_qty_min);
}
$alpine_qty_max = (float)($products_quantity_order_max ?? 0);
$share_url = zen_href_link(zen_get_info_page((int)$_GET['products_id']), 'products_id=' . (int)$_GET['products_id'], $request_type, false);

$display_product_model = (($flag_show_product_info_model ?? '') == '1' && $products_model !== '');
$display_product_weight = (($flag_show_product_info_weight ?? '') == '1' && !empty($products_weight) && (float)$products_weight != 0);
$display_product_quantity = (($flag_show_product_info_quantity ?? '') == '1');
$display_product_manufacturer = (($flag_show_product_info_manufacturer ?? '') == '1' && !empty($manufacturers_name));
$display_in_cart_qty = (($flag_show_product_info_in_cart_qty ?? '') == '1' && !empty($_SESSION['cart']) && $_SESSION['cart']->in_cart($_GET['products_id']));
$display_date_available = !empty($products_date_available)
    && $products_date_available > date('Y-m-d H:i:s')
    && (($flag_show_product_info_date_available ?? '') == '1');
$display_date_added = !$display_date_available
    && (($flag_show_product_info_date_added ?? '') == '1')
    && !empty($products_date_added);
$display_product_url = !empty($products_url) && (($flag_show_product_info_url ?? '') == '1');
$display_free_shipping = !empty($flag_show_product_info_free_shipping)
    && function_exists('zen_get_product_is_always_free_shipping')
    && zen_get_product_is_always_free_shipping($products_id_current ?? (int)$_GET['products_id']);
$display_ask = !empty($flag_show_ask_a_question);

$additional_details = [];
$zco_notifier->notify('NOTIFY_PRODUCT_INFO_DISPLAY_DETAILS', [], $additional_details);
$has_meta_details = $display_product_model || $display_product_weight || $display_product_quantity
    || $display_product_manufacturer || $display_in_cart_qty || $display_date_available
    || $display_date_added || $display_product_url || $display_free_shipping || $display_ask
    || count($additional_details) !== 0;

$define_delivery = zen_get_file_directory(DIR_WS_LANGUAGES . $_SESSION['language'] . '/html_includes/', 'define_productinfo_delivery.php', false);
$define_returns = zen_get_file_directory(DIR_WS_LANGUAGES . $_SESSION['language'] . '/html_includes/', 'define_productinfo_returns.php', false);
?>
<section class="container py-4 alpine-product-info">
  <?php if ($messageStack->size('product_info') > 0) {
      echo $messageStack->output('product_info');
  } ?>
  <div class="row g-5">
    <div class="col-12 col-lg-7">
      <?php require $template->get_template_dir('/tpl_modules_main_product_image.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_main_product_image.php'; ?>
    </div>
    <div class="col-12 col-lg-5">
      <h1 class="mb-2 fs-2 fw-bold"><?= $products_name ?></h1>
      <div class="mb-3"><?= $products_price ?></div>

      <?php if ($has_meta_details) { ?>
      <ul class="list-unstyled alpine-product-meta small mb-4">
        <?php if ($display_product_manufacturer) { ?>
        <li class="mb-1"><span class="fw-semibold text-body"><?= TEXT_PRODUCT_MANUFACTURER ?></span> <?= zen_output_string_protected($manufacturers_name) ?></li>
        <?php } ?>
        <?php if ($display_product_model) { ?>
        <li class="mb-1"><span class="fw-semibold text-body"><?= TEXT_PRODUCT_MODEL ?></span> <?= zen_output_string_protected($products_model) ?></li>
        <?php } ?>
        <?php if ($display_product_weight) { ?>
        <li class="mb-1"><span class="fw-semibold text-body"><?= TEXT_PRODUCT_WEIGHT ?></span> <?= $products_weight . TEXT_PRODUCT_WEIGHT_UNIT ?></li>
        <?php } ?>
        <?php if ($display_product_quantity) { ?>
        <li class="mb-1"><span class="fw-semibold text-body"><?= (int)$products_quantity ?></span><?= TEXT_PRODUCT_QUANTITY ?></li>
        <?php } ?>
        <?php if ($display_in_cart_qty) { ?>
        <li class="mb-1"><?= PRODUCTS_ORDER_QTY_TEXT_IN_CART . (int)$_SESSION['cart']->get_quantity($_GET['products_id']) ?></li>
        <?php } ?>
        <?php if ($display_date_available) { ?>
        <li class="mb-1"><?= sprintf(TEXT_DATE_AVAILABLE, zen_date_long($products_date_available)) ?></li>
        <?php } elseif ($display_date_added) { ?>
        <li class="mb-1"><?= sprintf(TEXT_DATE_ADDED, zen_date_long($products_date_added)) ?></li>
        <?php } ?>
        <?php if ($display_free_shipping) { ?>
        <li class="mb-1 text-success"><?= defined('TEXT_PRODUCT_FREE_SHIPPING_ICON') ? TEXT_PRODUCT_FREE_SHIPPING_ICON : 'Free Shipping' ?></li>
        <?php } ?>
        <?php if ($display_product_url) { ?>
        <li class="mb-1"><?= sprintf(TEXT_MORE_INFORMATION, zen_href_link(FILENAME_REDIRECT, 'action=product&products_id=' . zen_output_string_protected($_GET['products_id']), 'NONSSL', true, false)) ?></li>
        <?php } ?>
        <?php foreach ($additional_details as $next_detail) { ?>
        <li class="mb-1"><?= $next_detail ?></li>
        <?php } ?>
        <?php if ($display_ask) { ?>
        <li class="mb-1 mt-2">
          <a class="fw-semibold text-decoration-none" href="<?= zen_href_link(FILENAME_ASK_A_QUESTION, 'pID=' . (int)$_GET['products_id'], 'SSL') ?>"><?= ASK_A_QUESTION ?></a>
        </li>
        <?php } ?>
      </ul>
      <?php } ?>

      <?php
      // Build Alpine ATC markup, then pass through zen_get_buy_now_button() so
      // sold-out / call-for-price / approval cases (and BISN via NOTIFY_ZEN_SOLD_OUT_IMAGE)
      // can replace it while buyable products keep this template's
      // qty stepper + styling unchanged.
      //
      // Stock UI follows Configuration -> Stock:
      // - SHOW_PRODUCTS_SOLD_OUT_IMAGE = 1 -> sold-out control (+ BISN) when qty <= 0
      // - SHOW_PRODUCTS_SOLD_OUT_IMAGE = 0 -> keep Alpine ATC even when qty <= 0
      //   (allows add-to-cart when out of stock; STOCK_ALLOW_CHECKOUT is separate
      //   and only applies later in cart/checkout).
      $alpine_atc = '<input type="hidden" name="products_id" value="' . (int)$_GET['products_id'] . '">';
      $alpine_atc .= '<div class="d-flex justify-content-between align-items-stretch gap-2 mt-3 alpine-atc-row">';
      if ($alpine_show_qty) {
          $alpine_atc .= '<div class="alpine-qty-stepper input-group flex-shrink-0" data-alpine-qty'
              . ' data-min="' . zen_output_string_protected((string)$alpine_qty_min) . '"'
              . (($alpine_qty_max > 0) ? ' data-max="' . (int)$alpine_qty_max . '"' : '')
              . '>';
          $alpine_atc .= '<button type="button" class="btn btn-outline-dark alpine-qty-btn alpine-qty-minus" aria-label="'
              . zen_output_string_protected(TEXT_ALPINE_QTY_MINUS) . '">-</button>';
          $alpine_atc .= zen_draw_input_field(
              'cart_quantity',
              (string)$alpine_qty_val,
              'class="form-control text-center alpine-atc-qty-input" inputmode="numeric" min="'
                  . (int)$alpine_qty_min . '"'
                  . (($alpine_qty_max > 0) ? ' max="' . (int)$alpine_qty_max . '"' : '')
                  . ' aria-label="' . zen_output_string_protected(TEXT_ALPINE_QTY) . '"'
          );
          $alpine_atc .= '<button type="button" class="btn btn-outline-dark alpine-qty-btn alpine-qty-plus" aria-label="'
              . zen_output_string_protected(TEXT_ALPINE_QTY_PLUS) . '">+</button>';
          $alpine_atc .= '</div>';
      } else {
          $alpine_atc .= '<input type="hidden" name="cart_quantity" value="1">';
      }
      $alpine_atc .= '<button type="submit" class="btn btn-dark btn-dark-chunky flex-grow-1 text-white alpine-atc-btn">'
          . TEXT_ALPINE_ADD_TO_CART . '</button>';
      $alpine_atc .= '</div>';
      if ($alpine_show_qty) {
          $alpine_atc .= zen_get_products_quantity_min_units_display((int)$_GET['products_id']);
      }
      $alpine_display_button = zen_get_buy_now_button((int)$_GET['products_id'], $alpine_atc);
      $alpine_atc_is_buyable = ($alpine_display_button === $alpine_atc);
      ?>
      <?php if (CUSTOMERS_APPROVAL === '3' && TEXT_LOGIN_FOR_PRICE_BUTTON_REPLACE_SHOWROOM === '') { ?>
        <?php /* showroom: no cart controls */ ?>
      <?php } else { ?>
      <?= zen_draw_form('cart_quantity', zen_href_link(zen_get_info_page($_GET['products_id']), zen_get_all_get_params(['action']) . 'action=add_product', $request_type), 'post', 'enctype="multipart/form-data" id="addToCartForm"') ?>
      <?php if ($pr_attr->fields['total'] > 0) {
          require $template->get_template_dir('/tpl_modules_attributes.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_attributes.php';
      } ?>
      <?php
      if (!empty($products_discount_type) && (int)$products_discount_type !== 0) {
          $qdTpl = $template->get_template_dir('/tpl_modules_products_quantity_discounts.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_products_quantity_discounts.php';
          if (is_file($qdTpl)) {
              require $qdTpl;
          }
      }
      ?>
      <?php if ($alpine_atc_is_buyable) {
          echo $alpine_display_button;
      } else {
          // Sold-out / call-for-price / login - keep Alpine spacing; content from zen_get_buy_now_button (+ BISN).
          echo '<div class="mt-3 alpine-atc-alt">' . $alpine_display_button . '</div>';
      } ?>
      </form>
      <?php } ?>
      <?php if (alpine_on('PRODUCT_SHARE')) { ?>
      <div class="my-4">
        <div class="d-flex align-items-center">
          <p class="fw-bolder lh-1 mb-0 me-3"><?= TEXT_ALPINE_SHARE ?></p>
          <ul class="list-unstyled d-flex gap-2 mb-0">
            <li><a class="text-decoration-none" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($share_url) ?>" target="_blank" rel="noopener" aria-label="<?= TEXT_ALPINE_SHARE_FACEBOOK ?>"><i class="bi bi-facebook" aria-hidden="true"></i></a></li>
            <li><a class="text-decoration-none" href="https://twitter.com/intent/tweet?url=<?= urlencode($share_url) ?>" target="_blank" rel="noopener" aria-label="<?= TEXT_ALPINE_SHARE_X ?>"><i class="bi bi-twitter-x" aria-hidden="true"></i></a></li>
            <li><a class="text-decoration-none" href="https://pinterest.com/pin/create/button/?url=<?= urlencode($share_url) ?>" target="_blank" rel="noopener" aria-label="<?= TEXT_ALPINE_SHARE_PINTEREST ?>"><i class="bi bi-pinterest" aria-hidden="true"></i></a></li>
          </ul>
        </div>
      </div>
      <?php } ?>
      <div class="bg-light rounded py-2 px-3">
        <p class="mb-0 small"><i class="bi bi-truck"></i> <?= TEXT_ALPINE_DELIVERY_NOTE ?></p>
      </div>
    </div>
  </div>
</section>
<?php if ($alpine_tabs) { ?>
<section class="mt-5 pt-4 border-top">
  <div class="container">
    <ul class="nav justify-content-center nav-tabs nav-tabs-border mb-4" id="alpineProductTabs" role="tablist">
      <?php $first = true; foreach ($alpine_tabs as $id => $label) { ?>
      <li class="nav-item mx-sm-3" role="presentation">
        <button class="nav-link fs-5 fw-bolder nav-link-underline px-0<?= $first ? ' active' : '' ?>" type="button" data-bs-toggle="tab" data-bs-target="#alpine-tab-<?= $id ?>" role="tab" aria-controls="alpine-tab-<?= $id ?>" aria-selected="<?= $first ? 'true' : 'false' ?>"><?= $label ?></button>
      </li>
      <?php $first = false; } ?>
    </ul>
    <div class="tab-content">
      <?php $alpine_tab_first = true; if (isset($alpine_tabs['details'])) { ?>
      <div class="tab-pane fade<?= $alpine_tab_first ? ' show active' : '' ?> py-4" id="alpine-tab-details" role="tabpanel">
        <div class="content"><?= stripslashes($products_description) ?></div>
      </div>
      <?php $alpine_tab_first = false; } ?>
      <?php if (isset($alpine_tabs['reviews'])) { ?>
      <div class="tab-pane fade<?= $alpine_tab_first ? ' show active' : '' ?> py-4" id="alpine-tab-reviews" role="tabpanel">
        <?php
        $review_count = (isset($reviews) && is_object($reviews)) ? (int)$reviews->fields['count'] : 0;
        if ($review_count > 0) {
            echo '<p>' . TEXT_CURRENT_REVIEWS . ' ' . $review_count . '</p>';
            echo '<p><a class="btn btn-outline-dark" href="' . zen_href_link(FILENAME_PRODUCT_REVIEWS, zen_get_all_get_params()) . '">' . BUTTON_REVIEWS_ALT . '</a></p>';
        } else {
            echo '<p class="alpine-text-subtle">' . TEXT_ALPINE_NO_REVIEWS . '</p>';
        }
        echo '<p><a class="btn btn-dark text-white" href="' . zen_href_link(FILENAME_PRODUCT_REVIEWS_WRITE, zen_get_all_get_params()) . '">' . TEXT_ALPINE_WRITE_REVIEW . '</a></p>';
        ?>
      </div>
      <?php $alpine_tab_first = false; } ?>
      <?php if (isset($alpine_tabs['delivery'])) { ?>
      <div class="tab-pane fade<?= $alpine_tab_first ? ' show active' : '' ?> py-4" id="alpine-tab-delivery" role="tabpanel">
        <div class="content">
          <?php if (is_file($define_delivery)) {
              require $define_delivery;
          } ?>
        </div>
      </div>
      <?php $alpine_tab_first = false; } ?>
      <?php if (isset($alpine_tabs['returns'])) { ?>
      <div class="tab-pane fade<?= $alpine_tab_first ? ' show active' : '' ?> py-4" id="alpine-tab-returns" role="tabpanel">
        <div class="content">
          <?php if (is_file($define_returns)) {
              require $define_returns;
          } ?>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>
<?php } ?>
<?php
require $template->get_template_dir('tpl_modules_also_purchased_products.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_also_purchased_products.php';
?>
