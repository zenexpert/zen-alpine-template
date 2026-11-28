<?php
/**
 * Centerbox card action. Vars from alpine_centerbox_buy_button(): $alpine_buy
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$b = $alpine_buy ?? [];
$mode = (string)($b['mode'] ?? 'more');
$href = (string)($b['href'] ?? '#');
$buyLink = (string)($b['buy_link'] ?? '#');
$moreLabel = (string)($b['more_label'] ?? (defined('TEXT_ALPINE_VIEW_MORE') ? TEXT_ALPINE_VIEW_MORE : MORE_INFO_TEXT));
?>
<?php if ($mode === 'more') { ?>
<a class="btn btn-outline-dark btn-sm w-100" href="<?= $href ?>"><?= $moreLabel ?></a>
<?php } elseif ($mode === 'buy') { ?>
<a class="btn btn-dark btn-sm text-white w-100 alpine-buy-now" href="<?= $buyLink ?>"><?= TEXT_ALPINE_ADD_TO_CART ?></a>
<?php } ?>
