<?php
/**
 * Module Template - Alpine specials
 *
 * Home-page specials carousel / cards for the Alpine template.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$products = alpine_special_products(12);
if (!$products) {
    return;
}
?>
<section class="py-5 alpine-specials" data-aos="fade-in">
  <div class="container position-relative">
    <div class="mb-5">
      <p class="small fw-bolder text-uppercase tracking-wider mb-2 alpine-eyebrow"><?= TEXT_ALPINE_SPECIALS_EYEBROW ?></p>
      <h2 class="display-5 fw-bold mb-0"><?= TEXT_ALPINE_SPECIALS ?></h2>
    </div>
    <div class="swiper-container overflow-hidden position-relative"
         data-swiper
         data-options='{"spaceBetween":25,"roundLengths":true,"slidesPerView":1,"mousewheel":{"forceToAxis":true,"invert":false},"scrollbar":{"el":".alpine-specials-scrollbar","hide":false,"draggable":true},"navigation":{"nextEl":".alpine-specials-next","prevEl":".alpine-specials-prev"},"breakpoints":{"576":{"slidesPerView":1},"768":{"slidesPerView":2},"992":{"slidesPerView":3},"1200":{"slidesPerView":4}}}'>
      <div class="swiper-wrapper pb-5 pe-1">
        <?php foreach ($products as $p) { ?>
        <div class="swiper-slide d-flex h-auto">
          <?= alpine_product_card($p) ?>
        </div>
        <?php } ?>
        <div class="swiper-slide d-flex h-auto justify-content-center align-items-center">
          <a href="<?= zen_href_link(FILENAME_SPECIALS) ?>" class="d-flex text-decoration-none flex-column justify-content-center align-items-center text-body">
            <span class="btn btn-dark btn-icon mb-3"><i class="bi bi-arrow-right bi-lg lh-1"></i></span>
            <span class="lead fw-bolder"><?= TEXT_ALPINE_SEE_ALL ?></span>
          </a>
        </div>
      </div>
      <div class="swiper-scrollbar alpine-specials-scrollbar"></div>
    </div>
    <button type="button" class="swiper-btn swiper-disabled-hide alpine-specials-prev swiper-prev swiper-btn-side btn-icon bg-dark text-white shadow-lg" aria-label="<?= TEXT_ALPINE_CAROUSEL_PREV ?>"><i class="bi bi-chevron-left bi-lg" aria-hidden="true"></i></button>
    <button type="button" class="swiper-btn swiper-disabled-hide alpine-specials-next swiper-next swiper-btn-side swiper-btn-side-right btn-icon bg-dark text-white shadow-lg" aria-label="<?= TEXT_ALPINE_CAROUSEL_NEXT ?>"><i class="bi bi-chevron-right bi-lg" aria-hidden="true"></i></button>
  </div>
</section>
