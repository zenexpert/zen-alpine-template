<?php
/**
 * Module Template - Alpine promo banners
 *
 * Full-bleed promo banner(s) for the home page. Banner Manager group
 * (ALPINE_BANNER_GROUP): image = background, HTML text = left copy, URL = CTA.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$banners = alpine_banners_in_group((string)alpine_cfg('BANNER_GROUP', 'alpine_banners'));
if (!$banners) {
    return;
}
?>
<?php foreach ($banners as $banner) {
    $title = trim((string)($banner['banners_title'] ?? ''));
    $html = trim((string)($banner['banners_html_text'] ?? ''));
    $url = trim((string)($banner['banners_url'] ?? ''));
    $imgFile = trim((string)($banner['banners_image'] ?? ''));
    $bannerId = (int)($banner['banners_id'] ?? 0);
    if ($imgFile === '' && $html === '' && $title === '') {
        continue;
    }
    $bg = '';
    if ($imgFile !== '') {
        $bg = DIR_WS_IMAGES . $imgFile;
    }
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
?>
<section class="my-10 position-relative alpine-promo-banner">
  <div class="position-absolute z-index-50 text-white top-0 start-0 end-0">
    <svg class="align-self-start d-flex" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1283 53.25"><polygon fill="currentColor" points="1283 0 0 0 0 53.25 1283 0"/></svg>
  </div>
  <div class="w-100 h-100 bg-img-cover bg-pos-center-center alpine-promo-banner-media py-5 py-md-7 py-lg-10"<?= $bg !== '' ? ' style="background-image:url(\'' . zen_output_string_protected($bg) . '\')"' : '' ?>>
    <div class="container py-lg-8 position-relative z-index-10 d-flex align-items-center">
      <div class="py-8 d-flex justify-content-start align-items-start flex-column col-lg-5 alpine-promo-banner-copy">
        <?php if ($html !== '') {
            $promoHtml = preg_replace('/<h1(\b[^>]*)>/i', '<h2$1>', $html);
            $promoHtml = preg_replace('/<\/h1>/i', '</h2>', (string)$promoHtml);
        ?>
        <div class="alpine-promo-banner-html"><?= $promoHtml ?></div>
        <?php } elseif ($title !== '') { ?>
        <h2 class="display-5 fw-bold mb-3"><?= zen_output_string_protected($title) ?></h2>
        <?php } ?>
        <?php if ($href !== '') { ?>
        <a class="alpine-promo-cta fw-bolder mt-2" href="<?= zen_output_string_protected($href) ?>"<?= $target ?>><?= TEXT_ALPINE_VIEW_MORE ?> &rarr;</a>
        <?php } ?>
      </div>
    </div>
  </div>
  <div class="position-absolute z-index-50 text-white bottom-0 start-0 end-0">
    <svg class="align-self-end d-flex" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1283 53.25"><polygon fill="currentColor" points="0 53.25 1283 53.25 1283 0 0 53.25"/></svg>
  </div>
</section>
<?php } ?>
