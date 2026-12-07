<?php
/**
 * Module Template - Alpine Instagram gallery
 *
 * Instagram-style image gallery block for the Alpine template footer/home.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$handle = ltrim(trim((string)alpine_cfg('INSTAGRAM_HANDLE', '')), '@');
$socialUrl = trim((string)alpine_cfg('SOCIAL_INSTAGRAM', ''));
if ($socialUrl !== '' && preg_match('#^https?://#i', $socialUrl)) {
    $profile = $socialUrl;
} elseif ($handle !== '') {
    $profile = 'https://www.instagram.com/' . rawurlencode($handle) . '/';
} else {
    $profile = '';
}
$banners = alpine_banners_in_group((string)alpine_cfg('INSTAGRAM_GROUP', 'alpine_insta'));
if (!$banners) {
    return;
}
$tiles = array_values($banners);
$useHeroLayout = count($tiles) >= 5;
$hero = $useHeroLayout ? array_shift($tiles) : null;
$inFooter = !empty($alpine_instagram_footer);
$wrapClass = $inFooter ? 'container pt-8 alpine-instagram alpine-instagram-footer' : 'container pt-8 pb-7 alpine-instagram';
$moreClass = $inFooter ? 'text-link-border fw-bolder m-0 text-white' : 'fw-bolder m-0 text-decoration-none text-dark';
$followClass = $inFooter ? 'alpine-footer-copy m-0' : 'text-muted m-0';
$defaultAlt = TEXT_ALPINE_INSTAGRAM;
?>
<div class="<?= $wrapClass ?>">
  <div class="row g-2">
    <?php if ($hero) {
        $href = !empty($hero['banners_url']) ? $hero['banners_url'] : ($profile !== '' ? $profile : '#');
        $alt = trim((string)($hero['banners_title'] ?? ''));
        if ($alt === '') {
            $alt = $defaultAlt;
        }
    ?>
    <div class="d-none d-md-block col-md-4">
      <a class="d-block" href="<?= zen_output_string_protected($href) ?>"<?= $href !== '#' ? ' target="_blank" rel="noopener"' : '' ?> aria-label="<?= zen_output_string_protected($alt) ?>">
        <?php
        if (!empty($hero['banners_image'])) {
            echo zen_image(DIR_WS_IMAGES . $hero['banners_image'], $alt, '', '', 'class="img-fluid w-100"');
        }
        ?>
      </a>
    </div>
    <div class="col-12 col-md-8">
      <div class="row g-2 row-cols-3 row-cols-sm-4">
        <?php foreach ($tiles as $banner) {
            $href = !empty($banner['banners_url']) ? $banner['banners_url'] : ($profile !== '' ? $profile : '#');
            $alt = trim((string)($banner['banners_title'] ?? ''));
            if ($alt === '') {
                $alt = $defaultAlt;
            }
        ?>
        <div class="col">
          <a href="<?= zen_output_string_protected($href) ?>" class="d-block ratio ratio-1x1 overflow-hidden bg-light"<?= $href !== '#' ? ' target="_blank" rel="noopener"' : '' ?> aria-label="<?= zen_output_string_protected($alt) ?>">
            <?php
            if (!empty($banner['banners_image'])) {
                echo zen_image(DIR_WS_IMAGES . $banner['banners_image'], $alt, 300, 300, 'class="object-fit-cover w-100 h-100"');
            }
            ?>
          </a>
        </div>
        <?php } ?>
      </div>
    </div>
    <?php } else { ?>
    <div class="col-12">
      <div class="row g-2 row-cols-3 row-cols-md-4 row-cols-lg-6">
        <?php foreach ($tiles as $banner) {
            $href = !empty($banner['banners_url']) ? $banner['banners_url'] : ($profile !== '' ? $profile : '#');
            $alt = trim((string)($banner['banners_title'] ?? ''));
            if ($alt === '') {
                $alt = $defaultAlt;
            }
        ?>
        <div class="col">
          <a href="<?= zen_output_string_protected($href) ?>" class="d-block ratio ratio-1x1 overflow-hidden bg-light"<?= $href !== '#' ? ' target="_blank" rel="noopener"' : '' ?> aria-label="<?= zen_output_string_protected($alt) ?>">
            <?php
            if (!empty($banner['banners_image'])) {
                echo zen_image(DIR_WS_IMAGES . $banner['banners_image'], $alt, 300, 300, 'class="object-fit-cover w-100 h-100"');
            }
            ?>
          </a>
        </div>
        <?php } ?>
      </div>
    </div>
    <?php } ?>
  </div>
  <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <p class="<?= $followClass ?>">
      <?php if ($handle !== '') { ?>
      <span class="text-lowercase">@<?= zen_output_string_protected($handle) ?></span>
      <?php } ?>
    </p>
    <?php if ($profile !== '') { ?>
    <a class="<?= $moreClass ?>" href="<?= zen_output_string_protected($profile) ?>" target="_blank" rel="noopener"><?= TEXT_ALPINE_INSTAGRAM_MORE ?> <i class="bi bi-box-arrow-up-right align-bottom" aria-hidden="true"></i></a>
    <?php } ?>
  </div>
</div>
