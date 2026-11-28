<?php
/**
 * Listing / card ATC controls. Vars from alpine_listing_buy_button(): $alpine_buy
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$b = $alpine_buy ?? [];
$mode = (string)($b['mode'] ?? 'more');
$href = (string)($b['href'] ?? '#');
$buyLink = (string)($b['buy_link'] ?? '#');
$moreLabel = (string)($b['more_label'] ?? MORE_INFO_TEXT);
$id = (int)($b['id'] ?? 0);
$qty = (int)($b['qty'] ?? 1);
$formAction = (string)($b['form_action'] ?? '');
?>
<?php if ($mode === 'more') { ?>
<a class="btn btn-outline-dark btn-sm w-100" href="<?= $href ?>"><?= $moreLabel ?></a>
<?php } elseif ($mode === 'buy') { ?>
<a class="btn btn-dark btn-sm text-white w-100 alpine-buy-now" href="<?= $buyLink ?>"><?= TEXT_ALPINE_ADD_TO_CART ?></a>
<?php } elseif ($mode === 'multi_qty') { ?>
<label class="small text-muted d-block mb-1"><?= TEXT_PRODUCT_LISTING_MULTIPLE_ADD_TO_CART ?></label>
<input class="form-control form-control-sm text-center mx-auto alpine-multi-qty" type="text" name="products_id[<?= $id ?>]" value="0" size="4" inputmode="numeric" aria-label="<?= ARIA_QTY_ADD_TO_CART ?>" style="max-width:4.5rem">
<?php } elseif ($mode === 'qty_form') { ?>
<?= zen_draw_form('cart_quantity_' . $id, $formAction, 'post', 'class="alpine-card-atc"') ?>
  <div class="d-flex gap-2 justify-content-center align-items-center">
    <input class="form-control form-control-sm text-center" type="text" name="cart_quantity" value="<?= $qty ?>" maxlength="6" size="4" inputmode="numeric" aria-label="<?= ARIA_QTY_ADD_TO_CART ?>" style="max-width:4rem">
    <?= zen_draw_hidden_field('products_id', (string)$id) ?>
    <button type="submit" class="btn btn-dark btn-sm text-white"><?= TEXT_ALPINE_ADD_TO_CART ?></button>
  </div>
</form>
<?php } ?>
