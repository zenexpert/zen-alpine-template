<?php
/**
 * Module Template - Alpine slideshow
 *
 * Home-page hero slideshow for the Alpine template.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$slides = alpine_banners_in_group((string)alpine_cfg('SLIDESHOW_GROUP', 'alpine_slides'));
if (!$slides) {
    return;
}
$layout = strtolower((string)alpine_cfg('SLIDESHOW_LAYOUT', 'hero'));
$width = strtolower((string)alpine_cfg('SLIDESHOW_WIDTH', 'full'));
$showControls = alpine_on('SLIDESHOW_CONTROLS');
$showNavigation = alpine_on('SLIDESHOW_NAVIGATION');
$isHero = ($layout === 'hero');
$isBoxed = ($width === 'boxed');
$sectionClass = $isHero
    ? 'vh-75 position-relative bg-overlay-dark alpine-hero alpine-hero-overlay'
    : 'position-relative alpine-hero alpine-hero-below' . ($isBoxed ? ' py-4' : '');
$innerOpen = $isBoxed ? '<div class="container">' : '';
$innerClose = $isBoxed ? '</div>' : '';
$slideWrapClass = $isHero
    ? 'position-absolute z-index-1 top-0 bottom-0 start-0 end-0'
    : 'position-relative';
$slideHeightClass = $isHero ? 'w-100 h-100' : 'alpine-hero-below-slide w-100';

$swiperOpts = [
    'slidesPerView' => 1,
    'speed' => 1500,
    'loop' => true,
    'effect' => 'fade',
    'autoplay' => ['delay' => 5000],
];
if ($showControls) {
    $swiperOpts['navigation'] = [
        'nextEl' => '.alpine-slideshow-next',
        'prevEl' => '.alpine-slideshow-prev',
    ];
}
if ($showNavigation) {
    $swiperOpts['pagination'] = [
        'el' => '.alpine-slideshow-pagination',
        'clickable' => true,
    ];
}
$swiperJson = zen_output_string_protected(json_encode($swiperOpts, JSON_UNESCAPED_SLASHES));
?>
<?= $innerOpen ?>
<section class="<?= $sectionClass ?>">
  <div class="<?= $slideWrapClass ?>">
    <div class="swiper-container overflow-hidden bg-light w-100<?= $isHero ? ' h-100' : '' ?>" data-swiper data-options='<?= $swiperJson ?>'>
      <div class="swiper-wrapper">
        <?php foreach ($slides as $banner) {
            $title = trim((string)($banner['banners_title'] ?? ''));
            $html = trim((string)($banner['banners_html_text'] ?? ''));
            $url = trim((string)($banner['banners_url'] ?? ''));
            $imgFile = trim((string)($banner['banners_image'] ?? ''));
            $bannerId = (int)($banner['banners_id'] ?? 0);
            $href = '';
            if ($url !== '' && $bannerId > 0) {
                $href = zen_href_link(FILENAME_REDIRECT, 'action=banner&goto=' . $bannerId);
            }
            $target = (!empty($banner['banners_open_new_windows']) && (string)$banner['banners_open_new_windows'] === '1')
                ? ' target="_blank" rel="noopener"'
                : '';
            if ($bannerId > 0 && function_exists('zen_update_banner_display_count')) {
                zen_update_banner_display_count($bannerId);
            }
            $imgHtml = '';
            if ($imgFile !== '') {
                $imgHtml = zen_image(DIR_WS_IMAGES . $imgFile, $title, '', '', 'class="alpine-slide-img"');
            }
        ?>
        <div class="swiper-slide position-relative">
          <div class="<?= $slideHeightClass ?> bg-img-cover bg-pos-center-center position-relative d-flex align-items-center">
            <?php if ($imgHtml !== '') { ?>
            <div class="alpine-slide-media position-absolute top-0 bottom-0 start-0 end-0"><?= $imgHtml ?></div>
            <?php } ?>
            <?php if ($html !== '' || $href !== '') { ?>
            <div class="container position-relative z-index-10">
              <div class="alpine-slide-caption text-white <?= $isHero ? 'text-center mx-auto' : '' ?>" style="max-width:42rem">
                <?php if ($html !== '') {
                    // Keep a single document h1 (page-level); demote banner headings.
                    $slideHtml = preg_replace('/<h1(\b[^>]*)>/i', '<h2$1>', $html);
                    $slideHtml = preg_replace('/<\/h1>/i', '</h2>', (string)$slideHtml);
                ?>
                <div class="alpine-slide-html"><?= $slideHtml ?></div>
                <?php } ?>
                <?php if ($href !== '') { ?>
                <a class="btn btn-dark btn-dark-chunky text-white mt-3" href="<?= zen_output_string_protected($href) ?>"<?= $target ?>><span><?= TEXT_ALPINE_VIEW_MORE ?> <i class="bi bi-arrow-right align-middle fw-bold" aria-hidden="true"></i></span></a>
                <?php } ?>
              </div>
            </div>
            <?php } ?>
          </div>
        </div>
        <?php } ?>
      </div>
      <?php if ($showNavigation) { ?>
      <div class="swiper-pagination alpine-slideshow-pagination"></div>
      <?php } ?>
    </div>
    <?php if ($showControls) { ?>
    <button type="button" class="swiper-btn alpine-slideshow-prev swiper-prev swiper-btn-side btn-icon bg-dark text-white shadow-lg" aria-label="<?= TEXT_ALPINE_SLIDESHOW_PREV ?>"><i class="bi bi-chevron-left bi-lg" aria-hidden="true"></i></button>
    <button type="button" class="swiper-btn alpine-slideshow-next swiper-next swiper-btn-side swiper-btn-side-right btn-icon bg-dark text-white shadow-lg" aria-label="<?= TEXT_ALPINE_SLIDESHOW_NEXT ?>"><i class="bi bi-chevron-right bi-lg" aria-hidden="true"></i></button>
    <?php } ?>
  </div>
</section>
<?= $innerClose ?>
