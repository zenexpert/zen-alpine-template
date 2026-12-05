<?php
/**
 * Module Template
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 5 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
require DIR_WS_MODULES . zen_get_module_directory(FILENAME_MAIN_PRODUCT_IMAGE);
$alpine_main_medium = $products_image_medium ?? '';
$alpine_main_large = $products_image_large ?? '';
require DIR_WS_MODULES . zen_get_module_directory('additional_images.php');
$alpine_image_name = alpine_plain($products_name ?? '');
$medW = defined('MEDIUM_IMAGE_WIDTH') ? MEDIUM_IMAGE_WIDTH : '';
$medH = defined('MEDIUM_IMAGE_HEIGHT') ? MEDIUM_IMAGE_HEIGHT : '';
$lrgW = defined('LARGE_IMAGE_MAX_WIDTH') ? LARGE_IMAGE_MAX_WIDTH : '';
$lrgH = defined('LARGE_IMAGE_MAX_HEIGHT') ? LARGE_IMAGE_MAX_HEIGHT : '';
$thumbW = defined('SMALL_IMAGE_WIDTH') ? SMALL_IMAGE_WIDTH : '';
$thumbH = defined('SMALL_IMAGE_HEIGHT') ? SMALL_IMAGE_HEIGHT : '';
$alpine_slides = [];
$alpine_seen = [];
$alpine_add = function ($src, $full) use (&$alpine_slides, &$alpine_seen) {
    $src = (string)$src;
    $full = (string)($full !== '' ? $full : $src);
    if ($src === '' || isset($alpine_seen[$src])) {
        return;
    }
    $alpine_seen[$src] = true;
    $alpine_slides[] = ['src' => $src, 'full' => $full];
};
if ($alpine_main_medium !== '') {
    // Resolve via Image Handler / zen_image pipeline (raw medium|large paths 404 until IH caches them).
    $medSrc = alpine_image_src($alpine_main_medium, $alpine_image_name, $medW, $medH);
    $lrgSrc = alpine_image_src(
        $alpine_main_large !== '' ? $alpine_main_large : $alpine_main_medium,
        $alpine_image_name,
        $lrgW,
        $lrgH
    );
    $alpine_add($medSrc, $lrgSrc !== '' ? $lrgSrc : $medSrc);
} elseif (!empty($products_image)) {
    $base = DIR_WS_IMAGES . $products_image;
    $alpine_add(
        alpine_image_src($base, $alpine_image_name, $medW, $medH),
        alpine_image_src($base, $alpine_image_name, $lrgW, $lrgH)
    );
}
if (!empty($modal_images) && is_array($modal_images)) {
    foreach ($modal_images as $row) {
        $base = (string)($row['base_image'] ?? '');
        $large = (string)($row['products_image_large'] ?? $base);
        $alpine_add(
            alpine_image_src($base, $alpine_image_name, $thumbW, $thumbH),
            alpine_image_src($large, $alpine_image_name, $lrgW, $lrgH)
        );
    }
}
$alpine_multi = count($alpine_slides) > 1;
if ($alpine_slides === []) {
    echo '<div class="bg-light p-5 text-center text-muted">' . zen_output_string_protected($alpine_image_name) . '</div>';
    return;
}
$alt = zen_output_string_protected($alpine_image_name);
?>
<div class="row g-2 alpine-product-gallery" data-alpine-gallery>
<?php if ($alpine_multi) { ?>
  <div class="col-2">
    <div class="swiper-container gallery-thumbs-vertical pb-4 h-100">
      <div class="swiper-wrapper">
        <?php foreach ($alpine_slides as $idx => $slide) { ?>
        <div class="swiper-slide bg-light h-auto<?= $idx === 0 ? ' swiper-slide-thumb-active' : '' ?>">
          <picture>
            <img class="img-fluid mx-auto d-table" src="<?= zen_output_string_protected($slide['src']) ?>" alt="<?= $alt ?>">
          </picture>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
  <div class="col-10">
    <div class="swiper-container gallery-top-vertical">
<?php } else { ?>
  <div class="col-12">
    <div class="swiper-container gallery-top-vertical">
<?php } ?>
      <div class="swiper-wrapper">
        <?php foreach ($alpine_slides as $slide) {
            $full = zen_output_string_protected($slide['full']);
            $src = zen_output_string_protected($slide['src']);
        ?>
        <div class="swiper-slide bg-white h-auto">
          <a class="alpine-gallery-zoom d-table mx-auto" href="<?= $full ?>" data-alpine-lightbox data-gallery="product" title="<?= $alt ?>">
            <picture>
              <img class="img-fluid d-table mx-auto" src="<?= $src ?>" alt="<?= $alt ?>">
            </picture>
          </a>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
