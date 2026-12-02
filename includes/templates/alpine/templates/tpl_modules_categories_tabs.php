<?php
/**
 * Module Template - Alpine category navbar
 *
 * Bootstrap collapse navbar (#navbarNavDropdown) listing root categories and
 * optional EZ-Pages Information dropdown for the Alpine template.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 2 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$alpine_nav_categories = alpine_root_categories();

// EZ-Pages header links -> optional Information dropdown.
$var_linksList = [];
include DIR_WS_MODULES . zen_get_module_directory('ezpages_bar_header.php');
$alpine_header_ezpages = [];
if (!empty($var_linksList) && is_array($var_linksList)) {
    foreach ($var_linksList as $ezItem) {
        if (empty($ezItem['name']) || empty($ezItem['link'])) {
            continue;
        }
        $parsed = alpine_ezpage_href((string)$ezItem['link']);
        $alpine_header_ezpages[] = [
            'name' => alpine_plain((string)$ezItem['name']),
            'href' => $parsed['href'],
            'new_window' => !empty($parsed['new_window']),
        ];
    }
}
?>
<div class="collapse navbar-collapse navbar-collapse-light alpine-navbar-menu" id="navbarNavDropdown">
  <button class="btn btn-link px-2 text-decoration-none navbar-toggler border-0 position-absolute top-0 end-0 mt-3 me-2 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <i class="bi bi-x-circle bi-2x"></i>
  </button>
  <ul class="navbar-nav py-lg-2 mx-lg-auto flex-lg-wrap justify-content-lg-center">
    <?php foreach ($alpine_nav_categories as $cat) {
        $children = alpine_categories_by_parent((int)$cat['id']);
        $catUrl = zen_href_link(FILENAME_DEFAULT, 'cPath=' . (int)$cat['id']);
        if ($children) {
            $mega = count($children) > 6;
            $megaBannerGroup = 'megamenu_' . (int)$cat['id'];
            $megaBanner = $mega ? zen_banner_exists('dynamic', $megaBannerGroup) : false;
            $hasMegaBanner = $mega && $megaBanner && !$megaBanner->EOF && (int)$megaBanner->RecordCount() > 0;
    ?>
    <li class="nav-item me-lg-3 dropdown<?= $mega ? ' alpine-dropdown-mega' : '' ?>">
      <a class="nav-link fw-bolder dropdown-toggle py-lg-3" href="<?= $catUrl ?>" role="button" data-bs-toggle="dropdown"<?= $mega ? ' data-bs-display="static"' : '' ?> aria-expanded="false">
        <?= zen_output_string_protected($cat['name']) ?>
      </a>
      <?php if ($mega) { ?>
      <div class="dropdown-menu dropdown-megamenu">
        <div class="alpine-megamenu-shell">
          <div class="alpine-megamenu-main<?= $hasMegaBanner ? ' alpine-megamenu-main--with-banner' : '' ?>">
            <ul class="alpine-megamenu-list list-unstyled mb-0">
              <?php foreach ($children as $child) { ?>
              <li><a class="dropdown-item" href="<?= zen_href_link(FILENAME_DEFAULT, 'cPath=' . (int)$cat['id'] . '_' . (int)$child['id']) ?>"><?= zen_output_string_protected($child['name']) ?></a></li>
              <?php } ?>
              <li class="alpine-megamenu-divider" role="presentation"><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= $catUrl ?>"><?= TEXT_ALPINE_VIEW_ALL ?></a></li>
            </ul>
          </div>
          <?php if ($hasMegaBanner) {
              $megaBannerUrl = trim((string)($megaBanner->fields['banners_url'] ?? ''));
              $megaBannerCta = $megaBannerUrl !== '';
              $megaBannerHref = $megaBannerCta
                  ? zen_href_link(FILENAME_REDIRECT, 'action=banner&goto=' . (int)$megaBanner->fields['banners_id'])
                  : '';
              $megaBannerTarget = (!empty($megaBanner->fields['banners_open_new_windows']) && (string)$megaBanner->fields['banners_open_new_windows'] === '1')
                  ? ' target="_blank" rel="noopener"'
                  : '';
          ?>
          <div class="alpine-megamenu-banner">
            <div class="alpine-megamenu-banner-inner w-100">
              <?= zen_display_banner('static', $megaBanner) ?>
              <?php if ($megaBannerCta) { ?>
              <div class="alpine-megamenu-banner-cta">
                <a class="btn btn-dark btn-sm" href="<?= zen_output_string_protected($megaBannerHref) ?>"<?= $megaBannerTarget ?>><?= TEXT_ALPINE_VIEW_MORE ?></a>
              </div>
              <?php } ?>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
      <?php } else { ?>
      <ul class="dropdown-menu">
        <?php foreach ($children as $child) { ?>
        <li><a class="dropdown-item" href="<?= zen_href_link(FILENAME_DEFAULT, 'cPath=' . (int)$cat['id'] . '_' . (int)$child['id']) ?>"><?= zen_output_string_protected($child['name']) ?></a></li>
        <?php } ?>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="<?= $catUrl ?>"><?= TEXT_ALPINE_VIEW_ALL ?></a></li>
      </ul>
      <?php } ?>
    </li>
    <?php } else { ?>
    <li class="nav-item me-lg-3">
      <a class="nav-link fw-bolder py-lg-3" href="<?= $catUrl ?>"><?= zen_output_string_protected($cat['name']) ?></a>
    </li>
    <?php }
    } ?>
    <?php if (defined('FILENAME_SPECIALS')) { ?>
    <li class="nav-item me-lg-3">
      <a class="nav-link fw-bolder py-lg-3" href="<?= zen_href_link(FILENAME_SPECIALS) ?>"><?= TEXT_ALPINE_SPECIALS_LINK ?></a>
    </li>
    <?php } ?>
    <?php if ($alpine_header_ezpages !== []) { ?>
    <li class="nav-item me-lg-3 dropdown">
      <a class="nav-link fw-bolder dropdown-toggle py-lg-3" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <?= TEXT_ALPINE_INFORMATION ?>
      </a>
      <ul class="dropdown-menu">
        <?php foreach ($alpine_header_ezpages as $ez) { ?>
        <li>
          <a class="dropdown-item" href="<?= zen_output_string_protected($ez['href']) ?>"<?= !empty($ez['new_window']) ? ' target="_blank" rel="noreferrer noopener"' : '' ?>><?= zen_output_string_protected($ez['name']) ?></a>
        </li>
        <?php } ?>
      </ul>
    </li>
    <?php } ?>
  </ul>
  <?php
  // Mobile-only account auth link at the bottom of the hamburger menu
  $alpine_mobile_logged_in = zen_is_logged_in() && !zen_in_guest_checkout();
  ?>
  <div class="d-lg-none border-top mt-auto pt-3 pb-4 px-3 alpine-mobile-auth">
    <?php if ($alpine_mobile_logged_in) { ?>
    <a class="btn btn-outline-dark w-100" href="<?= zen_href_link(FILENAME_LOGOFF, '', 'SSL') ?>"><?= HEADER_TITLE_LOGOFF ?></a>
    <?php } else { ?>
    <a class="btn btn-dark text-white w-100" href="<?= zen_href_link(FILENAME_LOGIN, '', 'SSL') ?>"><?= HEADER_TITLE_LOGIN ?></a>
    <?php } ?>
  </div>
</div>
