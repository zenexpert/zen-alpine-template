<?php
/**
 * Product card markup. Vars from alpine_product_card(): $alpine_card
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$c = $alpine_card ?? [];
$link = (string)($c['link'] ?? '#');
$name = (string)($c['name'] ?? '');
$img = (string)($c['img'] ?? '');
$price = (string)($c['price'] ?? '');
$badge = (string)($c['badge'] ?? '');
$showBuy = !empty($c['show_buy']);
$buyHtml = (string)($c['buy_html'] ?? '');
?>
<div class="card position-relative h-100 w-100 card-listing hover-trigger"><?= $badge ?>
  <div class="card-header">
    <a class="d-block" href="<?= $link ?>">
      <picture class="position-relative overflow-hidden d-block bg-light alpine-card-media"><?= $img ?></picture>
    </a>
  </div>
  <div class="card-body px-0 text-center d-flex flex-column">
    <a class="mb-0 mx-2 mx-md-3 fs-p alpine-card-title text-decoration-none d-block text-center" href="<?= $link ?>"><?= $name ?></a>
    <div class="alpine-price d-flex justify-content-center align-items-center mt-2 flex-wrap gap-2"><?= $price ?></div>
    <?php if ($showBuy && $buyHtml !== '') { ?>
    <div class="alpine-card-actions mt-3 px-2"><?= $buyHtml ?></div>
    <?php } ?>
  </div>
</div>
