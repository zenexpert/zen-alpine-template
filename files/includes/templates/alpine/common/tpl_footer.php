<?php
/**
 * Common Template - tpl_footer.php
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 2 Modified in v2.2.2 - Alpine template $
 */
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (!empty($flag_disable_footer)) {
    return;
}
// Icon classes must exist in css/alpine-icons.css (Bootstrap Icons subset).
$socials = [
    'INSTAGRAM' => ['icon' => 'bi bi-instagram', 'label' => TEXT_ALPINE_SOCIAL_INSTAGRAM],
    'FACEBOOK' => ['icon' => 'bi bi-facebook', 'label' => TEXT_ALPINE_SOCIAL_FACEBOOK],
    'X' => ['icon' => 'bi bi-twitter-x', 'label' => TEXT_ALPINE_SOCIAL_X],
    'PINTEREST' => ['icon' => 'bi bi-pinterest', 'label' => TEXT_ALPINE_SOCIAL_PINTEREST],
    'YOUTUBE' => ['icon' => 'bi bi-youtube', 'label' => TEXT_ALPINE_SOCIAL_YOUTUBE],
];
$socialLinks = [];
foreach ($socials as $key => $meta) {
    $url = trim((string)alpine_cfg('SOCIAL_' . $key, ''));
    if ($url === '' || !preg_match('#^https?://#i', $url)) {
        continue;
    }
    $socialLinks[] = ['url' => $url, 'icon' => $meta['icon'], 'label' => $meta['label']];
}
$paymentIcons = alpine_payment_icons();
$shopCats = array_slice(alpine_root_categories(), 0, 4);

// EZ-Pages footer links drive the Company column.
$var_linksList = [];
include DIR_WS_MODULES . zen_get_module_directory('ezpages_bar_footer.php');
$alpine_footer_ezpages = [];
if (!empty($var_linksList) && is_array($var_linksList)) {
    foreach ($var_linksList as $ezItem) {
        if (empty($ezItem['name']) || empty($ezItem['link'])) {
            continue;
        }
        $parsed = alpine_ezpage_href((string)$ezItem['link']);
        $alpine_footer_ezpages[] = [
            'name' => alpine_plain((string)$ezItem['name']),
            'href' => $parsed['href'],
            'new_window' => !empty($parsed['new_window']),
        ];
    }
}
?>
<footer class="bg-dark mt-auto alpine-footer">

  <?php if (alpine_on('FOOTER_SOCIAL') && $socialLinks !== []) { ?>
  <div class="bg-light py-4 alpine-footer-socials">
    <div class="container d-flex justify-content-center align-items-center py-2 flex-wrap gap-2">
      <p class="lead fw-bolder mb-0 alpine-footer-social-label text-dark"><?= TEXT_ALPINE_FIND_ONLINE ?></p>
      <ul class="list-unstyled d-flex justify-content-start align-items-center mb-0 ms-md-3 lh-1">
        <?php foreach ($socialLinks as $social) { ?>
        <li class="mx-1 mb-0 lh-1">
          <a class="alpine-footer-social-link transition-all lh-1" href="<?= zen_output_string_protected($social['url']) ?>" target="_blank" rel="noopener" aria-label="<?= zen_output_string_protected($social['label']) ?>">
            <i class="<?= $social['icon'] ?> bi-xl lh-1" aria-hidden="true"></i>
          </a>
        </li>
        <?php } ?>
      </ul>
    </div>
  </div>
  <?php } ?>

  <?php if (alpine_on('INSTAGRAM')) {
      $alpine_instagram_footer = true;
      $tpl = 'tpl_modules_alpine_instagram.php';
      $path = $template->get_template_dir($tpl, DIR_WS_TEMPLATE, $current_page_base, 'templates') . 'tpl_footer.php/' . $tpl;
      if (is_file($path)) {
          require $path;
      }
  } ?>

  <div class="container mt-7 alpine-footer-infobar">
    <div class="row">
      <div class="col-12 col-md-4 mb-3 mb-xxl-0 text-white">
        <div class="border-white-opacity border-2 p-4 d-flex flex-column flex-lg-row justify-content-start align-items-start h-100">
          <i class="bi bi-question-circle bi-lg mb-3 mb-lg-0" aria-hidden="true"></i>
          <div class="ms-lg-4">
            <p class="mb-1 fw-bold alpine-footer-infobar-title"><?= TEXT_ALPINE_FOOTER_SUPPORT_TITLE ?></p>
            <small class="alpine-footer-muted"><a class="alpine-footer-muted" href="<?= zen_href_link(FILENAME_CONTACT_US) ?>"><?= TEXT_ALPINE_FOOTER_SUPPORT_LINK ?></a> <?= TEXT_ALPINE_FOOTER_SUPPORT_TEXT ?></small>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4 mb-3 mb-xxl-0 text-white">
        <div class="border-white-opacity border-2 p-4 d-flex flex-column flex-lg-row justify-content-start align-items-start h-100">
          <i class="bi bi-truck bi-lg mb-3 mb-lg-0" aria-hidden="true"></i>
          <div class="ms-lg-4">
            <p class="mb-1 fw-bold alpine-footer-infobar-title"><?= TEXT_ALPINE_FOOTER_DELIVERY_TITLE ?></p>
            <small class="alpine-footer-muted"><?= TEXT_ALPINE_FOOTER_DELIVERY_TEXT ?></small>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4 mb-3 mb-xxl-0 text-white">
        <div class="border-white-opacity border-2 p-4 d-flex flex-column flex-lg-row justify-content-start align-items-start h-100">
          <i class="bi bi-arrow-repeat bi-lg mb-3 mb-lg-0" aria-hidden="true"></i>
          <div class="ms-lg-4">
            <p class="mb-1 fw-bold alpine-footer-infobar-title"><?= TEXT_ALPINE_FOOTER_RETURNS_TITLE ?></p>
            <small class="alpine-footer-muted"><?= TEXT_ALPINE_FOOTER_RETURNS_TEXT ?></small>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="border-top-white-opacity py-7 mt-7 text-white">
    <div class="container">
      <div class="row my-4 flex-wrap">
        <nav class="col-6 col-md mb-4 mb-md-0">
          <h2 class="mb-4 fw-bolder fs-6"><?= TEXT_ALPINE_FOOTER_SHOP ?></h2>
          <ul class="list-unstyled">
            <?php foreach ($shopCats as $cat) { ?>
            <li class="mb-2"><a class="text-decoration-none alpine-footer-link" href="<?= zen_href_link(FILENAME_DEFAULT, 'cPath=' . (int)$cat['id']) ?>"><?= zen_output_string_protected($cat['name']) ?></a></li>
            <?php } ?>
            <li class="mb-2"><a class="text-decoration-none alpine-footer-link" href="<?= zen_href_link(FILENAME_PRODUCTS_NEW) ?>"><?= TEXT_ALPINE_FOOTER_NEW_ARRIVALS ?></a></li>
          </ul>
        </nav>
        <?php if ($alpine_footer_ezpages !== []) { ?>
        <nav class="col-6 col-md mb-4 mb-md-0">
          <h2 class="mb-4 fw-bolder fs-6"><?= TEXT_ALPINE_COMPANY ?></h2>
          <ul class="list-unstyled">
            <?php foreach ($alpine_footer_ezpages as $ez) { ?>
            <li class="mb-2">
              <a class="text-decoration-none alpine-footer-link" href="<?= zen_output_string_protected($ez['href']) ?>"<?= !empty($ez['new_window']) ? ' target="_blank" rel="noreferrer noopener"' : '' ?>><?= zen_output_string_protected($ez['name']) ?></a>
            </li>
            <?php } ?>
          </ul>
        </nav>
        <?php } ?>
        <nav class="d-none d-md-block col-md">
          <h2 class="mb-4 fw-bolder fs-6"><?= TEXT_ALPINE_FOOTER_NAV ?></h2>
          <ul class="list-unstyled">
            <li class="mb-2"><a class="text-decoration-none alpine-footer-link" href="<?= zen_href_link(FILENAME_CREATE_ACCOUNT, '', 'SSL') ?>"><?= TEXT_ALPINE_FOOTER_REGISTER ?></a></li>
            <li class="mb-2"><a class="text-decoration-none alpine-footer-link" href="<?= zen_href_link(FILENAME_SHOPPING_CART) ?>"><?= TEXT_ALPINE_CART ?></a></li>
            <li class="mb-2"><a class="text-decoration-none alpine-footer-link" href="<?= zen_href_link(FILENAME_CHECKOUT_SHIPPING, '', 'SSL') ?>"><?= TEXT_ALPINE_CHECKOUT ?></a></li>
            <li class="mb-2"><a class="text-decoration-none alpine-footer-link" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= TEXT_ALPINE_MY_ACCOUNT ?></a></li>
          </ul>
        </nav>
        <div class="col-12 col-md-5">
          <?php if (alpine_on('FOOTER_NEWSLETTER')) { ?>
          <h2 class="mb-4 fw-bolder fs-6"><?= TEXT_ALPINE_NEWSLETTER ?></h2>
          <p class="alpine-footer-copy"><?= TEXT_ALPINE_NEWSLETTER_DESC ?></p>
          <form class="bg-white d-flex justify-content-start align-items-center border-dark-focus-within transition-all mt-4" action="<?= zen_href_link(FILENAME_DEFAULT, 'action=alpine_subscribe') ?>" method="post">
            <?= zen_draw_hidden_field('securityToken', $_SESSION['securityToken']) ?>
            <div class="input-group m-0 flex-grow-1">
              <input type="email" name="email_address" class="form-control d-flex flex-grow-1 border-0 bg-transparent py-3" placeholder="<?= TEXT_ALPINE_EMAIL_PLACEHOLDER ?>" required aria-label="<?= TEXT_ALPINE_EMAIL_PLACEHOLDER ?>">
              <button type="submit" class="input-group-text bg-transparent border-0" aria-label="<?= TEXT_ALPINE_SUBSCRIBE ?>"><i class="bi bi-arrow-right align-middle" aria-hidden="true"></i></button>
            </div>
          </form>
          <?php } ?>
          <p class="small alpine-footer-copy mt-4 mb-0"><?= nl2br(zen_output_string_protected(alpine_cfg('ADDRESS', STORE_NAME_ADDRESS))) ?>
          <?php if (trim((string)alpine_cfg('PHONE', '')) !== '') { ?>
          <a class="alpine-footer-tel d-block mt-2" href="tel:<?= zen_output_string_protected(alpine_cfg('PHONE', '')) ?>"><?= zen_output_string_protected(alpine_cfg('PHONE', '')) ?></a>
          <?php } ?>
        </div>
      </div>

      <div class="border-top-white-opacity justify-content-between flex-column flex-md-row align-items-center d-flex pt-6 mt-6 px-0 gap-3">
        <p class="small alpine-footer-copy mb-0"><?= FOOTER_TEXT_BODY ?></p>
        <?php if ($paymentIcons !== []) { ?>
        <nav aria-label="<?= TEXT_ALPINE_PAYMENT_ICONS ?>">
          <ul class="list-unstyled mb-0 d-flex flex-wrap justify-content-center">
            <?php foreach ($paymentIcons as $icon) { ?>
            <li class="d-inline-block me-1 bg-white rounded px-2 py-1 alpine-payment-icon">
              <img src="<?= zen_output_string_protected($icon['src']) ?>" alt="<?= zen_output_string_protected($icon['label']) ?>" height="18" width="auto">
            </li>
            <?php } ?>
          </ul>
        </nav>
        <?php } ?>
      </div>
    </div>
  </div>
</footer>
