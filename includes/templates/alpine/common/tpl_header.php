<?php
/**
 * Common Template - tpl_header.php
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (!empty($flag_disable_header)) {
    return;
}
$heroLayout = strtolower((string)alpine_cfg('SLIDESHOW_LAYOUT', 'hero'));
$nav_home_transparent = !empty($this_is_home_page) && alpine_on('SLIDESHOW') && $heroLayout === 'hero';
$nav_extra = $nav_home_transparent
    ? ' border-0 position-absolute w-100 z-index-30 bg-transparent navbar-dark navbar-transparent bg-white-hover transition-all'
    : ' bg-white border-bottom';
$cart_count = $_SESSION['cart']->count_contents();
?>
<div class="position-relative z-index-30">
<nav class="navbar navbar-expand-lg navbar-light mx-0 p-0 alpine-navbar<?= $nav_extra ?>">
  <div class="container-fluid alpine-navbar-bar py-3 py-lg-0">
      <a class="navbar-brand fw-bold fs-3 m-0 p-0 alpine-navbar-brand" href="<?= zen_href_link(FILENAME_DEFAULT) ?>">
        <?php
        $alpine_logo_dir = $template->get_template_dir(HEADER_LOGO_IMAGE, DIR_WS_TEMPLATE, $current_page_base, 'images');
        $alpine_logo_fs = DIR_FS_CATALOG . $alpine_logo_dir . '/' . HEADER_LOGO_IMAGE;
        $alpine_has_logo = defined('HEADER_LOGO_IMAGE') && HEADER_LOGO_IMAGE && is_file($alpine_logo_fs);
        if ($alpine_has_logo) {
            echo zen_image($alpine_logo_dir . '/' . HEADER_LOGO_IMAGE, HEADER_ALT_TEXT, HEADER_LOGO_WIDTH, HEADER_LOGO_HEIGHT, 'class="img-fluid alpine-header-logo"');
        } else {
        ?>
        <div class="d-flex align-items-center">
          <div class="f-w-6 d-flex align-items-center me-2 lh-1" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 194 194"><path fill="currentColor" d="M47.45,60l1.36,27.58,53.41-51.66,50.87,50,3.84-26L194,100.65V31.94A31.94,31.94,0,0,0,162.06,0H31.94A31.94,31.94,0,0,0,0,31.94v82.57Z"/><path fill="currentColor" d="M178.8,113.19l1,34.41L116.3,85.92l-14.12,15.9L88.07,85.92,24.58,147.53l.93-34.41L0,134.86v27.2A31.94,31.94,0,0,0,31.94,194H162.06A31.94,31.94,0,0,0,194,162.06V125.83Z"/></svg>
          </div>
          <span class="fs-5"><?= STORE_NAME ?></span>
        </div>
        <?php } ?>
      </a>

      <?php require $template->get_template_dir('tpl_modules_categories_tabs.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_categories_tabs.php'; ?>

      <ul class="list-unstyled mb-0 d-flex align-items-center alpine-navbar-icons">
        <li class="d-inline-block d-lg-none">
          <button class="btn btn-link px-2 text-decoration-none navbar-toggler border-0 d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list bi-lg align-middle" aria-hidden="true"></i>
          </button>
        </li>
        <?php if (alpine_on('HEADER_SEARCH')) { ?>
        <li class="ms-1 d-inline-block">
          <button type="button" class="btn btn-link px-2 text-decoration-none d-flex align-items-center" data-pr-search id="alpineSearchOpen" aria-label="<?= TEXT_ALPINE_SEARCH_PLACEHOLDER ?>">
            <i class="bi bi-search bi-lg align-middle" aria-hidden="true"></i>
          </button>
        </li>
        <?php } ?>
        <li class="ms-1 d-none d-lg-inline-block dropdown">
          <button type="button"
                  class="btn btn-link px-2 text-decoration-none d-flex align-items-center dropdown-toggle alpine-account-toggle"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  aria-label="<?= TEXT_ALPINE_ACCOUNT_MENU ?>">
            <i class="bi bi-person bi-lg align-middle" aria-hidden="true"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end alpine-account-menu">
            <?php if (zen_is_logged_in() && !zen_in_guest_checkout()) { ?>
            <li><a class="dropdown-item" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= HEADER_TITLE_MY_ACCOUNT ?></a></li>
            <li><a class="dropdown-item" href="<?= zen_href_link(FILENAME_ACCOUNT_HISTORY, '', 'SSL') ?>"><?= TEXT_ALPINE_PREVIOUS_ORDERS ?></a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= zen_href_link(FILENAME_LOGOFF, '', 'SSL') ?>"><?= HEADER_TITLE_LOGOFF ?></a></li>
            <?php } else { ?>
            <li><a class="dropdown-item" href="<?= zen_href_link(FILENAME_LOGIN, '', 'SSL') ?>"><?= HEADER_TITLE_LOGIN ?></a></li>
            <li><a class="dropdown-item" href="<?= zen_href_link(FILENAME_CREATE_ACCOUNT, '', 'SSL') ?>"><?= TEXT_ALPINE_FOOTER_REGISTER ?></a></li>
            <?php } ?>
          </ul>
        </li>
        <li class="ms-1 d-inline-block position-relative">
          <?php if (alpine_on('CART_OFFCANVAS')) { ?>
          <button type="button" class="btn btn-link px-2 text-decoration-none d-flex align-items-center disable-child-pointer" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" aria-controls="offcanvasCart" aria-label="<?= TEXT_ALPINE_OPEN_CART ?>">
            <i class="bi bi-cart2 bi-lg align-middle position-relative z-index-10" aria-hidden="true"></i>
            <?php if ($cart_count > 0) { ?>
            <span class="fs-xs fw-bolder f-w-5 f-h-5 bg-orange rounded-lg d-block lh-1 pt-1 position-absolute top-0 end-0 z-index-20 mt-2 text-white alpine-cart-count" aria-hidden="true"><?= (int)$cart_count ?></span>
            <?php } ?>
          </button>
          <?php } else { ?>
          <a class="btn btn-link px-2 text-decoration-none d-flex align-items-center" href="<?= zen_href_link(FILENAME_SHOPPING_CART) ?>" aria-label="<?= TEXT_ALPINE_CART ?>">
            <i class="bi bi-cart2 bi-lg align-middle" aria-hidden="true"></i>
          </a>
          <?php } ?>
        </li>
      </ul>
  </div>
</nav>
</div>
